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

class View {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $allow_nl2br,
           $ct_db,
           $ct_session,
           $cuser,
           $dbname,
           $downloads,
           $edit,
           $features,
           $form_allow_nl2br,
           $form_text,
           $form_title,
           $id,
           $isprivate,
           $isvalid,
           $logo,
           $name,
           $news_id,
           $news_link,
           $news_text,
           $news_title,
           $popularity,
           $position,
           $project,
           $project_news,
           $tags,
           $userid;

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

        // Security
        if (!$this->ct_session->isLogged())
            $this->error->displayError(i18n('Please log-in…'), 0);

        $this->cuser = getUser($_SESSION['id'], $this->ct_db);

        // Project
        if (!isset($this->page[3]) || !preg_match('/^[0-9a-z_-]+$/D', $this->page[3]))
            exit('Error.');

        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[3], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0, '404 Not Found');

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->userid = $this->project->getUserid();
        $this->features = $this->project->getFeatures();
        $this->logo = $this->project->getLogo();
        $this->downloads = $this->project->getDownloads();
        $this->popularity = $this->project->getPopularity();
        $this->position = $this->project->getPopularityPosition();
        $this->tags = htmlspecialchars($this->project->getTags());

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'dashboard');

        // Only authorized project admins can see that
        if (!is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'news-basic') &&
            !is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'news-full') &&
            !is_level($_SESSION['id'], 'administrator', $this->ct_db))
            $this->error->displayError(i18n('Insufficient granted powers.'), 0);

        // Meta tags
        $this->metatags = array('title'      => i18n('Edit a project - Dashboard'),
                                'javascript' => 'public/textview-func.js');

        $this->project_news = getClass('project.news', $this->ct_db);

        // Select view
        if (isset($_GET['edit']))
        {
            $postid = $this->ct_db->cleanentry($_GET['edit'], TRUE);
            $arr = explode('-', $postid);

            $this->project_news->load(array($arr[0], $arr[1]));

            if ($this->project_news->getProjectid() != $this->id)
                exit('Error.');

            $this->news_id = $this->project_news->getId();
            $this->news_link = htmlspecialchars($this->project_news->getLink());
            $this->news_title = htmlspecialchars($this->project_news->getTitle());
            require_once(CT_BASEDIR.'/inc/classes/textview.php');
            $this->news_text = htmlspecialchars(Textview::forEdition($this->project_news->getText(),
                                                                     $this->project_news->getAllownl2br()));
            $this->allow_nl2br = $this->project_news->getAllownl2br();

            $this->edit = (int)$arr[0];
        }
        else
            $this->edit = FALSE;
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        if (isset($_POST['delete-post']))
        {
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'news-full'))
                {
                    $postid = $this->ct_db->cleanentry($_POST['id'], TRUE);
                    $arr = explode('-', $postid);
                    $this->project_news->load(array($arr[0], $arr[1]));

                    if ($this->project_news->getProjectid() != $this->id)
                        exit('Error.');

                    $this->project_news->delete();
                    deleteCacheVersion('/project/'.$this->dbname.'/news', TRUE);
                    deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);
                }

            Header('Location: '.CT_BASEURL.'dashboard/news/'.$this->dbname);
        }
        if (count($_POST) >= 2)
        {
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'news-basic'))
                {
                    // Clean POST values
                    foreach ($_POST as $key => $value)
                        if (!is_scalar($value))
                            exit('Error.');

                    if (isset($_POST['title']) && isset($_POST['text']))
                    {
                        // Texts are now written in Markdown
                        require_once(CT_BASEDIR.'/inc/classes/textview.php');
                        $this->form_allow_nl2br = Textview::FORMAT_MARKDOWN;

                        $this->form_title = $this->ct_db->cleanentry($_POST['title'], TRUE);
                        $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);

                        if ($this->edit)
                        {
                            $this->project_news->setTitle($this->form_title);
                            $this->project_news->setText($this->form_text);
                            $this->project_news->setAllownl2br($this->form_allow_nl2br);
                        
                            $lastid = $this->project_news->getId();
                            $link = $this->news_link;

                            deleteCacheVersion('/project/'.$this->dbname.'/news', TRUE);
                        }
                        else
                        {
                            $search = array('@[éèêë]@i',
                                            '@[àâä]@i',
                                            '@[îï]@i',
                                            '@[ûùü]@i',
                                            '@[ôö]@i',
                                            '@[ç]@i',
                                            '@[ ]@i',
                                            '@[^a-zA-Z0-9_]@');
                            $replace = array('e', 'a', 'i', 'u', 'o', 'c', '_', '');
                            $link = strtolower(preg_replace($search, $replace, mb_strtoupper($this->form_title)));

                            $lastid = $this->project_news->addNews($this->id,
                                array('link' => $link,
                                      'title' => $this->form_title,
                                      'text' => $this->form_text,
                                      'allow_nl2br' => $this->form_allow_nl2br,
                                      'authorid' => $_SESSION['id'],
                                      'datetime' => date('Y-m-d H:i:s')));
                        }

                        deleteCacheVersion('/index');
                        deleteCacheVersion('/project/'.$this->dbname.'/news', TRUE);
                        deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);

                        Header('Location: '.CT_BASEURL.'dashboard/news/'.$this->dbname);
                    }
                }
                else
                    $this->error->displayError(i18n('Insufficient granted powers.'), 0);
            else
                exit('Error.');
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'news.tpl';

        $construct['nick'] = htmlspecialchars($this->cuser->getNickname());
        $construct['prjname'] = $this->name;
        $construct['dbname'] = $this->dbname;

        // Views
        if (!$this->edit)
        {
            $construct['_view'] = 'default';

            $construct['news'] = array();
            $news_list = $this->project_news->getNews($this->id, '');

            for ($i=0; $i<count($news_list[1]); $i++)
            {
                $user = getUser($news_list[1][$i]['authorid'], $this->ct_db);
                $nick = htmlspecialchars($user->getNickname());

                array_push($construct['news'],
                           array('id'     => $news_list[1][$i]['id'].'-'.$news_list[1][$i]['link'],
                                 'link'   => 'project/'.$this->dbname.'/news/show/'.$news_list[1][$i]['id'].'-'.$news_list[1][$i]['link'],
                                 'title'  => htmlspecialchars($news_list[1][$i]['title']),
                                 'date'   => i18nDate($news_list[1][$i]['datetime'], $this->lang),
                                 'author' => $nick));
            }
        }
        else
        {
            $construct['_view'] = 'edit';

            $construct['name'] = $this->news_title;
        }

        if (!empty($this->form_title))
            $construct['title'] = htmlspecialchars($this->form_title);
        elseif (!empty($this->news_title))
            $construct['title'] = $this->news_title;
        else
            $construct['title'] = '';

        if (!empty($this->form_text))
            $value = htmlspecialchars($this->form_text);
        elseif (!empty($this->news_text))
            $value = $this->news_text;
        else
            $value = '';

        if (isset($this->form_allow_nl2br))
            $check = $this->form_allow_nl2br;
        elseif (isset($this->allow_nl2br))
            $check = $this->allow_nl2br;
        else
            $check = TRUE;

        require_once(CT_BASEDIR.'/inc/classes/textview.php');    
        $textview = new TextView();
        $textview->setProjectLanguages($this->project->getLanguages());
        $construct['textview'] = $textview->loadView($value, $check);

        return $construct;
    }
}
?>