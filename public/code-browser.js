// Code browser: copy buttons, the clone panel, and the line given in the
// URL (#line-12) highlighted in a file. Everything works without it.
(function () {
  'use strict';

  // Filter the list of branches and tags
  document.addEventListener('input', function (event) {
    var input = event.target;
    if (!input.classList || !input.classList.contains('cb-branch-filter'))
      return;

    var query = input.value.trim().toLowerCase();
    var panel = input.closest('.cb-branch-panel');
    panel.querySelectorAll('.cb-branch-group').forEach(function (group) {
      var shown = 0;
      group.querySelectorAll('li').forEach(function (item) {
        var match = item.textContent.toLowerCase().indexOf(query) !== -1;
        item.hidden = !match;
        if (match)
          shown++;
      });
      group.hidden = (shown === 0);
    });
  });

  function copy(text, button) {
    function done() {
      button.classList.add('cb-copied');
      window.setTimeout(function () { button.classList.remove('cb-copied'); }, 1200);
    }

    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(text).then(done);
      return;
    }

    // Plain HTTP: the clipboard API is not available
    var area = document.createElement('textarea');
    area.value = text;
    area.setAttribute('readonly', '');
    area.style.position = 'fixed';
    area.style.opacity = '0';
    document.body.appendChild(area);
    area.select();
    try {
      if (document.execCommand('copy'))
        done();
    } catch (e) {}
    document.body.removeChild(area);
  }

  function highlightLine() {
    var old = document.querySelectorAll('.cb-source .cb-line-target');
    old.forEach(function (el) { el.classList.remove('cb-line-target'); });

    var match = /^#line-(\d+)$/.exec(window.location.hash);
    if (!match)
      return;

    var lines = document.querySelectorAll('.cb-source div.src span.line');
    var numbers = document.querySelectorAll('.cb-source div.lines span.linenumber');
    var n = Number(match[1]) - 1;
    if (lines[n])
      lines[n].classList.add('cb-line-target');
    if (numbers[n])
      numbers[n].classList.add('cb-line-target');
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('click', function (event) {
      var button = event.target.closest('.cb-copy-btn');
      if (button) {
        event.preventDefault();
        var target = button.getAttribute('data-copy-target');
        if (target) {
          var src = document.querySelector('#' + target + ' div.src pre');
          if (src)
            copy(src.textContent, button);
        } else {
          copy(button.getAttribute('data-copy'), button);
        }
        return;
      }

      // A click outside the clone or branch panel closes it
      document.querySelectorAll('details.cb-clone[open], details.cb-branch[open]').forEach(function (panel) {
        if (!panel.contains(event.target))
          panel.open = false;
      });
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape')
        document.querySelectorAll('details.cb-clone[open], details.cb-branch[open]').forEach(function (panel) {
          panel.open = false;
        });
    });

    // Opening the branch panel puts the cursor in its filter
    document.querySelectorAll('details.cb-branch').forEach(function (menu) {
      menu.addEventListener('toggle', function () {
        var filter = menu.querySelector('.cb-branch-filter');
        if (menu.open && filter)
          filter.focus();
      });
    });

    highlightLine();
    window.addEventListener('hashchange', highlightLine);
  });
})();
