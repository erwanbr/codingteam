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
$mb = mysql_fetch_array($ma);
$titre = $mb['titre'];
$desc = $mb['description'];
$numero = $mb['id'];
$url = $mb['adresse'];

$cadreonecat = "os";

$ct_title =  utf8_encode(htmlspecialchars($titre)). ' - CodingTeam.net : '.CODINGTEAM_GAUCHE_25;
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo utf8_encode(htmlspecialchars($titre)); ?> - <?php echo CODINGTEAM_GAUCHE_25; ?></h2>

<?php
$lang_menu = '<p>
<a href="'.$racine.'/'.$code.'-trad-add_'.$ct_lang.'.html"><b>Ajouter des textes</b></a><br />
<a href="'.$racine.'/'.$code.'-trad-i_'.$ct_lang.'.html"><b>Importer</b></a><br />
<a href="'.$racine.'/'.$code.'-trad-e_'.$ct_lang.'.html"><b>Exporter</b></a><br />
<a href="'.$racine.'/'.$code.'-trad-mod_'.$ct_lang.'.html"><b>Modèle</b></a>
</p>
<p><b>Traduction :</b></p>
<p>
<a href="'.$racin.'/'.$code.'-trad-l_'.$ct_lang.'.html"><b>Liste des traducteurs</b></a><br />
<a href="'.$racine.'/'.$code.'-trad-s_'.$ct_lang.'.html"><b>Statistiques</b></a>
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
<h4>Modèle</h4>
<p>&nbsp;</p>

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

