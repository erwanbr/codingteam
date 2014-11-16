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

class ProjectsMenu {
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
        $this->notepadmenu = array('module' => 'projects',
                                   'link' => 'projects',
                                   'title' => i18n('Projects'),
                                   'position' => 1,
                                   'force_login' => FALSE);

        // Page menu
        $this->pagemenu = '<div id="menu"><ul><li><a></a></li>';

        if ($views['default'] == 'TRUE')
            $this->pagemenu .= '<li><a href="projects" '.
                               ((!isset($this->page[2])) ?
                               'class="current"' : '').'>
                               <img src="public/images/icons/projects-latest.png" alt="projects" />
                               <span>'.i18n('Latest projects').'</span></a></li>';

        if ($views['browse'] == 'TRUE')
            $this->pagemenu .= '<li><a href="projects/browse" '.
                               ((isset($this->page[2]) && $this->page[2] == 'browse') ?
                               'class="current"' : '').'>
                               <img src="public/images/icons/projects-browse.png" alt="projects-browse" />
                               <span>'.i18n('Browse all projects').'</span></a></li>';

        if ($views['tags'] == 'TRUE')
            $this->pagemenu .= '<li><a href="projects/tags" '.
                               ((isset($this->page[2]) && $this->page[2] == 'tags') ?
                               'class="current"' : '').'>
                               <img src="public/images/icons/project-tags.png" alt="projects-tags" />
                               <span>'.i18n('Tags cloud').'</span></a></li>';

        if ($views['add'] == 'TRUE')
            $this->pagemenu .= '<li><a href="projects/add" '.
                               ((isset($this->page[2]) && $this->page[2] == 'add') ?
                               'class="current"' : '').'>
                               <img src="public/images/icons/user-projectadd.png" alt="projects-add" />
                               <span>'.i18n('Add a project').'</span></a></li>';      

        $this->pagemenu .= '<li><a></a></li></ul></div>';
    }

    function getNotepadMenu()
    {
        return $this->notepadmenu;
    }

    function getPageMenu()
    {
        return $this->pagemenu;
    }
}
?>