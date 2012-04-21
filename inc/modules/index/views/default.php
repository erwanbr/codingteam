<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2012 Erwan Briand <erwan@codingteam.net>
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

class View {
    private $ct_session, $ct_db, $page, $error, $langlist, $lang;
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

        // Meta tags
        $this->metatags = array('title' => i18n('Index'),
                                'feed'  => 'projects');
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'default.tpl';

        $config = getClass('config', $this->ct_db);
        $pagestyle = $config->get('global', 'homepage-style');

        if ($pagestyle == 'enterprise')
        {
            $construct['_homepagestyle_'] = 'enterprise';
            $news_limit = 6;
        }
        else
        {
            $construct['_homepagestyle_'] = 'community';
            $news_limit = 4;
        }

        $this->project = getClass('projects.projects', $this->ct_db);

        // Welcome message
        $page = getStaticPage($this->ct_db, 'default');
        $users = getClass('users.user', $this->ct_db);
        if ($page)
            $construct['static'] = array('title' => $page['title'],
                                         'content' => $page['text']);
        else
            $construct['static'] = FALSE;

        // Statisctics
        $nbu = i18nNumber($users->getUsersNumber(), $this->lang);
        $nbp = i18nNumber($this->project->countProjects(), $this->lang);
        $construct['stats'] = i18n('Registered projects: %(projects)s - '.
                                   'Registered users: %(users)s',
                              array('projects' => '<strong>'.$nbp.'</strong>',
                                    'users' => '<strong>'.$nbu.'</strong>'));

        // Latest commits
        $i = 0;
        $commits = getClass('projects.commits', $this->ct_db);
        $commits_list = $commits->getLatests(FALSE, 8);
        $commits = array();
        foreach ($commits_list as $commit)
        {
            $this->project->load($commit['projectid']);
            $project_name = htmlspecialchars($this->project->getName());
            $project_dbname = htmlspecialchars($this->project->getDbname());

            $valid = $this->project->getValidity();
            $private = $this->project->getPrivacy();

            if (!$valid || $private)
            {
                $this->project->unload();
                continue;
            }

            if ($i >= 4)
            {
                $this->project->unload();
                break;
            }

            if ($this->project->getSCM() != 'subversion')
            {
                $user = getDVCSUser($commit['author'], $this->ct_db);

                if ($user)
                    $user_name = '<a href="users/show/'.
                                 htmlspecialchars($user->getNickname()).'">'.
                                 htmlspecialchars($user->getNickname()).'</a>';
                else
                    $user_name = htmlspecialchars(getDVCSUserName(
                                                           $commit['author']));
            }
            else
                $user_name = '<a href="users/show/'.
                             htmlspecialchars($commit['author']).'">'.
                             htmlspecialchars($commit['author']).'</a>';

            $_commit['link'] = 'project/'.$project_dbname.'/browse/diff/'.
                               $commit['prev_rev'].'/'.$commit['new_rev'];

            $_commit['title'] = svn_decode($commit['log']);
            $_commit['log'] = map_str(svn_decode($commit['log']), 40);

            if ($this->project->getSCM() == 'git')
                $userev = mb_substr($commit['new_rev'], 0, 7);
            else
                $userev = (int)$commit['new_rev'];

            $_commit['infos'] = i18n('Revision %(rev)s commited by %(author)s'.
                                     ' on %(project)s',
                                array('rev'     => $userev,
                                      'author'  => $user_name,
                                      'project' => '<a href="project/'.
                                                   $project_dbname.'">'.
                                                   map_str($project_name, 30).
                                                   '</a>.'));

            array_push($commits, $_commit);
            $this->project->unload();

            $i ++;
        }
        $construct['commits'] = $commits;

