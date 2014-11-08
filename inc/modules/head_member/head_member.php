<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2012 Erwan Briand <erwan@codingteam.net>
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

class head_member {
    private $ct_session, $ct_db, $page;

    function __construct($ct_session, $ct_db, $page)
    {
        $this->ct_session = $ct_session;
        $this->ct_db = $ct_db;
        $this->page = $page;

        $this->config = getClass('config', $this->ct_db);
    }

    function treatForms()
    {
        if (isset($_SERVER['HTTP_REFERER']))
            $server_referer = $_SERVER['HTTP_REFERER'];
        else
            $server_referer = 'index';

        // SQL authentification method (default)
        if (CT_AUTHENTIFICATION_METHOD == 'sql')
        {
            if (isset($_POST['login_nickname']) && isset($_POST['login_password']))
            {
                if (!is_scalar($_POST['login_nickname']) &&
                    !is_scalar($_POST['login_password']))
                    exit('Error.');
        
                if (!$this->ct_session->isLogged())
                {
                    if(!empty($_POST['auto']))
                        $auto = 0;
                    else
                        $auto = 1;

                    $nick = $this->ct_db->cleanentry($_POST['login_nickname'], TRUE);
                    $pass = $this->ct_db->cleanentry($_POST['login_password'], TRUE);

                    // Clean POST values
                    unset($_POST['login_nickname'],
                          $_POST['login_password'],
                          $_POST['auto']);

                    $this->ct_session->login($nick, $pass, $auto,
                                             $server_referer);
                }
            }
        }
        // XMPP authentification method
        elseif (CT_AUTHENTIFICATION_METHOD == 'xmpp')
        {
            if (isset($_POST['login_jabberid']))
            {
                if (!is_scalar($_POST['login_jabberid']))
                    exit('Error.');

                if (!$this->ct_session->isLogged())
                {
                    if(!empty($_POST['auto']))
                        $auto = 0;
                    else
                        $auto = 1;

                    $jid = $this->ct_db->cleanentry($_POST['login_jabberid'], TRUE);

                    // Clean POST values
                    unset($_POST['login_jabberid'],
                          $_POST['auto']);

                    $this->ct_session->login($jid, $auto, $server_referer);
                }
            }
        }
    }

