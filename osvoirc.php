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
		$version = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['version'])));
		$desc = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['description'])));
		$fileto = harmonise_magic_quotes_gpc(addslashes($_POST['weblink']));
		
		mysql_query("INSERT INTO ct2_os_bin (titre,version,description,file,projet) VALUES ('$titre','$version','$desc','$fileto','$id') ") or die (mysql_error()); 
		mysql_insert_id();
		
		Header('Location: '.$_GET['p'].'-down_'.$_GET['ct_lang'].'.html');
 } else { exit('Error'); }
 
    	}
 	}
 } else {
 	exit('Error (1).');
 }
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

$ct_title =  utf8_encode(htmlspecialchars($titre)). ' - CodingTeam.net : '.CODINGTEAM_GAUCHE_16;
 require(dirname(__FILE__).'/prepend.core.php'); ?>


   <h2><?php echo utf8_encode(htmlspecialchars($titre)); ?> - <?php echo CODINGTEAM_GAUCHE_16; ?></h2>


<?php if (IsProjectAdmin()) { ?>
	<div style="margin:10px;padding:10px;border:1px #505050 dotted;background:#f4f4f4;">
		<h4><?php echo CODINGTEAM_GAUCHE_27; ?></h4>
		<b><?php echo CODINGTEAM_PROJETLIBRE_114; ?></b>
		
		<form action="<?php echo $racine; ?>/osvoirc.php?zid=<?php echo $numero; ?>&amp;p=<?php echo $code; ?>&amp;ct_lang=<?php echo $ct_lang; ?>" method="post" enctype="multipart/form-data" id="form">
			<table><tr><td style="width:260px;">
    			<b><?php echo CODINGTEAM_PROJETLIBRE_60; ?></b><br />
					&nbsp;<input type="text" name="titre" style="width:250px;" />
			</td><td>
				<b><?php echo CODINGTEAM_PROJETLIBRE_117; ?></b><br />
					&nbsp;<input type="text" name="version" style="width:50px;" />
			</td></tr></table>
			<p style="padding-left:15px;">
				<input type="hidden" name="date" value="<?php echo date("d/m/Y"); ?>" />
				<input type="hidden" name="heure" value="<?php echo date("H:i:s"); ?>" />
				<input type="hidden" name="auteur" value="<?php echo $pseudo; ?>" />			
			
				<b><?php echo CODINGTEAM_PROJETLIBRE_119; ?></b><br />
				<a href="<?php echo $racine; ?>/contribution-file.php"><?php echo CODINGTEAM_PROJETLIBRE_52; ?></a><br />
				&nbsp;<input name="weblink" value="http://" type="text" style="width:250px;"><br />

				<br /><b><?php echo CODINGTEAM_PROJETLIBRE_118; ?></b><br />
				&nbsp;<textarea name="description" rows="5" cols="61"></textarea><br />

				<br /><input type="submit" value="<?php echo CODINGTEAM_FORUM_31; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
			</p>
		</form>
		
	</div>
<?php } ?>

<p>&nbsp;</p>

<?php
$newsite2 = mysql_query("SELECT * FROM ct2_os_bin WHERE projet = '$numero' GROUP BY version ORDER BY id DESC") or die (mysql_error());
while ($row2 = mysql_fetch_array($newsite2))
{
$idtosearch=$row2['version'];
?>
<table><tr><td style="width:700px;height:20px;background:#f0f0f0;"><b><?php echo htmlspecialchars(utf8_encode($titre))." (version ".$row2['version'].")"; ?></b></td></tr></table>
<?php
$newsite = mysql_query("SELECT * FROM ct2_os_bin WHERE projet = '$numero' AND version = '".addslashes($idtosearch)."' ") or die (mysql_error());
while ($row = mysql_fetch_array($newsite))
{
$file = $row['file'];
?>

<table style="margin-bottom:10px;"><tr><td style="width:150px;margin-right:10px;border-right:1px #8e8e8e dotted;background: #ffffff url('images/go-down.png') right bottom no-repeat;vertical-align:top;">
<a href="<?php echo $forlink; ?>compte.php?ida=<?php echo $file; ?>&amp;idb=<?php echo $mb['adresse']; ?>"><b><?php echo CODINGTEAM_GAUCHE_16; ?></b></a><br />
<b><?php
$mp1 = mysql_query("SELECT * FROM ct2_os_nb WHERE fichier='".addslashes($file)."' AND projet='$numero' ");
$mp = mysql_fetch_array($mp1);
if($mp['nb'] != "") { echo $mp['nb']; } else { echo "0"; }
?></b> <?php echo CODINGTEAM_PROJETLIBRE_58; ?>
</td><td style="width:550px;">
<b><?php echo htmlspecialchars(utf8_encode($row['titre'])); ?></b>
<br /><i><?php echo htmlspecialchars(utf8_encode($row['description'])); ?></i><br />
</td></tr></table>
<?php
}
echo"<p>&nbsp;</p>";
}
?>


<?php require(dirname(__FILE__).'/append.core.php'); ?>
