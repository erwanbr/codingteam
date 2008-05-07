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

class View {
    private $session, $db, $page, $error, $langlist, $lang;
    public $metatags, $maincontent;
    
    function __construct($session, $db, $page, $error, $langlist, $lang)
    {
        // Variables
        $this->ct_session = $session;
        $this->ct_db = $db;
        $this->page = $page;
        $this->error = $error;
        $this->langlist = $langlist;
        $this->lang = $lang;
        
        $this->maincontent = '';

        // Meta tags
        $this->metatags = array('title'       => _('Index'),
                                'feed'         => 'projects',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function showPage()
    {
        global $basedir;
        require($basedir.'/inc/data/categories.php');

        $page = getStaticPage($this->ct_db, 'default');
        $this->project = getClass('projects.projects', $this->ct_db);
        $users = getClass('user', $this->ct_db);

        if ($page)
            $this->maincontent .= '<h3>'.$page['title'].'</h3>'.$page['text'];

        $this->maincontent .= '<div class="center" style="margin-top: 10px;">'.sprintf(_('Registered projects: %s - Registered users: %s'), '<strong>'.$this->project->countProjects().'</strong>', '<strong>'.$users->getUsersNumber().'</strong>').'</div>
        <hr />

        <div style="width: 38%;float: right;">
        <h4>'._('Latest commits').'</h4>
        <ul>';

        global $basedir;
        global $baseurl;
        if (is_file($basedir.'/public/svn/commits.log'))
        {
            $file = fopen($basedir.'/public/svn/commits.log', 'r');

            while (!feof($file))
            {
                $line = fgets($file, 1024);
                $array = explode('/', $line);

                if (!empty($array[0]) && $this->project->load($array[0], 'dbname'))
                {
                    $rev = $array[1];
                    $prev_rev = $array[1] - 1;

                    $cmd = escapeshellcmd('svn log '.$baseurl.'svn/'.$array[0].' -r'.$rev.' --xml');
                    ob_start();
                    passthru($cmd);
                    $xml = ob_get_clean();

                    $simplexml = simplexml_load_string($xml);

                    $project_dbname = htmlspecialchars($this->project->getDbname());
                    $project_name = htmlspecialchars($this->project->getName());

                    $user_name = htmlspecialchars($simplexml->logentry->author);
                    $commit_log = htmlspecialchars($simplexml->logentry->msg);

                    $this->maincontent .= '<li style="background: #F8F8FF;"><a href="project/'.$project_dbname.'/svn/diff/'.$prev_rev.'/'.$rev.'"><strong>'.map_str($commit_log, 35).'</strong></a><br />
                    <span style="font-style: italic;color: #8e8e8e;font-size: 0.8em;">
                    '.sprintf(_('Revision %s commited by %s on %s'), $rev, '<a href="users/show/'.$user_name.'">'.$user_name.'</a>', '<strong>'.$project_name.'</strong>').'</span></li>';

                    $this->project->unload();
                }
            }
            fclose($file);
        }

        $this->maincontent .= '</ul>
        </div>
        
        <div style="width: 60%;">
        <h4>'._('Projects news').'</h4>
        <ul>';

        $news = getClass('project.news', $this->ct_db);
        $list = $news->getGlobalLastNews();

        for ($i=0; $i<count($list); $i++)
        {
            $this->project->load($list[$i]['projectid']);
            $project_dbname = htmlspecialchars($this->project->getDbname());
            $project_name = htmlspecialchars($this->project->getName());

            $user = getUser($list[$i]['authorid'], $this->ct_db);
            $user_name = htmlspecialchars($user->getNickname());

            $this->maincontent .= '<li style="background: #F8F8FF;"><a href="project/'.$project_dbname.'/news/show/'.$list[$i]['id'].'-'.htmlspecialchars($list[$i]['link']).'"><strong>'.map_str(htmlspecialchars($list[$i]['title']), 70).'</strong></a><br />
            <span style="font-style: italic;color: #8e8e8e;font-size: 0.8em;">
            '.sprintf(_('Written by %s on %s'), '<a href="users/show/'.$user_name.'">'.$user_name.'</a>', i18nDate($list[$i]['datetime'], $this->lang)).' - <strong>'.$project_name.'</strong></span></li>';

            $this->project->unload();
        }

        $this->maincontent .= '</ul>
        </div>
        <div style="margin-top: 15px;width: 100%;"><h4>'._('Projects categories').'</h4>
        <ul>';

        asort ($categories);
        foreach ($categories as $key => $value)
        {
            $catarray = explode('-', $key);
            
            if (empty($catarray[1]))
                $this->maincontent .= '<li style="float: left;width: 31%;"><a href="projects/browse/category/'.$key.'">'.$value.'</a></li>';
        }

        $this->maincontent .= '</ul>
        </div>
        <div style="float: right;padding: 15px 5px 5px 5px;clear: left;width: 48%;"><h4>'._('Most downloaded projects').'</h4>
        <table style="width: 100%;">
        <thead><tr>
        <th>'._('Project name').'</th>
        <th style="width: 20%;">'._('Downloads').'</th>
        </tr></thead>
        <tfoot>
        <tr><td colspan="2" style="text-align: right;font-weight: bold;"><a href="projects/browse/downloads:desc">'._('More »').'</a></td></tr>        
        </tfoot>
        <tbody>';

        $projects_list = $this->project->listProjects(array('is_valid' => TRUE), 'downloads DESC', 5);

        for ($i=0; $i<=count($projects_list); $i++)
            if (!empty($projects_list[$i]['dbname']))
            {
                $projectdbname = htmlspecialchars($projects_list[$i]['dbname']);
                $projectname = htmlspecialchars($projects_list[$i]['name']);
                $this->maincontent .= '<tr>
                <td><a href="project/'.$projectdbname.'/download">'.$projectname.'</a></td>
                <td class="center"><strong>'.$projects_list[$i]['downloads'].'</strong></td>
                </tr>';
            }

        $this->maincontent .= '</tbody>
        </table>
        </div>
        
        <div style="padding: 15px 5px 5px 5px;clear: left;width: 48%;"><h4>'._('Latest projects').'</h4>
        <table style="width: 100%;">
        <thead><tr>
        <th>'._('Project name').'</th>
        <th style="width: 20%;">'._('Registered').'</th>
        </tr></thead>
        <tfoot>
        <tr><td colspan="2" style="text-align: right;font-weight: bold;"><a href="projects/browse">'._('More »').'</a></td></tr>        
        </tfoot>
        <tbody>';

        $projects_list = $this->project->listProjects(array('is_valid' => TRUE), 'id DESC', 5);

        for ($i=0; $i<=count($projects_list); $i++)
            if (!empty($projects_list[$i]['dbname']))
            {
                $project = htmlspecialchars($projects_list[$i]['dbname']);
                $projectname = htmlspecialchars($projects_list[$i]['name']);
                $this->maincontent .= '<tr>
                <td><a href="project/'.$project.'">'.$projectname.'</a></td>
                <td class="center"><strong>'.i18nDate(mb_substr($projects_list[$i]['date'], 0, 10), $this->lang).'</strong></td>
                </tr>';
            }

        $this->maincontent .= '</tbody>
        </table>

        <div class="feed" style="background-image: url(\'public/images/feed.png\');">
        <spanclass="button">'.sprintf(
        _('Feed subscription: %s or %s.'), '<a href="rss/projects">'._('RSS').'</a>',
        '<a href="atom/projects">'._('Atom').'</a>').'</span>
        </div>

        </div>';

        return $this->maincontent;
    }
}
?>