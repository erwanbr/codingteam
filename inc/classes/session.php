<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2008 CodingTeam (See AUTHORS and THANKS for details)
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
#
# ***** END LICENSE BLOCK *****

/**
 * @file
 * This file contains the Session class
 *
 * Init session, (auto) log-in, log-out and status-testing.
 */


/**
 * Session class
 */
class Session
{
    private $ip, $method;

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
    function init($ip)
    {
        // Construct session
        session_start();
        $_SESSION['ip'] = $ip;

        if (empty($_SESSION['alea']))
            $_SESSION['alea'] = rand(42, 1337);

        if (empty($_SESSION['captcha']))
            $_SESSION['captcha'] = generateUniqueID(FALSE);

        // Fight session hijacking with a token
        $token = md5($_SERVER['HTTP_USER_AGENT'].$ip.$_SESSION['alea']);

        if (isset($_SESSION['token']))   
            if ($_SESSION['token'] != $token)
                $this->logout();
        else
            $_SESSION['token'] = $securetoken;

        // Auto log in registered user if the cookie exist
        if(isset($_COOKIE['ctcookieautoc']) && !$this->isLogged())
            $this->autologin();
    }


    /**
     * Log out
     *
     * Log out a registered user and destroy his session.
     */
    function logout()
    {
        // Destroy current session and cookie if exist
        session_unset();
        session_destroy();
        if (isset($_COOKIE['ctcookieautoc']))
            $this->unsetcookie('ctcookieautoc');

        // Go at the home page
        global $baseurl;
        Header('Location: '.$baseurl);
        exit();
    }


    /**
     * Auto-login
     *
     * Log in a registered user with the cookie.
     */
    function autologin()
    {
        if (isset($_COOKIE['ctcookieautoc']))
        {
            // Get cookie data and parse them
            $cookie = explode('-', $_COOKIE['ctcookieautoc'], 2);
            $cookiea = $cookie[0];
            $cookieb = $cookie[1];

            // Check if cookie data are good
            if (!ereg('^([0-9]*)$', $cookiea))
            {
                $this->unsetcookie('ctcookieautoc');
                exit('Error.');            
            }
            
            if (strlen($cookieb) != 42)
            {
                $this->unsetcookie('ctcookieautoc');
                exit('Error.');            
            }
            
            // Check if the user exist
            $user = getUser($cookieb, $this->ct_db, 'keyid');
            if ($user)
            {
                if ($user->getId() == $cookiea)
                {
                    if (in_array($user->getLevel(), array('banned', 'deleted')))
                    {
                        $this->unsetcookie('ctcookieautoc');
                        $this->error->displayError(i18n('Banned or deleted members cannot log in.'), 0);
                    }
                    else
                    {
                        $_SESSION['id'] = $user->getId();
                        $_SESSION['keyid'] = $user->getKeyid();
                        $_SESSION['lang'] = $user->getLang();

                        // Fight session hijacking by regenerating the session id
                        session_regenerate_id(TRUE);
                    }
                }
                else
                {
                    $this->unsetcookie('ctcookieautoc');
                    exit('Error.');
                }
            }
            else
            {
                $this->unsetcookie('ctcookieautoc');
                exit('Error.');
            }
        }
    }


    /**
     * Unset cookie
     *
     * Delete a cookie.
     * @param $cookie
     *   The cookie to be deleted.
     */
    function unsetcookie($cookie)
    {
        // Delete wrong cookie
        setcookie($cookie, '', 0, '/', '', 0);
    }


    /**
     * Log in
     *
     * Log in a registered user with nickname and password.
     * @param $nick
     *   The nickname.
     * @param $pass
     *   The password.
     * @param $autoconnect
     *   TRUE if you want a cookie to be written.
     */
    function login($nick, $pass, $autoconnect=0)
    {
        $hash = md5($pass);

        $user = getUser($nick, $this->ct_db, 'nickname');
        if ($user)
        {
            if ($user->getPassword() == $hash)
            {
                if (in_array($user->getLevel(), array('banned', 'deleted')))
                    $this->error->displayError(i18n('Banned or deleted members cannot log in.'), 0);
                else
                {
                    $_SESSION['id'] = $user->getId();
                    $_SESSION['keyid'] = $user->getKeyid();
                    $_SESSION['lang'] = $user->getLang();

                    // Fight session hijacking by regenerating the session id
                    session_regenerate_id(TRUE);

                    // If Apache password is not set, set it
                    // This is usefull for just-upgraded CodingTeam (0.42 → 0.9)
                    // So, this code have to be deleted in the next version
                    $apache_password = $user->getApache_password();
                    if (empty($apache_password))
                    {
                        // Generate password
                        exec(escapeshellcmd('htpasswd -nbm '.escapeshellarg($user->getNickname()).' '.escapeshellarg($pass)), $output);
                        $line = explode(':', $output[0]);
                        $user->setApache_password($line[1]);

                        // Update repositories password
                        $classadm = getClass('project.admins', $this->ct_db);
                        $classprj = getClass('projects.projects', $this->ct_db);

                        foreach (array('projects', 'projects_admins') as $type)
                        {
                            $projects = $classadm->getAdmins($user->getId(), 'user', $type);

                            foreach ($projects as $project)
                            {
                                if (isset($project['projectid']))
                                    $id = $project['projectid'];
                                else
                                    $id = $project['id'];

                                $classprj->load($id);
                                $dbname = $classprj->getDbname(); 

                                $classsvnadm = getClass('project.svnadmin', $dbname); 
                                $classsvnadm->deleteUser($user->getNickname());
                                $classsvnadm->addUser($user->getNickname(), $line[1]);

                                $classprj->unload();
                            }
                        }
                    }

                    if (!$autoconnect)
                        if (!isset($_COOKIE['ctcookieautoc']))
                        {
                            $data = $user->getId().'-'.$user->getKeyid();
                            setcookie('ctcookieautoc', $data, time() + 365 * 24 * 60 * 60, '/');   
                        }
                }
            }
            else
                $this->error->displayError(i18n('Authentification error! Please verify your password (case-sensitive).'), 0);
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
    function isLogged()
    {
        //Check if the user is logged
        if(empty($_SESSION['id']) || empty($_SESSION['keyid']) || empty($_SESSION['lang']))
            return FALSE;
        else
        {
            $user = getUser($_SESSION['keyid'], $this->ct_db, 'keyid');
            if ($user)
                if ($user->getId() == $_SESSION['id'] && $user->getLang() == $_SESSION['lang'])
                {
                    if (in_array($user->getLevel(), array('banned', 'deleted')))
                    {
                        $this->error->displayError(i18n('Banned or deleted members cannot log in.'), 0);
                        $this->logout();
                    }
                    else
                        return TRUE;
                }
                else
                    return FALSE;
            else
                return FALSE;
        }
    }
}
?>