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

class Config {
    private $name;
    public $title, $meta, $tag;
    public $theme="std";

    function __construct()
    {
        // Module name
        $this->name = 'SVN';
        
        // Get all args
        $this->tag = array();
        $pagetag = explode('/', $_SERVER['REQUEST_URI']);
        $i = 0;
        foreach ($pagetag as $tag_ => $value)
        {
            if ($i >= 3)
                array_push($this->tag, $value);   

            $i ++;
        }
    }
    
    function getRepositories()
    {
        global $basedir;
        $svnlist = array();
        $dir = $basedir.'/public/svn/';
        $svndir = opendir($dir);
        while ($depot = readdir($svndir))
            if ($depot != '.' && $depot != '..' && $depot != '.htaccess' && $depot != '.svn')
                $svnlist[$depot] = $dir;

        return $svnlist;
    }
    function getThemeFiles($file){
        global $basedir;
          return $basedir.'/inc/modules/svn/view/'.$this->theme.'/'.$file.'.php';      
    }

}
?>
