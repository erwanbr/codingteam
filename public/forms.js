// Forms of projects, accounts and teams: previews and helpers
(function () {
  'use strict';

  var slugify = function (text, upper, dash) {
    var slug = text.normalize('NFD').replace(/[̀-ͯ]/g, '');
    if (!upper)
      slug = slug.toLowerCase();
    return slug.replace(dash ? /[^0-9A-Za-z-]+/g : /[^0-9A-Za-z_-]+/g, '-')
               .replace(/-+/g, '-').replace(/^-|-$/g, '').slice(0, 30);
  };

  var escape = function (text) {
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  };

  document.addEventListener('DOMContentLoaded', function () {
    var root = document.querySelector('.fm');
    if (!root)
      return;

    var field = function (name) {
      return root.querySelector('[name="' + name + '"]');
    };

    // Text copied into the preview
    root.querySelectorAll('[data-fm-bind]').forEach(function (target) {
      var names = target.getAttribute('data-fm-bind').split(' ');
      var empty = target.getAttribute('data-fm-empty') || '';
      var prefix = target.getAttribute('data-fm-prefix') || '';
      var update = function () {
        var text = names.map(function (name) {
          var input = field(name);
          return input ? input.value.trim() : '';
        }).filter(Boolean).join(' ');
        target.textContent = text ? prefix + text : empty;
        target.classList.toggle('fm-empty', !text);
      };
      names.forEach(function (name) {
        var input = field(name);
        if (input)
          input.addEventListener('input', update);
      });
      update();
    });

    // An address name follows the name until it is written by hand
    root.querySelectorAll('[data-fm-slug]').forEach(function (slug) {
      var source = field(slug.getAttribute('data-fm-slug'));
      var upper = slug.hasAttribute('data-fm-upper');
      var dash = slug.hasAttribute('data-fm-dash');
      var bad = dash ? /[^0-9a-z-]/ : (upper ? /[^0-9A-Za-z_-]/ : /[^0-9a-z_-]/);
      if (!source || slug.disabled)
        return;
      var touched = slug.value !== '';
      slug.addEventListener('input', function (event) {
        if (event.fmAuto)
          return;
        touched = slug.value !== '';
        if (bad.test(slug.value))
          slug.value = slugify(slug.value, upper, dash);
      });
      source.addEventListener('input', function () {
        if (touched)
          return;
        slug.value = slugify(source.value, upper, dash);
        var event = new Event('input', {bubbles: true});
        event.fmAuto = true;
        slug.dispatchEvent(event);
      });
    });

    // Images: none, an address or a file, with a preview
    root.querySelectorAll('[data-fm-image]').forEach(function (box) {
      var radios = box.querySelectorAll('input[type="radio"]');
      var url = box.querySelector('input[type="text"]');
      var file = box.querySelector('input[type="file"]');
      var label = box.querySelector('[data-fm-file-name]');
      var previews = root.querySelectorAll('[data-fm-image-preview]');
      var initial = box.getAttribute('data-fm-current');
      var none = box.getAttribute('data-fm-none');
      var jabber = box.getAttribute('data-fm-jabber');
      var dataUrl = null;

      var show = function (src) {
        previews.forEach(function (img) { img.src = src || none; });
      };
      var current = function () {
        var checked = box.querySelector('input[type="radio"]:checked');
        return checked ? checked.value : '';
      };
      var update = function () {
        switch (current()) {
          case 'url':
            show(url && url.value.trim() ? url.value.trim() : none);
            break;
          case 'upload':
            show(dataUrl || none);
            break;
          case 'jabber':
            show(jabber || none);
            break;
          case 'savesettings':
          case 'nochange':
            show(initial || none);
            break;
          default:
            show(none);
        }
      };
      var choose = function (value) {
        radios.forEach(function (radio) { radio.checked = (radio.value === value); });
      };

      radios.forEach(function (radio) { radio.addEventListener('change', update); });
      if (url)
        url.addEventListener('input', function () {
          choose('url');
          update();
        });
      if (file)
        file.addEventListener('change', function () {
          var picked = file.files && file.files[0];
          if (!picked)
            return;
          if (label)
            label.textContent = picked.name;
          choose('upload');
          var reader = new FileReader();
          reader.onload = function () {
            dataUrl = reader.result;
            update();
          };
          reader.readAsDataURL(picked);
        });
      previews.forEach(function (img) {
        img.addEventListener('error', function () {
          if (img.src.indexOf(none) === -1)
            img.src = none;
        });
      });
      update();
    });

    // Lists of many choices: search, count and chosen items
    root.querySelectorAll('[data-fm-picker]').forEach(function (picker) {
      var search = picker.querySelector('input[type="search"]');
      var count = picker.querySelector('.fm-picker-count');
      var picked = picker.querySelector('.fm-picked');
      var none = picker.querySelector('.fm-picker-none');
      var items = Array.prototype.slice.call(picker.querySelectorAll('label.fm-pick'));
      var template = count ? count.getAttribute('data-fm-count') : '%d';

      var refresh = function () {
        var chosen = items.filter(function (item) { return item.querySelector('input').checked; });
        if (count)
          count.textContent = template.replace('%d', chosen.length);
        if (picked) {
          picked.innerHTML = '';
          chosen.forEach(function (item) {
            var button = document.createElement('button');
            button.type = 'button';
            button.innerHTML = escape(item.textContent.trim()) + ' <i class="fas fa-times"></i>';
            button.addEventListener('click', function () {
              item.querySelector('input').checked = false;
              refresh();
            });
            picked.appendChild(button);
          });
        }
      };

      picker.addEventListener('change', refresh);
      if (search)
        search.addEventListener('input', function () {
          var q = search.value.trim().toLowerCase();
          var shown = 0;
          items.forEach(function (item) {
            var match = item.textContent.toLowerCase().indexOf(q) !== -1;
            item.hidden = !match;
            if (match)
              shown++;
          });
          if (none)
            none.hidden = shown > 0;
        });
      // Enter in the search box must not send the form
      if (search)
        search.addEventListener('keydown', function (event) {
          if (event.key === 'Enter')
            event.preventDefault();
        });
      refresh();
    });

    // Tags written in a field
    root.querySelectorAll('[data-fm-tags]').forEach(function (box) {
      var input = field(box.getAttribute('data-fm-tags'));
      if (!input)
        return;
      var update = function () {
        box.innerHTML = input.value.split(/\s+/).filter(Boolean).map(function (tag) {
          return '<span>' + escape(tag) + '</span>';
        }).join('');
      };
      input.addEventListener('input', update);
      update();
    });

    // Passwords: show them, and check that both are the same
    root.querySelectorAll('[data-fm-reveal]').forEach(function (button) {
      var input = button.parentNode.querySelector('input');
      button.hidden = false;
      button.addEventListener('click', function () {
        var shown = input.type === 'text';
        input.type = shown ? 'password' : 'text';
        button.querySelector('i').className = shown ? 'far fa-eye' : 'far fa-eye-slash';
      });
    });
    var match = root.querySelector('[data-fm-match]');
    if (match) {
      // data-fm-match="first,second" names the two fields, the default is
      // the pair of the account form
      var names = (match.getAttribute('data-fm-match').indexOf(',') > 0)
        ? match.getAttribute('data-fm-match').split(',') : ['password1', 'password2'];
      var first = field(names[0]);
      var second = field(names[1]);
      var check = function () {
        if (!second.value) {
          match.textContent = '';
          match.className = 'fm-hint';
          return;
        }
        var same = first.value === second.value;
        match.textContent = match.getAttribute(same ? 'data-fm-ok' : 'data-fm-ko');
        match.className = 'fm-hint ' + (same ? 'fm-ok' : 'fm-ko');
      };
      first.addEventListener('input', check);
      second.addEventListener('input', check);
    }

    // Do not leave the page with a half-written form by mistake
    var form = root.querySelector('form.fm-form');
    if (form) {
      var dirty = false;
      form.addEventListener('input', function (event) {
        if (!event.fmAuto)
          dirty = true;
      });
      form.addEventListener('submit', function () {
        dirty = false;
        var button = form.querySelector('button[type="submit"]');
        if (button)
          setTimeout(function () { button.disabled = true; button.classList.add('fm-sending'); }, 0);
      });
      window.addEventListener('beforeunload', function (event) {
        if (dirty) {
          event.preventDefault();
          event.returnValue = '';
        }
      });
    }
  });
})();
