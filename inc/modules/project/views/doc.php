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
           $page_exists,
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

        // The form to create a page, without JavaScript
        if (!empty($this->page[4]) && $this->page[4] == 'edit' && empty($this->page[5]) &&
            isset($_GET['page']) && is_string($_GET['page']) && preg_match('/^(([A-Z]{1}[a-z]+){2,})$/D', $_GET['page']))
        {
            Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/doc/edit/'.$_GET['page']);
            exit();
        }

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
                $this->page_content = '';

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
            if (count($forcedate) != 3 || !ctype_digit($forcedate[1]) || !ctype_digit($forcedate[2]))
                $this->error->displayError(i18n('404 Document not found.'), 0, '404 Not Found');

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

            if ($date != 'LATEST' && !ctype_digit($date))
                $this->error->displayError(i18n('404 Document not found.'), 0, '404 Not Found');

            $this->page_exists = $this->project_doc->load($this->id, $this->page_name, $date);
            if ($this->page_exists)
            {
                $this->page_content = $this->project_doc->getText();
                $this->allow_nl2br = $this->project_doc->getAllownl2br();
            }
            else
            {
                // An old revision that does not exist
                if ($date != 'LATEST')
                    $this->error->displayError(i18n('404 Document not found.'), 0, '404 Not Found');

                $this->page_content = '';
                $this->allow_nl2br = 2;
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
        $this->metatags['javascript'] = array('public/textview-func.js', 'public/doc.js');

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
                    if (!in_array($_POST['rule'] ?? 'true', array('true', 'false')))
                        exit('Error.');

                    if (($_POST['rule'] ?? 'true') == 'false')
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
            $this->form_log = $this->ct_db->cleanentry($_POST['log'] ?? '', TRUE);

            if ($this->ct_session->isLogged())
            {
                $unregistered_nick = '';
                $registered_id = $_SESSION['id'];
            }
            else
            {
                $unregistered_nick = $this->ct_db->cleanentry($_POST['nickname'] ?? '', TRUE);
                $this->form_nickname = $unregistered_nick;

                // No special chars in the nickname
                if (!preg_match('/^[0-9A-Za-z_-]+$/D', $unregistered_nick))
                    $this->form_error = i18n('No special characters in nickname (Authorized characters are 0-9, A-Z and a-z).');

                // Captcha
                $captcha = $this->ct_db->cleanentry($_POST[$_SESSION['captcha'] ?? ''] ?? '', TRUE);
                $captcha_ = $this->ct_db->cleanentry($_POST['captcha_'] ?? '', TRUE);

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

                // The column is an integer: 0 is nobody
                $registered_id = 0;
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
                    exit();
                }
            }
        }
    }

    /**
     * The author of a revision, as an avatar and a name
     */
    private function author($row)
    {
        if (!empty($row['unregistered_nick']) || empty($row['registered_id']))
            return array('html' => '<span class="dc-author"><span class="dc-anon"><i class="fas fa-user-secret"></i></span><strong>'.
                                   htmlspecialchars($row['unregistered_nick']).'</strong></span>',
                         'name' => htmlspecialchars($row['unregistered_nick']),
                         'guest' => TRUE);

        $nick = show_user_infos((int)$row['registered_id'], $this->ct_db, $this->lang, 'nickname');
        return array('html' => '<span class="dc-author">'.show_user_infos((int)$row['registered_id'], $this->ct_db, $this->lang, 'mini').
                               '<a href="users/show/'.$nick.'">'.$nick.'</a></span>',
                     'name' => $nick,
                     'guest' => FALSE);
    }


    /**
     * A page name for the eyes: "InstallGuide" gives "Install guide"
     */
    public static function title($name)
    {
        $words = preg_split('/(?<=[a-z])(?=[A-Z])/', $name);
        $title = array_shift($words);
        foreach ($words as $word)
            $title .= ' '.mb_strtolower($word);

        return htmlspecialchars($title);
    }


    /**
     * The pages of the project and the latest changes, for the side
     */
    private function sideLists(&$construct)
    {
        $construct['pages'] = array();
        foreach ($this->project_doc->getPages($this->id) as $row)
            $construct['pages'][] = array('name'    => htmlspecialchars($row['link']),
                                          'title'   => self::title($row['link']),
                                          'current' => ($row['link'] == $this->page_name),
                                          'home'    => ($row['link'] == 'HomePage'));
        usort($construct['pages'], function ($a, $b) {
            return ($b['home'] <=> $a['home']) ?: strcmp($a['title'], $b['title']);
        });

        $construct['recent'] = array();
        foreach (array_slice($this->project_doc->getLatest($this->id), 0, 5) as $row)
        {
            $author = $this->author($row);
            $construct['recent'][] = array('name'     => htmlspecialchars($row['link']),
                                           'title'    => self::title($row['link']),
                                           'url'      => 'project/'.$this->dbname.'/doc/'.htmlspecialchars($row['link']),
                                           'author'   => $author['name'],
                                           'log'      => htmlspecialchars($row['log']),
                                           'date'     => i18nDate($row['datetime'], $this->lang),
                                           'date_rel' => i18nDate($row['datetime'], $this->lang, TRUE));
        }
    }


    /**
     * Can the current user edit the page
     */
    private function canEdit($is_public)
    {
        if ($is_public)
            return TRUE;

        return $this->ct_session->isLogged() &&
               (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                is_affiliation($_SESSION['id'], $this->id, $this->ct_db));
    }


    /**
     * Line differences between two texts
     *
     * @return
     *   The rows of a table (HTML), the number of added lines and the number
     *   of deleted lines.
     */
    private static function diffRows($old, $new)
    {
        $a = explode("\n", str_replace("\r\n", "\n", $old));
        $b = explode("\n", str_replace("\r\n", "\n", $new));

        // Common beginning and end, then the longest common subsequence
        $start = 0;
        while ($start < count($a) && $start < count($b) && $a[$start] === $b[$start])
            $start ++;
        $end = 0;
        while ($end < count($a) - $start && $end < count($b) - $start &&
               $a[count($a) - 1 - $end] === $b[count($b) - 1 - $end])
            $end ++;

        $ma = array_slice($a, $start, count($a) - $start - $end);
        $mb = array_slice($b, $start, count($b) - $start - $end);
        $n = count($ma);
        $m = count($mb);

        $ops = array();
        for ($i = 0; $i < $start; $i++)
            $ops[] = array('=', $a[$i], $i + 1, $i + 1);

        if ($n * $m > 4000000)
        {
            // Too big for the table: everything changed
            foreach ($ma as $i => $line)
                $ops[] = array('-', $line, $start + $i + 1, 0);
            foreach ($mb as $j => $line)
                $ops[] = array('+', $line, 0, $start + $j + 1);
        }
        else
        {
            $len = array_fill(0, $n + 1, array_fill(0, $m + 1, 0));
            for ($i = $n - 1; $i >= 0; $i--)
                for ($j = $m - 1; $j >= 0; $j--)
                    $len[$i][$j] = ($ma[$i] === $mb[$j]) ? $len[$i + 1][$j + 1] + 1 : max($len[$i + 1][$j], $len[$i][$j + 1]);

            $i = 0;
            $j = 0;
            while ($i < $n || $j < $m)
            {
                if ($i < $n && $j < $m && $ma[$i] === $mb[$j])
                {
                    $ops[] = array('=', $ma[$i], $start + $i + 1, $start + $j + 1);
                    $i ++;
                    $j ++;
                }
                elseif ($i < $n && ($j == $m || $len[$i + 1][$j] >= $len[$i][$j + 1]))
                {
                    // Deletions first, as in a unified diff
                    $ops[] = array('-', $ma[$i], $start + $i + 1, 0);
                    $i ++;
                }
                else
                {
                    $ops[] = array('+', $mb[$j], 0, $start + $j + 1);
                    $j ++;
                }
            }
        }

        for ($k = $end; $k > 0; $k--)
            $ops[] = array('=', $a[count($a) - $k], count($a) - $k + 1, count($b) - $k + 1);

        // Keep three lines of context around the changes
        $show = array();
        foreach ($ops as $k => $op)
            if ($op[0] != '=')
                for ($c = max(0, $k - 3); $c <= min(count($ops) - 1, $k + 3); $c++)
                    $show[$c] = TRUE;

        $rows = '';
        $add = 0;
        $del = 0;
        $previous = -2;
        $latest_del = FALSE;
        foreach ($ops as $k => $op)
        {
            if (!isset($show[$k]))
                continue;

            if ($k != $previous + 1)
                $rows .= '<tr class="d-hunk"><td class="ln"></td><td class="ln"></td><td class="code">'.
                         i18n('Line %(nb)d', array('nb' => ($op[2]) ? $op[2] : $op[3])).'</td></tr>';
            $previous = $k;

            $code = htmlspecialchars($op[1]);
            if ($op[0] == '-')
            {
                $rows .= '<tr class="d-del"><td class="ln">'.$op[2].'</td><td class="ln"></td><td class="code"><span class="d-sign">-</span>'.$code.'</td></tr>';
                $del ++;
                $latest_del = $op[1];
            }
            elseif ($op[0] == '+')
            {
                // Show what changed in the line
                if ($latest_del !== FALSE && $latest_del !== '' && $op[1] !== '')
                {
                    $p = 0;
                    $max = min(mb_strlen($latest_del), mb_strlen($op[1]));
                    while ($p < $max && mb_substr($latest_del, $p, 1) === mb_substr($op[1], $p, 1))
                        $p ++;
                    $q = 0;
                    while ($q < $max - $p && mb_substr($latest_del, -1 - $q, 1) === mb_substr($op[1], -1 - $q, 1))
                        $q ++;
                    $changed = mb_substr($op[1], $p, mb_strlen($op[1]) - $p - $q);
                    if ($changed !== '' && $changed !== $op[1])
                        $code = htmlspecialchars(mb_substr($op[1], 0, $p)).'<span class="diffnew">'.htmlspecialchars($changed).'</span>'.
                                htmlspecialchars(mb_substr($op[1], mb_strlen($op[1]) - $q));
                }
                $rows .= '<tr class="d-add"><td class="ln"></td><td class="ln">'.$op[3].'</td><td class="code"><span class="d-sign">+</span>'.$code.'</td></tr>';
                $add ++;
                $latest_del = FALSE;
            }
            else
            {
                $rows .= '<tr><td class="ln">'.$op[2].'</td><td class="ln">'.$op[3].'</td><td class="code"><span class="d-sign"> </span>'.$code.'</td></tr>';
                $latest_del = FALSE;
            }
        }

        return array($rows, $add, $del);
    }


    function constructView()
    {
        $textview = getClass('textview');

        $construct = array();
        $construct['_dbname'] = $this->dbname;
        $construct['pagename'] = $this->page_name;
        $construct['pagetitle'] = self::title($this->page_name);
        $base = 'project/'.$this->dbname.'/doc/';
        $construct['base'] = $base;
        $construct['ui_lang'] = $this->lang;

        if (!empty($this->page[4]) && $this->page[4] == 'edit' &&
            !empty($this->page[5]))
        {
            // Edit a page
            $construct['__tpl__'] = 'doc-edit.tpl';

            $construct['is_new'] = !$this->project_doc->getId();

            if (isset($this->form_allow_nl2br))
                $allow = $this->form_allow_nl2br;
            elseif (!$construct['is_new'])
                $allow = $this->project_doc->getAllownl2br();
            else
                $allow = TRUE;

            if (isset($this->form_text) && $this->form_text !== '')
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

            $construct['form_log'] = (!empty($this->form_log)) ? htmlspecialchars($this->form_log) : '';

            $construct['is_logged'] = $this->ct_session->isLogged();
            if (!$construct['is_logged'])
            {
                $construct['captcha'] = generateCaptcha();
                $construct['form_nick'] = (!empty($this->form_nickname)) ? htmlspecialchars($this->form_nickname) : '';
            }

            $construct['is_projectadmin'] = $this->ct_session->isLogged() &&
                                            (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                                             is_affiliation($_SESSION['id'], $this->id, $this->ct_db));

            $construct['page_ispublic'] = (isset($this->form_rule)) ? $this->form_rule :
                                          (($construct['is_new']) ? TRUE : $this->project_doc->getIs_public());
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'log' &&
                !empty($this->page[5]))
        {
            // Page log
            $construct['__tpl__'] = 'doc-log.tpl';

            $construct['log'] = array();
            $log = $this->project_doc->getPageLog();
            $authors = array();
            foreach ($log as $i => $item)
            {
                $time = convertDate($item['datetime'], 'datetime', 'timestamp');
                $author = $this->author($item);
                $authors[$author['name']] = TRUE;

                $construct['log'][] = array('time'     => $time,
                                            'url'      => $base.$this->page_name.':'.$time,
                                            'author'   => $author['html'],
                                            'guest'    => $author['guest'],
                                            'log'      => htmlspecialchars($item['log']),
                                            'size'     => mb_strlen($item['text']),
                                            'date'     => i18nDate($item['datetime'], $this->lang),
                                            'date_rel' => i18nDate($item['datetime'], $this->lang, TRUE),
                                            'diff'     => isset($log[$i + 1]) ?
                                                          $base.'diff/'.$this->page_name.':'.convertDate($log[$i + 1]['datetime'], 'datetime', 'timestamp').':'.$time : FALSE);
            }

            // The size of each change
            foreach ($construct['log'] as $i => $item)
                $construct['log'][$i]['delta'] = isset($construct['log'][$i + 1]) ? $item['size'] - $construct['log'][$i + 1]['size'] : $item['size'];

            $construct['nb_authors'] = count($authors);
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'diff' &&
                !empty($this->page[5]))
        {
            // Differences
            $construct['__tpl__'] = 'doc-diff.tpl';

            $req = explode(':', $this->page_name_diff);
            $versions = array();
            foreach (array($req[1], $req[2]) as $n => $version)
            {
                $this->project_doc->unload();
                if (!$this->project_doc->load($this->id, $this->page_name, $version))
                    $this->error->displayError(i18n('404 Document not found.'), 0, '404 Not Found');

                $row = array('unregistered_nick' => $this->project_doc->getUnregistered_nick(),
                             'registered_id'     => $this->project_doc->getRegistered_id());
                $author = $this->author($row);
                $versions[$n] = array('text'     => $this->project_doc->getText(),
                                      'url'      => $base.$this->page_name.':'.$version,
                                      'author'   => $author['html'],
                                      'log'      => htmlspecialchars($this->project_doc->getLog()),
                                      'latest'   => $this->project_doc->isLatest(),
                                      'date'     => i18nDate($this->project_doc->getDatetime(), $this->lang),
                                      'date_rel' => i18nDate($this->project_doc->getDatetime(), $this->lang, TRUE));
            }

            list($construct['rows'], $construct['add'], $construct['del']) = self::diffRows($versions[0]['text'], $versions[1]['text']);
            unset($versions[0]['text'], $versions[1]['text']);
            $construct['old'] = $versions[0];
            $construct['new'] = $versions[1];
        }
        else
        {
            // Page
            $construct['__tpl__'] = 'doc-page.tpl';

            $construct['exists'] = $this->page_exists;
            $construct['toc'] = array();
            $construct['content'] = '';

            if ($this->page_exists)
            {
                $output = $textview->prepare($this->page_content, $this->allow_nl2br, $this->dbname);
                $construct['content'] = $output['content'];

                // The anchors that Textview gives to the titles
                $j = 1;
                $i = 0;
                foreach ($output['menu'] as $element)
                {
                    $subs = array();
                    foreach ($element[1] as $subelement)
                        $subs[] = array('anchor' => 'subtitle-'.($i++), 'title' => strip_tags($subelement));
                    $construct['toc'][] = array('anchor' => 'title-'.($j++), 'title' => strip_tags($element[0]), 'subs' => $subs);
                }

                $author = $this->author(array('unregistered_nick' => $this->project_doc->getUnregistered_nick(),
                                              'registered_id'     => $this->project_doc->getRegistered_id()));
                $construct['author'] = $author['html'];
                $construct['log'] = htmlspecialchars($this->project_doc->getLog());
                $construct['date'] = i18nDate($this->project_doc->getDatetime(), $this->lang);
                $construct['date_rel'] = i18nDate($this->project_doc->getDatetime(), $this->lang, TRUE);
                $construct['islatest'] = $this->project_doc->isLatest();
                $construct['revisions'] = count($this->project_doc->getPageLog());
                $construct['can_edit'] = $this->canEdit($this->project_doc->getIs_public());
                $construct['contentsource'] = htmlspecialchars($this->project_doc->getText());

                if (!$construct['islatest'])
                {
                    $log = $this->project_doc->getPageLog();
                    $construct['diff_latest'] = $base.'diff/'.$this->page_name.':'.
                                                convertDate($this->project_doc->getDatetime(), 'datetime', 'timestamp').':'.
                                                convertDate($log[0]['datetime'], 'datetime', 'timestamp');
                }
            }
            else
                $construct['can_edit'] = TRUE;
        }

        $this->sideLists($construct);

        return $construct;
    }
}
