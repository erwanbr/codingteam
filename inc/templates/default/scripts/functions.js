/*
 * Global menu.
 *
 * Wide screens: the menu folds into an icon rail; the choice is kept in
 * localStorage. Without a saved choice it is folded below 1100px.
 * Small screens (mobile.css, max-width: 800px): the menu is a drawer, opened
 * by the header's menu button and closed by its overlay or Escape.
 *
 * The state is a class on <html>, set as soon as this script runs (it is
 * loaded in <head>), so the page is drawn directly in the right state.
 */
var ct_menu_key = 'ct-menu';
var ct_mobile_query = window.matchMedia('(max-width: 800px)');

function ct_menu_saved()
{
    try {
        return window.localStorage.getItem(ct_menu_key);
    } catch (e) {
        return null;
    }
}

(function () {
    var saved = ct_menu_saved();
    var collapsed = (saved === null) ? window.innerWidth < 1100
                                     : saved === 'collapsed';

    if (collapsed)
        document.documentElement.classList.add('ct-menu-collapsed');
})();

function ct_menu_close()
{
    document.documentElement.classList.remove('ct-menu-open');

    var button = document.getElementById('menubutton');
    if (button)
        button.setAttribute('aria-expanded', 'false');
}

function togglemenu()
{
    var root = document.documentElement;

    if (ct_mobile_query.matches)
    {
        var open = root.classList.toggle('ct-menu-open');
        var button = document.getElementById('menubutton');

        if (button)
            button.setAttribute('aria-expanded', open ? 'true' : 'false');

        return;
    }

    var collapsed = root.classList.toggle('ct-menu-collapsed');

    try {
        window.localStorage.setItem(ct_menu_key, collapsed ? 'collapsed'
                                                           : 'expanded');
    } catch (e) {
        // Private browsing: the choice lasts for this page only
    }
}

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape')
        ct_menu_close();

    // The menu's title icon is a link without href: make it a real button
    if ((event.key === 'Enter' || event.key === ' ') &&
        event.target.matches && event.target.matches('#globalmenu li.title a'))
    {
        event.preventDefault();
        togglemenu();
    }
});

// Back to a wide screen: no drawer left open behind the page
ct_mobile_query.addEventListener('change', function (event) {
    if (!event.matches)
        ct_menu_close();
});

// Mark the global menu's entry of the current page
document.addEventListener('DOMContentLoaded', function () {
    var path = window.location.pathname;
    var links = document.querySelectorAll('#entries a[href]');

    links.forEach(function (link) {
        var href = link.pathname.replace(/\/+$/, '');

        if (href !== '' && (path === href || path.indexOf(href + '/') === 0))
            link.setAttribute('aria-current', 'page');
    });
});

/*
 * Tab bars that scroll sideways (#header_menu, #page_menu).
 *
 * When the tabs do not fit (small screens), arrows and a fade show on the
 * side where tabs are hidden; the arrows scroll the bar. The current tab is
 * scrolled into view.
 */
function ct_scroller(bar)
{
    var wrapper = document.createElement('div');
    wrapper.className = 'ct-scroller';
    bar.parentNode.insertBefore(wrapper, bar);
    wrapper.appendChild(bar);

    ['prev', 'next'].forEach(function (side) {
        var button = document.createElement('button');

        button.type = 'button';
        button.className = 'ct-scroller-' + side;
        button.tabIndex = -1;
        button.setAttribute('aria-hidden', 'true');
        button.innerHTML = '<i class="fas fa-chevron-' +
                           (side === 'prev' ? 'left' : 'right') + '"></i>';
        button.addEventListener('click', function () {
            var start = bar.scrollLeft;
            var target = start + bar.clientWidth * 0.6 * (side === 'prev' ? -1 : 1);
            var smooth = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            bar.scrollTo({left: target, behavior: smooth ? 'smooth' : 'auto'});

            // Some browsers ignore a smooth scroll here: jump instead
            window.setTimeout(function () {
                if (bar.scrollLeft === start)
                    bar.scrollLeft = target;
            }, 350);
        });

        wrapper.appendChild(button);
    });

    function update()
    {
        var max = bar.scrollWidth - bar.clientWidth;

        wrapper.classList.toggle('ct-scroller-left', bar.scrollLeft > 2);
        wrapper.classList.toggle('ct-scroller-right', bar.scrollLeft < max - 2);
    }

    var current = bar.querySelector('a.current');
    if (current && bar.scrollWidth > bar.clientWidth)
        bar.scrollLeft = current.offsetLeft - (bar.clientWidth - current.offsetWidth) / 2;

    bar.addEventListener('scroll', update, {passive: true});
    window.addEventListener('resize', update);
    update();
}

