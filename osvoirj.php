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

$code = $_GET['p'];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr">

<head>
<?php
	require_once("config.inc.php");
	require_once("bbcode.inc.php");
	require_once("headers.inc.php");
?>
<title><?php
$ma = mysql_query("SELECT * FROM ct2_os WHERE adresse = '$code' ");
$mb = mysql_fetch_array($ma);
$titre = $mb['titre'];
$desc = $mb['description'];
$numero = $mb['id'];

echo utf8_encode(htmlspecialchars($titre)). "&nbsp;";
?>- CodingTeam.net : Blog</title>
<meta name="description" content="<?php echo utf8_encode(htmlspecialchars($titre)). "&nbsp;-&nbsp;Blog"; ?>" />
</head>
<body>

<?php
$cadreonecat = "os";
include("menus_gauche_haut.php");
?>

   <h2><?php echo utf8_encode(htmlspecialchars($titre)); ?> - Blog</h2>

<div id="BLOGnavcontainer">
<ul id="BLOGnavlist">
<li id="BLOGactive"><a href="<?php echo $racine."/".$code."-blog.html"; ?>" id="BLOGcurrent">Accueil</a></li>
<li><a href="<?php echo $racine."/".$code."-blog-archives.html"; ?>">Archives</a></li>

<li><a href="<?php echo $racine."/".$code."-blog-cat-ID.html"; ?>">Catégorie 1</a></li>

</ul>
</div>


<?php
include("menus_droite_bas.php");
?>

</body>
</html>
