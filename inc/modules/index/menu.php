<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2014 Erwan Briand <erwan@codingteam.net>
//
//   This program is free software: you can redistribute it and/or modify it
//   under the terms of the GNU Affero General Public License as published by
//   the Free Software Foundation, version 3 only.
//
//   This program is distributed in the hope that it will be useful, but
//   WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY
//   or FITNESS FOR A PARTICULAR PURPOSE. See the GNU Affero General Public
//   License for more details.
//
//   You should have received a copy of the GNU Affero General Public License
//   along with this program. If not, see <http://www.gnu.org/licenses/>.

class IndexMenu {
    private $ct_db, $lang, $ct_session, $page, $xmlmodule;
    public $notepadmenu, $pagemenu;

    function __construct($db, $lang, $session, $page, $xmlmodule)
    {
        // Acces to database
        $this->ct_db = $db;
        $this->lang = $lang;
        $this->ct_session = $session;
        $this->page = $page;
        $this->xmlmodule = $xmlmodule;

        $views = array();
        foreach ($this->xmlmodule as $view)
            $views[(string) $view['name']] = (string) $view['active'];

        // Notepad menu
        $this->notepadmenu = array('module' => 'index',
                                   'link' => 'index',
                                   'title' => i18n('Projects list'),
                                   'position' => 0,
                                   'force_login' => FALSE);

        // Page menu
        $this->pagemenu .= '';
    }

    function getNotepadMenu()
    {
        return $this->notepadmenu;
    }

    function getPageMenu($page_title)
    {
        $this->pagemenu .= '
            <div id="header_page_content_title">
              <a href="index"><img src="public/images/logos/ct_cube_material.png" alt="projects list" class="project" /><img src="public/images/icons/goback.png" alt="" class="back" /></a>
              <h1 class="project">'.i18n('Projects list').'</h1>
            </div>';

        return $this->pagemenu;
    }
}
?>
