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

/**
 * @file
 * This file contains the Session class for the XMPP authentification method.
 */


// Require the BaseSession abstract class.
require(CT_BASEDIR.'/inc/classes/session.php');

// Include Class.Jabber.PHP
require(CT_BASEDIR.'/inc/libs/class.jabber.php');


/**
 * Session class
 */
class Session extends BaseSession
{
    private $ip;
    protected $ct_db, $error, $cfg;


    function __construct($ct_db, $error)
    {
        $this->ct_db = $ct_db;
        $this->error = $error;
        $this->cfg = getClass('config', $this->ct_db);
    }


    /**
     * Init
     *
     * Create the session for this user.
     * @param $ip
     *   The IP address of this user.
     */
    public function init($ip)
    {
        parent::init($ip);
    }


    /**
     * Log out
     *
     * Log out a registered user and destroy his session.
     */
    public function logout()
    {
        parent::logout();
    }


    /**
     * Auto-login
     *
     * Log in a registered user with the cookie.
     */
    public function autologin()
    {
        parent::autologin();
    }


    /**
     * Unset cookie
     *
     * Delete a cookie.
     * @param $cookie
     *   The cookie to be deleted.
     */
    public function unsetcookie($cookie)
    {
        parent::unsetcookie($cookie);
    }


    /**
     * Log in using SQL authentification (default)
     *
     * Log in a registered user with nickname and password.
     * This function have to be implemented in each classes that extends
     * BaseSession. The goal of this method is to check that the user exists
     * and is the current visitor whathever the method we choose.
     * @param $jabberid
     *   The Jabber ID.
     * @param $autoconnect
     *   TRUE if you want a cookie to be written.
     * @param $referer
     *   The page where the user came from.
     */
    public function login($jabberid, $_autoconnect=0, $_referer=NULL)
    {
        global $autoconnect;
        global $referer;
        global $err;
        $autoconnect = $_autoconnect;
        $referer = $_referer;
        $err = $this->error;

        global $user;
        $user = getUser($jabberid, $this->ct_db, 'jid');
        if ($user)
        {
            if (in_array($user->getLevel(), array('banned', 'deleted')))
                $this->error->displayError(i18n('Banned or deleted members cannot log in.'), 0);
            else
            {
                // Define handlers
                function Handler_message_chat($message)
                {
                    Handler_message_normal($message);
                }

                function Handler_message_normal($message)
                {
                    // Disconnect from the server
                    global $auth_jab;
                    $auth_jab->Disconnect();

                    global $user;
                    global $autoconnect;
                    global $referer;

                    $body = $auth_jab->GetInfoFromMessageBody($message);
                    $confirm = isset($message['message']['#']['confirm']);

                    // If the XMPP client accept the request
                    if ( ($body || $confirm) == 'OK')
                    {
                        $_SESSION['id'] = $user->getId();
                        $_SESSION['keyid'] = $user->getKeyid();
                        $_SESSION['lang'] = $user->getLang();

                        // Fight session hijacking by regenerating the session
                        session_regenerate_id(TRUE);

                        if (!$autoconnect)
                            if (!isset($_COOKIE['ctcookieautoc']))
                            {
                                $data = $user->getId().'-'.$user->getKeyid();
                                $time = time() + 365 * 24 * 60 * 60;
                                setcookie('ctcookieautoc', $data, $time, '/');   
                            }

                        // Relocate the user
                        if (!is_null($referer))
                        {
                            Header('Location: '.$referer);
                            exit();
                        }
                    }
                    else
                    {
                        global $err;
                        $error = i18n('Authentification rejected.');
                        $http = '401 Unauthorized';
                        $err->displayError($error, 0, $http);
                    }
                }

                function Handler_message_error($message)
                {
                    // Disconnect from the server
                    global $auth_jab;
                    $auth_jab->Disconnect();

                    global $err;
                    $error = i18n('Authentification rejected.');
                    $http = '401 Unauthorized';
                    $err->displayError($error, 0, $http);
                }

                // Connect to the XMPP network
                global $auth_jab;
                $auth_jab = new JabberPHP;
                $auth_jab->server = $this->cfg->get('jabber', 'server');
                $auth_jab->port = 5222;
                $auth_jab->username = $this->cfg->get('jabber', 'username');
                $auth_jab->password = $this->cfg->get('jabber', 'password');
                $auth_jab->resource = 'AUTHBOT';

                $auth_jab->Connect();
                $auth_jab->SendAuth();

                // Send the request to the user (XEP-0070)
                $text = "Someone (maybe you) requested the file ".$referer.
                ". If you wish to confirm the request, please ".
                "reply to this message by typing 'OK'.  If not, please ".
                "reply with 'No'.";

                $pl = "<confirm xmlns='http://jabber.org/protocol/http-auth' ".
                      "id='CodingTeam-Authentification' method='POST'".
                      " url='".$referer."'/>";

                $auth_jab->SendMessage($jabberid, 'normal', NULL,
                                       array('body' => $text), $pl);

                $auth_jab->CruiseControl(30);

                // Disconnect from the server
                $auth_jab->Disconnect();
            }
        }
        else
            $this->error->displayError(i18n('Authentification error! Please verify your Jabber ID (case-sensitive).'), 0);
    }


    /**
     * Is logged?
     *
     * Return TRUE if a user is currently logged.
     * @return
     *   A boolean.
     */
    public function isLogged()
    {
        return parent::isLogged();
    }
}
?>