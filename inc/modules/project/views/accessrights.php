<?php
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2010 CodingTeam (See AUTHORS and THANKS for details)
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

        if (!mb_ereg("^[0-9a-z_-]+$", $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->userid = $this->project->getUserid();
        $this->scm = $this->project->getSCM();
        $this->features = $this->project->getFeatures();

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'accessrights');

        // Only project leaders can see that
        if (!is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'project'))
            $this->error->displayError(i18n('Insufficient granted powers.'), 0);

        // Meta tags
        $this->metatags = array('title' => i18n('Access rights - %(name)s', 
                                                array('name' => $this->name)),
                                'javascript' => 'public/projectadmins.js');

        $user = getUser($this->userid, $this->ct_db);
        $this->username = htmlspecialchars($user->getNickname());

        $this->project_admins = getClass('project.admins', $this->ct_db);

        // Select view
        if (isset($_GET['edit']))
        {
            $u_admin = $this->ct_db->cleanentry($_GET['edit'], TRUE);

            // Get exadmin
            if (!mb_ereg("^[0-9A-Za-z_-]+$", $u_admin))
                exit('Error.');

            // Check if admin exists
            $admins = $this->project_admins->getAdmins($this->id, 'project');
            $exists = FALSE;

            list($no, $bpowers) = $this->project_admins->getAvailablePowers();

            foreach ($admins as $admin)
            {
                $onenewadmin = getUser($admin['userid'], $this->ct_db);
                $nick = $onenewadmin->getNickname();

                if ($nick == $u_admin)
                {
                    $exists = TRUE;                    

                    $this->adminid = $admin['userid'];

                    $this->powers = explode('_', $admin['powers']);
                    if (!(count($this->powers) > 0 && $this->powers[0] != ''))
                        $this->powers = $bpowers[$admin['role']];
                }
            }

            if (!$exists)
                exit('Error.');

            $this->edit = $u_admin;
        }
        else
            $this->edit = FALSE;
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'version'))
            {
                if (isset($_POST['edit-admin']) && $this->edit)
                {
                    $role = $this->ct_db->cleanentry($_POST['role'], TRUE);

                    if (!in_array($role, array('projectleader', 'graphicdesigner', 'developer', 'translater', 'packager', 'contributer')))
                        exit('Error.');

                    $available_powers = array('project', 'commit', 'version',
                    'download', 'bug', 'translate', 'translate-reset', 'news',
                    'forum', 'chatroom', 'screenshot');
                    $granted_powers = array();

                    foreach ($available_powers as $power)
                    {
                        if (isset($_POST[$power]))
                            if (in_array($power, array('bug', 'news', 'forum')))
                            {
                                if (in_array($_POST[$power], array('full', 'basic')))
                                    array_push($granted_powers, $power.'-'.$_POST[$power]);
                                else
                                    exit('Error.');
                            }
                            else
                                array_push($granted_powers, $power);
                    }

                    $powers = implode('_', $granted_powers);

                    if (!$this->form_error)
                    {
                        $this->project_admins->addAdmin($this->id, $this->adminid, $role, $powers);

                        $scmadmin = getClass('project.scmadmin', array($this->scm, $this->dbname));
                        if ($scmadmin)
                        {
                            if (in_array('commit', $granted_powers))
                            {
                                $u = getUser($this->adminid, $this->ct_db);
                                $apache_password = $u->getApache_password();

                                $scmadmin->deleteUser($this->edit);
                                $scmadmin->addUser($this->edit, $apache_password);
                            }
                            else
                                $scmadmin->deleteUser($this->edit);
                        }

                        Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/accessrights');
                    }
                }
                elseif (isset($_POST['delete-admin']))
                {
                    $admin = $this->ct_db->cleanentry($_POST['delete-admin'], TRUE);

                    // Get exadmin
                    if (!mb_ereg("^[0-9A-Za-z_-]+$", $admin))
                        exit('Error.');

                    $exadmin = getUser($admin, $this->ct_db, 'nickname');
                    $userid = $exadmin->getId();

                    $project_admins = getClass('project.admins', $this->ct_db);

                    // Remove administrator rights
                    $project_admins->removeAdmin($this->id, $userid);

                    $scmadmin = getClass('project.scmadmin', array($this->scm, $this->dbname));
                    if ($scmadmin)
                        $scmadmin->deleteUser($exadmin->getNickname());
                }
                elseif (isset($_POST['nickname']) && isset($_POST['role']))
                {
                    $projectid = $this->id;
                    $usernick = $this->ct_db->cleanentry($_POST['nickname'], TRUE);
                    $role = $this->ct_db->cleanentry($_POST['role'], TRUE);

                    if (!in_array($role, array('projectleader', 'graphicdesigner', 'developer', 'translater', 'packager', 'contributer')))
                        exit('Error.');

                    $newadmin = getUser($usernick, $this->ct_db, 'nickname');
                    if (!$newadmin)
                        $this->form_error = i18n('This member was not found!');
                    else
                    {
                        $userid = $newadmin->getId();
                        if ($userid == $this->userid)
                            $this->form_error = i18n('You cannot add the project initiator as administrator!');
                    }

                    $available_powers = array('project', 'commit', 'version',
                    'download', 'bug', 'translate', 'translate-reset', 'news',
                    'forum', 'chatroom', 'screenshot');
                    $granted_powers = array();

                    foreach ($available_powers as $power)
                    {
                        if (isset($_POST[$power]))
                            if (in_array($power, array('bug', 'news', 'forum')))
                            {
                                if (in_array($_POST[$power], array('full', 'basic')))
                                    array_push($granted_powers, $power.'-'.$_POST[$power]);
                                else
                                    exit('Error.');
                            }
                            else
                                array_push($granted_powers, $power);
                    }

                    $powers = implode('_', $granted_powers);

                    if (!$this->form_error)
                    {
                        $apache_password = $newadmin->getApache_password();
                        $this->project_admins->addAdmin($projectid, $newadmin->getId(), $role, $powers);

                        if (in_array('commit', $granted_powers))
                        {
                            $scmadmin = getClass('project.scmadmin', array($this->scm, $this->dbname));
                            if ($scmadmin)
                            {
                                $scmadmin->deleteUser($newadmin->getNickname());
                                $scmadmin->addUser($newadmin->getNickname(), $apache_password);
                            }
                        }
                    }
                }
            }
    }

    function constructView()
    {
        $construct = array();

        $access = array(
                  'project'         => i18n('Edit/delete the project'),
                  'commit'          => i18n('Code commits'),
                  'version'         => i18n('Add/edit/delete a version'),
                  'download'        => i18n('Add/edit/delete a download'),
                  'bug-full'        => i18n('Edit/delete a bug report'),
                  'bug-basic'       => i18n('Edit a bug report'),
                  'translate'       => i18n('Import/export translation files'),
                  'translate-reset' => i18n('Delete all translated files'),
                  'news-full'       => i18n('Add/edit/delete a news'),
                  'news-basic'      => i18n('Add/edit a news'),
                  'forum-full'      => i18n('Edit/close/delete a topic'),
                  'forum-basic'     => i18n('Edit a topic'),
                  'chatroom'        => i18n('Add/delete a chatroom'),
                  'screenshot'      => i18n('Add/delete a screenshot')
        );

        if ($this->edit)
        {
            $construct['__tpl__'] = 'accessrights-edit.tpl';

            $construct['nick'] = htmlspecialchars($this->edit);

            $working = array('projectleader'   => i18n('Project leader'),
                             'graphicdesigner' => i18n('Graphic designer'),
                             'developer'       => i18n('Developer'),
                             'translater'      => i18n('Translater'),
                             'packager'        => i18n('Packager'),
                             'contributer'     => i18n('Contributer'));

            $construct['working'] = $working;

            $construct['_access'] = $access;
            $construct['_powers'] = $this->powers;
        }
        else
        {
            $construct['__tpl__'] = 'accessrights.tpl';

            $construct['_dbname'] = $this->dbname;
            $construct['_username'] = $this->username;

            $construct['_access'] = $access;

            if ($this->isprivate)
                $construct['_state'] = i18n('private');
            else
                $construct['_state'] = i18n('public');

            list($powers, $bpowers) = $this->project_admins->getAvailablePowers();

            $admins = $this->project_admins->getAdmins($this->id, 'project');
            $construct['admin_css'] = ((sizeof($admins) > 0) ? 'border_bottom_dotted' : '');

            $working = array('projectleader'   => i18n('Project leader'),
                             'graphicdesigner' => i18n('Graphic designer'),
                             'developer'       => i18n('Developer'),
                             'translater'      => i18n('Translater'),
                             'packager'        => i18n('Packager'),
                             'contributer'     => i18n('Contributer'));

            $construct['working'] = $working;
            $construct['admins'] = array();
            $i = 1;
            foreach ($admins as $admin)
            {
                $onenewadmin = getUser($admin['userid'], $this->ct_db);
                $nick = htmlspecialchars($onenewadmin->getNickname());

                $apowers = explode('_', $admin['powers']);
                if (!(count($apowers) > 0 && $apowers[0] != ''))
                    $apowers = $bpowers[$admin['role']];

                $str = '';
                foreach ($apowers as $pw)
                    $str .= '<img src="public/images/accessrights/'.$pw.'.png"'.
                            ' class="powersbuttons" alt="'.$pw.'" title="'.
                            $access[$pw].'"/>';

                array_push($construct['admins'],
                            array('nick' => $nick,
                                  'pws'  => $str,
                                  'role' => $working[$admin['role']]));
                $i++;
            }

            function adminssort($a, $b)
            {
                if (strtoupper($a['nick']) == strtoupper($b['nick']))
                    return 0;

                return (strtoupper($a['nick']) < strtoupper($b['nick'])) ? -1 : 1;
            }
            usort($construct['admins'], 'adminssort');
        }

        return $construct;
    }
}
?>