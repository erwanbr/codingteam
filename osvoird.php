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

$ma = mysql_query("SELECT * FROM ct2_os WHERE adresse = '$code' ");
$mb = mysql_fetch_array($ma);
$titre = $mb['titre'];
$desc = $mb['description'];
$numero = $mb['id'];
$url = $mb['adresse'];

$cadreonecat = "os";

/////// Les tableaux, c'est bon, mangez en !
$datareceived = $_GET['id'];
	include('lang/languagelist.fr.utf8.inc.php');

	$orig = $projects_language_list;


for( $i=0; $i < sizeof($projects_language_list); $i++ ) {

	$langid = $projects_language_list[$i];
	
	if($ct_lang == 'fr') {
		$orig[$i] = $a[$i] = $projects_language_list[$i];
	}
	else {
		include('lang/languagelist.'.$ct_lang.'.utf8.inc.php');

		$a[$i] = $projects_language_list[$i];
	}						
}

$idtouse = $datareceived;
$langtouse = $orig[$datareceived];
if ($ct_lang != 'fr') {
	$langtodisplay = $a[$datareceived];
}
/////// Les tableaux, c'est bon, mangez en !

$ct_title =  utf8_encode(htmlspecialchars($titre)). ' - CodingTeam.net : '.CODINGTEAM_GAUCHE_25;
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo utf8_encode(htmlspecialchars($titre)); ?> - <?php echo CODINGTEAM_GAUCHE_25; ?></h2>

<?php
$lang_menu = '<p><b>'.CODINGTEAM_PROJETLIBRE_210.'</b><br />
<a href="'.$racine.'/'.$code.'-trad-i_'.$ct_lang.'.html"><b>' . CODINGTEAM_PROJETLIBRE_142 . '</b></a>
</p>
<p><b>'.CODINGTEAM_PROJETLIBRE_211.'</b><br />
<a href="'.$racine.'/'.$code.'-trad-e_'.$ct_lang.'.html"><b>' . CODINGTEAM_PROJETLIBRE_144 . '</b></a><br />
<a href="'.$racine.'/'.$code.'-trad-mod_'.$ct_lang.'.html"><b>' . CODINGTEAM_PROJETLIBRE_145 . '</b></a>
</p>
<p><b>'.CODINGTEAM_PROJETLIBRE_212.'</b><br />
<a href="'.$racine.'/osverif21_'.$ct_lang.'.php?p='.$code.'&numero='.$numero.'&action=0"><b>' . CODINGTEAM_PROJETLIBRE_143 . '</b></a><br />
<a href="javascript:if(confirm(\''.CODINGTEAM_PROJETLIBRE_165.'\')) document.location.href=\''.$racin.'/osverif21_'.$ct_lang.'.php?p='.$code.'&numero='.$numero.'&action=1\'"><b>' . CODINGTEAM_PROJETLIBRE_146 . '</b></a>
</p>';


if (isset($_GET['affiche'])) { $affiche = $_GET['affiche']; } else { $affiche = "index"; }

