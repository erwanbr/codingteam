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

class head_member {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $config;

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
        // Go back to the previous page after login, only if it is a page of
        // this forge (no redirection to another site)
        if (isset($_SERVER['HTTP_REFERER']) &&
            mb_substr($_SERVER['HTTP_REFERER'], 0, mb_strlen(CT_BASEURL)) == CT_BASEURL)
            $server_referer = $_SERVER['HTTP_REFERER'];
        else
            $server_referer = CT_BASEURL.'index';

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
                  <input type="text" size="15" maxlength="255" name="login_nickname" tabindex="1" placeholder="'.i18n('Nickname').'" aria-label="'.i18n('Nickname').'" style="background-image: url(\'public/images/icons/user-profile.png\');" />
                  <input type="password" size="15" maxlength="255" name="login_password" tabindex="2" placeholder="'.i18n('Password').'" aria-label="'.i18n('Password').'" style="background-image: url(\'public/images/icons/license.png\');" />
                  <div class="checkbox"><input type="checkbox" name="auto" checked="checked" tabindex="3" /><label>'.i18n('Automatic').'</label></div>';
            elseif (CT_AUTHENTIFICATION_METHOD == 'xmpp')
                echo '
                  <input type="text" size="15" maxlength="255" name="login_jabberid" tabindex="1" placeholder="'.rtrim(i18n('Jabber ID:'), ' :').'" aria-label="'.rtrim(i18n('Jabber ID:'), ' :').'" style="background-image: url(\'public/images/icons/xmpp.png\');" />
                  <div class="checkbox"><input type="checkbox" name="auto" checked="checked" tabindex="3" /><label>'.i18n('Automatic').'</label></div>';

            echo '
                <input class="submit" type="submit" value="'.i18n('Log in').'" />
              </form>
            </div>

            <div id="userlinks">
              <ul class="login">
                  <a href="users/register" title="'.i18n('Register a new account').'">
                    <img src="public/images/icons/user-register_24.png" alt="register" /><span class="title">'.i18n('Register a new account').'</span></a>
                  <a href="users/password" title="'.i18n('Retrieve your password').'">
                    <img src="public/images/icons/user-passwordretrieve_24.png" alt="password retrieve" /><span class="title">'.i18n('Retrieve your password').'</span></a>
              </ul>
            </div>
            ';
        }
        else
        {
            $user = getUser($_SESSION['id'], $this->ct_db);
            $firstname =htmlspecialchars($user->getName());
            $lastname = htmlspecialchars($user->getSurname());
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
            else
                $logourl = $none;

            if ($user->getUnread_messages() > 0)
                $mess = TRUE;
            else
                $mess = FALSE;

            // Get unread messages number
            $unread = $user->getUnread_messages();

            // Ask if there are any new activity on projects
            $activities = count_new_dashboard_elements($this->ct_db,
                                                       $user->getId(),
                                                       $nickname,
                                                       $user->getDashboard_lastelement());

            echo '
            <ul class="userbox">

              <li class="useractions last"><a href="users/logout"><i class="fas fa-sign-out-alt"></i></a></li>

              <li class="useractions"><a href="users/briefcase"><i class="fas fa-briefcase"></i></a></li>

              <li class="useractions">
                <a href="users/messages">
                  <div id="up_mess_elem">'.(($unread > 0) ? '<span>'.$unread.'</span>' : '').'
                  </div><i class="fas fa-envelope"></i></a></li>

              <li class="useractions">
                <a href="dashboard">
                  <div id="up_dash_elem">'.(($activities > 0) ? '<span>'.$activities.'</span>' : '').'
                  </div><i class="fas fa-newspaper"></i></a></li>

              <li class="user">
                <img src="'.$logourl.'" alt="avatar" />
                <strong>'.$firstname.' '.$lastname.'</strong><br />
                <a href="users/show/'.$nickname.'">@'.$nickname.'</a><br />
              </li>

            </ul>

            <script type="text/javascript">

initial_title = document.title;

function sendNotification(title, text)
{
  /*
  #TODO: develop this function.

  if ((\'Notification\' in window))
  {
    if (Notification.permission !== \'denied\')
      Notification.requestPermission(function (permission) {
        if(!(\'permission\' in Notification)) {
          Notification.permission = permission;
        }
      });

    if (Notification.permission === \'granted\')
      var notification = new Notification(title,
        {icon: \'public/images/logos/ct_cube.png\',
         body: text});
  }
  */
}


function update_informations()
{
  xmlhttp = new XMLHttpRequest();
  xmlhttp.open(\'GET\', \'api/users/messages\', false);
  xmlhttp.send();
  xmlDoc = xmlhttp.responseXML;

  messages  = Number(xmlDoc.getElementsByTagName(\'unreadmessages\')[0].innerHTML);
  dashboard = Number(xmlDoc.getElementsByTagName(\'unreaddashboard\')[0].innerHTML);

  return [messages, dashboard];
}

window.setInterval(function interval_user()
{
  data = update_informations();
  messages = data[0];
  dashboard = data[1];

  sp1 = document.getElementById(\'up_mess_elem\');
  sp2 = document.getElementById(\'up_dash_elem\');

  if (messages > 0)
    sp1.innerHTML = \'<span>\' + messages + \'</span>\';
  else
    sp1.innerHTML = \'\';

  if (dashboard > 0)
    sp2.innerHTML = \'<span>\' + dashboard + \'</span>\';
  else
    sp2.innerHTML = \'\';

  if (dashboard > 0 || messages > 0)
  {
    document.title = \'(\' + (dashboard + messages) + \') \' + initial_title;

    sendNotification(\''.i18n('%(total)s new activities!', array('total' => '\'+(dashboard + messages)+\'')).'\',
                     \''.i18n('You should take a look at your account.').'\');

  }
  else
    document.title = initial_title;

}, 60000);

data = update_informations();
messages = data[0];
dashboard = data[1];

  if (dashboard > 0 || messages > 0)
    document.title = \'(\' + (dashboard + messages) + \') \' + initial_title;
  else
    document.title = initial_title;
            </script>';

        }
    }
}
?>
