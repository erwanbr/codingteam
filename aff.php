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
 
 $code2 = 'OUI';
 $cadreonecat = 'codingteam_index';

if ($code != "projetslibres")
{
$ma = mysql_query("SELECT * FROM ct2_os WHERE adresse = '$code' ");

if (mysql_num_rows($ma) == 0) {
	require('include/erreurs.inc.php');
	GenerateErrorPage ("404","Not Found",$txt);
	exit();
}

$mb = mysql_fetch_array($ma);
$titre = $mb['titre'];
$desc = $mb['description'];
$numero = $mb['id'];
$auteur = $mb['auteur'];

$ct_title =  utf8_encode(htmlspecialchars($titre)). ' - CodingTeam.net';
} else {

$ct_title =  CODINGTEAM_PROJETLIBRE_1.' - CodingTeam.net';
}
$ct_description = CODINGTEAM_PROJETLIBRE_2;

if ($code == "projetslibres") { 
$cadreonecat = "index2";
} else {
$cadreonecat = "os";
}
 require(dirname(__FILE__).'/prepend.core.php'); ?>


   <h2><?php if ($code != "projetslibres") { echo utf8_encode(htmlspecialchars($titre)); } else { echo CODINGTEAM_PROJETLIBRE_1; } ?></h2>

<?php
if ($code != "projetslibres") {


 if ($mb['logo'] != "n/a" AND $mb['logo'] != "http://") { echo"<a href=\"".$mb['logo']."\"><img src=\"".$mb['logo']."\" alt=\"libre open source free software\" style=\"width:90px;height:89px;float:left;border:0px;margin-right:10px;border-right:1px #8e8e8e dashed;margin-right:10px;padding-right:10px;\" /></a>"; } 
 else {
echo"<a href=\"".$racine."/images/404.jpg\"><img src=\"".$racine."/images/404.jpg\" alt=\"libre open source free software\" style=\"width:90px;height:89px;float:left;border:0px;margin-right:10px;border-right:1px #8e8e8e dashed;margin-right:10px;padding-right:10px;\" /></a>"; }
?>
<p>
<?php echo CODINGTEAM_PROJETLIBRE_3; ?><b><a href="<?php echo $racine; ?>/profil,<?php echo $mb['auteur']; ?>.html"><?php echo $mb['auteur']; ?></a></b><br />
<?php echo CODINGTEAM_PROJETLIBRE_4; ?><b><?php echo $mb['date']." @ ".$mb['heure']; ?></b><br />
</p>
<p>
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
?></b><br />
<?php echo CODINGTEAM_PROJETLIBRE_6; ?><b><?php
$projectlice = utf8_encode($mb['license']);
	echo $projectlice; ?></b><br />
</p>
<p>
<?php echo CODINGTEAM_PROJETLIBRE_7; ?><b><?php
$actus = mysql_query("SELECT * FROM ct2_os_nb WHERE projet = $numero") or die (mysql_error());
if (mysql_num_rows($actus) == 0)
{

echo "0";

}
else
{

while ($row = mysql_fetch_array($actus))
{
$val = $val + $row['nb'];
}
echo $val;

}
?></b>
</p>

<a href="<?php echo $racine; ?>/<?php echo $code; ?>-index_<?php echo $ct_lang; ?>.html" style="font-weight:bold;font-family: Arial, Helvetica, sans-serif;font-weight: normal;font-size: 16px;color: #6DA6E2;background-color: #FFFFFF;">
	<?php echo CODINGTEAM_GAUCHE_17; ?></a> -
<a href="<?php echo $racine; ?>/<?php echo $code; ?>-index.xml" style="font-weight:bold;font-family: Arial, Helvetica, sans-serif;font-weight: normal;font-size: 16px;color: #6DA6E2;background-color: #FFFFFF;">
	<?php echo CODINGTEAM_PROJETLIBRE_203; ?></a>

		<h2><?php echo CODINGTEAM_PROJETLIBRE_8; ?></h2>

<div style="margin-left:10px;padding-left:10px;border-left:1px #8e8e8e dotted;width:700px;">
<?php echo CODINGTEAM_PROJETLIBRE_9; ?><b><?php
$trad = explode(', ', $mb['langage']);
for($i=0; $i<sizeof($trad); $i++) {
	echo '<a href="'.$racine.'/softwaremap-1_'.$ct_lang.'.html?text='.htmlspecialchars(urlencode($trad[$i])).'">'.utf8_encode($trad[$i]).'</a>&nbsp;';
}
?></b><br />
<?php echo CODINGTEAM_PROJETLIBRE_11; ?><?php 
$os = $mb['operating'];
if ($os == "all" OR $os == "n/a") { echo '<b>'.CODINGTEAM_PROJETLIBRE_50.'</b>'; }
elseif ($os == "indeplat") { echo '<b>'.CODINGTEAM_PROJETLIBRE_12.'</b>'; }
elseif ($os == "onlywin") { echo '<a href="'.$racine.'/softwaremap-2_'.$ct_lang.'.html?text=MS-DOS - Microsoft Windows">MS-DOS - Microsoft Windows</a>'; }
elseif ($os == "onlymac") { echo '<a href="'.$racine.'/softwaremap-2_'.$ct_lang.'.html?text=Mac OS">Mac OS</a>'; }
elseif ($os == "onlylinux") { echo '<a href="'.$racine.'/softwaremap-2_'.$ct_lang.'.html?text=GNU/Linux">GNU/Linux</a>'; }
elseif ($os == "onlybsd") { echo '<a href="'.$racine.'/softwaremap-2_'.$ct_lang.'.html?text=BSD">BSD</a>'; }
elseif ($os == "onlyunix") { echo '<a href="'.$racine.'/softwaremap-2_'.$ct_lang.'.html?text=UNIX">UNIX</a>'; }
elseif ($os == "onlymain") { echo '<a href="'.$racine.'/softwaremap-2_'.$ct_lang.'.html?text=Mainframes">Mainframes</a>'; }
else {
	$trad = explode(', ', $mb['operating']);
	for($i=0; $i<sizeof($trad); $i++) {
		if ($trad[$i] != '') {
			if($trad[$i] == 'posix') { $affiche = '<a href="'.$racine.'/softwaremap-2_'.$ct_lang.'.html?text=POSIX (GNU/Linux, BSD, UNIX)">POSIX (GNU/Linux, BSD, UNIX)</a>'; }
			if($trad[$i] == 'bsd') { $affiche = '<a href="'.$racine.'/softwaremap-2_'.$ct_lang.'.html?text=BSD (*BSD, Mac OS)">BSD (*BSD, Mac OS)</a>'; }
			if($trad[$i] == 'ms') { $affiche = '<a href="'.$racine.'/softwaremap-2_'.$ct_lang.'.html?text=MS-DOS - Microsoft Windows">MS-DOS - Microsoft Windows</a>'; }
			echo ''.$affiche.'&nbsp;';
		}
	}
}
?><br />
<?php echo CODINGTEAM_PROJETLIBRE_10; ?>
<div style="margin-left:20px;overflow:auto;"><?php
$trad = explode(', ', $mb['traduction']);
for($i=0; $i<sizeof($trad); $i++) {
	if ($trad[$i] != '') {
		include('lang/languagelist.fr.utf8.inc.php');

		for( $a=0; $a < sizeof($projects_language_list); $a++ ) {
			$id_projects_language[$projects_language_list[$a]] = $a;
		}
		$langid = $id_projects_language[$trad[$i]];
	
			if($ct_lang == 'fr') {
				echo '<a href="'.$racine.'/'.$code.'-trad-lang-'.$langid.'_'.$ct_lang.'.html"><b>'.$trad[$i].'</b></a> ';	
			}
			else {
				include('lang/languagelist.'.$ct_lang.'.utf8.inc.php');
				echo '<a href="'.$racine.'/'.$code.'-trad-lang-'.$langid.'_'.$ct_lang.'.html"><b>'.$projects_language_list[$langid].'</b></a> ';
			}
	}
}
?></div>
</div>

<p style="margin-left:10px;padding-left:10px;border-left:1px #8e8e8e dotted;">
<?php echo CODINGTEAM_PROJETLIBRE_16; ?><b><?php
$state = mysql_query("SELECT * FROM ct2_os_etat WHERE idprojet = $numero") or die (mysql_error());
if (mysql_num_rows($state) == 0)
{
echo "<span style=\"color:#6633FF;\">".CODINGTEAM_PROJETLIBRE_17."</span>";
}
else
{
$state2 = mysql_fetch_array($state);
$etat = $state2['etat'];

if ($etat == "Prévision") { echo "<span style=\"color:#6633FF;\">".CODINGTEAM_PROJETLIBRE_17."</span>"; }
if ($etat == "Développement") { echo "<span style=\"color:#33CCCC;\">".CODINGTEAM_PROJETLIBRE_18."</span>"; }
if ($etat == "En Tests") { echo "<span style=\"color:#33FF99;\">".CODINGTEAM_PROJETLIBRE_19."</span>"; }
if ($etat == "Alpha") { echo "<span style=\"color:#33FF66;\">".CODINGTEAM_PROJETLIBRE_20."</span>"; }
if ($etat == "Bêta") { echo "<span style=\"color:#33FF33;\">".CODINGTEAM_PROJETLIBRE_21."</span>"; }
if ($etat == "Stable") { echo "<span style=\"color:#33CC00;\">".CODINGTEAM_PROJETLIBRE_22."</span>"; }
if ($etat == "Abandonné") { echo "<span style=\"color:#ff0000;\">".CODINGTEAM_PROJETLIBRE_23."</span>"; }
}
?></b>
</p>


<?php
if (IsProjectAdmin())
{
?><div style="margin-top:10px;margin-left:25px;border-left:1px #ABDEF6 dotted;padding-left:5px;"><b><?php echo CODINGTEAM_PROJETLIBRE_24; ?></b>
				<form action="<?php echo $racine; ?>/osverif12_<?php echo $ct_lang; ?>.php" method="post" enctype="multipart/form-data">
					<p style="margin-left:15px;">
						<input type="hidden" name="p" value="<?php echo $code; ?>" />
						<?php echo CODINGTEAM_PROJETLIBRE_57; ?><select name="statut">
							<option value="Prévision"><?php echo CODINGTEAM_PROJETLIBRE_17; ?></option>
							<option value="Développement"><?php echo CODINGTEAM_PROJETLIBRE_18; ?></option>
							<option value="En Tests"><?php echo CODINGTEAM_PROJETLIBRE_19; ?></option>
							<option value="Alpha"><?php echo CODINGTEAM_PROJETLIBRE_20; ?></option>
							<option value="Bêta"><?php echo CODINGTEAM_PROJETLIBRE_21; ?></option>
							<option value="Stable"><?php echo CODINGTEAM_PROJETLIBRE_22; ?></option>
							<option value="Abandonné"><?php echo CODINGTEAM_PROJETLIBRE_23; ?></option>
						</select>
						</p>
						<p style="margin-left:30px;">
							<input type="hidden" name="n" value="<?php echo $numero; ?>" />
							<button name="submit" type="submit" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"><?php echo CODINGTEAM_PROJETLIBRE_26; ?></button>
							<button name="reset" type="reset" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"><?php echo CODINGTEAM_PROJETLIBRE_27; ?></button>
						</p>
				</form>
</div><?php
}
?>



<p>&nbsp;</p>

		<h2><?php echo CODINGTEAM_PROJETLIBRE_28; ?></h2>

<table style="margin-left:10px;">
<tr>
<td style="width:300px;border-right:1px #8e8e8e dotted;padding:5px;border-left:1px #8e8e8e dotted;"><b><a href="<?php echo $racine; ?>/profil,<?php echo $auteur; ?>_<?php echo $ct_lang; ?>.html"><?php echo $auteur; ?></a></b></td>
<td style="width:250px;border-right:1px #8e8e8e dotted;padding:5px;"><?php echo CODINGTEAM_PROJETLIBRE_29; ?></td>
</tr>
<?php
$i = 0;
$sa = mysql_query("SELECT * FROM ct2_os_team WHERE idprojet = '$numero' ORDER BY rang ASC") or die (mysql_error());
while ($rowsa = mysql_fetch_array($sa))
{
if ($i & 1) { $couleur="#ffffff"; } else { $couleur="#f0f0f0"; }

?>
<tr>
<td style="width:300px;border-right:1px #8e8e8e dotted;padding:5px;border-left:1px #8e8e8e dotted;background:<?php echo 
$couleur; ?>;"><b><a href="<?php echo $racine; ?>/profil,<?php echo $rowsa['pseudo']; ?>_<?php echo $ct_lang; ?>.html" style="background:<?php echo $couleur; ?>;"><?php echo $rowsa['pseudo']; ?></a></b></td>
<td style="width:250px;border-right:1px #8e8e8e dotted;padding:5px;background:<?php echo $couleur; ?>;"><?php

if ($rowsa['rang'] == 'Chef de projet') {
	echo CODINGTEAM_PROJETLIBRE_29;
}
if ($rowsa['rang'] == 'Graphiste') {
	echo CODINGTEAM_PROJETLIBRE_32;
}
if ($rowsa['rang'] == 'Développeur') {
	echo CODINGTEAM_PROJETLIBRE_33;
}
if ($rowsa['rang'] == 'Traducteur') {
	echo CODINGTEAM_PROJETLIBRE_34;
}
if ($rowsa['rang'] == 'Empaqueteur') {
	echo CODINGTEAM_PROJETLIBRE_35;
}
if ($rowsa['rang'] == 'Contributeur') {
	echo CODINGTEAM_PROJETLIBRE_36;
}
?></td>
<?php
if (IsProjectAdmin())
{
?>
<td style="width:150px;padding:5px;background:<?php echo $couleur; ?>;"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-<?php echo $rowsa['pseudo']; ?>-delete_<?php echo $ct_lang; ?>.html" style="background:<?php echo $couleur; ?>;"><?php echo CODINGTEAM_PROJETLIBRE_30; ?></a></td>
<?php
}
?>
</tr>
<?php
$i++;
}
?>
</table>

<?php
if (IsProjectAdmin())
{
?><div style="margin-top:10px;margin-left:25px;border-left:1px #ABDEF6 dotted;padding-left:5px;"><b><?php echo CODINGTEAM_PROJETLIBRE_31; ?></b>
				<form action="<?php echo $racine; ?>/osverif13_<?php echo $ct_lang; ?>.php" method="post" enctype="multipart/form-data">
					<p style="margin-left:15px;">
						<input type="hidden" name="p" value="<?php echo $code; ?>" />
						<?php echo CODINGTEAM_PROJETLIBRE_37; ?><br /><select name="statut">
							<option value="Chef de projet"><?php echo CODINGTEAM_PROJETLIBRE_29; ?></option>
							<option value="Graphiste"><?php echo CODINGTEAM_PROJETLIBRE_32; ?></option>
							<option value="Développeur"><?php echo CODINGTEAM_PROJETLIBRE_33; ?></option>
							<option value="Traducteur"><?php echo CODINGTEAM_PROJETLIBRE_34; ?></option>
							<option value="Empaqueteur"><?php echo CODINGTEAM_PROJETLIBRE_35; ?></option>
							<option value="Contributeur"><?php echo CODINGTEAM_PROJETLIBRE_36; ?></option>
						</select>
						</p>
					<p style="margin-left:15px;">
						<?php echo CODINGTEAM_PROJETLIBRE_38; ?><br />
							<input type="text" name="personne" />
						<input type="hidden" name="admin" value="yes" />
						<input type="hidden" name="n" value="<?php echo $numero; ?>" />
						</p>
					<?php /* ?><p style="margin-left:15px;">
						<?php echo CODINGTEAM_PROJETLIBRE_205; ?><br />
							<input type="password" name="svnpass" />
						</p><?php */ ?>
						<p style="margin-left:30px;">
							<button name="submit" type="submit" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"><?php echo CODINGTEAM_PROJETLIBRE_26; ?></button>
							<button name="reset" type="reset" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"><?php echo CODINGTEAM_PROJETLIBRE_27; ?></button>
						</p>
				</form>
					<p style="margin-left:15px;">
						<i><?php echo CODINGTEAM_PROJETLIBRE_39; ?></i>
					</p>

</div><?php
}
?>

<p>&nbsp;</p>

		<h2><?php echo CODINGTEAM_PROJETLIBRE_40; ?></h2>

<?php
$newsite = mysql_query("SELECT * FROM ct2_os_actu WHERE projet = '$numero' ORDER BY id DESC LIMIT 1") or die (mysql_error());
while ($row = mysql_fetch_array($newsite))
{
?>
<b><?php echo utf8_encode(htmlspecialchars($row['titre'])); ?></b><br />
<?php
echo "<div style=\"margin-left:10px;padding-left:10px;border-left:1px #8e8e8e dotted;\">".bb_parse($row['texte'])."</div>";
 echo "<i>".$row['date']." @ ".$row['heure']." <a href=\"".$racine."/profil,".$row['auteur']."_".$ct_lang.".html\">";
 echo $row['auteur'];
echo"</a></i>";
}
?>

<p>&nbsp;</p>

<?php if (IsProjectAdmin()) { ?>
	<div style="margin:10px;padding:10px;border:1px #505050 dotted;background:#f4f4f4;">
		<h4><?php echo CODINGTEAM_GAUCHE_27; ?></h4>
		<b><?php echo CODINGTEAM_PROJETLIBRE_120; ?></b>
		
		<form action="<?php echo $racine; ?>/osverif17.php?zid=<?php echo $numero; ?>&amp;p=<?php echo $code; ?>&amp;ct_lang=<?php echo $ct_lang; ?>" method="post" enctype="multipart/form-data" id="form">
			<p style="padding-left:15px;">

    <b><?php echo CODINGTEAM_PROJETLIBRE_43; ?></b><br />
&nbsp;<input type="text" name="titre" style="width:350px;" maxlength="30" value="<?php echo utf8_encode(htmlspecialchars($titre)); ?>" /><br /><br />

    <b><?php echo CODINGTEAM_PROJETLIBRE_45; ?></b><br />
&nbsp;<select name="type"  style="width:350px;">
    <option value="Bases de données" <?php if($coptype == 'Bases de données') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_1; ?></option>
    <option value="Administration" <?php if($coptype == 'Administration') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_2; ?></option>
    <option value="Sécurité" <?php if($coptype == 'Sécurité') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_3; ?></option>
	<option value="Entreprise et finances" <?php if($coptype == 'Entreprise et finances') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_4; ?></option>
	<option value="Programmation" <?php if($coptype == 'Programmation') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_5; ?></option>
	<option value="Internet" <?php if($coptype == 'Internet') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_6; ?></option>
	<option value="Jeux" <?php if($coptype == 'Jeux') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_7; ?></option>
	<option value="Bureau" <?php if($coptype == 'Bureau') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_8; ?></option>
	<option value="Multimédia" <?php if($coptype == 'Multimédia') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_9; ?></option>
	<option value="Image et graphisme" <?php if($coptype == 'Image et graphisme') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_10; ?></option>
	<option value="Matériel" <?php if($coptype == 'Matériel') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_11; ?></option>
	<option value="Calcul" <?php if($coptype == 'Calcul') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_12; ?></option>
	<option value="CAO" <?php if($coptype == 'CAO') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_13; ?></option>
	<option value="Systèmes d'exploitation" <?php if($coptype == 'Systèmes d\'exploitation') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_14; ?></option>
	<option value="Autre" <?php if($coptype == 'Autre') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_CATLOG_15; ?></option>
</select><br /><br />

    <b><?php echo CODINGTEAM_PROJETLIBRE_46; ?></b><br />
&nbsp;<select name="license"  style="width:350px;">
<option value="Academic Free License" <?php if($projectlice == 'Academic Free License') { echo 'selected="selected"'; }?>>Academic Free License</option>
<option value="CeCILL" <?php if($projectlice == 'CeCILL') { echo 'selected="selected"'; }?>>CeCILL</option>
<option value="Common Public License" <?php if($projectlice == 'Common Public License') { echo 'selected="selected"'; }?>>Common Public License</option>
<option value="Open Software License" <?php if($projectlice == 'Open Software License') { echo 'selected="selected"'; }?>>Open Software License</option>
<option value="Public domain" <?php if($projectlice == 'Public domain') { echo 'selected="selected"'; }?>>Public domain</option>
<optgroup label="GNU">
<option value="General Public License 3.0" <?php if($projectlice == 'General Public License 3.0') { echo 'selected="selected"'; }?>>General Public License 3.0</option>
<option value="General Public License 2.0" <?php if($projectlice == 'General Public License 2.0') { echo 'selected="selected"'; }?>>General Public License 2.0</option>
<option value="General Public License" <?php if($projectlice == 'General Public License') { echo 'selected="selected"'; }?>>General Public License</option>
<option value="Lesser General Public License" <?php if($projectlice == 'Lesser General Public License') { echo 'selected="selected"'; }?>>Lesser General Public License</option>
</optgroup>
<optgroup label="Software">
<option value="Apache License 2.0" <?php if($projectlice == 'Apache License 2.0') { echo 'selected="selected"'; }?>>Apache License 2.0</option>
<option value="Apache Software License" <?php if($projectlice == 'Apache Software License') { echo 'selected="selected"'; }?>>Apache Software License</option>
<option value="Apple Public Source Licenses" <?php if($projectlice == 'Apple Public Source Licenses') { echo 'selected="selected"'; }?>>Apple Public Source Licenses</option>
<option value="BSD License" <?php if($projectlice == 'BSD License') { echo 'selected="selected"'; }?>>BSD License</option>
<option value="Eiffel Forum Licence 2.0" <?php if($projectlice == 'Eiffel Forum Licence 2.0') { echo 'selected="selected"'; }?>>Eiffel Forum Licence 2.0</option>
<option value="IBM Public License" <?php if($projectlice == 'IBM Public License') { echo 'selected="selected"'; }?>>IBM Public License</option>
<option value="Intel Open Source License" <?php if($projectlice == 'Intel Open Source License') { echo 'selected="selected"'; }?>>Intel Open Source License</option>
<option value="Mozilla Public License 1.0" <?php if($projectlice == 'Mozilla Public License 1.0') { echo 'selected="selected"'; }?>>Mozilla Public License 1.0</option>
<option value="Mozilla Public License 1.1" <?php if($projectlice == 'Mozilla Public License 1.1') { echo 'selected="selected"'; }?>>Mozilla Public License 1.1</option>
<option value="Netscape Public License 1.0" <?php if($projectlice == 'Netscape Public License 1.0') { echo 'selected="selected"'; }?>>Netscape Public License 1.0</option>
<option value="Netscape Public License 1.1"> <?php if($projectlice == 'Netscape Public License 1.1') { echo 'selected="selected"'; }?>Netscape Public License 1.1</option>
<option value="PHP License" <?php if($projectlice == 'PHP License') { echo 'selected="selected"'; }?>>PHP License</option>
<option value="Perl Artistic Licence" <?php if($projectlice == 'Perl Artistic Licence') { echo 'selected="selected"'; }?>>Perl Artistic Licence</option>
<option value="Python License" <?php if($projectlice == 'Python License') { echo 'selected="selected"'; }?>>Python License</option>
<option value="Python Software Foundation License" <?php if($projectlice == 'Python Software Foundation License') { echo 'selected="selected"'; }?>>Python Software Foundation License</option>
<option value="Sleepycat Software Product License" <?php if($projectlice == 'Sleepycat Software Product License') { echo 'selected="selected"'; }?>>Sleepycat Software Product License</option>
<option value="Sun Industry Standards Source License" <?php if($projectlice == 'Sun Industry Standards Source License') { echo 'selected="selected"'; }?>>Sun Industry Standards Source License</option>
<option value="Sun Public License" <?php if($projectlice == 'Sun Public License') { echo 'selected="selected"'; }?>>Sun Public License</option>
<option value="W3C Software License" <?php if($projectlice == 'W3C Software License') { echo 'selected="selected"'; }?>>W3C Software License</option>
<option value="wxWindows Library License" <?php if($projectlice == 'wxWindows Library License') { echo 'selected="selected"'; }?>>wxWindows Library License</option>
<option value="zlib/libpng License" <?php if($projectlice == 'zlib/libpng License') { echo 'selected="selected"'; }?>>zlib/libpng License</option>
<option value="Zope Public License" <?php if($projectlice == 'Zope Public License') { echo 'selected="selected"'; }?>>Zope Public License</option>
</optgroup>

</select><br /><br />

    <b><?php echo CODINGTEAM_PROJETLIBRE_47; ?></b><br />
&nbsp;<select name="traduc[]" size="10" style="width:220px;" multiple="multiple">
<?php

	include('lang/languagelist.fr.utf8.inc.php');

	$orig = $projects_language_list;


for( $a=0; $a < sizeof($projects_language_list); $a++ ) {

	$langid = $projects_language_list[$a];
	
	if($ct_lang == 'fr') {
		$val = '<option value="'.$langid.'"';
			if(strpos(' '.$mb['traduction'], $projects_language_list[$a].', ')) { $val .=' selected="selected"'; }
		$val .= '>'.$projects_language_list[$a].'</option>';	
		$rendu_langues[$a] = $val;
	}
	else {
		include('lang/languagelist.'.$ct_lang.'.utf8.inc.php');

		$val = '<option value="'.$orig[$a].'"';
			if(strpos(' '.$mb['traduction'], $orig[$a].', ')) { $val .=' selected="selected"'; }
		$val .= '>'.$projects_language_list[$a].'</option>';		
		$rendu_langues[$a] = $val;
	}						
}

sort($rendu_langues);
for( $a=0; $a < sizeof($rendu_langues); $a++ ) {
	echo $rendu_langues[$a];
}
?>
</select><br /><br />

    <b><?php echo CODINGTEAM_PROJETLIBRE_48; ?></b><br />
&nbsp;<select name="lang[]" size="10" style="width:220px;" multiple="multiple">
<?php
include('include/languagelist.inc.php');

sort($projects_codelang_list);
for( $i=0; $i < sizeof($projects_codelang_list); $i++ ) {
	$lang[$i] = $projects_codelang_list[$i];	
	echo '<option value="'.$lang[$i].'"';
	if(strpos(' '.$mb['langage'], $lang[$i].', ')) { echo ' selected="selected"'; }
	echo '>'.$lang[$i].'</option>';
}
?>
</select><br /><br />

<br /><b><?php echo CODINGTEAM_PROJETLIBRE_49; ?></b>
<div style="padding:10px;margin-right:20px;border-top: #8e8e8e 1px dashed;border-left: #8e8e8e 1px dashed;border-bottom: #8e8e8e 1px dashed;border-right: #8e8e8e 1px dashed;padding-left:20px;">

<input type="radio" id="chkb_1" value="TEST1" name="TEST" checked="checked" <?php if($mb['operating'] == 'all' OR
																												$mb['operating'] == 'indeplat'	) { echo 'checked="checked"'; } ?> />&nbsp;<label for="chkb_1"><b><?php echo CODINGTEAM_PROJETLIBRE_13; ?></b></label>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<input type="radio" id="chkb_5" value="all" name="osfacile01"  <?php if($mb['operating'] == 'all' OR $mb['operating'] == 'n/a') { echo 'checked="checked"'; } ?> />&nbsp;<label for="chkb_5"><?php echo CODINGTEAM_PROJETLIBRE_50; ?></label><br />
<input type="radio" id="chkb_4" value="indeplat" name="osfacile01"  <?php if($mb['operating'] == 'indeplat') { echo 'checked="checked"'; } ?> />&nbsp;<label for="chkb_4"><?php echo CODINGTEAM_PROJETLIBRE_12; ?></label><br />
</div>

<input type="radio" id="chkb_13" value="TEST3" name="TEST" <?php if(strpos(' '.$mb['operating'], 'posix, ') OR
																							strpos(' '.$mb['operating'], 'bsd, ')  OR
																								strpos(' '.$mb['operating'], 'ms, ') ) { echo 'checked="checked"'; } ?> />&nbsp;<label for="chkb_13"><b><?php echo CODINGTEAM_PROJETLIBRE_14; ?></b></label>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<input type="checkbox" id="chkb_3" value="posix" name="osfacile0[]"  <?php if(strpos(' '.$mb['operating'], 'posix, ')) { echo 'checked="checked"'; } ?> />&nbsp;<label for="chkb_3">POSIX (GNU/Linux, BSD, UNIX)</label><br />
<input type="checkbox" id="chkb_2" value="bsd" name="osfacile0[]"  <?php if(strpos(' '.$mb['operating'], 'bsd, ')) { echo 'checked="checked"'; } ?> />&nbsp;<label for="chkb_2">BSD (*BSD, Mac OS)</label><br />
<input type="checkbox" id="chkb_22" value="ms" name="osfacile0[]"  <?php if(strpos(' '.$mb['operating'], 'ms, ')) { echo 'checked="checked"'; } ?> />&nbsp;<label for="chkb_22">MS-DOS - Microsoft Windows</label>
</div>

<input type="radio" id="chkb_0" value="TEST2" name="TEST" <?php if($mb['operating'] == 'onlymain' OR
																							$mb['operating'] == 'onlyunix' OR
																								$mb['operating'] == 'onlybsd' OR
																									$mb['operating'] == 'onlylinux' OR
																										$mb['operating'] == 'onlymac' OR
																											$mb['operating'] == 'onlywin'	) { echo 'checked="checked"'; } ?> />&nbsp;<label for="chkb_0"><b><?php echo CODINGTEAM_PROJETLIBRE_15; ?></b></label>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<input type="radio" id="chkb_6" value="onlywin" name="osfacile"  <?php if($mb['operating'] == 'onlywin') { echo 'checked="checked"'; } ?> />&nbsp;<label for="chkb_6">MS-DOS - Microsoft Windows</label><br />
<input type="radio" id="chkb_7" value="onlymac" name="osfacile"  <?php if($mb['operating'] == 'onlymac') { echo 'checked="checked"'; } ?> />&nbsp;<label for="chkb_7">Mac OS</label><br />
<input type="radio" id="chkb_8" value="onlylinux" name="osfacile"  <?php if($mb['operating'] == 'onlylinux') { echo 'checked="checked"'; } ?> />&nbsp;<label for="chkb_8">GNU/Linux</label><br />
<input type="radio" id="chkb_9" value="onlybsd" name="osfacile"  <?php if($mb['operating'] == 'onlybsd') { echo 'checked="checked"'; } ?> />&nbsp;<label for="chkb_9">BSD</label><br />
<input type="radio" id="chkb_10" value="onlyunix" name="osfacile"  <?php if($mb['operating'] == 'onlyunix') { echo 'checked="checked"'; } ?> />&nbsp;<label for="chkb_10">UNIX</label><br />
<input type="radio" id="chkb_11" value="onlymain" name="osfacile"  <?php if($mb['operating'] == 'onlymain') { echo 'checked="checked"'; } ?> />&nbsp;<label for="chkb_11">Mainframes</label><br />
</div>


</div>

<br />
<input type="checkbox" name="filetojoin" value="oui" id="chkb_12" onClick="GereControle('chkb_12', 'texte_12', '1');" checked="checked" />&nbsp;<label for="chkb_12"><?php echo CODINGTEAM_PROJETLIBRE_51; ?></label></p>
<div id="texte_12" style="margin-right:20px;border-top: #8e8e8e 1px dashed;border-left: #8e8e8e 1px dashed;border-bottom: #8e8e8e 1px dashed;border-right: #8e8e8e 1px dashed;padding-left:20px;">
<a href="<?php echo $racine; ?>/contribution-file.php"><?php echo CODINGTEAM_PROJETLIBRE_52; ?></a><br />
<input name="weblink" type="text" value="<?php echo $mb['logo']; ?>" /><br />
</div>


<br /><br />
<?php echo CODINGTEAM_PROJETLIBRE_53; ?><br />
<?php require('template/form.inc.php'); ?>
&nbsp;<textarea name="texte" rows="30" cols="90"><?php echo utf8_encode(htmlspecialchars($mb['description'])); ?></textarea><br />

				<br /><input type="submit" value="<?php echo CODINGTEAM_FORUM_31; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
			
		</form>
		
	</div>
	
<?php } ?>

<?php if (IsLogged() && IsAdmin ($pseudo)) {
echo "<div style=\"float:right;\"><a href=\"".$racine."/osverif20.php?id=".$numero."\">Supprimer ce projet</a></div>";
} ?>	

<?php
} else {

echo '<a href="'.$racine.'/rss/rss-projets.xml"><img src="'.$racine.'/images/rss.png" alt="rss syndication" style="border:0px;" /></a>';

$nb_total = mysql_num_rows(mysql_query("SELECT * FROM ct2_os"));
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
$ma = mysql_query("SELECT * FROM ct2_os ORDER BY id DESC LIMIT $debut,$nbmbr");
while($mb = mysql_fetch_array($ma))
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
<?php echo CODINGTEAM_PROJETLIBRE_3; ?><b><a href="<?php echo $racine; ?>/profil,<?php echo $mb['auteur']; ?>_<?php echo $ct_lang; ?>.html"><?php echo $mb['auteur']; ?></a></b><br />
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
	echo "<a href=\"".$racine."/".$code."-aff-".$precedent."_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_41."</a>&nbsp;";
	}
	$i=0;
	$j=1;
if($nb_total>$nbmbr) 
	{
	while($i<($nb_total/$nbmbr))
		{
		if($i!=$page)
		{
		echo"&nbsp;<a href=\"".$racine."/".$code."-aff-".$i."_".$ct_lang.".html\">$j</a>&nbsp;";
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
	echo "&nbsp;<a href=\"".$racine."/".$code."-aff-".$suivant."_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_42."</a>";
	}
?>

<?php
}
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>