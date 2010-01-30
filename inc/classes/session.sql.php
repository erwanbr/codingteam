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

/**
 * @file
 * This file contains the Session class for the SQL authentification method.
 */


// Require the BaseSession abstract class.
require(CT_BASEDIR.'/inc/classes/session.php');


/**
 * Session class
 */
class Session extends BaseSession
{
    private $ip;
    protected $ct_db, $error;


    function __construct($ct_db, $error)
    {
        $this->ct_db = $ct_db;
        $this->error = $error;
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
     * @param $nick
     *   The nickname.
     * @param $pass
     *   The password.
     * @param $autoconnect
     *   TRUE if you want a cookie to be written.
     * @param $referer
     *   The page where the user came from.
     */
    public function login($nick, $pass, $autoconnect=0, $referer=NULL)
    {
        $hash = md5($pass);

        $user = getUser($nick, $this->ct_db, 'nickname');
        if ($user)
        {
            if ($user->getPassword() == $hash)
            {
                if (in_array($user->getLevel(), array('banned', 'deleted')))
                    if ($referer == '!feed!')
                    {
                        Header('WWW-Authenticate: Basic realm="Feed"');
                        Header('HTTP/1.0 401 Unauthorized');
                        exit();
                    }
                    else
                        $this->error->displayError(i18n('Banned or deleted members cannot log in.'), 0);
                else
                {
                    $_SESSION['id'] = $user->getId();
                    $_SESSION['keyid'] = $user->getKeyid();
                    $_SESSION['lang'] = $user->getLang();

                    // Fight session hijacking by regenerating the session id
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
                        if ($referer != '!feed!')
                        {
                            Header('Location: '.$referer);
                            exit();
                        }
                    }
                }
            }
            else
                if ($referer == '!feed!')
                {
                    Header('WWW-Authenticate: Basic realm="Feed"');
                    Header('HTTP/1.0 401 Unauthorized');
                    exit();
                }
                else
                    $this->error->displayError(i18n('Authentification error! Please verify your password (case-sensitive).'), 0);
        }
        else
            if ($referer == '!feed!')
            {
                Header('WWW-Authenticate: Basic realm="Feed"');
                Header('HTTP/1.0 401 Unauthorized');
                exit();
            }
            else
                $this->error->displayError(i18n('Authentification error! Please verify your nickname (case-sensitive).'), 0);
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