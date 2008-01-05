<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 CodingTeam (See AUTHORS and THANKS for details)
#
#    This program is free software: you can redistribute it and/or modify
#    it under the terms of the GNU Affero General Public License as
#    published by the Free Software Foundation, version 3 only.
#
#    This program is distributed in the hope that it will be useful,
#    but WITHOUT ANY WARRANTY; without even the implied warranty of
#    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
#    GNU Affero General Public License for more details.
#
#    You should have received a copy of the GNU Affero General Public License
#    along with this program.  If not, see <http://www.gnu.org/licenses/>.
#
# ***** END LICENSE BLOCK *****

echo '<div id="menu">';
echo '<div class="submenu">';
echo _('Last entries:').'<br />';

$paste = getClass('paste', $this->ct_db, FALSE);
$list = $paste->getLastPaste(5);

if (!$list)
    echo '<i>'._('Not yet.').'</i>';
else
{
    $i = 0;
    while ($i < count($list))
    {
        echo '<a href="'.$this->lang.'/paste/show/'.$list[$i]['id'].'">
                <span class="element element1">'.map_str(htmlspecialchars($list[$i]['title']), 24).'</span></a>';
        $i ++;
    }
}

echo '<div class="hr">&nbsp;</div>';
echo '<a href="'.$this->lang.'/paste/new">
        <span class="element element2">'._('Paste!').'</span></a>';

echo '</div>';
echo '</div>';
?>