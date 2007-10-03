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

echo '<div id="menu">';
echo '<div class="sousmenu">';
echo _('Last entries:').'<br />';

$req4 = $this->ct_db->select('notepad', FALSE, 'title, id', 'ORDER BY id DESC LIMIT 5');
$i = 0;
while ($i < count($req4))
{
    echo '<a href="'.$this->lang.'/paste/show/'.$req4[$i]['id'].'">
            <span class="element element1">'.map_str(htmlspecialchars($req4[$i]['title']), 24).'</span></a>';
    
    $i++;
}
if ($i == 0)
    echo '<i>'._('Not yet.').'</i>';

echo '<div class="hr">&nbsp;</div>';
echo '<a href="'.$this->lang.'/paste/new">
        <span class="element element2">'._('Paste!').'</span></a>';

echo '</div>';
echo '</div>';

function map_str($str, $char)
{
    if (strlen($str) > $char)
        return mb_substr($str, 0, $char).'...';
    else
        return mb_substr($str, 0, $char);
}
?>