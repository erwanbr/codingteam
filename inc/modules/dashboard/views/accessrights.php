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
    public $adminid,
           $adminrole,
           $ct_db,
           $ct_session,
           $cuser,
           $dbname,
           $downloads,
           $edit,
           $features,
           $form_error,
           $id,
           $isprivate,
           $isvalid,
           $logo,
           $name,
           $popularity,
           $position,
           $powers,
           $project,
           $project_admins,
           $scm,
           $tags,
           $userid;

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

        // Security
        if (!$this->ct_session->isLogged())
            $this->error->displayError(i18n('Please log-in…'), 0);

        $this->cuser = getUser($_SESSION['id'], $this->ct_db);

        // Project
        if (!isset($this->page[3]) || !preg_match('/^[0-9a-z_-]+$/D', $this->page[3]))
            exit('Error.');

        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[3], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0, '404 Not Found');

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->userid = $this->project->getUserid();
        $this->features = $this->project->getFeatures();
        $this->logo = $this->project->getLogo();
        $this->downloads = $this->project->getDownloads();
        $this->popularity = $this->project->getPopularity();
        $this->position = $this->project->getPopularityPosition();
        $this->tags = htmlspecialchars($this->project->getTags());
        $this->scm = $this->project->getSCM();

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'dashboard');

        // Only authorized project admins can see that
        if (!is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'accessright') &&
            !is_level($_SESSION['id'], 'administrator', $this->ct_db))
            $this->error->displayError(i18n('Insufficient granted powers.'), 0);

        // Meta tags
        $this->metatags = array('title'      => i18n('Edit a project - Dashboard'),
                                'javascript' => 'public/projectadmins.js');

        $this->project_admins = getClass('project.admins', $this->ct_db);

        // Select view
        if (isset($_GET['edit']))
        {
            $u_admin = $this->ct_db->cleanentry($_GET['edit'], TRUE);

            // Get exadmin
            if (!preg_match('/^[0-9A-Za-z_-]+$/D', $u_admin))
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
                    $this->adminrole = $admin['role'];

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
                is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'accessright'))
            {
                if (isset($_POST['edit-admin']) && $this->edit)
                {
                    $roles = array('projectleader', 'graphicdesigner', 'developer',
                                   'translater', 'packager', 'contributer');

                    $role_alp = $this->ct_db->cleanentry($_POST['role'], TRUE);
                    $role_bis = $this->ct_db->cleanentry($_POST['role_bis'], TRUE);

                    if (in_array($role_alp, $roles))
                        $role = $role_alp;
                    elseif (!in_array($role_alp, $roles) && in_array($role_bis, $roles))
                        $role = $role_bis;
                    else
                        exit('Error.');

                    $available_powers = array('project', 'commit', 'version',
                    'download', 'bug', 'translate', 'translate-reset', 'news',
                    'forum', 'screenshot', 'accessright', 'feature', 'briefcase');
                    $granted_powers = array();

                    foreach ($available_powers as $power)
                    {
                        if (isset($_POST[$power]))
                            if (in_array($power, array('bug', 'news', 'forum')))
                            {
                                // "none" withdraws the power
                                if (in_array($_POST[$power], array('full', 'basic')))
                                    array_push($granted_powers, $power.'-'.$_POST[$power]);
                                elseif ($_POST[$power] != 'none')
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

                        Header('Location: '.CT_BASEURL.'dashboard/accessrights/'.$this->dbname.'');
                    }
                }
                elseif (isset($_POST['delete-admin']))
                {
                    $admin = $this->ct_db->cleanentry($_POST['delete-admin'], TRUE);

                    // Get exadmin
                    if (!preg_match('/^[0-9A-Za-z_-]+$/D', $admin))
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

                    if (!in_array($role, array('projectleader', 'graphicdesigner',
                                               'developer', 'translater', 'packager',
                                               'contributer')))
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
                    'forum', 'screenshot', 'accessright', 'feature', 'briefcase');
                    $granted_powers = array();

                    foreach ($available_powers as $power)
                    {
                        if (isset($_POST[$power]))
                            if (in_array($power, array('bug', 'news', 'forum')))
                            {
                                // "none" withdraws the power
                                if (in_array($_POST[$power], array('full', 'basic')))
                                    array_push($granted_powers, $power.'-'.$_POST[$power]);
                                elseif ($_POST[$power] != 'none')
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
        $construct['__tpl__'] = 'accessrights.tpl';

        $construct['nick'] = htmlspecialchars($this->cuser->getNickname());
        $construct['prjname'] = $this->name;
        $construct['_dbname'] = $this->dbname;
        $construct['dbname'] = $this->dbname;
        $construct['form_error'] = $this->form_error;
        $construct['is_private'] = (bool)$this->isprivate;

        $initiator = getUser($this->userid, $this->ct_db);
        $construct['_username'] = htmlspecialchars($initiator->getNickname());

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
                  'screenshot'      => i18n('Add/delete a screenshot'),
                  'accessright'     => i18n('Add/edit/delete access rights'),
                  'feature'         => i18n('Enable/disable features'),
                  'briefcase'       => i18n('Add/delete a file (briefcase)'),
        );

        list($powers, $bpowers) = $this->project_admins->getAvailablePowers();

        if ($this->edit)
        {
            $construct['_view'] = 'edit';

            $construct['nick'] = htmlspecialchars($this->edit);

            $working = array('projectleader'   => i18n('Project leader'),
                             'graphicdesigner' => i18n('Graphic designer'),
                             'developer'       => i18n('Developer'),
                             'translater'      => i18n('Translater'),
                             'packager'        => i18n('Packager'),
                             'contributer'     => i18n('Contributer'));

            $construct['working'] = $working;

            $construct['_access'] = $access;

            $tmp_pwrs = array();
            foreach ($this->powers as $pwr)
                if (in_array($pwr, $powers))
                    array_push($tmp_pwrs, $pwr);
            $this->powers = $tmp_pwrs;

            $construct['_powers'] = $this->powers;

            $txt = '{';
            $arr = array();
            foreach ($powers as $power)
            {
                if (in_array($power, $this->powers))
                {
                    $txt .= "'".$power."': true, ";
                    $arr[$power] = TRUE;
                }
                else
                {
                    $txt .= "'".$power."': false, ";
                    $arr[$power] = FALSE;
                }
            }
            $txt .= '}';

            $construct['_js_powers'] = $txt;
            $construct['_frm_powers'] = $arr;
            $construct['_role_bis'] = $this->adminrole;
        }
        else
        {
            $construct['_view'] = 'list';

            $construct['_access'] = $access;

            if ($this->isprivate)
                $construct['_state'] = i18n('private');
            else
                $construct['_state'] = i18n('public');

            $admins = $this->project_admins->getAdmins($this->id, 'project');
            $construct['admin_css'] = ((sizeof($admins) > 0) ? 'border_bottom_dotted' : '');

            $construct['_ctuserslist'] = array();
            $userclass = getClass('users.user', $this->ct_db);
            $userslist = $userclass->getUsersList(FALSE, '');
            foreach ($userslist[1] as $user)
                array_push($construct['_ctuserslist'], htmlspecialchars($user['nickname']));
            natsort($construct['_ctuserslist']);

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

                $arr = array();
                foreach ($powers as $pw)
                    if (in_array($pw, $apowers))
                        $arr[$pw] = TRUE;
                    else
                        $arr[$pw] = FALSE;

                array_push($construct['admins'],
                            array('nick' => $nick,
                                  'pws'  => $arr,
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