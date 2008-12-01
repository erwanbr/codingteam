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

        if (empty($this->page[2]))
        {
            global $baseurl;
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.$baseurl.'projects');
            exit(); 
        }

        if (!ereg("^[0-9a-z_-]+$", $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0);

        $this->isvalid = $this->project->getValidity();
        if (!$this->isvalid)
            $this->error->displayError(i18n('This project have to be validated.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->downloads = $this->project->getDownloads();

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_news = getClass('project.news', $this->ct_db);

        if (!empty($this->page[4]) && $this->page[4] == 'add')
        {
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $title = i18n('Add -');
                else
                    $this->error->displayError(i18n('You are not an admin of this project.'), 0);
            else
                $this->error->displayError(i18n('You have to be logged.'), 0);
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'edit' && !empty($this->page[5]))
        {
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                {
                    $arr = explode('-', $this->page[5]);

                    if ($this->project_news->load(array($arr[0], $arr[1])))
                    {
                        if ($this->project_news->getProjectid() != $this->id)
                            exit('Error.');

                        $this->news_id = $this->project_news->getId();
                        $this->news_link = htmlspecialchars($this->project_news->getLink());
                        $this->news_title = htmlspecialchars($this->project_news->getTitle());
                        $this->news_text = htmlspecialchars($this->project_news->getText());
                        $this->allow_nl2br = $this->project_news->getAllownl2br();
                    }
                    else
                        $this->error->displayError(i18n('404 Document not found.'), 0, '404 Not Found');

                    $title = i18n('Edit %(title)s - ', array('title' => $this->news_title));        
                }
                else
                    $this->error->displayError(i18n('You are not an admin of this project.'), 0);
            else
                $this->error->displayError(i18n('You have to be logged.'), 0);
        }
        elseif (!empty($this->page[4]) && in_array($this->page[4], array('delete', 'show')) && !empty($this->page[5]))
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
            $title = i18n('Latest');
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
        $this->metatags = array('title'       => i18n('%(title)s News - %(name)s',
                                                      array('title' => $title,
                                                            'name' => $this->name
                                                     )),
                                'feed'         => 'project/'.$this->dbname.'/news',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showFeed()
    {
        global $baseurl;
        $feed_array['title'] = i18n('%(name)s news', array('name' => $this->name));
        $feed_array['link'] = $baseurl.'project/'.$this->dbname.'/news';
        $feed_array['description'] = i18n('Latest news for %(name)s.', array('name' => $this->name));

        $list = $this->project_news->getNews($this->id, 'LIMIT 5');

        if (!empty($list[1]))
        {
            for ($i=0; $i<count($list[1]); $i++)
            {
                global $basedir;
                require_once($basedir.'/inc/classes/textview.php');    
                $textview = new Textview();
                $text = $textview->prepare($list[1][$i]['text']);

                $user = getUser($list[1][$i]['authorid'], $this->ct_db);

                $feed_array['threads'][$i]['title'] = htmlspecialchars($list[1][$i]['title']);
                $feed_array['threads'][$i]['pubDate'] = $list[1][$i]['datetime'];
                $feed_array['threads'][$i]['guid'] = $baseurl.'project/'.$this->dbname.'/news/show/'.$list[1][$i]['id'].'-'.htmlspecialchars($list[1][$i]['link']);
                $feed_array['threads'][$i]['link'] = $baseurl.'project/'.$this->dbname.'/news/show/'.$list[1][$i]['id'].'-'.htmlspecialchars($list[1][$i]['link']);
                $feed_array['threads'][$i]['dc:creator'] = htmlspecialchars($user->getNickname());
                $feed_array['threads'][$i]['description'] = htmlspecialchars($text);
            }
        }
        return $feed_array; exit();
    }

    function treatForms()
    {
        if (isset($_POST['delete-post']))
        {
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                {
                    $this->project_news->delete();
                    deleteCacheVersion('/project/'.$this->dbname.'/news', TRUE);
                }

            global $baseurl;
            Header('Location: '.$baseurl.'project/'.$this->dbname.'/news');
        }
        if (count($_POST) >= 2)
        {
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                {
                    // Clean POST values
                    foreach ($_POST as $key => $value)
                        if (!is_scalar($value))
                            exit('Error.');

                    if (isset($_POST['title']) && isset($_POST['text']))
                    {
                        if (isset($_POST['allow_nl2br']))
                            $this->form_allow_nl2br = TRUE;
                        else
                            $this->form_allow_nl2br = FALSE;

                        $this->form_title = $this->ct_db->cleanentry($_POST['title'], TRUE);
                        $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);

                        if (isset($_POST['edit']))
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
                                            '@[^a-zA-Z0-9_]@'
                                           );
                            $replace = array('e', 'a', 'i', 'u', 'o', 'c', '_', '');
                            $link = strtolower(preg_replace($search, $replace, mb_strtoupper($this->form_title)));

                            $lastid = $this->project_news->addNews($this->id, array('link' => $link,
                                                                                    'title' => $this->form_title,
                                                                                    'text' => $this->form_text,
                                                                                    'allow_nl2br' => $this->form_allow_nl2br,
                                                                                    'authorid' => $_SESSION['id'],
                                                                                    'datetime' => date('Y-m-d H:i:s')));
                        }

                        deleteCacheVersion('/index');
                        deleteCacheVersion('/project/'.$this->dbname.'/news', TRUE);
                        deleteCacheVersion('/project/'.$this->dbname.'/timeline');
    
                        global $baseurl;
                        Header('Location: '.$baseurl.'project/'.$this->dbname.'/news/show/'.$lastid.'-'.$link);
                    }
                }
                else
                    exit('Error.');
            else
                exit('Error.');
        }
    }

    function showPage()
    {
        $this->maincontent .= '<h1>'.i18n('News').'</h1>';

        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
            {
                $this->maincontent .= '<a href="project/'.$this->dbname.'/news/add">'.i18n('Add a new post').'</a>';

                if (!empty($this->page[4]) && $this->page[4] == 'add' || $this->page[4] == 'edit')
                {
                    global $basedir;
                    require_once($basedir.'/inc/classes/textview.php');    
                    $textview = new TextView();

                    if ($this->page[4] == 'edit')
                        $this->maincontent .= '<h2>'.i18n('Edit this post').'</h2>';
                    else
                        $this->maincontent .= '<h2>'.i18n('Add a new post').'</h2>';

                    $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post" id="form"><p>';

                    if ($this->page[4] == 'edit')
                        $this->maincontent .= '<input type="hidden" name="edit" value="'.$this->news_id.'-'.$this->news_link.'" />';

                    $this->maincontent .= '
                    <strong>'.i18n('Post title:').'</strong><br />
                    <input type="text" style="width:200px;" maxlength="255" name="title" value="';
                    if (!empty($this->form_title))
                        $this->maincontent .= htmlspecialchars($this->form_title);
                    elseif (!empty($this->news_title))
                        $this->maincontent .= $this->news_title;
                    else
                        $this->maincontent .= '';

                    $this->maincontent .= '" /><br /><br />
                    <strong>'.i18n('Content:').'</strong><br />';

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

                    $this->maincontent .= $textview->loadView($value, $check).
                    '<br /><br />
                    <input class="submit" style="width: 100px;font-weight: bold;" type="submit" value="'.i18n('Set up').'" />
                    </p>
                    </form>';
                    
                    if ($this->page[4] == 'edit')
                        $this->maincontent .= '<div class="adminbox">
                        '.i18n('If you really want to delete this post, click on the button below.').'
                        <form action="'.getURLbyTags($this->page).'" method="post">
                          <p style="padding:0;margin:0;">
                            <input type="hidden" name="delete-post" value="valid" />
                            <input type="submit" value="'.i18n('Delete this post').'"
                            onclick="javascript: return confirm(\''.i18n('Do you really want to delete this post?').'\');" />
                          </p>
                        </form>
                        </div>';
                }
            }

        if (!empty($this->page[4]) && $this->page[4] == 'show' && !empty($this->page[5]))
        {
            $this->maincontent .= '<div class="project-news-sum"><h2>'.$this->news_title.'</h2>
            <div class="content">';

            global $basedir;
            require_once($basedir.'/inc/classes/textview.php');    
            $textview = new Textview();

            $user = getUser($this->news_authorid, $this->ct_db);
            $nick = htmlspecialchars($user->getNickname());

            $this->maincontent .= $textview->prepare($this->news_text, $this->allow_nl2br).'<p class="infos">';

            $this->maincontent .= i18n('Published by %(author)s, on %(date)s.',
                                       array('author' => '<a href="users/show/'.$nick.'">'.$nick.'</a>',
                                             'date' => i18nDate($this->news_datetime, $this->lang)
                                      ));

            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $this->maincontent .= ' <a href="project/'.$this->dbname.'/news/edit/'.$this->news_id.'-'.$this->news_link.'">'.i18n('Edit this post').'</a>';

            $this->maincontent .= '</p></div></div>';
        }
        elseif (empty($this->page[4]) || is_numeric($this->page[4]))
        {
            $this->maincontent .= '<div class="feed" style="background-image: url(\'public/images/feed.png\');">
            '.i18n('Feed subscription: %(rss)s or %(atom)s.',
                   array('rss' => '<a href="rss/project/'.$this->dbname.'/news">'.i18n('RSS').'</a>',
                         'atom' => '<a href="atom/project/'.$this->dbname.'/news">'.i18n('Atom').'</a>'
                  )).'</div>';

            if (is_numeric($this->page[4]))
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

            $news_list = $this->project_news->getNews($this->id, 'LIMIT '.$start.','.$max);

            for ($i=0; $i<count($news_list[1]); $i++)
            {
                $this->maincontent .= '<div class="project-news-sum">
                <h2><a href="project/'.$this->dbname.'/news/show/'.$news_list[1][$i]['id'].'-'.$news_list[1][$i]['link'].'">'.htmlspecialchars($news_list[1][$i]['title']).'</a></h2>';

                global $basedir;
                require_once($basedir.'/inc/classes/textview.php');    
                $textview = new Textview();

                $user = getUser($news_list[1][$i]['authorid'], $this->ct_db);
                $nick = htmlspecialchars($user->getNickname());

                $this->maincontent .= '<div class="content">'.
                $textview->prepare($news_list[1][$i]['text'], $news_list[1][$i]['allow_nl2br']).'
                <p class="infos">'.
                i18n('Published by %(author)s, on %(date)s.', array('author' => '<a href="users/show/'.$nick.'">'.$nick.'</a>',
                                                                    'date' => i18nDate($news_list[1][$i]['datetime'], $this->lang))).'
                </p></div></div>';
            }

            $this->maincontent .= '<table style="width: 100%;"><tfoot>
            <tr>
            <td style="width: 80%;">';
            $i = 0;

            if($news_list[0] > $max)
            {
                while($i < ($news_list[0] / $max))
                {
                    if($i != $page)
                    {
                        $this->maincontent .= '&nbsp;<a href="project/'.$this->dbname.'/news/'.($i + 1);
                        $this->maincontent .= '">'.($i + 1).'</a>';
                    }
                    else
                    {
                        $this->maincontent .= '&nbsp;<b>'.($i + 1).'</b>';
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
            
            $this->maincontent .= '</td>
            <td style="text-align: right;">'.i18n('%(start)d → %(max)d of %(total)d',
                                                  array('start' => $write,
                                                        'max' => $total,
                                                        'total' => $news_list[0]
                                                 )).'</td>
            </tr>
            </tfoot>
            </table>';
        }

        return $this->maincontent;
    }
}
?>