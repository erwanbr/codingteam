<?php
# ***** BEGIN LICENSE BLOCK *****
#
# This file is part of CodingTeam.
# CodingTeam is the legal property of Erwan Briand <xbright2005@gmail.com>
# Copyright (c) 2007 Erwan Briand
#
# This program is free software; you can redistribute it and/or modify
# it under the terms of the GNU General Public License version 2 as
# published by the Free Software Foundation
#
# This program is distributed in the hope that it will be useful,
# but WITHOUT ANY WARRANTY; without even the implied warranty of
# MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
# GNU General Public License for more details.
#
# You should have received a copy of the GNU General Public License
# along with this program; if not, write to the Free Software
# Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA  02111-1307  USA
#
# ***** END LICENSE BLOCK *****
session_start();

require_once("include/config.inc.php");

$pseudom = $_POST['idpseudo'];
$passerecup = $_POST['idpasse'];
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
if ($niveau == "Membre Désactivé")
  {
echo"<b><center><font face=verdana size=3>ACCES NON AUTORISE</font></center><p><font face=verdana size=2 color=orange>Votre compte a été désactivé</font><p>&nbsp;</p><font face=verdana size=1 color=black>";
echo"Votre compte a été désactivé par un administrateur...<br>Vous pouvez vous renseigner sur les raisons en lui envoyant un mail : <a href='mailto:webmaster@codingteam.net'>envoyer un mail</a>";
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
?>