if ($affiche == "mod")
{

$ma = mysql_query("SELECT * FROM ct2_os WHERE id = '$numero' ");
$mb = mysql_fetch_array($ma);
$auteur = $mb['auteur'];

if (IsProjectAdmin())
{
?>
  <div class="cadre-bordure2">
<?php echo $lang_menu; ?>
  </div>

<div style="padding-right:15px;margin-right:175px;border-right:1px #8e8e8e dotted;">

<p>&nbsp;</p>
<h4><?php echo CODINGTEAM_PROJETLIBRE_145; ?></h4>
<p>&nbsp;</p> <!-- argh -->

<?php
if(isset($_POST['description']))
{
$modele = $_POST['description'];

if (mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad_tem WHERE idprojet = '$numero'")) == 0)
{
mysql_query("INSERT INTO ct2_os_trad_tem (idprojet,template) VALUES ('$numero','$modele') ") or die (mysql_error()); 
}
else
{
mysql_query("UPDATE ct2_os_trad_tem SET template = '$modele' WHERE idprojet = '$numero' ") or die (mysql_error()); 
}

echo "<p><i>" . CODINGTEAM_PROJETLIBRE_152 . "</i></p>";
}
else
{
?>
<form action="<?php echo $racine; ?>/<?php echo $code; ?>-trad-mod_<?php echo $ct_lang; ?>.html" method="post" enctype="multipart/form-data" id="form">
<p>
<?php echo CODINGTEAM_PROJETLIBRE_145; ?> :<br />
<textarea rows="1" cols="1" style="width:550px;height:400px;" name="description"><?php
$sel = mysql_query("SELECT * FROM ct2_os_trad_tem WHERE idprojet = '$numero'");
$row = mysql_fetch_array($sel);
echo $row['template'];
?></textarea>
</p>
<p>
<input type="submit" value="<?php echo CODINGTEAM_PROJETLIBRE_147; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</p>
</form>

<p><b><?php echo CODINGTEAM_PROJETLIBRE_148; ?> :</b></p>
<ul>
<li><?php echo CODINGTEAM_PROJETLIBRE_149; ?></li>
<li><?php echo CODINGTEAM_PROJETLIBRE_150; ?></li>
<li><?php echo CODINGTEAM_PROJETLIBRE_151; ?></li>
</ul>
<?php
}
?>

</div>
<?php
}
}

if ($affiche == "e")
{
$ma = mysql_query("SELECT * FROM ct2_os WHERE id = '$numero' ");
$mb = mysql_fetch_array($ma);
$auteur = $mb['auteur'];

if (IsProjectAdmin())
{
?>
  <div class="cadre-bordure2">
<p><b><?php echo CODINGTEAM_PROJETLIBRE_152; ?> :</b></p>
<p>
<?php echo $lang_menu; ?>
</p>
  </div>

<div style="padding-right:15px;margin-right:175px;border-right:1px #8e8e8e dotted;">

<p>&nbsp;</p>
<h4><?php echo CODINGTEAM_PROJETLIBRE_144; ?></h4>
<p>&nbsp;</p>

<?php 
function template_generate($code){
global $numero;
global $lang;
$nb_total = mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' AND idtexteprojet = '$code[1]' ORDER BY id DESC");
while ($row = mysql_fetch_array($nb_total))
  {
$txt = $row['texte'];
$abc = $row['id'];
$fait = mysql_query("SELECT * FROM ct2_os_trad_prop WHERE idtexte = '$abc' AND lang = '$lang' ORDER BY id DESC LIMIT 1");
while( $row2 = mysql_fetch_array($fait))
   {
$txt = $row2['texte'];
   }
return htmlspecialchars($txt);
  }
} 

function template_generate2($code){
global $numero;
global $lang;
$nb_total = mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' AND idtexteprojet = '$code[1]' ORDER BY id DESC");
while ($row = mysql_fetch_array($nb_total))
  {
$txt = $row['texte'];
return htmlspecialchars($txt);
  }
} 

if(isset($_POST['type']))
{
echo "<textarea rows=\"1\" cols=\"1\" style=\"width:550px;height:600px;\" name=\"description\">";
$lang = $_POST['lang'];
if ($_POST['type'] == 0)
 {

$sel = mysql_query("SELECT * FROM ct2_os_trad_tem WHERE idprojet = '$numero'");
$row = mysql_fetch_array($sel);
$template = $row['template'];
echo preg_replace_callback('#\[txtid=(.+?)\]#si','template_generate',preg_replace_callback('#\[notxtid=(.+?)\]#si','template_generate2',$template));

 }
else
 {
$nb_total = mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' ORDER BY id ASC ");
while ($row = mysql_fetch_array($nb_total))
  {
$txt = $row['texte'];
$abc = $row['id'];
$fait = mysql_query("SELECT * FROM ct2_os_trad_prop WHERE idtexte = '$abc' AND lang = '$lang' ORDER BY id ASC LIMIT 1");
while( $row2 = mysql_fetch_array($fait))
   {
$txt = $row['texte'];
   }
echo htmlspecialchars($txt)."\n";
  }
 }
echo "</textarea>";
}
else
{
?>

<form action="<?php echo $racine; ?>/<?php echo $code; ?>-trad-e_<?php echo $ct_lang; ?>.html" method="post" enctype="multipart/form-data" id="form">
<p>
<?php echo CODINGTEAM_PROJETLIBRE_178; ?><br /><select name="lang" style="width:200px;">
<?php

	include('lang/languagelist.fr.utf8.inc.php');

	$orig = $projects_language_list;

	$parseresult = mysql_query("SELECT traduction FROM ct2_os WHERE id = '$numero' LIMIT 1");
	$parserow = mysql_fetch_array($parseresult);
	$langarray = explode(', ', $parserow['traduction']);
	$orig = $projects_language_list;


for( $a=0; $a < sizeof($projects_language_list); $a++ ) {
	if (in_array($orig[$a], $langarray))
	{
		$langid = $projects_language_list[$a];
		if($ct_lang == 'fr') {
			$val = '<option value="'.$langid.'"';
			$val .= '>'.$projects_language_list[$a].'</option>';	
			$rendu_langues[$a] = $val;
		}
		else {
			include('lang/languagelist.'.$ct_lang.'.utf8.inc.php');
	
			$val = '<option value="'.$orig[$a].'"';
			$val .= '>'.$projects_language_list[$a].'</option>';		
			$rendu_langues[$a] = $val;
		}						
	}
}

sort($rendu_langues);
for( $a=0; $a < sizeof($rendu_langues); $a++ ) {
	echo $rendu_langues[$a];
}
?>
</select><br /><br />
<input id="001" type="radio" name="type" value="0" />&nbsp;<label for="001"><?php echo CODINGTEAM_PROJETLIBRE_207; ?></label><br />
<input id="002" type="radio" name="type" value="1" checked="checked" />&nbsp;<label for="002"><?php echo CODINGTEAM_PROJETLIBRE_208; ?></label><br />
</p>
<p>
<input type="submit" value="<?php echo CODINGTEAM_PROJETLIBRE_209; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</p>
</form>

<p>&nbsp;</p>

<p style="margin-left:10px;border-left:1px #8e8e8e dotted;padding-left:5px;"><b><?php echo CODINGTEAM_PROJETLIBRE_177; ?></b></p>
<?php
$selectmetrad = mysql_query("SELECT * FROM ct2_os_trad_prop WHERE idprojet = '$numero' GROUP BY lang");
while ($rowage = mysql_fetch_array($selectmetrad))
{
echo"<p style=\"margin-left:10px;border-left:1px #8e8e8e dotted;padding-left:5px;\"><i>".$rowage['lang']."</i>";
$lgfrigo = $rowage['lang'];
$selectmetrad2 = mysql_query("SELECT * FROM ct2_os_trad_prop WHERE idprojet = '$numero' AND lang = '$lgfrigo' GROUP BY auteur ");
while ($rowing = mysql_fetch_array($selectmetrad2))
{
echo "<br /><a href=\"".$racine."/profil,".$rowing['auteur']."_".$ct_lang.".html\">".$rowing['auteur']."</a>";
}
echo"</p>";
}
?>

<?php
}
?>

</div>
<?php
}
}

if ($affiche == "i")
{
$ma = mysql_query("SELECT * FROM ct2_os WHERE id = '$numero' ");
$mb = mysql_fetch_array($ma);
$auteur = $mb['auteur'];

if (IsProjectAdmin())
{
?>
  <div class="cadre-bordure2">
<p><b><?php echo CODINGTEAM_PROJETLIBRE_153; ?> :</b></p>
<p>
<?php echo $lang_menu; ?>
</p>
  </div>

<div style="padding-right:15px;margin-right:175px;border-right:1px #8e8e8e dotted;">

<p>&nbsp;</p>
<h4><?php echo CODINGTEAM_PROJETLIBRE_142; ?></h4>
<p>&nbsp;</p>

<?php
if(isset($_POST['avatar']))
{
$st1 = mysql_query("SELECT lang FROM ct2_os_trad WHERE projet = '$numero' GROUP BY lang ORDER BY id DESC LIMIT 1");
$st2 = mysql_fetch_array($st1);
$st3 = $st2['lang'];
$st4 = mysql_num_rows($st1);

$lang = $_POST['lang'];
$sep1 = $_POST['sep1'];
$sep2 = $_POST['sep2'];
$avatar = $_POST['avatar'];

$Fnm = $avatar;
$tableau = file($Fnm);

if ($st4 != 0)
{ // Il y a déjà des textes à traduire
	if ($st3 == $lang)
	{ // On doit alors ajouter les nouveaux textes
		while(list($cle,$val) = each($tableau))
		{
			if ($sep1 != "" && $sep2 != "")
			{
				$array=explode($sep1,addslashes($val)); 
				$array2=explode($sep2,$array[1]);
				$texte = $array2[0];
			}
			elseif ($sep1 == "" && $sep2 == "")
			{
				$texte = $val;
			}
			elseif ($sep1 != "" && $sep2 == "")
			{
				$array=explode($sep1,$val);
				$texte = $array[1];
			}

			if ($texte != "" && $texte != "\n" && $texte != " ")
			{
				$sad = harmonise_magic_quotes_gpc(addslashes($texte));

				$st5 = mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' AND texte = '$sad'");
				if (mysql_num_rows($st5) == 0)
				{
					$test = mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' ORDER BY id DESC");
					$testrow = mysql_fetch_array($test);
					$idtoadding = $testrow['idtexteprojet'];
					$newid = $idtoadding + 1;

					mysql_query("INSERT INTO ct2_os_trad (projet,texte,lang,auteur,idtexteprojet) VALUES ('$numero','$sad','$lang','$pseudo','$newid') ") or die (mysql_error()); 
					mysql_insert_id();
				}
  			}
		}
	} else 
	{ // Pas mal de situations possibles
		$nb_txt_import = 0;
		while(list($cle,$val) = each($tableau))
		{
			if ($sep1 != "" && $sep2 != "")
			{
				$array=explode($sep1,addslashes($val)); 
				$array2=explode($sep2,$array[1]);
				$texte = $array2[0];
			}
			elseif ($sep1 == "" && $sep2 == "")
			{
				$texte = $val;
			}
			elseif ($sep1 != "" && $sep2 == "")
			{
				$array=explode($sep1,$val);
				$texte = $array[1];
			}
			if ($texte != "" && $texte != "\n" && $texte != " ")
			{
				$texttotrad[$nb_txt_import] = addslashes($texte);
				$nb_txt_import ++;
			}
		}
		$st5 = mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero'") or die (mysql_error());
		if (mysql_num_rows($st5) == $nb_txt_import) 
		{ // On doit alors importer tout ça comme des traductions
			$remp = mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' ORDER BY id ASC") or die (mysql_error());
			$i = 0;			
			while ( $rempa = mysql_fetch_array($remp) )
			{ 
				$importa = $texttotrad[$i];
				$idtexta = $rempa['id'];
				$raisona = 'Traduction';

				mysql_query("INSERT INTO ct2_os_trad_prop (idtexte,texte,auteur,idprojet,lang,cause) VALUES ('$idtexta','$importa','$pseudo','$numero','$lang','$raisona') ") or die (mysql_error()); 
				mysql_insert_id();
				
				$i++;
			}
		} else
		{ // On doit alors planter en disant que c'est pas la langue d'import
			exit (CODINGTEAM_PROJETLIBRE_141);
		}
	}
} else
{ // On doit alors faire un import normal
	while(list($cle,$val) = each($tableau))
	{
		if ($sep1 != "" && $sep2 != "")
		{
			$array=explode($sep1,addslashes($val)); 
			$array2=explode($sep2,$array[1]);
			$texte = $array2[0];
		}
		elseif ($sep1 == "" && $sep2 == "")
		{
			$texte = $val;
		}
		elseif ($sep1 != "" && $sep2 == "")
		{
			$array=explode($sep1,$val);
			$texte = $array[1];
		}	
		if ($texte != "" && $texte != "\n" && $texte != " ")
		{
			$sad = harmonise_magic_quotes_gpc(addslashes($texte));

			$test = mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' ORDER BY id DESC");
			if (mysql_num_rows($test) == 0)
			{
				$newid = 0;
			}
			else
			{
				$testrow = mysql_fetch_array($test);
				$idtoadding = $testrow['idtexteprojet'];
				$newid = $idtoadding + 1;
			}
			
			mysql_query("INSERT INTO ct2_os_trad (projet,texte,lang,auteur,idtexteprojet) VALUES ('$numero','$sad','$lang','$pseudo','$newid') ") or die (mysql_error()); 
			mysql_insert_id();
		}
	}
}

echo "<p><i>".CODINGTEAM_PROJETLIBRE_155."<br /><a href=\"".$racine."/".$code."-trad_" . $ct_lang . ".html\">Aller aux textes.</a></i></p>";
unlink($avatar);
}
elseif(isset($_POST['sepa']))
{
$sep1 = $_POST['sepa'];
$sep2 = $_POST['sepb'];
$lang = $_POST['lang'];

$rep="upload/";
   $savefile= $rep.$code.$numero.$_FILES['file']['name'];
	if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['fichier']['name']))
		exit('ERROR : Unidentified error occurred');
   if ($_FILES['file']['type'] != 'text/x-gettext-translation' && !strstr($_FILES['file']['type'], 'text')) {
   	exit('Error.');
   }
   $temp = $_FILES['file']['tmp_name'];
   if (move_uploaded_file($temp, $savefile))
		{
$file = $code.$numero."".$_FILES['file']['name'];

$avatar = "upload/".$file;

////
echo "<p>" . CODINGTEAM_PROJETLIBRE_154 . " :</p>";

$Fnm = $avatar;
if (file_exists($Fnm))
{
$tableau = file($Fnm);
$i=0;
while(list($cle,$val) = each($tableau))
 {
if ($i & 1) { $couleur="#f0f0f0"; } else { $couleur="#ffffff"; }

if ($sep1 != "" && $sep2 != "") {
$array=explode(stripslashes($sep1),$val); 
$array2=explode(stripslashes($sep2),$array[1]);
$texte = $array2[0];
}
elseif ($sep1 == "" && $sep2 == "") {
$texte = $val;
}
elseif ($sep1 != "" && $sep2 == "") {
$array=explode($sep1,$val);
$texte = $array[1];
}
else {
echo "<p><i>" . CODINGTEAM_PROJETLIBRE_155 . "</i></p>";
}

if ($texte != "" && $texte != "\n" && $texte != " 
")
  {
echo "<div style=\"width:550px;background:".$couleur.";padding:5px;\"><b>".$i."</b>&nbsp;&nbsp;".htmlspecialchars($texte)."</div>";
$i++;
  }
 }

if ($i == 0) { echo "<p><i>" . CODINGTEAM_PROJETLIBRE_156 . "</i></p>"; } else {
?>
<form action="<?php echo $racine; ?>/<?php echo $code; ?>-trad-i_<?php echo $ct_lang; ?>.html" method="post" enctype="multipart/form-data" id="form">
<p>
<?php echo CODINGTEAM_PROJETLIBRE_157; ?> :<br /><select name="lang" style="width:200px;">
<?php

	include('lang/languagelist.fr.utf8.inc.php');

	$parseresult = mysql_query("SELECT traduction FROM ct2_os WHERE id = '$numero' LIMIT 1");
	$parserow = mysql_fetch_array($parseresult);
	$langarray = explode(', ', $parserow['traduction']);
	$orig = $projects_language_list;


for( $a=0; $a < sizeof($projects_language_list); $a++ ) {
	if (in_array($orig[$a], $langarray))
	{
		$langid = $projects_language_list[$a];
		if($ct_lang == 'fr') {
			$val = '<option value="'.$langid.'"';
			$val .= '>'.$projects_language_list[$a].'</option>';	
			$rendu_langues[$a] = $val;
		}
		else {
			include('lang/languagelist.'.$ct_lang.'.utf8.inc.php');
	
			$val = '<option value="'.$orig[$a].'"';
			$val .= '>'.$projects_language_list[$a].'</option>';		
			$rendu_langues[$a] = $val;
		}						
	}
}

sort($rendu_langues);
for( $a=0; $a < sizeof($rendu_langues); $a++ ) {
	echo $rendu_langues[$a];
}
?>
</select>
</p>
<p>
<input type="hidden" name="sep1" value='<?php echo stripslashes($sep1); ?>' />
<input type="hidden" name="sep2" value='<?php echo stripslashes($sep2); ?>' />
<input type="hidden" name="avatar" value="<?php echo $avatar; ?>" />
<input type="submit" value="<?php echo CODINGTEAM_PROJETLIBRE_164; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</p>
</form>
<?php
}
}

////
		}
   else
		{
echo "<p><i>" . CODINGTEAM_PROJETLIBRE_159 . "</i></p>";
		}
}
else
{
?>
<form action="<?php echo $racine; ?>/<?php echo $code; ?>-trad-i_<?php echo $ct_lang; ?>.html" method="post" enctype="multipart/form-data" id="form">
<p>
<?php echo CODINGTEAM_PROJETLIBRE_160; ?> :<br /><input type="text" name="sepa" value=">" style="width:50px;" />&nbsp;&nbsp;<i><?php echo CODINGTEAM_PROJETLIBRE_161; ?></i>&nbsp;&nbsp;<input type="text" name="sepb" value="<" style="width:50px;" /><br /><br />

<?php echo CODINGTEAM_PROJETLIBRE_162; ?> :<br /><input type="file" name="file" />
</p>
<p>
<br /><input type="submit" value="<?php echo CODINGTEAM_PROJETLIBRE_164; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</p>
</form>
<?php
}
?>

</div>
<?php
}
}

