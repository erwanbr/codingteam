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

$subdir = '';
$i = $base;
$path = '';

// Get the local dir
while (isset($this->mod_config->tag[$i])){
    $subdir .= $this->mod_config->tag[$i].'/';
    $i++;
}

function get_url($type,$name)
{
    if ($type == 'dir')
        return $_SERVER['REQUEST_URI'].'/'.$name;
    else
        return substr_replace($_SERVER['REQUEST_URI'].'/'.$name, 'svn/view/', stripos($_SERVER['REQUEST_URI'].'/'.$name,'svn/'),4);
}


$dir = $ar_rep[$tag].$this->mod_config->tag[$base-1].'/'.$subdir;

// Get the file list
require('inc/svnsurf.php');
$list = svnsurf::listfiles($dir, $rev);
$info = svnsurf::info($dir);
$log = svnsurf::log($dir,$rev);

?>
