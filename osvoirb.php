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
 
 if(!empty($_POST['weblink'])) {
 	if($_POST['weblink'] != 'http://') {
 		if($_POST['weblink'] != '') {
 				
 if (IsProjectAdmin()) {

		$titre = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['titre'])));
		$fileto = harmonise_magic_quotes_gpc(addslashes($_POST['weblink']));
		mysql_query("INSERT INTO ct2_os_screen (text,img,projet) VALUES ('$titre','$fileto','$id') ") or die (mysql_error()); 
		mysql_insert_id();

		Header('Location: '.$_GET['p'].'-screen_'.$_GET['ct_lang'].'.html');
 } else { exit('Error'); }
 
    	}
 	}
 } else {
 	exit('Error (1).');
 }
}

$code = $_GET['p'];

$ma = mysql_query("SELECT * FROM ct2_os WHERE adresse = '$code' ");
$mb = mysql_fetch_array($ma);
$titre = $mb['titre'];
$desc = $mb['description'];
$numero = $mb['id'];

$cadreonecat = "os";

$ct_title =  utf8_encode(htmlspecialchars($titre)). ' - CodingTeam.net : '.CODINGTEAM_GAUCHE_20;
 require(dirname(__FILE__).'/prepend.core.php'); ?>


   <h2><?php echo utf8_encode(htmlspecialchars($titre)); ?> - <?php echo CODINGTEAM_GAUCHE_20; ?></h2>


<?php if (IsProjectAdmin()) { ?>
	<div style="margin:10px;padding:10px;border:1px #505050 dotted;background:#f4f4f4;">
		<h4><?php echo CODINGTEAM_GAUCHE_27; ?></h4>
		<b><?php echo CODINGTEAM_PROJETLIBRE_114; ?></b>
		
		<form action="<?php echo $racine; ?>/osvoirb.php?zid=<?php echo $numero; ?>&amp;p=<?php echo $code; ?>&amp;ct_lang=<?php echo $ct_lang; ?>" method="post" enctype="multipart/form-data" id="form">
			<p style="padding-left:15px;">
				<input type="hidden" name="date" value="<?php echo date("d/m/Y"); ?>" />
				<input type="hidden" name="heure" value="<?php echo date("H:i:s"); ?>" />
				<input type="hidden" name="auteur" value="<?php echo $pseudo; ?>" />			
			
				<b><?php echo CODINGTEAM_PROJETLIBRE_60; ?></b><br />
				<input type="text" name="titre" style="width:250px;" />

				<br /><b><?php echo CODINGTEAM_PROJETLIBRE_115; ?></b><br />
				<a href="<?php echo $racine; ?>/contribution-file.php"><?php echo CODINGTEAM_PROJETLIBRE_52; ?></a><br />
				<input type="text" name="weblink" value="http://" style="width:250px;" />

				<br /><input type="submit" value="<?php echo CODINGTEAM_FORUM_31; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
			</p>
		</form>
		
	</div>
<?php } ?>


<?php
$newsite = mysql_query("SELECT * FROM ct2_os_screen WHERE projet = '$numero' ORDER BY id DESC") or die (mysql_error());
while ($row = mysql_fetch_array($newsite))
{
?>
<table style="margin-bottom:10px;"><tr><td style="width:170px;border-right:1px #8e8e8e dotted;margin-right:10px;"><a href="<?php echo $row['img']; ?>"><img src="<?php echo $row['img']; ?>" style="width:150px;height:100px;border:0px;" alt="screenshot" /></a></td><td style="vertical-align:top;"><?php echo utf8_encode(htmlspecialchars($row['text'])); ?>

<?php if (IsProjectAdmin()) { ?>
<p>&nbsp;</p><a href="<?php echo $racine; ?>/osverif16.php?p=<?php echo $code; ?>&amp;num=<?php echo $row['id']; ?>&amp;numero=<?php echo $numero; ?>&amp;ct_lang=<?php echo $ct_lang; ?>"><img src="<?php echo $racine; ?>/images/edit-delete.png" alt="Supprimer / Delete" style="border:0px;" /></a>
<?php } ?></td></tr></table>
<?php
}
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>