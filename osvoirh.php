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

$instig = $mb['auteur'];

if(isset($_GET['auteur']))
  {
	require('include/members.inc.php');  
	require('include/mail.inc.php');  
	
	$numero = $_GET['numero'];
	$ct_lang = $_GET['ct_lang'];
  
   $texte = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['texte'])));
   $auteur = $_GET['auteur'];
   $date = date('d/m/Y');
   $heure = date('H:i:s');
   $page = $_GET['page'];

$plaintext = CODINGTEAM_DIVERS_58."

".CODINGTEAM_DIVERS_59.harmonise_magic_quotes_gpc(htmlspecialchars(stripslashes($_GET['page'])))."
".CODINGTEAM_DIVERS_60.$auteur."
".CODINGTEAM_DIVERS_61.$date." - ".$heure."

".CODINGTEAM_DIVERS_62;

$htmltext = "<p>
".CODINGTEAM_DIVERS_58."
</p>
<p>
".CODINGTEAM_DIVERS_59."<a href='".$racine."/".$code."-doc-".harmonise_magic_quotes_gpc(htmlspecialchars(stripslashes($_GET['page'])))."_".$ct_lang.".html'>".str_replace(" ","_",harmonise_magic_quotes_gpc(htmlspecialchars(stripslashes($_GET['page']))))."</a><br />
".CODINGTEAM_DIVERS_60."<b>".$auteur."</b><br />
".CODINGTEAM_DIVERS_61."<b>".$date."</b> - <b>".$heure."</b>
</p>
<p>
".CODINGTEAM_DIVERS_62."
</p>";

codingteam_send_mail($instig,CODINGTEAM_DIVERS_63.$code,$plaintext,$htmltext);

		mysql_query("INSERT INTO ct2_os_wiki (date,heure,texte,auteur,nompage,projet) VALUES ('$date','$heure','$texte','$auteur','$page','$numero') ") or die (mysql_error()); 
		$newid = mysql_insert_id();

if(isset($_POST['secure'])) {
	mysql_query("INSERT INTO ct2_os_wiki_lock (idpage,idprojet) VALUES ('$newid','$numero') ") or die (mysql_error());
}
		
		if ($page == "Accueil")
		{
			Header("Location: ".$racine."/".$code."-doc_".$ct_lang.".html");
		}
		else
		{
			Header("Location: ".$racine."/".$code."-doc-".str_replace(" ","_",harmonise_magic_quotes_gpc(htmlspecialchars(stripslashes($_GET['page']))))."_".$ct_lang.".html");
		} 
  }

$cadreonecat = "os";

$ct_title =  utf8_encode(htmlspecialchars($titre)). ' - CodingTeam.net : '.CODINGTEAM_GAUCHE_18.' : '.str_replace("_"," ",stripslashes(htmlspecialchars($_GET['page'])));;
 require(dirname(__FILE__).'/prepend.core.php'); ?>

	<h2><?php echo utf8_encode(htmlspecialchars($titre)); ?> - <?php echo CODINGTEAM_GAUCHE_18; ?></h2>

<div class="wiki">
<?php
if(IsLogged()) {
	$auteur = $pseudo;
} else {
	$auteur = $_SERVER["REMOTE_ADDR"]; }
	
