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
 
$ida=$_GET['ida'];
$id=$_GET['idb'];
$FORUMANCREI = 0;
if ($ida == "news") { $cat = CODINGTEAM_FORUM_5; }
if ($ida == "libre") { $cat = CODINGTEAM_FORUM_7; }
if ($ida == "programmation") { $cat = CODINGTEAM_FORUM_9; }
if ($ida == "projets") { $cat = CODINGTEAM_FORUM_11; }
if ($ida == "team") { $cat = CODINGTEAM_FORUM_13; }
if ($ida == "ubunture") { $cat = "Ubuntu Réunion"; } 

$testouille = mysql_query("SELECT * FROM forum_sujet WHERE id='$id' ") or die (mysql_error());
$row = mysql_fetch_array($testouille);
$id = $row['id'];
$titre = htmlentities($row['titre']);
$auteur = $row['auteur'];
$type = $row['type'];
$message = $row['message'];

$msque = mysql_query("SELECT * FROM member WHERE pseudo = '$auteur' ") or die (mysql_error());
$arrq = mysql_fetch_array($msque);
$jid = $arrq['jid']; 
$tvatar = $arrq['avatar'];
$niveau = $arrq['niveau'];

 $cadreonecat = 'communaute';
 $ct_title = $titre.' - CodingTeam.net';
 require(dirname(__FILE__).'/prepend.core.php'); ?>

<?php $sign = bb_parse(utf8_decode($arrq['signature'])); ?>

   <h2><?php echo $titre; ?></h2>
   
<p><?php
$REQvisiteur = mysql_query("SELECT * FROM member WHERE pseudo = '$pseudo' ") or die (mysql_error());
$REQvisiteurS = mysql_fetch_array($REQvisiteur);
$leveltosee = $REQvisiteurS['niveau'];

echo $cat;
if ($type == "postver.gif")
{
echo" - <b><span style=\"color:#ff0000;\">".CODINGTEAM_FORUM_22."</span></b>&nbsp;";
$mavar="0";
} else {
echo" - <a href=\"".$racine."/forumrep,".$ida.",".$id."_".$ct_lang.".html\">".CODINGTEAM_FORUM_23."</a>";
}
if ($leveltosee == "Administrateur" OR utf8_encode($leveltosee) == "Modérateur" OR $leveltosee == "Modérateur") {
echo" - <a href=\"".$racine."/forumsuppr.php?id=".$id."\" style=\"color:#ff0000;font-weight:bold;\">Fermer le sujet</a>  - <a href=\"".$racine."/forumedit,".$id.",".$ida."_".$ct_lang.".html\" style=\"color:#ff0000;\">Modérer le sujet</a>&nbsp;";
echo"- <a href=\"javascript:if(confirm('Voulez vous vraiment supprimer ce message ainsi que toutes ces réponses ? Attention, la discussion sera supprimée définitivement !')) document.location.href='".$racine."/forumdel.php?id=".$id."&amp;type=subject'\" style=\"color:#ff0000;\">Suppr</a>";
}
?></p>

<?php
$nb_membres_page=10;
@$page=$_GET['page'];
	if(@$debut==""){$debut=0;}  
	if(@$page==""){$page=0;} 
	 $debut=$page*$nb_membres_page;
$testouille2 = mysql_query("SELECT * FROM forum_commentaire WHERE sujet='$id' ") or die (mysql_error());
$nb_total=mysql_num_rows($testouille2);  

$select_rep = mysql_query("SELECT * FROM forum_commentaire WHERE sujet='$id' ORDER BY id ASC LIMIT $debut,$nb_membres_page") or die (mysql_error());
$nbrep = mysql_num_rows($select_rep);


?>

<p><?php
	if ($page>0) 
		{
		$precedent=$page-1;
		echo "<a href='".$racine."/forumvoir,".$ida.",".$id.",".$precedent."_".$ct_lang.".html'>".CODINGTEAM_PROJETLIBRE_41."</a> ";
		}
		$i=0;
		$j=1;
	if($nb_total>$nb_membres_page) 
		{
		while($i<($nb_total/$nb_membres_page))
			{
			if($i!=$page)
			{
			echo" <a href='".$racine."/forumvoir,".$ida.",".$id.",".$i."_".$ct_lang.".html'>".$j."</a> ";
			}
			else
			{
			echo" <b>$j</b> ";
			}
		$i++;$j++;
			}
		}
	if($debut+$nb_membres_page<$nb_total) 
		{
		$suivant=$page+1;
		echo " <a href='".$racine."/forumvoir,".$ida.",".$id.",".$suivant."_".$ct_lang.".html'>".CODINGTEAM_PROJETLIBRE_42."</a>";
		}
?></p>