if ($affiche == "lang")
{

if(isset($_POST['cause']))
{
$texte = $_GET['texte'];
$posting = addslashes($_POST['translate']);
$cause = $_POST['cause'];

mysql_query("INSERT INTO ct2_os_trad_prop (idtexte,texte,auteur,idprojet,lang,cause) VALUES ('$texte','$posting','$pseudo','$numero','$langtouse','$cause') ") or die (mysql_error()); 
mysql_insert_id();

echo "<p><i>" . CODINGTEAM_PROJETLIBRE_167 . "</i></p>";
}

$ma = mysql_query("SELECT * FROM ct2_os WHERE id = '$numero' ");
$mb = mysql_fetch_array($ma);
$auteur = $mb['auteur'];

if (IsProjectAdmin())
{
?>
  <div class="cadre-bordure2">
<p><b>Administration :</b></p>
<p>
<?php echo $lang_menu; ?>
</p>
  </div>
<?php
}
?>

<div style="padding-right:15px;margin-right:175px;border-right:1px #8e8e8e dotted;">

<p>&nbsp;</p>
<h4><?php 
if ($ct_lang == 'fr') {
	echo CODINGTEAM_PROJETLIBRE_168 . ' ' . $langtouse; 
} else {
	echo CODINGTEAM_PROJETLIBRE_168 . ' ' . $langtodisplay; 
}
?></h4>
<p>&nbsp;</p>
<?php
	$parseresult = mysql_query("SELECT traduction FROM ct2_os WHERE id = '$numero' LIMIT 1");
	$parserow = mysql_fetch_array($parseresult);
	$langarray = explode(', ', $parserow['traduction']);

		if (!in_array($langtouse, $langarray))
		{
			echo CODINGTEAM_PROJETLIBRE_206;
		}
		else 
		{ 
?>

<?php
$nb_total = mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero'"));
$nbmbr = 20;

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
$texteatraduire = mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' LIMIT $debut,$nbmbr") or die (mysql_error());
$i = 0;

if ($page>0) 
	{
	$precedent=$page-1;
	echo "<a href=\"".$racine."/".$code."-trad-lang-".$idtouse."-".$precedent."_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_41."</a> ";
	}
	$i=0;
	$j=1;
if($nb_total>$nbmbr) 
	{
	while($i<($nb_total/$nbmbr))
		{
		if($i!=$page)
		{
		echo" <a href=\"".$racine."/".$code."-trad-lang-".$idtouse."-".$i."_".$ct_lang.".html\">$j</a> ";
		}
		else
		{
		echo" <b>$j</b> ";
		}
	$i++;$j++;
	}
	}
if($debut+$nbmbr<$nb_total) 
	{
	$suivant=$page+1;
	echo " <a href=\"".$racine."/".$code."-trad-lang-".$idtouse."-".$suivant."_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_42."</a>";
	}
	
echo '<p>&nbsp;</p>';

while ($row = mysql_fetch_array($texteatraduire))
{
$langtextechaine = $row['lang'];

if ($langtextechaine != $langtouse) {

$testingnewversion = mysql_query("SELECT texte FROM ct2_os_trad_prop WHERE idprojet = '$numero' AND idtexte = '".$row['id']."' AND lang = '$langtextechaine' ORDER BY id DESC LIMIT 1") or die ( mysql_error() );
if ( mysql_num_rows( $testingnewversion ) != 0 ) {
		$row_ = mysql_fetch_array($testingnewversion);
		$texttod = htmlspecialchars($row_['texte']);
} else {
	$texttod = htmlspecialchars($row['texte']);
}

} else {
	$texttod = htmlspecialchars($row['texte']);
}

if ($i & 1) { $couleur="#f0f0f0"; } else { $couleur="#ffffff"; }
?><form action="<?php echo $racine; ?>/osvoird.php?p=<?php echo $code; ?>&affiche=lang&texte=<?php echo $row['id']; ?>&id=<?php echo $idtouse; if(isset($_GET['page'])) { echo "&page=".$_GET['page']; } ?>&ct_lang=<?php echo $ct_lang; ?>" method="post" enctype="multipart/form-data" id="form" style="padding:5px;border:1px #8e8e8e solid;margin-bottom:15px;"><div style="background:<?php echo $couleur; ?>;margin:5px;padding-left:5px;padding-right:5px;padding-top:10px;padding-bottom:10px;">
<div style="width:35px;border-right:1px #8e8e8e dotted;font-weight:bold;float:left;margin-right:5px;"><?php echo $row['idtexteprojet']; ?></div>
<span style="color:#ff0000;"><i><?php echo $texttod; ?></i></span>
</div>
<?php
$abc = $row['id'];
$fait = mysql_query("SELECT * FROM ct2_os_trad_prop WHERE idtexte = '$abc' AND lang = '$langtouse' ORDER BY id ASC");
$a = 0;
while( $row2 = mysql_fetch_array($fait))
{
if ($a & 1) { $couleur2="#f0f0f0"; } else { $couleur2="#ffffff"; }
?>
<table><tr>
<td style="float:left;width:80px;padding-left:15px;"><a href="<?php echo $racine; ?>/profil,<?php echo $row2['auteur']; ?>_<?php echo $ct_lang; ?>.html"><?php echo $row2['auteur']; ?></a>
</td><td style="margin-left:5px;border-left:1px #8e8e8e dotted;padding:5px;background:<?php echo $couleur2; ?>;width:450px;">
<?php echo stripslashes(htmlspecialchars($row2['texte'])); ?><br /><span style="color:#6633FF;"><i><?php
if ($row2['cause'] == 'Traduction')
	echo CODINGTEAM_PROJETLIBRE_169;
elseif ($row2['cause'] == 'Correction')
	echo CODINGTEAM_PROJETLIBRE_170;
elseif ($row2['cause'] == 'Reformulation')
	echo CODINGTEAM_PROJETLIBRE_171; 
?></i></span>
</td>
</tr></table>
<?php
$a++;
}
?>
<p style="background:<?php echo $couleur; ?>;margin:5px;padding-left:5px;padding-right:5px;padding-top:10px;padding-bottom:10px;">
<?php
if (IsLogged())
{
$test = mysql_query("SELECT * FROM ct2_os_trad_state WHERE idprojet = '$numero' ");
if (mysql_num_rows($test) != 0) {
$etat = mysql_fetch_array($test);
$et = $etat['state'];
if ($et == 0) { $new = 0; } else { $new = 1; }
} else { $new = 0; }
if ($new == 0)
{
?>
<input type="text" name="translate" style="width:500px;margin-right:20px;" /><br />
<?php
if($langtouse == $langtextechaine)
{
?>
<input type="radio" name="cause" value="Traduction" id="good0-<?php echo $i; ?>" disabled="disabled" /><label for="good0-<?php echo $i; ?>">&nbsp;<?php echo CODINGTEAM_PROJETLIBRE_169; ?></label>
<input type="radio" name="cause" value="Correction" id="good1-<?php echo $i; ?>" checked="checked" /><label for="good1-<?php echo $i; ?>">&nbsp;<?php echo CODINGTEAM_PROJETLIBRE_170; ?></label>
<input type="radio" name="cause" value="Reformulation" id="good2-<?php echo $i; ?>" /><label for="good2-<?php echo $i; ?>">&nbsp;<?php echo CODINGTEAM_PROJETLIBRE_171; ?><br /></label>
<?php
}
else
{
?>
<input type="radio" name="cause" value="Traduction" id="good0-<?php echo $i; ?>" checked="checked" /><label for="good0-<?php echo $i; ?>">&nbsp;<?php echo CODINGTEAM_PROJETLIBRE_169; ?></label>
<input type="radio" name="cause" value="Correction" id="good1-<?php echo $i; ?>" /><label for="good1-<?php echo $i; ?>">&nbsp;<?php echo CODINGTEAM_PROJETLIBRE_170; ?></label>
<input type="radio" name="cause" value="Reformulation" id="good2-<?php echo $i; ?>" /><label for="good2-<?php echo $i; ?>">&nbsp;<?php echo CODINGTEAM_PROJETLIBRE_171; ?><br /></label>
<?php
}
?>
<input type="submit" value="<?php echo CODINGTEAM_PROJETLIBRE_163; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
<?php
}
else
{
echo "<i>" . CODINGTEAM_PROJETLIBRE_172 . "</i>";
}
}
else
{
echo "<i>" . CODINGTEAM_PROJETLIBRE_173 . "</i>";
}
?>
</p></form><?php
$i++;
}
echo"<p>&nbsp;</p>";
if ($page>0) 
	{
	$precedent=$page-1;
	echo "<a href=\"".$racine."/".$code."-trad-lang-".$idtouse."-".$precedent."_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_41."</a> ";
	}
	$i=0;
	$j=1;
if($nb_total>$nbmbr) 
	{
	while($i<($nb_total/$nbmbr))
		{
		if($i!=$page)
		{
		echo" <a href=\"".$racine."/".$code."-trad-lang-".$idtouse."-".$i."_".$ct_lang.".html\">$j</a> ";
		}
		else
		{
		echo" <b>$j</b> ";
		}
	$i++;$j++;
	}
	}
if($debut+$nbmbr<$nb_total) 
	{
	$suivant=$page+1;
	echo " <a href=\"".$racine."/".$code."-trad-lang-".$idtouse."-".$suivant."_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_42."</a>";
	}
		}
?>

</div>
<?php
}

