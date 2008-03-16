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
    public $is_cachable, $metatags, $maincontent;
    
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
        
        // Cache activation
        $this->is_cachable = TRUE;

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
            $this->error->displayError('Project not found.', 0);

        $this->isvalid = $this->project->getValidity();
        if (!$this->isvalid)
            $this->error->displayError('This project have to be validated.', 0);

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
                    $title = _('Add -');
                else
                    $this->error->displayError('You are not an admin of this project.', 0);
            else
                $this->error->displayError('You have to be logged.', 0);
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'edit' && !empty($this->page[5]))
        {
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                {
                    $arr = explode('-', $this->page[5]);

                    if ($this->project_news->load(array($arr[0], $arr[1])))
                    {
                        $this->news_id = $this->project_news->getId();
                        $this->news_link = htmlspecialchars($this->project_news->getLink());
                        $this->news_title = htmlspecialchars($this->project_news->getTitle());
                        $this->news_text = htmlspecialchars($this->project_news->getText());
                    }
                    else
                        $this->error->displayError('404 Document not found.', 0, '404 Not Found');

                    $title = sprintf('Edit %s', _(htmlspecialchars($this->news_title)).' - ');        
                }
                else
                    $this->error->displayError('You are not an admin of this project.', 0);
            else
                $this->error->displayError('You have to be logged.', 0);
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'show' && !empty($this->page[5]))
        {
            $arr = explode('-', $this->page[5]);

            if ($this->project_news->load(array($arr[0], $arr[1])))
            {
                $this->news_id = $this->project_news->getId();
                $this->news_link = htmlspecialchars($this->project_news->getLink());
                $this->news_title = htmlspecialchars($this->project_news->getTitle());
                $this->news_text = $this->project_news->getText();
                $this->news_authorid = $this->project_news->getAuthorid();
                $this->news_datetime = $this->project_news->getDatetime();

                $this->news_nbseen = $this->project_news->getNbseen();
                $this->project_news->setNbseen($this->news_nbseen + 1);
                $this->news_nbseen = $this->project_news->getNbseen();
            }
            else
                $this->error->displayError('404 Document not found.', 0, '404 Not Found');

            $title = _(htmlspecialchars($this->news_title).' - ');
        }
        elseif (empty($this->page[4]) || is_numeric($this->page[4]))
            $title = _('Lastests');
        else
            exit('Error.');

        // Meta tags
        $this->metatags = array('title'       => sprintf(_('%s News - %s'), $title, $this->name),
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showRSS()
    {
    }

    function treatForms()
    {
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
                        $this->form_title = $this->ct_db->cleanentry($_POST['title'], TRUE);
                        $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);

                        $search = array('@[éèêëÊË]@i',
                                        '@[àâäÂÄ]@i',
                                        '@[îïÎÏ]@i',
                                        '@[ûùüÛÜ]@i',
                                        '@[ôöÔÖ]@i',
                                        '@[ç]@i',
                                        '@[ ]@i',
                                        '@[^a-zA-Z0-9_]@'
                                       );
                        $replace = array('e', 'a', 'i', 'u', 'o', 'c', '_', '');
                        $link = preg_replace($search, $replace, $this->form_title);

                        if (isset($_POST['edit']))
                        {
                            $this->project_news->setTitle($this->form_title);
                            $this->project_news->setText($this->form_text);
                        
                            $lastid = $this->project_news->getId();
                        }
                        else
                        {
                            $lastid = $this->project_news->addNews($this->id, array('link' => $link,
                                                                                    'title' => $this->form_title,
                                                                                    'text' => $this->form_text,
                                                                                    'authorid' => $_SESSION['id'],
                                                                                    'datetime' => date('Y-m-d H:i:s')));
                        }
    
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
        $this->maincontent .= '<h1>'._('News').'</h1>';

        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
            {
                $this->maincontent .= '<a href="project/'.$this->dbname.'/news/add">'._('Add a new post').'</a>';

                if (!empty($this->page[4]) && $this->page[4] == 'add' || $this->page[4] == 'edit')
                {
                    global $basedir;
                    require_once($basedir.'/inc/classes/textview.php');    
                    $textview = new TextView();

                    if ($this->page[4] == 'edit')
                        $this->maincontent .= '<h2>'._('Edit this post').'</h2>';
                    else
                        $this->maincontent .= '<h2>'._('Add a new post').'</h2>';

                    $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post" id="form"><p>';

                    if ($this->page[4] == 'edit')
                        $this->maincontent .= '<input type="hidden" name="edit" value="'.$this->news_id.'-'.$this->news_link.'" />';

                    $this->maincontent .= '
                    <strong>'._('Post title:').'</strong><br />
                    <input type="text" style="width:200px;" maxlength="255" name="title" value="';
                    if (!empty($this->form_title))
                        $this->maincontent .= htmlspecialchars($this->form_title);
                    elseif (!empty($this->news_title))
                        $this->maincontent .= $this->news_title;
                    else
                        $this->maincontent .= '';

                    $this->maincontent .= '" /><br /><br />
                    <strong>'._('Content:').'</strong><br />';

                    if (!empty($this->form_text))
                        $value = htmlspecialchars($this->form_text);
                    elseif (!empty($this->news_text))
                        $value = $this->news_text;
                    else
                        $value = '';

                    $this->maincontent .= $textview->loadView($value).
                    '<br /><br />
                    <input class="submit" style="width: 100px;font-weight: bold;" type="submit" value="'._('Set up').'" />
                    </p>
                    </form>';
                }
            }

        if (!empty($this->page[4]) && $this->page[4] == 'show' && !empty($this->page[5]))
        {
            $this->maincontent .= '<h2>'.$this->news_title.'</h2>';

            global $basedir;
            require_once($basedir.'/inc/classes/textview.php');    
            $textview = new Textview();

            $user = getUser($this->news_authorid, $this->ct_db);
            $nick = htmlspecialchars($user->getNickname());

            $this->maincontent .= $textview->prepare($this->news_text).
            '<div style="text-align: right;margin-top: 10px;border-top: 1px #8e8e8e solid;margin-bottom: 10px;">';

            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $this->maincontent .= '<a href="project/'.$this->dbname.'/news/edit/'.$this->news_id.'-'.$this->news_link.'">'._('Edit').'</a> - ';

            $this->maincontent .= sprintf(_('Written by %s on %s'), '<a href="users/show/'.$nick.'">'.$nick.'</a>', i18nDate($this->news_datetime, $this->lang)).'
            - '.sprintf(_('%s seens'), $this->news_nbseen).'</div>';
        }
        elseif (empty($this->page[4]) || is_numeric($this->page[4]))
        {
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
                $this->maincontent .= '<h2><a href="project/'.$this->dbname.'/news/show/'.$news_list[1][$i]['id'].'-'.$news_list[1][$i]['link'].'">'.htmlspecialchars($news_list[1][$i]['title']).'</a></h2>';

                global $basedir;
                require_once($basedir.'/inc/classes/textview.php');    
                $textview = new Textview();

                $user = getUser($news_list[1][$i]['authorid'], $this->ct_db);
                $nick = htmlspecialchars($user->getNickname());

                $this->maincontent .= '<div style="border-left: 1px #8e8e8e dotted;padding-left: 10px;margin-left: 15px;margin-bottom: 10px;">'.$textview->prepare($news_list[1][$i]['text']).'</div>
                <div style="font-style: italic;margin-bottom: 20px;">';

                if ($this->ct_session->isLogged())
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                        $this->maincontent .= '<a href="project/'.$this->dbname.'/news/edit/'.$news_list[1][$i]['id'].'-'.htmlspecialchars($news_list[1][$i]['link']).'">'._('Edit').'</a> - ';

                $this->maincontent .= sprintf(_('Written by %s on %s'), '<a href="users/show/'.$nick.'">'.$nick.'</a>', i18nDate($news_list[1][$i]['datetime'], $this->lang)).'
                - '.sprintf(_('%s seens'), $news_list[1][$i]['nbseen']).'</div>';
          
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
            <td style="text-align: right;">'.sprintf(_('%s - %s of %s'), $write, $total, $news_list[0]).'</td>
            </tr>
            </tfoot>
            </table>';
        }

        return $this->maincontent;
    }
}
?>