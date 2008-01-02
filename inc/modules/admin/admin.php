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

class Module {
    private $mod_config, $ct_session, $ct_db, $page, $error;
    public $title, $meta, $menu;

    function __construct($ct_session, $ct_db, $page, $error)
    {
        require('config.php');
        $this->mod_config = new Config($page);
        $this->lang = $this->mod_config->lang;
        $this->ct_session = $ct_session;
        $this->ct_db = $ct_db;
        $this->page = $page;
        $this->error = $error;
    }

    function treatForms()
    {
        if (!empty($_POST['adminmodule']))
            require(dirname(__FILE__).'/../'.$_POST['adminmodule'].'/_admin/forms.php');
    }

    function getPageData()
    {
        if ($this->mod_config->data)
        {
            require($this->mod_config->data);
            $data = new Data($this->page, $this->ct_session, $this->error, $this->ct_db);
            $this->title = $data->title;
            $this->meta = $data->meta;
            $this->authorized = $data->authorized;
        }
        else
            exit(_('Error: requested data could not be found.'));
    }

    function getPageMenu()
    {
        if ($this->mod_config->menu)
            require($this->mod_config->menu);
    }

    function getPageContent()
    {
        if ($this->mod_config->content)
            require($this->mod_config->content);
        else
            echo(_('Error: requested main view could not be found.'));
    }
}
?>