if ($affiche == "index")
{
$ma = mysql_query("SELECT * FROM ct2_os WHERE id = '$numero' ");
$mb = mysql_fetch_array($ma);
$auteur = $mb['auteur'];

if (IsProjectAdmin())
{
?>
  <div class="cadre-bordure2">
<p><b><?php echo CODINGTEAM_PROJETLIBRE_153; ?> :</b></p>
<p>
<?php echo $lang_menu; ?>
</p>
  </div>
<?php
}
?>

<div style="padding-right:15px;margin-right:175px;border-right:1px #8e8e8e dotted;">
<p><?php echo CODINGTEAM_PROJETLIBRE_180; ?></p>

<p><?php echo CODINGTEAM_PROJETLIBRE_181; ?> <b><?php echo(mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' "))); ?></b> <?php echo CODINGTEAM_PROJETLIBRE_182; ?><br /><b><?php
$numaaa = mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad_prop WHERE idprojet = '$numero' "));
if ($numaaa == 1) { echo $numaaa."</b> " . CODINGTEAM_PROJETLIBRE_183 . " "; } else { echo $numaaa."</b> " . CODINGTEAM_PROJETLIBRE_184 . " "; }
echo CODINGTEAM_PROJETLIBRE_185;
?></p>

<p>&nbsp;</p>

<?php $test = mysql_query("SELECT * FROM ct2_os_trad_state WHERE idprojet = '$numero' ");
$etat = mysql_fetch_array($test);
$et = $etat['state'];
if ($et != 0) { ?>
<img src="<?php echo $racine; ?>/images/cadenas.gif" alt="Locked / Fermé" style="border:0px;float:right;" />
<?php } ?>

<h4><?php echo CODINGTEAM_PROJETLIBRE_186; ?></h4>

<?php
	include('lang/languagelist.fr.utf8.inc.php');

	$orig = $projects_language_list;

	$parseresult = mysql_query("SELECT traduction FROM ct2_os WHERE id = '$numero' LIMIT 1");
	$parserow = mysql_fetch_array($parseresult);
	$langarray = explode(', ', $parserow['traduction']);

for( $i=0; $i < sizeof($projects_language_list); $i++ ) {

	$langid = $projects_language_list[$i];
	
		if($ct_lang == 'fr')
		{
			$orig[$i] = $a[$i] = $projects_language_list[$i];
		}
		else
		{
			include('lang/languagelist.'.$ct_lang.'.utf8.inc.php');
			$a[$i] = $projects_language_list[$i];
		}		
		
}

function percent($fait,$total) {
	$array=explode('.', $fait / $total * 100); 
	return $array[0]; 
}

function multiple($one,$two) {
	$array=explode('.', $one * $two); 
	return $array[0]; 
}

$b = 0;
for($i=0; $i<sizeof($projects_language_list); $i++)
{
if (in_array($orig[$i], $langarray)) {
if ($b & 1) { $couleur="#f0f0f0"; } else { $couleur="#ffffff"; }
$b ++;
?>
<table>
<tr>
<td style="width:20px;border-right:1px #8e8e8e dashed;padding:5px;background:<?php echo $couleur; ?>;"><a href="#nogo" onclick="showparoles(<?php echo $i; ?>);" style="background:<?php echo $couleur; ?>;"><img src="<?php echo $racine; ?>/images/list-add.png" alt="<?php echo CODINGTEAM_PROJETLIBRE_187; ?>" style="border:0px;width:16px;height:16px;" /></a></td>
<td style="width:200px;border-right:1px #8e8e8e dashed;padding:5px;background:<?php echo $couleur; ?>;"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-trad-lang-<?php echo $i; ?>_<?php echo $ct_lang; ?>.html" style="background:<?php echo $couleur; ?>;"><b><?php echo $a[$i]; ?></b></a></td>
<td style="padding-left:30px;width:230px;background:<?php echo $couleur; ?>;"><img src="<?php echo $racine; ?>/images/a.png" alt="progression 1" /><img src="<?php echo $racine; ?>/images/b.png" alt="progression 1" style="width:<?php
$total = mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' "));
$fait = mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad_prop WHERE idprojet = '$numero' AND lang = '$orig[$i]' GROUP BY idtexte "));

$fait = $fait + mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' AND lang = '$orig[$i]' "));

if ($total == mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' AND lang = '$orig[$i]' ")) && $total != 0) { $percent = 100; }
elseif ($total == 0) { $percent = 0; } else { $percent = percent($fait,$total); }

echo multiple($percent,2);
?>px;height:22px;" /><img src="<?php echo $racine; ?>/images/c.png" alt="progression 1" /><img src="<?php echo $racine; ?>/images/d.png" alt="progression 1" style="width:<?php
echo 200 - multiple($percent,2);
?>px;height:22px;" /><img src="<?php echo $racine; ?>/images/e.png" alt="progression 1" /></td><td style="padding-left:5px;width:50px;padding-bottom:5px;background:<?php echo $couleur; ?>;"><b><?php
if ($total == mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' AND lang = '$orig[$i]' ")) && $total != 0) { $percent = 100; } elseif ($total == 0) { $percent = 0; } else { $percent = percent($fait,$total); }
echo $percent;
?>%</b></td>
</tr>
</table>
<div class="cachediv" id="paroles<?php echo $i; ?>" style="margin:5px;">
<b><?php echo CODINGTEAM_PROJETLIBRE_188; ?></b>
<div style="margin-left:10px;padding-left:5px;border-left:1px #8e8e8e dotted;">
<?php echo $fait.' / '.$total; ?>
</div>
<b><?php echo CODINGTEAM_PROJETLIBRE_189; ?></b>
<div style="margin-left:10px;padding-left:5px;border-left:1px #8e8e8e dotted;">
<?php
$selectmetrad2 = mysql_query("SELECT * FROM ct2_os_trad_prop WHERE idprojet = '$numero' AND lang = '$orig[$i]' GROUP BY auteur ");
if (mysql_num_rows($selectmetrad2) == 0) { echo "<i>" . CODINGTEAM_PROJETLIBRE_190 . "</i>"; } else {
while ($rowing = mysql_fetch_array($selectmetrad2))
{
echo "<a href=\"".$racine."/profil,".$rowing['auteur']."_".$ct_lang.".html\">".$rowing['auteur']."</a><br />";
} }
?></div>
</div>
<?php
}
}
echo "</div>";
}
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
