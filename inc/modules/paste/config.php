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
    private $name, $page;
    public $title, $meta, $tag, $lang;
    public $data, $content, $menu;

    function __construct($page)
    {
        // Module name
        $this->name = 'paste';
        
        // Get all args
        $this->tag = array();
        $pagetag = explode('/', $page);
        $i = 0;
        foreach ($pagetag as $tag_ => $value)
        {
            if ($i >= 3)
                array_push($this->tag, $value);   

            $i ++;
        }
        $this->lang = $pagetag[1];
        
        // Set content
        $this->content = $this->setdynamicvalues('main');
        
        // Set menu
        $this->menu = $this->setdynamicvalues('menu');
        
        // Set data
        $this->data = $this->setdynamicvalues('data');
    }

    function setdynamicvalues($type)
    {
        // List files
        $mainviews = array();
        if ($handle = opendir(dirname(__FILE__).'/'.$type))
        {
            while (false !== ($file = readdir($handle)))
            {
                $file_ = dirname(__FILE__).'/'.$type.'/'.$file;
                if (is_file($file_))
                    array_push($mainviews, $file_);
            }
            closedir($handle);
        }
        
        if (empty($this->tag[0]))
            $file = dirname(__FILE__).'/'.$type.'/default.php';
        else
            $file = dirname(__FILE__).'/'.$type.'/'.$this->tag[0].'.php'; 

        // Set the returned file
        if (in_array($file, $mainviews))
            return $file;
        else
            return FALSE;
    }

}
?>
