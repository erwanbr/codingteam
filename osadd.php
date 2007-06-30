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
 
 
 $code2 = "OUI";
 $cadreonecat = "index"; 
 
 $ct_title =  CODINGTEAM_ACCUEIL_TEXT2. ' - CodingTeam.net';
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo CODINGTEAM_ACCUEIL_TEXT2; ?></h2>

<p><?php echo CODINGTEAM_PROJETLIBRE_55; ?></p>

<?php
if(IsLogged())
{
  if(isset($_POST['date']))
  {
		
		$date = $_POST['date'];
		$heure = $_POST['heure'];
		$auteur = $pseudo;
		
		$titre = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['titre'])));
		$adresse = strtolower(harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['url']))));
		$type = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['type'])));
		$license = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['license'])));

if(empty($_POST['texte'])) {
exit('Error (0).');
}
if (!ereg("^[0-9A-Za-z ]+$", $adresse)) {
exit('Error (1).');
}

$traduction = "";
$choix0 = $_POST['traduc'];
$n = 0;
for ($n = 0 ; $n <= 50 ; $n ++) {
if (isset($choix0[$n])) { 
$traduction .= $choix0[$n].", "; 
} }

$lang = "";
$choix01 = $_POST['lang'];
$n = 0;
for ($n = 0 ; $n <= 50 ; $n ++) {
if (isset($choix01[$n])) { 
$lang .= $choix01[$n].", "; 
} }

