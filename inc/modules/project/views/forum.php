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
        $this->project_versions = getClass('project.versions', $this->ct_db);
        $this->project_forum = getClass('project.forum', $this->ct_db);

        // Categories
        $this->categories = array('help' => i18n('Help'),
                                  'developement' => i18n('Developement'),
                                  'userscomments' => i18n('Users comments'),
                                  'global' => i18n('Global')
                                 );

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        if (empty($this->page[4]))
        {
            $title = i18n('Forum - %(name)s', array('name' => $this->name));
            $this->metatags['feed'] = 'project/'.$this->dbname.'/forum';
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'category' && !empty($this->page[5]))
        {
            if (!array_key_exists($this->page[5], $this->categories))
                exit('Error.');

            $title = i18n('%(category)s - Forum - %(name)s',
                          array('category' => $this->categories[$this->page[5]],
                                'name' => $this->name
                         ));
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'show' && !empty($this->page[5]))
        {
            if (!$this->project_forum->load($this->page[5]))
                $this->error->displayError(i18n('Post not found.'), 0);

            if ($this->project_forum->getProjectid() != $this->id)
                exit('Error.');

            $this->post_title = htmlspecialchars($this->project_forum->getTitle());
            $this->post_id = $this->project_forum->getId();
            $this->post_unregistered_nick = $this->project_forum->getUnregistered_nick();
            $this->post_registered_id = $this->project_forum->getRegistered_id();
            $this->post_cat = $this->project_forum->getCategory();

            $title = i18n('%(title)s - Forum - %(name)s',
                          array('title' => $this->post_title,
                                'name' => $this->name
                         ));
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'add')
        {
            if (isset($this->page[5]))
            {
                $this->action = 'edit';

                if (!$this->project_forum->load($this->page[5]))
                    $this->error->displayError(i18n('Post not found.'), 0);

                if (!$this->project_forum->getIs_open())
                    $this->error->displayError(i18n('Topic is closed.'), 0);

                if (!$this->ct_session->isLogged())
                    exit('Error.');

                if ( !($_SESSION['id'] == $this->project_forum->getRegistered_id()) &&
                     !is_level($_SESSION['id'], 'administrator', $this->ct_db) &&
                     !is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    exit('Error.');

                if ($this->project_forum->getProjectid() != $this->id)
                    exit('Error.');

                $this->post_title = $this->project_forum->getTitle();
                $this->post_text = $this->project_forum->getText();
                $this->allow_nl2br = $this->project_forum->getAllownl2br();
                $this->post_cat = $this->project_forum->getCategory();

                $title = i18n('Edit a topic - Forum - %(name)s', array('name' => $this->name));
            }
            else
            {
                $this->action = 'add';
                $title = i18n('Post a new topic - Forum - %(name)s', array('name' => $this->name));
            }
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'answer')
        {
            if (!$this->project_forum->load($this->page[5]))
                $this->error->displayError(i18n('Post not found.'), 0);

            if (!$this->project_forum->getIs_open())
                $this->error->displayError(i18n('Topic is closed.'), 0);

            if (isset($this->page[6]))
            {
                $this->action = 'edit';

                $answer = $this->project_forum->loadAnswer($this->page[6]);
                if (!$answer)
                    $this->error->displayError(i18n('Reply not found.'), 0);

                $this->post_text = $answer['text'];
                $this->allow_nl2br = (bool)$answer['allow_nl2br'];

                if (!$this->ct_session->isLogged())
                    exit('Error.');

                if ( !($_SESSION['id'] == $answer['authorid']) &&
                     !is_level($_SESSION['id'], 'administrator', $this->ct_db) &&
                     !is_affiliation($_SESSION['id'], $this->project->getId(), $this->ct_db)
                   )
                    exit('Error.');

                $title = i18n('Edit a reply - Forum - %(name)s', array('name' => $this->name));
            }
            else
            {
                $this->action = 'add';
                $title = i18n('Post a new reply - Forum - %(name)s', array('name' => $this->name));
            }
        }
        else
            exit('Error.');

        $this->metatags['title'] = $title;
    }

    function showFeed()
    {
        global $baseurl;

        if (empty($this->page[4]))
        {
            $feed_array['title'] = i18n('%(name)s forum', array('name' => $this->name));
            $feed_array['link'] = $baseurl.'project/'.$this->dbname.'/forum';
            $feed_array['description'] = i18n('Latest forum messages for %(name)s.', array('name' => $this->name));

            $messages_list = $this->project_forum->getLatestMessages($this->id);

            $i = 0;
            foreach ($messages_list as $message)
            {
                $nck = $message['unregistered_nick'];
                if (!empty($nck))
                    $nickname = htmlspecialchars($nck);
                else
                {
                    $user = getUser($message['registered_id'], $this->ct_db);
                    $nickname = htmlspecialchars($user->getNickname());
                }

                $feed_array['threads'][$i]['title'] = htmlspecialchars($message['title']);
                $feed_array['threads'][$i]['pubDate'] = $message['datetime'];
                $feed_array['threads'][$i]['guid'] = $baseurl.'project/'.$this->dbname.'/forum/show/'.$message['id'];
                $feed_array['threads'][$i]['link'] = $baseurl.'project/'.$this->dbname.'/forum/show/'.$message['id'];
                $feed_array['threads'][$i]['dc:creator'] = $nickname;
                $feed_array['threads'][$i]['description'] = htmlspecialchars($message['text']);

                $i ++;
            }

            return $feed_array;
        }
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;  

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if ($this->page[4] == 'show' && (isset($_POST['delete']) || isset($_POST['deleteanswer']) || isset($_POST['toggleclose'])))
        {
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                {
                    $post_id = $this->ct_db->cleanentry($_POST['postid'], FALSE);

                    if (isset($_POST['delete']))
                        $this->project_forum->deleteTopic($this->id, $post_id);
                    elseif (isset($_POST['deleteanswer']))
                    {
                        $post_pid = $this->ct_db->cleanentry($_POST['parentpostid'], FALSE);

                        if (!$this->project_forum->load($post_pid))
                            $this->error->displayError(i18n('Post not found.'), 0);

                        if ($this->id != $this->project_forum->getProjectid())
                            exit('Error.');

                        $this->project_forum->deleteAnswer($post_id, $post_pid);

                        $answers = $this->project_forum->getAnswers(); 
                        $this->project_forum->setAnswers($answers - 1);
                        
                        $post_id = $post_pid;
                    }
                    elseif (isset($_POST['toggleclose']))
                    {
                        $this->project_forum->toggleClose($this->id, $post_id);
                    }

                    deleteCacheVersion('/project/'.$this->dbname.'/forum/category/'.$this->post_cat);
                    deleteCacheVersion('/project/'.$this->dbname.'/forum/show/'.$post_id);

                    global $baseurl;
                    Header('Location: '.$baseurl.'project/'.$this->dbname.'/forum/show/'.$post_id);
                    exit();
                }
        }
        elseif (count($_POST) >= 2 && $this->page[4] == 'add')
        {
            $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);
            $this->form_title = $this->ct_db->cleanentry($_POST['title'], TRUE);

            $this->form_cat = $this->ct_db->cleanentry($_POST['cat'], TRUE);
            if (!array_key_exists($this->form_cat, $this->categories))
                exit('Error.');

            if (empty($this->form_text) || empty($this->form_title))
                $this->form_error = i18n('Please write a title and a text.');

            if (isset($_POST['allow_nl2br']))
                $this->form_allow_nl2br = TRUE;
            else
                $this->form_allow_nl2br = FALSE;

            if ($this->ct_session->isLogged())
            {
                $unregistered_nick = '';
                $registered_id = $_SESSION['id'];
            }
            else
            {
                $unregistered_nick = $this->ct_db->cleanentry($_POST['nickname'], TRUE);

                // No special chars in the nickname
                if (!ereg("^[0-9A-Za-z_-]+$", $unregistered_nick))
                    $this->form_error = i18n('No special characters in nickname (Authorized characters are 0-9, A-Z and a-z).');

                // Captcha
                $captcha = $this->ct_db->cleanentry($_POST[$_SESSION['captcha']], TRUE);
                $captcha_ = $this->ct_db->cleanentry($_POST['captcha_'], TRUE);

                // Check captcha
                if (!ereg("^([0-9a-z]{40})$" , $captcha_))
                    exit('Error.');
                if (sha1($captcha + $_SESSION['alea']) != $captcha_)
                    $this->form_error = i18n('Please verify the captcha.');

                $registered_id = '';
            }

            if (!$this->form_error && $this->action == 'add')
            {
                $id = $this->project_forum->addTopic($this->id, array('category' => $this->form_cat,
                                                                      'title' => $this->form_title,
                                                                      'text' => $this->form_text,
                                                                      'allow_nl2br' => $this->form_allow_nl2br,
                                                                      'unregistered_nick' => $unregistered_nick,
                                                                      'registered_id' => $registered_id,
                                                                      'author_ip' => $_SESSION['ip'],
                                                                      'datetime' => date('Y-m-d H:i:s')
                                                                     ));

                deleteCacheVersion('/project/'.$this->dbname.'/forum');
                deleteCacheVersion('/project/'.$this->dbname.'/forum/category/'.$this->form_cat);

                global $baseurl;
                Header('Location: '.$baseurl.'project/'.$this->dbname.'/forum/show/'.$id);
            }
            elseif (!$this->form_error && $this->action == 'edit')
            {
                $previous_cat = $this->project_forum->getCategory();

                $this->project_forum->setTitle($this->form_title);
                $this->project_forum->setText($this->form_text);
                $this->project_forum->setCategory($this->form_cat);
                $this->project_forum->setAllownl2br($this->form_allow_nl2br);

                deleteCacheVersion('/project/'.$this->dbname.'/forum');
                deleteCacheVersion('/project/'.$this->dbname.'/forum/category/'.$this->form_cat);
                deleteCacheVersion('/project/'.$this->dbname.'/forum/category/'.$previous_cat);
                deleteCacheVersion('/project/'.$this->dbname.'/forum/show/'.$this->page[5]);

                global $baseurl;
                Header('Location: '.$baseurl.'project/'.$this->dbname.'/forum/show/'.$this->page[5]);
            }
        }
        elseif (count($_POST) >= 1 && $this->page[4] == 'answer')
        {
            $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);

            if (empty($this->form_text))
                $this->form_error = i18n('Please write a text.');

            if (isset($_POST['allow_nl2br']))
                $this->form_allow_nl2br = TRUE;
            else
                $this->form_allow_nl2br = FALSE;

            if ($this->ct_session->isLogged())
            {
                $unregistered_nick = '';
                $registered_id = $_SESSION['id'];
            }
            else
            {
                $unregistered_nick = $this->ct_db->cleanentry($_POST['nickname'], TRUE);

                // No special chars in the nickname
                if (!ereg("^[0-9A-Za-z_-]+$", $unregistered_nick))
                    $this->form_error = i18n('No special characters in nickname (Authorized characters are 0-9, A-Z and a-z).');

                // Captcha
                $captcha = $this->ct_db->cleanentry($_POST[$_SESSION['captcha']], TRUE);
                $captcha_ = $this->ct_db->cleanentry($_POST['captcha_'], TRUE);

                // Check captcha
                if (!ereg("^([0-9a-z]{40})$" , $captcha_))
                    exit('Error.');
                if (sha1($captcha + $_SESSION['alea']) != $captcha_)
                    $this->form_error = i18n('Please verify the captcha.');

                $registered_id = '';
            }

            if (!$this->form_error && $this->action == 'add')
            {
                $date = date('Y-m-d H:i:s');

                $total = $this->project_forum->getAnswersList();
                $nbtotal = $total[0] + 1;
                $max = 10;

                $i = 0;

                if($nbtotal > $max)
                    while($i < ($nbtotal / $max))
                        $i++;
                else
                    $i == 0;

                if ($i != 0)
                    $link = '/'.$i;
                else
                    $link = '';

                $id = $this->project_forum->addAnswer($this->page[5], array('text' => $this->form_text,
                                                                            'allow_nl2br' => $this->form_allow_nl2br,
                                                                            'unregistered_nick' => $unregistered_nick,
                                                                            'registered_id' => $registered_id,
                                                                            'author_ip' => $_SESSION['ip'],
                                                                            'datetime' => $date
                                                                           ));

                $answers = $this->project_forum->getAnswers();
                $this->project_forum->setAnswers($answers + 1);
                $this->project_forum->setLast_answer_id($id);

                deleteCacheVersion('/project/'.$this->dbname.'/forum/category/'.$this->project_forum->getCategory());
                deleteCacheVersion('/project/'.$this->dbname.'/forum/show/'.$this->page[5]);

                global $baseurl;
                Header('Location: '.$baseurl.'project/'.$this->dbname.'/forum/show/'.$this->page[5].$link.'#answer'.$id);
            }
            elseif (!$this->form_error && $this->action == 'edit')
            {
                $total = $this->project_forum->getAnswersList();
                $nbtotal = $total[0];
                $max = 10;

                $i = 0;

                if($nbtotal > $max)
                    while($i < ($nbtotal / $max))
                        $i++;
                else
                    $i == 0;

                if ($i != 0)
                    $link = '/'.$i;
                else
                    $link = '';

                $this->project_forum->editAnswer($this->page[6], array('text' => $this->form_text,
                                                                       'allow_nl2br' => $this->form_allow_nl2br
                                                                      ));

                deleteCacheVersion('/project/'.$this->dbname.'/forum/show/'.$this->page[5]);

                global $baseurl;
                Header('Location: '.$baseurl.'project/'.$this->dbname.'/forum/show/'.$this->page[5].$link.'#answer'.$this->page[6]);
            }
        }
    }

    function showPage()
    {
         $this->maincontent .= '<h1>'.i18n('Forum').'</h1>
         <a href="project/'.$this->dbname.'/forum/add">'.i18n('Post a new topic').'</a>';

        if (empty($this->page[4]))
        {
            $this->maincontent .= '<h2>'.i18n('Categories').'</h2>
            <table style="width: 100%;">
              <thead>
                <tr>
                  <th>'.i18n('Subject').'</th>
                  <th style="width: 15%;" class="center">'.i18n('Topics').'</th>
                  <th style="width: 15%;" class="center">'.i18n('Messages').'</th>
                </tr>
              </thead>
              <tbody>';

            $i = 0;
            foreach ($this->categories as $key => $value)
            {
                if ($i & 1)
                    $class = 'background_table_second';
                else
                    $class = 'background_table_first';

                $this->maincontent .= '<tr>
                <td class="'.$class.'"><a href="project/'.$this->dbname.'/forum/category/'.$key.'">'.$value.'</a></td>
                <td class="center '.$class.'" style="font-weight: bold;">'.$this->project_forum->countTopics($key, $this->id).'</td>
                <td class="center '.$class.'" style="font-weight: bold;">'.$this->project_forum->countMessages($key, $this->id).'</td>
                </tr>';

                $i ++;
            }

            $this->maincontent .= '</tbody>
            </table>

            <div class="feed" style="background-image: url(\'public/images/feed.png\');">
            '.i18n('Feed subscription: %(rss)s or %(atom)s.',
                   array('rss' => '<a href="rss/project/'.$this->dbname.'/forum">'.i18n('RSS').'</a>',
                         'atom' => '<a href="atom/project/'.$this->dbname.'/forum">'.i18n('Atom').'</a>'
                  )).'</div>';

        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'category' && !empty($this->page[5]))
        {
            $this->maincontent .= '<h2>'.$this->categories[$this->page[5]].'</h2>';

            if (isset($this->page[6]))
                $page = $this->page[6];

            $max = 20;
            if(!$page)
            {
                $start = 0;
                $page = 0;
            }
            else
                $start = $page * $max;

            $topics = $this->project_forum->getTopics($this->page[5], $this->id, 'ORDER BY last_answer_id DESC, id DESC LIMIT '.$start.','.$max);

            $this->maincontent .= '
            <table style="width: 100%;">
              <thead>
                <tr>
                  <th>'.i18n('Subject').'</th>
                  <th style="width: 20%;" class="center">'.i18n('Author').'</th>
                  <th style="width: 15%;" class="center">'.i18n('Answers').'</th>
                </tr>
              </thead>
            <tfoot>
            <tr>
            <td colspan="2">';

            $i = 0;
            $nb_topics = $this->project_forum->countTopics($this->page[5], $this->id);
            if($nb_topics > $max)
            {
                while($i < ($nb_topics / $max))
                {
                    if($i != $page)
                    {
                        $this->maincontent .= '&nbsp;<a href="project/'.$this->dbname.'/forum/category/'.$this->page[5];
                        if ($i != 0)
                            $this->maincontent .= '/'.($i + 1);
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
                $total = $nb_topics;

            if ($nb_topics == 0)
                $write = $start;
            else
                $write = ($start + 1);
            
            $this->maincontent .= '&nbsp;</td>
            <td style="text-align: right;" colspan="3">'.i18n('%(start)d → %(max)d of %(total)d',
                                                              array('start' => $write,
                                                                    'max' => $total,
                                                                    'total' => $nb_topics
                                                             )).'</td>
            </tr>
            </tfoot>
              <tbody>';

            $i = 0;
            foreach ($topics as $topic)
            {
                if ($i & 1)
                    $class = 'background_table_second';
                else
                    $class = 'background_table_first';

                if (!empty($topic['unregistered_nick']))
                    $nick = htmlspecialchars($topic['unregistered_nick']);
                else
                {
                    $user = getUser($topic['registered_id'], $this->ct_db);
                    $nickname = htmlspecialchars($user->getNickname());
                    $nick = '<a href="users/show/'.$nickname.'">'.$nickname.'</a>';
                }

                $this->maincontent .= '<tr>
                <td class="'.$class.'"><a href="project/'.$this->dbname.'/forum/show/'.$topic['id'].'">';

                if (!$topic['is_open'])
                    $this->maincontent .= '<span style="text-decoration: line-through;font-weight: bold;">'.map_str(htmlspecialchars($topic['title']), 50).'</span>';
                else
                    $this->maincontent .= '<strong>'.map_str(htmlspecialchars($topic['title']), 60).'</strong>';

                $this->maincontent .= '</a><br />
                <span class="text_normal" style="font-style: italic;">'.i18nDate($topic['datetime'], $this->lang);

                $max = 10;
                $total = $topic['answers'];
                $pages = (int)(ceil($total / $max));

                if ($pages > 1)
                {
                    $return = '';
                    for ($a=1; $a<=$pages; $a++)
                        if ($a != 1)
                            $return .= ' <a href="project/'.$this->dbname.'/forum/show/'.$topic['id'].'/'.$a.'">'.$a.'</a>';
                        else
                            $return .= ' <a href="project/'.$this->dbname.'/forum/show/'.$topic['id'].'">'.$a.'</a>';

                    $this->maincontent .= ' - '.i18n('Pages:%(list)s.', array('list' => $return));
                }

                $this->maincontent .= '</span></td>
                <td class="center '.$class.'">'.$nick.'</td>
                <td class="center '.$class.'" style="font-weight: bold;">'.$topic['answers'].'</td>
                </tr>';

                $i ++;
            }

            if ($i == 0)
                $this->maincontent .= '<tr><td><em>'.i18n('No subjects found.').'</em></td></tr>';

            $this->maincontent .= '</tbody>
            </table>';
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'show' && !empty($this->page[5]))
        {
            $textview = getClass('textview');

            $this->maincontent .= '<div style="text-align: right;margin-right: 10px;">
            <a href="project/'.$this->dbname.'/forum/answer/'.$this->post_id.'"><strong>'.i18n('Post a reply').'</strong></a>';

            if ($this->ct_session->isLogged() && $this->page[4] != 'edit')
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $this->maincontent .= '
                    <form action="'.getURLbyTags($this->page).'" method="post">
                      <p>
                        <input type="hidden" name="postid" value="'.$this->post_id.'" />

                        <input type="submit" name="delete" value="'.i18n('Delete this topic').'" onclick="javascript: return confirm(\''.i18n('Do you really want to delete this topic?').'\');" />
                        <input type="submit" name="toggleclose" value="'.i18n('Open/Close this topic').'" />
                      </p>
                    </form>';

            $this->maincontent .= '</div>
            <h2><a href="project/'.$this->dbname.'/forum/category/'.$this->post_cat.'">'.$this->categories[$this->post_cat].'</a> » <a href="project/'.$this->dbname.'/forum/show/'.$this->post_id.'" style="';

            if (!$this->project_forum->getIs_open())
                $this->maincontent .= 'text-decoration: line-through';

            $this->maincontent .= '">'.$this->post_title.'</a></h2>';

            if (isset($this->page[6]) && $this->page[6] == 1 || !isset($this->page[6]))
            {
                $this->maincontent .= '<table style="width: 100%;" class="border_bottom border_left">
                 <tr>
                  <td style="width: 20%;vertical-align: top;" class="background_minor border_right">'
                  .show_user_infos($this->post_unregistered_nick, $this->post_registered_id, $this->ct_db, $this->lang).
                  '<br /><br /><em>'.i18n('Posted on %(date)s.', array('date' => i18nDate($this->project_forum->getDatetime(), $this->lang))).'</em>';

                if ($this->ct_session->isLogged() && ( $_SESSION['id'] == $this->post_registered_id || is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db) ))
                    $this->maincontent .= '<br />
                    <ul style="margin-top: 10px;">
                      <li><a href="project/'.$this->dbname.'/forum/add/'.$this->post_id.'">'.i18n('Edit').'</a></li>
                    </ul>';

                $this->maincontent .= '</td>
                  <td style="padding: 5px;vertical-align: top;">'.$textview->prepare($this->project_forum->getText(), $this->project_forum->getAllownl2br()).'</td>
                 </tr>            
                </table>';
            }

            if (isset($this->page[6]) && is_numeric($this->page[6]))
                $page = $this->page[6] - 1;

            $max = 10;
            if(!$page)
            {
                $start = 0;
                $page = 0;
            }
            else
                $start = $page * $max;

            $answers = $this->project_forum->getAnswersList('LIMIT '.$start.','.$max);
            foreach ($answers[1] as $answer)
            {
                $this->maincontent .= '
                <table style="margin-top: 20px;width: 100%;" class="border_bottom border_left" id="answer'.$answer['id'].'">
                 <tr>
                  <td style="width: 20%;vertical-align: top;" class="background_minor border_right">'
                  .show_user_infos($answer['unregistered_nick'], $answer['registered_id'], $this->ct_db, $this->lang).
                  '<br /><br /><em>'.i18n('Posted on %(date)s.', array('date' => i18nDate($answer['datetime'], $this->lang))).'</em>';

                if ($this->ct_session->isLogged() && ( $_SESSION['id'] == $answer['registered_id'] || is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db) ))
                {
                    $this->maincontent .= '<br />
                    <ul style="margin-top: 10px;">
                      <li><a href="project/'.$this->dbname.'/forum/answer/'.$this->post_id.'/'.$answer['id'].'">'.i18n('Edit').'</a></li>
                    </ul>';

                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                        $this->maincontent .= '
                        <form action="'.getURLbyTags($this->page).'" method="post">
                          <p>
                            <input type="hidden" name="parentpostid" value="'.$this->post_id.'" />
                            <input type="hidden" name="postid" value="'.$answer['id'].'" />

                            <input type="submit" name="deleteanswer" value="'.i18n('Delete').'" onclick="javascript: return confirm(\''.i18n('Do you really want to delete this answer?').'\');" />
                          </p>
                        </form>';
                }

                $this->maincontent .= '</td>
                  <td style="padding: 5px;vertical-align: top;max-width: 500px;overflow: auto;">'.$textview->prepare($answer['text'], $answer['allow_nl2br']).'</td>
                 </tr>            
                </table>';
            }

            $this->maincontent .= '<table style="width: 100%;margin-top: 20px;"><tfoot>
            <tr>
            <td style="width: 80%;">';
            $i = 0;

            if($answers[0] > $max)
            {
                while($i < ($answers[0] / $max))
                {
                    if($i != $page)
                    {
                        $this->maincontent .= '&nbsp;<a href="project/'.$this->dbname.'/forum/show/'.$this->post_id.'/'.($i + 1);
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
                $total = $answers[0];

            if ($answers[0] == 0)
                $write = $start;
            else
                $write = ($start + 1);
            
            $this->maincontent .= '</td>
            <td style="text-align: right;">'.i18n('%(start)d → %(max)d of %(total)d',
                                                  array('start' => $write,
                                                        'max' => $total,
                                                        'total' => $answers[0]
                                                 )).'</td>
            </tr>
            </tfoot>
            </table>';

        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'add')
        {
            $textview = getClass('textview');

            if (isset($this->page[5]))
                $this->maincontent .= '<h2>'.i18n('Edit a topic').'</h2>';
            else
                $this->maincontent .= '<h2>'.i18n('Post a new topic').'</h2>';

            $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post" id="form">';

            if (is_string($this->form_error))
                $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';

            if (!empty($this->form_text))
                $value = htmlspecialchars($this->form_text);
            elseif (!empty($this->post_text))
                $value = htmlspecialchars($this->post_text);
            else
                $value = '';

            $this->maincontent .= '<p><strong>'.i18n('Title:').'</strong><br />
            <input type="text" name="title" style="width: 300px;" value="';

            if (!empty($this->form_title))
                $this->maincontent .= htmlspecialchars($this->form_title);
            elseif (!empty($this->post_title))
                $this->maincontent .= htmlspecialchars($this->post_title);
            else
                $this->maincontent .= '';
            
            $this->maincontent .= '" /><br /><br />
            <strong>'.i18n('Category:').'</strong><br />
            <select name="cat" style="width: 305px;">';

            if (!empty($this->form_cat))
                $cat = htmlspecialchars($this->form_cat);
            elseif (!empty($this->post_cat))
                $cat = htmlspecialchars($this->post_cat);
            else
                $cat = '';

            foreach ($this->categories as $catkey => $catvalue)
                if ($cat == $catkey)
                    $this->maincontent .= '<option value="'.$catkey.'" selected="selected">'.$catvalue.'</option>';
                else
                    $this->maincontent .= '<option value="'.$catkey.'">'.$catvalue.'</option>';

            if (isset($this->form_allow_nl2br))
                $check = $this->form_allow_nl2br;
            elseif (isset($this->allow_nl2br))
                $check = $this->allow_nl2br;
            else
                $check = TRUE;

            $this->maincontent .= '</select><br /><br />
            <strong>'.i18n('Message:').'</strong><br />'.$textview->loadView($value, $check).'</p>';

            if (!$this->ct_session->isLogged())
            {
                $captcha = generateCaptcha();

                $this->maincontent .= '<div style="margin: 20px;width: 280px;padding-left: 15px;" class="border_left">
                <strong>'.i18n('Captcha security:').'</strong><br />
                '.i18n('In order to check you are not a robot, please answer to that simple question:').'<br />
                <div class="justify">'.$captcha[0].' + '.$captcha[1].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="text" style="width:40px;" maxlength="255" name="'.$_SESSION['captcha'].'" value="" />
                    <input type="text" name="captcha_" value="'.$captcha[2].'" class="captcha" /></div><br />
                <strong>'.i18n('Nickname:').'</strong><br />
                <input type="text" style="width: 98%;" maxlength="255" name="nickname" value="';
                if (!empty($this->form_nickname))
                    echo htmlspecialchars($this->form_nickname);
                $this->maincontent .= '" /></div>';
            }

            $this->maincontent .= '
            <p><br />
            <input type="submit" class="submit" value="'.i18n('Post').'" />
            </p>
            </form>';
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'answer')
        {
            $textview = getClass('textview');

            if (isset($this->page[6]))
                $this->maincontent .= '<h2>'.i18n('Edit a reply').'</h2>';
            else
                $this->maincontent .= '<h2>'.i18n('Post a new reply').'</h2>';

            $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post" id="form">';

            if (is_string($this->form_error))
                $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';

            if (!empty($this->form_text))
                $value = htmlspecialchars($this->form_text);
            elseif (!empty($this->post_text))
                $value = htmlspecialchars($this->post_text);
            else
                $value = '';

            if (isset($this->form_allow_nl2br))
                $check = $this->form_allow_nl2br;
            elseif (isset($this->allow_nl2br))
                $check = $this->allow_nl2br;
            else
                $check = TRUE;

            $this->maincontent .= '<strong>'.i18n('Message:').'</strong><br />'.$textview->loadView($value, $check).'</p>';

            if (!$this->ct_session->isLogged())
            {
                $captcha = generateCaptcha();

                $this->maincontent .= '<div style="margin: 20px;width: 280px;padding-left: 15px;" class="border_left">
                <strong>'.i18n('Captcha security:').'</strong><br />
                '.i18n('In order to check you are not a robot, please answer to that simple question:').'<br />
                <div class="justify">'.$captcha[0].' + '.$captcha[1].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="text" style="width:40px;" maxlength="255" name="'.$_SESSION['captcha'].'" value="" />
                    <input type="text" name="captcha_" value="'.$captcha[2].'" class="captcha" /></div><br />
                <strong>'.i18n('Nickname:').'</strong><br />
                <input type="text" style="width: 98%;" maxlength="255" name="nickname" value="';
                if (!empty($this->form_nickname))
                    echo htmlspecialchars($this->form_nickname);
                $this->maincontent .= '" /></div>';
            }

            $this->maincontent .= '
            <p><br />
            <input type="submit" class="submit" value="'.i18n('Post').'" />
            </p>
            </form>';
        }

        return $this->maincontent;
    }
}
?>