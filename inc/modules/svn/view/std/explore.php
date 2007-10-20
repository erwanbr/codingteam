<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 CodingTeam Team (See AUTHORS and THANKS for details)
#
#    This program is free software: you can redistribute it and/or modify
#    it under the terms of the GNU General Public License as published by
#    the Free Software Foundation, either version 3 of the License, or
#    (at your option) any later version.
#
#    This program is distributed in the hope that it will be useful,
#    but WITHOUT ANY WARRANTY; without even the implied warranty of
#    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
#    GNU General Public License for more details.
#
#    You should have received a copy of the GNU General Public License
#    along with this program.  If not, see <http://www.gnu.org/licenses/>.
#

/////////////////////////////////////////
// Input for change revision
echo ''._('Show revision:').' <input type="text" name="rev" value="'.$rev.'" onchange="window.location.href=\'';
if ($_SERVER['SERVER_PORT'] == 80) 
    echo 'http://';
else
    echo 'https://';
echo $_SERVER['HTTP_HOST'].'/svn/\' + this.value + \'';

$i = $base - 1;
while (isset($this->mod_config->tag[$i]))
{
    echo '/'.$this->mod_config->tag[$i];
    $i++;
}
echo '\'" />'.'';
//////////////////////////////////////////



// Show the page
echo '<h1 style="text-align: center;">';
$i = $base - 1;

while (isset($this->mod_config->tag[$i]))
{
    $path .= '/'.$this->mod_config->tag[$i];

    if (isset($this->mod_config->tag[$i+1]))
    {
        echo '<a href="';
        if ($_SERVER['SERVER_PORT'] == 80)
            echo "http://";
        else
            echo "https://";
            
        echo $_SERVER['HTTP_HOST'].'/svn';
    
        if ($rev != 0)
            echo '/'.$rev;
            
        echo $path.'">'.$this->mod_config->tag[$i];
        echo '/</a>';
    }
    else 
        echo $this->mod_config->tag[$i].'/';
    $i++;
}



if ($rev != 0)
    echo '(Rev '.$rev.')';
echo '</h1>';


echo '<div><a href="/svn/diff'.$path.'">'._('Show diff with the last revision').'</a></div>';

if (!isset($list['files']))
    echo _('This directory is empty');
else
{
    $i = 0;
    echo '<table style="width:100%">';
    echo '<tr><th style="width:10px">&nbsp;</th><th>'._('File Name').'</th><th>'._('Size').'</th><th>'._('Rev').'</th><th>'._('Date').'</th><th>'._('Author').'</th></tr>';
    // List all files
    foreach ($list['files'] as $file)
    {
        $i++;
        
        if ($i%2==0)echo '<tr style=\'background-color : #EBf0f0\'>';
        else echo '<tr>';
        //Icon        
        echo '<td><img src="public/images/icons/places/'.$file['type'].'.png" alt="'.$file['type'].'"/></td>';
        //File name
        echo '<td><a href="'.get_url($file['type'],$file['name']).'">'.$file['name'].'</a></td>';
        //Size
        echo '<td>'.$file['size'].'</td>';
        //Rev
        echo '<td>'.$file['revision'].'</td>';
        //Date ...     2007-09-30T22:50:00.957925Z
        echo '<td style="text-align : center">'.preg_replace("/(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2}):(\d{2}).(.*)Z/", "$3-$2-$1 $4:$5:$6", $file['date']).'</td>';
        //Author
        echo '<td>'.$file['author'].'</td>';

        echo '</tr>';
    }
    echo '</table>';
}
?>
