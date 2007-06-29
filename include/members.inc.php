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

/* Connexion automatique */
if(isset($HTTP_COOKIE_VARS['CTAutoConnectv3']))
{
	$lecookie = $HTTP_COOKIE_VARS['CTAutoConnectv3'];
	$stock = explode("-", $lecookie);
	$lecooka = $stock[0];
	$lecookb = $stock[1];
	
	if (!ereg("^([0-9]*)$" , $lecooka))
		exit('Cookie Error.');
		
	if (!ereg("^([0-9a-z]{32})$" , $lecookb))
		exit('Cookie Error.');

	$req1MEMBERconnect = mysql_query("SELECT * FROM member WHERE id = '$lecooka' AND passe = '$lecookb' LIMIT 1");
	if (mysql_num_rows($req1MEMBERconnect) == 1)
	{

		$req1MCrow = mysql_fetch_array($req1MEMBERconnect);
		$cookiesort1 = $req1MCrow['passe'];
		$cookiesort2 = $req1MCrow['pseudo'];

		/* Définition des variables de la session */
		$pa = $cookiesort1;
		$ps = $cookiesort2;

		$_SESSION['pseudo'] = $ps;
		$_SESSION['passe'] = $pa;
	}
	else {
		exit('Cookie Error.');
	}
}

/* Récupération des variables de session */ 
if(!empty($_SESSION['pseudo'])) {
	$pseudo=addslashes(htmlentities($_SESSION['pseudo']));
}
if(!empty($_SESSION['passe'])) {
	$passe=addslashes(htmlentities($_SESSION['passe']));
}

/* Vérifie si le pseudo est administrateur du projet */
 function IsProjectAdmin () {
global $numero;
global $pseudo;
  if (IsLogged())
  {
	$select = mysql_query("SELECT * FROM ct2_os WHERE id = '$numero' AND auteur = '$pseudo' ");
 	if (mysql_num_rows($select) == 1) {
		Return TRUE;
 	} else {
		$sa = mysql_query("SELECT * FROM ct2_os_team WHERE idprojet = '$numero' AND pseudo = '$pseudo' ");
 		if (mysql_num_rows($sa) == 1) {
			$aa = mysql_fetch_array($sa);
				Return TRUE;
		}
 	}
  }
  else
  {
	Return FALSE;
  }
}

 function CheckProjectAdmin ($psd) {
global $numero;
 	$select = mysql_query("SELECT * FROM ct2_os WHERE id = '$numero' AND auteur = '$psd' ");
 	if (mysql_num_rows($select) == 1) {
		Return TRUE;
 	} else {
		$sa = mysql_query("SELECT * FROM ct2_os_team WHERE idprojet = '$numero' AND pseudo = '$psd' ");
 		if (mysql_num_rows($sa) == 1) {
			$aa = mysql_fetch_array($sa);
				Return TRUE;
		}
 	}
}


/* Vérifie si le pseudo est administrateur */
 function IsAdmin ($psd) {
 	$select = mysql_query("SELECT * FROM member WHERE pseudo = '$psd' ") or die (mysql_error());
 	if (mysql_num_rows($select) == 0) {
 		Return FALSE;
 	} else {
 	 	$row = mysql_fetch_array($select);
 		$niveau = $row['niveau'];
 		if ($niveau == "Administrateur") {
 			Return TRUE;
 		} else {
 			Return FALSE;
 		}
 	}
 }
 
/* Vérifie si le pseudo est administrateur ou modérateur */
 function IsAdminOrModo ($psd) {
 	$select = mysql_query("SELECT * FROM member WHERE pseudo = '$psd' ") or die (mysql_error());
 	if (mysql_num_rows($select) == 0) {
 		Return FALSE;
 	} else {
 	 	$row = mysql_fetch_array($select);
 		$niveau = $row['niveau'];
 		if ($niveau == "Administrateur" || $niveau == utf8_encode("Modérateur") || $niveau == "Modérateur" || $niveau == utf8_decode("Modérateur")) {
 			Return TRUE;
 		} elseif ($niveau == "Membre" || $niveau == "Membre Désactivé" || $niveau == utf8_encode("Membre Désactivé") || $niveau == utf8_decode("Membre Désactivé")) {
 			Return FALSE;
 		}
 	}
 }

/* Vérifie si l'utilisateur est connecté */
 function IsLogged () {
	if(empty($_SESSION['pseudo']) || empty($_SESSION['passe']))
	{
		Return FALSE;
	} else {
		$rt = mysql_query("SELECT * FROM member WHERE passe = '".$_SESSION['passe']."' AND pseudo = '".$_SESSION['pseudo']."' LIMIT 1");
		if (mysql_num_rows($rt) == 1)
		{
			Return TRUE;
		} else {
			Return FALSE;
		}
	} 
 }

/* Récupère l'adresse mail du membre */
 function GetMail ($psd) {
 	$select = mysql_query("SELECT * FROM member WHERE pseudo = '$psd' ") or die (mysql_error());
 	$row = mysql_fetch_array($select);
 	Return $row['email'];
 }

/* Récupère le nom et le prénom du membre */
 function GetMemberName ($psd) {
 	$select = mysql_query("SELECT * FROM member WHERE pseudo = '$psd' ") or die (mysql_error());
 	$row = mysql_fetch_array($select);
 	Return strtoupper($row['nom'])." ".$row['prenom'];
 }
?>