<?php  if(!isset($_GET['page']) OR $_GET['page'] == 0) { ?>
<table><tr>
<td style="width:130px;background-color:#f0f0f0;vertical-align:top;height:200px;"><?php
if(mysql_num_rows(mysql_query("SELECT pseudo FROM member WHERE pseudo = '$auteur' LIMIT 1")) == 0)
{
echo "<b>".$auteur."</b><br /><i>".CODINGTEAM_FORUM_24."</i>";
}
else
{
  if (!empty($jid)) echo '<a href="xmpp:'.$jid.'"><img src="http://presence.jabberfr.org/'.md5($jid).'/image.png" style="border:0px;" /></a> ';
?><a href="<?php echo $racine; ?>/profil,<?php echo $auteur; ?>_<?php echo $ct_lang; ?>.html" style="background:#f0f0f0;"><?php echo $auteur; ?></a><br />
<p style="text-align:center;"><a href="<?php echo(str_replace('../','',$racine."/".$tvatar)); ?>"><img src='<?php echo(str_replace('../','',$forlink.$tvatar)); ?>' style="width:100px;border:0px;" alt="avatar" /></a><br /><b><?php 

if($niveau == "Administrateur") { echo CODINGTEAM_MEMBER_17; }
if(utf8_encode($niveau) == "Modérateur") { echo CODINGTEAM_MEMBER_18; }
if(utf8_encode($niveau) == "Membre Désactivé") { echo CODINGTEAM_MEMBER_19; }
if(utf8_encode($niveau) == "Membre") { echo CODINGTEAM_MEMBER_20; }

?></b></p><?php
}
?>
</td><td style="width:600px;overflow:auto;vertical-align:top;border-bottom: 1px solid #DDDDDD;vertical-align:top;height:200px;">
<p style="margin-left:5px;border-bottom: 1px #8e8e8e dashed;"><?php
if($row['date'] != "")
{
?>
<a href="#<?php echo $FORUMANCREI; ?>" name="<?php echo $FORUMANCREI; ?>" ><i><?php echo $row['date']." - ".$row['heure']; ?></i></a>
<?php
}
else
{
?>
<a href="#<?php echo $FORUMANCREI; ?>" name="<?php echo $FORUMANCREI; ?>" ><i><?php echo CODINGTEAM_FORUM_25; ?></i></a>
<?php
}
?>&nbsp;<?php
if ($type == "postver.gif")
{
echo" - <b><span style=\"color:#ff0000;\">".CODINGTEAM_FORUM_22."</span></b><br />";
}
else
{
if ($pseudo == $auteur) { echo"- <a href=\"".$racine."/forumedit,".$id.",".$ida."_".$ct_lang.".html\">".CODINGTEAM_FORUM_26."</a>"; }
echo "&nbsp;-&nbsp;<a href=\"".$racine."/forumcit,".$ida.",".$id."_".$ct_lang.".html\">".CODINGTEAM_FORUM_27."</a><br />";
}
echo "</p>".bb_parse($message);
if ($sign != "") { echo "<br />_________________<br />".$sign; }
} ?>
</td></tr></table>

<p>&nbsp;</p>

<?php
$nb_membres_page=10;
@$page=$_GET['page'];
	if(@$debut==""){$debut=0;}  
	if(@$page==""){$page=0;} 
	 $debut=$page*$nb_membres_page;
$testouille2 = mysql_query("SELECT * FROM forum_commentaire WHERE sujet='$id' ") or die (mysql_error());
$nb_total=mysql_num_rows($testouille2);  

