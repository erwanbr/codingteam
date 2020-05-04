global_tabs_array = new Array();

function start_notepad(prefix, array)
{
    var tabs_title = new Array();
    var tabs_content = new Array();
    var tabs_array = array;

    for (var i=0; i<array.length; i++)
    {
        var value = array[i];

        tabs_title[value] = prefix + 'link' + i;
        tabs_content[value] = prefix + i;
    } 

    global_tabs_array[prefix] = new Array(tabs_array, tabs_content, tabs_title);

    var current = window.location.hash.substring(1);
    if (current == '')
        current = array[0];

    toggle_show(prefix, current);
}

function toggle_show(prefix, new_current)
{
    var tabs_title = global_tabs_array[prefix][2];
    var tabs_content = global_tabs_array[prefix][1];
    var tabs_array = global_tabs_array[prefix][0];

    var current = new_current;

    for(var key in tabs_array)
    {
        var value = tabs_array[key];

        if (value == current)
        {
            document.getElementById(tabs_title[value]).className = 'current';
            document.getElementById(tabs_content[value]).style.display = 'block';
        }
        else
        {
            document.getElementById(tabs_title[value]).className = '';
            document.getElementById(tabs_content[value]).style.display = 'none';
        }
    }
}
