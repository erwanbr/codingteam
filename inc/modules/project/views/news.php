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
           $config,
           $dbname,
           $downloads,
           $features,
           $id,
           $isprivate,
           $isvalid,
           $name,
           $news_authorid,
           $news_datetime,
           $news_id,
           $news_link,
           $news_text,
           $news_title,
           $project,
           $project_admins,
           $project_news,
           $userid;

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

        if (empty($this->page[2]))
        {
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.CT_BASEURL.'projects');
            exit(); 
        }

        if (!preg_match('/^[0-9a-z_-]+$/D', $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->downloads = $this->project->getDownloads();
        $this->userid = $this->project->getUserid();
        $this->features = $this->project->getFeatures();

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'news');

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_news = getClass('project.news', $this->ct_db);

        if (!empty($this->page[4]) && $this->page[4] == 'show' && !empty($this->page[5]))
        {
            $arr = explode('-', $this->page[5]);

            if ($this->project_news->load(array($arr[0], $arr[1])))
            {
                if ($this->project_news->getProjectid() != $this->id)
                    exit('Error.');

                $this->news_id = $this->project_news->getId();
                $this->news_link = htmlspecialchars($this->project_news->getLink());
                $this->news_title = htmlspecialchars($this->project_news->getTitle());
                $this->news_text = $this->project_news->getText();
                $this->allow_nl2br = $this->project_news->getAllownl2br();
                $this->news_authorid = $this->project_news->getAuthorid();
                $this->news_datetime = $this->project_news->getDatetime();
            }
            else
                $this->error->displayError(i18n('404 Document not found.'), 0, '404 Not Found');

            $title = i18n(htmlspecialchars($this->news_title).' - ');
        }
        elseif (empty($this->page[4]) || is_numeric($this->page[4]))
            $title = '';
        else
            exit('Error.');

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        $this->metatags = array('title' => i18n('%(title)s News - %(name)s',
                                                array('title' => $title,
                                                      'name'  => $this->name)),
                                'feed'  => 'project/'.$this->dbname.'/news',
                                'javascript' => 'public/textview-func.js');
    }

    function showFeed()
    {
        $feed_array['title'] = i18n('%(name)s News', array('name' => $this->name));
        $feed_array['link'] = CT_BASEURL.'project/'.$this->dbname.'/news';
        $feed_array['description'] = i18n('Latest news for %(name)s.', array('name' => $this->name));

        $list = $this->project_news->getNews($this->id, 'LIMIT 10');

        if (!empty($list[1]))
        {
            for ($i=0; $i<count($list[1]); $i++)
            {
                require_once(CT_BASEDIR.'/inc/classes/textview.php');    
                $textview = new Textview();
                $text = $textview->prepare($list[1][$i]['text'],
                                          $list[1][$i]['allow_nl2br'] ?? TRUE);

                $user = getUser($list[1][$i]['authorid'], $this->ct_db);

                $feed_array['threads'][$i]['title'] = htmlspecialchars($list[1][$i]['title']);
                $feed_array['threads'][$i]['pubDate'] = $list[1][$i]['datetime'];
                $feed_array['threads'][$i]['guid'] = CT_BASEURL.'project/'.$this->dbname.'/news/show/'.$list[1][$i]['id'].'-'.htmlspecialchars($list[1][$i]['link']);
                $feed_array['threads'][$i]['link'] = CT_BASEURL.'project/'.$this->dbname.'/news/show/'.$list[1][$i]['id'].'-'.htmlspecialchars($list[1][$i]['link']);
                $feed_array['threads'][$i]['dc:creator'] = htmlspecialchars($user->getNickname());
                $feed_array['threads'][$i]['description'] = htmlspecialchars($text);
            }
        }
        return $feed_array; exit();
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct = array();

        if (!empty($this->page[4]) && $this->page[4] == 'show' &&
            !empty($this->page[5]))
        {
            $construct['__tpl__'] = 'news-show.tpl';

            $construct['_dbname'] = $this->dbname;

            require_once(CT_BASEDIR.'/inc/classes/textview.php');    
            $textview = new Textview();

            $user = getUser($this->news_authorid, $this->ct_db);
            $nick = htmlspecialchars($user->getNickname());

            $txt = $textview->prepare($this->news_text, $this->allow_nl2br);

            $construct['link']     = 'project/'.$this->dbname.'/news/show/'.$this->news_id.'-'.$this->news_link;
            $construct['title']    = htmlspecialchars($this->news_title);
            $construct['text']     = $txt;
            $construct['infos_a']  = i18n('Published by %(author)s.', array('author' => '<a href="users/show/'.$nick.'">'.$nick.'</a>'));
            $construct['infos_d0'] = i18nDate($this->news_datetime, $this->lang);
            $construct['infos_d1'] = i18nDate($this->news_datetime, $this->lang, TRUE);
        }
        elseif (empty($this->page[4]) || is_numeric($this->page[4]))
        {
            $construct['__tpl__'] = 'news-list.tpl';

            $construct['_dbname'] = $this->dbname;

            // Feed
            $construct['feed'] = i18n('Feed subscription: %(rss)s or %(atom)s.',
             array('rss' => '<a href="rss/project/'.$this->dbname.'/news">'.
                            i18n('RSS').'</a>',
                   'atom' => '<a href="atom/project/'.$this->dbname.'/news">'.
                             i18n('Atom').'</a>'));

            // Pagination
            if (isset($this->page[4]) && is_numeric($this->page[4]))
                $page = $this->page[4] - 1;
            else
                $page = FALSE;

            $max = 10;
            if(!$page)
            {
                $start = 0;
                $page = 0;
            }
            else
                $start = $page * $max;

            $news_list = $this->project_news->getNews($this->id,
                                                      'LIMIT '.$start.','.$max);

            $construct['news'] = array();

            for ($i=0; $i<count($news_list[1]); $i++)
            {
                require_once(CT_BASEDIR.'/inc/classes/textview.php');    
                $textview = new Textview();

                $user = getUser($news_list[1][$i]['authorid'], $this->ct_db);
                $nick = htmlspecialchars($user->getNickname());

                $txt = $textview->prepare($news_list[1][$i]['text'], $news_list[1][$i]['allow_nl2br']);

                $infos = i18n('Published by %(author)s, on %(date)s.',
                              array('author' => '<a href="users/show/'.$nick.'">'.$nick.'</a>',
                                    'date' => i18nDate($news_list[1][$i]['datetime'], $this->lang)));

                array_push($construct['news'],
                           array('link'     => 'project/'.$this->dbname.'/news/show/'.$news_list[1][$i]['id'].'-'.$news_list[1][$i]['link'],
                                 'title'    => htmlspecialchars($news_list[1][$i]['title']),
                                 'text'     => $txt,
                                 'infos_a'  => i18n('Published by %(author)s.', array('author' => '<a href="users/show/'.$nick.'">'.$nick.'</a>')),
                                 'infos_d0' => i18nDate($news_list[1][$i]['datetime'], $this->lang),
                                 'infos_d1' => i18nDate($news_list[1][$i]['datetime'], $this->lang, TRUE)
                ));
            }

            $i = 0;
            $pages = '';
            if($news_list[0] > $max)
            {
                while($i < ($news_list[0] / $max))
                {
                    if($i != $page)
                    {
                        $pages .= '&nbsp;<a href="project/'.$this->dbname.'/news/'.($i + 1);
                        $pages .= '">'.($i + 1).'</a>';
                    }
                    else
                    {
                        $pages .= '&nbsp;<b>'.($i + 1).'</b>';
                    }

                    $i++;
                }
            }

            if ($i > ($page + 1))
                $total = $max * ($page + 1);
            else
                $total = $news_list[0];

            if ($news_list[0] == 0)
                $write = $start;
            else
                $write = ($start + 1);

            $infos = i18n('%(start)d → %(max)d of %(total)d',
                          array('start' => $write,
                                'max' => $total,
                                'total' => $news_list[0]));

            $construct['pagination'] = array('pages' => $pages,
                                             'infos' => $infos);
        }

        return $construct;
    }
}
?>