    function getPageContent()
    {
        if (!$this->ct_session->isLogged($this->ct_db))
        {
            echo '
            <div id="loginform">
              <form action="'.getURLbyTags($this->page).'" method="post">';

            if (CT_AUTHENTIFICATION_METHOD == 'sql')
                echo '
                  <input type="text" size="15" maxlength="255" name="login_nickname" tabindex="1" style="background-image: url(\'public/images/icons/user-profile.png\');" />
                  <input type="password" size="15" maxlength="255" name="login_password" tabindex="2" style="background-image: url(\'public/images/icons/license.png\');" />
                  <div class="checkbox"><input type="checkbox" name="auto" checked="checked" tabindex="3" /><label>'.i18n('Automatic').'</label></div>';
            elseif (CT_AUTHENTIFICATION_METHOD == 'xmpp')
                echo '
                  <input type="text" size="15" maxlength="255" name="login_jabberid" tabindex="1" style="background-image: url(\'public/images/icons/xmpp.png\');" />
                  <div class="checkbox"><input type="checkbox" name="auto" checked="checked" tabindex="3" /><label>'.i18n('Automatic').'</label></div>';

            echo '
                <input class="submit" type="submit" value="'.i18n('Log in').'" />
              </form>
            </div>

            <div id="userlinks">
              <ul class="login">
                  <a href="users/register">
                    <img src="public/images/icons/user-register_24.png" alt="register" /><span class="title">'.i18n('Register a new account').'</span></a>
                  <a href="users/password">
                    <img src="public/images/icons/user-passwordretrieve_24.png" alt="password retrieve" /><span class="title">'.i18n('Retrieve your password').'</span></a>
              </ul>
            </div>
            ';
        }
        else
        {
            $user = getUser($_SESSION['id'], $this->ct_db);
            $nickname = htmlspecialchars($user->getNickname());
            $avatar = htmlspecialchars($user->getAvatar());
            $jid = md5(htmlspecialchars($user->getJid()));

            $omnipresence = $this->config->get('jabber', 'omnipresence-url');
            
            $file = 'public/upload/avatars/'.$nickname;
            $none = 'public/images/icons/user-avatar_128.png';
        
            if ($avatar == '!jabber!')
                $logourl = $omnipresence.'avatar.php?hash='.$jid.
                           '&amp;default='.CT_BASEURL.$none;
            elseif ($avatar == '!no!')
                $logourl = $none;
            elseif (file_exists(CT_BASEDIR.'/'.$file))
                $logourl = 'users/avatar/'.$nickname;

            if ($user->getUnread_messages() > 0)
                $mess = TRUE;
            else
                $mess = FALSE;

            // Get unread messages number
            $unread = $user->getUnread_messages();

            // Ask if there are any new activity on projects
            if (!empty($user->getDashboard_lastelement()))
            {
                $last_element = $user->getDashboard_lastelement();
                $last_datetime = explode('/', $last_element)[0];
                $last_hash = explode('/', $last_element)[1];

                $current_datetime = date('Y-m-d');
                $days = (int)floor((strtotime($current_datetime) - strtotime($last_datetime))/86400);

                if ($days == 0)
                    $days ++;

                // Get the timelines for the users' projects
                $classadm = getClass('project.admins', $this->ct_db);
                $classprj = getClass('projects.projects', $this->ct_db);
                $project_timeline = getClass('project.timeline', $this->ct_db);

                $f = array('download', 'bugs', 'bugs-updates', 'news', 'doc',
                           'code', 'forum', 'forum-answers', 'i18n');

                $prjids = array();
                foreach (array('projects', 'projects_admins') as $type)
                {
                    $projects = $classadm->getAdmins($user->getId(),
                                                     'user', $type);

                    if (count($projects) > 0)
                        foreach ($projects as $project)
                        {
                            if (isset($project['projectid']))
                                $id = $project['projectid'];
                            else
                                $id = $project['id'];

                            $classprj->load($id);

                            if ($classprj->getValidity())
                                array_push($prjids, $classprj->getId());

                            $classprj->unload();
                        }
                }
                $timeline = $project_timeline->getTimeline($prjids, $f,
                                                           $current_datetime,
                                                           $days);

                krsort($timeline);
                $item_number = 0;

                foreach ($timeline as $date)
                {
                    $date_entries = $timeline[$date[0]];
                    krsort($date_entries[1], SORT_NUMERIC);

                    foreach ($date_entries[1] as $timestamp_entries)
                    {
                        foreach ($timestamp_entries as $item)
                        {
                            // Test if this item is the last seen item
                            $element = $date[0].'/'.md5(implode(':', $item));

                            if ($element == $last_element)
                                break 3;

                            if ($item['author'] != $nickname)
                                $item_number ++;
                        }
                    }
                }

                $activities = $item_number;
            }
            else
                $activities = 0;

            echo '
            <div id="userlinks">
              <a href="users/messages">
                <img src="public/images/icons/mail_24.png" alt="messages" />'.
                (($unread > 0) ? '<span>'.$unread.'</span>' : '').'
                <span class="title">'.i18n('Messages').'</span></a>

              <a href="dashboard">
                <img src="public/images/icons/dashboard_24.png" alt="dashboard" />'.
                (($activities > 0) ? '<span>'.$activities.'</span>' : '').'
                <span class="title">'.i18n('Dashboard').'</span></a>
            </div>
            
            <div id="user">
              <img src="'.$logourl.'" alt="avatar" /><a href="dashboard">'.
                 map_str($nickname, 16).'</a>

              <ul>
                  <li><a href="users/show/'.$nickname.'">
                    <img src="public/images/icons/user-profile.png" alt="profile" /><span>'.i18n('User profile').'</span></a></li>
                  <li><a href="users/briefcase">
                    <img src="public/images/icons/user-briefcase.png" alt="briefcase" /><span>'.i18n('Briefcase').'</span></a></li>
                  <li><a href="users/register/'.$nickname.'">
                    <img src="public/images/icons/user-profileedit.png" alt="edit" /><span>'.i18n('Edit profile').'</span></a></li>
                  <li><a href="projects/add">
                    <img src="public/images/icons/user-projectadd.png" alt="add" /><span>'.i18n('Add a project').'</span></a></li>
                  <li><a href="teams/create">
                    <img src="public/images/icons/user-teamcreate.png" alt="create" /><span>'.i18n('Create a team').'</span></a></li>
                  <li><a href="users/logout">
                    <img src="public/images/icons/user-logout.png" alt="logout" /><span>'.i18n('Log out').'</span></a></li>
              </ul>
            </div>';

        }
    }
}
?>