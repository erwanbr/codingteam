<?php
global $dbname;
$dbname = htmlspecialchars($this->page[2]);

function ptoolbarMenu()
{
}

function pleftMenu()
{
    global $dbname;
    return '<div class="hr"></div>
    <a href="project/'.$dbname.'/todo"><span class="element element16">'._('Todo list').'</span></a>';
}
?>