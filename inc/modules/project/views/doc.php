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

                $this->page_content = $this->project_doc->getText();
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
                exit('Error.');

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

        // Check if the given pagename is correct
        $is_valid_pagename = ereg('^(([A-Z]{1}[a-z]+){2,})$', urldecode($this->page_name));
        if (!$is_valid_pagename)
            $this->error->displayError(i18n('Page name is not well formed.'), 0);

    }

    function showFeed()
    {
        global $baseurl;

        if (!empty($this->page[4]) && $this->page[4] == 'log' && !empty($this->page[5]))
        {
            $feed_array['title'] = i18n('%(name)s log', array('name' => $this->page_name));
            $feed_array['link'] = 'project/'.$this->dbname.'/doc/log/'.$this->page_name;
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
                $feed_array['threads'][$i]['guid'] = $baseurl.'project/'.$this->dbname.'/doc/'.$this->page_name.':'.convertDate($log[$i]['datetime'], 'datetime', 'timestamp');
                $feed_array['threads'][$i]['link'] = $baseurl.'project/'.$this->dbname.'/doc/'.$this->page_name.':'.convertDate($log[$i]['datetime'], 'datetime', 'timestamp');
                $feed_array['threads'][$i]['dc:creator'] = $nickname;
                $feed_array['threads'][$i]['description'] = htmlspecialchars($log[$i]['log']);
            }

            return $feed_array;
        }
        elseif (empty($this->page[4]))
        {
            $feed_array['title'] = i18n('%(name)s documentation', array('name' => $this->name));
            $feed_array['link'] = 'project/'.$this->dbname.'/doc/log/';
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
                                                           array('name' => $this->page_name,
                                                                 'date' => i18nDate($log[$i]['datetime'], $this->lang)
                                                          ));
                $feed_array['threads'][$i]['pubDate'] = $log[$i]['datetime'];
                $feed_array['threads'][$i]['guid'] = $baseurl.'project/'.$this->dbname.'/doc/'.$this->page_name.':'.convertDate($log[$i]['datetime'], 'datetime', 'timestamp');
                $feed_array['threads'][$i]['link'] = $baseurl.'project/'.$this->dbname.'/doc/'.$this->page_name.':'.convertDate($log[$i]['datetime'], 'datetime', 'timestamp');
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
            if (!$this->ct_session->isLogged())
                exit('Error.');

            if (!is_level($_SESSION['id'], 'administrator', $this->ct_db) && !is_affiliation($_SESSION['id'], $this->project->getId(), $this->ct_db))
                exit('Error.');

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

            if (isset($_POST['allow_nl2br']))
                $allow_nl2br = TRUE;
            else
                $allow_nl2br = FALSE;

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

            if ($this->form_text != $this->page_content && !$this->form_error)
            {
                if (isset($_POST['previsualise']))
                    $this->form_previsualise = $this->form_text;
                else
                {

                    $this->project_doc->addPage($this->id, array('link' => $this->page_name,
                                                                 'text' => $this->form_text,
                                                                 'log' => $this->form_log,
                                                                 'allow_nl2br' => $allow_nl2br,
                                                                 'is_public' => $this->form_rule,
                                                                 'datetime' => date('Y-m-d H:i:s'),
                                                                 'unregistered_nick' => $unregistered_nick,
                                                                 'registered_id' => $registered_id,
                                                                 'author_ip' => $_SESSION['ip']
                                                                ));

                    deleteCacheVersion('/project/'.$this->dbname.'/doc/'.$this->page_name);
                    deleteCacheVersion('/project/'.$this->dbname.'/doc/log/'.$this->page_name);
                    deleteCacheVersion('/project/'.$this->dbname.'/doc');
                    deleteCacheVersion('/project/'.$this->dbname.'/timeline');

                    global $baseurl;
                    Header('Location: '.$baseurl.'project/'.$this->dbname.'/doc/'.$this->page_name);
                }
            }
        }
    }

    function showPage()
    {
        $textview = getClass('textview');
        $this->maincontent .= '<h1>'.i18n('Documentation').'</h1>';

        if (!empty($this->page[4]) && $this->page[4] == 'edit' && !empty($this->page[5]))
        {
            if (!empty($this->page_content))
                if ($this->project_doc->getAllownl2br())
                    $allow = TRUE;
                else
                    $allow = FALSE;

            $this->maincontent .= '<h2>Edit '.$this->page_name.'</h2>
            <form action="'.getURLbyTags($this->page).'" method="post" id="form">';

            if (is_string($this->form_error))
                $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';

            if (is_string($this->form_previsualise))
            {
                if (isset($_POST['allow_nl2br']))
                    $allow_nl2br = TRUE;
                else
                    $allow_nl2br = FALSE;

                $output = $textview->prepare($this->form_previsualise, $allow_nl2br, $this->dbname);
                $this->maincontent .= '<div style="margin: 5px;padding: 5px;border: 1px #8e8e8e solid;">'.$output['content'].'</div>';
            }

            if (!empty($this->form_text))
                $value = htmlspecialchars($this->form_text);
            else
                $value = htmlspecialchars($this->page_content);

            $this->maincontent .= '<p><strong>'.i18n('Page content:').'</strong><br />'.$textview->loadView($value, $allow).'<br />
            <br /><strong>'.i18n('Log message:').'</strong><br />
            <input type="text" name="log" style="width: 300px;" value="';

            if (!empty($this->form_log))
                $this->maincontent .= htmlspecialchars($this->form_log);
            else
                $this->maincontent .= '';
            
            $this->maincontent .= '" /></p>';

            if (!$this->ct_session->isLogged())
            {
                $captcha = generateCaptcha();

                $this->maincontent .= '<div style="margin: 20px;width: 280px;border-left: 1px #ccc solid;padding-left: 15px;">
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

            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                {
                    $this->maincontent .= '<div style="margin: 20px;width: 280px;border-left: 1px #ccc solid;padding-left: 15px;">
                    <strong>'.i18n('Select the rule for this page:').'</strong><br />
                    <select name="rule">
                    <option value="true"';

                    if ($this->project_doc->getIs_public())
                        $this->maincontent .= ' selected="selected"';
                    
                    $this->maincontent .= '>'.i18n('Everyone can edit this page').'</option>
                    <option value="false"';

                    if (!$this->project_doc->getIs_public())
                        $this->maincontent .= ' selected="selected"';

                    $this->maincontent .= '>'.i18n('Only projects admins can edit this page').'</option>
                    </select>
                    </div>';
                }

            $this->maincontent .= '
            <p><br /><br />
            <input name="previsualise" type="submit" class="submit" value="'.i18n('Previsualise').'" />
            <input type="submit" class="submit" value="'.i18n('Edit this page').'" style="font-weight: bold;" />
            </p>
            </form>';
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'log' && !empty($this->page[5]))
        {

            $this->maincontent .= '<h2>'.i18n('Revision history for %(name)s', array('name' => $this->page_name)).'</h2>

            <div class="feed" style="background-image: url(\'public/images/feed.png\');">
            '.i18n('Feed subscription: %(rss)s or %(atom)s.',
                   array('rss' => '<a href="rss/project/'.$this->dbname.'/doc/log/'.$this->page_name.'">'.i18n('RSS').'</a>',
                         'atom' => '<a href="atom/project/'.$this->dbname.'/doc/log/'.$this->page_name.'">'.i18n('Atom').'</a>'
                  )).'
            </div>

            <table style="width: 100%;">
            <thead><tr>
            <th class="current-th" style="width: 12%;">'.i18n('Date').'</th>
            <th style="width: 12%;">'.i18n('Author').'</th>
            <th style="width: auto;">'.i18n('Log').'</th>
            </tr></thead>
            <tbody>';

            $log = $this->project_doc->getPageLog();
            for ($i=0; $i<count($log); $i++)
            {
                $date = explode(' ', i18nDate($log[$i]['datetime'], $this->lang));

                $nck = $log[$i]['unregistered_nick'];
                if (!empty($nck))
                    $nickname = '<strong>'.htmlspecialchars($log[$i]['unregistered_nick']).'</strong>';
                else
                {
                    $user = getUser($log[$i]['registered_id'], $this->ct_db);
                    $nick = htmlspecialchars($user->getNickname());
                    $nickname = '<a href="users/show/'.$nick.'">'.$nick.'</a>';
                }

                $this->maincontent .= '<tr>
                <td class="current-td center"><a href="project/'.$this->dbname.'/doc/'.$this->page_name.':'.convertDate($log[$i]['datetime'], 'datetime', 'timestamp').'">'.$date[0].'</a></td>
                <td style="background: #f0f0f0;" class="center">'.$nickname.'</td>
                <td style="background: #f0f0f0;">';

                if ($i != (count($log) - 1))
                    $this->maincontent .= '<a href="project/'.$this->dbname.'/doc/diff/'.$this->page_name.':'.convertDate($log[$i + 1]['datetime'], 'datetime', 'timestamp').':'.convertDate($log[$i]['datetime'], 'datetime', 'timestamp').'">'.i18n('Differences').'</a> - ';

                $this->maincontent .= '<em>'.htmlspecialchars($log[$i]['log']).'</em></td>
                </tr>';
            }

            $this->maincontent .= '</tbody>
            </table>';
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'diff' && !empty($this->page[5]))
        {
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
            global $basedir;
            require($basedir.'/inc/libs/diff.class.php');
            $diff = new Diff(explode("\n", $first_text), explode("\n", $second_text), 1);

            $this->maincontent = '<h1>'.i18n('Documentation').'</h1>
            <h2>'.i18n('Differences for %(name)s', array('name' => $this->page_name)).'</h2>
            '.i18n('Differences between %(first)s and %(second)s (latest).',
                   array('first' => '<a href="project/'.$this->dbname.'/doc/'.$this->page_name.':'.convertDate($first_date, 'datetime', 'timestamp').'"><strong>'.i18nDate($first_date, $this->lang).'</strong></a>',
                         'second' => '<a href="project/'.$this->dbname.'/doc/'.$this->page_name.':'.convertDate($second_date, 'datetime', 'timestamp').'"><strong>'.i18nDate($second_date, $this->lang).'</strong></a>'
                  )).'<div class="code">'.$diff->output.'</div>
            
            <p style="margin-top: 20px;display: block;margin-left: auto;margin-right: auto;width: 95%;">
            <textarea name="first" style="width: 45%;" rows="20" cols="30" readonly="readonly">'.htmlspecialchars($first_text).'</textarea>
            &nbsp;&nbsp;&nbsp;
            <textarea name="second" style="width: 45%;" rows="20" cols="30" readonly="readonly">'.htmlspecialchars($second_text).'</textarea>
            </p>';
        }
        elseif (empty($this->page[5]))
        {
            $output = $textview->prepare($this->page_content, $this->allow_nl2br, $this->dbname);

            $this->maincontent .= '<h2><a href="project/'.$this->dbname.'/doc/'.$this->page_name.'">'.$this->page_name.'</a></h2>
            <div style="float: right;padding-left: 5px;margin-left: 5px;margin-bottom: 5px;padding-right: 5px;border-bottom: 1px #8e8e8e dashed;border-left: 1px #8e8e8e dashed;background: #FFFAFA;width: 19%;">
            <a href="project/'.$this->dbname.'/doc/edit/'.$this->page_name.'">
              <span style="background-image: url(\'public/images/icons/actions/gtk-edit.png\');" class="button">'.i18n('Edit this page').'</span></a>

            <a href="project/'.$this->dbname.'/doc/log/'.$this->page_name.'">
              <span style="background-image: url(\'public/images/icons/apps/logviewer.png\');" class="button">'.i18n('Revision history').'</span></a>';

            $wikimenu = $output['menu'];
            if (!empty($output['menu']))
            {
                $this->maincontent .= '<div style="font-size: 0.8em;margin-top: 10px;">
                <h3>'.i18n('Page menu').'</h3>
                <ul>';

                $i = 0;
                $j = 1;
                foreach ($wikimenu as $element)
                {
                    $this->maincontent .= '<li style="margin-top: 10px;">
                    <a href="project/'.$this->dbname.'/doc/'.$this->page_name.'#title-'.$j.'" style="font-weight: bold;">'.$element[0].'</a><br />';
                    $j ++;

                    foreach ($element[1] as $subelement)
                    {
                        $this->maincontent .= '<a href="project/'.$this->dbname.'/doc/'.$this->page_name.'#subtitle-'.$i.'" style="font-style: italic;">'.$subelement.'</a><br />';
                        $i ++;
                    }

                    $this->maincontent .= '</li>';
                }

                $this->maincontent .= '</ul>
                </div>';
            }
            $this->maincontent .= '</div>
            <div style="min-height: 100px;">';

            if (!$this->project_doc->isLatest())
                $this->maincontent .= '<div style="background: #f0f0f0;border: 1px #8e8e8e solid;width: 60%;margin: 10px;padding: 10px;">
                '.i18n('Warning: The page you are currently viewing is not the last revision. To view the current version, %(link)s.', 
                       array('link' => '<a href="project/'.$this->dbname.'/doc/'.$this->page_name.'">'.i18n('click here').'</a>')).'
                </div>';

            $this->maincontent .= $output['content'];

            if (!$this->project_doc->isLatest())
                $this->maincontent .= '<br />
                <textarea cols="100" rows="20" style="margin-top: 20px;width: 98%;">'.htmlspecialchars($this->project_doc->getText()).'</textarea>';

            $this->maincontent .= '</div>
            <div style="margin-top: 10px;border-top: 1px #ccc solid;">&nbsp;</div>
            <div class="feed" style="background-image: url(\'public/images/feed.png\');margin-bottom: 10px;">
            '.i18n('This page feed: %(rss)s or %(atom)s.',
                   array('rss' => '<a href="rss/project/'.$this->dbname.'/doc/log/'.$this->page_name.'">'.i18n('RSS').'</a>',
                         'atom' => '<a href="atom/project/'.$this->dbname.'/doc/log/'.$this->page_name.'">'.i18n('Atom').'</a>'
                  )).'
            </div>

            <div class="feed" style="background-image: url(\'public/images/feed.png\');">
            '.i18n('Global feed: %(rss)s or %(atom)s.',
                   array('rss' => '<a href="rss/project/'.$this->dbname.'/doc">'.i18n('RSS').'</a>',
                         'atom' => '<a href="atom/project/'.$this->dbname.'/doc">'.i18n('Atom').'</a>'
                  )).'
            </div>
            ';
        }

        return $this->maincontent;
    }
}
?>