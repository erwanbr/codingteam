// Translations: growing fields, copy buttons, placeholder check, keyboard
// shortcuts and a warning before leaving unsaved translations.
(function () {
  'use strict';

  var PH = /%(?:\(\w+\))?(?:\d+\$)?[-+ 0#]*\d*(?:\.\d+)?[hlLqjzt]*[diouxXeEfFgGcspn]|\{\w*\}/g;
  var dirty = false;

  function grow(field) {
    field.style.height = 'auto';
    field.style.height = (field.scrollHeight + 2) + 'px';
  }

  function fieldsOf(button) {
    var box = button.closest('.tr-new, .tr-compose');
    return box ? box.querySelectorAll('textarea') : [];
  }

  function placeholders(text) {
    return (text.match(PH) || []).sort();
  }

  function check(form) {
    var note = form.querySelector('.tr-check');
    if (!note)
      return;
    var missing = [];
    form.querySelectorAll('textarea').forEach(function (field) {
      if (field.value.trim() === '')
        return;
      var have = placeholders(field.value);
      placeholders(field.getAttribute('data-original') || '').forEach(function (ph) {
        var i = have.indexOf(ph);
        if (i === -1) {
          if (missing.indexOf(ph) === -1)
            missing.push(ph);
        } else {
          have.splice(i, 1);
        }
      });
    });
    note.hidden = (missing.length === 0);
    note.querySelector('span').textContent = note.querySelector('span').getAttribute('data-missing');
    note.querySelector('code').textContent = missing.join('  ');
  }

  function count(form) {
    var counter = form.querySelector('[data-tr-counter]');
    if (!counter)
      return;
    var n = 0;
    form.querySelectorAll('.tr-msg').forEach(function (msg) {
      var filled = Array.prototype.some.call(msg.querySelectorAll('textarea'), function (f) { return f.value.trim() !== ''; });
      msg.classList.toggle('tr-msg-filled', filled);
      if (filled)
        n++;
    });
    counter.textContent = (n === 0) ? counter.getAttribute('data-none') :
      (n === 1) ? counter.getAttribute('data-one') : counter.getAttribute('data-many').replace('%(nb)d', n);
    dirty = (n > 0);
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.tr textarea').forEach(function (field) {
      grow(field);
      field.addEventListener('input', function () {
        grow(field);
        var form = field.form;
        if (form) {
          count(form);
          check(form);
          if (form.classList.contains('tr-compose'))
            dirty = true;
        }
      });
    });

    document.addEventListener('click', function (event) {
      var button = event.target.closest('[data-tr-copy], [data-tr-edit]');
      if (!button)
        return;
      var attr = button.hasAttribute('data-tr-copy') ? 'data-original' : 'data-current';
      var fields = fieldsOf(button);
      fields.forEach(function (field) {
        field.value = field.getAttribute(attr) || '';
        field.dispatchEvent(new Event('input', {bubbles: true}));
      });
      if (fields.length) {
        fields[0].focus();
        fields[0].setSelectionRange(fields[0].value.length, fields[0].value.length);
      }
    });

    // The name of the chosen file, and the paths of the files to commit
    document.querySelectorAll('.tr-drop input[type="file"]').forEach(function (input) {
      input.addEventListener('change', function () {
        var label = input.parentNode.querySelector('[data-tr-file]');
        if (label && input.files.length)
          label.textContent = input.files[0].name;
        input.parentNode.classList.toggle('tr-drop-full', input.files.length > 0);
      });
    });

    var pathField = document.querySelector('.tr-push-form input[name="path"]');
    if (pathField)
      pathField.addEventListener('input', function () {
        document.querySelectorAll('[data-tr-path]').forEach(function (span) {
          span.textContent = pathField.value.split('{lang}').join(span.getAttribute('data-tr-path'));
        });
      });

    // Opening the improvement fields of a translated string focuses them
    document.querySelectorAll('details.tr-new-more').forEach(function (box) {
      box.addEventListener('toggle', function () {
        if (!box.open)
          return;
        var field = box.querySelector('textarea');
        box.querySelectorAll('textarea').forEach(grow);
        if (field)
          field.focus();
      });
    });

    document.querySelectorAll('form.tr-form, form.tr-compose').forEach(function (form) {
      form.addEventListener('submit', function () { dirty = false; });
      check(form);
    });

    document.addEventListener('keydown', function (event) {
      if ((event.ctrlKey || event.metaKey) && event.key === 'Enter' && event.target.form &&
          event.target.closest('.tr')) {
        event.preventDefault();
        dirty = false;
        if (event.target.form.requestSubmit)
          event.target.form.requestSubmit();
        else
          event.target.form.submit();
      }
      if (event.altKey && (event.key === 'ArrowLeft' || event.key === 'ArrowRight')) {
        var link = document.querySelector('.tr [data-tr-key="' + (event.key === 'ArrowLeft' ? 'prev' : 'next') + '"]');
        if (link) {
          event.preventDefault();
          window.location = link.href;
        }
      }
    });

    window.addEventListener('beforeunload', function (event) {
      if (dirty) {
        event.preventDefault();
        event.returnValue = '';
      }
    });
  });
})();
