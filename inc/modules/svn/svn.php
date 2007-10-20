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
        return TRUE;
    }
    
    function getPageMenu()
    {
        return TRUE;
    }
    
    function getPageContent()
    {
        // Extract variables
        $tag = @$this->mod_config->tag[0];
        $ar_rep = $this->mod_config->getRepositories();
        
        if (@array_key_exists($tag, $ar_rep))
        {
            // Default revision
            $rev = 0;
            $base = 1;
            require('main/explore.php');
        }
        elseif ($tag == 'diff')
        {
            if (@array_key_exists($this->mod_config->tag[1], $ar_rep)){ //Without specified rev
                $tag = $this->mod_config->tag[1];
                $old = 'PREV'; //Old Rev.
                $new = 'HEAD'; //New Rev.
                $base = 2;
            }
            elseif (@array_key_exists($this->mod_config->tag[2], $ar_rep)){ //With oldest rev specified
                $tag = $this->mod_config->tag[2]; //TAG
                $old = $this->mod_config->tag[1]; //Old Rev.
                $new = 'HEAD'; //New Rev.
                $base = 3;
            }
            elseif (@array_key_exists($this->mod_config->tag[3], $ar_rep)){ //With specified rev
                $tag = $this->mod_config->tag[3]; //TAG
                $old = $this->mod_config->tag[1]; //Old Rev.
                $new = $this->mod_config->tag[2]; //New Rev.
                $base = 4;
            }
            require('main/diff.php');
        }
        elseif($tag == 'view')
        {
            if (@array_key_exists($this->mod_config->tag[1], $ar_rep))
            {
                $tag = $this->mod_config->tag[1];
                $rev = 0;
                $base = 2;
                require('main/view.php');
            }
            elseif(@array_key_exists($this->mod_config->tag[2], $ar_rep))
            {
                $tag = $this->mod_config->tag[2];
                $rev = $this->mod_config->tag[1];
                $base = 3;
                require('main/view.php');
            }
            
        }
        elseif (@array_key_exists($this->mod_config->tag[1], $ar_rep))
        {
            // Specific revision
            $rev = $tag;
            $tag = $this->mod_config->tag[1];
            $base = 2;
            require('main/explore.php');
        }
        else {
            // Show that if no project spécified
            require('main/default.php');
        }
    }
}
?>
