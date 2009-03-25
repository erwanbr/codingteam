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
 * This file contains the Session class for the OpenID authentification method.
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
     * Log in using OpenID authentification
     *
     * Log in a registered user with OpenID URL.
     * This function have to be implemented in each classes that extends
     * BaseSession. The goal of this method is to check that the user exists
     * and is the current visitor whathever the method we choose.
     * @param $openid
     *   The OpenID URL of the user.
     * @param $autoconnect
     *   TRUE if you want a cookie to be written.
     * @param $referer
     *   The page where the user came from.
     */
    public function login($openid, $autoconnect=0, $referer=NULL)
    {
        $user = getUser($openid, $this->ct_db, 'optional_openid');
        if ($user)
        {
            // PHP-OpenID
            ini_set('include_path', CT_BASEDIR.'/inc/libs/openid-auth');
            include('Auth/OpenID/Consumer.php');
            include('Auth/OpenID/FileStore.php');

            $store = new Auth_OpenID_FileStore('/tmp');
            $consumer = new Auth_OpenID_Consumer($store);

            $auth = $consumer->begin($openid);
            if (!$auth)
            {
                $error = i18n('The OpenID link you provided is not valid.');
                $this->error->displayError($error, 0);
            }

            $url = $auth->redirectURL(CT_BASEURL, CT_BASEURL.'index/default/');
            Header('Location: '.$url);
            exit();
        }
        else
            $this->error->displayError(i18n('Authentification error! Please verify your OpenID URL (case-sensitive).'), 0);
    }


    /**
     * Confirm login
     *
     * Check if the OpenID request succeeded and confirm the login of the user.
     * This method is specific to OpenID sessions.
     * @param $openid
     *   The OpenID URL of the user.
     */
    public function confirm_login($openid)
    {
        $user = getUser($openid, $this->ct_db, 'optional_openid');
        if ($user)
        {
            // PHP-OpenID
            ini_set('include_path', CT_BASEDIR.'/inc/libs/openid-auth');
            include('Auth/OpenID/Consumer.php');
            include('Auth/OpenID/FileStore.php');

            $store = new Auth_OpenID_FileStore('/tmp');
            $consumer = new Auth_OpenID_Consumer($store);
            $response = $consumer->complete(CT_BASEURL.'index/default/');

            if ($response->status != Auth_OpenID_SUCCESS)
            {
                $error = i18n('Authentification rejected by the OpenID provider.');
                $this->error->displayError($error, 0);
            }

            if (in_array($user->getLevel(), array('banned', 'deleted')))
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
                    Header('Location: '.$referer);
                    exit();
                }
            }
        }
        else
            $this->error->displayError(i18n('Authentification error! Please verify your OpenID URL (case-sensitive).'), 0);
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