/*
 * Tab bar at the bottom of small screens (see mobile.css).
 *
 * The sections of #header_menu (a project's) are copied into a bar at the
 * bottom of the screen: four of them, and a "More" button that opens a
 * sheet with the others. Without JavaScript, the top bar stays.
 */
function ct_tabbar(menu)
{
    var links = Array.prototype.slice.call(menu.querySelectorAll('ul > li > a'));
    if (links.length < 3)
        return;

    var icons = {'': 'fa-home', 'timeline': 'fa-stream', 'download': 'fa-download',
                 'browse': 'fa-code', 'roadmap': 'fa-tasks', 'i18n': 'fa-language',
                 'forum': 'fa-comments'};
    var first = ['', 'browse', 'roadmap', 'forum'];

    var items = links.map(function (link) {
        var parts = (link.getAttribute('href') || '').split('/');
        var key = (parts[0] === 'project') ? (parts[2] || '') : '?';
        var badge = link.querySelector('span.info');
        var own = link.querySelector('i');
        var label = link.cloneNode(true);

        Array.prototype.forEach.call(label.querySelectorAll('span.info, i'), function (el) {
            el.parentNode.removeChild(el);
        });

        return {href: link.getAttribute('href'), key: key,
                label: label.textContent.replace(/\u00a0/g, ' ').trim(),
                icon: own ? own.className.replace(/\bfa-fw\b/, '').trim() :
                      'fas ' + (icons[key] || 'fa-circle'),
                badge: badge ? badge.textContent.trim() : '',
                current: link.classList.contains('current')};
    });

    // Four tabs, the current section always among them
    var tabs = [];
    first.forEach(function (key) {
        items.forEach(function (item) {
            if (item.key === key && tabs.length < 4)
                tabs.push(item);
        });
    });
    items.forEach(function (item) {
        if (tabs.length < 4 && tabs.indexOf(item) === -1)
            tabs.push(item);
    });
    items.forEach(function (item) {
        if (item.current && tabs.indexOf(item) === -1)
            tabs[tabs.length - 1] = item;
    });
    tabs.sort(function (a, b) { return items.indexOf(a) - items.indexOf(b); });
    var rest = items.filter(function (item) { return tabs.indexOf(item) === -1; });

    function link(item, cls)
    {
        var a = document.createElement('a');
        a.href = item.href;
        a.className = cls + (item.current ? ' current' : '');
        if (item.current)
            a.setAttribute('aria-current', 'page');

        var i = document.createElement('i');
        i.className = item.icon;
        i.setAttribute('aria-hidden', 'true');
        a.appendChild(i);

        var span = document.createElement('span');
        span.textContent = item.label;
        a.appendChild(span);

        if (item.badge) {
            var em = document.createElement('em');
            em.textContent = item.badge;
            a.appendChild(em);
        }

        return a;
    }

    var bar = document.createElement('nav');
    bar.className = 'ct-tabbar';
    bar.setAttribute('aria-label', menu.getAttribute('data-more-title') || '');
    tabs.forEach(function (item) { bar.appendChild(link(item, 'ct-tab')); });

    if (rest.length) {
        var sheet = document.createElement('div');
        sheet.className = 'ct-sheet';
        sheet.id = 'ct-sheet';
        sheet.hidden = true;

        var title = document.createElement('strong');
        title.textContent = menu.getAttribute('data-more-title') || '';
        sheet.appendChild(title);
        rest.forEach(function (item) { sheet.appendChild(link(item, 'ct-sheet-link')); });

        var shade = document.createElement('div');
        shade.className = 'ct-sheet-shade';
        shade.hidden = true;

        var more = document.createElement('button');
        more.type = 'button';
        more.className = 'ct-tab ct-tab-more';
        more.setAttribute('aria-expanded', 'false');
        more.setAttribute('aria-controls', 'ct-sheet');
        more.innerHTML = '<i class="fas fa-ellipsis-h" aria-hidden="true"></i><span></span>';
        more.querySelector('span').textContent = menu.getAttribute('data-more') || '…';

        var toggle = function (open) {
            sheet.hidden = !open;
            shade.hidden = !open;
            more.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.documentElement.classList.toggle('ct-sheet-open', open);
        };

        more.addEventListener('click', function () { toggle(sheet.hidden); });
        shade.addEventListener('click', function () { toggle(false); });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !sheet.hidden)
                toggle(false);
        });

        bar.appendChild(more);
        document.body.appendChild(shade);
        document.body.appendChild(sheet);
    }

    document.body.appendChild(bar);
    document.documentElement.classList.add('ct-has-tabbar');
}

