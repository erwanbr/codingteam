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

class ProjectMenu {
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

        $this->views = array();
        foreach ($this->xmlmodule as $view)
            $this->views[(string) $view['name']] = (string) $view['active'];

        // Notepad menu
        $this->notepadmenu = '';
    }

    function getNotepadMenu()
    {
        return $this->notepadmenu;
    }

    function getPageMenu()
    {
        // Project name
        if (!ereg("^[0-9a-z_-]+$", $this->page[2]))
            exit('Error.');

        $project = getClass('projects.projects', $this->ct_db);
        $projects = $project->load($this->page[2], 'dbname');

        if ($projects)
        {
            $this->name = htmlspecialchars($project->getName());
            $this->dbname = htmlspecialchars($project->getDbname());
            $this->website = htmlspecialchars($project->getWebsite());
            $this->oneline = htmlspecialchars($project->getOneline());
        }
        else
            exit('Error.');

        // Page menu
        $this->pagemenu = '<strong style="margin-top: 10px;float: left;">'.$this->name.'</strong>';

        if (!empty($this->website))
            $this->pagemenu .= '<div class="feed" style="min-height: 16px;margin-top: 10px;padding-right: 20px;background-image: url(\'public/images/icons/apps/web-browser.png\');">
            <a href="'.$this->website.'">'.i18n('Website').'</a>
            </div>';
        else
            $this->pagemenu .= '<div style="height: 26px;">&nbsp;</div>';

        $this->pagemenu .= '<ul id="rootmenu">
                            <li '.( (!isset($this->page[3])) ?
                           'class="current"><a href="project/'.$this->dbname.'"><img src="public/images/icons/places/user-desktop.png" style="float: left;padding-right: 5px;" />' :
                           '><a href="project/'.$this->dbname.'">' ).i18n('Project').'</a></li>';

        if ($this->views['timeline'] == 'TRUE')
            $this->pagemenu .= '<li '.( ($this->page[3] == 'timeline') ?
                               'class="current"><a href="project/'.$this->dbname.'/timeline"><img src="public/images/icons/stock/form/stock_form-time-field.png" style="float: left;padding-right: 5px;" />' :
                               '><a href="project/'.$this->dbname.'/timeline">' ).i18n('Timeline').'</a></li>';

        if ($this->views['download'] == 'TRUE')
            $this->pagemenu .= '<li '.( ($this->page[3] == 'download') ?
                               'class="current"><a href="project/'.$this->dbname.'/download"><img src="public/images/icons/actions/go-bottom.png" style="float: left;padding-right: 5px;" />' :
                               '><a href="project/'.$this->dbname.'/download">' ).i18n('Download').'</a></li>';

        global $baseurl;
        if ($this->views['browse'] == 'TRUE')
            $this->pagemenu .= '<li '.( ($this->page[3] == 'browse') ?
                               'class="current"><a href="project/'.$this->dbname.'/browse"><img src="public/images/icons/places/folder-remote.png" style="float: left;padding-right: 5px;" />' :
                               '><a href="project/'.$this->dbname.'/browse">' ).i18n('Code').' <img src="public/images/dropdown.png" alt="dropdown" /></a>
                                  <ul class="submenu">
                                    <li><a href="svn/'.$this->dbname.'">'.i18n('Repository').'</a></li>
                                    <li><a href="project/'.$this->dbname.'/browse"><strong>'.i18n('Browse the code').'</strong></a></li>
                                  </ul>
                                </li>';

        if ($this->views['bugs'] == 'TRUE')
            $this->pagemenu .= '<li '.( (in_array($this->page[3], array('bugs', 'roadmap', 'todo'))) ?
                               'class="current"><a href="project/'.$this->dbname.'/bugs"><img src="public/images/icons/categories/preferences-system.png" style="float: left;padding-right: 5px;" />' :
                               '><a href="project/'.$this->dbname.'/bugs">' ).i18n('Tracker').' <img src="public/images/dropdown.png" alt="dropdown" /></a>
                                   <ul class="submenu">
                                    '.( ($this->views['roadmap'] == 'TRUE') ? '<li><a href="project/'.$this->dbname.'/roadmap">'.i18n('Roadmap').'</a></li>' : '' ).'
                                    '.( ($this->views['todo'] == 'TRUE') ? '<li><a href="project/'.$this->dbname.'/todo">'.i18n('Todo list').'</a></li>' : '' ).'
                                    <li><a href="project/'.$this->dbname.'/bugs">'.i18n('Bugs list').'</a></li>
                                    <li><a href="project/'.$this->dbname.'/bugs/add"><strong>'.i18n('Report a bug').'</strong></a></li>
                                  </ul>
                                </li>';

        if ($this->views['translations'] == 'TRUE')
            $this->pagemenu .= '<li '.( ($this->page[3] == 'translations') ?
                                        'class="current"><a href="project/'.$this->dbname.'/translations"><img src="public/images/icons/apps/preferences-desktop-locale.png" style="float: left;padding-right: 5px;" />' :
                                        '><a href="project/'.$this->dbname.'/translations">' ).i18n('Translation').'</a></li>';

        if ($this->views['doc'] == 'TRUE')
            $this->pagemenu .= '<li '.( (in_array($this->page[3], array('doc', 'screenshots', 'news'))) ?
                               'class="current"><a href="project/'.$this->dbname.'/doc"><img src="public/images/icons/apps/accessories-dictionary.png" style="float: left;padding-right: 5px;" />' :
                               '><a href="project/'.$this->dbname.'/doc">' ).i18n('Documentation').' <img src="public/images/dropdown.png" alt="dropdown" /></a>
                                  <ul class="submenu">
                                    '.( ($this->views['screenshots'] == 'TRUE') ? '<li><a href="project/'.$this->dbname.'/screenshots">'.i18n('Screenshots').'</a></li>' : '' ).'
                                    '.( ($this->views['screenshots'] == 'TRUE') ? '<li><a href="project/'.$this->dbname.'/news"><strong>'.i18n('News').'</strong></a></li>' : '' ).'
                                    <li><a href="project/'.$this->dbname.'/doc"><strong>'.i18n('View the documentation').'</strong></a></li>
                                  </ul>
                                </li>';

        if ($this->views['forum'] == 'TRUE')
            $this->pagemenu .= '<li '.( ($this->page[3] == 'forum') ?
                               'class="current"><a href="project/'.$this->dbname.'/forum"><img src="public/images/icons/actions/mail-reply-all.png" style="float: left;padding-right: 5px;" />' :
                               '><a href="project/'.$this->dbname.'/forum">' ).i18n('Forum').' <img src="public/images/dropdown.png" alt="dropdown" /></a>
                                  <ul class="submenu">
                                    <li><a href="project/'.$this->dbname.'/forum/category/help">'.i18n('Help').'</a></li>
                                    <li><a href="project/'.$this->dbname.'/forum/category/developement">'.i18n('Developement').'</a></li>
                                    <li><a href="project/'.$this->dbname.'/forum/category/userscomments">'.i18n('Users comments').'</a></li>
                                    <li><a href="project/'.$this->dbname.'/forum/category/global">'.i18n('Global').'</a></li>
                                    <li><a href="project/'.$this->dbname.'/forum/add"><strong>'.i18n('Post a new topic').'</strong></a></li>
                                  </ul>
                                </li>';

        if ($this->views['jabber'] == 'TRUE')
            $this->pagemenu .= '<li '.( ($this->page[3] == 'jabber') ?
                               'class="current"><a href="project/'.$this->dbname.'/jabber"><img src="public/images/icons/apps/im-jabber.png" style="float: left;padding-right: 5px;" />' :
                               '><a href="project/'.$this->dbname.'/jabber">' ).i18n('Chat rooms').'</a></li>';

        if ($this->views['statistics'] == 'TRUE')
            $this->pagemenu .= '<li '.( ($this->page[3] == 'statistics') ?
                               'class="current"><a href="project/'.$this->dbname.'/statistics"><img src="public/images/icons/stock/chart/stock_chart-toggle-axes-title.png" style="float: left;padding-right: 5px;" />' :
                               '><a href="project/'.$this->dbname.'/statistics">' ).i18n('Statistics').'</a></li>';

        $this->pagemenu .= '</ul>
        <div style="margin-bottom: 3.0em;">&nbsp;</div>';

        return $this->pagemenu;
    }
}
?>