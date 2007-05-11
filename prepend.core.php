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

/* Inclusion des fichiers de configuration */

require(dirname(__FILE__).'/include/erreurs.inc.php');
require(dirname(__FILE__).'/include/divers.inc.php');
require(dirname(__FILE__).'/include/mail.inc.php');
require(dirname(__FILE__).'/include/members.inc.php');
// require(dirname(__FILE__).'/include/vignettes.inc.php');
require(dirname(__FILE__).'/include/bbcode.inc.php');
require(dirname(__FILE__).'/include/visites.inc.php');

/* Début de la mise en cache */
/*
$urldemandee=$_SERVER['REQUEST_URI'];
$urldemandee=ereg_replace('/','-',$urldemandee);
$fichierCache='cache/cache'.$urldemandee;


if (!IsLogged() && !@filemtime($fichierCache)<time()-(3600*24*360)) {
  exit(require($fichierCache));
}
   ob_start(); 
*/

echo '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="'.$ct_lang.'" xml:lang="'.$ct_lang.'">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta http-equiv="Content-Language" content="'.$ct_lang.'" />
<link href="'.$racine.'/template/style.css" rel="stylesheet" type="text/css" />
<link rel="icon" type="image/png" href="'.$racine.'/images/favicon.png" />
';

if ($ct_title == "CodingTeam.net") {
	echo '<title>CodingTeam.net - '.CODINGTEAM_TOUT_TITLE.'</title>
	<meta name="description" content="CodingTeam : '.CODINGTEAM_TOUT_META.'" />';
} else {
	echo '<title>'.$ct_title.'</title>';
	if (!empty($ct_description)) {
		echo '
		<meta name="description" content="CodingTeam : '.$ct_description.'" />';
	}
}


echo '
<meta name="keywords" content="'.CODINGTEAM_TOUT_KEYWORDS.'" />
';

if ($_SERVER['PHP_SELF'] == '/index.php') {
echo '<link rel="alternate" type="application/rss+xml" title="RSS 2.0" href="'.$racine.'/rss/rss-projets.xml" />
';
}

require(dirname(__FILE__).'/include/javascript.inc.php');

echo '
</head>
<body>';

require(dirname(__FILE__).'/template/menu_gauche_haut.inc.php');
?>