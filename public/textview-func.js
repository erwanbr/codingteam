/* Markdown editor of CodingTeam.
 *
 * The toolbar wraps the selection of the textarea with Markdown syntax, the
 * language list inserts a fenced code block that GeSHi colorizes, and the
 * Preview tab shows the text as the server renders it.
 * Without Javascript, the toolbar stays hidden and the textarea still works.
 */
(function ()
{
    if (window.ctMarkdownEditorLoaded)
        return;
    window.ctMarkdownEditorLoaded = true;

    function setValue(field, value, start, end)
    {
        field.value = value;
        field.focus();
        field.selectionStart = start;
        field.selectionEnd = end;
        field.dispatchEvent(new Event('input'));
    }

    function wrap(field, before, after, placeholder)
    {
        var start = field.selectionStart;
        var end = field.selectionEnd;
        var value = field.value;
        var selected = value.substring(start, end);

        // Unwrap if the selection is already wrapped
        if (selected && value.substring(start - before.length, start) == before &&
            value.substring(end, end + after.length) == after)
        {
            setValue(field, value.substring(0, start - before.length) + selected +
                            value.substring(end + after.length),
                     start - before.length, end - before.length);
            return;
        }

        selected = selected || placeholder;
        setValue(field, value.substring(0, start) + before + selected + after +
                        value.substring(end),
                 start + before.length, start + before.length + selected.length);
    }

    // Prefix each selected line (lists, quotes, titles)
    function prefixLines(field, prefix, numbered)
    {
        var value = field.value;
        var start = value.lastIndexOf('\n', field.selectionStart - 1) + 1;
        var end = field.selectionEnd;
        var lines = value.substring(start, end).split('\n');

        for (var i = 0; i < lines.length; i++)
            lines[i] = (numbered ? (i + 1) + '. ' : prefix) + lines[i];

        var text = lines.join('\n');
        setValue(field, value.substring(0, start) + text + value.substring(end),
                 start + text.length, start + text.length);
    }

    // Insert a block on its own lines
    function insertBlock(field, block, selectFrom, selectLength)
    {
        var value = field.value;
        var start = field.selectionStart;
        var end = field.selectionEnd;
        var before = value.substring(0, start);
        var prefix = (before === '' || /\n\n$/.test(before)) ? '' :
                     (/\n$/.test(before) ? '\n' : '\n\n');
        var suffix = /^\n/.test(value.substring(end)) ? '' : '\n';

        setValue(field, before + prefix + block + suffix + value.substring(end),
                 start + prefix.length + selectFrom,
                 start + prefix.length + selectFrom + selectLength);
    }

    function codeBlock(field, lang)
    {
        var selected = field.value.substring(field.selectionStart, field.selectionEnd) || 'code';
        var open = '```' + lang + '\n';

        insertBlock(field, open + selected + '\n```', open.length, selected.length);
    }

    var actions = {
        bold: function (f) { wrap(f, '**', '**', 'text'); },
        italic: function (f) { wrap(f, '*', '*', 'text'); },
        strike: function (f) { wrap(f, '~~', '~~', 'text'); },
        code: function (f) { wrap(f, '`', '`', 'code'); },
        link: function (f) { wrap(f, '[', '](https://)', 'text'); },
        image: function (f) { wrap(f, '![', '](https://)', 'description'); },
        title: function (f) { prefixLines(f, '# ', false); },
        ul: function (f) { prefixLines(f, '- ', false); },
        ol: function (f) { prefixLines(f, '', true); },
        quote: function (f) { prefixLines(f, '> ', false); },
        hr: function (f) { insertBlock(f, '---', 3, 0); },
        table: function (f)
        {
            insertBlock(f, '| Column | Column |\n| --- | --- |\n| Text | Text |', 2, 6);
        }
    };

    var shortcuts = { b: 'bold', i: 'italic', k: 'link' };

    // Enter in a list continues it, Enter on an empty item ends it
    function continueList(field, event)
    {
        var value = field.value;
        var start = field.selectionStart;
        if (start != field.selectionEnd)
            return;

        var lineStart = value.lastIndexOf('\n', start - 1) + 1;
        var line = value.substring(lineStart, start);
        var m = /^(\s*)([-*+]|(\d+)\.|>)(\s+)(.*)$/.exec(line);
        if (!m)
            return;

        event.preventDefault();

        if (m[5] === '')
        {
            setValue(field, value.substring(0, lineStart) + value.substring(start),
                     lineStart, lineStart);
            return;
        }

        var marker = m[3] ? (parseInt(m[3], 10) + 1) + '.' : m[2];
        var insert = '\n' + m[1] + marker + m[4];
        setValue(field, value.substring(0, start) + insert + value.substring(start),
                 start + insert.length, start + insert.length);
    }

    function showPreview(editor, field, preview)
    {
        var form = field.form;
        var token = form ? form.querySelector('input[name="ct_csrf_token"]') : null;

        if (field.value.trim() === '')
        {
            preview.textContent = preview.getAttribute('data-empty');
            return;
        }

        var data = new FormData();
        data.append('text', field.value);
        if (token)
            data.append('ct_csrf_token', token.value);

        preview.classList.add('mdeditor_loading');
        fetch('markdown/preview', { method: 'POST', body: data,
                                    credentials: 'same-origin' })
            .then(function (response)
            {
                if (!response.ok)
                    throw new Error(response.status);
                return response.text();
            })
            .then(function (html)
            {
                // HTML rendered and cleaned by the server
                preview.innerHTML = html;
            })
            .catch(function ()
            {
                preview.textContent = preview.getAttribute('data-error');
            })
            .then(function ()
            {
                preview.classList.remove('mdeditor_loading');
            });
    }

    function selectTab(editor, field, preview, tab)
    {
        var tabs = editor.querySelectorAll('.mdeditor_tab');
        for (var i = 0; i < tabs.length; i++)
            tabs[i].classList.toggle('mdeditor_tab_active',
                                     tabs[i].getAttribute('data-tab') == tab);

        var buttons = editor.querySelector('.mdeditor_buttons');

        if (tab == 'preview')
        {
            preview.style.minHeight = field.offsetHeight + 'px';
            field.hidden = true;
            buttons.hidden = true;
            preview.hidden = false;
            showPreview(editor, field, preview);
        }
        else
        {
            preview.hidden = true;
            buttons.hidden = false;
            field.hidden = false;
            field.focus();
        }
    }

    function setup(editor)
    {
        var toolbar = editor.querySelector('.mdeditor_toolbar');
        var field = editor.querySelector('textarea');
        var preview = editor.querySelector('.mdeditor_preview');

        if (!toolbar || !field || editor.getAttribute('data-ready'))
            return;
        editor.setAttribute('data-ready', '1');

        toolbar.addEventListener('click', function (event)
        {
            var button = event.target.closest('button');
            if (!button)
                return;

            if (button.hasAttribute('data-tab'))
                selectTab(editor, field, preview, button.getAttribute('data-tab'));
            else if (actions[button.getAttribute('data-md')])
                actions[button.getAttribute('data-md')](field);
        });

        var select = toolbar.querySelector('select');
        if (select)
            select.addEventListener('change', function ()
            {
                if (this.value !== '')
                    codeBlock(field, this.value);
                this.selectedIndex = 0;
            });

        field.addEventListener('keydown', function (event)
        {
            var key = event.key ? event.key.toLowerCase() : '';

            if ((event.ctrlKey || event.metaKey) && !event.altKey &&
                !event.shiftKey && shortcuts[key])
            {
                event.preventDefault();
                actions[shortcuts[key]](field);
            }
            else if (key == 'enter' && !event.shiftKey && !event.ctrlKey &&
                     !event.metaKey && !event.isComposing)
                continueList(field, event);
        });

        // The textarea grows with its text
        var minHeight = field.offsetHeight;
        var grow = function ()
        {
            // Measured from its first height: rows or the stylesheet's
            field.style.height = minHeight + 'px';
            field.style.height = Math.max(minHeight, Math.min(field.scrollHeight + 2,
                                         window.innerHeight * 0.75)) + 'px';
        };
        field.addEventListener('input', grow);
        grow();

        toolbar.removeAttribute('hidden');
    }

    function init()
    {
        var editors = document.querySelectorAll('.mdeditor');
        for (var i = 0; i < editors.length; i++)
            setup(editors[i]);
    }

    if (document.readyState == 'loading')
        document.addEventListener('DOMContentLoaded', init);
    else
        init();
})();
