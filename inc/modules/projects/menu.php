<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2008 CodingTeam (See AUTHORS and THANKS for details)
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

class ProjectsMenu {
    private $db, $lang, $session, $page, $xmlmodule;
    public $notepadmenu, $pagemenu;
    
    function __construct($db, $lang, $session, $page, $xmlmodule)
    {
        // Acces to database
        $this->ct_db = $db;
        $this->lang = $lang;
        $this->session = $session;
        $this->page = $page;
        $this->xmlmodule = $xmlmodule;

        $views = array();
        foreach ($this->xmlmodule as $view)
            $views[(string) $view['name']] = (string) $view['active'];

        // Notepad menu
        $this->notepadmenu = array('module' => 'projects', 'link' => 'projects', 'title' => _('Projects'), 'position' => 1);

        // Page menu
        $this->pagemenu = '<ul id="rootmenu">';

        if ($views['default'] == 'TRUE')
            $this->pagemenu .= '<li '.( (!isset($this->page[2])) ? 'class="current" style="background-image: url(\'../../public/images/icons/stock/form/stock_form-time-field.png\');"' : '' ).'>
            <a href="projects">'._('Latest projects').'</a></li>';

        if ($views['browse'] == 'TRUE')
            $this->pagemenu .= '<li '.( ($this->page[2] == 'browse') ? 'class="current" style="background-image: url(\'../../public/images/icons/actions/edit-find.png\');"' : '' ).'>
            <a href="projects/browse">'._('Browse all projects').'</a></li>';

        if ($views['tags'] == 'TRUE')
            $this->pagemenu .= '<li '.( ($this->page[2] == 'tags') ? 'class="current" style="background-image: url(\'../../public/images/icons/status/weather-overcast.png\');"' : '' ).'>
            <a href="projects/tags">'._('Tags cloud').'</a></li>';

        if ($views['add'] == 'TRUE')
            $this->pagemenu .= '<li '.( ($this->page[2] == 'add') ? 'class="current" style="background-image: url(\'../../public/images/icons/actions/list-add.png\');"' : '' ).'>
            <a href="projects/add">'._('Add a project').'</a></li>';         

        $this->pagemenu .= '</ul>
        <div style="margin-bottom: 3.0em;">&nbsp;</div>';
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