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
        $this->metatags = array('title'      => i18n('Index'),
                                'feed'       => 'projects',
                                'javascript' => 'public/notepad.js');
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
            $news_limit = 10;
            $commits_limit = 15;
        }
        else
        {
            $construct['_homepagestyle_'] = 'community';
            $news_limit = 6;
            $commits_limit = 4;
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

        $construct['stats_projects'] = $nbp;
        $construct['stats_users'] = $nbu;

        // Projects statistics
        $pr_commits = getClass('projects.commits', $this->ct_db);
        $pr_bugs = getClass('project.bugs', $this->ct_db);

        $construct['stats_bugs'] = i18nNumber($pr_bugs->count(), $this->lang);
        $construct['stats_ci'] = i18nNumber($pr_commits->count(), $this->lang);

        // Latest commits
        $i = 0;
        $commits = getClass('projects.commits', $this->ct_db);
        $commits_list = $commits->getLatests(FALSE, $commits_limit * 2);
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

            if ($i >= $commits_limit)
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
            $project_logo = htmlspecialchars($this->project->getLogo());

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

            $basetext = map_str($list[$i]['text'], 100);
            $txt = $textview->prepare($basetext, $list[$i]['allow_nl2br']);
            $_new['text'] = $txt;

            $_new['infos_a'] = i18n('Written by %(author)s',
                                     array('author' => '<a href="users/show/'.
                                           $user_name.'">'.$user_name.'</a>'));

            $_new['infos_b'] = i18nDate($list[$i]['datetime'],
                                        $this->lang, TRUE);

            $_new['project'] = '<a href="project/'.$project_dbname.'">'.
                                 $project_name.'</a>';

            $fi = 'public/upload/projects/'.$project_dbname.'/'.$project_logo;
            if ($project_logo == '!none!')
                $_new['logourl'] = 'public/images/icons/mimetypes/'.
                                   'application-x-executable_big.png';
            elseif (file_exists(CT_BASEDIR.'/'.$fi))
                $_new['logourl'] = 'project/'.$project_dbname.
                                   '/upload/'.$project_logo;
            else
                $_new['logourl'] = $project_logo;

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
            $prj['downloads'] = i18nNumber($project['downloads'], $this->lang);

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

        // Most popular projects
        require(CT_BASEDIR.'/inc/data/categories.php');
        $prj = $this->project->getProjectsByWhere(FALSE, 'popularity',
                                                         'LIMIT 3', 'DESC');
        $projects = $prj[1];
        $construct['popular_projects'] = array();
        $ntb = '';
        $a = 0;

        foreach ($projects as $project)
        {
            $arr = array();
            $project_name = htmlspecialchars($project['name']);
            $project_dbname = htmlspecialchars($project['dbname']);
            $project_logo = htmlspecialchars($project['logo']);
            $project_text = htmlspecialchars($project['oneline']);
            $project_tags = htmlspecialchars($project['tags']);
            $project_category = $project['category'];
            $project_downloads = $project['downloads'];

            $arr['name'] = $project_name;
            $arr['dbname'] = $project_dbname;
            $arr['text'] = $project_text;
            $arr['downloads'] = i18nNumber($project_downloads, $this->lang);

            $fi = 'public/upload/projects/'.$project_dbname.'/'.$project_logo;
            if ($project_logo == '!none!')
                $arr['logourl'] = 'public/images/icons/mimetypes/'.
                                   'application-x-executable_big.png';
            elseif (file_exists(CT_BASEDIR.'/'.$fi))
                $arr['logourl'] = 'project/'.$project_dbname.
                                   '/upload/'.$project_logo;
            else
                $arr['logourl'] = $project_logo;

            $arr['tags'] = array();
            $tags_list = explode(' ', $project_tags);
            for($i=0; $i<sizeof($tags_list); $i++)
                if (!empty($tags_list[$i]))
                    array_push($arr['tags'],
                               array(urlencode($tags_list[$i]),
                                     $tags_list[$i]));

            $catarray = explode('-', $project_category);
            $arr['categories'] = '';
            for ($j=0; $j<count($catarray); $j++)
            {
                if ($j == 0)
                    $cat = $catarray[$j];
                else
                    $cat = $catarray[0].'-'.$catarray[$j];

                $arr['categories'] .= '<a href="projects/browse/category/'.$cat.'">'.$categories[$cat].'</a>';
                if (count($catarray) > 1 && $j == 0)
                    $arr['categories'] .= ' » ';
            }

            $arr['tab'] = $a;
            $ntb .= "'header".$a."',";
            $a ++;

            array_push($construct['popular_projects'], $arr);
        }

        $construct['ntb'] = mb_substr($ntb, 0, -1);

        return $construct;
    }
}
?>