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
while (isset($this->mod_config->tag[$i]))
{
    $subdir .= $this->mod_config->tag[$i].'/';
    $i++;
}

$dir = $ar_rep[$tag].$this->mod_config->tag[0].'/'.$subdir;

// Get the file list
require('svnsurf.php');
$list = svnsurf::listfiles($dir, $rev);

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
    echo '(Rev .$rev)';
echo '</h1>';

if (!isset($list['files']))
    echo _('This directory is empty');
else
{
    // List all files
    foreach ($list['files'] as $file)
    {
        echo '<div class="'.$file['type'].'">';
        if ($file['type'] == 'dir')
            echo '<a href="'.$_SERVER['REQUEST_URI'].'/'.$file['name'].'">'.$file['name'].'/</a>'; 
        else 
            echo '<a href="'.str_replace('svn/', 'svn/view/', $_SERVER['REQUEST_URI']).'/'.$file['name'].'">'.$file['name'].'</a>';

        // Show the last modification
        echo '(Rev. '.$file['revision'].')';
        echo '</div>';
    }
}
?>