echo "<p><i>Modèle mis à jour !</i></p>";

}
else
{
?>
<form action="<?php echo $racine; ?>/<?php echo $code; ?>-trad-mod.html" method="post" enctype="multipart/form-data" id="form">
<p>
Modèle :<br />
<textarea rows="1" cols="1" style="width:550px;height:400px;" name="description"><?php
$sel = mysql_query("SELECT * FROM ct2_os_trad_tem WHERE idprojet = '$numero'");
$row = mysql_fetch_array($sel);
echo $row['template'];
?></textarea>
</p>
<p>
<input type="submit" value="Mettre à jour le modèle" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</p>
</form>

<p><b>Aide :</b></p>
<ul>
<li>Pour insérer le texte traduit, écrivez <b>[txtid=X]</b> ou X est le numéro du texte (affiché sur la gauche).</li>
<li>Pour insérer le texte non traduit, écrivez <b>[notxtid=X]</b> ou X est le numéro du texte (affiché sur la gauche).</li>
<li>La dernière proposition est prise en compte.</li>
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
<p><b>Administration :</b></p>
<p>
<?php echo $lang_menu; ?>
</p>
  </div>

<div style="padding-right:15px;margin-right:175px;border-right:1px #8e8e8e dotted;">

<p>&nbsp;</p>
<h4>Exporter</h4>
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

<form action="<?php echo $racine; ?>/<?php echo $code; ?>-trad-e.html" method="post" enctype="multipart/form-data" id="form">
<p>
Choisissez la langue :<br /><select name="lang" style="width:200px;">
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
</select><br /><br />
<input type="radio" name="type" value="0" />&nbsp;selon le modèle<br />
<input type="radio" name="type" value="1" checked="checked" />&nbsp;un texte par ligne<br />
</p>
<p>
<input type="submit" value="Créer le fichier de traduction" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</p>
</form>

<p>&nbsp;</p>

<p style="margin-left:10px;border-left:1px #8e8e8e dotted;padding-left:5px;"><b>Liste des traducteurs de l'application</b> :</p>
<?php
$selectmetrad = mysql_query("SELECT * FROM ct2_os_trad_prop WHERE idprojet = '$numero' GROUP BY lang");
while ($rowage = mysql_fetch_array($selectmetrad))
{
echo"<p style=\"margin-left:10px;border-left:1px #8e8e8e dotted;padding-left:5px;\"><i>".$rowage['lang']."</i>";
$lgfrigo = $rowage['lang'];
$selectmetrad2 = mysql_query("SELECT * FROM ct2_os_trad_prop WHERE idprojet = '$numero' AND lang = '$lgfrigo' GROUP BY auteur ");
while ($rowing = mysql_fetch_array($selectmetrad2))
{
echo "<br /><a href=\"".$racine."/profil,".$rowing['auteur'].".html\">".$rowing['auteur']."</a>";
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
<p><b>Administration :</b></p>
<p>
<?php echo $lang_menu; ?>
</p>
  </div>

<div style="padding-right:15px;margin-right:175px;border-right:1px #8e8e8e dotted;">

<p>&nbsp;</p>
<h4>Importer</h4>
<p>&nbsp;</p>

<?php
if(isset($_POST['avatar']))
{
$lang = $_POST['lang'];
$sep1 = $_POST['sep1'];
$sep2 = $_POST['sep2'];
$avatar = $_POST['avatar'];

$Fnm = $avatar;
$tableau = file($Fnm);
$i=0;
while(list($cle,$val) = each($tableau))
 {
if ($sep1 != "" && $sep2 != "") {
$array=explode($sep1,addslashes($val)); 
$array2=explode($sep2,$array[1]);
$texte = $array2[0];
}
elseif ($sep1 == "" && $sep2 == "") {
$texte = $val;
}
elseif ($sep1 != "" && $sep2 == "") {
$array=explode($sep1,$val);
$texte = $array[1];
}

if ($texte != "" && $texte != "\n")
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
echo "<p><i>Tous les textes ont été importés !<br /><a href=\"".$racine."/".$code."-trad-lang-0.html\">Aller aux textes.</a></i></p>";
unlink($avatar);
}
elseif(isset($_POST['sepa']))
{
$sep1 = $_POST['sepa'];
$sep2 = $_POST['sepb'];
$lang = $_POST['lang'];

$rep="upload/";
   $savefile= $rep.$code.$numero.$_FILES['file']['name'];
   $temp = $_FILES['file']['tmp_name'];
   if (move_uploaded_file($temp, $savefile))
		{
$file = $code.$numero."".$_FILES['file']['name'];

$avatar = "upload/".$file;

////

echo "<p>Vérifiez si tous les textes sont corrects :</p>";
$Fnm = $avatar;
if (file_exists($Fnm))
{
$tableau = file($Fnm);
$i=0;
while(list($cle,$val) = each($tableau))
 {
if ($i & 1) { $couleur="#f0f0f0"; } else { $couleur="#ffffff"; }

if ($sep1 != "" && $sep2 != "") {
$array=explode($sep1,$val); 
$array2=explode($sep2,$array[1]);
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
echo "<p><i>Algorythme des séparateurs incorrect ! Vérifiez votre configuration.</i></p>";
}

if ($texte != "" && $texte != "\n")
  {
echo "<div style=\"width:550px;background:".$couleur.";padding:5px;\"><b>".$i."</b>&nbsp;&nbsp;".htmlspecialchars($texte)."</div>";
$i++;
  }
 }
if ($i == 0) { echo "<p><i>Aucun texte n'a pu être récupéré !</i></p>"; } else {
?>
<form action="<?php echo $racine; ?>/<?php echo $code; ?>-trad-i.html" method="post" enctype="multipart/form-data" id="form">
<p>
<?php /* ?> <input type="hidden" name="lang" value="Français" /> <?php */ ?>
Choisissez la langue dans laquelle vous allez importer les textes :<br /><select name="lang" style="width:200px;">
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
</select>
</p>
<p>
<input type="hidden" name="sep1" value='<?php echo stripslashes($sep1); ?>' />
<input type="hidden" name="sep2" value='<?php echo stripslashes($sep2); ?>' />
<input type="hidden" name="avatar" value="<?php echo $avatar; ?>" />
<input type="submit" value="Confirmer l'importation de ces textes" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</p>
</form>
<?php
// echo "<p><a href=\"".$racine."/osvoird.php?p=".$code."&affiche=i&lang=".$lang."&sep1=".stripslashes($sep1)."&sep2=".addslashes($sep2)."&avatar=".$avatar."\"><b>Confirmer l'importation de ces textes</b></a></p>"; 
}
}

////
		}
   else
		{
echo "<p><i>Erreur !<br />Le fichier n'a pas été correctement uploadé.</i></p>";
		}
}
else
{
?>
<form action="<?php echo $racine; ?>/<?php echo $code; ?>-trad-i.html" method="post" enctype="multipart/form-data" id="form">
<p>
<input type="hidden" name="lang" value="Français" />
Séparateurs :<br /><input type="text" name="sepa" value=">" style="width:15px;" />&nbsp;&nbsp;Texte&nbsp;&nbsp;<input type="text" name="sepb" value="<" style="width:15px;" /><br /><br />
Fichier :<br /><input type="file" name="file" />
</p>
<p>
<input type="submit" value="Traduire ce texte" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</p>
</form>
<p>&nbsp;</p>
<p><b>Aide :</b><br />
Voici comment utiliser les séparateurs :
</p>
<ul>
<li>en choisissant deux séparateurs, de cette manière, le texte est récupéré entre ces deux séparateurs.<br />Exemple : ><b>Texte</b><</li>
<li>en ne choisissant pas de séparateurs, ainsi, le texte est récupéré à chaque nouvelle ligne.<br />Exemple : <b>Texte</b></li>
<li>en ne choisissant que le premier séparateur, là, le texte est récupéré après celui çi.<br />Exemple : =<b>Texte</b></li>
</ul>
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

echo "<p><i>Votre traduction est en ligne !</i></p>";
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
<h4>Traduction du projet en <?php
 echo $langtouse; ?></h4>
<p>&nbsp;</p>

<?php
$nb_total = mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero'"));
$nbmbr = 10;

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
while ($row = mysql_fetch_array($texteatraduire))
{
$langtextechaine = $row['lang'];
if ($i & 1) { $couleur="#f0f0f0"; } else { $couleur="#ffffff"; }
?><form action="<?php echo $racine; ?>/osvoird.php?p=<?php echo $code; ?>&affiche=lang&texte=<?php echo $row['id']; ?>&id=<?php echo $idtouse; if(isset($_GET['page'])) { echo "&page=".$_GET['page']; } ?>" method="post" enctype="multipart/form-data" id="form" style="padding:5px;border:1px #8e8e8e solid;margin-bottom:15px;"><div style="background:<?php echo $couleur; ?>;margin:5px;padding-left:5px;padding-right:5px;padding-top:10px;padding-bottom:10px;">
<div style="width:35px;border-right:1px #8e8e8e dotted;font-weight:bold;float:left;margin-right:5px;"><?php echo $row['idtexteprojet']; ?></div>
<span style="color:#ff0000;"><i><?php echo htmlspecialchars($row['texte']); ?></i></span>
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
<td style="float:left;width:80px;padding-left:15px;"><a href="<?php echo $racine; ?>/profil,<?php echo $row2['auteur']; ?>.html"><?php echo $row2['auteur']; ?></a>
</td><td style="margin-left:5px;border-left:1px #8e8e8e dotted;padding:5px;background:<?php echo $couleur2; ?>;width:450px;">
<?php echo stripslashes(htmlspecialchars($row2['texte'])); ?><br /><span style="color:#6633FF;"><i><?php echo $row2['cause']; ?></i></span>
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
<input type="radio" name="cause" value="Traduction" disabled="disabled" />&nbsp;Traduction
<input type="radio" name="cause" value="Correction" checked="checked" />&nbsp;Correction
<input type="radio" name="cause" value="Reformulation" />&nbsp;Reformulation<br />
<?php
}
else
{
?>
<input type="radio" name="cause" value="Traduction" checked="checked" />&nbsp;Traduction
<input type="radio" name="cause" value="Correction" />&nbsp;Correction
<input type="radio" name="cause" value="Reformulation" />&nbsp;Reformulation<br />
<?php
}
?>
<input type="submit" value="Traduire ce texte" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
<?php
}
else
{
echo "<i>Les traductions sont momentanément interrompues !</i>";
}
}
else
{
echo "<i>Connectez vous pour traduire ce texte !</i>";
}
?>
</p></form><?php
$i++;
}
echo"<p>&nbsp;</p>";
if ($page>0) 
	{
	$precedent=$page-1;
	echo "<a href=\"".$racine."/osvoird.php?p=".$code."&affiche=lang&id=".$idtouse."&page=$precedent\"><< Précédent</a>&nbsp;";
	}
	$i=0;
	$j=1;
if($nb_total>$nbmbr) 
	{
	while($i<($nb_total/$nbmbr))
		{
		if($i!=$page)
		{
		echo"&nbsp;<a href=\"".$racine."/osvoird.php?p=".$code."&affiche=lang&id=".$idtouse."&page=$i\">$j</a>&nbsp;";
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
	echo "&nbsp;<a href=\"".$racine."/osvoird.php?p=".$code."&affiche=lang&id=".$idtouse."&page=$suivant\">Suivant >></a>";
	}
?>

</div>
<?php
}
if ($affiche == "add")
{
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

<div style="padding-right:15px;margin-right:175px;border-right:1px #8e8e8e dotted;">

<p>&nbsp;</p>
<h4>Ajouter des textes</h4>
<p>&nbsp;</p>

<?php 
if (isset($_GET['nbtexte'])) {

$nb = $_GET['nbtexte'];
$lang = $_POST['lang'];

for ($b=1; $b <= $nb; $b++)
{
$texte = harmonise_magic_quotes_gpc(addslashes($_POST["texte".$b]));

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

mysql_query("INSERT INTO ct2_os_trad (projet,texte,lang,auteur,idtexteprojet) VALUES ('$numero','$texte','$lang','$pseudo','$newid') ") or die (mysql_error()); 
mysql_insert_id();

}

echo"<p><i>Texte(s) ajouté(s) !</i></p>";

}
elseif (isset($_POST['nbtexte'])) { ?>
<form action="<?php echo $racine; ?>/osvoird.php?p=<?php echo $code; ?>&affiche=add&nbtexte=<?php echo $_POST['nbtexte']; ?>&lang=<?php echo $_POST['lang']; ?>" method="post" enctype="multipart/form-data" id="form">
<p><?php $a = 1; while ($a <= $_POST['nbtexte'] ) { ?>
Texte n°<b><?php echo $a; ?></b> :<br /><input name="texte<?php echo $a; ?>" style="width:500px;"><br /><br />
<?php $a++; } ?></p>
<p>
Choisissez la langue :<br /><select name="lang" style="width:200px;">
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
</select>
</p>
<p>
<input type="submit" value="Valider et ajouter" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</p>
</form>
<?php } else { ?>
<form action="<?php echo $racine; ?>/<?php echo $code; ?>-trad-add.html" method="post" enctype="multipart/form-data" id="form">
<p>Combien de textes voulez vous ajouter ?<br /><select name="nbtexte" style="width:200px;">
<?php $a = 1; while ($a <= 40 ) { ?>
<option value="<?php echo $a; ?>"><?php echo $a; ?></option>
<?php $a++; } ?>
</select>
</p>
<p>
<input type="submit" value="Etape suivante >" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</p>
</form>
<?php } ?>

</div>
<?php
}
else
{
echo "<p><i>Ce projet ne vous appartient pas !</i></p>";
}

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
<p><b>Administration :</b></p>
<p>
<?php echo $lang_menu; ?>
</p>
  </div>
<?php
}
?>

<div style="padding-right:15px;margin-right:175px;border-right:1px #8e8e8e dotted;">
<p>Contrairement au wiki, vous êtes invités à vous <a href="<?php echo $racine; ?>/inscription.php">inscrire</a> afin de proposer vos traductions, puisque cela est directement répercuté sur le projet !</p>

<p>Actuellement, il y a <b><?php echo(mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' "))); ?></b> textes à traduire pour ce projet.<br /><b><?php
$numaaa = mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad_prop WHERE idprojet = '$numero' "));
if ($numaaa == 1) { echo $numaaa."</b> texte a été proposé "; } else { echo $numaaa."</b> textes ont été proposés "; }
?>par les membres contributeurs.</p>

<p>&nbsp;</p>

<h4>Avancement de la traduction</h4>

<?php
$a[0] = "Français";
$a[1] = "Esperanto";
$a[2] = "Anglais";
$a[3] = "Espagnol";
$a[4] = "Allemand";
$a[5] = "Italien";
$a[6] = "Irlandais";
$a[7] = "Portugais";
$a[8] = "Portuguais brésilien";
$a[9] = "Créole";
$a[10] = "Catalan";

$a[11] = "Russe";
$a[12] = "Coréen";
$a[13] = "Chinois simplifié";
$a[14] = "Chinois traditionnel";
$a[15] = "Japonais";
$a[16] = "Thaï";
$a[17] = "Vietnamien";
$a[18] = "Hindi";
$a[19] = "Indonésien";

$a[20] = "Polonais";
$a[21] = "Hongrois";
$a[22] = "Roumain";
$a[23] = "Slovaque";
$a[24] = "Croate";
$a[25] = "Tchèque";
$a[26] = "Slovène";
$a[27] = "Albanais";
$a[28] = "Serbe";
$a[29] = "Estonien";
$a[30] = "Lituanien";
$a[31] = "Bulgare";
$a[32] = "Macédonien";
$a[33] = "Bosnien";
$a[34] = "Géorgien";
$a[35] = "Letton";
$a[36] = "Ukrainien";

$a[37] = "Néerlandais";
$a[38] = "Suédois";
$a[39] = "Finnois";
$a[40] = "Norvégien";
$a[41] = "Danois";
$a[42] = "Islandais";

$a[43] = "Turc";
$a[44] = "Arabe";

$a[45] = "Néware";
$a[46] = "Klingon";
$a[47] = "Nepalais";
$a[48] = "Ourdou";
$a[49] = "Mongol";
$a[50] = "Malais";
$a[51] = "Afrikaans";
$a[52] = "Féringien";
$a[53] = "Kurde";
$a[54] = "Persan";
$a[55] = "Azéri";

$a[56] = "Hébreu";
$a[57] = "Grec";
$a[58] = "Latin";

function percent($fait,$total) {
	$array=explode('.', $fait / $total * 100); 
	return $array[0]; 
}

function multiple($one,$two) {
	$array=explode('.', $one * $two); 
	return $array[0]; 
}

$i = 0;
while ($a[$i] != "")
{
if ($i & 1) { $couleur="#f0f0f0"; } else { $couleur="#ffffff"; }
?>
<table>
<tr>
<td style="width:20px;border-right:1px #8e8e8e dashed;padding:5px;background:<?php echo $couleur; ?>;"><a href="#null" onclick="MonteOuDescend(j=j+1,<?php echo $i; ?>);" style="background:<?php echo $couleur; ?>;"><img src="<?php echo $racine; ?>/images/list-add.png" alt="Equipe de traduction" style="border:0px;width:16px;height:16px;" /></a></td>
<td style="width:200px;border-right:1px #8e8e8e dashed;padding:5px;background:<?php echo $couleur; ?>;"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-trad-lang-<?php echo $i; ?>.html" style="background:<?php echo $couleur; ?>;"><b><?php echo $a[$i]; ?></b></a></td>
<td style="padding-left:30px;width:230px;background:<?php echo $couleur; ?>;"><img src="<?php echo $racine; ?>/images/a.png" alt="progression 1" /><img src="<?php echo $racine; ?>/images/b.png" alt="progression 1" style="width:<?php
$total = mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' "));
$fait = mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad_prop WHERE idprojet = '$numero' AND lang = '$a[$i]' GROUP BY idtexte "));

$fait = $fait + mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' AND lang = '$a[$i]' "));

if ($total == mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' AND lang = '$a[$i]' ")) && $total != 0) { $percent = 100; }
elseif ($total == 0) { $percent = 0; } else { $percent = percent($fait,$total); }

echo multiple($percent,2);
?>px;height:22px;" /><img src="<?php echo $racine; ?>/images/c.png" alt="progression 1" /><img src="<?php echo $racine; ?>/images/d.png" alt="progression 1" style="width:<?php
echo 200 - multiple($percent,2);
?>px;height:22px;" /><img src="<?php echo $racine; ?>/images/e.png" alt="progression 1" /></td><td style="padding-left:5px;width:50px;padding-bottom:5px;background:<?php echo $couleur; ?>;"><b><?php
if ($total == mysql_num_rows(mysql_query("SELECT * FROM ct2_os_trad WHERE projet = '$numero' AND lang = '$a[$i]' ")) && $total != 0) { $percent = 100; } elseif ($total == 0) { $percent = 0; } else { $percent = percent($fait,$total); }
echo $percent;
?>%</b></td>
</tr>
</table>
<div id="WEB20-news<?php echo $i; ?>-container" style="display:none;"><b>Liste des traducteurs :</b>
<div style="margin-left:10px;padding-left:5px;border-left:1px #8e8e8e dotted;">
<?php
$selectmetrad2 = mysql_query("SELECT * FROM ct2_os_trad_prop WHERE idprojet = '$numero' AND lang = '$a[$i]' GROUP BY auteur ");
if (mysql_num_rows($selectmetrad2) == 0) { echo "<i>Aucun traducteur pour cette langue !</i>"; } else {
while ($rowing = mysql_fetch_array($selectmetrad2))
{
echo "<a href=\"".$racine."/profil,".$rowing['auteur'].".html\">".$rowing['auteur']."</a><br />";
} }
?></div>
</div>
<?php
$i++;
}
echo "</div>";
}
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