$select_rep = mysql_query("SELECT * FROM forum_commentaire WHERE sujet='$id' ORDER BY id ASC LIMIT $debut,$nb_membres_page") or die (mysql_error());
$nbrep = mysql_num_rows($select_rep);
while ($row = mysql_fetch_array($select_rep))
{
$FORUMANCREI++;
$idm = $row['id'];
$sujetm = $row['sujet'];
$auteurm = $row['auteur'];
$messagem = $row['message'];

$mysqlrecm = mysql_query("SELECT * FROM member WHERE pseudo = '$auteurm'") or die (mysql_error());
$rowsssm = mysql_fetch_array($mysqlrecm);
$niveau = $rowsssm['niveau'];
$signm = bb_parse(utf8_decode($rowsssm['signature']));
$avatarm = $rowsssm['avatar'];
$jidm = $rowsssm['jid'];
?>
<table><tr>
<td style="width:130px;background-color:#f0f0f0;vertical-align:top;height:200px;"><?php
if(mysql_num_rows($mysqlrecm) == 0)
{
echo "<b>".$auteurm."</b><br /><i>".CODINGTEAM_FORUM_24."</i>";
}
else
{

  if (!empty($jidm)) echo '<a href="xmpp:'.$jidm.'"><img src="http://presence.jabberfr.org/'.md5($jidm).'/image.png" style="border:0px;" /></a> ';
?><a href="<?php echo $racine; ?>/profil,<?php echo $auteurm; ?>_<?php echo $ct_lang; ?>.html" style="background:#f0f0f0;"><?php echo $auteurm; ?></a><br />
<p style="text-align:center;"><a href="<?php echo(str_replace('../','',$racine."/".$avatarm)); ?>"><img src='<?php echo(str_replace('../','',$forlink.$avatarm)); ?>' style="width:100px;border:0px;" alt="avatar" /></a><br /><b><?php

if($niveau == "Administrateur") { echo CODINGTEAM_MEMBER_17; }
if(utf8_encode($niveau) == "Modérateur") { echo CODINGTEAM_MEMBER_18; }
if(utf8_encode($niveau) == "Membre Désactivé") { echo CODINGTEAM_MEMBER_19; }
if(utf8_encode($niveau) == "Membre") { echo CODINGTEAM_MEMBER_20; }
 
?></b></p><?php
}
?>
</td><td style="width:600px;overflow:auto;vertical-align:top;border-bottom: 1px solid #DDDDDD;vertical-align:top;height:200px;">
<p style="margin-left:5px;border-bottom: 1px #8e8e8e dashed;"><?php
if($row['date'] != "")
{
?>
<a href="#<?php echo $FORUMANCREI; ?>" name="<?php echo $FORUMANCREI; ?>" ><i><?php echo $row['date']." - ".$row['heure']; ?></i></a>
<?php
}
else
{
?>
<a href="#<?php echo $FORUMANCREI; ?>" name="<?php echo $FORUMANCREI; ?>" ><i>date non définie</i></a>
<?php
}
?>&nbsp;<?php
if ($type == "postver.gif")
{
echo" - <b><span style=\"color:#ff0000;\">".CODINGTEAM_FORUM_22."</span></b>&nbsp;";
}
else
{
if ($pseudo == $auteurm) { echo"- <a href=\"".$racine."/forumeditrep,".$idm.",".$id.",".$ida."_".$ct_lang.".html\">".CODINGTEAM_FORUM_26."</a>&nbsp;"; }
echo "&nbsp;-&nbsp;<a href=\"".$racine."/forumcitrep,".$ida.",".$id.",".$idm."_".$ct_lang.".html\">".CODINGTEAM_FORUM_27."</a>&nbsp;";
}
if ($leveltosee == "Administrateur" OR utf8_encode($leveltosee) == "Modérateur" OR $leveltosee == "Modérateur") {
echo"- <a href=\"".$racine."/forumeditrep,".$idm.",".$id.",".$ida."_".$ct_lang.".html\" style=\"color:#ff0000;\">Modérer cette réponse</a>&nbsp;";
echo"- <a href=\"javascript:if(confirm('Voulez vous vraiment supprimer ce message ? Attention, il sera supprimé définitivement !')) document.location.href='".$racine."/forumdel.php?id=".$idm."&amp;type=rep'\" style=\"color:#ff0000;\">Suppr</a>";
}
echo "</p>".bb_parse($messagem);
if ($signm != "") { echo "<br />_________________<br />".$signm; }
?>
</td></tr></table>
<br /><br />
<?php
}
?>

<?php
if ($type != "postver.gif")
{
?>
<p>
<b><?php echo" - <a href=\"".$racine."/forumrep,".$ida.",".$id."_".$ct_lang.".html\">".CODINGTEAM_FORUM_28."</a>"; ?></b>
</p>
<?php
}
?>

<p><?php
	if ($page>0) 
		{
		$precedent=$page-1;
		echo "<a href='".$racine."/forumvoir,".$ida.",".$id.",".$precedent."_".$ct_lang.".html'>".CODINGTEAM_PROJETLIBRE_41."</a> ";
		}
		$i=0;
		$j=1;
	if($nb_total>$nb_membres_page) 
		{
		while($i<($nb_total/$nb_membres_page))
			{
			if($i!=$page)
			{
			echo" <a href='".$racine."/forumvoir,".$ida.",".$id.",".$i."_".$ct_lang.".html'>".$j."</a> ";
			}
			else
			{
			echo" <b>$j</b> ";
			}
		$i++;$j++;
			}
		}
	if($debut+$nb_membres_page<$nb_total) 
		{
		$suivant=$page+1;
		echo " <a href='".$racine."/forumvoir,".$ida.",".$id.",".$suivant."_".$ct_lang.".html'>".CODINGTEAM_PROJETLIBRE_42."</a>";
		}
?></p>


<?php require(dirname(__FILE__).'/append.core.php'); ?>