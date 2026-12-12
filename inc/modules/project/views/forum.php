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
    public $action,
           $allow_nl2br,
           $categories,
           $config,
           $dbname,
           $downloads,
           $features,
           $form_allow_nl2br,
           $form_cat,
           $form_error,
           $form_nickname,
           $form_text,
           $form_title,
           $get_cat,
           $id,
           $isprivate,
           $isvalid,
           $name,
           $post_cat,
           $post_id,
           $post_registered_id,
           $post_text,
           $post_title,
           $post_unregistered_nick,
           $project,
           $project_admins,
           $project_forum,
           $project_versions,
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
                              $this->error, $this->features, 'forum');

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_versions = getClass('project.versions', $this->ct_db);
        $this->project_forum = getClass('project.forum', $this->ct_db);

        // Categories
        $this->categories = array('help'          => i18n('Help'),
                                  'developement'  => i18n('Developement'),
                                  'userscomments' => i18n('Users comments'),
                                  'global'        => i18n('Global'));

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
                                'name'     => $this->name));
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'show' && !empty($this->page[5]))
        {
            if (!$this->project_forum->load($this->page[5]))
                $this->error->displayError(i18n('Post not found.'), 0, '404 Not Found');

            if ($this->project_forum->getProjectid() != $this->id)
                exit('Error.');

            $this->post_title = htmlspecialchars($this->project_forum->getTitle());
            $this->post_id = $this->project_forum->getId();
            $this->post_unregistered_nick = $this->project_forum->getUnregistered_nick();
            $this->post_registered_id = $this->project_forum->getRegistered_id();
            $this->post_cat = $this->project_forum->getCategory();

            $title = i18n('%(title)s - Forum - %(name)s',
                          array('title' => $this->post_title,
                                'name'  => $this->name));
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'add')
        {
            if (isset($this->page[5]) && is_numeric($this->page[5]))
            {
                $this->action = 'edit';

                if (!$this->project_forum->load($this->page[5]))
                    $this->error->displayError(i18n('Post not found.'), 0, '404 Not Found');

                if (!$this->project_forum->getIs_open())
                    $this->error->displayError(i18n('Topic is closed.'), 0);

                if (!$this->ct_session->isLogged())
                    exit('Error.');

                if ( !($_SESSION['id'] == $this->project_forum->getRegistered_id()) &&
                     !is_level($_SESSION['id'], 'administrator', $this->ct_db) &&
                     !is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'forum-basic'))
                    exit('Error.');

                if ($this->project_forum->getProjectid() != $this->id)
                    exit('Error.');

                $this->post_title = $this->project_forum->getTitle();
                $this->post_text = $this->project_forum->getText();
                $this->allow_nl2br = $this->project_forum->getAllownl2br();
                $this->post_cat = $this->project_forum->getCategory();

                $title = i18n('Edit a topic - Forum - %(name)s', array('name' => $this->name));
            }
            elseif (isset($this->page[5]) && is_string($this->page[5]))
            {
                if (!array_key_exists($this->page[5], $this->categories))
                    exit('Error.');

                $this->get_cat = htmlspecialchars($this->page[5]);

                $this->action = 'add';
                $title = i18n('Post a new topic - Forum - %(name)s', array('name' => $this->name));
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
                $this->error->displayError(i18n('Post not found.'), 0, '404 Not Found');

            if (!$this->project_forum->getIs_open())
                $this->error->displayError(i18n('Topic is closed.'), 0);

            $this->post_title = htmlspecialchars($this->project_forum->getTitle());
            $this->post_id = $this->project_forum->getId();

            if (isset($this->page[6]))
            {
                $this->action = 'edit';

                $answer = $this->project_forum->loadAnswer($this->page[6]);
                if (!$answer)
                    $this->error->displayError(i18n('Reply not found.'), 0, '404 Not Found');

                $this->post_text = $answer['text'];
                $this->allow_nl2br = (int)$answer['allow_nl2br'];

                if (!$this->ct_session->isLogged())
                    exit('Error.');

                if ( !($_SESSION['id'] == $answer['registered_id']) &&
                     !is_level($_SESSION['id'], 'administrator', $this->ct_db) &&
                     !is_affiliation($_SESSION['id'], $this->project->getId(), $this->ct_db, 'forum-basic')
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
        $this->metatags['javascript'] = 'public/textview-func.js';
    }

    function showFeed()
    {
        if (empty($this->page[4]))
        {
            $feed_array['title'] = i18n('%(name)s Forum', array('name' => $this->name));
            $feed_array['link'] = CT_BASEURL.'project/'.$this->dbname.'/forum';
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
                $feed_array['threads'][$i]['guid'] = CT_BASEURL.'project/'.$this->dbname.'/forum/show/'.$message['id'];
                $feed_array['threads'][$i]['link'] = CT_BASEURL.'project/'.$this->dbname.'/forum/show/'.$message['id'];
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

        if ((isset($this->page[4]) && $this->page[4] == 'show') &&
            (isset($_POST['delete']) || isset($_POST['deleteanswer']) || isset($_POST['toggleclose'])))
        {
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'forum-full'))
                {
                    $post_id = $this->ct_db->cleanentry($_POST['postid'], FALSE);

                    if (isset($_POST['delete']))
                        $this->project_forum->deleteTopic($this->id, $post_id);
                    elseif (isset($_POST['deleteanswer']))
                    {
                        $post_pid = $this->ct_db->cleanentry($_POST['parentpostid'], FALSE);

                        if (!$this->project_forum->load($post_pid))
                            $this->error->displayError(i18n('Post not found.'), 0, '404 Not Found');

                        if ($this->id != $this->project_forum->getProjectid())
                            exit('Error.');

                        $this->project_forum->deleteAnswer($post_id, $post_pid);

                        $answers = $this->project_forum->getAnswers(); 
                        $this->project_forum->setAnswers($answers - 1);

                        $latest = $this->project_forum->getLast_answer_id();
                        if ($latest == $post_id)
                        {
                            $ans = $this->project_forum->getAnswersList('ORDER BY id DESC LIMIT 1');
                            if (count($ans[1]) == 1)
                                $ansid = $ans[1][0]['id'];
                            else
                                $ansid = 0;

                            $this->project_forum->setLast_answer_id($ansid);
                        }

                        $post_id = $post_pid;
                    }
                    elseif (isset($_POST['toggleclose']))
                    {
                        $this->project_forum->toggleClose($this->id, $post_id);
                    }

                    deleteCacheVersion('/project/'.$this->dbname.'/forum/category/'.$this->post_cat);
                    deleteCacheVersion('/project/'.$this->dbname.'/forum/show/'.$post_id);
                    deleteCacheVersion('/project/'.$this->dbname.'/forum');
                    deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);
                    deleteCacheVersion('/index');

                    if (isset($_POST['delete']))
                        Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/forum');
                    else
                        Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/forum/show/'.$post_id);

                    exit();
                }
                else
                    $this->error->displayError(i18n('Insufficient granted powers.'), 0);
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

            // Texts are now written in Markdown
            require_once(CT_BASEDIR.'/inc/classes/textview.php');
            $this->form_allow_nl2br = Textview::FORMAT_MARKDOWN;

            if ($this->ct_session->isLogged())
            {
                $unregistered_nick = '';
                $registered_id = $_SESSION['id'];
            }
            else
            {
                $unregistered_nick = $this->ct_db->cleanentry($_POST['nickname'], TRUE);

                // No special chars in the nickname
                if (!preg_match('/^[0-9A-Za-z_-]+$/D', $unregistered_nick))
                    $this->form_error = i18n('No special characters in nickname (Authorized characters are 0-9, A-Z and a-z).');

                // Captcha
                $captcha = $this->ct_db->cleanentry($_POST[$_SESSION['captcha']], TRUE);
                $captcha_ = $this->ct_db->cleanentry($_POST['captcha_'], TRUE);

                // Check captcha
                if (!preg_match('/^([0-9a-z]{40})$/D', $captcha_))
                    exit('Error.');
                if (sha1($captcha . $_SESSION['alea']) != $captcha_)
                    $this->form_error = i18n('Please verify the captcha.');

                // Filter
                if (spamfilter($this->form_text, $this->ct_db))
                    $this->form_error = i18n('<strong>Post refused!</strong>'.
                                        ' You are an anonymous user. If you '.
                                        'want to post content without any '.
                                        'restrictions, please register and '.
                                        'login.');

                $registered_id = '';
            }

            if (!$this->form_error && $this->action == 'add')
            {
                $id = $this->project_forum->addTopic($this->id,
                        array('category'          => $this->form_cat,
                              'title'             => $this->form_title,
                              'text'              => $this->form_text,
                              'allow_nl2br'       => $this->form_allow_nl2br,
                              'unregistered_nick' => $unregistered_nick,
                              'registered_id'     => $registered_id,
                              'author_ip'         => $_SESSION['ip'],
                              'datetime'          => date('Y-m-d H:i:s')));

                deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);
                deleteCacheVersion('/project/'.$this->dbname.'/forum');
                deleteCacheVersion('/project/'.$this->dbname.'/forum/category/'.$this->form_cat);
                deleteCacheVersion('/index');

                Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/forum/show/'.$id);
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
                deleteCacheVersion('/index');

                Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/forum/show/'.$this->page[5]);
            }
        }
        elseif (count($_POST) >= 1 && $this->page[4] == 'answer')
        {
            $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);

            if (empty($this->form_text))
                $this->form_error = i18n('Please write a text.');

            // Texts are now written in Markdown
            require_once(CT_BASEDIR.'/inc/classes/textview.php');
            $this->form_allow_nl2br = Textview::FORMAT_MARKDOWN;

            if ($this->ct_session->isLogged())
            {
                $unregistered_nick = '';
                $registered_id = $_SESSION['id'];
            }
            else
            {
                $unregistered_nick = $this->ct_db->cleanentry($_POST['nickname'], TRUE);

                // No special chars in the nickname
                if (!preg_match('/^[0-9A-Za-z_-]+$/D', $unregistered_nick))
                    $this->form_error = i18n('No special characters in nickname (Authorized characters are 0-9, A-Z and a-z).');

                // Captcha
                $captcha = $this->ct_db->cleanentry($_POST[$_SESSION['captcha']], TRUE);
                $captcha_ = $this->ct_db->cleanentry($_POST['captcha_'], TRUE);

                // Check captcha
                if (!preg_match('/^([0-9a-z]{40})$/D', $captcha_))
                    exit('Error.');
                if (sha1($captcha . $_SESSION['alea']) != $captcha_)
                    $this->form_error = i18n('Please verify the captcha.');

                // Filter
                if (spamfilter($this->form_text, $this->ct_db))
                    $this->form_error = i18n('<strong>Post refused!</strong>'.
                                        ' You are an anonymous user. If you '.
                                        'want to post content without any '.
                                        'restrictions, please register and '.
                                        'login.');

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

                $id = $this->project_forum->addAnswer($this->page[5],
                        array('text'              => $this->form_text,
                              'allow_nl2br'       => $this->form_allow_nl2br,
                              'unregistered_nick' => $unregistered_nick,
                              'registered_id'     => $registered_id,
                              'author_ip'         => $_SESSION['ip'],
                              'datetime'          => $date));

                $answers = $this->project_forum->getAnswers();
                $this->project_forum->setAnswers($answers + 1);
                $this->project_forum->setLast_answer_id($id);

                deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);
                deleteCacheVersion('/project/'.$this->dbname.'/forum/category/'.$this->project_forum->getCategory());
                deleteCacheVersion('/project/'.$this->dbname.'/forum/show/'.$this->page[5]);
                deleteCacheVersion('/index');

                // Notifications
                $notif = getClass('notifications', $this->ct_db);
                $involved = $this->project_forum->getInvolvedUsers();

                foreach ($involved as $userid)
                {
                    if ($userid == $_SESSION['id'])
                        continue;

                    $subject = array('A new answer has been posted', array());
                    $message = array('A new answer has been posted on the '.
                                     'topic: %(title)s. Click here: %(l)s',
                                     array('title' => $this->post_title,
                                           'l'     => CT_BASEURL.'project/'.$this->dbname.'/forum/show/'.$this->post_id.$link.'#answer'.$id));

                    $notif->send($userid, $subject, $message);
                }

                Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/forum/show/'.$this->page[5].$link.'#answer'.$id);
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

                $this->project_forum->editAnswer($this->page[6],
                       array('text' => $this->form_text,
                             'allow_nl2br' => $this->form_allow_nl2br));

                deleteCacheVersion('/project/'.$this->dbname.'/forum/show/'.$this->page[5]);

                Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/forum/show/'.$this->page[5].$link.'#answer'.$this->page[6]);
            }
        }
    }

    function constructView()
    {
        $construct = array();

        if (empty($this->page[4]))
        {
            // Latest topics of every category
            $construct['__tpl__'] = 'forum-default.tpl';
            $construct['_dbname'] = $this->dbname;
            $construct['categories'] = $this->categoryList();

            $construct['topics'] = array();
            foreach ($this->project_forum->getLatestTopics($this->id, ' LIMIT 0,20') as $topic)
                $construct['topics'][] = $this->topicItem($topic);

            $construct['nb_topics'] = array_sum(array_column($construct['categories'], 'topics'));
            $construct['nb_messages'] = array_sum(array_column($construct['categories'], 'messages'));
            $construct['feed_url'] = 'rss/project/'.$this->dbname.'/forum';
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'category' &&
                !empty($this->page[5]))
        {
            // Category
            $construct['__tpl__'] = 'forum-category.tpl';
            $construct['_dbname'] = $this->dbname;
            $construct['category'] = $this->page[5];
            $construct['category_human'] = $this->categories[$this->page[5]];

            // Pagination and request
            $construct['pagination'] = array();

            if (isset($this->page[6]))
                $page = $this->page[6];
            else
                $page = FALSE;

            $max = 20;
            if(!$page)
            {
                $start = 0;
                $page = 0;
            }
            else
                $start = ($page-1) * $max;

            $topics = $this->project_forum->getTopics($this->page[5], $this->id,
                                                     ' LIMIT '.$start.','.$max);

            $i = 0;
            $nb_topics = $this->project_forum->countTopics($this->page[5], $this->id);

            $pagination = generate_pagination($nb_topics, $max, $page, 'project/'.$this->dbname.'/forum/category/'.$this->page[5].'/');
            $write = $pagination[1]['write'];
            $total = $pagination[1]['total'];
            $construct['pagination']['links'] = $pagination[0];
            $construct['pagination']['infos'] = i18n('%(start)d → %(max)d of %(total)d',
                                                     array('start' => $write,
                                                           'max'   => $total,
                                                           'total' => $nb_topics));

            $construct['topics'] = array();
            foreach ($topics as $topic)
                $construct['topics'][] = $this->topicItem($topic);

            $construct['categories'] = $this->categoryList();
            $construct['nb_topics'] = $nb_topics;
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'show' &&
                !empty($this->page[5]))
        {
            // Topic
            $construct['__tpl__'] = 'forum-topic.tpl';
            $construct['_dbname'] = $this->dbname;
            $construct['_post_id'] = $this->post_id;
            $construct['_post_cat'] = $this->post_cat;
            $construct['_post_cat_h'] = $this->categories[$this->post_cat];
            $construct['_post_isopen'] = $this->project_forum->getIs_open();
            $construct['_post_title'] = $this->post_title;

            $textview = getClass('textview');

            $construct['is_logged'] = FALSE;
            if ($this->ct_session->isLogged() && $this->page[4] != 'edit')
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $construct['is_logged'] = TRUE;

            $construct['can_edit'] = FALSE;
            if ($this->ct_session->isLogged() &&
               ($_SESSION['id'] == $this->post_registered_id ||
                is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                is_affiliation($_SESSION['id'], $this->id, $this->ct_db)))
                $construct['can_edit'] = TRUE;

            if (isset($this->page[6]) && $this->page[6] == 1 ||
                !isset($this->page[6]))
            {
                $construct['show_topic'] = TRUE;

                if (!empty($this->post_unregistered_nick))
                    $construct['stopic_user'] = show_user_infos($this->post_unregistered_nick,
                                                                $this->ct_db, $this->lang, 'simple');
                else
                    $construct['stopic_user'] = show_user_infos($this->post_registered_id,
                                                                $this->ct_db, $this->lang, 'simple');

                $construct['stopic_date_rel'] = i18nDate($this->project_forum->getDatetime(), $this->lang, TRUE);

                $construct['stopic_date'] = i18n('Posted on %(date)s.',
                  array('date' => i18nDate($this->project_forum->getDatetime(), $this->lang)));

                $construct['stopic_text'] = $textview->prepare($this->project_forum->getText(),
                                                               $this->project_forum->getAllownl2br());
            }
            else
                $construct['show_topic'] = FALSE;

            // Answers
            $construct['answers'] = array();

            if (isset($this->page[6]) && is_numeric($this->page[6]))
                $page = $this->page[6] - 1;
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

            $answers = $this->project_forum->getAnswersList('LIMIT '.$start.','.$max);
            foreach ($answers[1] as $answer)
            {
                if (!empty($answer['unregistered_nick']))
                    $user = show_user_infos($answer['unregistered_nick'],
                                            $this->ct_db, $this->lang, 'simple');
                else
                    $user = show_user_infos($answer['registered_id'],
                                            $this->ct_db, $this->lang, 'simple');

                // The author of the topic
                $is_op = (!empty($answer['registered_id']) && $answer['registered_id'] == $this->post_registered_id) ||
                         (!empty($answer['unregistered_nick']) && $answer['unregistered_nick'] === $this->post_unregistered_nick);

                $date = i18n('Posted on %(date)s.',
                    array('date' => i18nDate($answer['datetime'], $this->lang)));

                $text = $textview->prepare($answer['text'], $answer['allow_nl2br']);

                $can_edit = FALSE;
                if ($this->ct_session->isLogged() &&
                   ($_SESSION['id'] == $answer['registered_id'] ||
                    is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db)))
                    $can_edit = TRUE;

                array_push($construct['answers'],
                           array('id'       => $answer['id'],
                                 'user'     => $user,
                                 'date'     => $date,
                                 'date_rel' => i18nDate($answer['datetime'], $this->lang, TRUE),
                                 'is_op'    => $is_op,
                                 'text'     => $text,
                                 'can_edit' => $can_edit));
            }

            // Answers pagination
            $construct['pagination']['links'] = '';

            $i = 0;
            if($answers[0] > $max)
            {
                while($i < ($answers[0] / $max))
                {
                    if($i != $page)
                    {
                        $construct['pagination']['links'] .= '&nbsp;<a href="project/'.
                            $this->dbname.'/forum/show/'.$this->post_id.'/'.
                            ($i + 1).'">'.($i + 1).'</a>';
                    }
                    else
                    {
                        $construct['pagination']['links'] .= '&nbsp;<b>'.($i + 1).'</b>';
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

            $construct['pagination']['infos'] = i18n('%(start)d → %(max)d of %(total)d',
                                                     array('start' => $write,
                                                           'max'   => $total,
                                                           'total' => $answers[0]));
            $construct['nb_answers'] = $answers[0];
            $construct['cat_icon'] = self::categoryIcon($this->post_cat);

            // Quick reply, at the bottom of the topic
            $construct['reply'] = FALSE;
            if ($construct['_post_isopen'] || $construct['is_logged'])
            {
                $reply_view = getClass('textview');
                $reply_view->setProjectLanguages($this->project->getLanguages());
                $construct['reply'] = array('textview'  => $reply_view->loadView('', TRUE),
                                            'is_logged' => $this->ct_session->isLogged(),
                                            'captcha'   => ($this->ct_session->isLogged()) ? FALSE : generateCaptcha());
            }
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'add')
        {
            // Add
            $construct['__tpl__'] = 'forum-add.tpl';
            $construct['_dbname'] = $this->dbname;
            $construct['_action'] = $this->action;
            $construct['_categories'] = $this->categories;
            $construct['form_error'] = $this->form_error;

            $construct['is_logged'] = FALSE;
            if ($this->ct_session->isLogged() && $this->page[4] != 'edit')
                $construct['is_logged'] = TRUE;

            $textview = getClass('textview');

            if (!empty($this->form_text))
                $value = htmlspecialchars($this->form_text);
            elseif (!empty($this->post_text))
                $value = htmlspecialchars(Textview::forEdition($this->post_text,
                                                               $this->allow_nl2br ?? TRUE));
            else
                $value = '';

            if (isset($this->form_allow_nl2br))
                $check = $this->form_allow_nl2br;
            elseif (isset($this->allow_nl2br))
                $check = $this->allow_nl2br;
            else
                $check = TRUE;

            $textview->setProjectLanguages($this->project->getLanguages());
            $construct['textview'] = $textview->loadView($value, $check);

            if (!empty($this->form_title))
                $construct['form_title'] = htmlspecialchars($this->form_title);
            elseif (!empty($this->post_title))
                $construct['form_title'] = htmlspecialchars($this->post_title);
            else
                $construct['form_title'] = '';

            if (isset($this->get_cat))
                $construct['form_cat'] = $this->get_cat;
            elseif (!empty($this->form_cat))
                $construct['form_cat'] = htmlspecialchars($this->form_cat);
            elseif (!empty($this->post_cat))
                $construct['form_cat'] = htmlspecialchars($this->post_cat);
            else
                $construct['form_cat'] = '';

            if (!$this->ct_session->isLogged())
            {
                $construct['captcha'] = generateCaptcha();

                if (!empty($this->form_nickname))
                    $construct['form_nick'] = htmlspecialchars($this->form_nickname);
                else
                    $construct['form_nick'] = '';
            }
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'answer')
        {
            // Answer
            $construct['__tpl__'] = 'forum-answer.tpl';
            $construct['_dbname'] = $this->dbname;
            $construct['_action'] = $this->action;
            $construct['form_error'] = $this->form_error;

            $construct['is_logged'] = FALSE;
            if ($this->ct_session->isLogged() && $this->page[4] != 'edit')
                $construct['is_logged'] = TRUE;

            $textview = getClass('textview');

            if (!empty($this->form_text))
                $value = htmlspecialchars($this->form_text);
            elseif (!empty($this->post_text))
                $value = htmlspecialchars(Textview::forEdition($this->post_text,
                                                               $this->allow_nl2br ?? TRUE));
            else
                $value = '';

            if (isset($this->form_allow_nl2br))
                $check = $this->form_allow_nl2br;
            elseif (isset($this->allow_nl2br))
                $check = $this->allow_nl2br;
            else
                $check = TRUE;

            $textview->setProjectLanguages($this->project->getLanguages());
            $construct['textview'] = $textview->loadView($value, $check);

            if (!$this->ct_session->isLogged())
            {
                $construct['captcha'] = generateCaptcha();

                if (!empty($this->form_nickname))
                    $construct['form_nick'] = htmlspecialchars($this->form_nickname);
                else
                    $construct['form_nick'] = '';
            }
        }

        return $construct;
    }


    /**
     * Category list
     *
     * @return
     *   The categories: key, value, icon, topics and messages.
     */
    private function categoryList()
    {
        $list = array();
        foreach ($this->categories as $key => $value)
            $list[] = array('key'      => $key,
                            'value'    => $value,
                            'icon'     => self::categoryIcon($key),
                            'topics'   => $this->project_forum->countTopics($key, $this->id),
                            'messages' => $this->project_forum->countMessages($key, $this->id));

        return $list;
    }


    /**
     * Category icon
     *
     * @return
     *   The Font Awesome icon of a category.
     */
    private static function categoryIcon($key)
    {
        $icons = array('help'          => 'fa-life-ring',
                       'developement'  => 'fa-code',
                       'userscomments' => 'fa-comment-dots',
                       'global'        => 'fa-bullhorn');

        return $icons[$key] ?? 'fa-comments';
    }


    /**
     * Topic item
     *
     * @param $topic
     *   A topic, as the model returns it.
     * @return
     *   What a list of topics shows of it.
     */
    private function topicItem($topic)
    {
        $url = 'project/'.$this->dbname.'/forum/show/'.$topic['id'];

        if (!empty($topic['unregistered_nick']))
            $author = show_user_infos($topic['unregistered_nick'], $this->ct_db, $this->lang, 'simple');
        else
            $author = show_user_infos($topic['registered_id'], $this->ct_db, $this->lang, 'simple');

        // An excerpt of the message, as text
        $textview = getClass('textview');
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(
                    $textview->prepare($topic['text'], $topic['allow_nl2br'])), ENT_QUOTES, 'UTF-8')));
        $excerpt = htmlspecialchars((mb_strlen($text) > 180) ? mb_substr($text, 0, 177).'…' : $text);

        // Its pages and its latest answer
        $pages = max(1, (int)ceil($topic['answers'] / 10));
        $last = FALSE;
        if ($topic['last_answer_id'] != 0)
        {
            $answer = $this->project_forum->loadAnswer($topic['last_answer_id']);
            if ($answer)
            {
                if (!empty($answer['unregistered_nick']))
                    $who = htmlspecialchars($answer['unregistered_nick']);
                else
                    $who = htmlspecialchars(getUser($answer['registered_id'], $this->ct_db)->getNickname());

                $last = array('url'  => $url.(($pages > 1) ? '/'.$pages : '').'#answer'.$topic['last_answer_id'],
                              'who'  => $who,
                              'date' => i18nDate($answer['datetime'], $this->lang, TRUE));
            }
        }

        $page_links = array();
        if ($pages > 1)
            for ($n = 1; $n <= $pages; $n++)
                $page_links[] = array($n, $url.(($n > 1) ? '/'.$n : ''));

        return array('id'       => (int)$topic['id'],
                     'url'      => $url,
                     'title'    => htmlspecialchars($topic['title']),
                     'excerpt'  => $excerpt,
                     'is_open'  => (bool)$topic['is_open'],
                     'category' => $topic['category'],
                     'cat_name' => $this->categories[$topic['category']] ?? '',
                     'cat_icon' => self::categoryIcon($topic['category']),
                     'author'   => $author,
                     'date'     => i18nDate($topic['datetime'], $this->lang, TRUE),
                     'answers'  => (int)$topic['answers'],
                     'last'     => $last,
                     'pages'    => $page_links);
    }
}
?>