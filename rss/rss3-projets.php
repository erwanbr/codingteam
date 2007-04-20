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
$id = $_GET['id'];
$urldemandee=$_SERVER['REQUEST_URI'];
$urldemandee=ereg_replace('/','-',$urldemandee);
$fichierCache="cache/cache".$urldemandee;
if (@filemtime($fichierCache)<time()-(3600*24*360)) {
   ob_start(); 

header("Content-Type: text/xml;charset=utf-8");
require_once("../include/config.inc.php");
require_once("../include/bbcode.inc.php");

$NAW = mysql_query("SELECT * FROM ct2_os WHERE id = '$id' LIMIT 1") or die (mysql_error());
$NAWR = mysql_fetch_array($NAW);

echo '<rss version="2.0">
<channel>
<title>CodingTeam - '.htmlspecialchars(utf8_encode($NAWR['titre'])).'</title>
<link>http://'.$NAWR['adresse'].'.codingteam.net</link>
<description>Les derniers rapports de bug de '.htmlspecialchars(utf8_encode($NAWR['titre'])).' sur CodingTeam.</description>
<language>fr-FR</language>
';

  $newsite = mysql_query("SELECT * FROM ct2_os_bug WHERE projet = '$id' ORDER BY id DESC LIMIT 5") or die (mysql_error());
  while ($row = mysql_fetch_array($newsite))
    {
$dd = explode('/',$row['date']);
$dc = explode(':',$row['heure']);

echo '
<item>
<title>'.htmlspecialchars(utf8_encode($row['titre'])).'</title>
<link>http://'.$NAWR['adresse'].'.codingteam.net</link>
<pubDate>'.date(DATE_RFC822, mktime($dc[0], $dc[1], $dc[2], $dd[1], $dd[0], $dd[2])).'</pubDate>
<description>'.htmlspecialchars(bb_parse($row['message'])).'</description>
<author>'.$row['auteur'].'</author>
</item>
';
    }

echo '
</channel>
</rss>';

   $contenuCache = ob_get_contents();
   ob_end_flush();
   $fd = fopen($fichierCache, "w");
   if ($fd) {
      fwrite($fd,$contenuCache);
      fclose($fd);
     }
} else {
  include ($fichierCache);
}
?>
