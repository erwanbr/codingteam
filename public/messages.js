// Private messages: filter the conversations, write and keep up to date
(function () {
  'use strict';

  var grow = function (textarea) {
    textarea.style.height = 'auto';
    textarea.style.height = Math.min(textarea.scrollHeight + 2, 320) + 'px';
  };

  document.addEventListener('DOMContentLoaded', function () {
    // Instant filter of the conversations
    var filter = document.querySelector('[data-ms-filter]');
    if (filter) {
      var items = document.querySelectorAll('.ms-list > li');
      var none = document.querySelector('.ms-list ~ .ms-no-match');
      filter.addEventListener('input', function () {
        var q = filter.value.trim().toLowerCase();
        var shown = 0;
        items.forEach(function (li) {
          var match = q === '' || li.getAttribute('data-ms-text').indexOf(q) !== -1;
          li.hidden = !match;
          if (match)
            shown++;
        });
        if (none)
          none.hidden = shown > 0;
      });
    }

    // Text areas that grow, Ctrl+Enter sends, no lost draft
    var dirty = false;
    document.querySelectorAll('textarea[data-ms-autogrow]').forEach(function (textarea) {
      grow(textarea);
      textarea.addEventListener('input', function () {
        grow(textarea);
        dirty = textarea.value.trim() !== '';
      });
      textarea.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' && (event.ctrlKey || event.metaKey)) {
          event.preventDefault();
          if (textarea.form.reportValidity())
            textarea.form.requestSubmit ? textarea.form.requestSubmit() : textarea.form.submit();
        }
      });
    });
    document.querySelectorAll('form.ms-composer, form.ms-new').forEach(function (form) {
      form.addEventListener('submit', function () {
        dirty = false;
        var button = form.querySelector('button[type="submit"]');
        if (button)
          setTimeout(function () { button.disabled = true; }, 0);
      });
    });
    window.addEventListener('beforeunload', function (event) {
      if (dirty) {
        event.preventDefault();
        event.returnValue = '';
      }
    });

    // The conversation opens on its latest messages
    var thread = document.getElementById('ms-thread');
    if (thread) {
      var target = (window.location.hash && document.getElementById(window.location.hash.slice(1))) ||
                   document.getElementById('ms-new');
      if (thread.scrollHeight > thread.clientHeight + 1) {
        // Wide screens: the conversation scrolls in its pane
        if (target && target.id === 'ms-new')
          thread.scrollTop = target.offsetTop - thread.offsetTop - 16;
        else
          thread.scrollTop = thread.scrollHeight;
      } else if (target && target.id === 'ms-new') {
        // Small screens: the page scrolls
        target.scrollIntoView({ block: 'start' });
        window.scrollBy(0, -80);
      } else if (!window.location.hash) {
        window.scrollTo(0, document.body.scrollHeight);
      }
      if (window.matchMedia('(min-width: 801px)').matches) {
        var composer = document.querySelector('form.ms-composer textarea');
        if (composer && !window.location.hash)
          composer.focus({ preventScroll: true });
      }
    }

    // A new message while the page is open: offer to show it
    var unreadAtLoad = null;
    var check = function () {
      if (document.hidden)
        return;
      var request = new XMLHttpRequest();
      request.open('GET', 'api/users/messages');
      request.onload = function () {
        if (request.status !== 200 || !request.responseXML)
          return;
        var node = request.responseXML.getElementsByTagName('unreadmessages')[0];
        if (!node)
          return;
        var unread = Number(node.textContent);
        if (unreadAtLoad === null) {
          unreadAtLoad = unread;
          return;
        }
        if (unread > unreadAtLoad && !document.querySelector('.ms-refresh')) {
          var bar = document.createElement('a');
          bar.className = 'ms-refresh';
          bar.href = window.location.pathname.replace(/^.*?(users\/messages)/, '$1') + window.location.search;
          bar.innerHTML = '<i class="fas fa-arrow-down"></i>' + (document.querySelector('.ms').getAttribute('data-ms-new') || 'New messages');
          bar.addEventListener('click', function () { dirty = false; });
          document.querySelector('.ms-main').appendChild(bar);
        }
      };
      request.send();
    };
    check();
    window.setInterval(check, 30000);
  });
})();
