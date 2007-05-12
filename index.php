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
 
 $code2 = 'OUI';
 $cadreonecat = 'codingteam_index';
 $ct_title = 'CodingTeam.net';
 require(dirname(__FILE__).'/prepend.core.php'); ?>

  <h3>CodingTeam</h3>
<h4><?php echo CODINGTEAM_ACCUEIL_SLOGAN; ?></h4>

<div class="rubindextitle"><?php echo CODINGTEAM_ACCUEIL_TITLE1; ?></div>
<div class="indexactus">
<p><?php
$actus = mysql_query("SELECT * FROM ct2_os_actu ORDER BY id DESC LIMIT 1") or die (mysql_error());
while ($row = mysql_fetch_array($actus))
{
$idfoutu = $row['id'];
$pr = $row['projet'];
$txt = $row['texte'];

$projet = mysql_query("SELECT * FROM ct2_os WHERE id = '$pr' LIMIT 1");
$rowa = mysql_fetch_array($projet);
$nomprojet = $rowa['titre'];
$adr = $rowa['adresse'];
?>
<a href="<?php echo $racine; ?>/<?php echo $adr; ?>-actus_<?php echo $ct_lang; ?>.html"><?php echo utf8_encode(htmlspecialchars($row['titre'])); ?></a><br />
<span class="indexactus-date"><?php echo $row['date']; ?> à <?php echo $row['heure']; ?> - <b><?php echo utf8_encode(htmlspecialchars($nomprojet)); ?></b></span><br />
<?php
echo bb_parse(tronque($txt,300));
?>
</p>
<?php
}
?>
<div class="indexactus-droite">
<b><?php echo CODINGTEAM_ACCUEIL_TITLE2; ?></b><br />
<?php
$nbtshirt=4;
$nomtshirt[0]="<a href=\"http://www.spreadshirt.net/shop.php?article_id=4170535\" style=\"text-decoration:none;color:#000000;font-size:11px;\"><img src=\"".$racine."/images/572607_4696813_1_small.jpg\" style=\"float:left;margin-right:5px;border:0px;\" alt=\"tshirt codingteam t shirt\" /><i>16.90 €</i><br />".CODINGTEAM_ACCUEIL_TEXT4."<br />S, M, L, XL, XXL, XXXL</a><br />";
$nomtshirt[1]="<a href=\"http://www.spreadshirt.net/shop.php?article_id=4170536\" style=\"text-decoration:none;color:#000000;font-size:11px;\"><img src=\"".$racine."/images/572607_4696814_1_small.jpg\" style=\"float:left;margin-right:5px;border:0px;\" alt=\"tshirt codingteam t shirt\" /><i>19.90 €</i><br />".CODINGTEAM_ACCUEIL_TEXT4."<br />M, L, XL, XXL</a><br />";
$nomtshirt[2]="<a href=\"http://www.spreadshirt.net/shop.php?article_id=4170537\" style=\"text-decoration:none;color:#000000;font-size:11px;\"><img src=\"".$racine."/images/572607_4696815_1_small.jpg\" style=\"float:left;margin-right:5px;border:0px;\" alt=\"tshirt codingteam t shirt\" /><i>11.90 €</i><br />".CODINGTEAM_ACCUEIL_TEXT4."<br />S, M, L, XL, XXL</a><br />";
$nomtshirt[3]="<a href=\"http://www.spreadshirt.net/shop.php?article_id=4328352\" style=\"text-decoration:none;color:#000000;font-size:11px;\"><img src=\"".$racine."/images/572607_4877718_1_small.jpg\" style=\"float:left;margin-right:5px;border:0px;\" alt=\"tshirt codingteam t shirt\" /><i>13.40 €</i><br />".CODINGTEAM_ACCUEIL_TEXT4."<br />".CODINGTEAM_ACCUEIL_TEXT5."</a><br />";
$nomtshirt[4]="<a href=\"http://www.spreadshirt.net/shop.php?article_id=4330531\" style=\"text-decoration:none;color:#000000;font-size:11px;\"><img src=\"".$racine."/images/572607_4880181_1_small.jpg\" style=\"float:left;margin-right:5px;border:0px;\" alt=\"tshirt codingteam t shirt\" /><i>10.00 €</i><br />".CODINGTEAM_ACCUEIL_TEXT4."<br />".CODINGTEAM_ACCUEIL_TEXT5."</a><br />";

srand((double)microtime()*1000000);
$tshirtfinal=rand(0,$nbtshirt);

