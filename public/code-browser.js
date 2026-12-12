// Code browser: copy buttons, the clone panel, and the line given in the
// URL (#line-12) highlighted in a file. Everything works without it.
(function () {
  'use strict';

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

      // A click outside the clone panel closes it
      document.querySelectorAll('details.cb-clone[open]').forEach(function (panel) {
        if (!panel.contains(event.target))
          panel.open = false;
      });
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape')
        document.querySelectorAll('details.cb-clone[open]').forEach(function (panel) {
          panel.open = false;
        });
    });

    highlightLine();
    window.addEventListener('hashchange', highlightLine);
  });
})();
