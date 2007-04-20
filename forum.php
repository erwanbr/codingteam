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
 
 $cadreonecat = 'communaute';
 $ct_title = CODINGTEAM_GAUCHE_28.' - CodingTeam.net';
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo CODINGTEAM_GAUCHE_28; ?></h2>

<?php echo '<a href="'.$racine.'/rss/rss-forum.xml"><img src="'.$racine.'/images/rss.png" alt="rss syndication" style="border:0px;" /></a>'; ?>

<table>
<tr>
<td style="width:350px;border-right:1px #8e8e8e dotted;"><b><?php echo CODINGTEAM_FORUM_1; ?></b></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;"><b><?php echo CODINGTEAM_FORUM_2; ?></b></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;"><b><?php echo CODINGTEAM_FORUM_3; ?></b></td>
<td style="width:150px;padding-left:15px;"><b><?php echo CODINGTEAM_FORUM_4; ?></b></td>
</tr>

<?php

function ObtainLastPost($cattosearch) {
$select_rep = mysql_query("SELECT * FROM forum_sujet WHERE cat='$cattosearch' ORDER BY id DESC LIMIT 1") or die (mysql_error());
if (mysql_num_rows($select_rep) != "0") {
while ($row = mysql_fetch_array($select_rep)) { $author = $row['auteur']; } }
return $author;
}

function ObtainNbPost($cattosearch) {
$select_rep = mysql_query("SELECT * FROM forum_sujet WHERE cat='$cattosearch' ") or die (mysql_error());
$nbrep = mysql_num_rows($select_rep);

$total = 0;

$sel = mysql_query("SELECT * FROM forum_sujet WHERE cat='$cattosearch' ") or die (mysql_error());
$i=0;
//$totalpages[0]=$nbrep;
$totalpages[0]=0;
while($rara = mysql_fetch_array($sel))
{
$i++;

$ide = $rara['id'];
$sele = mysql_query("SELECT * FROM forum_commentaire WHERE sujet='$ide' ");
$raz = mysql_num_rows($sele);
$totalpages[$i] = $raz;

if($totalpages[$i] == "") { $totalpages[$i]=0; }

$total = $total + $totalpages[$i];
}
$total = $total + $nbrep;
return $total;
}

function ObtainNbSubject($cattosearch) {
$select_rep = mysql_query("SELECT * FROM forum_sujet WHERE cat='$cattosearch' ") or die (mysql_error());
return $nbrep = mysql_num_rows($select_rep);
}

?>

<tr>
<td style="width:350px;border-right:1px #8e8e8e dotted;background:#ffffff;padding:5px;"><a href="<?php echo $racine; ?>/forum,news_<?php echo $ct_lang; ?>.html"><?php echo CODINGTEAM_FORUM_5; ?></a><br />
<i><?php echo CODINGTEAM_FORUM_6; ?></i></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;background:#ffffff;"><b><?php
$a = ObtainNbSubject("news");
echo $a;
?></b></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;background:#ffffff;"><b><?php
$b = ObtainNbPost("news");
echo $b;
$z1 = $a + $b;
?></b></td>
<td style="width:150px;padding-left:15px;background:#ffffff;"><?php
echo "<a href=\"".$racine."/profil,".ObtainLastPost("news")."_".$ct_lang.".html\">".ObtainLastPost("news")."</a>";
?></td>
</tr>

<tr>
<td style="width:350px;border-right:1px #8e8e8e dotted;background:#f0f0f0;padding:5px;"><a href="<?php echo $racine; ?>/forum,libre_<?php echo $ct_lang; ?>.html" style="background:#f0f0f0;"><?php echo CODINGTEAM_FORUM_7; ?></a><br />
<i><?php echo CODINGTEAM_FORUM_8; ?></i></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;background:#f0f0f0;"><b><?php
$a2 = ObtainNbSubject("libre");
echo $a2;
?></b></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;background:#f0f0f0;"><b><?php
$b2 = ObtainNbPost("libre");
echo $b2;
$z2 = $z1 + $a2 + $b2;
?></b></td>
<td style="width:150px;padding-left:15px;background:#f0f0f0;"><?php
echo "<a href=\"".$racine."/profil,".ObtainLastPost("libre")."_".$ct_lang.".html\" style=\"background:#f0f0f0;\">".ObtainLastPost("libre")."</a>";
?></td>
</tr>

