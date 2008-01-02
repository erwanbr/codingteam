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

if ($handle = opendir(dirname(__FILE__).'/../../'))
{
    $i = 0;
    while (false !== ($file = readdir($handle)))
    {
        $file_ = dirname(__FILE__).'/../../'.$file.'/_admin/menu.php';
        if (is_file($file_))
            $modules[$i] = $file_;

        $i ++;
    }
    closedir($handle);

    sort($modules);

    for ($i=0; $i<count($modules); $i++)
        require($modules[$i]);
}

echo '</div>';
?>
