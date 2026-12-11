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

document.addEventListener('DOMContentLoaded', function () {
    ['header_menu', 'page_menu'].forEach(function (id) {
        var bar = document.getElementById(id);

        if (bar && bar.querySelector('ul'))
            ct_scroller(bar);
    });
});
