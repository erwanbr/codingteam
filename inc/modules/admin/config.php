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

class Config {
    private $name, $page;
    public $lang, $data, $content, $menu;

    function __construct($page)
    {
        // Module name
        $this->name = 'admin';
        $this->page = $page[3];
        $this->lang = $page[1];

        $file = dirname(__FILE__).'/../'.$this->page.'/_admin/'.$page[4].'.php';

        if (empty($this->page))
            $this->content = dirname(__FILE__).'/main/default.php';
        elseif (!empty($page[4]) and is_file($file))
            $this->content = $file;
        else
            exit('Error.');
        
        $this->data = dirname(__FILE__).'/data/default.php';
        $this->menu = dirname(__FILE__).'/menu/default.php';
    }

}
?>