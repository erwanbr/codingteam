widemenu = true;
function togglemenu()
{
    menu = document.getElementById('globalmenu');
    logo = document.getElementById('pagelogo');
    abstract = document.getElementById('menuabstract');
    entries = document.getElementById('entries');
    footer = document.getElementById('footer');
    content = document.getElementById('content');

    if (widemenu == true)
    {
        menu.style.width = '3.5em';
        logo.style.marginLeft = '4.5em';
        abstract.style.display = 'none';
        entries.style.display = 'none';
        footer.style.display = 'none';
        content.style.marginLeft = '4.5em';
        widemenu = false;
    }
    else
    {
        menu.style.width = '11%';
        logo.style.marginLeft = '12%';
        abstract.style.display = 'inline';
        entries.style.display = 'block';
        footer.style.display = 'block';
        content.style.marginLeft = '12%';
        widemenu = true;
    }
}
