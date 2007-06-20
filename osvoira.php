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

if(isset($_GET['zid'])) {
 require(dirname(__FILE__).'/include/members.inc.php');
 $id = $_GET['zid'];
 $numero = $_GET['zid'];

 if (IsProjectAdmin()) {

		$date = $_POST['date'];
		$heure = $_POST['heure'];
		$auteur = $_POST['auteur'];
		$titre = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['titre'])));
		$message = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['texte'])));

		mysql_query("INSERT INTO ct2_os_actu (titre, auteur, texte, date, heure, projet) VALUES ('$titre','$auteur','$message','$date','$heure','$id') ") or die (mysql_error()); 
		mysql_insert_id();
		if(file_exists('"rss/cache/cache-rss-rss2-projets-".$id.".xml"')) {
			unlink("rss/cache/cache-rss-rss2-projets-".$id.".xml");
		}

		Header('Location: '.$_GET['p'].'-actus_'.$_GET['ct_lang'].'.html');
 } else { exit('Error'); }
}

if(isset($_GET['pid'])) {
 require(dirname(__FILE__).'/include/members.inc.php');
 
 $numero = $_GET['id'];
 
 if (IsProjectAdmin()) {

	$titre = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['titre'])));
	$message = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['texte'])));

	$pid = $_GET['pid'];
	mysql_query("UPDATE ct2_os_actu SET titre = '$titre', texte = '$message' WHERE id = '$pid' LIMIT 1");

 Header('Location: '.$_GET['p'].'-actus_'.$_GET['ct_lang'].'.html');
 } else { exit('Error'); }
}

$code = $_GET['p'];
$ma = mysql_query("SELECT * FROM ct2_os WHERE adresse = '$code' ");

if (mysql_num_rows($ma) == 0) {
	require('include/erreurs.inc.php');
	GenerateErrorPage ("404","Not Found",$txt);
	exit();
}

$ma = mysql_query("SELECT * FROM ct2_os WHERE adresse = '$code' ");
$mb = mysql_fetch_array($ma);
$titre = $mb['titre'];
$desc = $mb['description'];
$numero = $mb['id'];

$cadreonecat = "os";

$ct_title =  utf8_encode(htmlspecialchars($titre)). ' - CodingTeam.net : '.CODINGTEAM_GAUCHE_19;
 require(dirname(__FILE__).'/prepend.core.php'); ?>


   <h2><?php echo utf8_encode(htmlspecialchars($titre)); ?> - <?php echo CODINGTEAM_GAUCHE_19; ?></h2>

<?php echo '<a href="'.$racine.'/rss/rss2-projets-'.$numero.'.xml"><img src="'.$racine.'/images/rss.png" alt="rss syndication" style="border:0px;" /></a>'; ?>

<?php if (IsProjectAdmin()) { ?>
	<div style="margin:10px;padding:10px;border:1px #505050 dotted;background:#f4f4f4;">
		<h4><?php echo CODINGTEAM_GAUCHE_27; ?></h4>
		<b><?php echo CODINGTEAM_PROJETLIBRE_113; ?></b>
		
		<form action="<?php echo $racine; ?>/osvoira.php?zid=<?php echo $numero; ?>&amp;p=<?php echo $code; ?>&amp;ct_lang=<?php echo $ct_lang; ?>" method="post" enctype="multipart/form-data" id="form">
			<p style="padding-left:15px;">
				<input type="hidden" name="date" value="<?php echo date("d/m/Y"); ?>" />
				<input type="hidden" name="heure" value="<?php echo date("H:i:s"); ?>" />
				<input type="hidden" name="auteur" value="<?php echo $pseudo; ?>" />			
			
				<b><?php echo CODINGTEAM_PROJETLIBRE_60; ?></b><br />
				<input type="text" name="titre" style="width:250px;" />

				<br /><b><?php echo CODINGTEAM_PROJETLIBRE_61; ?></b><br />
				<?php include('template/form.inc.php'); ?>
				<textarea name="texte" rows="10" cols="70"></textarea><br />

				<br /><input type="submit" value="<?php echo CODINGTEAM_FORUM_31; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
			</p>
		</form>
		
	</div>
<?php } ?>

