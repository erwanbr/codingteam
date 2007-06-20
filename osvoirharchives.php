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

$code = $_GET['p'];
$ma = mysql_query("SELECT * FROM ct2_os WHERE adresse = '$code' ");

if (mysql_num_rows($ma) == 0) {
	require('include/erreurs.inc.php');
	GenerateErrorPage ("404","Not Found",$txt);
	exit();
}

$lapage = $_GET['page'];
$laversion = $_GET['version'];

$ma = mysql_query("SELECT * FROM ct2_os WHERE adresse = '$code' ");
$mb = mysql_fetch_array($ma);
$titre = $mb['titre'];
$desc = $mb['description'];
$numero = $mb['id'];

$cadreonecat = "os";

$ct_title =  utf8_encode(htmlspecialchars($titre)). ' - CodingTeam.net : '.CODINGTEAM_PROJETLIBRE_133.' : '.str_replace("_"," ",stripslashes(htmlspecialchars($_GET['page']))).' n°'.$laversion;
 require(dirname(__FILE__).'/prepend.core.php'); ?>

	<h2><?php echo utf8_encode(htmlspecialchars($titre)); ?> - <?php echo CODINGTEAM_PROJETLIBRE_133; ?></h2>

<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<b><?php echo CODINGTEAM_PROJETLIBRE_134; ?></b><br />
<?php echo CODINGTEAM_PROJETLIBRE_135; ?><br />
<?php echo"<a href=\"".$racine."/".$code."-doc-".str_replace(" ","_",utf8_encode(htmlspecialchars($_GET['page'])))."_".$ct_lang.".html\">"; ?><?php echo CODINGTEAM_PROJETLIBRE_136; ?></a>
</div>

<div class="wiki">
<?php
  		
  		
		$test = mysql_query("SELECT * FROM ct2_os_wiki WHERE projet = '$numero' AND id = '$laversion' ") or die(mysql_error());

		
		echo "<h3>".utf8_encode(htmlspecialchars($_GET['page']))."</h3>";
		$row = mysql_fetch_array($test);
$pageaafficher = $row['texte'];
echo parsewiki(bb_parse($pageaafficher));

echo "<p>&nbsp;</p><i>".$row['date']." @ ".$row['heure']." - ".$row['auteur']."</i>";	
  
?>
</div>
<div class="wiki-links">
<span class="propose19"><i><?php
echo $row['auteur'];
?></i>
</span></div>

<p>&nbsp;</p>
			<div class="innerdiv" id="WEB20-news2-container">
				<p style="margin-left:15px;"><?php echo CODINGTEAM_PROJETLIBRE_137; ?></p>
				<form id="form">
						<p style="margin-left:25px;">
							<textarea name="texte" id="texte" rows="25" cols="100"><?php echo utf8_encode(html_entity_decode($pageaafficher)); ?></textarea>
						</p>
					</form>
			</div>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
