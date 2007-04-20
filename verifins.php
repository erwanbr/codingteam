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
require_once("include/config.inc.php");

if (empty($_POST['pseudoins']))
{
GenerateErrorPage ("FM01","Champs requis vide","Vous devez sélectionner un pseudo.<br />");
exit();
}
if (empty($_POST['pass1']))
{
GenerateErrorPage ("FM01","Champs requis vide","Vous devez sélectionner un mot de passe.<br />");
exit();
}
if (empty($_POST['email']))
{
GenerateErrorPage ("FM01","Champs requis vide","Vous devez sélectionner une adresse email.<br />");
exit();
}
if (empty($_POST['nom']))
{
GenerateErrorPage ("FM01","Champs requis vide","Vous devez sélectionner un nom de famille.<br />");
exit();
}
if (empty($_POST['prenom']))
{
GenerateErrorPage ("FM01","Champs requis vide","Vous devez sélectionner un prénom.<br />");
exit();
}
if (!ereg("^[0-9A-Za-z ]+$", $_POST['pseudoins']))
{
GenerateErrorPage ("FM02","Caractères non autorisés","Votre pseudo ne doit pas contenir de caractères spéciaux.<br />");
exit();
}
if (!ereg("^[0-9A-Za-z ]+$", $_POST['pass1']))
{
GenerateErrorPage ("FM02","Caractères non autorisés","Votre mot de passe ne doit pas contenir de caractères spéciaux.<br />");
exit();
}

$TYPEDETRAITEMENT = $_POST['typetraitement'];

$nom=harmonise_magic_quotes_gpc(addslashes($_POST['nom']));
$prenom=harmonise_magic_quotes_gpc(addslashes($_POST['prenom']));
$pseudoins=harmonise_magic_quotes_gpc(addslashes($_POST['pseudoins']));
$pass1=addslashes($_POST['pass1']);
$pass2=addslashes($_POST['pass2']);
$email=addslashes($_POST['email']);

$predef=addslashes($_POST['predef']);

$what=addslashes($_POST['what']);
		$date = date("d/m/Y");
		$heure = date("H:i:s");


$testouille = mysql_query("SELECT * FROM member WHERE pseudo='$pseudoins'") or die (mysql_error());
$nb_total=mysql_num_rows($testouille);  
if ($nb_total == "1")
	{
GenerateErrorPage ("MB05","Membre existant","Vous ne pouvez pas utiliser un pseudo déjà pris.<br />");
exit();
	}
if($pass1 != $pass2)
	{
GenerateErrorPage ("FM03","Les mots de passe ne concordent pas","Vous devez taper deux fois votre mot de passe, afin de le confirmer.<br />");
exit();
	}
$mdp = md5($pass1);
$rep="upload/";

if($TYPEDETRAITEMENT == "upload")
	{

	$fichier = $_FILES['fichier']['type'];
	if ($fichier == "text/html" OR $fichier == "text/php")
	{ 
		GenerateErrorPage ("FM04","Fichier non autorisé","Le type de fichier n'est pas compatible.<br />");
		exit();
	}

   $savefile= $rep."".$pseudoins."".$_FILES['userfile']['name'];
   $temp = $_FILES['userfile']['tmp_name'];
   if (move_uploaded_file($temp, $savefile))
		{
$file = $pseudoins."".$_FILES['userfile']['name'];

$avatarCHO = "../member/".vignette("upload/".$file,100,100);

mysql_query("INSERT INTO member (pseudo,passe,prenom,nom,heureins,dateins,email,avatar,sexe,niveau) VALUES ('$pseudoins','$mdp','$prenom','$nom','$heure','$date','$email','$avatarCHO','$what','Membre')") or die (mysql_error()); 
mysql_insert_id();
		}
	}
elseif ($TYPEDETRAITEMENT == "avatar")
	{
$avatarCHO = $predef;
mysql_query("INSERT INTO member (pseudo,passe,prenom,nom,heureins,dateins,email,avatar,sexe,niveau) VALUES ('$pseudoins','$mdp','$prenom','$nom','$heure','$date','$email','$avatarCHO','$what','Membre')") or die (mysql_error()); 
mysql_insert_id();
	}

$plaintext = "Bienvenue sur CodingTeam, ".$pseudoins.".
Pour rappel, votre mot de passe est <i>".$pass1."</i> (si vous l'oubliez, il existe une procédure de récupération).";

$txthtml = '<p>Bienvenue sur CodingTeam, '.$pseudoins.'.</p>
<p>Pour rappel, votre mot de passe est <i>'.$pass1.'</i> (si vous l\'oubliez, il existe une procédure de récupération).</p>';

codingteam_send_mail($pseudoins,"Bienvenue sur CodingTeam.",$plaintext,$txthtml);

Header("Location: inscription.php?etat=ok");
?>