<?php
$newsite = mysql_query("SELECT * FROM ct2_os_actu WHERE projet = '$numero' ORDER BY id DESC LIMIT 1") or die (mysql_error());
while ($row = mysql_fetch_array($newsite))
{
?>
<div style="margin:10px;padding:10px;border:1px solid #c0c0c0;background-color:#fafbfc;color:#505050;line-height:1.5em;">
<b><?php echo utf8_encode(htmlspecialchars($row['titre'])); ?></b><br />
<?php
echo(bb_parse($row['texte']));
 echo "<br />- <i>".$row['date']." @ ".$row['heure']." <a href=\"".$racine."/profil,".$row['auteur']."_".$ct_lang.".html\">";
 echo $row['auteur'];
echo"</a></i>";
if (IsProjectAdmin()) {
?>
<form action="<?php echo $racine; ?>/osvoira.php?p=<?php echo $code; ?>&id=<?php echo $numero; ?>&pid=<?php echo $row['id']; ?>&ct_lang=<?php echo $ct_lang; ?>" method="post" enctype="multipart/form-data" id="form2">
<p style="margin-left:15px;padding-left:10px;">
<b><?php echo CODINGTEAM_PROJETLIBRE_60; ?></b><br />
<input type="text" name="titre" value="<?php echo utf8_encode(htmlspecialchars($row['titre'])); ?>" style="width:250px;" />

<br /><b><?php echo CODINGTEAM_PROJETLIBRE_61; ?></b><br />
<textarea name="texte" rows="10" cols="50"><?php echo utf8_encode(htmlspecialchars($row['texte'])); ?></textarea><br />

<br /><input type="submit" value="<?php echo CODINGTEAM_FORUM_31; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</p>
</form>
<?php }
echo"</div><p>&nbsp;</p>";
$idaneplusafficher = $row['id'];
}

$nb_membres_page=4;
@$page=$_GET['page'];
	if(@$debut==""){$debut=0;}  
	if(@$page==""){$page=0;}  
	 $debut=$page*$nb_membres_page;
$testouille = mysql_query("SELECT * FROM ct2_os_actu WHERE id != '$idaneplusafficher' AND projet = '$numero' ") or die (mysql_error());
$nb_total=mysql_num_rows($testouille);  

$result = mysql_query("SELECT * FROM ct2_os_actu WHERE id != '$idaneplusafficher' AND projet = '$numero' ORDER BY id DESC LIMIT $debut,$nb_membres_page");
while ($row = mysql_fetch_array($result))
{
echo "<b>".utf8_encode(htmlspecialchars($row['titre']))."</b>";
echo "<p style=\"margin-left:10px;padding-left:10px;border-left:1px #8e8e8e dotted;\">".bb_parse($row['texte'])."</p>";
 echo "<i>".$row['date']." @ ".$row['heure']." <a href=\"".$racine."/profil,".$row['auteur']."_".$ct_lang.".html\">";
 echo $row['auteur'];
echo"</a></i>";
if (IsProjectAdmin()) {
?>
<form action="<?php echo $racine; ?>/osvoira.php?p=<?php echo $code; ?>&id=<?php echo $numero; ?>&pid=<?php echo $row['id']; ?>&ct_lang=<?php echo $ct_lang; ?>" method="post" enctype="multipart/form-data" id="form2">
<p style="margin-left:15px;padding-left:10px;">
<b><?php echo CODINGTEAM_PROJETLIBRE_60; ?></b><br />
<input type="text" name="titre" value="<?php echo utf8_encode(htmlspecialchars($row['titre'])); ?>" style="width:250px;" />

<br /><b><?php echo CODINGTEAM_PROJETLIBRE_61; ?></b><br />
<textarea name="texte" rows="10" cols="50"><?php echo utf8_encode(htmlspecialchars($row['texte'])); ?></textarea><br />

<br /><input type="submit" value="<?php echo CODINGTEAM_FORUM_31; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</p>
</form>
<?php }
echo"<p>&nbsp;</p>";
}
echo "<p>&nbsp;</p>";
	if ($page>0) 
		{
		$precedent=$page-1;
		echo "<a href='".$code."-actus-".$precedent."_".$ct_lang.".html'>".CODINGTEAM_PROJETLIBRE_41."</a> ";
		}
		$i=0;
		$j=1;
	if($nb_total>$nb_membres_page) 
		{
		while($i<($nb_total/$nb_membres_page))
			{
			if($i!=$page)
			{
			echo" <a href='".$code."-actus-".$i."_".$ct_lang.".html'>$j</a> ";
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
		echo " <a href='".$code."-actus-".$suivant."_".$ct_lang.".html'>".CODINGTEAM_PROJETLIBRE_42."</a>";
		}
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>

