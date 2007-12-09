<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 CodingTeam (See AUTHORS and THANKS for details)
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

class Session
{
    private $ip, $method;

    function __construct($ct_db, $error)
    {
        $this->ct_db = $ct_db;
        $this->error = $error;
    }

    function init($ip)
    {
        // Construct session
        session_start();
        $_SESSION['ip'] = $ip;
        if (empty($_SESSION['alea']))
            $_SESSION['alea'] = rand(42, 1337);

        // Auto log in registered user if the cookie exist
        if(isset($_COOKIE['ctcookieautoc']))
            $this->autologin();
    }

    function logout()
    {
        // Destroy current session and cookie if exist
        session_unset();
        session_destroy();
        if(isset($_COOKIE['ctcookieautoc']))
            $this->unsetcookie('ctcookieautoc');
        global $baseurl;
        Header('Location: '.$baseurl.'/index');
    }
    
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
            $req = $this->ct_db->select('user', array('id' => $cookiea, 'keyid' => $cookieb), 'keyid, nickname', 'LIMIT 1');
            if (count($req) == 1)
            {
                $_SESSION['nickname'] = $req[0]['nickname'];
                $_SESSION['keyid'] = $req[0]['keyid'];
            }
            else
            {
                $this->unsetcookie('ctcookieautoc');
                exit('Error.');
            }
        }
    }
    
    function unsetcookie($cookie)
    {
        // Delete wrong cookie and exit
        setcookie($cookie,'',0,'/','',0);
    }
    
    function login($nick, $pass, $autoconnect=0)
    {
        $hash = sha1($pass);

        $req = $this->ct_db->select('user', array('nickname' => $nick, 'password' => $hash), 'keyid, nickname, level, id', 'LIMIT 1');
        $nb = count($req);
        
        if ($nb == 0)
            $this->error->displayError(sprintf(_('Authentification error!%sPlease verify your nickname and password.'), '<br />'), 0);
        elseif ($nb == 1)
            if ($req[0]['level'] == 'banned')
                $this->error->displayError(_('Banned member cannot log in.'), 0);
            else
            {
                $_SESSION['nickname'] = $nick;
                $_SESSION['keyid'] = $req[0]['keyid'];
            }

        if (!$autoconnect)
            if (!isset($_COOKIE['ctcookieautoc']))
            {
                $data = $req[0]['id'].'-'.$req[0]['keyid'];
                setcookie('ctcookieautoc', $data, time() + 365 * 24 * 60 * 60, '/');   
            }
    }
    
    function getUserLevel($nick)
    {
        if (!empty($nick))
        {
            $req = $this->ct_db->select('user', array('nickname' => $nick), 'level');
            return $req[0]['level'];
        }
    }
    
    function isLogged()
    {
        //Check if the user is logged
        if(empty($_SESSION['nickname']) || empty($_SESSION['keyid']))
            return FALSE;
        else
        {
            $req = $this->ct_db->select('user', array('nickname' => $_SESSION['nickname'], 'keyid' => $_SESSION['keyid']), 'keyid, nickname', 'LIMIT 1');
            if (count($req) == 1)
                return TRUE;
            else
                return FALSE;
        } 
    }
}
?>
