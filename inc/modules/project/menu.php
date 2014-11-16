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

class ProjectMenu {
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
        if (!mb_ereg("^[0-9a-z_-]+$", $this->page[2]))
            exit('Error.');

        $project = getClass('projects.projects', $this->ct_db);
        $projects = $project->load($this->page[2], 'dbname');

        if ($projects)
        {
            $this->name = htmlspecialchars($project->getName());
            $this->id = $project->getId();
            $this->dbname = htmlspecialchars($project->getDbname());
            $this->website = htmlspecialchars($project->getWebsite());
            $txt = htmlspecialchars($project->getOneline());
            $this->oneline = map_str($txt, 120);
            $this->logo = htmlspecialchars($project->getLogo());
            $this->scm = $project->getSCM();
            $this->features = $project->getFeatures();

            foreach ($this->views as $key => $value)
            {
                if (!empty($this->features))
                {
                    $exp = explode('_', $this->features);

                    if (!in_array($key, $exp))
                        $this->views[$key] = 'USERFALSE';
                }
            }
        }
        else
            exit('Error.');

        // Page menu
        $file = 'public/upload/projects/'.$this->dbname.'/'.$this->logo;

        if ($this->logo == '!none!')
            $url = 'public/images/icons/project-logo_128.png';
        elseif (file_exists(CT_BASEDIR.'/'.$file))
            $url = 'project/'.$this->dbname.'/upload/'.$this->logo;
        else
            $url = $this->logo;

        $this->pagemenu = '<div id="project">';

        if (!empty($this->website))
            $this->pagemenu .= '<a href="'.$this->website.'"><img src="public/images/icons/web-browser.png" alt="website" class="website" /></a>';

        if ($this->ct_session->isLogged())
        {
            if (is_affiliation($_SESSION['id'], $this->id, $this->ct_db) ||
                is_level($_SESSION['id'], 'administrator', $this->ct_db))
            {
                $this->pagemenu .= '<a href="dashboard/';

                if (isset($this->page[3]) && $this->page[3] == 'download')
                    $this->pagemenu .= 'downloads/';
                elseif (isset($this->page[3]) && $this->page[3] == 'i18n')
                    $this->pagemenu .= 'i18n/';
                elseif (isset($this->page[3]) && $this->page[3] == 'news')
                    $this->pagemenu .= 'news/';
                else
                    $this->pagemenu .= 'edit/';

                $this->pagemenu .= $this->dbname.'" title="'.i18n('Edit this project').'">
                <img src="public/images/icons/settings.png" alt="config" class="website" style="margin-right: 20px;" /></a>';
            }
        }

        $this->pagemenu .= '<a href="project/'.$this->dbname.'">
            <img src="'.$url.'" alt="'.$this->dbname.'" />
            <strong>'.$this->name.'</strong>
            <span>'.$this->oneline.'</span>
          </a>
        </div>

        <div id="menu">';

        $this->pagemenu .= '<ul><li><a></a></li>

        <li><a href="project/'.$this->dbname.'" '.( (!isset($this->page[3])) ? 'class="current"' : '' ).'>
            <img src="public/images/icons/project-homepage.png" alt="project-homepage" />
            <span>'.i18n('Project').'</span>
          </a>
        </li>';

        if ($this->views['timeline'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/timeline" '.
                               ((isset($this->page[3]) && $this->page[3] == 'timeline') ?
                               'class="current"' : '').'>
                               <img src="public/images/icons/project-timeline.png" alt="project-timeline" />
                               <span>'.i18n('Timeline').'</span></a></li>';

        if ($this->views['download'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/download" '.
                               ((isset($this->page[3]) && $this->page[3] == 'download') ?
                               'class="current"' : '').'>
                               <img src="public/images/icons/project-download.png" alt="project-download" />
                               <span>'.i18n('Download').'</span></a></li>';

        if ($this->views['browse'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/browse" '.
                               ((isset($this->page[3]) && $this->page[3] == 'browse') ?
                               'class="current"' : '').'>
                               <img src="public/images/icons/project-code.png" alt="project-code" />
                               <span>'.i18n('Browse the code').'</span></a></li>';

        if ($this->views['bugs'] == 'TRUE' && $this->views['roadmap'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/roadmap" '.
                               ((isset($this->page[3]) && in_array($this->page[3], array('bugs', 'roadmap'))) ?
                               'class="current"' : '').'>
                               <img src="public/images/icons/project-roadmap.png" alt="project-roadmap" />
                               <span>'.i18n('Roadmap').'</span></a></li>';
        elseif ($this->views['bugs'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/bugs" '.
                               ((isset($this->page[3]) && $this->page[3] == 'bugs') ?
                               'class="current"' : '').'>
                               <img src="public/images/icons/project-bug.png" alt="project-bug" />
                               <span>'.i18n('Bug tracker').'</span></a></li>';

        if ($this->views['i18n'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/i18n" '.
                               ((isset($this->page[3]) && $this->page[3] == 'i18n') ?
                               'class="current"' : '').'>
                               <img src="public/images/icons/project-i18n.png" alt="project-i18n" />
                               <span>'.i18n('Internationalization').'</span></a></li>';

        if ($this->views['doc'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/doc" '.
                               ((isset($this->page[3]) && $this->page[3] == 'doc') ?
                               'class="current"' : '').'>
                               <img src="public/images/icons/project-documentation.png" alt="project-documentation" />
                               <span>'.i18n('Documentation').'</span></a></li>';

        if ($this->views['news'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/news" '.
                               ((isset($this->page[3]) && $this->page[3] == 'news') ?
                               'class="current"' : '').'>
                               <img src="public/images/icons/project-news.png" alt="project-news" />
                               <span>'.i18n('News').'</span></a></li>';

        if ($this->views['statistics'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/statistics" '.
                               ((isset($this->page[3]) && $this->page[3] == 'statistics') ?
                               'class="current"' : '').'>
                               <img src="public/images/icons/project-statistics.png" alt="project-statistics" />
                               <span>'.i18n('Statistics').'</span></a></li>';

        if ($this->views['forum'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/forum" '.
                               ((isset($this->page[3]) && $this->page[3] == 'forum') ?
                               'class="current"' : '').'>
                               <img src="public/images/icons/project-forum.png" alt="project-forum" />
                               <span>'.i18n('Forum').'</span></a></li>';

        $this->pagemenu .= '<li><a></a></li></ul>
        </div>';

        return $this->pagemenu;
    }
}
?>