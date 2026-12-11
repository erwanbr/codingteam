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
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $dbname,
           $features,
           $id,
           $logo,
           $name,
           $oneline,
           $scm,
           $views,
           $website;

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

    function getPageMenu($page_title)
    {
        // Project name
        if (!preg_match('/^[0-9a-z_-]+$/D', $this->page[2]))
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

        // Number of open tickets in the tasks manager
        $project_bugs = getClass('project.bugs', $this->ct_db);
        $all = $project_bugs->count(array('projectid' => $this->id));
        $res = $project_bugs->count(array('projectid' => $this->id, 'status' => 'resolved')) + $project_bugs->count(array('projectid' => $this->id, 'status' => 'rejected'));
        $opentickets = $all - $res;

        // Number of topics in the forum
        $forum = getClass('project.forum', $this->ct_db);
        $messages_global = $forum->countTopics('global', $this->id);
        $messages_userscomments = $forum->countTopics('userscomments', $this->id);
        $messages_developement = $forum->countTopics('developement', $this->id);
        $messages_help = $forum->countTopics('help', $this->id);
        $messages_total = ($messages_global +
                           $messages_userscomments +
                           $messages_developement +
                           $messages_help);

        // Page menu
        $file = 'public/upload/projects/'.$this->dbname.'/'.$this->logo;

        if ($this->logo == '!none!' || $this->logo === '')
            $url = 'public/images/icons/project-logo_128.png';
        elseif (is_file(CT_BASEDIR.'/'.$file))
            $url = 'project/'.$this->dbname.'/upload/'.$this->logo;
        else
            $url = $this->logo;

        $this->pagemenu = '<ul>
        <li><a href="project/'.$this->dbname.'" '.((!isset($this->page[3]) || in_array($this->page[3], array('news', 'doc', 'statistics'))) ? 'class="current"' : '').' />'.i18n('Project').'</a></li>';

        if ($this->views['timeline'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/timeline" '.((isset($this->page[3]) && $this->page[3] == 'timeline') ? 'class="current"' : '').' />'.i18n('Timeline').'</a></li>';

        if ($this->views['download'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/download" '.((isset($this->page[3]) && $this->page[3] == 'download') ? 'class="current"' : '').' />'.i18n('Download').'</a></li>';

        if ($this->views['browse'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/browse" '.((isset($this->page[3]) && $this->page[3] == 'browse') ? 'class="current"' : '').' />'.i18n('Source code').'</a></li>';

        if ($this->views['roadmap'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/roadmap" '.((isset($this->page[3]) && in_array($this->page[3], array('bugs', 'roadmap', 'board'))) ? 'class="current"' : '').' >'.i18n('Tasks').(($opentickets > 0) ? '&nbsp;<span class="info">'.$opentickets.'</span></a></li>' : '</a></li>');

        if ($this->views['i18n'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/i18n" '.((isset($this->page[3]) && $this->page[3] == 'i18n') ? 'class="current"' : '').' />'.i18n('Internationalization').'</a></li>';

        if ($this->views['forum'] == 'TRUE')
            $this->pagemenu .= '<li><a href="project/'.$this->dbname.'/forum" '.((isset($this->page[3]) && $this->page[3] == 'forum') ? 'class="current"' : '').' />'.i18n('Discussions').(($messages_total > 0) ? '&nbsp;<span class="info">'.$messages_total.'</span>' : '').'</a></li>';

        if ($this->ct_session->isLogged())
        {
            if (is_affiliation($_SESSION['id'], $this->id, $this->ct_db) ||
                is_level($_SESSION['id'], 'administrator', $this->ct_db))
            {
                $this->pagemenu .= '<li><a href="dashboard/';

                if (isset($this->page[3]) && $this->page[3] == 'download')
                    $this->pagemenu .= 'downloads/';
                elseif (isset($this->page[3]) && $this->page[3] == 'i18n')
                    $this->pagemenu .= 'i18n/';
                elseif (isset($this->page[3]) && $this->page[3] == 'news')
                    $this->pagemenu .= 'news/';
                else
                    $this->pagemenu .= 'edit/';

                $this->pagemenu .= $this->dbname.'"><i class="fas fa-edit fa-fw"></i> '.i18n('Edit').'</a></li>';
            }
        }
        $this->pagemenu .= '</ul>';

        $additional = '';
        if (isset($this->page[3]))
        {
            if (in_array($this->page[3], array('news', 'doc', 'statistics')))
                $additional = '
                <div id="page_menu">
                  <ul>
                    <li><a href="project/'.$this->dbname.'" '.(!isset($this->page[3]) ? 'class="current"' : '').'>'.i18n('Homepage').'</a></li>
                    '.(($this->views['news'] == 'TRUE') ? '<li><a href="project/'.$this->dbname.'/news" '.(($this->page[3] == 'news') ? 'class="current"' : '').'>'.i18n('News').'</a></li>' : '').'
                    '.(($this->views['doc'] == 'TRUE') ? '<li><a href="project/'.$this->dbname.'/doc" '.(($this->page[3] == 'doc') ? 'class="current"' : '').'>'.i18n('Documentation').'</a></li>' : '').'
                    '.(($this->views['statistics'] == 'TRUE') ? '<li><a href="project/'.$this->dbname.'/statistics" '.(($this->page[3] == 'statistics') ? 'class="current"' : '').'>'.i18n('Statistics').'</a></li>' : '').'
                  </ul>
                </div>';
            elseif ($this->page[3] == 'timeline')
                $additional = '
                <div id="page_menu">
                  <ul>
                    <li><a href="project/'.$this->dbname.'/timeline" '.(($_GET == array()) ? 'class="current"' : '').'>'.i18n('Everything').'</a></li>
                    <li><a href="project/'.$this->dbname.'/timeline/?download=1&news=1" '.(($_GET == array('download' => '1', 'news' => '1')) ? 'class="current"' : '').'>'.i18n('Official updates').'</a></li>
                    <li><a href="project/'.$this->dbname.'/timeline/?bugs=1&bugs-updates=1" '.(($_GET == array('bugs' => '1', 'bugs-updates' => '1')) ? 'class="current"' : '').'>'.i18n('Tasks').'</a></li>
                    <li><a href="project/'.$this->dbname.'/timeline/?forum=1&forum-answers=1" '.(($_GET == array('forum' => '1', 'forum-answers' => '1')) ? 'class="current"' : '').'>'.i18n('Discussions').'</a></li>
                  </ul>
                </div>';
            elseif (in_array($this->page[3], array('bugs', 'roadmap', 'board')))
                $additional = '
                <div id="page_menu">
                  <ul>
                    <li><a href="project/'.$this->dbname.'/roadmap" '.(($this->page[3] == 'roadmap') ? 'class="current"' : '').'>'.i18n('Roadmap').'</a></li>
                    <li><a href="project/'.$this->dbname.'/board" '.(($this->page[3] == 'board') ? 'class="current"' : '').'>'.i18n('Board').'</a></li>
                    <li><a href="project/'.$this->dbname.'/bugs/?nbbugs=30&active=1&waiting=1&unconfirmed=1" '.(($this->page[3] == 'bugs' && !isset($this->page[4])) ? 'class="current"' : '').'>'.i18n('Tasks').'</a></li>
                    <li><a href="project/'.$this->dbname.'/bugs/add" '.((isset($this->page[4]) && $this->page[4] == 'add') ? 'class="current"' : '').'>'.i18n('Create a ticket').'</a></li>
                  </ul>
                </div>';
            /* TODO: move this.
            elseif ($this->page[3] == 'doc')
            {
                if (empty($this->page[4]))
                    $pagename = 'HomePage';
                elseif (in_array($this->page[4], array('edit', 'log', 'diff')))
                    $pagename = $this->page[5];
                else
                    $pagename = $this->page[4];

                $additional = '
                <div id="page_menu">
                  <ul>
                    <li><a href="project/'.$this->dbname.'/doc/'.$pagename.'" '.((!isset($this->page[5])) ? 'class="current"' : '').'>'.$pagename.'</a></li>
                    <li><a href="project/'.$this->dbname.'/doc/edit/'.$pagename.'" '.((isset($this->page[4]) && $this->page[4] == 'edit') ? 'class="current"' : '').'>'.i18n('Edit').'</a></li>
                    <li><a href="project/'.$this->dbname.'/doc/log/'.$pagename.'" '.((isset($this->page[4]) && $this->page[4] == 'log') ? 'class="current"' : '').'>'.i18n('History').'</a></li>
                  </ul>
                </div>';
            }
            */
            elseif ($this->page[3] == 'forum')
                $additional = '
                <div id="page_menu">
                  <ul>
                    <li><a href="project/'.$this->dbname.'/forum/category/global" '.((isset($this->page[5]) && $this->page[5] == 'global') ? 'class="current"' : '').'>'.i18n('Global').' '.(($messages_global > 0) ? '<span class="info">'.$messages_global.'</span>' : '').'</a></li>
                    <li><a href="project/'.$this->dbname.'/forum/category/userscomments" '.((isset($this->page[5]) && $this->page[5] == 'userscomments') ? 'class="current"' : '').'>'.i18n('Users comments').' '.(($messages_userscomments > 0) ? '<span class="info">'.$messages_userscomments.'</span>' : '').'</a></li>
                    <li><a href="project/'.$this->dbname.'/forum/category/developement" '.((isset($this->page[5]) && $this->page[5] == 'developement') ? 'class="current"' : '').'>'.i18n('Developement').' '.(($messages_developement > 0) ? '<span class="info">'.$messages_developement.'</span>' : '').'</a></li>
                    <li><a href="project/'.$this->dbname.'/forum/category/help" '.((isset($this->page[5]) && $this->page[5] == 'help') ? 'class="current"' : '').'>'.i18n('Help').' '.(($messages_help > 0) ? '<span class="info">'.$messages_help.'</span>' : '').'</a></li>
                    <li><a href="project/'.$this->dbname.'/forum/add" '.((isset($this->page[4]) && $this->page[4] == 'add') ? 'class="current"' : '').'>'.i18n('Create a topic').'</a></li>
                  </ul>
                </div>';
            /* TODO: move this.
            elseif ($this->page[3] == 'statistics')
                $additional = '
                <div id="page_menu">
                  <ul>
                    <li><a href="project/'.$this->dbname.'/forum/statistics" '.((!isset($this->page[5])) ? 'class="current"' : '').'>'.i18n('Overview').'</a></li>
                    <li><a href="project/'.$this->dbname.'/forum/statistics/sourcecode" '.((isset($this->page[5]) && $this->page[5] == 'sourcecode') ? 'class="current"' : '').'>'.i18n('Source code').'</a></li>
                  </ul>
                </div>';
            */
            else
                $additional = '<div id="page_nomenu">&nbsp;</div>';
        }
        else
            $additional = '
                <div id="page_menu">
                  <ul>
                    <li><a href="project/'.$this->dbname.'" class="current">'.i18n('Homepage').'</a></li>
                    <li><a href="project/'.$this->dbname.'/news">'.i18n('News').'</a></li>
                    <li><a href="project/'.$this->dbname.'/doc">'.i18n('Documentation').'</a></li>
                    <li><a href="project/'.$this->dbname.'/statistics">'.i18n('Statistics').'</a></li>
                  </ul>
                </div>';


        return array(// Module menu
                     $this->pagemenu,
                     // Page title and URL
                     array('project/'.$this->dbname, $this->name),
                     // Additional menu
                     $additional,
                     // Page logo
                     $url
                     );
    }
}
?>