        // Latest news
        $a = 0;
        $news = getClass('project.news', $this->ct_db);
        $list = $news->getGlobalLastNews($news_limit * 2);
        $_news = array();
        for ($i=0; $i<count($list); $i++)
        {
            $this->project->load($list[$i]['projectid']);
            $project_dbname = htmlspecialchars($this->project->getDbname());
            $project_name = htmlspecialchars($this->project->getName());

            $valid = $this->project->getValidity();
            $private = $this->project->getPrivacy();

            if (!$valid || $private)
            {
                $this->project->unload();
                continue;
            }

            if ($a >= $news_limit)
            {
                $this->project->unload();
                break;
            }

            $user = getUser($list[$i]['authorid'], $this->ct_db);
            $user_name = htmlspecialchars($user->getNickname());

            $_new['link'] = 'project/'.$project_dbname.'/news/show/'.
                            $list[$i]['id'].'-'.
                            htmlspecialchars($list[$i]['link']);

            $_new['title'] = htmlspecialchars($list[$i]['title']);
            $_new['news'] = map_str(htmlspecialchars($list[$i]['title']), 73);
            $_new['news_full'] = htmlspecialchars($list[$i]['title']);

            require_once(CT_BASEDIR.'/inc/classes/textview.php');    
            $textview = new Textview();

            $txt = $textview->prepare($list[$i]['text'], $list[$i]['allow_nl2br']);
            $_new['text'] = $txt;

            $_new['infos_a'] = i18n('Written by %(author)s',
                                     array('author' => '<a href="users/show/'.
                                           $user_name.'">'.$user_name.'</a>'));

            $_new['infos_b'] = i18nDate($list[$i]['datetime'],
                                        $this->lang, TRUE, FALSE);

            $_new['project'] = '<a href="project/'.$project_dbname.'">'.
                                 $project_name.'</a>';

            $_new['infos_date'] = i18nDate($list[$i]['datetime'], $this->lang);

            array_push($_news, $_new);
            $this->project->unload();

            $a ++;
        }
        $construct['news'] = $_news;

        // Categories
        require(CT_BASEDIR.'/inc/data/categories.php');
        asort($categories);
        $_categories = array();
        foreach ($categories as $key => $value)
        {
            $catarray = explode('-', $key);

            if (empty($catarray[1]))
            {
                $cat['link'] = 'projects/browse/category/'.$key;
                $cat['title'] = $value;

                array_push($_categories, $cat);
            }
        }
        $construct['categories'] = $_categories;

        // Most downloaded projects
        $projects_list = $this->project->listProjects(array(
                                                      'is_valid' => TRUE,
                                                      'is_private' => FALSE),
                                                      'downloads DESC', 5);

        $downloaded_projects = array();
        foreach ($projects_list as $project)
        {
            $prj['link'] = 'project/'.htmlspecialchars($project['dbname']);
            $prj['name'] = htmlspecialchars($project['name']);
            $prj['downloads'] = $project['downloads'];

            array_push($downloaded_projects, $prj);
        }
        $construct['downloaded_projects'] = $downloaded_projects;

        // Latest projects
        $projects_list = $this->project->listProjects(array(
                                                      'is_valid' => TRUE,
                                                      'is_private' => FALSE),
                                                      'id DESC', 5);
        $latest_projects = array();
        foreach ($projects_list as $project)
        {
            $prj['link'] = 'project/'.htmlspecialchars($project['dbname']);
            $prj['name'] = htmlspecialchars($project['name']);
            $prj['date'] = i18nDate(mb_substr($project['date'], 0, 10),
                                    $this->lang);

            array_push($latest_projects, $prj);
        }
        $construct['latest_projects'] = $latest_projects;

        // Feed
        $construct['feed'] = i18n('Feed subscription: %(rss)s or %(atom)s.',
                                  array('rss' => '<a href="rss/projects">'.
                                                 i18n('RSS').'</a>',
                                        'atom' => '<a href="atom/projects">'.
                                                  i18n('Atom').'</a>'));

        return $construct;
    }
}
?>