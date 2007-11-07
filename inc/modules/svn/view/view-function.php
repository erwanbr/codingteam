<?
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
function form_rev($form)
{
    $i = 0;
    echo '<form action="" method="post"><div>'._('Show revision:');
    foreach ($form as $name => $rev){
        if ($i == 1) echo _(' to ');
        echo ' <input type="text" name="'.$name.'" value="'.$rev.'"';
        echo ' /> ';
        $i++;
    }
    echo '&nbsp;<input type="submit" class="submit" value="'._('Submit').'" /></div></form>';
}

function show_title($mod_config,$base,$rev=0)
{
    echo '<h3 style="text-align: center;">';
    $i = $base - 1;
    while (isset($mod_config->tag[$i])){
        $path .= '/'.$mod_config->tag[$i];
        if (isset($mod_config->tag[$i+1])){
            echo '<a href="';
            if ($_SERVER['SERVER_PORT'] == 80)
                echo 'http://';
            else
                echo 'https://';

            echo $_SERVER['HTTP_HOST'].'/'.$mod_config->lang.'/svn';
            if ($rev != 0)
                echo '/'.$rev;

            echo $path.'">'.$mod_config->tag[$i];
            echo '/</a>';
        }
        else
            echo $mod_config->tag[$i];
        $i++;
    }

    if ($rev != 0)
        echo ' (Rev '.$rev.')';
    echo '</h3>';

    return $path;
}

function show_rev_link($rev,$info,$path,$lang)
{
    if (($rev != 0 && $rev != 'HEAD' && $rev <= $info['LastModRev']))
        echo '<div><a href="/'.$lang.'/svn/diff/'.($info['LastModRev']-1).'/'.$rev.$path.'">'._('Last change').'</a></div>';
    else
        echo '<div><a href="/'.$lang.'/svn/diff/'.($info['LastModRev']-1).$path.'">'._('Last change').'</a></div>';
}
function order($a,$b)
{
    return strcmp($a["type"],"dir"); //compare la differance entre le type et 'dir' retourne une valeur numérique
}
?>