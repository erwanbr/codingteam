<?php
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2009 CodingTeam (See AUTHORS and THANKS for details)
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

        if (empty($this->page[2]))
        {
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.CT_BASEURL.'projects');
            exit(); 
        }

        if (!ereg("^[0-9a-z_-]+$", $this->page[2]))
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

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error);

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
                $this->error->displayError(i18n('No bug report found for this id number.'), 0);

            if ($this->id != $this->project_bugs->getProjectid())
                exit('Error.');

            $title = i18n('Show #%(bugid)d - Bug tracking - %(name)s',
                          array('bugid' => $this->bugid,
                                'name' => $this->name
                         ));
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'add')
        {
            $title = i18n('Report a bug - Bug tracking - %(name)s', array('name' => $this->name));
        }
        elseif (empty($this->page[4]))
        {
            $title = i18n('Bug tracking - %(name)s', array('name' => $this->name));
        }
        elseif (!empty($this->page[4]) && ($this->page[4] == 'version' || $this->page[4] == 'milestone') && !empty($this->page[5]))
        {
            if (!$this->project_versions->versionExist($this->id, $this->page[5]))
                $this->error->displayError(i18n('No version.'), 0);

            $this->version = htmlspecialchars($this->page[5]);

            if ($this->page[4] == 'version')
                $t = i18n('Bugs in version %(v)s', array('v' => $this->version));
            else
                $t = i18n('Bugs in milestone %(v)s', array('v' => $this->version));

            $title = i18n('%(text)s - %(name)s',
                          array('text'    => $t,
                                'name'    => $this->name));
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'all')
        {
            $title = i18n('All bugs - %(name)s', array('name' => $this->name));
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
        $this->metatags = array('title'      => $title,
                                'javascript' => 'public/textview-func.js');

        if (empty($this->page[4]))
            $this->metatags['feed'] = 'project/'.$this->dbname.'/bugs';
        elseif (isset($this->page[4]) && $this->page[4] == 'show')
            $this->metatags['feed'] = 'project/'.$this->dbname.'/bugs/show/'.$this->bugid;

        // Arrays
        $this->type = array('bugreport'      => i18n('Bug report'),
                            'featurerequest' => i18n('Feature request'));

        $this->status = array('unconfirmed'      => i18n('Unconfirmed'),
                              'confirmed'        => i18n('Confirmed'),
                              'working'          => i18n('Working'),
                              'needinformations' => i18n('Need informations'),
                              'needcontributors' => i18n('Need contributors'),
                              'needtests'        => i18n('Need tests'),
                              'resolved'         => i18n('Resolved'),
                              'rejected'         => i18n('Rejected'));

        $this->priority = array('blocker'  => i18n('Blocker'),
                                'critical' => i18n('Critical'),
                                'major'    => i18n('Major'),
                                'normal'   => i18n('Normal'),
                                'minor'    => i18n('Minor'),
                                'trivial'  => i18n('Trivial'));
    }

    function showFeed()
    {
        if (empty($this->page[4]))
        {
            $feed_array['title'] = i18n('%(name)s bugs', array('name' => $this->name));
            $feed_array['link'] = CT_BASEURL.'project/'.$this->dbname.'/bugs/';
            $feed_array['description'] = i18n('Latest bugs for %(name)s.', array('name' => $this->name));

            $bugs_list = $this->project_bugs->getLatestBugs($this->id, 'ORDER BY id DESC LIMIT 10');
            $i = 0;
            foreach ($bugs_list as $bug)
            {
                if (!empty($bug['unregistered_nick']))
                    $nick = htmlspecialchars($bug['unregistered_nick']);
                else
                {
                    $user = getUser($bug['registered_id'], $this->ct_db);
                    $nick = htmlspecialchars($user->getNickname());
                }

                $feed_array['threads'][$i]['title'] = htmlspecialchars($bug['name']);
                $feed_array['threads'][$i]['pubDate'] = $bug['datetime'];
                $feed_array['threads'][$i]['guid'] = CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$bug['id'];
                $feed_array['threads'][$i]['link'] = CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$bug['id'];
                $feed_array['threads'][$i]['dc:creator'] = $nick;
                $feed_array['threads'][$i]['description'] = htmlspecialchars($bug['text']);
                
                $i ++;
            }
        }
        else
        {
            $feed_array['title'] = i18n('Bug #'.$this->bugid);
            $feed_array['link'] = CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$this->bugid;
            $feed_array['description'] = i18n('Complete log for this bug report.');

            $log_list = $this->project_bugs->getLog('DESC');
            $i = 0;
            while($i < count($log_list))
            {
                $date = $log_list[$i]['datetime'];

                if (!empty($log_list[$i]['unregistered_nick']))
                    $nick = htmlspecialchars($log_list[$i]['unregistered_nick']);
                else
                {
                    $user = getUser($log_list[$i]['registered_id'], $this->ct_db);
                    $nick = htmlspecialchars($user->getNickname());
                }

                $editlist = i18n('Bug properties has been changed.');
                if ($log_list[$i]['type'] != '!nochange!')
                    $editlist .= '<br />'.i18n('Type changed to %(type)s', array('type' => '<strong>'.$this->type[$log_list[$i]['type']].'</strong>'));

                if ($log_list[$i]['priority'] != '!nochange!')
                    $editlist .= '<br />'.i18n('Priority changed to %(priority)s', array('priority' => '<strong>'.$this->priority[$log_list[$i]['priority']].'</strong>'));

                if ($log_list[$i]['status'] != '!nochange!')
                    $editlist .= '<br />'.i18n('Status changed to %(status)s', array('status' => '<strong>'.$this->status[$log_list[$i]['status']].'</strong>'));

                if ($log_list[$i]['version'] != '!nochange!')
                    $editlist .= '<br />'.i18n('Version changed to %(version)s', array('version' => '<strong>'.$log_list[$i]['version'].'</strong>'));

                if ($log_list[$i]['milestone'] != '!nochange!' && $log_list[$i]['milestone'] != '')
                {
                    $mil = ((!empty($log_list[$i]['milestone']) && $log_list[$i]['milestone'] != 'No Milestone') ? $log_list[$i]['milestone'] : 'n/a');
                    $editlist .= '<br />'.i18n('Milestone changed to %(milestone)s', array('milestone' => '<strong>'.$mil.'</strong>'));
                }

                if ($log_list[$i]['assignedid'] != 0)
                {
                    $user = getUser($log_list[$i]['assignedid'], $this->ct_db);
                    $nick = htmlspecialchars($user->getNickname());

                    $editlist .= '<br />'.i18n('Assign to %(nick)s', array('nick' => '<strong>'.$nick.'</strong>'));
                }

                if ($log_list[$i]['attachement'] != 0)
                {
                    $attach = $this->project_bugs->getAttachementById($log_list[$i]['attachement']);

                    if (!empty($attach[0]['file']))
                        $type = i18n('file');
                    else
                        $type = i18n('paste');

                    $editlist .= '<br />'.i18n('Attached a %(type)s', array('type' => $type));
                }

                if ($log_list[$i]['answer'] != 0)
                    $editlist .= '<br />'.i18n('Added an answer');

                $feed_array['threads'][$i]['title'] = i18n('Change %(date)s by %(nick)s',
                                                           array('date' => i18nDate($date, $this->lang),
                                                                 'nick' => $nick));

                $feed_array['threads'][$i]['pubDate'] = $date;
                $feed_array['threads'][$i]['guid'] = $date.'-log';
                $feed_array['threads'][$i]['link'] = CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$this->bugid;
                $feed_array['threads'][$i]['dc:creator'] = $nick;
                $feed_array['threads'][$i]['description'] = htmlspecialchars($editlist);

                $i ++;
            }
        }
        return $feed_array;
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;

        if ($this->ct_session->isLogged())
        {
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
                    $content_dir = CT_BASEDIR.'/public/upload/projects/'.$this->dbname.'/bugs/';
                    $tmp_file = $_FILES['upload']['tmp_name'];

                    if(!is_uploaded_file($tmp_file))
                        exit('Error.');

                    if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['upload']['name']))
                        exit('Error: Unidentified error occurred.');
    
                    $filename = strtolower($_FILES['upload']['name']);

                    if (!is_dir($content_dir))
                        mkdir($content_dir, 0755, TRUE);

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
                array_push($edited_values, array('unregistered_nick' => ''));
                array_push($edited_values, array('registered_id' => $_SESSION['id']));
                array_push($edited_values, array('author_ip' => $_SESSION['ip']));
                array_push($edited_values, array('datetime' => date('Y-m-d H:i:s')));

                array_push($edited_values, array('milestone' => '!nochange!'));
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
                deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);

                Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$this->bugid);
            }
            elseif (isset($_POST['delete']) || isset($_POST['delete-answer']))
            {
                if ($this->ct_session->isLogged())
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'bug-full'))
                    {
                        if (isset($_POST['delete-answer']))
                        {
                            $answerid = $this->ct_db->cleanentry($_POST['delete-answer'], TRUE);
                            $this->project_bugs->deleteAnswerById($answerid);

                            deleteCacheVersion('/project/'.$this->dbname.'/bugs/show/'.$this->bugid);
                        }
                        elseif (isset($_POST['delete']))
                        {
                            $this->project_bugs->delete();
                            deleteCacheVersion('/project/'.$this->dbname.'/bugs', TRUE);
                            deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);

                            Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/bugs');
                        }
                    }  
                    else
                        $this->error->displayError(i18n('Insufficient granted powers.'), 0);
            }
            elseif (isset($_POST['delete-attachement-paste']) || isset($_POST['delete-attachement-file']))
            {
                if ($this->ct_session->isLogged())
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'bug-full'))
                    {
                        if (isset($_POST['delete-attachement-paste']))
                            $id = $_POST['delete-attachement-paste'];
                        elseif (isset($_POST['delete-attachement-file']))
                        {
                            $id = $_POST['delete-attachement-file'];

                            // Delete the file
                            $return = $this->project_bugs->getAttachementById($id);
                            $file = CT_BASEDIR.'/public/upload/projects/'.$this->dbname.'/bugs/'.$return[0]['file'];
                            if (file_exists($file) && is_file($file))
                                unlink($file);
                        }

                        $this->project_bugs->deleteAttachements($id);
                    }
                    else
                        $this->error->displayError(i18n('Insufficient granted powers.'), 0);
            }
            elseif (count($_POST) == 6 && !isset($_POST['name']) && !isset($_POST['text']))
            {
                if ($this->ct_session->isLogged())
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'bug-basic'))
                    {
                        $edited_values = array();
                        array_push($edited_values, array('bugid' => $this->bugid));
                        array_push($edited_values, array('projectid' => $this->id));
                        array_push($edited_values, array('unregistered_nick' => ''));
                        array_push($edited_values, array('registered_id' => $_SESSION['id']));
                        array_push($edited_values, array('author_ip' => $_SESSION['ip']));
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

                        $new_milestone = $this->ct_db->cleanentry($_POST['milestone'], TRUE);
                        if (!$this->project_versions->versionExist($this->id, $new_milestone) &&
                            $new_milestone != 'No Milestone')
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
                            if ($new_assignto != 'No Assign')
                            {
                                $this->project_bugs->setAssignedid($new_assignto);
                                array_push($edited_values, array('assignedid' => $new_assignto));
                                $nb_edit ++;
                            }
                            else
                            {
                                $this->project_bugs->setAssignedid(0);                            
                            }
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

                        $previous_milestone = $this->project_bugs->getMilestone();
                        if ($new_milestone == 'No Milestone')
                        {
                            $new_milestone = '';
                            $log_milestone = 'No Milestone';
                        }
                        else
                            $log_milestone = $new_milestone;

                        if ($this->project_bugs->getMilestone() != $new_milestone)
                        {
                            $this->project_bugs->setMilestone($new_milestone);
                            array_push($edited_values, array('milestone' => $log_milestone));
                            $nb_edit ++;
                        }
                        else
                            array_push($edited_values, array('milestone' => '!nochange!'));

                        if (!empty($nb_edit))
                        {
                            foreach ($edited_values as $key)
                                foreach ($key as $key => $value)
                                    $logentry[$key] = $value;

                            $this->project_bugs->addLog($logentry);

                            deleteCacheVersion('/project/'.$this->dbname.'/bugs', TRUE);
                            deleteCacheVersion('/project/'.$this->dbname.'/roadmap', TRUE);
                            deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);

                            Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$this->bugid);
                        }
                    }
                    else
                        $this->error->displayError(i18n('Insufficient granted powers.'), 0);
                else
                    exit('Error.');
            }
        }


        if (isset($_POST['answer']) && $_POST['answer'] == 'TRUE')
        {
            // Clean POST values
            foreach ($_POST as $key => $value)
                if (!is_scalar($value))
                    exit('Error.');

            if (in_array($this->project_bugs->getStatus(), array('resolved', 'rejected')))
                exit('Error.');

            $this->form_title = $this->ct_db->cleanentry($_POST['title'], TRUE);
            $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);

            if (isset($_POST['allow_nl2br']))
                $allow_nl2br = TRUE;
            else
                $allow_nl2br = FALSE;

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

                // Filter
                if (spamfilter($this->form_text, $this->ct_db))
                    $this->form_error = i18n('<strong>Post refused!</strong>'.
                                        ' You are an anonymous user. If you '.
                                        'want to post content without any '.
                                        'restrictions, please register and '.
                                        'login.');

                $registered_id = '';
            }

            if (!empty($this->form_title) && !empty($this->form_text) &&
                !$this->form_error)
            {
                $lastid = $this->project_bugs->addAnswer(
                            array('bugid'             => $this->bugid,
                                  'name'              => $this->form_title,
                                  'text'              => $this->form_text,
                                  'allow_nl2br'       => $allow_nl2br,
                                  'unregistered_nick' => $unregistered_nick,
                                  'registered_id'     => $registered_id,
                                  'author_ip'         => $_SESSION['ip'],
                                  'datetime'          => date('Y-m-d H:i:s')));

                // Add the answer to the log
                $edited_values = array();
                array_push($edited_values, array('bugid' => $this->bugid));
                array_push($edited_values, array('projectid' => $this->id));
                array_push($edited_values, array('unregistered_nick' => $unregistered_nick));
                array_push($edited_values, array('registered_id' => $registered_id));
                array_push($edited_values, array('author_ip' => $_SESSION['ip']));
                array_push($edited_values, array('datetime' => date('Y-m-d H:i:s')));

                array_push($edited_values, array('milestone' => '!nochange!'));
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
                deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);

                Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$this->bugid.'#a'.$lastid);
            }
        }
        elseif (count($_POST) >= 4 && $this->page[4] == 'add')
        {
            // Clean POST values
            foreach ($_POST as $key => $value)
                if (!is_scalar($value))
                    exit('Error.');

            if (isset($_POST['allow_nl2br']))
                $allow_nl2br = TRUE;
            else
                $allow_nl2br = FALSE;

            $this->form_name = $this->ct_db->cleanentry($_POST['name'], TRUE);
            $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);

            if (empty($this->form_name) OR empty($this->form_text))
                $this->form_error = i18n('All fields are required to report a bug!');

            $this->form_version = $this->ct_db->cleanentry($_POST['version'], TRUE);
            if (!$this->project_versions->versionExist($this->id, $this->form_version))
                exit('Error.');

            $this->form_type = $this->ct_db->cleanentry($_POST['type'], TRUE);
            if (!in_array($this->form_type, array('bugreport', 'featurerequest')))
                exit('Error.');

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
                $lastid = $this->project_bugs->addBug($this->id,
                            array('name'              => $this->form_name,
                                  'text'              => $this->form_text,
                                  'allow_nl2br'       => $allow_nl2br,
                                  'unregistered_nick' => $unregistered_nick,
                                  'registered_id'     => $registered_id,
                                  'author_ip'         => $_SESSION['ip'],
                                  'version'           => $this->form_version,
                                  'type'              => $this->form_type,
                                  'datetime'          => date('Y-m-d H:i:s')));

                deleteCacheVersion('/project/'.$this->dbname.'/bugs');
                deleteCacheVersion('/project/'.$this->dbname.'/bugs/version/'.$this->form_version, TRUE);
                deleteCacheVersion('/project/'.$this->dbname.'/roadmap', TRUE);
                deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);

                Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$lastid);
                exit();
            }
        }
    }

    function constructView()
    {
        $construct = array();

        $versions = $this->project_versions->getVersions($this->id);
        $available_status = array('planned'     => i18n('Planned'),
                                  'development' => i18n('Development'),
                                  'testing'     => i18n('Testing'),
                                  'alpha'       => i18n('Alpha'),
                                  'beta'        => i18n('Beta'),
                                  'stable'      => i18n('Stable'),
                                  'abandonned'  => i18n('Abandonned'),
                                  'none'        => i18n('Do not shedule a bug fix in a milestone'));

        $colors = array('blocker'  => 'CD2626',
                        'critical' => 'FFA500',
                        'major'    => 'FFD700',
                        'normal'   => '0000CD',
                        'minor'    => '4169E1',
                        'trivial'  => '00BFFF');

        if (isset($this->page[4]))
            $explode = explode(':', $this->page[4]);
        else
            $explode = array();

        if (!empty($this->page[4]) && $this->page[4] == 'show' &&
            !empty($this->page[5]) && ereg("^[0-9]+$", $this->page[5]))
        {
            // Show a bug
            $construct['__tpl__'] = 'bugs-show.tpl';

            $construct['_dbname'] = $this->dbname;

            $textview = getClass('textview');

            $construct['name'] = htmlspecialchars($this->project_bugs->getName());
            $text = $this->project_bugs->getText();
            $construct['datetime'] = $this->project_bugs->getDatetime();
            $construct['bugtype'] = $this->project_bugs->getType();
            $construct['bugpriority'] = $this->project_bugs->getPriority();
            $construct['bugstatus'] = $this->project_bugs->getStatus();
            $construct['version'] = htmlspecialchars($this->project_bugs->getVersion());
            $construct['milestone'] = htmlspecialchars($this->project_bugs->getMilestone());

            $nick = $this->project_bugs->getUnregistered_nick();
            if (empty($nick))
            {
                $user = getUser($this->project_bugs->getRegistered_id(), $this->ct_db);
                $construct['author_nick'] = '<a href="users/show/'.htmlspecialchars($user->getNickname()).'">'.htmlspecialchars($user->getNickname()).'</a>';

            }
            else
                $construct['author_nick'] = htmlspecialchars($nick);

            if ($this->project_bugs->getAssignedid() != 0)
            {
                $user = getUser($this->project_bugs->getAssignedid(), $this->ct_db);
                $construct['assigned_nick'] = '<a href="users/show/'.htmlspecialchars($user->getNickname()).'">'.htmlspecialchars($user->getNickname()).'</a>';
            }
            else
                $construct['assigned_nick'] = '<em>'.i18n('Not assigned yet!').'</em>';

            $construct['_bugid'] = $this->bugid;
            $construct['_type'] = $this->type;
            $construct['_priority'] = $this->priority;
            $construct['_status'] = $this->status;
            $construct['colors'] = $colors;

            $construct['h_create'] = i18n('%(date)s - create by %(nick)s',
                                      array('date' => '<em>'.i18nDate($construct['datetime'], $this->lang).'</em>',
                                            'nick' => $construct['author_nick']));
            $construct['h_log'] = array();

            $log_list = $this->project_bugs->getLog();
            foreach ($log_list as $log_item)
            {
                $date = $log_item['datetime'];

                if (!empty($log_item['unregistered_nick']))
                    $nick_ = htmlspecialchars($log_item['unregistered_nick']);
                else
                {
                    $user = getUser($log_item['registered_id'], $this->ct_db);
                    $nck = htmlspecialchars($user->getNickname());
                    $nick_ = '<a href="users/show/'.$nck.'">'.$nck.'</a>';
                }

                $editlist = '';
                if ($log_item['type'] != '!nochange!')
                    $editlist .= '<br />'.i18n('Type changed to %(type)s',
                        array('type' => '<strong>'.$this->type[$log_item['type']].'</strong>'));

                if ($log_item['priority'] != '!nochange!')
                    $editlist .= '<br />'.i18n('Priority changed to %(priority)s',
                        array('priority' => '<strong>'.$this->priority[$log_item['priority']].'</strong>'));

                if ($log_item['status'] != '!nochange!')
                    $editlist .= '<br />'.i18n('Status changed to %(status)s',
                        array('status' => '<strong>'.$this->status[$log_item['status']].'</strong>'));

                if ($log_item['version'] != '!nochange!')
                    $editlist .= '<br />'.i18n('Version changed to %(version)s',
                        array('version' => '<strong>'.$log_item['version'].'</strong>'));

                if ($log_item['milestone'] != '!nochange!' && $log_item['milestone'] != '')
                {
                    $mil = $mil = ((!empty($log_item['milestone']) && $log_item['milestone'] != 'No Milestone') ? $log_item['milestone'] : 'n/a');
                    $editlist .= '<br />'.i18n('Milestone changed to %(milestone)s',
                        array('milestone' => '<strong>'.$mil.'</strong>'));
                }

                if ($log_item['assignedid'] != 0)
                {
                    $user = getUser($log_item['assignedid'], $this->ct_db);
                    $nick = htmlspecialchars($user->getNickname());

                    $editlist .= '<br />'.i18n('Assign to %(nick)s', array('nick' => '<strong>'.$nick.'</strong>'));
                }

                if ($log_item['attachement'] != 0)
                {
                    $attach = $this->project_bugs->getAttachementById($log_item['attachement']);

                    if (!empty($attach[0]['file']))
                        $type = i18n('file');
                    else
                        $type = i18n('paste');

                    $editlist .= '<br />'.i18n('Attached a %(type)s', array('type' => $type));
                }

                if ($log_item['answer'] != 0)
                    $editlist .= '<br />'.i18n('Added an answer');

                $str = '<li style="margin-top: 10px;padding-left: 5px;" class="border_left">'.
                       '<span style="font-size: 1.0em;" class="text_normal">'.
                       i18n('%(date)s - update by %(nick)s %(modifications)s',
                         array('date'          => '<em>'.i18nDate($date, $this->lang).'</em>',
                               'nick'          => $nick_,
                               'modifications' => $editlist)).'</span></li>';

                    array_push($construct['h_log'], $str);
            }

            // Feed
            $construct['feed'] = i18n('Feed subscription: %(rss)s or %(atom)s.',
                                      array('rss' => '<a href="rss/project/'.$this->dbname.'/bugs/show/'.$this->bugid.'">'.
                                                     i18n('RSS').'</a>',
                                            'atom' => '<a href="atom/project/'.$this->dbname.'/bugs/show/'.$this->bugid.'">'.
                                                      i18n('Atom').'</a>'));

            $construct['is_logged'] = FALSE;
            if ($this->ct_session->isLogged())
                $construct['is_logged'] = TRUE;

            $construct['is_projectadmin'] = FALSE;
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $construct['is_projectadmin'] = TRUE;

            $construct['attachements'] = array();
            $attachements_list = $this->project_bugs->getAttachements();
            $i = 0;
            foreach ($attachements_list as $attachement)
            {
                $date = i18nDate($attachement['datetime'], $this->lang);
                $user = getUser($attachement['authorid'], $this->ct_db);
                $nick = '<a href="users/show/'.htmlspecialchars($user->getNickname()).'">'.htmlspecialchars($user->getNickname()).'</a>';

                if ($attachement['type'] == 'paste')
                {
                    $class_paste = getClass('paste.paste', $this->ct_db);
                    $class_paste->load_by_id($attachement['paste']);
                    $title = $class_paste->getTitle();

                    $attach = '<a href="paste/show/'.$attachement['paste'].'" title="'.htmlspecialchars($title).'">'.map_str(htmlspecialchars($title), 20).'</a>';
                }
                else
                {
                    $file = htmlspecialchars($attachement['file']);
                    $attach = '<a href="project/'.$this->dbname.'/upload/bugs/'.$file.'" title="'.$file.'">'.map_str($file, 20).'</a>';
                }

                if ($i & 1)
                    $class = 'background_table_second';
                else
                    $class = 'background_table_first';

                if ($attachement['type'] == 'paste')
                    $icon = 'public/images/icons/actions/edit-paste.png';
                else
                    $icon = 'public/images/icons/places/file.png';

                array_push($construct['attachements'],
                            array('attach' => $attach,
                                  'nick'   => $nick,
                                  'date'   => $date,
                                  'icon'   => $icon,
                                  'cl'     => $class,
                                  'type'   => $attachement['type'],
                                  'id'     => $attachement['id']));

                $i ++;
            }

            $construct['bug_msg'] = $textview->prepare($text, $this->project_bugs->getAllownl2br());

            // Project admin
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                {
                    $construct['form_error'] = $this->form_error;

                    $construct['_type'] = $this->type;
                    $construct['_priority'] = $this->priority;
                    $construct['versions'] = $versions;
                    $construct['available_status'] = $available_status;
                    $construct['_status'] = $this->status;

                    $construct['adm_milestone'] = $construct['milestone'];
                    if ($construct['milestone'] == '')
                        $construct['adm_milestone'] = 'No Milestone';

                    $milestones = $versions;
                    array_push($milestones,
                               array('id'        => 0,
                                     'projectid' => $this->id,
                                     'version'   => 'No Milestone',
                                     'status'    => 'none'));
                    $construct['milestones'] = $milestones;

                    $construct['curassign'] = $this->project_bugs->getAssignedid();
                    $construct['_admins'] = array();
                    $arr = $this->project_admins->getAdmins($this->id, 'project');
                    $arr[count($arr)] = array('projectid' => $this->id,
                                              'userid'    => $this->project->getUserid());

                    array_push($construct['_admins'], array('No Assign', i18n("Don't assign yet")));

                    foreach ($arr as $key)
                    {
                        $user = getUser($key['userid'], $this->ct_db);
                        $nick = htmlspecialchars($user->getNickname());

                        array_push($construct['_admins'], array($key['userid'], $nick));
                    }
                }


            // Answers
            $construct['answers'] = array();
            $answers_list = $this->project_bugs->getAnswers();
            foreach ($answers_list as $answer)
            {
                $user_infos = show_user_infos($answer['unregistered_nick'],
                                              $answer['registered_id'],
                                              $this->ct_db, $this->lang);

                $date = i18nDate($answer['datetime'], $this->lang);

                $text = $textview->prepare($answer['text'], $answer['allow_nl2br']);

                array_push($construct['answers'],
                       array('id'         => $answer['id'],
                             'name'       => htmlspecialchars($answer['name']),
                             'user_infos' => $user_infos,
                             'date'       => $date,
                             'text'       => $text));
            }

            // Add a comment
            $construct['form_error'] = $this->form_error;

            if (!empty($this->form_title))
                $construct['form_title'] = htmlspecialchars($this->form_title);
            else
                $construct['form_title'] = 'Re: '.$construct['name'];

            if (!empty($this->form_text))
                $value = htmlspecialchars($this->form_text);
            else
                $value = '';

            $construct['textview'] = $textview->loadView($value, TRUE, TRUE);

            if (!$this->ct_session->isLogged())
            {
                $construct['captcha'] = generateCaptcha();

                if (!empty($this->form_nickname))
                    $construct['form_nick'] = htmlspecialchars($this->form_nickname);
                else
                    $construct['form_nick'] = '';
            }
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'add')
        {
            // Add a bug
            $construct['__tpl__'] = 'bugs-add.tpl';

            $construct['_dbname'] = $this->dbname;

            if (count($versions) >= 1)
            {
                $textview = getClass('textview');

                $construct['form_error'] = $this->form_error;

                if (isset($this->form_name))
                    $construct['form_name'] = $this->form_name;
                else
                    $construct['form_name'] = '';

                $construct['versions'] = $versions;
                $construct['available_status'] = $available_status;
                $construct['sel_version'] = FALSE;

                if (isset($this->page[5]))
                {
                    $arg = $this->page[5];
                    $earg = explode(':', $this->page[5]);

                    if (count($earg) == 2 && $earg[0] == 'version')
                        if ($this->project_versions->versionExist($this->id,
                                                                  $earg[1]))
                            $construct['sel_version'] = $earg[1];
                }

                $construct['type'] = $this->type;

                if (!empty($this->form_text))
                    $construct['txt'] = $textview->loadView($this->form_text,
                                                            TRUE, TRUE);
                else
                    $construct['txt'] = $textview->loadView('', TRUE, TRUE);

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
            }
            else
            {
                $mess = i18n('This project has no version. You could not '.
                             'report a bug on it!');
                $this->error->displayError($mess, 0);
            }
        }
        elseif (!empty($this->page[4]) && ($this->page[4] == 'version' ||
                $this->page[4] == 'milestone' || $this->page[4] == 'all'))
        {
            if ($this->page[4] == 'all')
                $construct['__tpl__'] = 'bugs-all.tpl';
            else
            {
                $construct['__tpl__'] = 'bugs-version.tpl';
                $construct['_version'] = htmlspecialchars($this->version);

                if ($this->page[4] == 'version')
                    $t = i18n('Bugs in version %(v)s', array('v' => $this->version));
                else
                    $t = i18n('Bugs in milestone %(v)s', array('v' => $this->version));

                $construct['htitle'] = $t;

                $construct['what'] = (($this->page[4] == 'version') ?
                                       'version' : 'milestone');
            }

            // Version, milestone or all: browse
            $construct['_dbname'] = $this->dbname;
            $construct['_priority'] = $this->priority;
            $construct['_status'] = $this->status;

            if ($this->page[4] == 'version')
                $mile = FALSE;
            elseif ($this->page[4] == 'milestone')
                $mile = TRUE;

            $authorize = array('id:asc', 'id:desc',
                               'name:asc', 'name:desc',
                               'priority:desc',
                               'type:asc', 'type:desc',
                               'status:asc', 'status:desc');

            $onlyclosed = FALSE;

            if (!empty($this->page[6]) && ($this->page[6] == 'forceclosed' ||
                                           $this->page[6] == 'onlyclosed'))
            {
                if ($this->page[6] == 'onlyclosed')
                    $onlyclosed = TRUE;

                $showclosed = TRUE;

                if (isset($this->page[7]))
                    $arg0 = $this->page[7];

                if (isset($this->page[8]))
                    $arg1 = $this->page[8];
            }
            else
            {
                $showclosed = FALSE;

                if (isset($this->page[6]))
                    $arg0 = $this->page[6];

                if (isset($this->page[7]))
                    $arg1 = $this->page[7];
            }

            if ($this->page[4] == 'all')
            {
                array_push($authorize, 'version:asc');
                array_push($authorize, 'version:desc');

                $showclosed = TRUE;

                if (isset($this->page[5]))
                    $arg0 = $this->page[5];

                if (isset($this->page[6]))
                    $arg1 = $this->page[6];
            }

            $construct['showclosed'] = $showclosed;

            if (!empty($arg0) && ereg("^[0-9]+$", $arg0))
                $page = ($arg0 - 1);
            elseif (!empty($arg1) && ereg("^[0-9]+$", $arg1))
                $page = ($arg1 - 1);
            elseif (!isset($page))
                $page = FALSE; 

            $max = 30;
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
            {
                $mode = 0;
                $sql = 'ORDER BY '.$orderby.' '.strtoupper($rule).
                       ', datetime DESC LIMIT '.$start.','.$max;
            }
            elseif ($onlyclosed)
            {
                $mode = 1;
                $sql = 'ORDER BY '.$orderby.' '.strtoupper($rule).
                       ', datetime DESC LIMIT '.$start.','.$max;
            }
            else
            {
                $mode = 2;
                $sql = 'ORDER BY '.$orderby.' '.strtoupper($rule).
                       ', datetime DESC LIMIT '.$start.','.$max;
            }

            if (in_array($this->page[4], array('version', 'milestone')))
                $bugs_list = $this->project_bugs->getBugsByVersion($this->id,
                                                                   $this->version,
                                                                   $sql,
                                                                   $mile,
                                                                   $mode);
            else
                $bugs_list = $this->project_bugs->getBugs($this->id, $sql);

            $construct['orderby'] = $orderby;

            // Pagination
            $construct['pagination'] = array();
            $str = '';

            if (in_array($this->page[4], array('version', 'milestone')))
            {
                if (!$showclosed)
                    $totalbugs = $this->project_bugs->countReportsByMode($this->id, $this->version, $mode, $mile);
                elseif ($onlyclosed)
                    $totalbugs = $this->project_bugs->countReportsByMode($this->id, $this->version, $mode, $mile);
                else
                    $totalbugs = $this->project_bugs->countReports($this->id, $this->version, '', $mile);
            }
            else
                $totalbugs = $this->project_bugs->countReports($this->id);

            $i = 0;

            if($totalbugs > $max)
            {
                while($i < ($totalbugs / $max))
                {
                    if($i != $page)
                    {
                        if (isset($this->version))
                            $sup = $this->page[4].'/'.$this->version;
                        else
                            $sup = 'all';
                        $str .= '&nbsp;<a href="project/'.$this->dbname.'/bugs/'.$sup;
                        if ($showclosed && in_array($this->page[4], array('version', 'milestone')))
                            $str .= '/forceclosed';
                        if ((isset($arg0) && in_array($arg0, $authorize)))
                            $str .= '/'.$arg0;
                        if ($i != 0)
                            $str .= '/'.($i + 1);
                        $str .= '">'.($i + 1).'</a>';
                    }
                    else
                    {
                        $str .= '&nbsp;<b>'.($i + 1).'</b>';
                    }

                    $i++;
                }
            }

            $construct['pagination']['links'] = $str;

            if ($i > ($page + 1))
                $total = $max * ($page + 1);
            else
                $total = $totalbugs;

            if ($totalbugs == 0)
                $write = $start;
            else
                $write = ($start + 1);

            $construct['pagination']['infos'] = i18n('%(start)d → %(max)d of %(total)d',
                                                     array('start' => $write,
                                                           'max'   => $total,
                                                           'total' => $totalbugs));

            // Bugs
            $construct['bugs'] = array();
            foreach ($bugs_list as $bug)
            {
                $has_attachements = $this->project_bugs->bugHasAttachement($bug['id']);

                if (in_array($bug['status'], array('resolved', 'rejected')))
                    $name = '<span style="text-decoration: line-through;">'.map_str(htmlspecialchars($bug['name']), 90).'</span>';
                else
                    $name = map_str(htmlspecialchars($bug['name']), 90);

                switch ($bug['status'])
                {
                    case 'unconfirmed':
                    case 'needinformations':
                    case 'needcontributors':
                    case 'needtests':
                        $st_color = '696969';
                    break;

                    case 'working':
                    case 'confirmed':
                        $st_color = '5F9EA0';
                    break;                        

                    case 'resolved':
                        $st_color = '228B22';
                    break;

                    case 'rejected':
                        $st_color = 'FF6347';
                    break;
                }

                array_push($construct['bugs'],
                         array('id'               => $bug['id'],
                               'type'             => $bug['type'],
                               'has_attachements' => $has_attachements,
                               'status'           => $bug['status'],
                               'priority'         => $bug['priority'],
                               'version'          => htmlspecialchars($bug['version']),
                               'name'             => $name,
                               'pr_color'         => $colors[$bug['priority']],
                               'st_color'         => $st_color));
            }
        }
        elseif (empty($this->page[4]))
        {
            // Default
            $construct['__tpl__'] = 'bugs-default.tpl';

            $construct['_dbname'] = $this->dbname;
            $construct['_priority'] = $this->priority;
            $construct['_colors'] = $colors;
            $construct['_status'] = $this->status;

            $construct['bugs'] = array();
            $bugs_list = $this->project_bugs->getLatestBugs($this->id, 'ORDER BY id DESC LIMIT 5');

            foreach ($bugs_list as $bug)
            {
                $has_attachements = $this->project_bugs->bugHasAttachement($bug['id']);

                if (in_array($bug['status'], array('resolved', 'rejected')))
                    $title = '<span style="text-decoration: line-through;">'.
                             map_str(htmlspecialchars($bug['name']), 90).'</span>';
                else
                    $title = map_str(htmlspecialchars($bug['name']), 90);

                switch ($bug['status'])
                {
                    case 'unconfirmed':
                    case 'needinformations':
                    case 'needcontributors':
                    case 'needtests':
                        $color = '#696969';
                    break;

                    case 'working':
                    case 'confirmed':
                        $color = '#5F9EA0';
                    break;                        

                    case 'resolved':
                        $color = '#228B22';
                    break;

                    case 'rejected':
                        $color = '#FF6347';
                    break;
                }

                array_push($construct['bugs'],
                           array('id'               => $bug['id'],
                                 'title'            => $title,
                                 'type'             => $bug['type'],
                                 'status'           => $bug['status'],
                                 'priority'         => $bug['priority'],
                                 'has_attachements' => $has_attachements,
                                 'status_color'     => $color));
            }

            // Feed
            $construct['feed'] = i18n('Feed subscription: %(rss)s or %(atom)s.',
                                      array('rss' => '<a href="rss/project/'.$this->dbname.'/bugs">'.
                                                     i18n('RSS').'</a>',
                                            'atom' => '<a href="atom/project/'.$this->dbname.'/bugs">'.
                                                      i18n('Atom').'</a>'));

            // Versions
            $colors = array('planned'     => 'AFEEEE',
                            'development' => 'E0FFFF',
                            'testing'     => 'FAEBD7',
                            'alpha'       => 'EEE9BF',
                            'beta'        => 'FFFACD',
                            'stable'      => 'C1FFC1',
                            'abandonned'  => 'EEE8AA');

            $construct['versions'] = array();
            $classed = $versions;
            usort($classed, 'invertedvsort');
            foreach ($classed as $version)
            {
                $has_bugs = $this->project_bugs->getBugsByVersion($this->id, $version['version']);
                if (!$has_bugs)
                    continue;

                $bg = $colors[$version['status']];
                $vname = htmlspecialchars($version['version']);
                $txt = i18n('%(n)s bug(s) reported',
                            array('n' => '<strong>'.
                                         $this->project_bugs->countReports($this->id, $vname).
                                         '</strong>'));

                array_push($construct['versions'],
                           array('bg' => $bg,
                                 'st' => $available_status[$version['status']],
                                 'vn' => $vname,
                                 'tx' => $txt));
            }
        }

        return $construct;
    }
}
?>