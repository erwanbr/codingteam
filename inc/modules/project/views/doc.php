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
           $form_allow_nl2br,
           $form_error,
           $form_log,
           $form_nickname,
           $form_previsualise,
           $form_rule,
           $form_text,
           $id,
           $isprivate,
           $isvalid,
           $name,
           $page_content,
           $page_name,
           $page_name_diff,
           $project,
           $project_admins,
           $project_doc,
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
                              $this->error, $this->features, 'doc');

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_doc = getClass('project.doc', $this->ct_db);

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        if (!empty($this->page[4]) && $this->page[4] == 'edit' && !empty($this->page[5]))
        {
            if (empty($this->page[5]))
                $this->page_name = 'HomePage';
            else
                $this->page_name = $this->page[5];

            $forcedate = explode(':', $this->page_name);
            if (isset($forcedate[1]))
                exit('Error.');

            if ($this->project_doc->load($this->id, $this->page_name))
            {
                $authorized = $this->project_doc->getIs_public();
                if (!$authorized)
                {
                    if (!$this->ct_session->isLogged())
                        $this->error->displayError(i18n('This page is not writable by everyone.'), 0);
                    if (!is_level($_SESSION['id'], 'administrator', $this->ct_db) && !is_affiliation($_SESSION['id'], $this->project->getId(), $this->ct_db))
                        $this->error->displayError(i18n('This page is not writable by everyone.'), 0);
                }

                // Texts written before Markdown are converted to Markdown
                require_once(CT_BASEDIR.'/inc/classes/textview.php');
                $this->page_content = Textview::forEdition($this->project_doc->getText(),
                                                           $this->project_doc->getAllownl2br());
            }
            else
                $this->page_content = i18n('This is a new page!');

            $title = i18n('Edit %(title)s - Documentation - %(name)s',
                          array('title' => $this->page_name,
                                'name' => $this->name
                         ));
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'log' && !empty($this->page[5]))
        {
            if (empty($this->page[5]))
                $this->page_name = 'HomePage';
            else
                $this->page_name = $this->page[5];

            $forcedate = explode(':', $this->page_name);
            if (isset($forcedate[1]))
                exit('Error.');

            if (!$this->project_doc->load($this->id, $this->page_name))
                $this->error->displayError(i18n('No content available.'), 0);

            $title = i18n('%(title)s - Revision history - Documentation - %(name)s',
                          array('title' => $this->page_name,
                                'name' => $this->name
                         ));

            $this->metatags['feed'] = 'project/'.$this->dbname.'/doc/log/'.$this->page_name;
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'diff' && !empty($this->page[5]))
        {
            if (empty($this->page[5]))
                $this->page_name_diff = 'HomePage';
            else
                $this->page_name_diff = $this->page[5];

            $forcedate = explode(':', $this->page_name_diff);
            if (!isset($forcedate[1]))
                exit('Error.');

            $title = i18n('%(title)s - Differences - Documentation - %(name)s',
                          array('title' => $forcedate[0],
                                'name' => $this->name
                         ));

            $req = explode(':', $this->page_name_diff);
            $this->page_name = $req[0];
        }
        elseif (empty($this->page[5]))
        {
            if (empty($this->page[4]))
                $this->page_name = 'HomePage';
            else
                $this->page_name = $this->page[4];

            $forcedate = explode(':', $this->page_name);
            if (isset($forcedate[1]))
            {
                $date = $forcedate[1];
                $this->page_name = $forcedate[0];
            }
            else
                $date = 'LATEST';

            if ($this->project_doc->load($this->id, $this->page_name, $date))
            {
                $this->page_content = $this->project_doc->getText();
                $this->allow_nl2br = $this->project_doc->getAllownl2br();
            }
            else
            {
                $this->page_content = i18n("This page doesn't exit yet.<br /><br />
                To make a link you have to use the !CamelCase style, for example: HomePage.<br />
                You can also make a [wiki=HomePage link to a !CamelCase page] (by using <em>[wiki=!PageName link name]</em>)!");
                $this->allow_nl2br = FALSE;
            }

            $title = i18n('%(title)s - Documentation - %(name)s',
                          array('title' => $this->page_name,
                                'name' => $this->name
                         ));
        }
        else
            exit('Error.');

        $this->metatags['title'] = $title;
        $this->metatags['feed'] = 'project/'.$this->dbname.'/doc/log/'.$this->page_name;
        $this->metatags['javascript'] = 'public/textview-func.js';

        // Check if the given pagename is correct
        $is_valid_pagename = preg_match('/^(([A-Z]{1}[a-z]+){2,})$/D', urldecode($this->page_name));
        if (!$is_valid_pagename)
            $this->error->displayError(i18n('Page name is not well formed.'), 0);

    }

    function showFeed()
    {
        if (!empty($this->page[4]) && $this->page[4] == 'log' && !empty($this->page[5]))
        {
            $feed_array['title'] = i18n('%(name)s Log', array('name' => $this->page_name));
            $feed_array['link'] = CT_BASEURL.'project/'.$this->dbname.'/doc/log/'.$this->page_name;
            $feed_array['description'] = i18n('Revision history for %(name)s.', array('name' => $this->page_name));

            $log = $this->project_doc->getPageLog();
            for ($i=0; $i<count($log); $i++)
            {
                $nck = $log[$i]['unregistered_nick'];
                if (!empty($nck))
                    $nickname = htmlspecialchars($nck);
                else
                {
                    $user = getUser($log[$i]['registered_id'], $this->ct_db);
                    $nickname = htmlspecialchars($user->getNickname());
                }

                $feed_array['threads'][$i]['title'] = i18n('%(name)s - %(date)s',
                                                           array('name' => $this->page_name,
                                                                 'date' => i18nDate($log[$i]['datetime'], $this->lang)
                                                          ));
                $feed_array['threads'][$i]['pubDate'] = $log[$i]['datetime'];
                $feed_array['threads'][$i]['guid'] = CT_BASEURL.'project/'.$this->dbname.'/doc/'.$this->page_name.':'.convertDate($log[$i]['datetime'], 'datetime', 'timestamp');
                $feed_array['threads'][$i]['link'] = CT_BASEURL.'project/'.$this->dbname.'/doc/'.$this->page_name.':'.convertDate($log[$i]['datetime'], 'datetime', 'timestamp');
                $feed_array['threads'][$i]['dc:creator'] = $nickname;
                $feed_array['threads'][$i]['description'] = htmlspecialchars($log[$i]['log']);
            }

            return $feed_array;
        }
        elseif (empty($this->page[4]))
        {
            $feed_array['title'] = i18n('%(name)s documentation', array('name' => $this->name));
            $feed_array['link'] = CT_BASEURL.'project/'.$this->dbname.'/doc/log/';
            $feed_array['description'] = i18n('Recent modifications to the documentation of %(name)s.', array('name' => $this->name));

            $log = $this->project_doc->getLatest($this->id);
            for ($i=0; $i<count($log); $i++)
            {
                $nck = $log[$i]['unregistered_nick'];
                if (!empty($nck))
                    $nickname = htmlspecialchars($nck);
                else
                {
                    $user = getUser($log[$i]['registered_id'], $this->ct_db);
                    $nickname = htmlspecialchars($user->getNickname());
                }

                $feed_array['threads'][$i]['title'] = i18n('%(name)s - %(date)s',
                                                           array('name' => htmlspecialchars($log[$i]['link']),
                                                                 'date' => i18nDate($log[$i]['datetime'], $this->lang)
                                                          ));
                $feed_array['threads'][$i]['pubDate'] = $log[$i]['datetime'];
                $feed_array['threads'][$i]['guid'] = CT_BASEURL.'project/'.$this->dbname.'/doc/'.htmlspecialchars($log[$i]['link']).':'.convertDate($log[$i]['datetime'], 'datetime', 'timestamp');
                $feed_array['threads'][$i]['link'] = CT_BASEURL.'project/'.$this->dbname.'/doc/'.htmlspecialchars($log[$i]['link']).':'.convertDate($log[$i]['datetime'], 'datetime', 'timestamp');
                $feed_array['threads'][$i]['dc:creator'] = $nickname;
                $feed_array['threads'][$i]['description'] = htmlspecialchars($log[$i]['log']);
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

        if (isset($_POST['text']))
        {
            if ($this->ct_session->isLogged())
            {
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                {
                    if (!in_array($_POST['rule'], array('true', 'false')))
                        exit('Error.');

                    if ($_POST['rule'] == 'false')
                        $this->form_rule = FALSE;
                    else
                        $this->form_rule = TRUE;
                }
                else
                    $this->form_rule = TRUE;
            }
            else
                $this->form_rule = TRUE;

            // Texts are now written in Markdown
            require_once(CT_BASEDIR.'/inc/classes/textview.php');
            $this->form_allow_nl2br = Textview::FORMAT_MARKDOWN;

            $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);
            $this->form_log = $this->ct_db->cleanentry($_POST['log'], TRUE);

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

            if (!$this->form_error)
            {
                if (isset($_POST['previsualise']))
                    $this->form_previsualise = $this->form_text;
                else
                {
                    $this->project_doc->addPage($this->id, array('link' => $this->page_name,
                                                                 'text' => $this->form_text,
                                                                 'log' => $this->form_log,
                                                                 'allow_nl2br' => $this->form_allow_nl2br,
                                                                 'is_public' => $this->form_rule,
                                                                 'datetime' => date('Y-m-d H:i:s'),
                                                                 'unregistered_nick' => $unregistered_nick,
                                                                 'registered_id' => $registered_id,
                                                                 'author_ip' => $_SESSION['ip']
                                                                ));

                    deleteCacheVersion('/project/'.$this->dbname.'/doc/'.$this->page_name);
                    deleteCacheVersion('/project/'.$this->dbname.'/doc/log/'.$this->page_name);
                    deleteCacheVersion('/project/'.$this->dbname.'/doc');
                    deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);

                    Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/doc/'.$this->page_name);
                }
            }
        }
    }

    function constructView()
    {
        $textview = getClass('textview');

        if (!empty($this->page[4]) && $this->page[4] == 'edit' &&
            !empty($this->page[5]))
        {
            // Edit a page
            $construct['__tpl__'] = 'doc-edit.tpl';

            $construct['pagename'] = $this->page_name;

            if (!empty($this->page_content))
                if (isset($this->form_allow_nl2br))
                    $allow = $this->form_allow_nl2br;
                else
                    $allow = $this->project_doc->getAllownl2br();
            else
                $allow = TRUE;

            if (!empty($this->form_text))
                $value = htmlspecialchars($this->form_text);
            else
                $value = htmlspecialchars($this->page_content);

            $textview->setProjectLanguages($this->project->getLanguages());
            $construct['textview'] = $textview->loadView($value, $allow);
            $construct['form_error'] = $this->form_error;

            if (isset($this->form_previsualise) && is_string($this->form_previsualise))
            {
                $output = $textview->prepare($this->form_previsualise, $this->form_allow_nl2br, $this->dbname);
                $construct['form_previsualise'] = $output['content'];
            }
            else
                $construct['form_previsualise'] = FALSE;

            if (!empty($this->form_log))
                $construct['form_log'] = htmlspecialchars($this->form_log);
            else
                $construct['form_log'] = '';

            if ($this->ct_session->isLogged())
                $construct['is_logged'] = TRUE;
            else
            {
                $construct['is_logged'] = FALSE;
                $construct['captcha'] = generateCaptcha();

                if (!empty($this->form_nickname))
                    $construct['form_nick'] = htmlspecialchars($this->form_nickname);
                else
                    $construct['form_nick'] = '';
            }

            $construct['is_projectadmin'] = FALSE;
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $construct['is_projectadmin'] = TRUE;

            $construct['page_ispublic'] = $this->project_doc->getIs_public();
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'log' &&
                !empty($this->page[5]))
        {
            // Page log
            $construct['__tpl__'] = 'doc-log.tpl';

            $construct['_dbname'] = $this->dbname;
            $construct['pagename'] = $this->page_name;

            $construct['feed'] = i18n('This page feed: %(rss)s or %(atom)s.',
                                  array('rss' => '<a href="rss/project/'.$this->dbname.'/doc/log/'.$this->page_name.'">'.
                                                 i18n('RSS').'</a>',
                                        'atom' => '<a href="atom/project/'.$this->dbname.'/doc/log/'.$this->page_name.'">'.
                                                  i18n('Atom').'</a>'));

            $construct['log'] = array();

            $log = $this->project_doc->getPageLog();
            foreach ($log as $item)
            {
                $date = explode(' ', i18nDate($item['datetime'], $this->lang));
                $time = convertDate($item['datetime'], 'datetime', 'timestamp');

                $nck = $item['unregistered_nick'];
                if (!empty($nck))
                    $nickname = '<strong>'.htmlspecialchars($item['unregistered_nick']).'</strong>';
                else
                {
                    $user = getUser($item['registered_id'], $this->ct_db);
                    $nick = htmlspecialchars($user->getNickname());
                    $nickname = '<a href="users/show/'.$nick.'">'.$nick.'</a>';
                }

                array_push($construct['log'],
                    array('date' => $date[0],
                          'time' => $time,
                          'nick' => $nickname,
                          'log'  => htmlspecialchars($item['log'])));
            }
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'diff' &&
                !empty($this->page[5]))
        {
            // Differences
            $construct['__tpl__'] = 'doc-diff.tpl';

            $construct['pagename'] = $this->page_name;

            $req = explode(':', $this->page_name_diff);
            $first_version = $req[1];
            $second_version = $req[2];

            // Get datas for the first revision
            if (!$this->project_doc->load($this->id, $this->page_name, $first_version))
                exit('Error');

            $first_text = $this->project_doc->getText();
            $first_date = $this->project_doc->getDatetime();

            // Reset the object
            $this->project_doc->unload();

            // Get datas for the second revision
            if (!$this->project_doc->load($this->id, $this->page_name, $second_version))
                exit('Error');

            $second_text = $this->project_doc->getText();
            $second_date = $this->project_doc->getDatetime();

            // Request diff lib
            require(CT_BASEDIR.'/inc/libs/diff.class.php');
            $diff = new Diff(explode("\n", $first_text),
                             explode("\n", $second_text), 1);

            $construct['output'] = $diff->output;

            $construct['infos'] = i18n('Differences between %(first)s and %(second)s (latest).',
                array('first' => '<a href="project/'.$this->dbname.'/doc/'.$this->page_name.':'.convertDate($first_date, 'datetime', 'timestamp').'"><strong>'.i18nDate($first_date, $this->lang).'</strong></a>',
                      'second' => '<a href="project/'.$this->dbname.'/doc/'.$this->page_name.':'.convertDate($second_date, 'datetime', 'timestamp').'"><strong>'.i18nDate($second_date, $this->lang).'</strong></a>'));

            $construct['fsrc'] = htmlspecialchars($first_text);
            $construct['ssrc'] = htmlspecialchars($second_text);
        }
        elseif (empty($this->page[5]))
        {
            // Page
            $construct['__tpl__'] = 'doc-page.tpl';

            $output = $textview->prepare($this->page_content,
                                         $this->allow_nl2br,
                                         $this->dbname);

            $construct['_dbname'] = $this->dbname;
            $construct['pagename'] = $this->page_name;

            $wikimenu = $output['menu'];
            if (!empty($output['menu']))
            {
                $menu = '';

                $i = 0;
                $j = 1;
                foreach ($wikimenu as $element)
                {
                    $menu .= '<li style="margin-top: 10px;">
                    <a href="project/'.$this->dbname.'/doc/'.$this->page_name.'#title-'.$j.'" style="font-weight: bold;">'.strip_tags($element[0]).'</a><br />';
                    $j ++;

                    foreach ($element[1] as $subelement)
                    {
                        $menu .= '<a href="project/'.$this->dbname.'/doc/'.$this->page_name.'#subtitle-'.$i.'" style="font-style: italic;">'.strip_tags($subelement).'</a><br />';
                        $i ++;
                    }

                    $menu .= '</li>';
                }

                $construct['wikimenu'] = $menu;
            }
            else
                $construct['wikimenu'] = FALSE;

            $construct['islatest'] = $this->project_doc->isLatest();
            $construct['content'] = $output['content'];
            $construct['contentsource'] = htmlspecialchars($this->project_doc->getText());

            // Feeds
            $construct['feed_page'] = i18n('This page feed: %(rss)s or %(atom)s.',
                                       array('rss' => '<a href="rss/project/'.$this->dbname.'/doc/log/'.$this->page_name.'">'.
                                                      i18n('RSS').'</a>',
                                             'atom' => '<a href="atom/project/'.$this->dbname.'/doc/log/'.$this->page_name.'">'.
                                                       i18n('Atom').'</a>'));

            $construct['feed_global'] = i18n('Global feed: %(rss)s or %(atom)s.',
                                         array('rss' => '<a href="rss/project/'.$this->dbname.'/doc">'.
                                                        i18n('RSS').'</a>',
                                               'atom' => '<a href="atom/project/'.$this->dbname.'/doc">'.
                                                         i18n('Atom').'</a>'));
        }

        return $construct;
    }
}
?>