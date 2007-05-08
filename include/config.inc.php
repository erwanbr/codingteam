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

/* Nom de domaine */

$ct_domainname = 'www.codingteam.net';
$ct_localname = '127.0.0.1';

/* Chemin vers la racine */

if ( $_SERVER['HTTPS'] == "on")
{
   if ( $_SERVER['SERVER_NAME'] == $ct_localname) {
   		$racine = 'https://'.$ct_localname;
   		$racineconflit = 'http://'.$ct_localname;
   } else {
   		$racine = 'https://'.$ct_domainname;
   		$racineconflit = 'http://'.$ct_domainname;
   }
}
else
{
   if ( $_SERVER['SERVER_NAME'] == $ct_localname) {
   		$racine = 'http://'.$ct_localname;
   		$racineconflit = 'https://'.$ct_localname;
   } else {
   		$racine = 'http://'.$ct_domainname;
   		$racineconflit = 'https://'.$ct_domainname;
   }
}


/* Paramètres de connexion à la base de données */
require('mysql.inc.php');
require('jabber.inc.php');

/* Vérifie une chaine */
function harmonise_magic_quotes_gpc($variable) {
if (is_scalar($variable) && (get_magic_quotes_gpc()==1)) return stripslashes($variable);
return $variable;
} 

/* Multilingue */
if (strpos($_SERVER['REQUEST_URI'], 'admin/') == FALSE &&
		strpos($_SERVER['PHP_SELF'], 'rss2-projets.php') == FALSE &&
		strpos($_SERVER['PHP_SELF'], 'rss3-projets.php') == FALSE &&
		strpos($_SERVER['PHP_SELF'], 'rss4-projets.php') == FALSE &&
		strpos($_SERVER['PHP_SELF'], 'rss-fortunes.php') == FALSE &&
		strpos($_SERVER['PHP_SELF'], 'rss-forum.php') == FALSE &&
		strpos($_SERVER['PHP_SELF'], 'rss-projets.php') == FALSE &&
			strpos($_SERVER['PHP_SELF'], 'verifmodif.php') == FALSE &&
			strpos($_SERVER['PHP_SELF'], 'osverif17.php') == FALSE &&
			strpos($_SERVER['PHP_SELF'], 'osverif15.php') == FALSE &&
			strpos($_SERVER['PHP_SELF'], 'osverif16.php') == FALSE &&
			strpos($_SERVER['PHP_SELF'], 'osverif12.php') == FALSE &&
			strpos($_SERVER['PHP_SELF'], 'osverif13.php') == FALSE &&
			strpos($_SERVER['PHP_SELF'], 'osverif14.php') == FALSE &&
				strpos($_SERVER['PHP_SELF'], 'osvoirharchives.php') == FALSE &&
				strpos($_SERVER['REQUEST_URI'], 'osvoirh.php') == FALSE )
{
if (isset($_GET['ct_lang']))
{
	$ct_lang = $_GET['ct_lang'];
} else {
	$lang = explode(',',$_SERVER['HTTP_ACCEPT_LANGUAGE']);
	$lang = StrToLower(substr(chop($lang[0]),0,2));
	if(strpos($lang, 'en')) {
		$ct_lang = 'en';
	}
	elseif(strpos($lang, 'fr')) {
		$ct_lang = 'fr';
	}
	else {
		$ct_lang = 'fr';
	}
}

if( strpos($_SERVER['REQUEST_URI'], '_'.$ct_lang.'.') == FALSE)
{
	if ($_SERVER['REQUEST_URI'] == '/') {
		$server = '/index.php';
	} else {
		$server = $_SERVER['REQUEST_URI'];
	}
	$ext = explode('.', $server);
	header('Status: 301 Moved Permanently', false, 301);
	Header('Location: '.$ext[0].'_'.$ct_lang.'.'.$ext[1]);
}

if(!file_exists('./lang/l10n.'.$ct_lang.'.utf8.inc.php'))
{
	exit('<h1>This language doesn\'t exist ... yet !</h1><p>If you speak this language
	correctly, you can get involved in the CodingTeam project by translating the website
	into your language.</p>
	<p>For more information: contact us at <b>info</b>@<b>codingteam.net</b> or join us on Jabber
	(MUC: codingteam@conference.codingteam.net) !</p>');
}

require('./lang/l10n.'.$ct_lang.'.utf8.inc.php');
}

?>