if(!empty($_POST['weblink']) OR $_POST['weblink'] != 'http://') { $image =utf8_decode($_POST['weblink']); }
	else { $image = "n/a"; }

		$description = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['texte'])));
  
		//On vérifie que ce n'est pas un « double post » Non mais.
		$test = mysql_query("SELECT titre,adresse FROM ct2_os WHERE titre = '$titre' OR adresse = '$adresse' ");
		if (mysql_num_rows($test)) {
			exit('Error.');
		}

	if ( $_POST['TEST'] == 'TEST1') { //multiplateformes
		$operating = $_POST['osfacile01'];
	}
	
	elseif ( $_POST['TEST'] == 'TEST2') { //seulement
		$operating = $_POST['osfacile'];
	}

	elseif ( $_POST['TEST'] == 'TEST3') { //assemblage
		$operating = "";
		$choix01 = $_POST['osfacile0'];
		$n = 0;
		for ($n = 0 ; $n <= 50 ; $n ++) {
			if (isset($choix01[$n])) { 
				$operating .= $choix01[$n].", "; 
			}
		}
	}	

  		//Ajout dans la base de donnéees
  		mysql_query("INSERT INTO ct2_os (date,heure,auteur,titre,adresse,type,traduction,license,langage,operating,logo,description) VALUES ('$date','$heure','$auteur','$titre','$adresse','$type','$traduction','$license','$lang','$operating','$image','$description') ") or die (mysql_error());
	
		if (file_exists('rss/cache/cache-rss-rss-projets.xml')) {
			unlink('rss/cache/cache-rss-rss-projets.xml');
		}
		
		echo '<p><b>'.CODINGTEAM_PROJETLIBRE_56.'</b></p>';
  }
  else
  {
 ?>
<form action="<?php echo $racine; ?>/osadd_<?php echo $ct_lang; ?>.php" method="post" enctype="multipart/form-data" id="form">
<p>
<p style="margin:20px;border-left:1px #8e8e8e dotted;padding:10px;background:#f4f4f4;"><?php echo CODINGTEAM_PROJETLIBRE_59; ?></p>

<input type="hidden" name="date" value="<?php echo date("d/m/Y"); ?>" />
<input type="hidden" name="heure" value="<?php echo date("H:i:s"); ?>" />

    <b><?php echo CODINGTEAM_PROJETLIBRE_43; ?></b><br />
&nbsp;<input type="text" name="titre" style="width:350px;" maxlength="30" /><br /><br />

    <b><?php echo CODINGTEAM_PROJETLIBRE_44; ?></b><br />
&nbsp;<input type="text" name="url" style="width:350px;" maxlength="30" />.codingteam.net<br /><br />

    <b><?php echo CODINGTEAM_PROJETLIBRE_45; ?></b><br />
&nbsp;<select name="type"  style="width:350px;">
    <option value="Bases de données"><?php echo CODINGTEAM_CATLOG_1; ?></option>
    <option value="Administration"><?php echo CODINGTEAM_CATLOG_2; ?></option>
    <option value="Sécurité"><?php echo CODINGTEAM_CATLOG_3; ?></option>
	<option value="Entreprise et finances"><?php echo CODINGTEAM_CATLOG_4; ?></option>
	<option value="Programmation"><?php echo CODINGTEAM_CATLOG_5; ?></option>
	<option value="Internet"><?php echo CODINGTEAM_CATLOG_6; ?></option>
	<option value="Jeux"><?php echo CODINGTEAM_CATLOG_7; ?></option>
	<option value="Bureau"><?php echo CODINGTEAM_CATLOG_8; ?></option>
	<option value="Multimédia"><?php echo CODINGTEAM_CATLOG_9; ?></option>
	<option value="Image et graphisme"><?php echo CODINGTEAM_CATLOG_10; ?></option>
	<option value="Matériel"><?php echo CODINGTEAM_CATLOG_11; ?></option>
	<option value="Calcul"><?php echo CODINGTEAM_CATLOG_12; ?></option>
	<option value="CAO"><?php echo CODINGTEAM_CATLOG_13; ?></option>
	<option value="Systèmes d'exploitation"><?php echo CODINGTEAM_CATLOG_14; ?></option>
	<option value="Autre"><?php echo CODINGTEAM_CATLOG_15; ?></option>
</select><br /><br />

    <b><?php echo CODINGTEAM_PROJETLIBRE_46; ?></b><br />
&nbsp;<select name="license"  style="width:350px;">
<option value="Academic Free License">Academic Free License</option>
<option value="CeCILL">CeCILL</option>
<option value="Common Public License">Common Public License</option>
<option value="Open Software License">Open Software License</option>
<option value="Public domain">Public domain</option>
<optgroup label="GNU">
<option value="General Public License 3.0" selected="selected">General Public License 3.0</option>
<option value="General Public License 2.0">General Public License 2.0</option>
<option value="General Public License">General Public License</option>
<option value="Lesser General Public License">Lesser General Public License</option>
</optgroup>
<optgroup label="Software">
<option value="Apache License 2.0">Apache License 2.0</option>
<option value="Apache Software License">Apache Software License</option>
<option value="Apple Public Source Licenses">Apple Public Source Licenses</option>
<option value="BSD License">BSD License</option>
<option value="Eiffel Forum Licence 2.0">Eiffel Forum Licence 2.0</option>
<option value="IBM Public License">IBM Public License</option>
<option value="Intel Open Source License">Intel Open Source License</option>
<option value="Mozilla Public License 1.0">Mozilla Public License 1.0</option>
<option value="Mozilla Public License 1.1">Mozilla Public License 1.1</option>
<option value="Netscape Public License 1.0">Netscape Public License 1.0</option>
<option value="Netscape Public License 1.1">Netscape Public License 1.1</option>
<option value="PHP License">PHP License</option>
<option value="Perl Artistic Licence">Perl Artistic Licence</option>
<option value="Python License">Python License</option>
<option value="Python Software Foundation License">Python Software Foundation License</option>
<option value="Sleepycat Software Product License">Sleepycat Software Product License</option>
<option value="Sun Industry Standards Source License">Sun Industry Standards Source License</option>
<option value="Sun Public License">Sun Public License</option>
<option value="W3C Software License">W3C Software License</option>
<option value="wxWindows Library License">wxWindows Library License</option>
<option value="zlib/libpng License">zlib/libpng License</option>
<option value="Zope Public License">Zope Public License</option>
</optgroup>

</select><br /><br />

    <b><?php echo CODINGTEAM_PROJETLIBRE_47; ?></b><br />
&nbsp;<select name="traduc[]" size="10" style="width:220px;" multiple="multiple">
<?php
	include('lang/languagelist.fr.utf8.inc.php');

	$orig = $projects_language_list;


for( $i=0; $i < sizeof($projects_language_list); $i++ ) {

	$langid = $projects_language_list[$i];
	
	if($ct_lang == 'fr') {
		$val = '<option value="'.$langid.'"';
		if( $i == 0 ) { $val .= 'selected="selected"'; }
		$val .= '>'.$projects_language_list[$i].'</option>';	
		$rendu_langues[$i] = $val;
	}
	else {
		include('lang/languagelist.'.$ct_lang.'.utf8.inc.php');

		$val = '<option value="'.$orig[$i].'"';
		if( $i == 0 ) { $val .= 'selected="selected"'; }
		$val .= '>'.$projects_language_list[$i].'</option>';		
		$rendu_langues[$i] = $val;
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
	if( $i == 0 ) { echo 'selected="selected"'; }
	echo '>'.$lang[$i].'</option>';
}
?>
</select><br /><br />

<br /><b><?php echo CODINGTEAM_PROJETLIBRE_49; ?></b>
<div style="padding:10px;margin-right:20px;border-top: #8e8e8e 1px dashed;border-left: #8e8e8e 1px dashed;border-bottom: #8e8e8e 1px dashed;border-right: #8e8e8e 1px dashed;padding-left:20px;">

<input type="radio" id="chkb_1" value="TEST1" name="TEST" checked="checked" />&nbsp;<label for="chkb_1"><b><?php echo CODINGTEAM_PROJETLIBRE_13; ?></b></label>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<input type="radio" id="chkb_5" value="all" name="osfacile01" checked="checked" />&nbsp;<label for="chkb_5"><?php echo CODINGTEAM_PROJETLIBRE_50; ?></label><br />
<input type="radio" id="chkb_4" value="indeplat" name="osfacile01" />&nbsp;<label for="chkb_4"><?php echo CODINGTEAM_PROJETLIBRE_12; ?></label><br />
</div>

<input type="radio" id="chkb_13" value="TEST3" name="TEST" />&nbsp;<label for="chkb_13"><b><?php echo CODINGTEAM_PROJETLIBRE_14; ?></b></label>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<input type="checkbox" id="chkb_3" value="posix" name="osfacile0[]" />&nbsp;<label for="chkb_3">POSIX (GNU/Linux, BSD, UNIX)</label><br />
<input type="checkbox" id="chkb_2" value="bsd" name="osfacile0[]" />&nbsp;<label for="chkb_2">BSD (*BSD, Mac OS)</label><br />
<input type="checkbox" id="chkb_22" value="ms" name="osfacile0[]" />&nbsp;<label for="chkb_22">MS-DOS - Microsoft Windows</label>
</div>

<input type="radio" id="chkb_0" value="TEST2" name="TEST" />&nbsp;<label for="chkb_0"><b><?php echo CODINGTEAM_PROJETLIBRE_15; ?></b></label>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<input type="radio" id="chkb_6" value="onlywin" name="osfacile" />&nbsp;<label for="chkb_6">MS-DOS - Microsoft Windows</label><br />
<input type="radio" id="chkb_7" value="onlymac" name="osfacile" />&nbsp;<label for="chkb_7">Mac OS</label><br />
<input type="radio" id="chkb_8" value="onlylinux" name="osfacile" />&nbsp;<label for="chkb_8">GNU/Linux</label><br />
<input type="radio" id="chkb_9" value="onlybsd" name="osfacile" />&nbsp;<label for="chkb_9">BSD</label><br />
<input type="radio" id="chkb_10" value="onlyunix" name="osfacile" />&nbsp;<label for="chkb_10">UNIX</label><br />
<input type="radio" id="chkb_11" value="onlymain" name="osfacile" />&nbsp;<label for="chkb_11">Mainframes</label><br />
</div>


</div>

<p><br />
<input type="checkbox" name="filetojoin" value="oui" id="chkb_12" onClick="GereControle('chkb_12', 'texte_12', '1');" checked="checked" />&nbsp;<label for="chkb_12"><?php echo CODINGTEAM_PROJETLIBRE_51; ?></label></p>
<div id="texte_12" style="margin-right:20px;border-top: #8e8e8e 1px dashed;border-left: #8e8e8e 1px dashed;border-bottom: #8e8e8e 1px dashed;border-right: #8e8e8e 1px dashed;padding-left:20px;">
<a href="<?php echo $racine; ?>/contribution-file.php"><?php echo CODINGTEAM_PROJETLIBRE_52; ?></a><br />
<input name="weblink" type="text" value="http://" /><br />
</p></div>

<p>
<br /><br />
<?php echo CODINGTEAM_PROJETLIBRE_53; ?><br />
<?php require('template/form.inc.php'); ?>
&nbsp;<textarea name="texte" rows="30" cols="90"><?php if(isset($_POST['texte'])) { echo htmlspecialchars($_POST['texte']); } ?></textarea><br />

<br /><br /><input type="submit" value="<?php echo CODINGTEAM_FORUM_31; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>

</p></form>


<?php
  }
} else {
echo"<p><i><a href=\"".$racine."/inscription_".$ct_lang.".php\">".CODINGTEAM_PROJETLIBRE_54."</a></i></p>";
}
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