document.addEventListener('DOMContentLoaded', function () {
    var menu = document.getElementById('header_menu');
    if (menu)
        ct_tabbar(menu);

    ['header_menu', 'page_menu'].forEach(function (id) {
        var bar = document.getElementById(id);

        if (bar && bar.querySelector('ul'))
            ct_scroller(bar);
    });
});

// Account menu and login panel of the header: one open at a time, closed
// by a click elsewhere or Escape, the first field ready to type in
document.addEventListener('DOMContentLoaded', function () {
  var menus = document.querySelectorAll('#header_page details.hm-menu');
  if (!menus.length)
    return;

  menus.forEach(function (menu) {
    menu.addEventListener('toggle', function () {
      if (!menu.open)
        return;
      menus.forEach(function (other) {
        if (other !== menu)
          other.open = false;
      });
      var field = menu.querySelector('[data-hm-focus]');
      if (field)
        field.focus();
    });
  });

  document.addEventListener('click', function (event) {
    menus.forEach(function (menu) {
      if (menu.open && !menu.contains(event.target))
        menu.open = false;
    });
  });

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape')
      return;
    menus.forEach(function (menu) {
      if (menu.open) {
        menu.open = false;
        menu.querySelector('summary').focus();
      }
    });
  });
});

/* Palette switch of the account menu: light, dark or the one of the
   system, kept in this browser; without a choice, the configuration
   decides (see the inline script of main.tpl) */
document.addEventListener('DOMContentLoaded', function () {
  var group = document.querySelector('#header_page div.hm-palette');
  if (!group)
    return;

  var root = document.documentElement;
  var buttons = group.querySelectorAll('button[data-palette]');
  var show = function () {
    var current = root.getAttribute('data-palette') || group.getAttribute('data-default');
    buttons.forEach(function (b) {
      b.setAttribute('aria-checked', (b.getAttribute('data-palette') == current) ? 'true' : 'false');
    });
  };

  buttons.forEach(function (b) {
    b.addEventListener('click', function () {
      var p = b.getAttribute('data-palette');
      root.setAttribute('data-palette', p);
      try { localStorage.setItem('ct-palette', p); } catch (e) {}
      show();
    });
  });
  show();
});

// The header casts its shadow only once the page has scrolled under it
(function () {
  var update = function () {
    document.documentElement.classList.toggle('ct-scrolled', window.scrollY > 4);
  };
  window.addEventListener('scroll', update, {passive: true});
  document.addEventListener('DOMContentLoaded', update);
})();
