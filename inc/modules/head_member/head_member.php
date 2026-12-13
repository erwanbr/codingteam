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
            $register = $this->config->get('users', 'allow-registration');

            echo '
            <div class="hm-guest">
              <details class="hm-menu hm-login">
                <summary class="hm-btn" title="'.i18n('Log in').'"><i class="fas fa-sign-in-alt"></i><span>'.i18n('Log in').'</span></summary>
                <div class="hm-panel">
                  <form action="'.getURLbyTags($this->page).'" method="post" class="hm-form">
                    <strong class="hm-panel-title">'.i18n('Welcome back').'</strong>';

            if (CT_AUTHENTIFICATION_METHOD == 'sql')
                echo '
                    <label class="hm-field"><span>'.i18n('Nickname').'</span>
                      <input type="text" maxlength="255" name="login_nickname" autocomplete="username" required="required" data-hm-focus="1" /></label>
                    <label class="hm-field"><span>'.i18n('Password').'</span>
                      <input type="password" maxlength="255" name="login_password" autocomplete="current-password" required="required" /></label>';
            elseif (CT_AUTHENTIFICATION_METHOD == 'xmpp')
                echo '
                    <label class="hm-field"><span>'.rtrim(i18n('Jabber ID:'), ' :').'</span>
                      <input type="text" maxlength="255" name="login_jabberid" autocomplete="username" required="required" data-hm-focus="1" placeholder="you@example.org" /></label>';

            echo '
                    <div class="hm-form-row">
                      <label class="hm-check"><input type="checkbox" name="auto" checked="checked" /><span>'.i18n('Stay signed in').'</span></label>'.
                      ((CT_AUTHENTIFICATION_METHOD == 'sql') ? '<a href="users/password">'.i18n('Forgot your password?').'</a>' : '').'
                    </div>
                    <button type="submit" class="hm-submit"><i class="fas fa-sign-in-alt"></i>'.i18n('Log in').'</button>
                  </form>'.
                  (($register) ? '
                  <p class="hm-panel-foot">'.i18n('New here?').' <a href="users/register">'.i18n('Create an account').'</a></p>' : '').'
                </div>
              </details>'.
              (($register) ? '
              <a href="users/register" class="hm-btn hm-btn-primary" title="'.i18n('Create an account').'"><i class="fas fa-user-plus"></i><span>'.i18n('Create an account').'</span></a>' : '').'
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

            $fullname = trim($firstname.' '.$lastname);
            if ($fullname === '')
                $fullname = $nickname;
            $dash_title = ($activities > 1) ? i18n('Dashboard: %(nb)s new events', array('nb' => $activities))
                        : (($activities == 1) ? i18n('Dashboard: 1 new event') : i18n('Dashboard'));
            $mess_title = ($unread > 1) ? i18n('Messages: %(nb)s unread', array('nb' => $unread))
                        : (($unread == 1) ? i18n('Messages: 1 unread') : i18n('Messages'));
            $badge = function ($nb) { return ($nb > 0) ? '<span>'.(($nb > 99) ? '99+' : $nb).'</span>' : ''; };
            $item = function ($href, $icon, $label, $extra='') {
                return '<a href="'.$href.'" role="menuitem"><i class="'.$icon.' fa-fw"></i><span>'.$label.'</span>'.$extra.'</a>';
            };

            echo '
            <div class="hm-user">
              <a href="dashboard" class="hm-icon" id="hm_dash" title="'.$dash_title.'" aria-label="'.$dash_title.'" data-hm-title="'.i18n('Dashboard').'" data-hm-one="'.i18n('Dashboard: 1 new event').'" data-hm-many="'.i18n('Dashboard: %(nb)s new events', array('nb' => '%d')).'"><i class="fas fa-stream"></i><span id="up_dash_elem" class="hm-badge">'.$badge($activities).'</span></a>
              <a href="users/messages" class="hm-icon" id="hm_mess" title="'.$mess_title.'" aria-label="'.$mess_title.'" data-hm-title="'.i18n('Messages').'" data-hm-one="'.i18n('Messages: 1 unread').'" data-hm-many="'.i18n('Messages: %(nb)s unread', array('nb' => '%d')).'"><i class="far fa-envelope"></i><span id="up_mess_elem" class="hm-badge">'.$badge($unread).'</span></a>
              <details class="hm-menu hm-account">
                <summary class="hm-me" aria-label="'.i18n('My account').'">
                  <img src="'.$logourl.'" alt="" />
                  <span class="hm-me-name"><strong>'.$fullname.'</strong><small>@'.$nickname.'</small></span>
                  <i class="fas fa-chevron-down hm-caret"></i>
                </summary>
                <div class="hm-panel" role="menu">
                  <a href="users/show/'.$nickname.'" class="hm-panel-head" role="menuitem">
                    <img src="'.$logourl.'" alt="" />
                    <span><strong>'.$fullname.'</strong><small>'.i18n('See my profile').'</small></span>
                  </a>
                  <nav class="hm-links">'.
                    $item('dashboard', 'fas fa-stream', i18n('Dashboard'), ($activities > 0) ? '<em>'.$activities.'</em>' : '').
                    $item('users/messages', 'far fa-envelope', i18n('Messages'), ($unread > 0) ? '<em>'.$unread.'</em>' : '').
                    $item('users/briefcase', 'fas fa-briefcase', i18n('Briefcase')).
                    $item('users/register/'.$nickname, 'fas fa-user-cog', i18n('Edit profile')).'
                  </nav>
                  <nav class="hm-links">'.
                    $item('projects/add', 'fas fa-folder-plus', i18n('Add a project')).
                    $item('teams/create', 'fas fa-users', i18n('Create a team')).
                    ((is_level($_SESSION['id'], 'administrator', $this->ct_db)) ? $item('admin', 'fas fa-shield-alt', i18n('Administration')) : '').'
                  </nav>
                  <div class="hm-palette" role="radiogroup" aria-label="'.i18n('Theme').'" data-default="'.htmlspecialchars(CT_TEMPLATE_COLORPALETTE).'">
                    <span>'.i18n('Theme').'</span>
                    <button type="button" role="radio" data-palette="light" title="'.i18n('Light').'" aria-label="'.i18n('Light').'"><i class="fas fa-sun"></i></button>
                    <button type="button" role="radio" data-palette="dark" title="'.i18n('Dark').'" aria-label="'.i18n('Dark').'"><i class="fas fa-moon"></i></button>
                    <button type="button" role="radio" data-palette="system" title="'.i18n('Same as the system').'" aria-label="'.i18n('Same as the system').'"><i class="fas fa-desktop"></i></button>
                  </div>
                  <nav class="hm-links">'.
                    $item('users/logout', 'fas fa-sign-out-alt', i18n('Log out')).'
                  </nav>
                </div>
              </details>
            </div>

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

  [[\'hm_mess\', messages], [\'hm_dash\', dashboard]].forEach(function (item) {
    var link = document.getElementById(item[0]);
    if (!link)
      return;
    var label = (item[1] > 1) ? link.getAttribute(\'data-hm-many\').replace(\'%d\', item[1])
              : link.getAttribute((item[1] == 1) ? \'data-hm-one\' : \'data-hm-title\');
    link.setAttribute(\'title\', label);
    link.setAttribute(\'aria-label\', label);
  });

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
