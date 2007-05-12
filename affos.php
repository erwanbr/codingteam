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

$cadreonecat = "index2";
$codeA = $_GET['id'];

if ($codeA == 1) { $cat = CODINGTEAM_CATLOG_1; }
if ($codeA == 2) { $cat = CODINGTEAM_CATLOG_2; }
if ($codeA == 3) { $cat = CODINGTEAM_CATLOG_3; }
if ($codeA == 4) { $cat = CODINGTEAM_CATLOG_4; }
if ($codeA == 5) { $cat = CODINGTEAM_CATLOG_5; }
if ($codeA == 6) { $cat = CODINGTEAM_CATLOG_6; }
if ($codeA == 7) { $cat = CODINGTEAM_CATLOG_7; }
if ($codeA == 8) { $cat = CODINGTEAM_CATLOG_8; }
if ($codeA == 9) { $cat = CODINGTEAM_CATLOG_9; }
if ($codeA == 10) { $cat = CODINGTEAM_CATLOG_10; }
if ($codeA == 11) { $cat = CODINGTEAM_CATLOG_11; }
if ($codeA == 12) { $cat = CODINGTEAM_CATLOG_12; }
if ($codeA == 13) { $cat = CODINGTEAM_CATLOG_13; }
if ($codeA == 14) { $cat = CODINGTEAM_CATLOG_14; }
if ($codeA == 15) { $cat = CODINGTEAM_CATLOG_15; }

if ($codeA != 1 && $codeA != 2 && $codeA != 3  && $codeA != 4 && $codeA != 5 && $codeA != 6 && $codeA != 7 && $codeA != 8 && $codeA != 9 && $codeA != 10 && $codeA != 11 && $codeA != 12 && $codeA != 13 && $codeA != 14 && $codeA != 15)
	$cat = $codeA;

$code = "logiciellibre";

$ct_title =  $cat.' - CodingTeam.net';
$ct_description = '';

 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2>Logiciels libres - <?php echo $cat; ?></h2>

<?php
if ($codeA == 1) { $cat2 = "Bases de données"; }
if ($codeA == 2) { $cat2 = "Administration"; }
if ($codeA == 3) { $cat2 = "Sécurité"; }
if ($codeA == 4) { $cat2 = "Entreprise et finances"; }
if ($codeA == 5) { $cat2 = "Programmation"; }
if ($codeA == 6) { $cat2 = "Internet"; }
if ($codeA == 7) { $cat2 = "Jeux"; }
if ($codeA == 8) { $cat2 = "Bureau"; }
if ($codeA == 9) { $cat2 = "Multimédia"; }
if ($codeA == 10) { $cat2 = "Image et graphisme"; }
if ($codeA == 11) { $cat2 = "Matériel"; }
if ($codeA == 12) { $cat2 = "Calcul"; }
if ($codeA == 13) { $cat2 = "CAO"; }
if ($codeA == 14) { $cat2 = "Systèmes d'exploitation"; }
if ($codeA == 15) { $cat2 = "Autre"; }
$cattosearch = utf8_decode(addslashes($cat2));

$nb_total = mysql_num_rows(mysql_query("SELECT * FROM ct2_os WHERE ( type = '$cattosearch' )"));
$nbmbr = 6;
if(!isset($_GET['page']))
{
$debut=0;
$page=0;
}
else
{
$page=$_GET['page'];
$debut=$page*$nbmbr;
}

$newsite = mysql_query("SELECT * FROM ct2_os WHERE ( type = '$cattosearch' ) ORDER BY id DESC LIMIT $debut,$nbmbr") or die (mysql_error());
while ($mb = mysql_fetch_array($newsite))
{
$titre = $mb['titre'];
$url = $mb['adresse'];
?>
<p>
<?php if ($mb['logo'] != "n/a" AND $mb['logo'] != "http://") { echo"<a href=\"".$mb['logo']."\"><img src=\"".$mb['logo']."\" alt=\"libre open source free software\" style=\"width:90px;height:70px;float:left;border:0px;margin-right:10px;border-right:1px #8e8e8e dashed;margin-right:10px;padding-right:10px;\" /></a>"; } 
 else {
echo"<a href=\"".$racine."/images/404.jpg\"><img src=\"".$racine."/images/404.jpg\" alt=\"libre open source free software\" style=\"width:90px;height:89px;float:left;border:0px;margin-right:10px;border-right:1px #8e8e8e dashed;margin-right:10px;padding-right:10px;\" /></a>"; }
?>
<p>
<b><?php echo utf8_encode(htmlspecialchars($titre)); ?></b><br />
<?php echo CODINGTEAM_PROJETLIBRE_3; ?><b><a href="<?php echo $racine; ?>/profil,<?php echo $mb['auteur']; ?>.html"><?php echo $mb['auteur']; ?></a></b><br />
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
<a href="<?php echo $forlink."/".$url."-aff_".$ct_lang.".html"; ?>">http://<?php echo $url; ?>.codingteam.net</a>
</p>
<p>&nbsp;</p>
<?php
}
?>

<?php
if ($page>0) 
	{
	$precedent=$page-1;
	echo "<a href=\"".$racine."/".$code."-".$codeA."-".$precedent."_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_41."</a>&nbsp;";
	}
	$i=0;
	$j=1;
if($nb_total>$nbmbr) 
	{
	while($i<($nb_total/$nbmbr))
		{
		if($i!=$page)
		{
		echo"&nbsp;<a href=\"".$racine."/".$code."-".$codeA."-".$i."_".$ct_lang.".html\">$j</a>&nbsp;";
		}
		else
		{
		echo"&nbsp;<b>$j</b>&nbsp;";
		}
	$i++;$j++;
	}
	}
if($debut+$nbmbr<$nb_total) 
	{
	$suivant=$page+1;
	echo "&nbsp;<a href=\"".$racine."/".$code."-".$codeA."-".$suivant."_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_42."</a>";
	}
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>