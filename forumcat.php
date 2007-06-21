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
 
$id=$_GET['id'];
if ($id == "news") { $cat = CODINGTEAM_FORUM_5; }
elseif ($id == "libre") { $cat = CODINGTEAM_FORUM_7; }
elseif ($id == "programmation") { $cat = CODINGTEAM_FORUM_9; }
elseif ($id == "projets") { $cat = CODINGTEAM_FORUM_11; }
elseif ($id == "team") { $cat = CODINGTEAM_FORUM_13; }
elseif ($id == "ubunture") { $cat = "Ubuntu Réunion"; }
else {
	require('include/erreurs.inc.php');
	GenerateErrorPage ("404","Not Found",$txt);
	exit();
} 
 
 $cadreonecat = 'communaute';
 $ct_title = $cat.' - '.CODINGTEAM_GAUCHE_28.' - CodingTeam.net';
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo $cat; ?></h2>
   
<?php
echo"<p><a href='".$racine."/forumadd,".$id."_".$ct_lang.".html'>".CODINGTEAM_FORUM_20."</a>&nbsp;</p>";
?>


<table>
<tr>
<td style="width:450px;border-right:1px #8e8e8e dotted;"><b><?php echo CODINGTEAM_FORUM_17; ?></b></td>
<td style="width:150px;border-right:1px #8e8e8e dotted;padding-left:15px;"><b><?php echo CODINGTEAM_FORUM_18; ?></b></td>
<td style="width:100px;padding-left:15px;"><b><?php echo CODINGTEAM_FORUM_19; ?></b></td>
</tr>

<?php
$i=0;
$nb_post_page=15;
@$page=$_GET['page'];
	if(@$debut==""){$debut=0;}  
	if(@$page==""){$page=0;}  
	 $debut=$page*$nb_post_page;
$testouille = mysql_query("SELECT * FROM forum_sujet WHERE cat='$id' ") or die (mysql_error());
$nb_total=mysql_num_rows($testouille);  
$req = mysql_query("SELECT * FROM forum_sujet WHERE cat='$id' ORDER BY ID DESC LIMIT $debut,$nb_post_page");
$req_verif = mysql_num_rows($req);
$testouille = mysql_query("SELECT * FROM member WHERE pseudo='$pseudo'") or die (mysql_error());
$row = mysql_fetch_array($testouille);
$member_niv = $row['niveau'];
while ($row = mysql_fetch_array($req))
{
$titre = $row['titre'];
$auteur = $row['auteur'];
$type = $row['type'];
$ida = $row['id'];
$select_rep = mysql_query("SELECT * FROM forum_commentaire WHERE sujet='$ida'") or die (mysql_error());
$nbrep = mysql_num_rows($select_rep);
$max_caracteres=100;
if (strlen($titre) > $max_caracteres)
  {
$titre = substr($titre, 0, $max_caracteres);
$position_espace = strrpos($titre, " ");
$titre = substr($titre, 0, $position_espace);
$titre = $titre."...";
  }

if ($i & 1) { $couleur="#f0f0f0"; } else { $couleur="#ffffff"; }
?>
<tr>

<td style="width:450px;border-right:1px #8e8e8e dotted;padding:5px;background:<?php echo $couleur; ?>;"><?php
if ($type == "postver.gif")
{
echo "<b>".CODINGTEAM_FORUM_21."</b>&nbsp;";
}
?><a href="<?php echo $racine."/forumvoir,".$id.",".$ida."_".$ct_lang.".html"; ?>" style="background:<?php echo $couleur; ?>;"><?php echo utf8_encode(htmlentities($titre)); ?></a><br /><?php
if ($row['date'] != "") {
echo "<i>".$row['date']." - ".$row['heure']."</i>";
}
?></td>
<td style="width:150px;border-right:1px #8e8e8e dotted;padding-left:15px;background:<?php echo $couleur; ?>;"><a href="<?php echo $racine; ?>/profil,<?php echo $auteur; ?>_<?php echo $ct_lang; ?>.html" style="background:<?php echo $couleur; ?>;"><?php echo $auteur; ?></a></td>
<td style="width:100px;padding-left:15px;background:<?php echo $couleur; ?>;"><?php echo $nbrep; ?></td>

</tr>
<?php
$i++;
}
?>
</table>
<?php
	if ($page>0) 
		{
		$precedent=$page-1;
		echo "<a href='".$racine."/forum,".$id.",".$precedent."_".$ct_lang.".html'>".CODINGTEAM_PROJETLIBRE_41."</a> ";
		}
		$i=0;
		$j=1;
	if($nb_total>$nb_post_page) 
		{
		while($i<($nb_total/$nb_post_page))
			{
			if($i!=$page)
			{
			echo" <a href='".$racine."/forum,".$id.",".$i."_".$ct_lang.".html'>$j</a> ";
			}
			else
			{
			echo" <b>$j</b> ";
			}
		$i++;$j++;
		}
		}
	if($debut+$nb_post_page<$nb_total) 
		{
		$suivant=$page+1;
		echo " <a href='".$racine."/forum,".$id.",".$suivant."_".$ct_lang.".html'>".CODINGTEAM_PROJETLIBRE_42."</a>";
		}
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
