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
 require(dirname(__FILE__).'/include/config.inc.php');

$cadreonecat = "communaute";

$ct_title =  CODINGTEAM_GAUCHE_15.' - CodingTeam.net';
$ct_description = '';

 require(dirname(__FILE__).'/prepend.core.php'); ?>


   <h2><?php echo CODINGTEAM_GAUCHE_15; ?></h2>


<div id="art-logiciel">
<p style="padding-left:30px;">
<a href="<?php echo $racine; ?>/forum_<?php echo $ct_lang; ?>.php" style="background:#f4f4f4;font-weight:bold;"><?php echo CODINGTEAM_FORUM_34; ?></a>
</p>
<p style="padding-left:10px;padding-right:10px;padding-top:5px;">
<b><?php echo CODINGTEAM_FORUM_35; ?></b><br />
<?php echo CODINGTEAM_FORUM_36; ?><b><?php
echo(mysql_num_rows(mysql_query("SELECT * from member")));
?></b><br /><?php echo CODINGTEAM_FORUM_37; ?><b><?php
echo(mysql_num_rows(mysql_query("SELECT * from ct2_os")));
?></b><!-- <?php if(IsLogged()) { ?><br />
Visiteurs : <b><?php
$cp = number_format($compteur,0,',',' '); echo $cp;
?></b><br />Aujourd'hui : <b><?php
 echo $compteur_j; 
?></b><br />Actuellement : <b><?php
echo $compteur_c;
?></b><br />Membres connectés : <b><?php
$mj = mysql_query("SELECT * FROM compteur_membre");
echo mysql_num_rows($mj);
?></b><?php } ?> -->
</p>
<p style="padding-left:10px;padding-right:10px;padding-top:10px;">
<a href="<?php echo $racine; ?>/philosophie_<?php echo $ct_lang; ?>.php" style="background:#f4f4f4;"><?php echo CODINGTEAM_FORUM_38; ?></a>
</p>
</div>

<p>
<?php echo CODINGTEAM_FORUM_39; ?>
</p>

<div style="width:450px;background:#ffffff;border:1px #6DA6E2 dashed;padding:10px;"><p style="padding-left:10px;margin-top:0px;margin-bottom:10px;"><b><?php echo CODINGTEAM_FORUM_40; ?></b></p>
<?php
$newsite = mysql_query("SELECT * FROM ct2_os order by rand() LIMIT 1") or die (mysql_error());
while ($mb = mysql_fetch_array($newsite))
{
$titre = $mb['titre'];
$url = $mb['adresse'];
?>
<?php if ($mb['logo'] != "n/a" AND $mb['logo'] != "http://") { echo"<a href=\"javascript:AfficherImage('".$mb['logo']."')\"><img src=\"".$mb['logo']."\" alt=\"libre open source free software\" style=\"width:90px;height:70px;float:left;border:0px;margin-right:10px;border-right:1px #8e8e8e dashed;margin-right:10px;padding-right:10px;\" /></a>"; } 
 else {
echo"<a href=\"".$racine."/images/404.jpg\"><img src=\"".$racine."/images/404.jpg\" alt=\"libre open source free software\" style=\"width:90px;height:89px;float:left;border:0px;margin-right:10px;border-right:1px #8e8e8e dashed;margin-right:10px;padding-right:10px;\" /></a>"; }
?>
<p>
<b><?php echo utf8_encode(htmlspecialchars($titre)); ?></b><br />
<?php echo CODINGTEAM_PROJETLIBRE_3; ?><b><a href="<?php echo $racine; ?>/profil,<?php echo $mb['auteur']; ?>_<?php echo $ct_lang; ?>.html"><?php echo $mb['auteur']; ?></a></b><br />
<?php echo CODINGTEAM_PROJETLIBRE_5; ?><b><?php 
$coptype = utf8_encode($mb['type']); 
if ($coptype == "Bases de données") { $toto = CODINGTEAM_CATLOG_1; }
if ($coptype == "Administration") { $toto = CODINGTEAM_CATLOG_2; }
if ($coptype == "Sécurité") { $toto = CODINGTEAM_CATLOG_3; }
if ($coptype == "Entreprise et finances") { $toto = CODINGTEAM_CATLOG_4; }
if ($coptype == "Programmation") { $toto = CODINGTEAM_CATLOG_5; }
if ($coptype == "Internet") { $toto = CODINGTEAM_CATLOG_6; }
if ($coptype == "Jeux") { $toto = CODINGTEAM_CATLOG_7; }
if ($coptype == "Bureau") { $toto = CODINGTEAM_CATLOG_8; }
if ($coptype == "Multimédia") { $toto = CODINGTEAM_CATLOG_9; }
if ($coptype == "Image et graphisme") { $toto = CODINGTEAM_CATLOG_10; }
if ($coptype == "Matériel") { $toto = CODINGTEAM_CATLOG_11; }
if ($coptype == "Calcul") { $toto = CODINGTEAM_CATLOG_12; }
if ($coptype == "CAO") { $toto = CODINGTEAM_CATLOG_13; }
if ($coptype == "Systèmes d'exploitation") { $toto = CODINGTEAM_CATLOG_14; }
if ($coptype == "Autre") { $toto = CODINGTEAM_CATLOG_15; }
echo $toto;
?></b>
</p>
<p>
<?php echo CODINGTEAM_PROJETLIBRE_4; ?><b><?php echo $mb['date']." @ ".$mb['heure']; ?></b><br />
<a href="<?php echo $racine."/".$url."-aff_".$ct_lang.".html"; ?>">http://<?php echo $url; ?>.codingteam.net</a>
</p>
<p style="float:right;"><a href="<?php echo $racine; ?>/osadd_<?php echo $ct_lang; ?>.php">Ajouter votre projet</a></p>
<?php } ?>
</p>
</div>

<p>&nbsp;</p>
  <h3><?php echo CODINGTEAM_FORUM_41; ?></h3>

<?php
$stak = mysql_query("SELECT * FROM forum_sujet ORDER BY id DESC LIMIT 10");
while($rowi = mysql_fetch_array($stak))
{
$ida = $rowi['id'];
$id = $rowi['cat'];
if ($id == "news") { $cat = CODINGTEAM_FORUM_5; }
if ($id == "libre") { $cat = CODINGTEAM_FORUM_7; }
if ($id == "programmation") { $cat = CODINGTEAM_FORUM_9; }
if ($id == "projets") { $cat = CODINGTEAM_FORUM_11; }
if ($id == "team") { $cat = CODINGTEAM_FORUM_13; }
if ($id == "ubunture") { $cat = "Ubuntu Réunion"; } 
?>
»&nbsp;<a href="<?php echo $racine."/forumvoir,".$id.",".$ida."_".$ct_lang.".html"; ?>" style="font-weight:bold;font-size:1.2em;"><?php echo(htmlentities($rowi['titre'])); ?></a><br />
<i><span class="indexactus-date"><?php echo $rowi['date']." @ ".$rowi['heure']." - <b>".$cat;
?></b></span></i><br />
<?php
}
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
