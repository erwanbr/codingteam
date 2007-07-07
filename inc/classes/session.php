<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 Erwan Briand <xbright2005@gmail.com> (JID: xbright@codingteam.net)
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
    private $ip;
    private $method;
    private $date;
    private $heure;
    
    public $pseudo;
    public $passe;
    
    function init($ip, $method, $date, $heure)
    {
        // Construct session
        session_start();
        $_SESSION['ip'] = $ip;
        $_SESSION['date'] = $date;
        $_SESSION['heure'] = $heure;

        // Create session values
        if (!empty($_SESSION['pseudo']))
            $pseudo = addslashes(htmlentities($_SESSION['pseudo']));

        if (!empty($_SESSION['passe']))
            $passe = addslashes(htmlentities($_SESSION['passe']));

        // Auto log in registered user if the cookie exist
        if(isset($HTTP_COOKIE_VARS['CTAutoConnectv3']))
            $this->autologin();
    }

    function logout()
    {
        // Destroy current session and cookie if exist
        session_unset();
        session_destroy();
        if(isset($HTTP_COOKIE_VARS['CTAutoConnectv3']))
            setcookie("CTAutoConnectv3","",0,"/","",0);
    }
    
    function autologin()
    {
        $cookie = explode("-", $HTTP_COOKIE_VARS['CTAutoConnectv3']);
        $cookiea = $cookie[0];
        $cookieb = $cookie[1];

        if (!ereg("^([0-9]*)$" , $cookiea))
            exit('Cookie Error.<br />#1 - ID');
        
        if (!ereg("^([0-9a-z]{32})$" , $cookieb))
            exit('Cookie Error.<br />#2 - CODE');
        
        $req = $ct_mysql->select('member', 'id = \'$cookiea\' AND passe = \'cookieb\' LIMIT 1', 'passe, pseudo');
        //mysql_query("SELECT * FROM member WHERE id = '$lecooka' AND passe = '$lecookb' LIMIT 1");
        if (mysql_num_rows($req) == 1)
        {
            $reqrow = mysql_fetch_array($req);

            $_SESSION['pseudo'] = $reqrow['pseudo'];
            $_SESSION['passe'] = $reqrow['passe'];
        }
        else
        {
            exit('Cookie Error.<br />#3 - MEMBER');
        }
    }
    
    function login($nick, $pass) // ## TODO : fix this function
    {
$passem = md5($passerecup);

$testouille = mysql_query("SELECT * FROM member WHERE pseudo='$pseudom' AND passe='$passem' ") or die (mysql_error());
$nb_total=mysql_num_rows($testouille);  

if ($nb_total == "0")
{
exit("<font color='#ff0000' face='verdana' size='1'><b>erreur d'authentification : identifiants incorrects !</b></font>");
}
if ($nb_total == "1")
{
$select_c = mysql_query("SELECT * FROM member WHERE pseudo='$pseudom' ") or die (mysql_error());
while ($row = mysql_fetch_array($select_c))
    {
$niveau = $row['niveau'];
    }
if ($niveau == "Membre D�sactiv�")
  {
echo"<b><center><font face=verdana size=3>ACCES NON AUTORISE</font></center><p><font face=verdana size=2 color=orange>Votre compte a �t� d�sactiv�</font><p>&nbsp;</p><font face=verdana size=1 color=black>";
echo"Votre compte a �t� d�sactiv� par un administrateur...<br>Vous pouvez vous renseigner sur les raisons en lui envoyant un mail : <a href='mailto:webmaster@codingteam.net'>envoyer un mail</a>";
echo"</b></font>";
exit();
  }
else
  {

$_SESSION['pseudo'] = $pseudom;
$_SESSION['passe'] = $passem;

if(isset($_POST['autoconnect']))
{
    /* Suppression anciens cookies */
    if(isset($HTTP_COOKIE_VARS['CTAutoConnect']))
    {
        setcookie("CTAutoConnect","",0,"/","",0);
    }
    if(isset($HTTP_COOKIE_VARS['CTAutoConnectv2']))
    {
        setcookie("CTAutoConnectv2","",0,"/","",0);
    }

    /* Connexion automatique */
    if(!isset($HTTP_COOKIE_VARS['CTAutoConnectv3']))
    {
        $req1MEMBERconnect = mysql_query("SELECT * FROM member WHERE pseudo = '$pseudom' LIMIT 1");
        $req1MCrow = mysql_fetch_array($req1MEMBERconnect);
        $valeur = $req1MCrow['id']."-".$req1MCrow['passe'];
        $duree = time()+365*24*60*60;
        setcookie("CTAutoConnectv3",$valeur,$duree,"/");   
    } 
}

header("Location: index_".$ct_lang.".php");
  }
}
    }
    
}
?>