echo $nomtshirt[$tshirtfinal];
?>
<br /><a href="http://163444.spreadshirt.net/">» <?php echo CODINGTEAM_ACCUEIL_TITLE3; ?></a>
</div>
<?php
$actus = mysql_query("SELECT * FROM ct2_os_actu WHERE id != '$idfoutu' ORDER BY id DESC LIMIT 4") or die (mysql_error());
while ($row = mysql_fetch_array($actus))
{
$pr = $row['projet'];

$projet = mysql_query("SELECT * FROM ct2_os WHERE id = '$pr' LIMIT 1");
$rowa = mysql_fetch_array($projet);
$adr = $rowa['adresse'];
?>
<p class="indexactus-litle">
<a href="<?php echo $racine; ?>/<?php echo $adr; ?>-actus_<?php echo $ct_lang; ?>.html"><?php echo utf8_encode(htmlspecialchars($row['titre'])); ?></a><br />
</p>
<?php
}
?>
</div>

<div class="rubindextitle"><?php echo CODINGTEAM_ACCUEIL_TITLE4; ?></div>


  <div class="index-actus">
<table>
<tr>
<td style="width:250px;border-right:1px #8e8e8e solid;">
 <a href="logiciellibre-1_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_1; ?></a><br />
 <a href="logiciellibre-2_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_2; ?></a><br />
 <a href="logiciellibre-3_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_3; ?></a><br />
 <a href="logiciellibre-4_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_4; ?></a><br />
 <a href="logiciellibre-5_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_5; ?></a>
</td>
<td style="width:250px;border-right:1px #8e8e8e solid;">
 <a href="logiciellibre-6_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_6; ?></a><br />
 <a href="logiciellibre-7_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_7; ?></a><br />
 <a href="logiciellibre-8_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_8; ?></a><br />
 <a href="logiciellibre-9_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_9; ?></a><br />
 <a href="logiciellibre-10_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_10; ?></a>
</td>
<td style="width:220px;">
 <a href="logiciellibre-11_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_11; ?></a><br />
 <a href="logiciellibre-12_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_12; ?></a><br />
 <a href="logiciellibre-13_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_13; ?></a><br />
 <a href="logiciellibre-14_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_14; ?></a><br />
 <a href="logiciellibre-15_<?php echo $ct_lang; ?>.html" class="projets-cat-lien"><?php echo CODINGTEAM_CATLOG_15; ?></a>
  
</td>
</tr>
</table>

  </div>

<table style="margin-top:10px;">
<tr>
<td style="width:250px;border-right:1px #8e8e8e solid;">
    <b><?php echo CODINGTEAM_ACCUEIL_TITLE5; ?></b><br />
<?php
$actus = mysql_query("SELECT * FROM ct2_os_nb GROUP BY projet ORDER BY sum(nb) DESC LIMIT 4") or die (mysql_error());
$i = 0;
while ($row = mysql_fetch_array($actus))
{
$i++;
$pr = $row['projet'];

$projet = mysql_query("SELECT * FROM ct2_os WHERE id = '$pr'");
$rowa = mysql_fetch_array($projet);
$adr = $rowa['adresse'];
$nam =  $rowa['titre'];
?>
    <p><a href="<?php echo $racine."/".$adr; ?>-aff_<?php echo $ct_lang; ?>.html" style="text-decoration:none;"><span class="propose2"><?php echo utf8_encode(htmlspecialchars($nam)); ?></span></a></p>    
<?php
}
?>

</td>
<td style="width:480px;">
<div style="margin:20px;border: 1px #6DA6E2 dashed;background:#f4f4f4;">
<p style="padding-left:30px;font-weight:bold;text-transform:uppercase;"><?php echo CODINGTEAM_ACCUEIL_TEXT1; ?></p>
<table><tr>
<td style="padding-left:20px;width:130px;vertical-align:top;"><a href="<?php echo $racine; ?>/osadd_<?php echo $ct_lang; ?>.php" style="background:#f4f4f4;"><?php echo CODINGTEAM_ACCUEIL_TEXT2; ?></a></td>
<td style="border-left:1px #8e8e8e dashed;padding-left:10px;"><i><?php echo CODINGTEAM_ACCUEIL_TEXT3; ?></i></td>
</tr></table>
</div>
</td>
</tr>
</table>

<div style="float:right;padding:5px;margin:10px;border:1px #ABDEF6 dotted;background:#f4f4f4;">
<a href="<?php echo $racine; ?>/forumvoir,news,87_<?php echo $ct_lang; ?>.html" style="font-weight:bold;"><?php echo CODINGTEAM_BAS_8; ?></a>
</div>

<?php require(dirname(__FILE__).'/append.core.php'); ?>