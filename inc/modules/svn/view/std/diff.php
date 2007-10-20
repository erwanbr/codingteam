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
# ***** END LICENSE BLOCK *****
//print_r ($diff);
echo '<form action="#">';
////////////////////////////////////////
// Input for change old revision
echo '<div>'._('Old revision:').' <input type="text" name="old" value="'.$old.'" onchange="window.location.href=\'';
if ($_SERVER['SERVER_PORT'] == 80) 
    echo 'http://';
else
    echo 'https://';
echo $_SERVER['HTTP_HOST'].'/svn/diff/\'+ form.old.value +\'/\'+ form.new.value +\'';

$i = $base - 1;
while (isset($this->mod_config->tag[$i]))
{
    echo '/'.$this->mod_config->tag[$i];
    $i++;
}
echo '\'" />'.'';
/////////////////////////////////////////

/////////////////////////////////////////
// Input for change old revision
echo ''._('New revision:').' <input type="text" name="new" value="'.$new.'" onchange="window.location.href=\'';
if ($_SERVER['SERVER_PORT'] == 80) 
    echo 'http://';
else
    echo 'https://';
echo $_SERVER['HTTP_HOST'].'/svn/diff/\' + form.old.value + \'/\' + form.new.value +\'';

$i = $base - 1;
while (isset($this->mod_config->tag[$i]))
{
    echo '/'.$this->mod_config->tag[$i];
    $i++;
}
echo '\'" />'.'</div>';
//////////////////////////////////////////
echo '</form>';


foreach ($diff as $file){
    $url = $this->page.'/svn';

    echo '<h1 style="text-align:center">';
    $tree = explode('/',substr($file['File'],strlen($ar_rep[$tag]), strlen($file['File'])));
    $i=1;
    foreach ($tree as $level){
        $url.= '/'.$level;
        if (isset($tree[$i])) echo '<a href="'.$url.'">'.$level.'/</a>';
        else echo '<a href="'.str_replace('svn/', 'svn/view/', $url).'">'.$level.'</a>';
        $i++;
    }
    echo '</h1>';

    echo '<br />'._('Rev :').$file['old']._(' to ').$file['new'];

    foreach ($file['Part'] as $part){
        echo '<table style="width:100%">';
        echo '<tr><th style="background:#999999 none repeat scroll 0%;width:10px">'._('Old').'</th>
            <th style="background:#999999 none repeat scroll 0%;width:10px">'._('New').'</th>
            <th style="background:#999999 none repeat scroll 0%;">'._('Code').'</th></tr>';
        $LNum_old = $part['Start-'];
        $LNum_new = $part['Start+'];
        foreach($part['code'] as $line){
            switch (substr($line,0,1)){
                case '-' :
                    echo '<tr>';
                    echo '<td>'.$LNum_old.
                        '</td><td>&nbsp;</td><td style="background:#FFBBBB none repeat scroll 0%;"><pre>'.
                        htmlspecialchars(substr($line,1,strlen($line))).'</pre></td>';
                    $LNum_old++;
                    echo '</tr>';
                    break;
                case '+':
                    echo '<tr>';
                    echo '<td>&nbsp;</td><td>'.$LNum_new.'</td><td style="background:#BBFFBB none repeat scroll 0%;"><pre>'.htmlspecialchars(substr($line,1,strlen($line))).'</pre></td>';
                    $LNum_new++;
                    echo '</tr>';
                    break;
                case '\\':
                    break; //ingore SVN comms
                default:
                    echo '<tr>';
                    echo '<td>'.$LNum_old.'</td><td>'.$LNum_new.'</td><td><pre>'.htmlspecialchars($line).'</pre></td>';
                    $LNum_old++;
                    $LNum_new++;
                    echo '</tr>';
                    break;
            }
        }
         echo '</table>';
    }
}
?>
