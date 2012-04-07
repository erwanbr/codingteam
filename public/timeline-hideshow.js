window.onload = function onload()
{
    document.getElementById('formconf').style.display='none';
}

function hideorshow()
{
    formconf = document.getElementById('formconf');

    if (formconf.style.display == 'none')
        formconf.style.display = 'block';
    else
        formconf.style.display = 'none';
}