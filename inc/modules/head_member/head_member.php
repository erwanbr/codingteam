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
                                             $_SERVER['HTTP_REFERER']);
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

                    $this->ct_session->login($jid, $auto,
                                             $_SERVER['HTTP_REFERER']);
                }
            }
        }
    }

    function getPageContent()
    {
        if (!$this->ct_session->isLogged($this->ct_db))
        {
            echo '<form action="'.getURLbyTags($this->page).'" method="post">
            <p>
            '.i18n('You are not logged in.').'<br />
            <a href="users/register">'.i18n('Register').'</a>'.
            ((CT_AUTHENTIFICATION_METHOD == 'sql') ? 
            ' - <a href="users/password">'.i18n('Password remember') : '').
            '</a><br />';

            if (CT_AUTHENTIFICATION_METHOD == 'sql')
                echo '<input type="text" size="15" maxlength="255" '.
                'name="login_nickname" tabindex="1" />
                &nbsp;&nbsp;<label><input type="checkbox" name="auto" '.
                'checked="checked" tabindex="3" />'.i18n('Automatic').'</label>
                <br /><input type="password" size="15" maxlength="255" '.
                'name="login_password" tabindex="2" />';
            elseif (CT_AUTHENTIFICATION_METHOD == 'xmpp')
                echo '<input type="text" size="15" maxlength="255" '.
                'name="login_jabberid" class="jabberid" tabindex="1" />'.
                '&nbsp;&nbsp;<label><input type="checkbox" name="auto" '.
                'checked="checked" tabindex="3" />'.i18n('Automatic').'</label>';

            echo '&nbsp;&nbsp;<input class="submit" type="submit" value="'.
            i18n('Log in').'" />
            </p>
            </form>';
        }
        else
        {
            $user = getUser($_SESSION['id'], $this->ct_db);
            $nickname = htmlspecialchars($user->getNickname());
            $avatar = htmlspecialchars($user->getAvatar());
            $jid = md5(htmlspecialchars($user->getJid()));

            $omnipresence = $this->config->get('jabber', 'omnipresence-url');
            
            $file = 'public/upload/avatars/'.$nickname;
            $none = 'public/images/icons/stock/generic/stock_person_big.png';
        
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

            echo '<img src="'.$logourl.'" alt="avatar" class="avatar" />
            <a href="users/messages">
              <img src="public/images/icons/stock/net/stock_mail'.
                (($mess) ? '-unread' : '').'.png" class="mess" /></a>
            <a href="users/show/'.$nickname.'"><strong>'.
            map_str($nickname, 16).'</strong></a><br />
            <ul>
                <li><a href="users/register/'.$nickname.'">'.i18n('Edit profile').
                '</a></li>'.
                ((!$this->config->get('global', 'show-informationbox')) ?
                '<li><a href="projects/add">'.i18n('Add a project').'</a></li>'
                : '').
                '<li><a href="users/briefcase">'.i18n('Briefcase').'</a></li>
                 <li><a href="users/logout">'.i18n('Log out').'</a></li>
            </ul>';
        }
    }
}
?>