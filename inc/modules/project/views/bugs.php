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
    public $bugid,
           $config,
           $dbname,
           $downloads,
           $features,
           $form_error,
           $form_name,
           $form_nickname,
           $form_text,
           $form_title,
           $form_type,
           $form_version,
           $global_bug_identifier,
           $id,
           $isprivate,
           $isvalid,
           $name,
           $priority,
           $project,
           $project_admins,
           $project_bugs,
           $project_versions,
           $status,
           $type,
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
                              $this->error, $this->features, 'bugs');

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_versions = getClass('project.versions', $this->ct_db);
        $this->project_bugs = getClass('project.bugs', $this->ct_db);

        if (!empty($this->page[4]) && $this->page[4] == 'show' && !empty($this->page[5]) && preg_match('/^[0-9]+$/D', $this->page[5]))
        {
            $this->bugid = $this->page[5];

            $bug = $this->project_bugs->load_by_project($this->bugid,
                                                        $this->id);
            if (!$bug)
            {
                $bug = $this->project_bugs->load($this->bugid);
                if (!$bug)
                    $this->error->displayError(i18n('No bug report found for this id number.'), 0);
                else
                {
                    if ($this->id != $this->project_bugs->getProjectid())
                        exit('Error.');

                    // It could be a bug with the old identifier (prior to 10th january 2018)
                    if (convertDate('2018-01-10 18:42:42', 'datetime', 'timestamp') > convertDate($this->project_bugs->getDatetime(), 'datetime', 'timestamp'))
                    {
                        http_response_code(301);
                        Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$this->project_bugs->getUniqueProjectid());
                    }
                    else
                        exit('Error.');
                }
            }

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
            $title = i18n('Tasks - %(name)s', array('name' => $this->name));
        }
        elseif (!empty($this->page[4]) && mb_substr($this->page[4], 0, 3) == 'all')
        {
            $title = i18n('All bugs - %(name)s', array('name' => $this->name));
        }
        else
            exit('Error.');

        $this->global_bug_identifier = $this->project_bugs->getId();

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
                                'javascript' => array('public/textview-func.js'));

        if (empty($this->page[4]))
            $this->metatags['feed'] = 'project/'.$this->dbname.'/bugs';
        elseif (isset($this->page[4]) && $this->page[4] == 'show')
            $this->metatags['feed'] = 'project/'.$this->dbname.'/bugs/show/'.$this->bugid;

        require_once(CT_BASEDIR.'/inc/modules/project/templates/tickets-ui.php');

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
            $feed_array['title'] = i18n('%(name)s Bugs', array('name' => $this->name));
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

                if ($log_list[$i]['version'] != '!nochange!' && $log_list[$i]['version'] != '')
                {
                    $ver = ((!empty($log_list[$i]['version']) && $log_list[$i]['version'] != 'No Version') ? $log_list[$i]['version'] : 'n/a');
                    $editlist .= '<br />'.i18n('Version changed to %(version)s', array('version' => '<strong>'.$ver.'</strong>'));
                }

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

        // Notifications
        $notif = getClass('notifications', $this->ct_db);
        $involved = $this->project_bugs->getInvolvedUsers();

        if ($this->ct_session->isLogged())
        {
            // Clean POST values
            foreach ($_POST as $key => $value)
                if (!is_scalar($value))
                    exit('Error.');

            if (isset($_FILES['upload']) || isset($_POST['pasteid']))
            {
                // Exif if bug is rejected
                if ($this->project_bugs->getStatus() == 'rejected')
                    $this->error->displayError(i18n('This bug has been rejected.'), 0);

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

                    if(!is_safe_upload_name($_FILES['upload']['name']))
                        exit('Error: Unidentified error occurred.');

                    $hash = '.'.mb_substr(sha1($this->bugid.time()), 0, 5);
                    $filename = strtolower($_FILES['upload']['name']).$hash;

                    if (!is_dir($content_dir))
                        mkdir($content_dir, 0755, TRUE);

                    if (file_exists($content_dir.$filename))
                        $this->error->displayError(i18n('This file already exists.'), 0);

                    if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                        exit('Error.');

                    $this->type = 'file';
                    $paste = 0;
                }

                $file = $this->project_bugs->addAttachements(array('bugid' => $this->global_bug_identifier,
                                                                   'type' => $this->type,
                                                                   'file' => $filename,
                                                                   'paste' => $paste,
                                                                   'datetime' => date('Y-m-d H:i:s'),
                                                                   'authorid' => $_SESSION['id']
                                                                  ));

                // Add the attachement to the log
                $edited_values = array();
                array_push($edited_values, array('bugid' => $this->global_bug_identifier));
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

                // Send notifications
                foreach ($involved as $userid)
                {
                    if ($userid == $_SESSION['id'])
                        continue;

                    $subject = array('[Bug #%(id)d] An attachement has been added', array('id' => $this->bugid));
                    $message = array('An attachement has been added on the '.
                                     'bug report: %(title)s. Click here: %(link)s',
                                     array('title' => htmlspecialchars($this->project_bugs->getName()),
                                           'link'  => CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$this->bugid));

                    $notif->send($userid, $subject, $message);
                }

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
                            Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$this->bugid);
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

                            // Only an attachment of this bug (so of this
                            // project), and only a plain file name
                            if (count($return) != 1 ||
                                $return[0]['bugid'] != $this->project_bugs->getId())
                                $this->error->displayError(i18n('Attachment not found.'), 0, '404 Not Found');

                            $file = CT_BASEDIR.'/public/upload/projects/'.$this->dbname.'/bugs/'.$return[0]['file'];
                            if ($return[0]['file'] === basename($return[0]['file']) &&
                                is_file($file))
                                unlink($file);
                        }

                        $this->project_bugs->deleteAttachements($id);
                        Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$this->bugid);
                    }
                    else
                        $this->error->displayError(i18n('Insufficient granted powers.'), 0);
            }
            elseif (isset($_POST['tickets_tags_list'])) 
            {
                if ($this->ct_session->isLogged())
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'bug-full'))
                    {
                        $tags = array();
                        $_tags = explode(',', htmlspecialchars($_POST['tickets_tags_list']));
                        foreach ($_tags as $tag)
                            array_push($tags, trim($tag));

                        $this->project_bugs->setTags($tags);
                        Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$this->bugid);
                    }
                    else
                        $this->error->displayError(i18n('Insufficient granted powers.'), 0);
            }
            elseif (count($_POST) == 6 && !isset($_POST['name']) && !isset($_POST['text']) && !isset($_POST['nbbugs']))
            {
                if ($this->ct_session->isLogged())
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'bug-basic') ||  is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'bug-full'))
                    {
                        $edited_values = array();
                        array_push($edited_values, array('bugid' => $this->global_bug_identifier));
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
                        if (!$this->project_versions->versionExist($this->id, $new_version) &&
                            $new_version != 'No Version')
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
                        if ($new_version == 'No Version')
                        {
                            $new_version = '';
                            $log_version = 'No Version';
                        }
                        else
                            $log_version = $new_version;

                        if ($this->project_bugs->getVersion() != $new_version)
                        {
                            $this->project_bugs->setVersion($new_version);
                            array_push($edited_values, array('version' => $log_version));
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
                            deleteCacheVersion('/project/'.$this->dbname.'/board', TRUE);
                            deleteCacheVersion('/project/'.$this->dbname.'/roadmap', TRUE);
                            deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);

                            // Send notifications
                            foreach ($involved as $userid)
                            {
                                if ($userid == $_SESSION['id'])
                                    continue;

                                $subject = array('[Bug #%(id)d] Properties have been edited', array('id' => $this->bugid));
                                $message = array('The properties have been edited on the '.
                                                 'bug report: %(title)s. Click here: %(link)s',
                                                 array('title' => htmlspecialchars($this->project_bugs->getName()),
                                                       'link'  => CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$this->bugid));

                                $notif->send($userid, $subject, $message);
                            }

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

            $this->form_title = $this->ct_db->cleanentry($_POST['title'], TRUE);
            $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);

            // Texts are now written in Markdown
            require_once(CT_BASEDIR.'/inc/classes/textview.php');
            $allow_nl2br = Textview::FORMAT_MARKDOWN;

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

            if (!empty($this->form_title) && !empty($this->form_text) &&
                !$this->form_error)
            {
                $lastid = $this->project_bugs->addAnswer(
                            array('bugid'             => $this->global_bug_identifier,
                                  'name'              => $this->form_title,
                                  'text'              => $this->form_text,
                                  'allow_nl2br'       => $allow_nl2br,
                                  'unregistered_nick' => $unregistered_nick,
                                  'registered_id'     => $registered_id,
                                  'author_ip'         => $_SESSION['ip'],
                                  'datetime'          => date('Y-m-d H:i:s')));

                // Add the answer to the log
                $edited_values = array();
                array_push($edited_values, array('bugid' => $this->global_bug_identifier));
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

                // Send notifications
                foreach ($involved as $userid)
                {
                    if ($userid == $_SESSION['id'])
                        continue;

                    $subject = array('[Bug #%(id)d] An answer has been posted', array('id' => $this->bugid));
                    $message = array('An answer has been posted on the bug report: %(title)s. '.
                                     'Click here: %(link)s',
                                     array('title' => htmlspecialchars($this->project_bugs->getName()),
                                           'link'  => CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$this->bugid));

                    $notif->send($userid, $subject, $message);
                }

                Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/bugs/show/'.$this->bugid.'#a'.$lastid);
            }
        }
        elseif (count($_POST) >= 4 && $this->page[4] == 'add')
        {
            // Clean POST values
            foreach ($_POST as $key => $value)
                if (!is_scalar($value))
                    exit('Error.');

            // Texts are now written in Markdown
            require_once(CT_BASEDIR.'/inc/classes/textview.php');
            $allow_nl2br = Textview::FORMAT_MARKDOWN;

            $this->form_name = $this->ct_db->cleanentry($_POST['name'], TRUE);
            $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);

            if (empty($this->form_name) OR empty($this->form_text))
                $this->form_error = i18n('All fields are required to report a bug!');

            $this->form_version = $this->ct_db->cleanentry($_POST['version'], TRUE);
            if (!$this->project_versions->versionExist($this->id, $this->form_version))
                if (!empty($this->form_version))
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

                deleteCacheVersion('/project/'.$this->dbname.'/bugs', TRUE);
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
                                  'none'        => i18n('Do not shedule a bug fix in a milestone'),
                                  'nonebis'     => i18n('No version matches'));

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
            !empty($this->page[5]) && preg_match('/^[0-9]+$/D', $this->page[5]))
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
                $construct['author_nick'] = show_user_infos($this->project_bugs->getRegistered_id(),
                                                            $this->ct_db, $this->lang, 'simple');
                $construct['author_name'] = show_user_infos($this->project_bugs->getRegistered_id(),
                                                            $this->ct_db, $this->lang, 'nickname');
            }
            else
            {
                $construct['author_nick'] = show_user_infos($nick, $this->ct_db, $this->lang, 'simple');
                $construct['author_name'] = htmlspecialchars($nick);
            }
            $construct['date_rel'] = i18nDate($construct['datetime'], $this->lang, TRUE);
            $construct['date_abs'] = i18nDate($construct['datetime'], $this->lang);
            $construct['is_closed'] = tk_is_closed($construct['bugstatus']);

            if ($this->project_bugs->getAssignedid() != 0)
                $construct['assigned_nick'] = show_user_infos($this->project_bugs->getAssignedid(),
                                                              $this->ct_db, $this->lang, 'simple');
            else
                $construct['assigned_nick'] = FALSE;

            $construct['_bugid'] = $this->bugid;
            $construct['_type'] = $this->type;
            $construct['_priority'] = $this->priority;
            $construct['_status'] = $this->status;
            $construct['_tags'] = $this->project_bugs->getTags();
            $construct['_tags_txt'] = implode(',', $this->project_bugs->getTags());
            $construct['colors'] = $colors;

            $construct['h_create'] = i18n('%(date)s - create by %(nick)s',
                                      array('date' => '<em>'.i18nDate($construct['datetime'], $this->lang).'</em>',
                                            'nick' => $construct['author_nick']));
            $construct['h_log'] = array();
            $construct['nb_answers'] = 0;

            // Gather every texts of the thread (for the references)
            $bugs_answers = '';

            $log_list = $this->project_bugs->getLog();
            foreach ($log_list as $log_item)
            {
                $date = $log_item['datetime'];

                if (!empty($log_item['unregistered_nick']))
                    $nick_ = show_user_infos($log_item['unregistered_nick'],
                                             $this->ct_db, $this->lang, 'simple');
                else
                    $nick_ = show_user_infos($log_item['registered_id'],
                                             $this->ct_db, $this->lang, 'simple');

                // The icon of the change
                if ($log_item['status'] != '!nochange!')
                    $icon = tk_status_info($log_item['status'])[1].' tk-st-'.$log_item['status'];
                elseif ($log_item['attachement'] != 0)
                    $icon = 'fas fa-paperclip';
                elseif ($log_item['assignedid'] != 0)
                    $icon = 'fas fa-user-plus';
                elseif ($log_item['milestone'] != '!nochange!' && $log_item['milestone'] != '')
                    $icon = 'fas fa-flag';
                else
                    $icon = 'fas fa-pen';

                $editlist = '';
                if ($log_item['type'] != '!nochange!')
                    $editlist .= '<li>'.i18n('Type changed to %(type)s',
                        array('type' => '<strong>'.$this->type[$log_item['type']].'</strong>')).'</li>';

                if ($log_item['priority'] != '!nochange!')
                    $editlist .= '<li>'.i18n('Priority changed to %(priority)s',
                        array('priority' => '<strong>'.$this->priority[$log_item['priority']].'</strong>')).'</li>';

                if ($log_item['status'] != '!nochange!')
                    $editlist .= '<li>'.i18n('Status changed to %(status)s',
                        array('status' => '<strong>'.$this->status[$log_item['status']].'</strong>')).'</li>';

                if ($log_item['version'] != '!nochange!' && $log_item['version'] != '')
                {
                    $ver = ((!empty($log_item['version']) && $log_item['version'] != 'No Version') ? $log_item['version'] : 'n/a');
                    $editlist .= '<li>'.i18n('Version changed to %(version)s',
                        array('version' => '<strong>'.$ver.'</strong>')).'</li>';
                }

                if ($log_item['milestone'] != '!nochange!' && $log_item['milestone'] != '')
                {
                    $mil = $mil = ((!empty($log_item['milestone']) && $log_item['milestone'] != 'No Milestone') ? $log_item['milestone'] : 'n/a');
                    $editlist .= '<li>'.i18n('Milestone changed to %(milestone)s',
                        array('milestone' => '<strong>'.$mil.'</strong>')).'</li>';
                }

                if ($log_item['assignedid'] != 0)
                {
                    $user = getUser($log_item['assignedid'], $this->ct_db);
                    $nick = htmlspecialchars($user->getNickname());

                    $editlist .= '<li>'.i18n('Assign to %(nick)s', array('nick' => '<strong>'.$nick.'</strong>')).'</li>';
                }

                if ($log_item['attachement'] != 0)
                {
                    $attach = $this->project_bugs->getAttachementById($log_item['attachement']);

                    if (!empty($attach[0]['file']))
                    {
                        $fname = CT_BASEDIR.'/public/upload/projects/'.
                                 $this->dbname.'/bugs/'.$attach[0]['file'];

                        if (mb_substr(mime_content_type($fname), 0, '6') == 'image/')
                            $ctimg = '<a href="project/'.$this->dbname.'/upload/bugs/'.$attach[0]['file'].
                                     '"><img class="inlinepicture" src="project/'.$this->dbname.
                                     '/upload/bugs/'.$attach[0]['file'].'" /></a>';
                        else
                            $ctimg = '';

                        $editlist .= '<li>'.i18n('Attached a %(type)s',
                                     array('type' => '<a href="project/'.$this->dbname.'/upload/bugs/'.$attach[0]['file'].'">'.
                                     i18n('file').'</a>')).$ctimg.'</li>';
                    }
                    else
                        $editlist .= '<li>'.i18n('Attached a %(type)s',
                                     array('type' => '<a href="paste/show/'.$attach[0]['paste'].'">'.
                                     i18n('snippet').'</a>'));

                }

                if ($log_item['answer'] != 0)
                {
                    $answer = $this->project_bugs->getAnswerById($log_item['answer']);
                    if (count($answer) > 0 && !empty($answer[0]))
                    {
                        $answer = $answer[0];
                        if (!empty($answer['unregistered_nick']))
                            $user_infos = show_user_infos($answer['unregistered_nick'],
                                                          $this->ct_db, $this->lang, 'simple');
                        else
                            $user_infos = show_user_infos($answer['registered_id'],
                                                          $this->ct_db, $this->lang, 'simple');

                        $date = i18nDate($answer['datetime'], $this->lang);

                        $text_ = $textview->prepare($answer['text'], $answer['allow_nl2br']);

                        // A title is shown only when it says more than the ticket's
                        $aname = trim($answer['name']);
                        if ($aname === '' || $aname === 'Re: '.$this->project_bugs->getName() || $aname === $this->project_bugs->getName())
                            $aname = '';

                        $answer_ = array('id'         => $answer['id'],
                                         'name'       => htmlspecialchars($aname),
                                         'user_infos' => $user_infos,
                                         'is_author'  => (!empty($answer['registered_id']) && $answer['registered_id'] == $this->project_bugs->getRegistered_id()),
                                         'date'       => $date,
                                         'date_rel'   => i18nDate($answer['datetime'], $this->lang, TRUE),
                                         'text'       => $text_);
                        $construct['nb_answers'] = ($construct['nb_answers'] ?? 0) + 1;

                        $bugs_answers .= $text_;

                        array_push($construct['h_log'], array('answer' => $answer_));
                    }
                }
                else
                {
                    $entry = array('modifications' => $editlist,
                                   'date'          => i18nDate($date, $this->lang),
                                   'date_rel'      => i18nDate($date, $this->lang, TRUE),
                                   'icon'          => $icon,
                                   'nick'          => $nick_,
                                   'answer'        => FALSE);
                    array_push($construct['h_log'], $entry);
                }
            }

            // Tickets references
            $is_already_referenced = array(array(), array());
            $refarray = array();
            $strings = $this->project_bugs->getText() . $bugs_answers;

            if (preg_match_all('/#([0-9]+)/', $strings, $ret))
            {
                foreach ($ret[1] as $bugid)
                {
                    $prjbg = getClass('project.bugs', $this->ct_db);
                    $_bg = $prjbg->load_by_project($bugid, $this->id);

                    if (!empty($prjbg->getUnregistered_nick()))
                        $user_infos = htmlspecialchars($prjbg->getUnregistered_nick());
                    else
                        $user_infos = show_user_infos($prjbg->getRegistered_id(),
                                                      $this->ct_db, $this->lang, 'nickname');

                    if ($_bg && !in_array($prjbg->getUniqueProjectid(), $is_already_referenced[0]))
                    {
                        array_push($is_already_referenced[0], $prjbg->getUniqueProjectid());
                        array_push($refarray, array(
                                   'date'   => i18nDate($prjbg->getDatetime(), $this->lang),
                                   'author' => $user_infos,
                                   'id'     => $prjbg->getUniqueProjectid(),
                                   'status' => $prjbg->getStatus(),
                                   'type'   => $prjbg->getType(),
                                   'text'   => map_str(htmlspecialchars($prjbg->getName()), 42)));
                    }
                }
            }
            if (preg_match_all('/r([0-9]+)/', $strings, $ret))
            {
                foreach ($ret[1] as $cmtid)
                {
                    $prjcmt = getClass('projects.commits', $this->ct_db);
                    $_cmt = $prjcmt->retrieveCommit($this->id, $cmtid);

                    $usr = getDVCSUser($_cmt[2], $this->ct_db);
                    if (!$usr)
                        $user_infos = show_user_infos($_cmt[2],
                                                      $this->ct_db, $this->lang, 'nickname');
                    else
                        $user_infos = show_user_infos($usr->getId(),
                                                      $this->ct_db, $this->lang, 'nickname');

                    if ($_cmt && !in_array($_cmt[2][1], $is_already_referenced[1]))
                    {
                        array_push($is_already_referenced[1], $_cmt[2][1]);
                        array_push($refarray, array(
                                   'type'     => 'commit',
                                   'date'     => i18nDate($_cmt[1], $this->lang),
                                   'author'   => $user_infos,
                                   'text'     => map_str(htmlspecialchars($_cmt[0]), 42),
                                   'new_rev'  => $_cmt[3][1],
                                   'prev_rev' => $_cmt[3][0]));
                    }
                }
            }
            $construct['_references'] = $refarray;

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
                $nick = show_user_infos($attachement['authorid'],
                                        $this->ct_db, $this->lang, 'simple');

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

                array_push($construct['attachements'],
                            array('attach' => $attach,
                                  'nick'   => $nick,
                                  'date'   => $date,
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
                    $construct['available_status'] = $available_status;
                    $construct['_status'] = $this->status;

                    $construct['adm_milestone'] = $construct['milestone'];
                    if ($construct['milestone'] == '')
                        $construct['adm_milestone'] = 'No Milestone';

                    $construct['adm_version'] = $construct['version'];
                    if ($construct['version'] == '')
                        $construct['adm_version'] = 'No Version';

                    $milestones = $versions;
                    array_push($milestones,
                               array('id'        => 0,
                                     'projectid' => $this->id,
                                     'version'   => 'No Milestone',
                                     'status'    => 'none'));
                    $construct['milestones'] = $milestones;

                    $public_versions = $versions;
                    array_push($public_versions,
                               array('id'        => 0,
                                     'projectid' => $this->id,
                                     'version'   => 'No Version',
                                     'status'    => 'nonebis'));
                    $construct['versions'] = $public_versions;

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

            $textview->setProjectLanguages($this->project->getLanguages());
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

            $textview = getClass('textview');

            $construct['form_error'] = $this->form_error;

            if (isset($this->form_name))
                $construct['form_name'] = $this->form_name;
            else
                $construct['form_name'] = '';

            $construct['versions'] = $versions;
            $construct['available_status'] = $available_status;

            if (isset($this->form_version))
                $construct['sel_version'] = $this->form_version;
            else
                $construct['sel_version'] = FALSE;

            if (isset($this->form_type))
                $construct['sel_type'] = $this->form_type;
            else
                $construct['sel_type'] = FALSE;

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

            $textview->setProjectLanguages($this->project->getLanguages());
            if (!empty($this->form_text))
                $construct['txt'] = $textview->loadView(htmlspecialchars($this->form_text),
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
        elseif (empty($this->page[4]))
        {
            // Browse bugs
            $construct['__tpl__'] = 'bugs-all.tpl';

            $construct['_dbname'] = $this->dbname;
            $construct['_priority'] = $this->priority;
            $construct['_status'] = $this->status;

            if (isset($_GET['nbbugs']) && is_numeric($_GET['nbbugs']) && $_GET['nbbugs'] > 0)
                $conf = $_GET;
            else
                $conf = array('nbbugs' => 30);

            $filterparam = array('type'       => '',
                                 'status'     => '',
                                 'assignedid' => '',
                                 'priority'   => '');

            if (isset($_GET['fancyitems']) && is_numeric($_GET['fancyitems']) && $_GET['fancyitems'] > 0)
            {
                $conf = array('nbbugs' => $_GET['fancyitems']);

                $dataget = array('status' => array(),
                                 'priority' => array(),
                                 'type' => array(),
                                 'version' => array(),
                                 'milestone' => array(),
                                 'assignedid' => array());

                foreach ($_GET as $key => $value)
                {
                    if (!is_array($value))
                        continue;

                    switch ($key)
                    {
                        case 'status':
                            if (in_array('active', $value))
                                $dataget['status'] = array_merge($dataget['status'], array('confirmed', 'working'));
                            if (in_array('closed', $value))
                                $dataget['status'] = array_merge($dataget['status'], array('rejected', 'resolved'));
                            if (in_array('unconfirmed', $value))
                                $dataget['status'] = array_merge($dataget['status'], array('unconfirmed'));
                            if (in_array('waiting', $value))
                                $dataget['status'] = array_merge($dataget['status'], array('needinformations', 'needcontributors', 'needtests'));
                        break;

                        case 'priority':
                            foreach ($value as $val)
                                if (in_array($val, array_keys($this->priority)))
                                    $dataget['priority'] = array_merge($dataget['priority'], array($val));
                        break;

                        case 'type':
                            foreach ($value as $val)
                                if (in_array($val, array('bugreport', 'featurerequest')))
                                    $dataget['type'] = array_merge($dataget['type'], array($val));
                        break;

                        case 'version':
                            foreach ($value as $val)
                            {
                                if (mb_substr($val, 0, 8) == 'version:')
                                {
                                    $userval = mb_substr($val, 8);
                                    $dataget['version'] = array_merge($dataget['version'], array($userval));
                                }
                                elseif (mb_substr($val, 0, 10) == 'milestone:')
                                {
                                    $userval = mb_substr($val, 10);
                                    $dataget['milestone'] = array_merge($dataget['milestone'], array($userval));
                                }
                            }
                        break;

                        case 'assign':
                            foreach ($value as $val)
                                if (is_numeric($val))
                                    $dataget['assignedid'] = array_merge($dataget['assignedid'], array($val));
                        break;
                    }
                }

                foreach ($dataget as $key => $value)
                    if (count($dataget[$key]) > 0)
                        $filterparam[$key] = $dataget[$key];

                if (isset($_GET['keywords']) && is_string($_GET['keywords']) && trim($_GET['keywords']) !== '')
                    $filterparam['name'] = array(trim($_GET['keywords']), 'LIKE');

                // Tag
                if (isset($_GET['tag']) && is_string($_GET['tag']))
                    foreach ($this->project_bugs->getTagsCloud($this->id) as $tag => $issue)
                        if ($tag == $_GET['tag'])
                            $filterparam['tags'] = array($tag, 'LIKE');
            }
            else
            {
                if (isset($conf['withversion']) && !is_null($conf['withversion']))
                    if (isset($conf['version']))
                        $filterparam['version'] = $conf['version'];

                if (isset($conf['withmilestone']) && !is_null($conf['withmilestone']))
                    if (isset($conf['milestone']))
                        $filterparam['milestone'] = $conf['milestone'];

                if (isset($conf['onlybug']) && !is_null($conf['onlybug']))
                    $filterparam['type'] = array('bugreport');

                if (isset($conf['onlyfeaturerequest']) && !is_null($conf['onlyfeaturerequest']))
                    $filterparam['type'] = (!is_array($filterparam['type'])) ? array('featurerequest') : array_merge($filterparam['type'], array('featurerequest'));

                if (isset($conf['notassign']) && !is_null($conf['notassign']))
                    $filterparam['assignedid'] = array(0);

                if (isset($conf['assignedtome']) && !is_null($conf['assignedtome']))
                    $filterparam['assignedid'] = (!is_array($filterparam['assignedid'])) ? array($_SESSION['id']) : array_merge($filterparam['assignedid'], array($_SESSION['id']));

                if (isset($conf['assignedto']) && !is_null($conf['assignedto']))
                    if (isset($conf['assignedusers']) && !is_null($conf['assignedusers']))
                        $filterparam['assignedid'] = $conf['assignedusers'];

                // Status
                if (isset($conf['active']) && !is_null($conf['active']))
                    $filterparam['status'] = array('confirmed', 'working');

                if (isset($conf['closed']) && !is_null($conf['closed']))
                    $filterparam['status'] = (!is_array($filterparam['status'])) ? array('rejected', 'resolved') : array_merge($filterparam['status'], array('rejected', 'resolved'));

                if (isset($conf['unconfirmed']) && !is_null($conf['unconfirmed']))
                    $filterparam['status'] = (!is_array($filterparam['status'])) ? array('unconfirmed') : array_merge($filterparam['status'], array('unconfirmed'));

                if (isset($conf['waiting']) && !is_null($conf['waiting']))
                    $filterparam['status'] = (!is_array($filterparam['status'])) ? array('needinformations', 'needcontributors', 'needtests') : array_merge($filterparam['status'], array('needinformations', 'needcontributors', 'needtests'));

                // Priority
                if (isset($conf['blocker']) && !is_null($conf['blocker']))
                    $filterparam['priority'] = (!is_array($filterparam['priority'])) ? array('blocker') : array_merge($filterparam['priority'], array('blocker'));

                if (isset($conf['critical']) && !is_null($conf['critical']))
                    $filterparam['priority'] = (!is_array($filterparam['priority'])) ? array('critical') : array_merge($filterparam['priority'], array('critical'));

                if (isset($conf['major']) && !is_null($conf['major']))
                    $filterparam['priority'] = (!is_array($filterparam['priority'])) ? array('major') : array_merge($filterparam['priority'], array('major'));

                if (isset($conf['normal']) && !is_null($conf['normal']))
                    $filterparam['priority'] = (!is_array($filterparam['priority'])) ? array('normal') : array_merge($filterparam['priority'], array('normal'));

                if (isset($conf['minor']) && !is_null($conf['minor']))
                    $filterparam['priority'] = (!is_array($filterparam['priority'])) ? array('minor') : array_merge($filterparam['priority'], array('minor'));

                if (isset($conf['trivial']) && !is_null($conf['trivial']))
                    $filterparam['priority'] = (!is_array($filterparam['priority'])) ? array('trivial') : array_merge($filterparam['priority'], array('trivial'));

                // Keywords
                if (isset($conf['withtitle']) && !is_null($conf['withtitle']))
                    if (isset($conf['title']) && !is_null($conf['title']))
                        $filterparam['name'] = array($conf['title'], 'LIKE');

                if (isset($conf['withtext']) && !is_null($conf['withtext']))
                    if (isset($conf['text']) && !is_null($conf['text']))
                        $filterparam['text'] = array($conf['text'], 'LIKE');

                // Tag
                if (isset($conf['tag']))
                {
                    $cloud = $this->project_bugs->getTagsCloud($this->id);

                    foreach ($cloud as $tag => $issue)
                        if ($tag == $conf['tag'])
                            $filterparam['tags'] = array($tag, 'LIKE');
                } 
            }

            foreach ($filterparam as $key => $value)
               if (empty($filterparam[$key]) && !in_array($key, array('version', 'milestone')))
                  unset($filterparam[$key]);

            $authorize = array('id:asc',
                               'name:asc', 'name:desc',
                               'priority:asc', 'priority:desc',
                               'type:asc', 'type:desc',
                               'status:asc', 'status:desc',
                               'version:asc', 'version:desc');

            if(isset($_GET['order']) && in_array($_GET['order'], $authorize))
            {
                list($orderby, $rule) = explode(':', $_GET['order']);
                $ordersql = 'ORDER BY `'.$orderby.'`'.strtoupper($rule).' ';
            }
            else
            {
                $orderby = 'id';
                $ordersql = 'ORDER BY `id` DESC ';
            }

            $max = ($conf['nbbugs'] > 0) ? $conf['nbbugs'] : 30;

            if (!empty($_GET['page']) && preg_match('/^[0-9]+$/D', $_GET['page']))
                $page = $_GET['page'];
            else
                $page = 0;

            // Some verifications before SQL work
            $ars = array('withversion', 'version', 'withmilestone', 'milestone',
                         'onlybug', 'onlyfeaturerequest', 'notassign',
                         'assignedtome', 'assignedto', 'assignedusers',
                         'active', 'closed', 'unconfirmed', 'waiting',
                         'nbbugs', 'page', 'order', 'blocker', 'critical',
                         'major', 'normal', 'minor', 'trivial', 'title', 'text',
                         'withtitle', 'withtext', 'title', 'text', 'tag');
            foreach ($conf as $key => $value)
            {
                if (!in_array($key, $ars) || !is_scalar($value))
                    exit('Error.');
                elseif (in_array($key, array('version', 'milestone')))
                {
                    if (!$this->project_versions->versionExist($this->id, $value))
                        if (!empty($value))
                            exit('Error.');
                }
                elseif (!in_array($key, array('tag', 'version', 'milestone', 'title', 'text')) && $key != 'order')
                {
                    if (!preg_match('/^[0-9]+$/D', $value))
                        exit ('Error.');
                }
                elseif ($key == 'order')
                {
                    $exp = explode(':', $value);
                    if (!in_array($exp[0], array('id', 'name', 'priority', 'status', 'version')))
                        exit('Error.');

                    if (!in_array($exp[1], array('asc', 'desc')))
                        exit('Error.');
                }
            }

            $bugs = $this->project_bugs->getBugsWithFilter($this->id, $filterparam);
            $totalbugs = count($bugs);

            if(!$page)
            {
                $start = 0;
                $page = 0;
            }
            else
                $start = ($page-1) * $max;

            $bugs = $this->project_bugs->getBugsWithFilter($this->id, $filterparam, '*',
                                                           $ordersql.'LIMIT '.$start.','.$max);

            // Links keep the other parameters
            $query = $_GET;
            unset($query['page']);
            $construct['linkstr'] = (count($query) > 0) ? '&amp;'.htmlspecialchars(http_build_query($query)) : '';
            $query_noorder = $query;
            unset($query_noorder['order']);
            $linkstr = (count($query_noorder) > 0) ? '&amp;'.htmlspecialchars(http_build_query($query_noorder)) : '';

            $pagination = generate_pagination($totalbugs, $max, $page, 'project/'.$this->dbname.'/bugs/?page=', $construct['linkstr'], TRUE);
            $write = $pagination[1]['write'];
            $total = $pagination[1]['total'];
            $construct['pagination']['links'] = $pagination[0];
            $construct['pagination']['infos'] = i18n('%(start)d → %(max)d of %(total)d',
                                                     array('start' => $write,
                                                           'max'   => $total,
                                                           'total' => $totalbugs));
            $construct['linkstr'] = $linkstr;

            $construct['versions'] = $this->project_versions->getVersions($this->id);
            usort($construct['versions'], 'invertedvsort');

            // Open and closed tickets with the same filters
            $open_status = array('unconfirmed', 'confirmed', 'working', 'needinformations', 'needcontributors', 'needtests');
            $closed_status = array('rejected', 'resolved');

            $nostatus = $filterparam;
            unset($nostatus['status']);
            $count_open = $this->project_bugs->getBugsWithFilter($this->id, array_merge($nostatus, array('status' => $open_status)), 'COUNT(id)');
            $count_closed = $this->project_bugs->getBugsWithFilter($this->id, array_merge($nostatus, array('status' => $closed_status)), 'COUNT(id)');
            $construct['count_open'] = (int)$count_open[0]['COUNT(id)'];
            $construct['count_closed'] = (int)$count_closed[0]['COUNT(id)'];

            $current_status = (isset($filterparam['status']) && is_array($filterparam['status'])) ? array_unique($filterparam['status']) : array();
            sort($current_status);
            $sorted_open = $open_status;
            sort($sorted_open);
            if ($current_status == $sorted_open)
                $construct['state'] = 'open';
            elseif ($current_status == $closed_status)
                $construct['state'] = 'closed';
            else
                $construct['state'] = FALSE;

            $state_query = $_GET;
            foreach (array('page', 'status', 'active', 'closed', 'unconfirmed', 'waiting') as $key)
                unset($state_query[$key]);
            if (isset($state_query['fancyitems']))
            {
                $open_query = array_merge($state_query, array('status' => array('active', 'waiting', 'unconfirmed')));
                $closed_query = array_merge($state_query, array('status' => array('closed')));
            }
            else
            {
                if (!isset($state_query['nbbugs']))
                    $state_query['nbbugs'] = 30;
                $open_query = array_merge($state_query, array('active' => 1, 'waiting' => 1, 'unconfirmed' => 1));
                $closed_query = array_merge($state_query, array('closed' => 1));
            }
            $construct['open_url'] = 'project/'.$this->dbname.'/bugs/?'.htmlspecialchars(http_build_query($open_query));
            $construct['closed_url'] = 'project/'.$this->dbname.'/bugs/?'.htmlspecialchars(http_build_query($closed_query));

            // What the filters show as selected
            $sel = array('status' => array(), 'priority' => array(), 'type' => array(),
                         'version' => array(), 'assign' => array(), 'keywords' => '', 'tag' => '');
            if (isset($_GET['fancyitems']))
            {
                foreach (array('status', 'priority', 'type', 'version', 'assign') as $key)
                    if (isset($_GET[$key]) && is_array($_GET[$key]))
                        $sel[$key] = array_map('strval', $_GET[$key]);
                if (isset($_GET['keywords']) && is_string($_GET['keywords']))
                    $sel['keywords'] = $_GET['keywords'];
            }
            else
            {
                foreach (array('active', 'closed', 'waiting', 'unconfirmed') as $key)
                    if (isset($conf[$key]))
                        $sel['status'][] = $key;
                foreach (array_keys($this->priority) as $key)
                    if (isset($conf[$key]))
                        $sel['priority'][] = $key;
                if (isset($conf['onlybug']))
                    $sel['type'][] = 'bugreport';
                if (isset($conf['onlyfeaturerequest']))
                    $sel['type'][] = 'featurerequest';
                if (isset($conf['withversion'], $conf['version']))
                    $sel['version'][] = 'version:'.$conf['version'];
                if (isset($conf['withmilestone'], $conf['milestone']))
                    $sel['version'][] = 'milestone:'.$conf['milestone'];
                if (isset($conf['notassign']))
                    $sel['assign'][] = '0';
                if (isset($conf['assignedtome']) && isset($_SESSION['id']))
                    $sel['assign'][] = (string)$_SESSION['id'];
                if (isset($conf['assignedto'], $conf['assignedusers']))
                    $sel['assign'][] = (string)$conf['assignedusers'];
                if (isset($conf['withtitle'], $conf['title']))
                    $sel['keywords'] = $conf['title'];
            }
            if (isset($_GET['tag']) && is_string($_GET['tag']))
                $sel['tag'] = $_GET['tag'];
            $construct['sel'] = $sel;
            $construct['has_filters'] = (count($sel['priority']) + count($sel['type']) + count($sel['version']) +
                                         count($sel['assign']) + strlen($sel['keywords']) + strlen($sel['tag'])) > 0;

            $overall_tickets = $this->project_bugs->countReports($this->id);
            if ($overall_tickets == $totalbugs)
                $construct['countinginfos'] = i18n('Showing %(count)d tickets', array(
                                                   'count' => $totalbugs));
            else
                $construct['countinginfos'] = i18n('Showing %(count)d tickets on %(total)d', array(
                                                   'count' => $totalbugs,
                                                   'total' => $overall_tickets));

            $construct['bugs'] = array();
            foreach ($bugs as $bug)
            {
                if (!empty($bug['unregistered_nick']))
                    $author = htmlspecialchars($bug['unregistered_nick']);
                else
                    $author = show_user_infos($bug['registered_id'], $this->ct_db, $this->lang, 'nickname');

                $answers = $this->ct_db->select('projects_bugs_answers', array('bugid' => $bug['id']), 'COUNT(id)');

                $construct['bugs'][] = array('id'               => $bug['id_projectunique'],
                                             'type'             => $bug['type'],
                                             'has_attachements' => $this->project_bugs->bugHasAttachement($bug['id']),
                                             'status'           => $bug['status'],
                                             'priority'         => $bug['priority'],
                                             'version'          => htmlspecialchars($bug['version']),
                                             'milestone'        => htmlspecialchars($bug['milestone']),
                                             'name'             => htmlspecialchars($bug['name']),
                                             'tags'             => $bug['tags'],
                                             'author'           => $author,
                                             'date'             => i18nDate($bug['datetime'], $this->lang, TRUE),
                                             'answers'          => (int)$answers[0]['COUNT(id)'],
                                             'assignee'         => (!empty($bug['assignedid'])) ? show_user_infos($bug['assignedid'], $this->ct_db, $this->lang, 'mini') : '');
            }

            $construct['orderby'] = $orderby;
            $construct['order'] = (isset($_GET['order']) && is_string($_GET['order'])) ? $_GET['order'] : 'id:desc';
            $construct['filter'] = $conf;

            $prjadmins = getClass('project.admins', $this->ct_db);
            $admins = $prjadmins->getAdmins($this->id, 'project');
            array_push($admins, array('userid' => $this->userid));

            $adms = array();
            foreach ($admins as $item)
            {
                $user = getUser($item['userid'], $this->ct_db);
                $adms[$item['userid']] = htmlspecialchars($user->getNickname());
            }
            $construct['adminslist'] = $adms;
            $construct['is_logged'] = $this->ct_session->isLogged();

            // Pre-selected filters
            $construct['presets'] = array(
                array(i18n('All opened reports'), '?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1'),
                array(i18n('Most recents reports'), '?order=id:desc'),
                array(i18n('Opened bugs only'), '?nbbugs=30&amp;onlybug=1&amp;active=1&amp;waiting=1&amp;unconfirmed=1'),
                array(i18n('Opened feature requests only'), '?nbbugs=30&amp;onlyfeaturerequest=1&amp;active=1&amp;waiting=1&amp;unconfirmed=1'),
                array(i18n('Opened important (blocker, critical or major) reports'), '?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1&amp;blocker=1&amp;critical=1&amp;major=1'),
                array(i18n('Opened and unassigned reports'), '?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1&amp;notassign=1'),
                array(i18n('Opened reports without milestone'), '?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1&amp;withmilestone=1&amp;milestone='),
                array(i18n('Opened reports without version'), '?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1&amp;withversion=1&amp;version='),
                array(i18n('Closed reports (by status)'), '?order=status:asc&amp;nbbugs=30&amp;closed=1'));
            if ($this->ct_session->isLogged())
                array_splice($construct['presets'], 2, 0, array(
                    array(i18n('Opened reports assigned to me'), '?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1&amp;assignedtome=1')));
        }
        else
            $this->error->displayError(i18n('Wrong request.'), 0);

        return $construct;
    }
}
?>
