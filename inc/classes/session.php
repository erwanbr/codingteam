<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 CodingTeam Team (See AUTHORS and THANKS for details)
#
#    This program is free software: you can redistribute it and/or modify
#    it under the terms of the GNU General Public License as published by
#    the Free Software Foundation, either version 3 of the License, or
#    (at your option) any later version.
#
#    This program is distributed in the hope that it will be useful,
#    but WITHOUT ANY WARRANTY; without even the implied warranty of
#    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
#    GNU General Public License for more details.
#
#    You should have received a copy of the GNU General Public License
#    along with this program.  If not, see <http://www.gnu.org/licenses/>.
#
# ***** END LICENSE BLOCK *****

class Session
{
    private $ip, $method, $date, $hour;
    public $pseudo, $passe;

    function __construct($ct_db)
    {
        $this->ct_db = $ct_db;
    }

    function init($ip, $method, $date, $hour)
    {
        
        // Construct session
        session_start();
        $_SESSION['ip'] = $ip;
        $_SESSION['date'] = $date;
        $_SESSION['hour'] = $hour;
        if (empty($_SESSION['alea']))
            $_SESSION['alea'] = rand(42, 1337);

        // Create session values
        if (!empty($_SESSION['nickname']))
            $pseudo = addslashes(htmlentities($_SESSION['nickname']));

        if (!empty($_SESSION['password']))
            $passe = addslashes(htmlentities($_SESSION['password']));

        // Auto log in registered user if the cookie exist
        if(isset($_COOKIE['CTAutoConnectv3']))
            $this->autologin();
    }

    function logout()
    {
        // Destroy current session and cookie if exist
        session_unset();
        session_destroy();
        if(isset($_COOKIE['CTAutoConnectv3']))
            setcookie('CTAutoConnectv3','',0,'/','',0);
    }
    
    function autologin()
    {
        if (isset($_COOKIE['CTAutoConnectv3']))
        {        
        
            // Get cookie data and parse them
            $cookie = explode('-', $_COOKIE['CTAutoConnectv3']);
            $cookiea = $cookie[0];
            $cookieb = $cookie[1];

            // Check if cookie data are good
            if (!ereg('^([0-9]*)$', $cookiea))
                $this->unsetcookie('CTAutoConnectv3');        
            
            if (!ereg('^([0-9a-z]{32})$', $cookieb))
                $this->unsetcookie('CTAutoConnectv3');
            
            // Check if the user exist
            $req = $this->ct_db->select('member', array('id' => $cookiea, 'passe' => $cookieb), 'passe, pseudo', 'LIMIT 1');
            if (count($req) == 1)
            {
                // ## TODO : FIX ME
                $_SESSION['nickname'] = $reqrow['pseudo'];
                $_SESSION['password'] = $reqrow['passe'];
            }
            else
                $this->unsetcookie('CTAutoConnectv3');
        }
    }
    
    function unsetcookie($cookie)
    {
        // Delete wrong cookie and exit
        setcookie($cookie,'',0,'/','',0);
        exit('Cookie Error.');
    }
    
    function login($nick, $pass, $autoconnect=0)
    {
        
        $hash = md5($pass);

        $req = $this->ct_db->select('member', array('pseudo' => $nick, 'passe' => $hash), 'passe, pseudo, niveau, id', 'LIMIT 1');
        $nb = count($req);
        
        if ($nb == 0)
            exit('Erreur d\'authentification ! Vos identifiants sont incorrects'); // ## TODO : gestion d'erreur
        elseif ($nb == 1)
            if ($req['niveau'] == '')
                exit('Erreur d\'authentification ! Votre compte est banni.'); // ## TODO : gestion d'erreur
            else
            {
                $_SESSION['nickname'] = $nick;
                $_SESSION['password'] = $hash;
            }

        if ($autoconnect == 0)
            if (isset($_COOKIE['CTAutoConnectv3']))
            {
                $data = $req['id'].'-'.$hash;
                setcookie('CTAutoConnectv3', $data, time() + 365 * 24 * 60 * 60, '/');   
            }
    }
    
    function isLogged()
    {
        //Check if the user is logged
        if(empty($_SESSION['nickname']) || empty($_SESSION['password']))
            return FALSE;
        else
        {
            $req = $this->ct_db->select('member', array('pseudo' => $_SESSION['nickname'], 'passe' => $_SESSION['password']), 'passe, pseudo', 'LIMIT 1');
            if (count($req) == 1)
                return TRUE;
            else
                return FALSE;
        } 
    }
}
?>
