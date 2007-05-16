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
/* $urldemandee=$_SERVER['REQUEST_URI'];
$urldemandee=ereg_replace('/','-',$urldemandee);
$fichierCache="cache/cache".$urldemandee;
if (@filemtime($fichierCache)<time()-(3600*24*360)) {
   ob_start(); */ 

header("Content-Type: text/xml;charset=utf-8");
require_once("../include/config.inc.php");
require_once("../include/bbcode.inc.php");


echo '<codingteam>
<codingteam-name>CodingTeam</codingteam-name>
<codingteam-url>'.$racine.'</codingteam-url>
<codingteam-version>'.file_get_contents('../VERSION').'</codingteam-version>
<codingteam-xmlversion>1.0</codingteam-xmlversion>
<codingteam-project>
';

  $id = $_GET['p'];
  $newsite = mysql_query("SELECT * FROM ct2_os WHERE adresse = '$id' LIMIT 1") or die (mysql_error());
  while ($row = mysql_fetch_array($newsite))
    {
$dd = explode('/',$row['date']);
$dc = explode(':',$row['heure']);

echo '
<project>

<project-basic>
	<project-title>'.htmlspecialchars(utf8_encode($row['titre'])).'</project-title>
	<project-author>'.$row['auteur'].'</project-author>
	<project-date-rfc>'.date(DATE_RFC822, mktime($dc[0], $dc[1], $dc[2], $dd[1], $dd[0], $dd[2])).'</project-date-rfc>
	<project-date>'.$dd[2].'-'.$dd[1].'-'.$dd[0].' '.$dc[0].':'.$dc[1].':'.$dc[2].'</project-date>
</project-basic>

<project-info>
	<project-license>'.$row['license'].'</project-license>
	<project-lang>'.substr($row['langage'], 0, strlen($row['langage'])-2).'</project-lang>
</project-info>

<project-url>
	<project-home-url>http://'.$row['adresse'].'.codingteam.net</project-home-url>
	<project-download-url>http://'.$racine.'/'.$row['adresse'].'-down.html</project-download-url>
	<project-description-url>http://'.$racine.'/'.$row['adresse'].'-index.html</project-description-url>
	<project-wiki-url>http://'.$racine.'/'.$row['adresse'].'-doc.html</project-wiki-url>
	<project-news-url>http://'.$racine.'/'.$row['adresse'].'-actus.html</project-news-url>
	<project-screenshot-url>http://'.$racine.'/'.$row['adresse'].'-screen.html</project-screenshot-url>
	<project-svn-url>http://'.$racine.'/'.$row['adresse'].'-code.html</project-svn-url>
	<project-bug-url>http://'.$racine.'/'.$row['adresse'].'-bugs.html</project-bug-url>
	<project-todo-url>http://'.$racine.'/'.$row['adresse'].'-todo.html</project-todo-url>
	<project-l10n-url>http://'.$racine.'/'.$row['adresse'].'-trad.html</project-l10n-url>
	<project-forum-url>http://'.$racine.'/'.$row['adresse'].'-com.html</project-forum-url>
</project-url>

<project-description>'.htmlspecialchars(bb_parse($row['description'])).'</project-description>

</project>
';
    }

echo '
</codingteam-project>
</codingteam>';

/*   $contenuCache = ob_get_contents();
   ob_end_flush();
   $fd = fopen($fichierCache, "w");
   if ($fd) {
      fwrite($fd,$contenuCache);
      fclose($fd);
     }
} else {
  include ($fichierCache);
} */
?>