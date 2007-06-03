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

function AfficheLigneForum($nom, $titre, $desc, $ct_lang) {
static $bgcolor = "#f0f0f0";
if ($bgcolor == "#ffffff")
  $bgcolor = "#f0f0f0";
else
  $bgcolor = "#ffffff";
?>
<tr>
<td style="width:350px;border-right:1px #8e8e8e dotted;background:<?php echo $bgcolor; ?>;padding:5px;"><a href="<?php echo $racine; ?>/forum,<?php echo $nom; ?>_<?php echo $ct_lang; ?>.html"><?php echo $titre; ?></a><br />
<i><?php echo $desc; ?></i></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;background: <?php echo $bgcolor;?>;"><b><?php
echo $nbSubject = ObtainNbSubject($nom);

?></b></td>
<td style="width:100px;border-right:1px #8e8e8e dotted;padding-left:15px;background:<?php echo $bgcolor;?>;"><b><?php
echo $nbPost = ObtainNbPost($nom);
?></b></td>
<td style="width:150px;padding-left:15px;background:<?php echo $bgcolor;?>;"><?php
$lastPost = ObtainLastPost($nom);
echo "<a href=\"".$racine."/profil,".$lastPost."_".$ct_lang.".html\">".$lastPost."</a>";
?></td>
</tr>

<?php
return array($nbSubject, $nbPost);
}
$totalSubjects = 0;
$totalPosts = 0;
$ret = AfficheLigneForum("news", CODINGTEAM_FORUM_5, CODINGTEAM_FORUM_6, $ct_lang);
$totalSubjects += $ret[0];
$totalPosts += $ret[1];
$ret = AfficheLigneForum("libre", CODINGTEAM_FORUM_7, CODINGTEAM_FORUM_8, $ct_lang);
$totalSubjects += $ret[0];
$totalPosts += $ret[1];
$ret = AfficheLigneForum("programmation", CODINGTEAM_FORUM_9, CODINGTEAM_FORUM_10, $ct_lang);
$totalSubjects += $ret[0];
$totalPosts += $ret[1];
$ret = AfficheLigneForum("projets", CODINGTEAM_FORUM_11, CODINGTEAM_FORUM_12, $ct_lang);
$totalSubjects += $ret[0];
$totalPosts += $ret[1];
$ret = AfficheLigneForum("ubunture", "Ubuntu Réunion", '<a href="http://www.ubuntu-re.org">http://www.ubuntu-re.org</a>', $ct_lang);
$totalSubjects += $ret[0];
$totalPosts += $ret[1];
?>

</table>

<p style="border-top:1px #8e8e8e dashed;padding-left:5px;margin-right:15px;">
<?php echo CODINGTEAM_FORUM_15; ?><b><?php echo $totalSubjects; ?></b><br />
<?php echo CODINGTEAM_FORUM_16; ?><b><?php echo $totalPosts; ?></b>
</p>

<?php require(dirname(__FILE__).'/append.core.php'); ?>