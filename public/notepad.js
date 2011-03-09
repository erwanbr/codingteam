function onload()
{
    if (window.location.hash == '#activity')
    {
        document.getElementById('htab0').style.display = 'none';
        document.getElementById('htab1').style.display = 'block';
        document.getElementById('htab2').style.display = 'none';

        document.getElementById('htablink0').className = '';
        document.getElementById('htablink1').className = 'current';
        document.getElementById('htablink2').className = '';
    }
    else if (window.location.hash == '#sourcecode')
    {
        document.getElementById('htab0').style.display = 'none';
        document.getElementById('htab1').style.display = 'none';
        document.getElementById('htab2').style.display = 'block';

        document.getElementById('htablink0').className = '';
        document.getElementById('htablink1').className = '';
        document.getElementById('htablink2').className = 'current';
    }
    else
    {
        document.getElementById('htab0').style.display = 'block';
        document.getElementById('htab1').style.display = 'none';
        document.getElementById('htab2').style.display = 'none';

        document.getElementById('htablink0').className = 'current';
        document.getElementById('htablink1').className = '';
        document.getElementById('htablink2').className = '';
    }
}

function hideorshow(what)
{
    htab0 = document.getElementById('htab0');
    htab1 = document.getElementById('htab1');
    htab2 = document.getElementById('htab2');

    link0 = document.getElementById('htablink0');
    link1 = document.getElementById('htablink1');
    link2 = document.getElementById('htablink2');

    if (what == 0)
    {
        htab0.style.display = 'block';
        htab1.style.display = 'none';
        htab2.style.display = 'none';

        link0.className = 'current';
        link1.className = '';
        link2.className = '';
    }
    else if (what == 1)
    {
        htab0.style.display = 'none';
        htab1.style.display = 'block';
        htab2.style.display = 'none';

        link0.className = '';
        link1.className = 'current';
        link2.className = '';
    }
    else
    {
        htab0.style.display = 'none';
        htab1.style.display = 'none';
        htab2.style.display = 'block';

        link0.className = '';
        link1.className = '';
        link2.className = 'current';
    }
}