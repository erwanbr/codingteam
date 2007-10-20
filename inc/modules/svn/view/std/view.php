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

/////////////////////////////////////////
// Input for change revision
echo ''._('Show revision:').' <input type="text" name="rev" value="'.$rev.'" onchange="window.location.href=\'';
if ($_SERVER['SERVER_PORT'] == 80) 
    echo 'http://';
else
    echo 'https://';
echo $_SERVER['HTTP_HOST'].'/svn/view/\' + this.value + \'';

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
            echo 'http://';
        else
            echo 'https://';
            
    echo $_SERVER['HTTP_HOST'].'/svn';

    if ($rev != 0)
        echo '/'.$rev;
        
    echo $path.'">'.$this->mod_config->tag[$i];
    echo '/</a>';
    }
    else 
        echo $this->mod_config->tag[$i];
    $i++;
}

if ($rev != 0)
    echo '(Rev '.$rev.')';
echo '</h1>';

echo '<div><a href="/svn/diff'.$path.'">'._('Show diff with the last revision').'</a></div>';


echo '<div class="code">';

$geshi->enable_line_numbers(GESHI_FANCY_LINE_NUMBERS, 2);
$geshi->set_line_style('background: #fcfcfc;', 'background: #f0f0f0;');
$geshi->set_tab_width(4);

if ($file==false){
    echo '<h1>'._('Error with this file').'</h1>';
}
else
    echo $geshi->parse_code();

echo '</div>';

?>
