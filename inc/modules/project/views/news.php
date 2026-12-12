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
            $this->error->displayError(i18n('Project not found.'), 0, '404 Not Found');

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
            $arr = explode('-', $this->page[5], 2);
            if (!ctype_digit($arr[0]) || !isset($arr[1]))
                $this->error->displayError(i18n('404 Document not found.'), 0, '404 Not Found');

            if ($this->project_news->load(array($arr[0], $arr[1])))
            {
                if ($this->project_news->getProjectid() != $this->id)
                    exit('Error.');

                $this->news_id = $this->project_news->getId();
                $this->news_link = $this->project_news->getLink();
                $this->news_title = $this->project_news->getTitle();
                $this->news_text = $this->project_news->getText();
                $this->allow_nl2br = $this->project_news->getAllownl2br();
                $this->news_authorid = $this->project_news->getAuthorid();
                $this->news_datetime = $this->project_news->getDatetime();
            }
            else
                $this->error->displayError(i18n('404 Document not found.'), 0, '404 Not Found');

            $title = htmlspecialchars($this->news_title).' - ';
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
                                'javascript' => array('public/textview-func.js', 'public/code-browser.js'));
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

    /**
     * The author of a news, as an avatar and a link
     */
    private function author($authorid)
    {
        $nick = show_user_infos((int)$authorid, $this->ct_db, $this->lang, 'nickname');

        return '<span class="nw-author">'.show_user_infos((int)$authorid, $this->ct_db, $this->lang, 'mini').
               '<a href="users/show/'.$nick.'">'.$nick.'</a></span>';
    }


    /**
     * The text of some HTML, on one line
     */
    private static function plain($html)
    {
        $html = preg_replace('#</(p|li|h[1-6]|div|pre|blockquote|tr)>#i', '$0 ', $html);
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8')));
    }


    /**
     * A date such as "November 28, 2026"
     */
    private function longDate($datetime)
    {
        $time = strtotime($datetime);
        $month = i18n(date('F', $time));
        if (mb_substr($this->lang, 0, 2) == 'fr')
            $month = mb_strtolower($month);

        return i18n('%(month)s %(day)d, %(year)d', array('month' => $month, 'day' => date('j', $time), 'year' => date('Y', $time)));
    }


    /**
     * A news of a list
     */
    private function item($row)
    {
        require_once(CT_BASEDIR.'/inc/classes/textview.php');
        $textview = new Textview();
        $html = $textview->prepare($row['text'], $row['allow_nl2br']);

        // The beginning of the text, without its formatting: its paragraphs
        // rather than its titles or code
        $plain = self::plain($html);
        if (preg_match_all('#<p[ >](.*?)</p>#s', $html, $paragraphs) && count($paragraphs[1]) > 0)
            $intro = self::plain(implode(' </p> ', $paragraphs[1]));
        else
            $intro = $plain;
        $words = ($plain === '') ? 0 : count(preg_split('/\s+/u', $plain));
        $excerpt = (mb_strlen($intro) > 260) ? rtrim(mb_substr($intro, 0, mb_strrpos(mb_substr($intro, 0, 260), ' ')), ' ,;:').'…' : $intro;

        return array('id'      => (int)$row['id'],
                     'url'     => 'project/'.$this->dbname.'/news/show/'.(int)$row['id'].'-'.rawurlencode($row['link']),
                     'title'   => htmlspecialchars($row['title']),
                     'html'    => $html,
                     'excerpt' => htmlspecialchars($excerpt),
                     'more'    => ($excerpt !== $plain),
                     'minutes' => max(1, (int)round($words / 200)),
                     'author'  => $this->author($row['authorid']),
                     'date'    => $this->longDate($row['datetime']),
                     'date_rel'=> i18nDate($row['datetime'], $this->lang, TRUE),
                     'day'     => date('j', strtotime($row['datetime'])),
                     'month'   => i18n(date('F', strtotime($row['datetime']))),
                     'year'    => date('Y', strtotime($row['datetime'])),
                     'iso'     => date('c', strtotime($row['datetime'])));
    }


    function constructView()
    {
        $construct = array();
        $construct['_dbname'] = $this->dbname;
        $construct['_prjname'] = $this->name;

        // Who can write news
        $construct['can_write'] = FALSE;
        if ($this->ct_session->isLogged())
            $construct['can_write'] = is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                                      is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'news-basic') ||
                                      is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'news-full');

        // Every news, newest first: they are few
        $all = $this->project_news->getNews($this->id, '');
        usort($all[1], function ($a, $b) {
            return strcmp($b['datetime'], $a['datetime']) ?: ($b['id'] - $a['id']);
        });
        $construct['total'] = $all[0];

        if (!empty($this->page[4]) && $this->page[4] == 'show' &&
            !empty($this->page[5]))
        {
            $construct['__tpl__'] = 'news-show.tpl';

            $construct['news'] = $this->item(array('id'          => $this->news_id,
                                                   'link'        => $this->news_link,
                                                   'title'       => $this->news_title,
                                                   'text'        => $this->news_text,
                                                   'allow_nl2br' => $this->allow_nl2br,
                                                   'authorid'    => $this->news_authorid,
                                                   'datetime'    => $this->news_datetime));
            $construct['permalink'] = CT_BASEURL.$construct['news']['url'];

            // The newer and older news, and the other latest ones
            $construct['newer'] = FALSE;
            $construct['older'] = FALSE;
            $construct['others'] = array();
            foreach ($all[1] as $i => $row)
                if ($row['id'] == $this->news_id)
                {
                    if ($i > 0)
                        $construct['newer'] = $this->item($all[1][$i - 1]);
                    if (isset($all[1][$i + 1]))
                        $construct['older'] = $this->item($all[1][$i + 1]);
                }
                elseif (count($construct['others']) < 5)
                    $construct['others'][] = array('url'      => 'project/'.$this->dbname.'/news/show/'.(int)$row['id'].'-'.rawurlencode($row['link']),
                                                   'title'    => htmlspecialchars($row['title']),
                                                   'date'     => $this->longDate($row['datetime']),
                                                   'date_rel' => i18nDate($row['datetime'], $this->lang, TRUE));
        }
        else
        {
            $construct['__tpl__'] = 'news-list.tpl';

            // Pagination
            $max = 10;
            $nbpages = max(1, (int)ceil($all[0] / $max));
            $page = (isset($this->page[4]) && ctype_digit((string)$this->page[4])) ? (int)$this->page[4] : 1;
            if ($page < 1 || $page > $nbpages)
                $page = 1;

            $construct['news'] = array();
            foreach (array_slice($all[1], ($page - 1) * $max, $max) as $row)
                $construct['news'][] = $this->item($row);

            $construct['page'] = $page;
            $construct['nbpages'] = $nbpages;

            $links = '';
            for ($i = 1; $i <= $nbpages && $nbpages > 1; $i++)
                $links .= ($i == $page) ? '<b>'.$i.'</b>' : '<a href="project/'.$this->dbname.'/news/'.$i.'">'.$i.'</a>';
            $construct['pagination'] = $links;
            $construct['newer_page'] = ($page > 1) ? 'project/'.$this->dbname.'/news/'.($page - 1) : FALSE;
            $construct['older_page'] = ($page < $nbpages) ? 'project/'.$this->dbname.'/news/'.($page + 1) : FALSE;

            // The archive: every news, by year
            $construct['years'] = array();
            foreach ($all[1] as $row)
                $construct['years'][mb_substr($row['datetime'], 0, 4)][] =
                    array('url'   => 'project/'.$this->dbname.'/news/show/'.(int)$row['id'].'-'.rawurlencode($row['link']),
                          'title' => htmlspecialchars($row['title']),
                          'date'  => $this->longDate($row['datetime']));
        }

        return $construct;
    }
}