<tr>
<td style="width:350px;border-right:1px #8e8e8e dotted;background:#ffffff;padding:5px;"><a href="<?php echo $racine; ?>/forum,programmation_<?php echo $ct_lang; ?>.html"><?php echo CODINGTEAM_FORUM_9; ?></a><br />
<i><?php echo CODINGTEAM_FORUM_10; ?></i></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;background:#ffffff;"><b><?php
$a3 = ObtainNbSubject("programmation");
echo $a3;
?></b></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;background:#ffffff;"><b><?php
$b3 = ObtainNbPost("programmation");
echo $b3;
$z3 = $z2 + $a3 + $b3;
?></b></td>
<td style="width:150px;padding-left:15px;background:#ffffff;"><?php
echo "<a href=\"".$racine."/profil,".ObtainLastPost("programmation")."_".$ct_lang.".html\">".ObtainLastPost("programmation")."</a>";
?></td>
</tr>

<?php $z4 = $z3; ?>

<tr>
<td style="width:350px;border-right:1px #8e8e8e dotted;background:#ffffff;padding:5px;"><a href="<?php echo $racine; ?>/forum,projets_<?php echo $ct_lang; ?>.html"><?php echo CODINGTEAM_FORUM_11; ?></a><br />
<i><?php echo CODINGTEAM_FORUM_12; ?></i></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;background:#ffffff;"><b><?php
$a5 = ObtainNbSubject("projets");
echo $a5;
?></b></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;background:#ffffff;"><b><?php
$b5 = ObtainNbPost("projets");
echo $b5;
$z5 = $z4 + $a5 + $b5;
?></b></td>
<td style="width:150px;padding-left:15px;background:#ffffff;"><?php
echo "<a href=\"".$racine."/profil,".ObtainLastPost("projets")."_".$ct_lang.".html\">".ObtainLastPost("projets")."</a>";
?></td>
</tr>

<tr>
<td style="width:350px;border-right:1px #8e8e8e dotted;background:#f0f0f0;padding:5px;"><a href="<?php echo $racine; ?>/forum,team_<?php echo $ct_lang; ?>.html" style="background:#f0f0f0;"><?php echo CODINGTEAM_FORUM_13; ?></a><br />
<i><?php echo CODINGTEAM_FORUM_14; ?></i></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;background:#f0f0f0;"><b><?php
$a6 = ObtainNbSubject("logiciels");
echo $a6;
?></b></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;background:#f0f0f0;"><b><?php
$b6 = ObtainNbPost("logiciels");
echo $b6;
$z6 = $z5 + $a6 + $b6;
?></b></td>
<td style="width:150px;padding-left:15px;background:#f0f0f0;"><?php
echo "<a href=\"".$racine."/profil,".ObtainLastPost("logiciels")."_".$ct_lang.".html\" style=\"background:#f0f0f0;\">".ObtainLastPost("logiciels")."</a>";
?></td>
</tr>

<tr>
<td style="width:350px;border-right:1px #8e8e8e dotted;background:#ffffff;padding:5px;"><a href="<?php echo $racine; ?>/forum,ubunture_<?php echo $ct_lang; ?>.html">Ubuntu Réunion</a><br />
<i><a href="http://www.ubuntu-re.org">http://www.ubuntu-re.org</a></i></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;background:#ffffff;"><b><?php
$a7 = ObtainNbSubject("ubunture");
echo $a7;
?></b></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;background:#ffffff;"><b><?php
$b7 = ObtainNbPost("ubunture");
echo $b7;
$z7 = $z6 + $a7 + $b7;
?></b></td>
<td style="width:150px;padding-left:15px;background:#ffffff;"><?php
echo "<a href=\"".$racine."/profil,".ObtainLastPost("ubunture")."_".$ct_lang.".html\">".ObtainLastPost("ubunture")."</a>";
?></td>
</tr>

</table>

<p style="border-top:1px #8e8e8e dashed;padding-left:5px;margin-right:15px;">
<?php echo CODINGTEAM_FORUM_15; ?><b><?php echo $a + $a1 + $a2 + $a3 + $a4 + $a5 + $a6 + $a7; ?></b><br />
<?php echo CODINGTEAM_FORUM_16; ?><b><?php echo $z7; ?></b>
</p>


<?php if (!IsLogged()) { ?>
<p>&nbsp;</p>
<div style="text-align:center;">
<IFRAME SRC="http://www.allosponsor.com/cgi-bin/iframe_sponsor.eur?num_site_aff=18176" FRAMEBORDER="0" width="467" height="60" SCROLLING="no"></IFRAME>
<br />
<a href="http://www.allosponsor.com/accueil.php?ref=13198" target="_blank">AlloSponsor</a>
</div>
<?php } ?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>