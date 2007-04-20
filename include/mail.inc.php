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

/* Vérifier si la ressource est autorisée */
function IsAuthorized($idmember, $catmail) {
	if (mysql_num_rows(mysql_query(" SELECT * FROM ct2_member_mail_pref WHERE member = '$idmember' ")) == 0)
	{ 
		Return TRUE;
	}
	else
	{
		$stock = mysql_query(" SELECT * FROM ct2_member_mail_pref WHERE member = '$idmember' ");
		$st = mysql_fetch_array($stock);
		if ($st[$catmail] == "oui") {
			Return TRUE;
		} else {
			if ($st[$catmail] == "non") {
				Return FALSE;
			}
			else {
				Return TRUE;
			}
		}
	}
}

/* Cryptage adresse mail */

function cryptmail($addmail) {
 $addmailcode="";
 $longueur = strlen($addmail);
 for ($x = 0; $x < $longueur; $x++) {
  $ord = ord(substr($addmail, $x, 1));
  $addmailcode .= "&#$ord;";
 }
 return $addmailcode;
}

/* Envoie un mail Texte/HTMl */
function codingteam_send_mail($destin,$sujet,$versiontexte,$versionhtml) {
global $racine;

$mail = GetMail($destin);
$admin = 'info@codingteam.net';
	  	
$body_html = '<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8">
<style>
p, div, body { font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 11px; color: #040403; }
a:link, 
a:visited { color: #6DA6E2; text-decoration: underline; } 
a:hover { text-decoration: none; } 
a:focus {}
a:active {} 
p { margin:0px;padding:5px;color:#505050; }
</style>
</head>
<body style="margin:0px;background:#ffffff;">

<center>

<a href="http://www.codingteam.net"><img src="http://www.codingteam.net/images/logo.png" border="0" /></a><br />
Créez. Participez. Evoluez.
<br /><br />

<table width="100%">

<tr>

<td style="margin:5px 0 10px 10px;padding:10px;border:1px solid #c0c0c0;width:25%;background-color:#fafbfc; VERTICAL-ALIGN : top;FONT-SIZE: 11px;FONT-FAMILY: verdana, arial, helvetica, sans-serif;">
<p><b>Ce mail n\'est pas un spam :</b><br />
Vous disposez d\'un droit d\'accès, de modification, de rectification et de suppression des données qui vous concernent (art. 34 de la loi "Informatique et Libertés"). Pour l\'exercer, utilisez le formulaire de <a href="'.$racine.'/modprofil.php">modification</a> ou de <a href="mailto:info@codingteam.net">suppression</a> de votre compte.</p>
<p><b>Créez votre comte Jabber</b><br />
Serveur : <i>codingteam.net</i></p>
<p><b>Rejoignez nous sur Jabber</b><br />
Serveur : <i>conference.codingteam.net</i><br />
Salon : <i>codingteam</i></p>
</td>

<td style="width:15px;">&nbsp;</td>

<td style="BORDER-RIGHT: #acc6db 1px dashed; BORDER-TOP: #acc6db 1px dashed; FONT-SIZE: 11px; PADDING-BOTTOM: 3px; MARGIN: 6px 10px 4px; BORDER-LEFT: #acc6db 1px dashed; COLOR: #2a2a2a; PADDING-TOP: 2px; BORDER-BOTTOM: #acc6db 1px dashed; FONT-FAMILY: verdana, arial, helvetica, sans-serif; BACKGROUND-COLOR: #fff; TEXT-ALIGN: left; VERTICAL-ALIGN : top;">
'.$versionhtml.'
</td>

</tr>

</table>

</center>
<span style="color:#8e8e8e;"><i>Ce mail vous a été envoyé depuis CodingTeam. <a href="http://www.codingteam.net">http://www.codingteam.net</a></i></span><br />
<span style="color:#8e8e8e;font-size:8px;"><i>généré et envoyé le '.date('d/m/Y').' à '.date('H:i:s').' pour '.$destin.'</i></span>

</body>
</html>';

	  	$body_simple = $versiontexte;
		$body_plain = $body_simple;  
	
	  	$boundary = md5(uniqid(time()));
		$subject = "[CodingTeam] ".$sujet;
	  	$headers = 'From: ' . $admin . "\n";
	  	$headers .= 'To: ' . $mail . "\n";
	  	$headers .= 'Return-Path: ' . $admin . "\n";
	  	$headers .= 'MIME-Version: 1.0' ."\n";
	  	$headers .= 'Content-Type: multipart/alternative; boundary="' . $boundary . '"' . "\n\n";
	  	$headers .= $body_simple . "\n";
	  	$headers .= '--' . $boundary . "\n";
	  	$headers .= 'Content-Type: text/plain; charset=UTF-8' ."\n";
	  	$headers .= 'Content-Transfer-Encoding: 8bit'. "\n\n";
	  	$headers .= $body_plain . "\n";
	  	$headers .= '--' . $boundary . "\n";	  	
	  	$headers .= 'Content-Type: text/HTML; charset=UTF-8' ."\n";
	  	$headers .= 'Content-Transfer-Encoding: 8bit'. "\n\n";
	  	$headers .= $body_html . "\n";
	  	$headers .= '--' . $boundary . "--\n";

	  	mail('', $subject,'', $headers);
}
?>
