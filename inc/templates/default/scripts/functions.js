if (window.innerWidth < 800) {
  // Mobile
  var is_mobile = true; 
  var widemenu = false;

  var wide_values = ['50%', '12%', 'inline', 'block', '10%']
  var small_values = ['13%', '4.5em', 'none', 'none', '10%']
} else {
  // Screen
  var is_mobile = false;
  var widemenu = true;

  var wide_values = ['11%', '12%', 'inline', 'block', '12%']
  var small_values = ['3.5em', '4.5em', 'none', 'none', '4.5em']
}

function togglemenu()
{
    var menu = document.getElementById('globalmenu');
    var logo = document.getElementById('pagelogo');
    var abstract = document.getElementById('menuabstract');
    var footer = document.getElementById('footer');
    var content = document.getElementById('content');

    var menu_txt = document.querySelectorAll('ul#entries > li > a > span');
    var menu_abs = document.querySelectorAll('ul#entries > li > a > strong');

    if (widemenu == true)
    {
        menu.style.width = small_values[0];
        logo.style.marginLeft = small_values[1];
        abstract.style.display = small_values[2];
        footer.style.display = small_values[3];
        content.style.marginLeft = small_values[4];

        menu_abs.forEach(function(item) {
          item.style.display = 'block';
        });

        menu_txt.forEach(function(item) {
          item.style.display = 'none';
        });

        widemenu = false;
    }
    else
    {
        menu.style.width = wide_values[0];
        logo.style.marginLeft = wide_values[1];
        abstract.style.display = wide_values[2];
        footer.style.display = wide_values[3];
        content.style.marginLeft = wide_values[4];

        menu_abs.forEach(function(item) {
          item.style.display = 'none';
        });

        menu_txt.forEach(function(item) {
          item.style.display = 'block';
        });

        widemenu = true;
    }
}
