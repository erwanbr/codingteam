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
$code2 = "OUI";
//$cadreonecat = "index";
$cadreonecat = "os";
$id = $_GET['id'];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr">

<head>
<?php
	require_once("config.inc.php");
	require_once("bbcode.inc.php");
	require_once("headers.inc.php");
?>
<title>ProjetsLibres - CodingTeam.net : Modifier</title>
<meta name="description" content="Modifier votre projet." />
</head>
<body>

<?php
$ma = mysql_query("SELECT * FROM ct2_os WHERE id = '$id' ");
$mb = mysql_fetch_array($ma);
$code = $mb['adresse'];
$titre = $mb['titre'];
$numero = $mb['id'];
include("menus_gauche_haut.php");
?>

   <h2>Administration de votre projet</h2>

<div id="forum">
<b>Uploader une fichier :</b><br />Vous pouvez avoir besoin d'inclure un fichier et vous n'avez peut être pas d'hébergement ! Si le fichier fait moins de 8 méga, utilisez donc <a href="<?php echo $racine; ?>/contribution-file.php">ce formulaire</a> pour uploader ce fichier sur CodingTeam et recevoir un lien utilisable sur notre site.
</div>

<?php
if(IsLogged())
{

if(isset($_POST['typedeformulaire']))
{
	if($_POST['typedeformulaire'] == "edit")
	{

		$titre = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['titre'])));
		$adresse = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['url'])));
		$type = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['type'])));
		$license = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['license'])));
		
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


$operating = "n/a";
if($_POST['chkb_11'] == "oui")
{

	if($_POST['facile'] == "bcp")
	{ //Système prédéfini
	
		$alter = $_POST['osfacile'];
		
		if ($alter == "onlytel") { $operating = "Téléphone mobile"; }
			elseif ($alter == "onlyop") { $operating = "Ordinateur de poche (Palm, Pocket PC...)"; }
				elseif ($alter == "onlycon") { $operating = "Console de jeux (Playstation...)"; }
						elseif ($alter == "onlycal") { $operating = "Calculatrices (Casio, Texas Instruments...)"; }
								elseif ($alter == "all") { $operating = "Compatible sur Windows, Macintosh, Linux"; }
										elseif ($alter == "onlywin") { $operating = "Windows uniquement"; }
												elseif ($alter == "onlymac") { $operating = "Macintosh uniquement"; }
														elseif ($alter == "onlylinux") { $operating = "Linux uniquement"; }	
	}
	elseif($_POST['facile'] == "prec")
	{ //Choix du (des) système(s)
	$operating = "";
		$choix1 = $_POST['winmac'];
		$n = 0;
		for ($n = 0 ; $n <= 50 ; $n ++) 
		{
			if (isset($choix1[$n])) 
			{ 
				$operating .= stripslashes($choix1[$n]).", "; 
			} 
		}

		$choix2 = $_POST['linuxbsd'];
		$n = 0;
		for ($n = 0 ; $n <= 800 ; $n ++)
		{
			if (isset($choix2[$n])) { 
				$operating .= stripslashes($choix2[$n]).", "; 
			}
		}
	
	}

}
else
{
$operating = "n/a";
}

		if($_POST['weblink'] != "") { $image = utf8_decode($_POST['weblink']); }
			else { $image = "n/a"; }

		$description = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['texte'])));
  
  		//Update de la table
  			mysql_query("UPDATE ct2_os SET titre = '$titre', adresse = '$adresse', type = '$type', traduction = '$traduction', license = '$license', langage = '$lang', operating = '$operating', logo = '$image', description = '$description' WHERE id = '$id' ") or die (mysql_error());
			echo "<p><i>Modification effectuée !</i></p>";
	}
	if($_POST['typedeformulaire'] == "actus")
	{
		$date = $_POST['date'];
		$heure = $_POST['heure'];
		$auteur = $_POST['auteur'];
		$titre = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['titre'])));
		$message = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['texte'])));

		mysql_query("INSERT INTO ct2_os_actu (titre, auteur, texte, date, heure, projet) VALUES ('$titre','$auteur','$message','$date','$heure','$id') ") or die (mysql_error()); 
		mysql_insert_id();
		unlink("rss/cache/cache-rss-rss2-projets-".$id.".xml");
		echo "<p><i>Actualité ajouté !</i></p>";
	}
	if($_POST['typedeformulaire'] == "screen")
	{
		$titre = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['titre'])));
		$fileto = harmonise_magic_quotes_gpc(addslashes($_POST['weblink']));
		mysql_query("INSERT INTO ct2_os_screen (text,img,projet) VALUES ('$titre','$fileto','$id') ") or die (mysql_error()); 
		mysql_insert_id();
		echo "<p><i>Copie d'écran ajoutée !</i></p>";
	}
	if($_POST['typedeformulaire'] == "download")
	{
		$titre = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['titre'])));
		$version = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['version'])));
		$desc = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['description'])));
		$fileto = harmonise_magic_quotes_gpc(addslashes($_POST['weblink']));
		
		mysql_query("INSERT INTO ct2_os_bin (titre,version,description,file,projet) VALUES ('$titre','$version','$desc','$fileto','$id') ") or die (mysql_error()); 
		mysql_insert_id();
		echo "<p><i>Téléchargement ajouté !</i></p>";
	}
	if($_POST['typedeformulaire'] == "todolist")
	{
		$titre = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['titre'])));
		mysql_query("INSERT INTO ct2_os_todo (projet,etat,description) VALUES ('$id','0','$titre') ") or die (mysql_error()); 
		mysql_insert_id();
		echo "<p><i>Tâche ajoutée !</i></p>";
	}
	if($_POST['typedeformulaire'] == "changetexte")
	{
		$texte1 = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['texte'])));
		$texte2 = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['texte2'])));
		$texte3 = "rien";	
	