if(isset($_GET['page']))
  {
  		$pageenquestion = str_replace("_"," ",stripslashes(htmlspecialchars($_GET['page'])));
  		
  		
		$test = mysql_query("SELECT * FROM ct2_os_wiki WHERE projet = $numero AND nompage = '".addslashes($pageenquestion)."'  ORDER BY id DESC LIMIT 1 ");
		if (mysql_num_rows($test) == 0)
		{
		echo "<a href=\"".$racine."/".$code."-doc-".str_replace(" ","_",$pageenquestion)."_".$ct_lang.".html\"><h3>".$pageenquestion."</h3></a>";

$pageaafficher = utf8_decode("[gauche][img]/images/dialog-warning.png[/img][/gauche][g]".CODINGTEAM_DIVERS_64."[/g]

".CODINGTEAM_DIVERS_65."

".CODINGTEAM_DIVERS_66."");
echo parsewiki(bb_parse($pageaafficher));

echo "<p>&nbsp;</p><i>".date('d/m/Y')." - ".date('H:i:s')." - CodingTeamBot</i>";		
		
		}
		else
		{
		
		echo "<a href=\"".$racine."/".$code."-doc-".str_replace(" ","_",$pageenquestion)."_".$ct_lang.".html\"><h3>".$pageenquestion."</h3></a>";
		$row = mysql_fetch_array($test);
		$IDPOURPLUSTARD = $row['id'];
$pageaafficher = $row['texte'];
echo parsewiki(bb_parse($pageaafficher));

echo "<p>&nbsp;</p><i>".$row['date']." - ".$row['heure']." - ".$row['auteur']."</i>";	
		
		}
  		
  }
else
  {
		$pageenquestion = "Accueil";  		
  		
		$test = mysql_query("SELECT * FROM ct2_os_wiki WHERE projet = $numero AND nompage = 'Accueil' ORDER BY id DESC LIMIT 1 ");
		if (mysql_num_rows($test) == 0)
		{
		echo "<a href=\"".$racine."/".$code."-doc_".$ct_lang.".html\"><h3>".CODINGTEAM_DIVERS_67."</h3></a>";

$pageaafficher = utf8_decode("[gauche][img]/images/dialog-warning.png[/img][/gauche][g]".CODINGTEAM_DIVERS_64."[/g]

".CODINGTEAM_DIVERS_65."

".CODINGTEAM_DIVERS_66."");
echo parsewiki(bb_parse($pageaafficher));

echo "<p>&nbsp;</p><i>".date('d/m/Y')." - ".date('H:i:s')." - CodingTeamBot</i>";		
		
		}
		else
		{
		
		echo "<a href=\"".$racine."/".$code."-doc_".$ct_lang.".html\"><h3>".CODINGTEAM_DIVERS_67."</h3></a>";
		$row = mysql_fetch_array($test);
		$IDPOURPLUSTARD = $row['id'];
$pageaafficher = $row['texte'];
echo parsewiki(bb_parse($pageaafficher));

echo "<p>&nbsp;</p><i>".$row['date']." - ".$row['heure']." - ".$row['auteur']."</i>";	
		
		}	
  }
?>

<?php
$testeuh = mysql_query("SELECT * FROM ct2_os_wiki_lock WHERE idpage = '$IDPOURPLUSTARD' ");
if (mysql_num_rows($testeuh) != 0) { ?>
<img src="<?php echo $racine; ?>/images/cadenas.gif" alt="Lecture seule / Read only" style="border:0px;margin:15px;float:right;" />
<?php } ?>
</div>

<div id="BLOGnavcontainer">
<ul id="BLOGnavlist">
<li id="BLOGactive"><a href="<?php echo $racine."/".$code."-doc_".$ct_lang.".html"; ?>" id="BLOGcurrent"><?php echo CODINGTEAM_DIVERS_67; ?></a></li>

<?php
if (mysql_num_rows($testeuh) == 0)
{

if (IsProjectAdmin())
{
echo"<li><a href=\"".$racine."/osverif15.php?idprojet=".$numero."&idpage=".$IDPOURPLUSTARD."&ct_lang=".$ct_lang."\" style=\"color:#ff0000;font-weight:bold;\">".CODINGTEAM_DIVERS_68."</a></li>";
}
echo "<li><a href=\"#nogo\" onclick=\"showparoles(2);\" >".CODINGTEAM_DIVERS_69."</a></li>";

}
else
{

if (IsProjectAdmin())
{
echo"<li><a href=\"".$racine."/osverif15.php?idprojet=".$numero."&idpage=".$IDPOURPLUSTARD."&ct_lang=".$ct_lang."\" style=\"color:#0f0f0;font-weight:bold;\">".CODINGTEAM_DIVERS_70."</a></li>";
echo "<li><a href=\"#nogo\" onclick=\"showparoles(2);\" >".CODINGTEAM_DIVERS_69."</a></li>";
}

}
?>
<li><a href="#nogo" onclick="showparoles(1);" ><?php echo CODINGTEAM_DIVERS_71; ?></a></li></ul>
</div>

<div id="paroles1" class="cachediv">
						<p style="margin-left:25px;">

<?php
if (isset($_GET['page']))
{
$pa = str_replace("_"," ",$_GET['page']);
}
else
{
$pa = "Accueil";
}
$test = mysql_query("SELECT * FROM ct2_os_wiki WHERE projet = $numero AND nompage = '$pa' ORDER BY id DESC ");
$i = 0;
if(mysql_num_rows($test) == 0) { 
	echo CODINGTEAM_DIVERS_72; 
}
while($row = mysql_fetch_array($test))
{
?>
		<?php if ($i != 0) { ?>

							- <a href="<?php echo $racine."/osvoirharchives.php?p=".$code."&page=".$pageenquestion."&version=".$row['id']."&ct_lang=".$ct_lang; ?>" ><?php echo $row['date']." - ".$row["heure"]; ?> (<b><?php echo $row["auteur"]; ?></b>)</a>
							<br />
		<?php } ?>
<?php
$i++;
}
if ($i == 1) {
	echo CODINGTEAM_DIVERS_72; 
}
?>
						</p>
	</div> 

<div id="paroles2" class="cachediv">
<?php
$testeuh = mysql_query("SELECT * FROM ct2_os_wiki_lock WHERE idpage = '$IDPOURPLUSTARD' ");
if (mysql_num_rows($testeuh) == 0 OR IsProjectAdmin())
{
?>
				<p style="margin:10px;padding:5px;border:1px #6DA6E2 dashed;"><b><?php echo CODINGTEAM_DIVERS_73; ?></b><br />
					<?php echo CODINGTEAM_DIVERS_74; ?><br />
					<?php echo CODINGTEAM_DIVERS_75; ?></p>
				<form id="form" action="<?php echo $racine; ?>/osvoirh.php?p=<?php echo $code; ?>&auteur=<?php echo $auteur; ?>&page=<?php echo $pageenquestion; ?>&numero=<?php echo $numero; ?>&ct_lang=<?php echo $ct_lang; ?>" method="post" enctype="multipart/form-data">
						<p style="margin-left:25px;">
								<?php include('template/form.inc.php'); ?>
							<textarea name="texte" id="texte" rows="25" cols="90"><?php echo utf8_encode(html_entity_decode($pageaafficher)); ?></textarea>
						</p>
						<p style="margin-left:50px;">
							<?php if (mysql_num_rows($testeuh) != 0) { ?>
								<input type="hidden" name="secure" value="yes" />
							<?php } ?>						
							<i><?php echo CODINGTEAM_DIVERS_76; ?></i><br />
							<a href="<?php echo $racine; ?>/contribution-file.php"><i><?php echo CODINGTEAM_DIVERS_77; ?></a></i><br />
							<button name="submit" type="submit" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"><?php echo CODINGTEAM_PROJETLIBRE_26; ?></button>
							<button name="reset" type="reset" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"><?php echo CODINGTEAM_PROJETLIBRE_27; ?></button>
						</p>
					</form>
<?php
}
else
{
?>
						<p style="margin-left:50px;"><?php echo CODINGTEAM_DIVERS_78; ?></p>
<?php
}
?>
</div>


<?php require(dirname(__FILE__).'/append.core.php'); ?>
