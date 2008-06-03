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
            $this->error->displayError(_('Project not found.'), 0);

        $this->isvalid = $this->project->getValidity();
        if (!$this->isvalid)
            $this->error->displayError(_('This project have to be validated.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->downloads = $this->project->getDownloads();

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_versions = getClass('project.versions', $this->ct_db);
        $this->project_bugs = getClass('project.bugs', $this->ct_db);

        if (!empty($this->page[4]))
            $explode = explode(':', $this->page[4]);

        if (!empty($this->page[4]) && $this->page[4] == 'show' && !empty($this->page[5]) && ereg("^[0-9]+$", $this->page[5]))
        {
            $this->bugid = $this->page[5];
            $bug = $this->project_bugs->load($this->bugid);
            if (!$bug)
                $this->error->displayError(_('No bug report found for this id number.'), 0);

            $title = sprintf(_('Show #%s - Bug tracking - %s'), $this->bugid, $this->name);
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'add')
        {
            if (!$this->ct_session->isLogged())
                $this->error->displayError(_('You need to log in before report a bug.'), 0);

            $title = sprintf(_('Report a bug - Bug tracking - %s'), $this->name);
        }
        elseif (empty($this->page[4]))
        {
            $title = sprintf(_('Bug tracking - %s'), $this->name);
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'version' && !empty($this->page[5]))
        {
            if (!$this->project_versions->versionExist($this->id, $this->form_version))
                exit('Error.');

            $this->version = $this->page[5];
            $title = sprintf(_('Bugs in version %s - %s'), $this->version, $this->name);
        }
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
        $this->metatags = array('title'       => $title,
                                'description' => '',
                                'keywords'    => ''
                               );

        if (empty($this->page[4]))
            $this->metatags['feed'] = 'project/'.$this->dbname.'/bugs';
        else
            $this->metatags['feed'] = 'project/'.$this->dbname.'/bugs/show/'.$this->bugid;

        // Arrays
        $this->type = array('bugreport' => _('Bug report'),
                      'featurerequest' => _('Feature request')
                     );
        $this->status = array('unconfirmed' => _('Unconfirmed'),
                        'confirmed' => _('Confirmed'),
                        'working' => _('Working'),
                        'needinformations' => _('Need informations'),
                        'needcontributors' => _('Need contributors'),
                        'needtests' => _('Need tests'),
                        'resolved' => _('Resolved'),
                        'rejected' => _('Rejected')
                       );
        $this->priority = array('blocker' => _('Blocker'),
                          'critical' => _('Critical'),
                          'major' => _('Major'),
                          'normal' => _('Normal'),
                          'minor' => _('Minor'),
                          'trivial' => _('Trivial')
                         );
    }

    function showFeed()
    {
        global $baseurl;

        if (empty($this->page[4]))
        {
            $feed_array['title'] = sprintf(_('%s bugs'), $this->name);
            $feed_array['link'] = 'project/'.$this->dbname.'/bugs/';
            $feed_array['description'] = sprintf(_('Latest bugs for %s.'), $this->name);

            $bugs_list = $this->project_bugs->getLatestBugs($this->id, 'ORDER BY id DESC LIMIT 5');
            $i = 0;
            foreach ($bugs_list as $bug)
            {
                $user = getUser($bug['authorid'], $this->ct_db);
                $nick = htmlspecialchars($user->getNickname());

                $feed_array['threads'][$i]['title'] = htmlspecialchars($bug['name']);
                $feed_array['threads'][$i]['pubDate'] = $bug['datetime'];
                $feed_array['threads'][$i]['guid'] = $baseurl.'project/'.$this->dbname.'/bugs/show/'.$bug['id'];
                $feed_array['threads'][$i]['link'] = $baseurl.'project/'.$this->dbname.'/bugs/show/'.$bug['id'];
                $feed_array['threads'][$i]['dc:creator'] = $nick;
                $feed_array['threads'][$i]['description'] = htmlspecialchars($bug['text']);
                
                $i ++;
            }
        }
        else
        {
            $feed_array['title'] = _('Bug #'.$this->bugid);
            $feed_array['link'] = 'project/'.$this->dbname.'/bugs/show/'.$this->bugid;
            $feed_array['description'] = _('Complete log for this bug report.');

            $log_list = $this->project_bugs->getLog();
            $i = 0;
            while($i < count($log_list))
            {
                $date = $log_list[$i]['datetime'];
                $user = getUser($log_list[$i]['authorid'], $this->ct_db);
                $nick = htmlspecialchars($user->getNickname());

                $editlist = _('Bug properties has been changed by an administrator.');
                if ($log_list[$i]['type'] != '!nochange!')
                    $editlist .= '<br />'.sprintf(_('Type changed to %s'), '<strong>'.$this->type[$log_list[$i]['type']].'</strong>');

                if ($log_list[$i]['priority'] != '!nochange!')
                    $editlist .= '<br />'.sprintf(_('Priority changed to %s'), '<strong>'.$this->priority[$log_list[$i]['priority']].'</strong>');

                if ($log_list[$i]['status'] != '!nochange!')
                    $editlist .= '<br />'.sprintf(_('Status changed to %s'), '<strong>'.$this->status[$log_list[$i]['status']].'</strong>');

                if ($log_list[$i]['version'] != '!nochange!')
                    $editlist .= '<br />'.sprintf(_('Version changed to %s'), '<strong>'.$log_list[$i]['version'].'</strong>');

                if ($log_list[$i]['assignedid'] != 0)
                {
                    $user = getUser($log_list[$i]['assignedid'], $this->ct_db);
                    $nick = htmlspecialchars($user->getNickname());

                    $editlist .= '<br />'.sprintf(_('Assign to %s'), '<strong>'.$nick.'</strong>');
                }

                if ($log_list[$i]['attachement'] != 0)
                {
                    $attach = $this->project_bugs->getAttachementById($log_list[$i]['attachement']);

                    if (!empty($attach['file']))
                        $type = _('file');
                    else
                        $type = _('paste');

                    $editlist .= '<br />'.sprintf(_('Attached a %s'), $type);
                }

                if ($log_list[$i]['answer'] != 0)
                    $editlist .= '<br />'._('Added an answer');

                $feed_array['threads'][$i]['title'] = sprintf(_('Change %s by %s'), i18nDate($date, $this->lang), $nick);
                $feed_array['threads'][$i]['pubDate'] = $date;
                $feed_array['threads'][$i]['guid'] = $date.'-log';
                $feed_array['threads'][$i]['link'] = $baseurl.'project/'.$this->dbname.'/bugs/show/'.$this->bugid;
                $feed_array['threads'][$i]['dc:creator'] = $nick;
                $feed_array['threads'][$i]['description'] = htmlspecialchars($editlist);

                $i ++;
            }
        }
        return $feed_array;
    }

    function treatForms()
    {
        if ($this->ct_session->isLogged())
        {
            // Start error handler
            $this->form_error = 0;

            // Clean POST values
            foreach ($_POST as $key => $value)
                if (!is_scalar($value))
                    exit('Error.');

            if (isset($_FILES['upload']) || isset($_POST['pasteid']))
            {
                if (isset($_POST['pasteid']))
                {
                    $paste = $this->ct_db->cleanentry($_POST['pasteid'], TRUE);

                    $class_paste = getClass('paste.paste', $this->ct_db);
                    if ($class_paste->load_by_id($paste))
                        $class_paste->setTime('f');
                    else
                        exit('Error.');

                    $this->type = 'paste';
                    $filename = '';
                }
                else
                {
                    global $basedir;
                    $content_dir = $basedir.'/public/upload/projects/'.$this->dbname.'/bugs/';
                    $tmp_file = $_FILES['upload']['tmp_name'];

                    if(!is_uploaded_file($tmp_file))
                        exit('Error.');

                    if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['upload']['name']))
                        exit('Error: Unidentified error occurred.');
    
                    $filename = strtolower($_FILES['upload']['name']);

                    if (!is_dir($content_dir))
                        mkdir($content_dir, 0755);

                    if (file_exists($content_dir.$filename))
                        unlink($content_dir.$filename);

                    if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                        exit('Error.');

                    $this->type = 'file';
                    $paste = '';
                }

                $file = $this->project_bugs->addAttachements(array('bugid' => $this->bugid,
                                                                   'type' => $this->type,
                                                                   'file' => $filename,
                                                                   'paste' => $paste,
                                                                   'datetime' => date('Y-m-d H:i:s'),
                                                                   'authorid' => $_SESSION['id']
                                                                  ));

                // Add the attachement to the log
                $edited_values = array();
                array_push($edited_values, array('bugid' => $this->bugid));
                array_push($edited_values, array('projectid' => $this->id));
                array_push($edited_values, array('authorid' => $_SESSION['id']));
                array_push($edited_values, array('datetime' => date('Y-m-d H:i:s')));

                array_push($edited_values, array('version' => '!nochange!'));
                array_push($edited_values, array('priority' => '!nochange!'));
                array_push($edited_values, array('type' => '!nochange!'));
                array_push($edited_values, array('status' => '!nochange!'));
                array_push($edited_values, array('assignedid' => 0));
                array_push($edited_values, array('answer' => 0));

                array_push($edited_values, array('attachement' => $file));

                foreach ($edited_values as $key)
                    foreach ($key as $key => $value)
                        $logentry[$key] = $value;

                $this->project_bugs->addLog($logentry);

                deleteCacheVersion('/project/'.$this->dbname.'/bugs/show/'.$this->bugid);
                deleteCacheVersion('/project/'.$this->dbname.'/timeline');

                global $baseurl;
                Header('Location: '.$baseurl.'project/'.$this->dbname.'/bugs/show/'.$this->bugid);
            }
            if (isset($_POST['answer']) && $_POST['answer'] == 'TRUE')
            {
                if ($this->ct_session->isLogged())
                {
                    if (in_array($this->project_bugs->getStatus(), array('resolved', 'rejected')))
                        exit('Error.');

                    @$this->form_title = $this->ct_db->cleanentry($_POST['title'], TRUE);
                    @$this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);

                    if (isset($_POST['allow_nl2br']))
                        $allow_nl2br = TRUE;
                    else
                        $allow_nl2br = FALSE;

                    if (!empty($this->form_title) && !empty($this->form_text))
                    {
                        $lastid = $this->project_bugs->addAnswer(array('bugid' => $this->bugid,
                                                                       'name' => $this->form_title,
                                                                       'text' => $this->form_text,
                                                                       'allow_nl2br' => $allow_nl2br,
                                                                       'authorid' => $_SESSION['id'],
                                                                       'datetime' => date('Y-m-d H:i:s')
                                                                      ));

                        // Add the answer to the log
                        $edited_values = array();
                        array_push($edited_values, array('bugid' => $this->bugid));
                        array_push($edited_values, array('projectid' => $this->id));
                        array_push($edited_values, array('authorid' => $_SESSION['id']));
                        array_push($edited_values, array('datetime' => date('Y-m-d H:i:s')));

                        array_push($edited_values, array('version' => '!nochange!'));
                        array_push($edited_values, array('priority' => '!nochange!'));
                        array_push($edited_values, array('type' => '!nochange!'));
                        array_push($edited_values, array('status' => '!nochange!'));
                        array_push($edited_values, array('assignedid' => 0));
                        array_push($edited_values, array('attachement' => 0));

                        array_push($edited_values, array('answer' => $lastid));

                        foreach ($edited_values as $key)
                            foreach ($key as $key => $value)
                                $logentry[$key] = $value;

                        $this->project_bugs->addLog($logentry);

                        deleteCacheVersion('/project/'.$this->dbname.'/bugs/show/'.$this->bugid);
                        deleteCacheVersion('/project/'.$this->dbname.'/timeline');

                        global $baseurl;
                        Header('Location: '.$baseurl.'project/'.$this->dbname.'/bugs/show/'.$this->bugid.'#a'.$lastid);
                    }
                }
                else
                    exit('Error.');
            }
            elseif (count($_POST) == 5 && !isset($_POST['name']) && !isset($_POST['text']))
            {
                if ($this->ct_session->isLogged())
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    {
                        $edited_values = array();
                        array_push($edited_values, array('bugid' => $this->bugid));
                        array_push($edited_values, array('projectid' => $this->id));
                        array_push($edited_values, array('authorid' => $_SESSION['id']));
                        array_push($edited_values, array('datetime' => date('Y-m-d H:i:s')));
                        $nb_edit = 0;

                        $new_type = $this->ct_db->cleanentry($_POST['type'], TRUE);
                        if (!array_key_exists($new_type, $this->type))
                            exit('Error.');

                        $new_priority = $this->ct_db->cleanentry($_POST['priority'], TRUE);
                        if (!array_key_exists($new_priority, $this->priority))
                            exit('Error.');

                        $new_status = $this->ct_db->cleanentry($_POST['status'], TRUE);
                        if (!array_key_exists($new_status, $this->status))
                            exit('Error.');

                        $new_assignto = $this->ct_db->cleanentry($_POST['assignto'], TRUE);

                        $new_version = $this->ct_db->cleanentry($_POST['version'], TRUE);
                        if (!$this->project_versions->versionExist($this->id, $new_version))
                            exit('Error.');

                        if ($this->project_bugs->getType() != $new_type)
                        {
                            $this->project_bugs->setType($new_type);
                            array_push($edited_values, array('type' => $new_type));
                            $nb_edit ++;
                        }
                        else
                            array_push($edited_values, array('type' => '!nochange!'));

                        if ($this->project_bugs->getPriority() != $new_priority)
                        {
                            $this->project_bugs->setPriority($new_priority);
                            array_push($edited_values, array('priority' => $new_priority));
                            $nb_edit ++;
                        }
                        else
                            array_push($edited_values, array('priority' => '!nochange!'));

                        if ($this->project_bugs->getStatus() != $new_status)
                        {
                            $this->project_bugs->setStatus($new_status);
                            array_push($edited_values, array('status' => $new_status));
                            $nb_edit ++;
                        }
                        else
                            array_push($edited_values, array('status' => '!nochange!'));

                        if ($this->project_bugs->getAssignedid() != $new_assignto)
                        {
                            $this->project_bugs->setAssignedid($new_assignto);
                            array_push($edited_values, array('assignedid' => $new_assignto));
                            $nb_edit ++;
                        }
                        else
                            array_push($edited_values, array('assignedid' => 0));

                        $previous_version = $this->project_bugs->getVersion();
                        if ($this->project_bugs->getVersion() != $new_version)
                        {
                            $this->project_bugs->setVersion($new_version);
                            array_push($edited_values, array('version' => $new_version));
                            $nb_edit ++;
                        }
                        else
                            array_push($edited_values, array('version' => '!nochange!'));

                        if (!empty($nb_edit))
                        {
                            foreach ($edited_values as $key)
                                foreach ($key as $key => $value)
                                    $logentry[$key] = $value;

                            $this->project_bugs->addLog($logentry);

                            deleteCacheVersion('/project/'.$this->dbname.'/bugs/show/'.$this->bugid);
                            deleteCacheVersion('/project/'.$this->dbname.'/bugs/version/'.$new_version, TRUE);
                            deleteCacheVersion('/project/'.$this->dbname.'/bugs/version/'.$previous_version, TRUE);
                            deleteCacheVersion('/project/'.$this->dbname.'/roadmap', TRUE);
                            deleteCacheVersion('/project/'.$this->dbname.'/timeline');

                            global $baseurl;
                            Header('Location: '.$baseurl.'project/'.$this->dbname.'/bugs/show/'.$this->bugid);
                        }
                    }
                    else
                        exit('Error.');
                else
                    exit('Error.');
            }
            elseif (count($_POST) >= 4)
            {
                if (isset($_POST['allow_nl2br']))
                    $allow_nl2br = TRUE;
                else
                    $allow_nl2br = FALSE;

                $this->form_name = $this->ct_db->cleanentry($_POST['name'], TRUE);
                $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);

                if (empty($this->form_name) OR empty($this->form_text))
                    $this->form_error = _('All fields are required to report a bug!');

                $this->form_version = $this->ct_db->cleanentry($_POST['version'], TRUE);
                if (!$this->project_versions->versionExist($this->id, $this->form_version))
                    exit('Error.');

                $this->form_type = $this->ct_db->cleanentry($_POST['type'], TRUE);
                if (!in_array($this->form_type, array('bugreport', 'featurerequest')))
                    exit('Error.');

                if (!$this->form_error)
                {
                    $lastid = $this->project_bugs->addBug($this->id, array('name' => $this->form_name,
                                                                           'text' => $this->form_text,
                                                                           'allow_nl2br' => $allow_nl2br,
                                                                           'authorid' => $_SESSION['id'],
                                                                           'version' => $this->form_version,
                                                                           'type' => $this->form_type,
                                                                           'datetime' => date('Y-m-d H:i:s')
                                                                          ));

                    deleteCacheVersion('/project/'.$this->dbname.'/bugs');
                    deleteCacheVersion('/project/'.$this->dbname.'/bugs/version/'.$this->form_version, TRUE);
                    deleteCacheVersion('/project/'.$this->dbname.'/roadmap', TRUE);
                    deleteCacheVersion('/project/'.$this->dbname.'/timeline');

                    global $baseurl;
                    Header('Location: '.$baseurl.'project/'.$this->dbname.'/bugs/show/'.$lastid);
                    exit();
                }
            }
        }
    }

    function showPage()
    {
        $this->maincontent .= '<h1>'._('Bug tracking').'</h1>';
        $versions = $this->project_versions->getVersions($this->id);
        $available_status = array('planned' => _('Planned'),
                                  'development' => _('Development'),
                                  'testing' => _('Testing'),
                                  'alpha' => _('Alpha'),
                                  'beta' => _('Beta'),
                                  'stable' => _('Stable'),
                                  'abandonned' => _('Abandonned')
                                 );
        $colors = array('blocker' => 'CD2626',
                        'critical' => 'FFA500',
                        'major' => 'FFD700',
                        'normal' => '0000CD',
                        'minor' => '4169E1',
                        'trivial' => '00BFFF'
                       );
        $explode = explode(':', $this->page[4]);

        if (!empty($this->page[4]) && $this->page[4] == 'show' && !empty($this->page[5]) && ereg("^[0-9]+$", $this->page[5]))
        {
            $textview = getClass('textview');

            $name = htmlspecialchars($this->project_bugs->getName());
            $text = $this->project_bugs->getText();
            $datetime = $this->project_bugs->getDatetime();
            $bugtype = $this->project_bugs->getType();
            $bugpriority = $this->project_bugs->getPriority();
            $bugstatus = $this->project_bugs->getStatus();
            $version = htmlspecialchars($this->project_bugs->getVersion());

            $user = getUser($this->project_bugs->getAuthorid(), $this->ct_db);
            $author_nick = '<a href="users/show/'.htmlspecialchars($user->getNickname()).'">'.htmlspecialchars($user->getNickname()).'</a>';

            if ($this->project_bugs->getAssignedid() != 0)
            {
                $user = getUser($this->project_bugs->getAssignedid(), $this->ct_db);
                $assigned_nick = '<a href="users/show/'.htmlspecialchars($user->getNickname()).'">'.htmlspecialchars($user->getNickname()).'</a>';
            }
            else
                $assigned_nick = '<em>'._('Not assigned yet!').'</em>';

            // Date of the bug report
            $dateexploded = explode(' ', $datetime);

            $date = explode('-', $dateexploded[0]);
            $day = $date[2];
            $month = $date[1];
            $year = $date[0];

            $clock = explode(':', $dateexploded[1]);
            $hour = $clock[0];
            $minute = $clock[1];
            $second = $clock[2];

            // Current date
            $dateexploded_ = explode(' ', date('Y-m-d H:i:s'));

            $date_ = explode('-', $dateexploded_[0]);
            $day_ = $date_[2];
            $month_ = $date_[1];
            $year_ = $date_[0];

            $clock_ = explode(':', $dateexploded_[1]);
            $hour_ = $clock_[0];
            $minute_ = $clock_[1];
            $second_ = $clock_[2];

            // Calculating difference
            $diff = (mktime($hour_, $minute_, $second_, $month_, $day_, $year_) -
                     mktime($hour, $minute, $second, $month, $day, $year));

            // Sort it by hours and days
            $diff_hours = (int)($diff / (60 * 60));
            $diff_days = (int)($diff / (60 * 60 * 24));

            $this->maincontent .= '
            <table style="border: 1px solid #c0c0c0;margin-top: 20px;width: 100%;">
              <tr>
                <td style="padding-left: 10px;background: #f0f0f0;height: 30px;font-weight: bold;color: #505050;" colspan="4">'.sprintf(_('Bug report #%s'), $this->bugid).'</td>
              </tr>
              <tr>
                <td style="padding-left: 5px;width: 20%;font-weight: bold;color: #505050;background: #f4f4f4;">'._('Name:').'</td>
                <td style="padding-left: 5px;width: 80%;color: #505050;background: #ffffff;" colspan="3"><a href="project/'.$this->dbname.'/bugs/show/'.$this->bugid.'">'.$name.'</a></td>
              </tr>
              <tr>
                <td style="padding-left: 5px;width: 20%;font-weight: bold;color: #505050;background: #f4f4f4;">'._('Date added:').'</td>
                <td style="padding-left: 5px;width: 30%;color: #505050;background: #ffffff;">'.i18nDate($datetime, $this->lang).'</td>

                <td style="padding-left: 5px;width: 20%;font-weight: bold;color: #505050;background: #f4f4f4;">'._('Elapsed time:').'</td>
                <td style="padding-left: 5px;width: 30%;color: #505050;background: #ffffff;">'.sprintf(_('%s days (%s hours)'), $diff_days, $diff_hours).'</td>
              </tr>
              <tr>
                <td style="padding-left: 5px;width: 20%;font-weight: bold;color: #505050;background: #f4f4f4;">'._('Type:').'</td>
                <td style="padding-left: 5px;width: 30%;color: #505050;background: #ffffff;">'.$this->type[$bugtype].'</td>

                <td style="padding-left: 5px;width: 20%;font-weight: bold;color: #505050;background: #f4f4f4;">'._('Priority:').'</td>
                <td style="padding-left: 5px;width: 30%;color: #505050;font-weight: bold;color: #'.$colors[$bugpriority].';">'.$this->priority[$bugpriority].'</td>
              </tr>
              <tr>
                <td style="padding-left: 5px;width: 20%;font-weight: bold;color: #505050;background: #f4f4f4;">'._('Status:').'</td>
                <td style="padding-left: 5px;width: 30%;color: #505050;background: #ffffff;font-weight: bold;">'.$this->status[$bugstatus].'</td>

                <td style="padding-left: 5px;width: 20%;font-weight: bold;color: #505050;background: #f4f4f4;">'._('Affected version:').'</td>
                <td style="padding-left: 5px;width: 30%;color: #505050;background: #ffffff;"><a href="project/'.$this->dbname.'/versions/'.$version.'">'.$version.'</a></td>
              </tr>
              <tr>
                <td style="padding-left: 5px;width: 20%;font-weight: bold;color: #505050;background: #f4f4f4;">'._('Reported by:').'</td>
                <td style="padding-left: 5px;width: 30%;color: #505050;background: #ffffff;">'.$author_nick.'</td>

                <td style="padding-left: 5px;width: 20%;font-weight: bold;color: #505050;background: #f4f4f4;">'._('Assigned to:').'</td>
                <td style="padding-left: 5px;width: 30%;color: #505050;background: #ffffff;">'.$assigned_nick.'</td>
              </tr>

              <tr>
                <td style="padding-left: 5px;width: 20%;font-weight: bold;color: #505050;background: #f4f4f4;vertical-align: top;">'._('History:').'</td>
                <td style="padding-left: 5px;width: 30%;color: #505050;background: #ffffff;border-top: 1px #f0f0f0 solid;padding-top: 8px;font-size: 0.80em;vertical-align: top;">
                <ul>
                  <li style="border-left: 1px #ccc solid;padding-left: 5px;"><span style="color: #8e8e8e;font-size: 1.0em;">'.sprintf(_('%s - create by %s'), '<em>'.i18nDate($datetime, $this->lang).'</em>', $author_nick).'</span></li>';

                $log_list = $this->project_bugs->getLog();
                $i = 0;
                while($i < count($log_list))
                {
                    $date = $log_list[$i]['datetime'];
                    $user = getUser($log_list[$i]['authorid'], $this->ct_db);
                    $nick_ = htmlspecialchars($user->getNickname());

                    $editlist = '';
                    if ($log_list[$i]['type'] != '!nochange!')
                        $editlist .= '<br />'.sprintf(_('Type changed to %s'), '<strong>'.$this->type[$log_list[$i]['type']].'</strong>');

                    if ($log_list[$i]['priority'] != '!nochange!')
                        $editlist .= '<br />'.sprintf(_('Priority changed to %s'), '<strong>'.$this->priority[$log_list[$i]['priority']].'</strong>');

                    if ($log_list[$i]['status'] != '!nochange!')
                        $editlist .= '<br />'.sprintf(_('Status changed to %s'), '<strong>'.$this->status[$log_list[$i]['status']].'</strong>');

                    if ($log_list[$i]['version'] != '!nochange!')
                        $editlist .= '<br />'.sprintf(_('Version changed to %s'), '<strong>'.$log_list[$i]['version'].'</strong>');

                    if ($log_list[$i]['assignedid'] != 0)
                    {
                        $user = getUser($log_list[$i]['assignedid'], $this->ct_db);
                        $nick = htmlspecialchars($user->getNickname());

                        $editlist .= '<br />'.sprintf(_('Assign to %s'), '<strong>'.$nick.'</strong>');
                    }

                    if ($log_list[$i]['attachement'] != 0)
                    {
                        $attach = $this->project_bugs->getAttachementById($log_list[$i]['attachement']);

                        if (!empty($attach['file']))
                            $type = _('file');
                        else
                            $type = _('paste');

                        $editlist .= '<br />'.sprintf(_('Attached a %s'), $type);
                    }

                    if ($log_list[$i]['answer'] != 0)
                        $editlist .= '<br />'._('Added an answer');

                    $this->maincontent .= '<li style="margin-top: 10px;border-left: 1px #ccc solid;padding-left: 5px;"><span style="color: #8e8e8e;font-size: 1.0em;">'.sprintf(_('%s - update by %s %s'), '<em>'.i18nDate($date, $this->lang).'</em>', '<a href="users/show/'.$nick_.'">'.$nick_.'</a>', $editlist).'</span></li>';
                    $i ++;
                }

                $this->maincontent .= '</ul>

                <div class="feed" style="background-image: url(\'public/images/feed.png\');">
                '.sprintf(
                _('Feed subscription: %s or %s.'), '<a href="rss/project/'.$this->dbname.'/bugs/show/'.$this->bugid.'">'._('RSS').'</a>',
                '<a href="atom/project/'.$this->dbname.'/bugs/show/'.$this->bugid.'">'._('Atom').'</a>').'
                </div>

                </td>
                <td style="padding-left: 5px;width: 20%;font-weight: bold;color: #505050;background: #f4f4f4;vertical-align: top;">'._('Attachements:').'</td>
                <td style="padding-left: 5px;width: 30%;color: #505050;background: #ffffff;border-top: 1px #f0f0f0 solid;padding-top: 8px;font-size: 0.80em;vertical-align: top;">';

                if ($this->ct_session->isLogged())
                    $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" enctype="multipart/form-data" method="post">
                     <p>
                     <strong>'._('Add a file:').'</strong><br />
                     <input type="file" name="upload" style="margin-right: 10px;" />
                     <input type="submit" class="submit" value="'._('Ok').'" />
                     </p>
                    </form>

                    <form action="'.getURLbyTags($this->page).'" method="post">
                     <p style="margin-top: 5px;padding-bottom: 10px;border-bottom: 1px #ccc solid;">
                     <strong>'._('Add a paste:').'</strong><br />
                     '._('Enter the paste id: ').'<input type="text" name="pasteid" style="margin-right: 10px;width: 40px;" />
                     <input type="submit" class="submit" value="'._('Ok').'" />
                     </p>
                    </form>';

                $attachements_list = $this->project_bugs->getAttachements();
                $i = 0;
                while($i < count($attachements_list))
                {
                    $date = i18nDate($attachements_list[$i]['datetime'], $this->lang);
                    $user = getUser($attachements_list[$i]['authorid'], $this->ct_db);
                    $nick = '<a href="users/show/'.htmlspecialchars($user->getNickname()).'">'.htmlspecialchars($user->getNickname()).'</a>';

                    if ($attachements_list[$i]['type'] == 'paste')
                    {
                        $class_paste = getClass('paste.paste', $this->ct_db);
                        $class_paste->load_by_id($attachements_list[$i]['paste']);
                        $title = $class_paste->getTitle();

                        $attachement = '<a href="paste/show/'.$attachements_list[$i]['paste'].'">'.map_str(htmlspecialchars($title), 20).'</a>';
                    }
                    else
                    {
                        $file = htmlspecialchars($attachements_list[$i]['file']);
                        $attachement = '<a href="project/'.$this->dbname.'/upload/bugs/'.$file.'">'.map_str($file, 20).'</a>';
                    }

                    $this->maincontent .= '<li style="margin-top: 10px;border-left: 1px #ccc solid;padding-left: 5px;">
                    <span style="color: #8e8e8e;font-size: 1.0em;">'.sprintf(_('%s by %s'), $attachement, $nick).'<br />'.sprintf(_('Added on %s'), '<em>'.$date.'</em>').'</span>';
                    $i ++;
                }

                $this->maincontent .='</td>
              </tr>

              <tr>
                <td colspan="4" style="border-top: 1px #f0f0f0 solid;">
                  '.$textview->prepare($text, $this->project_bugs->getAllownl2br()).'
                </td>              
              </tr>

            </table>';

            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                {
                    $this->maincontent .= '<div class="adminbox"><h3>'._('Edit this report informations').'</h3>';
        
                    if (is_string($this->form_error))
                        $this->maincontent .= '<em>'.$this->form_error.'</em>';

                    $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post">
                    <p style="position: absolute;">
                    <strong>'._('Type:').'</strong><br />
                    <select name="type" style="margin-bottom: 5px;width: 205px;">';

                    foreach ($this->type as $key => $value)
                        if ($key == $bugtype)
                            $this->maincontent .= '<option value="'.$key.'" selected="selected">'.$value.'</option>';
                        else
                            $this->maincontent .= '<option value="'.$key.'">'.$value.'</option>';

                    $this->maincontent .= '</select><br />

                    <strong>'._('Priority:').'</strong><br />
                    <select name="priority" style="margin-bottom: 5px;width: 205px;">';

                    foreach ($this->priority as $key => $value)
                        if ($key == $bugpriority)
                            $this->maincontent .= '<option value="'.$key.'" selected="selected">'.$value.'</option>';
                        else
                            $this->maincontent .= '<option value="'.$key.'">'.$value.'</option>';

                    $this->maincontent .= '</select><br />

                    <input class="submit" style="margin-top: 15px;" type="submit" value="'._('Edit this report').'" />
                    </p>

                    <p style="position: relative;margin-left: 300px;">
                    <strong>'._('Status:').'</strong><br />
                    <select name="status" style="margin-bottom: 5px;width: 205px;">';

                    foreach ($this->status as $key => $value)
                        if ($key == $bugstatus)
                            $this->maincontent .= '<option value="'.$key.'" selected="selected">'.$value.'</option>';
                        else
                            $this->maincontent .= '<option value="'.$key.'">'.$value.'</option>';

                    $this->maincontent .= '</select><br />

                    <strong>'._('Assign to:').'</strong><br />
                    <select name="assignto" style="margin-bottom: 5px;width: 205px;">';

                    $arr = $this->project_admins->getAdmins($this->id, 'project');
                    $arr[count($arr)] = array('projectid' => $this->id, 'userid' => $this->project->getUserid());

                    foreach ($arr as $key)
                    {
                        $user = getUser($key['userid'], $this->ct_db);

                        if ($key == $this->project_bugs->getAssignedid())
                            $this->maincontent .= '<option value="'.$key['userid'].'" selected="selected">'.htmlspecialchars($user->getNickname()).'</option>';
                        else
                            $this->maincontent .= '<option value="'.$key['userid'].'">'.htmlspecialchars($user->getNickname()).'</option>';
                    }
                    $this->maincontent .= '</select><br />

                    <strong>'._('Version:').'</strong><br />
                    <select name="version" style="margin-bottom: 5px;width: 205px;">';

                    foreach ($versions as $key)
                        if ($key['version'] == $version)
                            $this->maincontent .= '<option value="'.$key['version'].'" selected="selected">'.$key['version'].' ('.$available_status[$key['status']].')</option>';
                        else
                            $this->maincontent .= '<option value="'.$key['version'].'">'.$key['version'].' ('.$available_status[$key['status']].')</option>';

                    $this->maincontent .= '</select>
                    </p>';

                    $this->maincontent .= '</form>
                    </div>';
                }

                $answers_list = $this->project_bugs->getAnswers();
                $i = 0;
                while($i < count($answers_list))
                {
                    $id = $answers_list[$i]['id'];

                    // Date of the answer
                    $dateexploded = explode(' ', $answers_list[$i]['datetime']);

                    $date = explode('-', $dateexploded[0]);
                    $day = $date[2];
                    $month = $date[1];
                    $year = $date[0];

                    $clock = explode(':', $dateexploded[1]);
                    $hour = $clock[0];
                    $minute = $clock[1];
                    $second = $clock[2];

                    // Calculating difference
                    $diff = (mktime($hour_, $minute_, $second_, $month_, $day_, $year_) -
                             mktime($hour, $minute, $second, $month, $day, $year));

                    // Sort it by hours and days
                    $diff_hours = (int)($diff / (60 * 60));
                    $diff_days = (int)($diff / (60 * 60 * 24));

                    $this->maincontent .= '
                    <table style="border: 1px solid #c0c0c0;width: 100%;margin-top: 20px;" id="a'.$id.'">
                      <tr>
                        <td style="padding-left: 10px;background: #f0f0f0;width: 100%;height: 30px;color: #505050;" colspan="2">
                          <a href="project/'.$this->dbname.'/bugs/show/'.$this->bugid.'#a'.$id.'"><strong>'.htmlspecialchars($answers_list[$i]['name']).'</strong></a> - <em>'.i18nDate($answers_list[$i]['datetime'], $this->lang).'</em>
                        </td>
                      </tr>
                      <tr>
                        <td style="padding-left: 5px;width: 25%;color: #505050;border-right: 1px #c0c0c0 solid;vertical-align: top;">
                         '.show_user_infos('', $answers_list[$i]['authorid'], $this->ct_db, $this->lang).'
                         <br /><br />
                         '.sprintf(_('Elapsed time: %s %s days (%s hours)'), '<br />', $diff_days, $diff_hours).'
                        </td>
                        <td style="padding-left: 5px;width: 75%;color: #505050;background: #ffffff;vertical-align: top;">
                          '.$textview->prepare($answers_list[$i]['text'], $answers_list[$i]['allow_nl2br']).'
                        </td>
                      </tr>
                    </table>';


                    $i ++;
                }

            if ($this->ct_session->isLogged())
            {
                if (in_array($bugstatus, array('resolved', 'rejected')))
                    $this->maincontent .= '
                    <table style="border: 1px solid #c0c0c0;width: 100%;margin-top: 20px;">
                      <tr>
                        <td style="padding-left: 10px;background: #f0f0f0;width: 100%;height: 30px;font-weight: bold;color: #505050;" colspan="2">
                          <strong>'._('This bug is closed.').'</strong>
                        </td>
                      </tr>
                    </table>';
                else
                {
                    $this->maincontent .= '
                    <table style="border: 1px solid #c0c0c0;width: 100%;margin-top: 20px;">
                      <tr>
                        <td style="padding-left: 10px;background: #f0f0f0;width: 100%;height: 30px;font-weight: bold;color: #505050;" colspan="2">
                          <strong>'._('Post to this thread').'</strong>
                        </td>
                      </tr>
                      <tr>
                        <td style="padding-left: 5px;width: 100%;color: #505050;background: #ffffff;vertical-align: top;">
                        <form action="'.getURLbyTags($this->page).'" method="post" id="form">
                        <p>
                        <input type="hidden" name="answer" value="TRUE" />
                        <strong>'._('Title:').'</strong><br />
                        <input type="text" style="width:200px;" maxlength="255" name="title" value="';
                        if (!empty($this->form_title))
                            $this->maincontent .= htmlspecialchars($this->form_title);
                        else
                            $this->maincontent .= 'Re: '.$name;

                        $this->maincontent .= '" /><br /><br />
                        <strong>'._('Message:').'</strong><br />';

                        if (!empty($this->form_text))
                            $value = htmlspecialchars($this->form_text);
                        else
                            $value = '';

                        $this->maincontent .= $textview->loadView($value, TRUE, TRUE).
                        '<br /><br />
                        <input class="submit" type="submit" value="'._('Send!').'" />
                        </p>
                        </form>
                        </td>
                      </tr>
                    </table>';
                }
            }
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'add')
        {
            if ($this->ct_session->isLogged() && count($versions) >= 1)
            {
                $textview = getClass('textview');

                $this->maincontent .= '<h2>'._('Report a bug').'</h2>';

                if (is_string($this->form_error))
                    $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';

                $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post" id="form">

                <strong>'._('Title:').'</strong><br />
                <input type="text" style="width:200px;margin-bottom: 10px;" maxlength="255" name="name" value="';
                if (!empty($this->form_name))
                    $this->maincontent .= $this->form_name;
                $this->maincontent .= '" /><br />

                <strong>'._('Affected version:').'</strong><br />
                <select style="width:205px;margin-bottom: 10px;" name="version">';
                $i = 0;
                while($i < count($versions))
                {
                    $this->maincontent .= '<option value="'.$versions[$i]['version'].'">'.$versions[$i]['version'].' ('.$available_status[$versions[$i]['status']].')</option>';
                    $i ++;
                }
                $this->maincontent .= '</select><br />

                <strong>'._('Report type:').'</strong><br />
                <select style="width:205px;margin-bottom: 10px;" name="type">';
                foreach ($this->type as $key => $value)
                    $this->maincontent .= '<option value="'.$key.'">'.$value.'</option>';
                $this->maincontent .= '</select><br />

                <strong>'._('Describe the bug:').'</strong><br />';
                if (!empty($this->form_text))
                    $this->maincontent .= $textview->loadView($this->form_text, TRUE, TRUE);
                else
                    $this->maincontent .= $textview->loadView('', TRUE, TRUE);
                $this->maincontent .= '<br />

                <input class="submit" type="submit" value="'._('Report this bug!').'" style="margin-top: 20px;" />
                </form>';
            }
            else
                $this->error->displayError(_('This project has no version. You could not report a bug on it!'), 0);
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'version')
        {
            $authorize = array('id:asc', 'id:desc',
                               'name:asc', 'name:desc',
                               'priority:desc',
                               'type:asc', 'type:desc',
                               'status:asc', 'status:desc'
                              );

            if (!empty($this->page[6]) && $this->page[6] == 'forceclosed')
            {
                $showclosed = TRUE;
                $arg0 = $this->page[7];
                $arg1 = $this->page[8];
            }
            else
            {
                $showclosed = FALSE;
                $arg0 = $this->page[6];
                $arg1 = $this->page[7];
            }

            if (!empty($arg0) && ereg("^[0-9]+$", $arg0))
                $page = ($arg0 - 1);
            elseif (!empty($arg1) && ereg("^[0-9]+$", $arg1))
                $page = ($arg1 - 1);
            elseif (!isset($page))
                $page = FALSE; 

            $max = 10;
            if(!$page)
            {
                $start = 0;
                $page = 0;
            }
            else
                $start = $page * $max;

            if (empty($arg0) || ereg("^[0-9]+$", $arg0))
                list($orderby, $rule) = array('priority', 'asc');
            else
                list($orderby, $rule) = explode(':', $arg0);

            if (!$showclosed)
                $sql = 'AND `status` != \'resolved\' AND `status` != \'rejected\' ORDER BY '.$orderby.' '.strtoupper($rule).', datetime DESC LIMIT '.$start.','.$max;
            else
                $sql = 'ORDER BY '.$orderby.' '.strtoupper($rule).', datetime DESC LIMIT '.$start.','.$max;

            $bugs_list = $this->project_bugs->getBugsByVersion($this->id, $this->version, $sql);

            $this->maincontent .= '<p><a href="project/'.$this->dbname.'/bugs/add">'._('» Click here to report a bug on this project.').'</a></p>
            <h2>'.sprintf(_('Bugs in version %s'), $this->version).'</h2>

            <table style="width: 100%;">
            <thead><tr>
              <th style="width: 5%;"';
            if ($orderby == 'id')            
                $this->maincontent .= ' class="current-th"';
                $this->maincontent .= ' >
                <a href="project/'.$this->dbname.'/bugs/version/'.$this->version;
            if ($showclosed)
                $this->maincontent .= '/forceclosed';
                $this->maincontent .= '/id:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
                <a href="project/'.$this->dbname.'/bugs/version/'.$this->version;
            if ($showclosed)
                $this->maincontent .= '/forceclosed';
                $this->maincontent .= '/id:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
                '._('ID').'</th>
              <th';
            if ($orderby == 'name')            
                $this->maincontent .= ' class="current-th"';
                $this->maincontent .= ' >
                <a href="project/'.$this->dbname.'/bugs/version/'.$this->version;
            if ($showclosed)
                $this->maincontent .= '/forceclosed';
                $this->maincontent .= '/name:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
                <a href="project/'.$this->dbname.'/bugs/version/'.$this->version;
            if ($showclosed)
                $this->maincontent .= '/forceclosed';
                $this->maincontent .= '/name:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
                '._('Name').'</th>
              <th style="width: 10%;"';
            if ($orderby == 'priority')            
                $this->maincontent .= ' class="current-th"';
                $this->maincontent .= ' >
                <a href="project/'.$this->dbname.'/bugs/version/'.$this->version;
            if ($showclosed)
                $this->maincontent .= '/forceclosed';
                $this->maincontent .= '"><img src="public/images/sort-asc.gif" alt="sort" /></a>
                <a href="project/'.$this->dbname.'/bugs/version/'.$this->version;
            if ($showclosed)
                $this->maincontent .= '/forceclosed';
                $this->maincontent .= '/priority:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
                '._('Priority').'</th>
              <th style="width: 10%;"';
            if ($orderby == 'status')            
                $this->maincontent .= ' class="current-th"';
                $this->maincontent .= ' >
                <a href="project/'.$this->dbname.'/bugs/version/'.$this->version;
            if ($showclosed)
                $this->maincontent .= '/forceclosed';
                $this->maincontent .= '/status:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
                <a href="project/'.$this->dbname.'/bugs/version/'.$this->version;
            if ($showclosed)
                $this->maincontent .= '/forceclosed';
                $this->maincontent .= '/status:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
                '._('Status').'</th>
            </tr></thead>
            <tbody>
            <tfoot>
            <tr>
            <td colspan="3">';
            if (!$showclosed)
                $totalbugs = $this->project_bugs->countReports($this->id, $this->version, 'AND `status` != \'resolved\' AND `status` != \'rejected\'');
            else
                $totalbugs = $this->project_bugs->countReports($this->id, $this->version);

            $i = 0;

            if($totalbugs > $max)
            {
                while($i < ($totalbugs / $max))
                {
                    if($i != $page)
                    {
                        $this->maincontent .= '&nbsp;<a href="project/'.$this->dbname.'/bugs/version/'.$this->version;
                        if ($showclosed)
                            $this->maincontent .= '/forceclosed';
                        if (!empty($this->page[6]) && in_array($arg0, $authorize))
                            $this->maincontent .= '/'.$arg0;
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
                $total = $totalbugs;

            if ($totalbugs == 0)
                $write = $start;
            else
                $write = ($start + 1);
            
            $this->maincontent .= '&nbsp;</td>
            <td style="text-align: right;">'.sprintf(_('%s - %s of %s'), $write, $total, $totalbugs).'</td>
            </tr>
            </tfoot>';

            for ($i=0; $i<count($bugs_list); $i++)
            {
                if ($i & 1)
                    $color = '#f0f0f0';
                else
                    $color = '#fff';

                $id = $bugs_list[$i]['id'];

                $this->maincontent .= '<tr>
                <td style="background: '.$color.';" class="center" style="font-weight: bold;"><a href="project/'.$this->dbname.'/bugs/show/'.$id.'">#'.$id.'</a></td>
                <td  style="background: '.$color.';padding: 5px;">';

                // Show a little icon if it's a feature request
                if ($bugs_list[$i]['type'] == 'featurerequest')
                    $this->maincontent .= '<img src="public/images/request.png" title="'._('Feature request').'" alt="'._('Feature request').'" style="float: right;padding-left: 5px;" />';

                // Show a little icon if this bug has attachements
                $has_attachements = $this->project_bugs->bugHasAttachement($bugs_list[$i]['id']);
                if ($has_attachements)
                    $this->maincontent .= '<img src="public/images/package.png" title="'._('Attachement').'" alt="'._('Attachement').'" style="float: right;padding-left: 5px;" />';

                // Show a little icon if it's a new bug report (unconfirmed)
                if ($bugs_list[$i]['status'] == 'unconfirmed')
                    $this->maincontent .= '<img src="public/images/li.png" title="'._('Unconfirmed').'" alt="'._('Unconfirmed').'" style="float: right;padding-left: 5px;" />';
                // Show a little icon if this bug is resolved
                elseif ($bugs_list[$i]['status'] == 'resolved')
                    $this->maincontent .= '<img src="public/images/valid.png" title="'._('Resolved and closed').'" alt="'._('Resolved and closed').'" style="float: right;padding-left: 5px;" />';

                // Show a little icon if it's a new bug report (unconfirmed)
                if (in_array($bugs_list[$i]['priority'], array('blocker', 'critical')))
                    $this->maincontent .= '<img src="public/images/important.png" title="'.$this->priority[$bugs_list[$i]['priority']].'" alt="'.$this->priority[$bugs_list[$i]['priority']].'" style="float: right;padding-left: 5px;" />';

                $this->maincontent .= '<a href="project/'.$this->dbname.'/bugs/show/'.$id.'" style="display: block;">';

                if (in_array($bugs_list[$i]['status'], array('resolved', 'rejected')))
                    $this->maincontent .= '<span style="text-decoration: line-through;">'.map_str(htmlspecialchars($bugs_list[$i]['name']), 30).'</span>';
                else
                    $this->maincontent .= map_str(htmlspecialchars($bugs_list[$i]['name']), 75);

                $this->maincontent .= '</a>
                </td>
                <td style="background: '.$color.';color: #'.$colors[$bugs_list[$i]['priority']].';" class="center" >'.$this->priority[$bugs_list[$i]['priority']].'</td>
                <td style="background: '.$color.';';

                // Colors
                switch ($bugs_list[$i]['status'])
                {
                    case 'unconfirmed':
                    case 'needinformations':
                    case 'needcontributors':
                    case 'needtests':
                        $this->maincontent .= 'color: #696969;';
                    break;

                    case 'working':
                    case 'confirmed':
                        $this->maincontent .= 'color: #5F9EA0;';
                    break;                        

                    case 'resolved':
                        $this->maincontent .= 'color: #228B22;';
                    break;

                    case 'rejected':
                        $this->maincontent .= 'color: #FF6347;';
                    break;
                }

                $this->maincontent .= '</td>" class="center">'.$this->status[$bugs_list[$i]['status']].'</td>
                </tr>';
            }

            $this->maincontent .= '</tbody></table>';

        }
        elseif (empty($this->page[4]))
        {
            $bugs_list = $this->project_bugs->getLatestBugs($this->id, 'ORDER BY id DESC LIMIT 5');

            if ($this->ct_session->isLogged())
                $this->maincontent .= '<p><a href="project/'.$this->dbname.'/bugs/add">'._('» Click here to report a bug on this project.').'</a></p>';
            else
                $this->maincontent .= '<em>'._('You must register before report bugs.').'</em>';

            $this->maincontent .= '<h2>'._('Latest bugs filed').'</h2>

            <table style="width: 100%;border-bottom: 1px #8e8e8e solid;margin-bottom: 5px;">
            <thead><tr>
              <th style="width: 5%;">'._('ID').'</th>
              <th>'._('Name').'</th>
              <th style="width: 10%;">'._('Priority').'</th>
              <th style="width: 10%;">'._('Status').'</th>
            </tr></thead>';

            for ($i=0; $i<count($bugs_list); $i++)
            {
                if ($i & 1)
                    $color = '#f0f0f0';
                else
                    $color = '#fff';

                $id = $bugs_list[$i]['id'];

                $this->maincontent .= '<tr>
                <td style="background: '.$color.';" class="center" style="font-weight: bold;"><a href="project/'.$this->dbname.'/bugs/show/'.$id.'">#'.$id.'</a></td>
                <td  style="background: '.$color.';padding: 5px;">';

                // Show a little icon if it's a feature request
                if ($bugs_list[$i]['type'] == 'featurerequest')
                    $this->maincontent .= '<img src="public/images/request.png" title="'._('Feature request').'" alt="'._('Feature request').'" style="float: right;padding-left: 5px;" />';

                // Show a little icon if this bug has attachements
                $has_attachements = $this->project_bugs->bugHasAttachement($bugs_list[$i]['id']);
                if ($has_attachements)
                    $this->maincontent .= '<img src="public/images/package.png" title="'._('Attachement').'" alt="'._('Attachement').'" style="float: right;padding-left: 5px;" />';

                // Show a little icon if it's a new bug report (unconfirmed)
                if ($bugs_list[$i]['status'] == 'unconfirmed')
                    $this->maincontent .= '<img src="public/images/li.png" title="'._('Unconfirmed').'" alt="'._('Unconfirmed').'" style="float: right;padding-left: 5px;" />';
                // Show a little icon if this bug is resolved
                elseif ($bugs_list[$i]['status'] == 'resolved')
                    $this->maincontent .= '<img src="public/images/valid.png" title="'._('Resolved and closed').'" alt="'._('Resolved and closed').'" style="float: right;padding-left: 5px;" />';

                // Show a little icon if it's a new bug report (unconfirmed)
                if (in_array($bugs_list[$i]['priority'], array('blocker', 'critical')))
                    $this->maincontent .= '<img src="public/images/important.png" title="'.$this->priority[$bugs_list[$i]['priority']].'" alt="'.$this->priority[$bugs_list[$i]['priority']].'" style="float: right;padding-left: 5px;" />';

                $this->maincontent .= '<a href="project/'.$this->dbname.'/bugs/show/'.$id.'" style="display: block;">';

                if (in_array($bugs_list[$i]['status'], array('resolved', 'rejected')))
                    $this->maincontent .= '<span style="text-decoration: line-through;">'.map_str(htmlspecialchars($bugs_list[$i]['name']), 30).'</span>';
                else
                    $this->maincontent .= map_str(htmlspecialchars($bugs_list[$i]['name']), 75);

                $this->maincontent .= '</a>
                </td>
                <td style="background: '.$color.';color: #'.$colors[$bugs_list[$i]['priority']].';" class="center" >'.$this->priority[$bugs_list[$i]['priority']].'</td>
                <td style="background: '.$color.';';

                // Colors
                switch ($bugs_list[$i]['status'])
                {
                    case 'unconfirmed':
                    case 'needinformations':
                    case 'needcontributors':
                    case 'needtests':
                        $this->maincontent .= 'color: #696969;';
                    break;

                    case 'working':
                    case 'confirmed':
                        $this->maincontent .= 'color: #5F9EA0;';
                    break;                        

                    case 'resolved':
                        $this->maincontent .= 'color: #228B22;';
                    break;

                    case 'rejected':
                        $this->maincontent .= 'color: #FF6347;';
                    break;
                }

                $this->maincontent .= '" class="center">'.$this->status[$bugs_list[$i]['status']].'</td>
                </tr>';
            }

            $this->maincontent .= '</table>

            <div class="feed" style="background-image: url(\'public/images/feed.png\');">
            '.sprintf(
            _('Feed subscription: %s or %s.'), '<a href="rss/project/'.$this->dbname.'/bugs">'._('RSS').'</a>',
            '<a href="atom/project/'.$this->dbname.'/bugs">'._('Atom').'</a>').'
            </div>

            <h2>'._('Show by version').'</h2>
            <table style="padding-left: 10px;padding-top: 5px;margin-bottom: 30px;width: 100%;">';

            $colors = array('planned' => 'AFEEEE',
                            'development' => 'E0FFFF',
                            'testing' => 'FAEBD7',
                            'alpha' => 'EEE9BF',
                            'beta' => 'FFFACD',
                            'stable' => 'C1FFC1',
                            'abandonned' => 'EEE8AA'
                           );

            $i = 0;
            while($i < count($versions))
            {
                $downloads = $this->project_bugs->getBugsByVersion($this->id, $versions[$i]['version']);
            
                if (count($downloads) >= 1)
                {
                    $bg = $colors[$versions[$i]['status']];
                    $version = htmlspecialchars($versions[$i]['version']);
            
                    $this->maincontent .= '<tr>
                    <td style="width: 2%;border-bottom: 1px #8e8e8e dotted;background: #'.$bg.';">&nbsp;</td>
                    <td style="width: 15%;border-bottom: 1px #8e8e8e dotted;background: #fff;"><strong>'.$version.'</strong></td>
                    <td style="width: 63%;border-bottom: 1px #8e8e8e dotted;background: #fff;">
                    <a href="project/'.$this->dbname.'/bugs/version/'.$version.'">'._('view only active bugs').'</a> -
                    <a href="project/'.$this->dbname.'/bugs/version/'.$version.'/forceclosed">'._('view all bugs (including closed)').'</a>
                    </td>
                    <td style="width: 20%;border-bottom: 1px #8e8e8e dotted;background: #fff;">'.sprintf(
                    _('%s bug(s) reported'), '<strong>'.$this->project_bugs->countReports($this->id, $version).'</strong>').'</td>
                    </tr>';
                }
                $i ++;
            }
            $this->maincontent .= '</table>';
        }

        return $this->maincontent;
    }
}
?>