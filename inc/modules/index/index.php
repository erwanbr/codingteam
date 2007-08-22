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

class Module {
    private $mod_config;
    public $title, $meta, $menu;
    
    function __construct()
    {
        require('config.php');
        $this->mod_config = new Config();
    }
    
    function treatForms()
    {
        return TRUE;
    }

    function getPageData()
    {
        $this->title = $this->mod_config->title;
        $this->meta = $this->mod_config->meta;
    }

    function getPageMenu()
    {
        $this->menu = '';
    }

    function getPageContent()
    {

        if (empty($this->mod_config->tag[0]))
        {
?>
            <strong>This is la page d'accueil de codingteam</strong><br />
            coucou aux gens qui s'y trouvent !

            <p>&nbsp;</p>

            <p>test</p>

            <p>coucou</p>
<?php        
        }
        elseif ($this->mod_config->tag[0] == 'about')
        {
            echo 'about ct';        
        }
        elseif ($this->mod_config->tag[0] == 'donation')
        {
            echo 'make a donation';
        }

    }
}
?>