$result = mysql_query("SELECT * FROM ct2_os_text WHERE projet = '$id' ") or die (mysql_error());

if (mysql_num_rows($result) == 0) { 

mysql_query("INSERT INTO ct2_os_text (projet,telechargement,traduction,contacter) VALUES ('$id','$texte1','$texte2','$texte3') ") or die (mysql_error()); 
mysql_insert_id();

} else {

mysql_query("UPDATE ct2_os_text SET telechargement='$texte1', traduction='$texte2', contacter='$texte3' WHERE projet='$id' ") or die (mysql_error());

}		
		echo "<p><i>Textes modifiés !</i></p>";
	}
}


$ma = mysql_query("SELECT * FROM ct2_os WHERE id = '$id' ");
$mb = mysql_fetch_array($ma);
$auteur = $mb['auteur'];

if (IsProjectAdmin())
{

?>

<p><a href="javascript:showparoles(1);">Modifier le projet</a></p>
<div id="paroles1" class="cachediv">
<form action="<?php echo $racine; ?>/osadmin.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data" id="form">
<p>

<input type="hidden" name="typedeformulaire" value="edit" />

<i>Vous devez refaire tous les réglages !</i><br />
    <b>Titre :</b><br />
&nbsp;<input type="text" name="titre" style="width:250px;" value="<?php echo htmlspecialchars(utf8_encode($mb['titre'])); ?>" /><br /><b>Note :</b> donnez le nom de votre projet<br /><br />

    <b>Adresse :</b><br />
&nbsp;<input type="text" name="url22" style="width:250px;" value="<?php echo htmlspecialchars(utf8_encode($mb['adresse'])); ?>" disabled="disabled" />.codingteam.net<br /><b>Note :</b> n'utilisez pas de caractères spéciaux ici<br /><br />
<input type="hidden" name="url" style="width:250px;" value="<?php echo htmlspecialchars(utf8_encode($mb['adresse'])); ?>" />

    <b>Type :</b><br />
&nbsp;<select name="type"  style="width:250px;">
    <?php include("catlist.php");?>
</select><br /><b>Note :</b> si vous ne trouvez pas de type correspondant, choisissez <i>Autre</i><br /><br />

    <b>License :</b><br />
&nbsp;<select name="license"  style="width:250px;">
<optgroup label="Licences GNU">
<option value="General Public License 2.0" selected="selected">General Public License 2.0</option>
<option value="General Public License">General Public License</option>
<option value="Lesser General Public License">Lesser General Public License</option>
<option value="Free Documentation License">Free Documentation License</option>
</optgroup>
<optgroup label="Licences logicielles">
<option value="Licence ludique libre">Licence ludique libre</option>
<option value="Licence BSD">Licence BSD</option>
<option value="Licence Apache">Licence Apache</option>
<option value="MPL">MPL</option>
<option value="CeCILL">CeCILL</option>
</optgroup>
<optgroup label="Licences diverses">
<option value="Licence Art Libre">Licence Art Libre</option>
<option value="Licence Libre penserpouragir">Licence Libre penserpouragir</option>
</optgroup>
<optgroup label="Licences libres CreativeCommons">
<option value="CC-BY-2.5 (Attribution)">CC-BY-2.5 (Attribution)</option>
<option value="CC-SA-1.0 (Distribution à l'identique)">CC-SA-1.0 (Distribution à l'identique)</option>
<option value="CC-BY-SA-2.0-FR (Attribution, Distribution à l'identique, Adaptée au droit français)">CC-BY-SA-2.0-FR (Attribution, Distribution à l'identique, Adaptée au droit français)</option>
</optgroup>
</select><br />
<i>Si vous ne savez pas, laissez le choix par défaut !</i><br /><br />

    <b>Traduction :</b><br />
&nbsp;<select name="traduc[]" size="10" style="width:220px;" multiple="multiple">

<option value="Français">Français</option>
<option value="Anglais">Anglais</option>
<option value="Portugais">Portugais</option>
<option value="Russe">Russe</option>
<option value="Espagnol">Espagnol</option>
<option value="Chinois simplifié">Chinois simplifié</option>
<option value="Japonais">Japonais</option>
<option value="Allemand">Allemand</option>
<option value="Polonais">Polonais</option>
<option value="Hongrois">Hongrois</option>
<option value="Néerlandais">Néerlandais</option>
<option value="Roumain">Roumain</option>
<option value="Turc">Turc</option>
<option value="Suédois">Suédois</option>
<option value="Italien">Italien</option>
<option value="Finnois">Finnois</option>
<option value="Hébreu">Hébreu</option>
<option value="Norvégien">Norvégien</option>
<option value="Slovaque">Slovaque</option>
<option value="Croate">Croate</option>
<option value="Arabe">Arabe</option>
<option value="Grec">Grec</option>
<option value="Coréen">Coréen</option>
<option value="Tchèque">Tchèque</option>
<option value="Danois">Danois</option>
<option value="Esperanto">Esperanto</option>
<option value="Slovène">Slovène</option>
<option value="Catalan">Catalan</option>
<option value="Albanais">Albanais</option>
<option value="Serbe">Serbe</option>
<option value="Chinois traditionnel">Chinois traditionnel</option>
<option value="Irlandais">Irlandais</option>
<option value="Klingon">Klingon</option>
<option value="Estonien">Estonien</option>
<option value="Hindi">Hindi</option>
<option value="Nepalais">Nepalais</option>
<option value="Lituanien">Lituanien</option>
<option value="Néware">Néware</option>
<option value="Thaï">Thaï</option>
<option value="Ourdou">Ourdou</option>
<option value="Vietnamien">Vietnamien</option>
<option value="Bulgare">Bulgare</option>
<option value="Portuguais brésilien">Portuguais brésilien</option>
<option value="Latin">Latin</option>
<option value="Islandais">Islandais</option>
<option value="Afrikaans">Afrikaans</option>
<option value="Féringien">Féringien</option>
<option value="Kurde">Kurde</option>
<option value="Persan">Persan</option>
<option value="Macédonien">Macédonien</option>
<option value="Bosnien">Bosnien</option>
<option value="Azéri">Azéri</option>
<option value="Géorgien">Géorgien</option>
<option value="Letton">Letton</option>
<option value="Indonésien">Indonésien</option>
<option value="Ukrainien">Ukrainien</option>
<option value="Mongol">Mongol</option>
<option value="Malais">Malais</option>
<option value="Créole">Créole</option>


</select><br /><b>Note :</b> choisissez les langues disponibles pour votre projet<br /><br />

    <b>Langage(s) utilisé(s) :</b><br />
&nbsp;<select name="lang[]" size="10" style="width:220px;" multiple="multiple">
    <?php include("proglist.php");?>
</select><br /><b>Note :</b> indiquez le ou les langages utilisés dans la conception de votre projet<br /><br />

<br /><input type="checkbox" name="chkb_11" value="oui" onclick="showparoles(2);" id="chkb_11" />&nbsp;<label for="chkb_11">Votre projet vise un (ou plusieurs) systèmes d'exploitation (<b>facultatif</b>)</label></p>
<div id="paroles2" class="cachediv"><div style="border-top: #8e8e8e 1px dashed;border-left: #8e8e8e 1px dashed;border-bottom: #8e8e8e 1px dashed;border-right: #8e8e8e 1px dashed;padding-left:20px;"><p>

<input type="radio" id="chkb_0" value="bcp" name="facile" checked />&nbsp;<label for="chkb_0">Choix d'une plateforme ou d'un système</label></p>
<div style="border-top: #8e8e8e 1px dashed;border-left: #8e8e8e 1px dashed;border-bottom: #8e8e8e 1px dashed;border-right: #8e8e8e 1px dashed;padding-left:20px;margin-left:20px;margin-right:20px;margin-bottom:20px;"><p>

<b>Sélectionner une plateforme :</b><br />
<input type="radio" id="chkb_1" value="onlytel" name="osfacile" />&nbsp;<label for="chkb_1">Téléphone mobile</label><br />
<input type="radio" id="chkb_2" value="onlyop" name="osfacile" />&nbsp;<label for="chkb_2">Ordinateur de poche (Palm, Pocket PC...)</label><br />
<input type="radio" id="chkb_3" value="onlycon" name="osfacile" />&nbsp;<label for="chkb_3">Console de jeux (Playstation...)</label><br />
<input type="radio" id="chkb_4" value="onlycal" name="osfacile" />&nbsp;<label for="chkb_4">Calculatrices (Casio, Texas Instruments...)</label><br />

<br /><b>Sélectionner une famille de système d'exploitation :</b><br />
<input type="radio" id="chkb_5" value="all" name="osfacile" checked />&nbsp;<label for="chkb_5">Compatible sur Windows, Macintosh, Linux</label><br />
<input type="radio" id="chkb_6" value="onlywin" name="osfacile" />&nbsp;<label for="chkb_6">Windows uniquement</label><br />
<input type="radio" id="chkb_7" value="onlymac" name="osfacile" />&nbsp;<label for="chkb_7">Macintosh uniquement</label><br />
<input type="radio" id="chkb_8" value="onlylinux" name="osfacile" />&nbsp;<label for="chkb_8">Linux uniquement</label><br />

</p></div>
<p><input type="radio" id="chkb_a1" value="prec" name="facile" />&nbsp;<label for="chkb_a1">Choix d'un système plus ciblé</label></p>
<div style="border-top: #8e8e8e 1px dashed;border-left: #8e8e8e 1px dashed;border-bottom: #8e8e8e 1px dashed;border-right: #8e8e8e 1px dashed;padding-left:20px;margin-left:20px;margin-right:20px;margin-bottom:20px;"><p>

<b>Sélectionner un OS :</b></p>

<table><tr><td style="width:220px;text-align:center;float:center;">
<select id="texte_1" name="winmac[]" size="10" style="width:220px;" multiple="multiple">
    <?php include("windowslist.php");?>
</select>
</td><td style="width:220px;text-align:center;float:center;">
<select id="texte_2" name="linuxbsd[]" size="10" style="width:220px;" multiple="multiple">
<?php include("linuxlist.php");?>
</select>
</td></tr></table>

<p>
<i>Si vous spécifiez un par un chaque système d'exploitation/distribution visée, les boîtes à cocher précédentes sont ignorées.</i>
</p></div>
</div></div>

<p>
<br /><br />
<input type="checkbox" name="filetojoin" value="oui" id="chkb_12" onClick="GereControle('chkb_12', 'texte_12', '1');" checked />&nbsp;<label for="chkb_12">Spécifier un logo pour votre projet (<b>facultatif</b>)</label></p>
<div id="texte_12" style="border-top: #8e8e8e 1px dashed;border-left: #8e8e8e 1px dashed;border-bottom: #8e8e8e 1px dashed;border-right: #8e8e8e 1px dashed;padding-left:20px;">
<p>Sélectionnez le chemin vers le logo<br />
<b>Lien du logo :</b><br />
<input name="weblink" type="text" value="<?php if ($mb['logo'] != "n/a") { echo $mb['logo']; } ?>" /><br />
</p></div>

<p>
<br /><br />
Texte de votre article :<br />
<?php
echo"	<a onclick=\"ajsmiley('[jamagic]Code Jamagic ici[/jamagic]');\"><img src=\"images/bb_code_jamagic.png\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[php]Code PHP ici[/php]');\"><img src=\"images/bb_code_php.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[cpp]Code C/C++ ici[/cpp]');\"><img src=\"images/bb_code_cpp.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[code]Code ici[/code]');\"><img src=\"images/bb_code_code.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a><br />
	<a onclick=\"ajsmiley('[g]Texte ici[/g]');\"><img src=\"images/bb_bold.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[i]Texte ici[/i]');\"><img src=\"images/bb_italicize.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[s]Texte ici[/s]');\"><img src=\"images/bb_underline.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[quote]Citation ici[/quote]');\"><img src=\"images/bb_quote.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[mail]Email Ici[/mail]');\"><img src=\"images/bb_email.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[img]Adresse image ici[/img]');\"><img src=\"images/bb_image.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[lien=http://monlien.com]Nom du lien[/lien]');\"><img src=\"images/bb_url.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<br />
	<select onchange='document.getElementById(\"form\").texte.value+=this.options[this.selectedIndex].value;'>
	<option class='textfield' value=''>Couleurs</option>
	<option value='[color=Red]Texte ici[/color]' style='color:red;'>Rouge</option>
	<option value='[color=darkred]Texte ici[/color]' style='color:darkred;'>Rouge foncé</option>
	<option value='[color=blue]Texte ici[/color]' style='color:blue;'>Bleu</option>
	<option value='[color=darkblue]Texte ici[/color]' style='color:darkblue;'>Bleu foncé</option>
	<option value='[color=orange]Texte ici[/color]' style='color:orange;'>Orange</option>
	<option value='[color=brown]Texte ici[/color]' style='color:brown;'>Marron</option>
	<option value='[color=yellow]Texte ici[/color]' style='color:yellow;'>Jaune</option>
	<option value='[color=green]Texte ici[/color]' style='color:green;'>Vert</option>
	<option value='[color=violet]Texte ici[/color]' style='color:violet;'>Violet</option>
	<option value='[color=olive]Texte ici[/color]' style='color:olive;'>Olive</option>
	<option value='[color=cyan]Texte ici[/color]' style='color:cyan;'>Cyan</option>
	<option value='[color=indigo]Texte ici[/color]' style='color:indigo;'>Indigo</option>
	<option value='[color=white]Texte ici[/color]' style='color:white;'>Blanc</option>
	<option value='[color=black]Texte ici[/color]' style='color:black;'>Noir</option>
	</select>&nbsp;&nbsp;
	<select onchange='document.getElementById(\"form\").texte.value+=this.options[this.selectedIndex].value;'>
	<option class='textfield' value=''>Tailles</option>
	<option value='[h2]Texte ici[/h2] '>Titre</option>
	<option value='[h3]Texte ici[/h3] '>Sous titre</option>
	<option value='[h4]Texte ici[/h4] '>Paragraphe</option>
	</select>&nbsp;&nbsp;
	<select class='textfield' onchange='document.getElementById(\"form\").texte.value+=this.options[this.selectedIndex].value;'>
	<option value=''>Alignement</option>
	<option value='[droite]Texte ici[/droite]'>Droite</option>
	<option value='[centrer]Texte ici[/centrer]'>Centrer</option>
	<option value='[gauche]Texte ici[/gauche]'>Gauche</option>
	</select>
	<br />
	<a onclick=\"ajsmiley(' :*D');\"><img src=\"".$racine."/images/smileys/face-devil-grin.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :D');\"><img src=\"".$racine."/images/smileys/face-smile-big.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :o');\"><img src=\"".$racine."/images/smileys/face-surprise.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' ;)');\"><img src=\"".$racine."/images/smileys/face-wink.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' B-)');\"><img src=\"".$racine."/images/smileys/face-glasses.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' 0:-)');\"><img src=\"".$racine."/images/smileys/face-angel.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :-(|)');\"><img src=\"".$racine."/images/smileys/face-monkey.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :-*');\"><img src=\"".$racine."/images/smileys/face-kiss.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :)');\"><img src=\"".$racine."/images/smileys/face-smile.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :(');\"><img src=\"".$racine."/images/smileys/face-sad.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :|');\"><img src=\"".$racine."/images/smileys/face-plain.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' ;(');\"><img src=\"".$racine."/images/smileys/face-crying.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>";
?>
&nbsp;<textarea name="texte" rows="30" cols="90"><?php echo htmlspecialchars(utf8_encode($mb['description'])); ?></textarea><br />

<br /><br /><input type="submit" value="Validez !" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>

</p>
</form>
</div>

<p><a href="javascript:showparoles(3);">Ajouter une actualité</a></p>
<div id="paroles3" class="cachediv">
<form action="<?php echo $racine; ?>/osadmin.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data" id="form2">
<p>
<input type="hidden" name="typedeformulaire" value="actus" />

<input type="hidden" name="date" value="<?php echo date("d/m/Y"); ?>" />
<input type="hidden" name="heure" value="<?php echo date("H:i:s"); ?>" />
<input type="hidden" name="auteur" value="<?php echo $pseudo; ?>" />

    <b>Titre :</b><br />
&nbsp;<input type="text" name="titre" style="width:250px;" /><br /><br />

	 <b>Texte de votre article :</b><br />
<?php
echo"	<a onclick=\"ajsmiley2('[jamagic]Code Jamagic ici[/jamagic]',2);\"><img src=\"images/bb_code_jamagic.png\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2('[php]Code PHP ici[/php]',2);\"><img src=\"images/bb_code_php.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2('[cpp]Code C/C++ ici[/cpp]',2);\"><img src=\"images/bb_code_cpp.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2('[code]Code ici[/code]',2);\"><img src=\"images/bb_code_code.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a><br />
	<a onclick=\"ajsmiley2('[g]Texte ici[/g]',2);\"><img src=\"images/bb_bold.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2('[i]Texte ici[/i]',2);\"><img src=\"images/bb_italicize.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2('[s]Texte ici[/s]',2);\"><img src=\"images/bb_underline.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2('[quote]Citation ici[/quote]',2);\"><img src=\"images/bb_quote.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2('[mail]Email Ici[/mail]',2);\"><img src=\"images/bb_email.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2('[img]Adresse image ici[/img]',2);\"><img src=\"images/bb_image.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2('[lien=http://monlien.com]Nom du lien[/lien]',2);\"><img src=\"images/bb_url.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<br />
	<select onchange='document.getElementById(\"form2\").texte.value+=this.options[this.selectedIndex].value;'>
	<option class='textfield' value=''>Couleurs</option>
	<option value='[color=Red]Texte ici[/color]' style='color:red;'>Rouge</option>
	<option value='[color=darkred]Texte ici[/color]' style='color:darkred;'>Rouge foncé</option>
	<option value='[color=blue]Texte ici[/color]' style='color:blue;'>Bleu</option>
	<option value='[color=darkblue]Texte ici[/color]' style='color:darkblue;'>Bleu foncé</option>
	<option value='[color=orange]Texte ici[/color]' style='color:orange;'>Orange</option>
	<option value='[color=brown]Texte ici[/color]' style='color:brown;'>Marron</option>
	<option value='[color=yellow]Texte ici[/color]' style='color:yellow;'>Jaune</option>
	<option value='[color=green]Texte ici[/color]' style='color:green;'>Vert</option>
	<option value='[color=violet]Texte ici[/color]' style='color:violet;'>Violet</option>
	<option value='[color=olive]Texte ici[/color]' style='color:olive;'>Olive</option>
	<option value='[color=cyan]Texte ici[/color]' style='color:cyan;'>Cyan</option>
	<option value='[color=indigo]Texte ici[/color]' style='color:indigo;'>Indigo</option>
	<option value='[color=white]Texte ici[/color]' style='color:white;'>Blanc</option>
	<option value='[color=black]Texte ici[/color]' style='color:black;'>Noir</option>
	</select>&nbsp;&nbsp;
	<select onchange='document.getElementById(\"form2\").texte.value+=this.options[this.selectedIndex].value;'>
	<option class='textfield' value=''>Tailles</option>
	<option value='[h2]Texte ici[/h2] '>Titre</option>
	<option value='[h3]Texte ici[/h3] '>Sous titre</option>
	<option value='[h4]Texte ici[/h4] '>Paragraphe</option>
	</select>&nbsp;&nbsp;
	<select class='textfield' onchange='document.getElementById(\"form2\").texte.value+=this.options[this.selectedIndex].value;'>
	<option value=''>Alignement</option>
	<option value='[droite]Texte ici[/droite]'>Droite</option>
	<option value='[centrer]Texte ici[/centrer]'>Centrer</option>
	<option value='[gauche]Texte ici[/gauche]'>Gauche</option>
	</select>
	<br />
	<a onclick=\"ajsmiley2(' :*D',2);\"><img src=\"".$racine."/images/smileys/face-devil-grin.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2(' :D',2);\"><img src=\"".$racine."/images/smileys/face-smile-big.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2(' :o',2);\"><img src=\"".$racine."/images/smileys/face-surprise.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2(' ;)',2);\"><img src=\"".$racine."/images/smileys/face-wink.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2(' B-)',2);\"><img src=\"".$racine."/images/smileys/face-glasses.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2(' 0:-)',2);\"><img src=\"".$racine."/images/smileys/face-angel.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2(' :-(|)',2);\"><img src=\"".$racine."/images/smileys/face-monkey.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2(' :-*',2);\"><img src=\"".$racine."/images/smileys/face-kiss.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2(' :)',2);\"><img src=\"".$racine."/images/smileys/face-smile.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2(' :(',2);\"><img src=\"".$racine."/images/smileys/face-sad.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2(' :|',2);\"><img src=\"".$racine."/images/smileys/face-plain.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley2(' ;(',2);\"><img src=\"".$racine."/images/smileys/face-crying.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>";
?>
&nbsp;<textarea name="texte" rows="30" cols="90"></textarea><br />

<br /><br /><input type="submit" value="Validez !" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>

</p>
</form>
</div>

<p><a href="javascript:showparoles(4);">Ajouter une copie d'écran</a></p>
<div id="paroles4" class="cachediv">
<form action="<?php echo $racine; ?>/osadmin.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data" id="form2">
<p>
<input type="hidden" name="typedeformulaire" value="screen" />

    <b>Titre :</b><br />
&nbsp;<input type="text" name="titre" style="width:250px;" /><br /><br />

    <b>Image :</b><br />
<input name="weblink" type="text" style="width:250px;"><br />
<i>Tapez le lien vers l'image.</i>

<br /><br /><input type="submit" value="Validez !" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>

</p>
</form>
</div>

<p><a href="javascript:showparoles(5);">Ajouter un téléchargement</a></p>
<div id="paroles5" class="cachediv">
<form action="<?php echo $racine; ?>/osadmin.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data" id="form2">
<table><tr><td style="width:260px;">
    <b>Titre :</b><br />
&nbsp;<input type="text" name="titre" style="width:250px;" />
</td><td>
    <b>Version :</b><br />
&nbsp;<input type="text" name="version" style="width:50px;" />
</td></tr></table><br />
<p>

<input type="hidden" name="typedeformulaire" value="download" />

    <b>Le fichier :</b><br />
&nbsp;<input name="weblink" type="text" style="width:250px;"><br />
<i>Tapez le lien vers le fichier.</i><br />

    <br /><b>Brêve description :</b><br />
&nbsp;<textarea name="description" rows="5" cols="61"></textarea>
    
<br /><br /><input type="submit" value="Validez !" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>

</p>
</form>
</div>

<p><a href="javascript:showparoles(6);">Ajouter une tâche</a></p>
<div id="paroles6" class="cachediv">
<form action="<?php echo $racine; ?>/osadmin.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data" id="form2">
<p>

<input type="hidden" name="typedeformulaire" value="todolist" />

    <b>Description :</b><br />
&nbsp;<input type="text" name="titre" style="width:250px;" />

<br /><br /><input type="submit" value="Validez !" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>

</p>
</form>
</div>

<?php
if(isset($_GET['b']))
{

$test = mysql_query("SELECT * FROM ct2_os_trad_state WHERE idprojet = '$numero' ");
$etat = mysql_fetch_array($test);
$et = $etat['state'];
if ($et == 0) { $new = 1; } else { $new = 0; }

if(mysql_num_rows($test) == 0)
 {
$new = 1;
$test = mysql_query("INSERT INTO ct2_os_trad_state (idprojet,state) VALUES ('$numero','$new') ");
 }
else
 {
$test = mysql_query("UPDATE ct2_os_trad_state SET state = '$new' WHERE idprojet = '$numero' ");
 }

}
?>
<p><a href="<?php echo $racine; ?>/osadmin.php?id=<?php echo $numero; ?>&b=ok">Bloquer/Débloquer l'application de traduction</a><br /><i>Il est conseillé de le faire avant d'exporter.</i><br />Statut actuel : <span style="color:#ff0000;"><b><?php
$test = mysql_query("SELECT * FROM ct2_os_trad_state WHERE idprojet = '$numero' ");
if (mysql_num_rows($test) != 0) {
$etat = mysql_fetch_array($test);
$et = $etat['state'];
if ($et == 0) { echo "Ouvert"; } else { echo "Fermé"; }
} else { echo "Ouvert"; }
?></b></span></p>

<?php
} else {
echo"<p><i>Ce projet ne vous appartient pas !</i></p>";
}
} else {
echo"<p><i>Connectez vous !</i></p>";
}
?>

<?php
include("menus_droite_bas.php");
?>

</body>
</html>
