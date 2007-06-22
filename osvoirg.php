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

if( isset($_GET['tag']) )
{
   if ( $_GET['tag'] == 0 )
   {
      if ( $_POST['tags'] == a )
      {
          Header('Location: '.$racine.'/'.$code.'-bugs_'.$ct_lang.'.html?text='.$_POST['titre']);      
      }
      else
      {
          Header('Location: '.$racine.'/'.$code.'-bugs-'.$_POST['tags'].'_'.$ct_lang.'.html?text='.$_POST['titre']);
      }   
      exit();
   }
   elseif ( $_GET['tag'] == 1 )
   {
      $tags = $_POST['tags'];
      mysql_query("UPDATE ct2_os_bug SET tag = '$tags' WHERE id = '".$_GET['id']."' LIMIT 1");
      Header('Location: '.$racine.'/'.$code.'-bugs-affiche-'.$_GET['id'].'_'.$ct_lang.'.html');
   }
}

$ma = mysql_query("SELECT * FROM ct2_os WHERE adresse = '$code' ");
$mb = mysql_fetch_array($ma);
$titre = $mb['titre'];
$desc = $mb['description'];
$numero = $mb['id'];
$url = $mb['adresse'];

@$opt = $_GET['ops'];
if ($opt == "delete")
{
require(dirname(__FILE__).'/include/members.inc.php');
	if (IsLogged() && IsAdminOrModo($pseudo) OR IsProjectAdmin()) {
		$leidenquestion = $_GET['id'];
		mysql_query("INSERT INTO ct2_os_bug_closed (idbug) VALUES ('$leidenquestion') ") or die (mysql_error());
		Header("Location: ".$racine."/".$code."-bugs_".$ct_lang.".html");
	} else { exit('Error.'); }
}
if ($opt == "open")
{
require(dirname(__FILE__).'/include/members.inc.php');
	if (IsProjectAdmin()) {
		$leidenquestion = $_GET['id'];
		mysql_query("DELETE FROM ct2_os_bug_closed WHERE idbug = '$leidenquestion' ") or die (mysql_error());
		Header("Location: ".$racine."/".$code."-bugs_".$ct_lang.".html");
		} else { exit('Error.'); }
}

$cadreonecat = "os";

$ct_title =  utf8_encode(htmlspecialchars($titre)). ' - CodingTeam.net : '.CODINGTEAM_GAUCHE_23;
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo utf8_encode(htmlspecialchars($titre)); ?> - <?php echo CODINGTEAM_GAUCHE_23; ?></h2>

<?php
$test = True;
if (isset($_GET['action']))
  {
$test = False;
$id = $_GET['id'];
$result = mysql_query("SELECT * FROM ct2_os_bug WHERE id = '$id' LIMIT 1");
while ($row = mysql_fetch_array($result))
{
?>

<?php
$na = mysql_num_rows(mysql_query("SELECT * FROM ct2_os_bug_closed WHERE idbug = '$id' LIMIT 1"));
$psd = $mb['auteur'];
if ($na == 1)
	{
		if (IsProjectAdmin())
			{
				echo "<a href=\"".$racine."/osvoirg.php?ops=open&id=".$id."&p=".$code."&ct_lang=".$ct_lang."\">".CODINGTEAM_PROJETLIBRE_80."</a>";
			}
	}
else
	{
		if (IsLogged() && IsAdminOrModo($pseudo))
			{
				echo "<a href=\"".$racine."/osvoirg.php?ops=delete&id=".$id."&p=".$code."&ct_lang=".$ct_lang."\">Cloturer ce bug en tant qu'administrateur/modérateur</a>";
			}
		else
			{
				if (IsProjectAdmin())
					{
						echo "<a href=\"".$racine."/osvoirg.php?ops=delete&id=".$id."&p=".$code."&ct_lang=".$ct_lang."\">".CODINGTEAM_PROJETLIBRE_81."</a>";
					}
			}
	}

$titreplustard = utf8_encode(htmlspecialchars($row['titre']));
?>

<?php
function difference_date($dateancienne, $nouvelledate)
{ 
/////////////// Première heure
$dateb = $dateancienne;
$ab = explode (" - ", $dateb);
$datea2 = $ab[0];
$dateb2 = $ab[1];

$ac = explode ("/", $datea2);
$JOUR = $ac[0];
$MOIS = $ac[1];
$ANNEE = $ac[2];

$ad = explode (":", $dateb2);
$HEURE = $ad[0];
$MINUTE = $ad[1];
$SECONDE = $ad[2];

$aftershave = $JOUR."/".$MOIS."/".$ANNEE;
$date1 = mktime($HEURE,$MINUTE,str_replace(",", "", $SECONDE),$MOIS,$JOUR,str_replace(",", "", $ANNEE));

///////////// Heure actuelle

$dateb = $nouvelledate;
$ab = explode (" - ", $dateb);
$datea2 = $ab[0];
$dateb2 = $ab[1];

$ac = explode ("/", $datea2);
$JOUR = $ac[0];
$MOIS = $ac[1];
$ANNEE = $ac[2];

$ad = explode (":", $dateb2);
$HEURE = $ad[0];
$MINUTE = $ad[1];
$SECONDE = $ad[2];

$date2 = mktime($HEURE,$MINUTE,str_replace(",", "", $SECONDE),$MOIS,$JOUR,str_replace(",", "", $ANNEE));

///////////// Calcul
$diff_date = $date2-$date1;
$diff['heures'] = (int)($diff_date/(60*60));
$diff['jours'] = (int)($diff_date/(60*60*24));
	Return $diff['jours']." ".CODINGTEAM_PROJETLIBRE_82." (".$diff['heures']." ".CODINGTEAM_PROJETLIBRE_83.")";
}
?>

<table style="border:1px solid #c0c0c0;"><tr>
<td style="padding-left:10px;background:#f0f0f0;height:30px;font-weight:bold;color:#505050;" colspan="4"><?php echo CODINGTEAM_PROJETLIBRE_84; ?><?php echo $id; ?></td>
</tr>
<tr><td style="padding-left:5px;width:150px;font-weight:bold;color:#505050;background:#f4f4f4;"><?php echo CODINGTEAM_PROJETLIBRE_85; ?></td>
<td style="padding-left:5px;width:548px;color:#505050;background:#ffffff;" colspan="3"><?php echo $titreplustard; ?></td></tr>
<tr><td style="padding-left:5px;width:150px;font-weight:bold;color:#505050;background:#f4f4f4;"><?php echo CODINGTEAM_PROJETLIBRE_86; ?></td>
<td style="padding-left:5px;width:198px;color:#505050;background:#ffffff;"><?php echo $row['date']; ?></td>
<td style="padding-left:5px;width:150px;font-weight:bold;color:#505050;background:#f4f4f4;"><?php echo CODINGTEAM_PROJETLIBRE_87; ?></td>
<td style="padding-left:5px;width:198px;color:#505050;background:#ffffff;"><?php echo difference_date($row['date'],date("d/m/Y")." - ".date("H:i:s")); ?></td></tr>
<tr><td style="padding-left:5px;width:150px;font-weight:bold;color:#505050;background:#f4f4f4;"><?php echo CODINGTEAM_PROJETLIBRE_88; ?></td>
<td style="padding-left:5px;width:198px;color:#505050;background:#ffffff;"><?php
$na = mysql_num_rows(mysql_query("SELECT * FROM ct2_os_bug_closed WHERE idbug = '$id' LIMIT 1"));
if ($na == 1) {
echo "<span style='color:#ff0000;'><b>".CODINGTEAM_PROJETLIBRE_89."</b></span>";
} else {
if (mysql_num_rows(mysql_query("SELECT * FROM ct2_os_bug_reply WHERE idrep = '$id' ")) == 0) {
echo "<span style='color:orange;'>".CODINGTEAM_PROJETLIBRE_90."</span>";
} else {
  $donc = 0;
  $plopplop = mysql_query("SELECT * FROM ct2_os_bug_reply WHERE idrep = '$id' GROUP BY auteur ");
  while($dcfinalstock = mysql_fetch_array($plopplop)) {
    if ( CheckProjectAdmin($dcfinalstock['auteur']) ) {
    		$donc ++; }
  }
  if($donc == 0) {
   echo "<span style='color:orange;'>".CODINGTEAM_PROJETLIBRE_90."</span>";
  } else {
	echo "<span style='color:green;'>".CODINGTEAM_PROJETLIBRE_91."</span>";  
  }
} }
?></td>
<td style="padding-left:5px;width:150px;font-weight:bold;color:#505050;background:#f4f4f4;"><?php echo CODINGTEAM_PROJETLIBRE_92; ?></td>
<td style="padding-left:5px;width:198px;color:#505050;background:#ffffff;"><?php echo mysql_num_rows(mysql_query("SELECT * FROM ct2_os_bug_reply WHERE idrep = '$id' ")); ?></td></tr>
<tr><td style="padding-left:5px;width:150px;font-weight:bold;color:#505050;background:#f4f4f4;"><?php echo CODINGTEAM_PROJETLIBRE_93; ?></td>
<td style="padding-left:5px;width:198px;color:#505050;background:#ffffff;"><a href="<?php echo $racine; ?>/profil,<?php echo $row['auteur']; ?>_<?php echo $ct_lang; ?>.html"><?php echo $row['auteur']; ?></a></td>
<td style="padding-left:5px;width:150px;font-weight:bold;color:#505050;background:#f4f4f4;"><?php echo CODINGTEAM_PROJETLIBRE_94; ?></td>
<td style="padding-left:5px;width:198px;color:#505050;background:#ffffff;"><?php
if (mysql_num_rows(mysql_query("SELECT * FROM ct2_os_team WHERE idprojet = '$numero' ORDER BY rang ASC"))) {
?><a href="<?php echo $racine; ?>/<?php echo $url; ?>-aff_<?php echo $ct_lang; ?>.html"><?php echo CODINGTEAM_PROJETLIBRE_95; ?></a><?php } else { ?>
<a href="<?php echo $racine; ?>/profil,<?php echo $mb['auteur']; ?>_<?php echo $ct_lang; ?>.html"><?php echo $mb['auteur']; ?></a><?php } ?>
</td></tr>
</table>

<p>&nbsp;</p>

<table style="border:1px solid #c0c0c0;" width="730"><tr>
<td style="padding-left:10px;background:#f0f0f0;width:715px;height:30px;font-weight:bold;color:#505050;" colspan="2"><?php echo utf8_encode(htmlspecialchars($row['titre'])); ?></td>
</tr>
<tr><td style="padding-left:5px;width:150px;color:#505050;background:#f4f4f4;vertical-align:top;"><b><a href="<?php echo $racine; ?>/profil,<?php echo $row['auteur']; ?>_<?php echo $ct_lang; ?>.html" style="background:#f4f4f4;"><?php echo $row['auteur']; ?></a><br />
<?php
$dateb = $row['date'];
$ab = explode (" - ", $dateb);
$datea2 = $ab[0];
$ac = explode ("/", $datea2);
$JOUR = $ac[0];
$MOIS = $ac[1];
$ANNEE = $ac[2];
echo $JOUR."/".$MOIS."/".$ANNEE;
?></b><br /><br />
<?php echo CODINGTEAM_PROJETLIBRE_87; ?><br />
<?php echo difference_date($row['date'],date("d/m/Y")." - ".date("H:i:s")); ?>
</td>
<td style="padding-left:5px;width:548px;color:#505050;background:#ffffff;vertical-align:top;"><?php
$idaneplusafficher = $row['id'];
  $message = $row['message'];
 echo(bb_parse($message));
?></td></tr>
<tr><td style="background:#f4f4f4;"></td><td style="padding-left:5px;width:150px;color:#505050;vertical-align:top;background: url(<?php echo $racine; ?>/images/edit-redo.png) top left no-repeat;font-weight:bold;padding-left:20px;" colspan="1">
<?php if($row['tag'] == '') {
   echo 'Pas de tag';
} else {
   if ( $row['tag'] == 'b' ) {
       echo CODINGTEAM_PROJETLIBRE_193;
   }
   elseif ( $row['tag'] == 'c' ) {
       echo CODINGTEAM_PROJETLIBRE_194;
   }
   elseif ( $row['tag'] == 'd' ) {
       echo CODINGTEAM_PROJETLIBRE_195;
   }
   elseif ( $row['tag'] == 'e' ) {
       echo CODINGTEAM_PROJETLIBRE_196;
   }
   elseif ( $row['tag'] == 'f' ) {
       echo CODINGTEAM_PROJETLIBRE_197;
   }
   elseif ( $row['tag'] == 'g' ) {
       echo CODINGTEAM_PROJETLIBRE_198;
   }
   elseif ( $row['tag'] == 'h' ) {
       echo CODINGTEAM_PROJETLIBRE_199;
   }
   elseif ( $row['tag'] == 'i' ) {
       echo CODINGTEAM_PROJETLIBRE_200;
   }
   elseif ( $row['tag'] == 'j' ) {
       echo CODINGTEAM_PROJETLIBRE_204;
   }
} 
if(IsProjectAdmin()) { ?><br />
<form action="<?php echo $racine; ?>/osvoirg.php?tag=1&amp;id=<?php echo $row['id']; ?>&amp;p=<?php echo $url; ?>&amp;ct_lang=<?php echo $ct_lang; ?>" method="post" style="margin:0px"><p>
<select name="tags" style="width:200px;" >
<option value="b"><?php echo CODINGTEAM_PROJETLIBRE_193; ?></option>
<option value="j"><?php echo CODINGTEAM_PROJETLIBRE_204; ?></option>
<option value="c"><?php echo CODINGTEAM_PROJETLIBRE_194; ?></option>
<option value="d"><?php echo CODINGTEAM_PROJETLIBRE_195; ?></option>
<option value="e"><?php echo CODINGTEAM_PROJETLIBRE_196; ?></option>
<option value="f"><?php echo CODINGTEAM_PROJETLIBRE_197; ?></option>
<option value="g"><?php echo CODINGTEAM_PROJETLIBRE_198; ?></option>
<option value="h"><?php echo CODINGTEAM_PROJETLIBRE_199; ?></option>
<option value="i"><?php echo CODINGTEAM_PROJETLIBRE_200; ?></option>
</select>&nbsp;&nbsp;
<input type="submit" name="soumettre" value="<?php echo CODINGTEAM_PROJETLIBRE_202; ?>"  style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 22px;" />
</p></form>
<?php } ?></td></tr>
</table>

<?php
$nioniot = mysql_query("SELECT * FROM ct2_os_bug_reply WHERE idrep = '$idaneplusafficher' ORDER BY id ASC") or die (mysql_error());
while ($rowz = mysql_fetch_array($nioniot))
{
?>
<p>&nbsp;</p>

<table style="border:1px solid #c0c0c0;" width="730"><tr>
<td style="padding-left:10px;background:#f0f0f0;width:715px;height:30px;font-weight:bold;color:#505050;" colspan="2"><?php echo utf8_encode(htmlspecialchars($rowz['titre'])); ?></td>
</tr>
<tr><td style="padding-left:5px;width:150px;color:#505050;background:#f4f4f4;vertical-align:top;"><b><a href="<?php echo $racine; ?>/profil,<?php echo $rowz['auteur']; ?>_<?php echo $ct_lang; ?>.html" style="background:#f4f4f4;"><?php echo $rowz['auteur']; ?></a><br />
<?php
$dateb = $rowz['date'];
$ab = explode (" - ", $dateb);
$datea2 = $ab[0];
$ac = explode ("/", $datea2);
$JOUR = $ac[0];
$MOIS = $ac[1];
$ANNEE = $ac[2];
echo $JOUR."/".$MOIS."/".$ANNEE;
?></b><br /><br />
<?php echo CODINGTEAM_PROJETLIBRE_87; ?><br />
<?php echo difference_date($rowz['date'],date("d/m/Y")." - ".date("H:i:s")); ?>
</td>
<td style="padding-left:5px;width:548px;color:#505050;background:#ffffff;vertical-align:top;"><?php
  $message = $rowz['message'];
 echo(bb_parse($message));
?></td></tr>
</table>
<?php
}
?>

<p>&nbsp;</p>

<table style="border:1px solid #c0c0c0;" width="730"><tr>
<td style="padding-left:10px;background:#f0f0f0;width:715px;height:30px;font-weight:bold;color:#505050;" colspan="2"><?php echo CODINGTEAM_PROJETLIBRE_96; ?></td>
</tr>
<tr>
<td style="padding-left:5px;width:715px;color:#505050;background:#ffffff;vertical-align:top;">
<?php if(!IsLogged()) {
echo"<p style=\"padding-left:10px;\"><i>".CODINGTEAM_PROJETLIBRE_97."</i></p>";
} else {

if ($na == 1) {
echo "<span style='color:#ff0000;'><b>".CODINGTEAM_PROJETLIBRE_98."<br />".CODINGTEAM_PROJETLIBRE_99."</b></span>";
} else {
?>
<form action="<?php echo $racine; ?>/osverif11.php?id=<?php echo $numero; ?>&amp;url=<?php echo $url; ?>&amp;idrep=<?php echo $idaneplusafficher; ?>&amp;ct_lang=<?php echo $ct_lang; ?>" method="post" style="margin:0px"><p style="padding:20px;">
<input type="hidden" name="auteur" value="<?php echo $pseudo; ?>" />
    <?php echo CODINGTEAM_PROJETLIBRE_100; ?><br />
<input type="text" name="titre" style="width:385px;" value="Re : <?php echo $titreplustard; ?>" /><br />
    <?php echo CODINGTEAM_PROJETLIBRE_101; ?><br />
<textarea name="texte" rows="10" cols="95"></textarea><br /><br />
<input type="submit" name="soumettre" value="<?php echo CODINGTEAM_FORUM_31; ?>"  style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 22px;" />
</p></form>
<?php } } ?>
</td></tr>
</table>

<div>

<?php
}
  }
else 
  {
?>

<?php echo '<a href="'.$racine.'/rss/rss3-projets-'.$numero.'.xml"><img src="'.$racine.'/images/rss.png" alt="rss syndication" style="border:0px;" /></a>'; ?>

<div style="margin-right:15px;">
<form action="<?php echo $racine; ?>/osvoirg.php?tag=0&amp;p=<?php echo $url; ?>&amp;ct_lang=<?php echo $ct_lang; ?>" method="post" style="margin:0px"><p>
<input type="text" name="titre" style="width:150px;" value="<?php if(isset($_GET['text'])) {
echo harmonise_magic_quotes_gpc(addslashes($_GET['text']));
} ?>" />&nbsp;&nbsp;
<select name="tags" style="width:200px;" >
<option value="a" <?php if(isset($_GET['act']) AND $_GET['act'] == 'a') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_PROJETLIBRE_192; ?></option>
<option value="b" <?php if(isset($_GET['act']) AND $_GET['act'] == 'b') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_PROJETLIBRE_193; ?></option>
<option value="j" <?php if(isset($_GET['act']) AND $_GET['act'] == 'j') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_PROJETLIBRE_204; ?></option>
<option value="c" <?php if(isset($_GET['act']) AND $_GET['act'] == 'c') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_PROJETLIBRE_194; ?></option>
<option value="d" <?php if(isset($_GET['act']) AND $_GET['act'] == 'd') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_PROJETLIBRE_195; ?></option>
<option value="e" <?php if(isset($_GET['act']) AND $_GET['act'] == 'e') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_PROJETLIBRE_196; ?></option>
<option value="f" <?php if(isset($_GET['act']) AND $_GET['act'] == 'f') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_PROJETLIBRE_197; ?></option>
<option value="g" <?php if(isset($_GET['act']) AND $_GET['act'] == 'g') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_PROJETLIBRE_198; ?></option>
<option value="h" <?php if(isset($_GET['act']) AND $_GET['act'] == 'h') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_PROJETLIBRE_199; ?></option>
<option value="i" <?php if(isset($_GET['act']) AND $_GET['act'] == 'i') { echo 'selected="selected"'; } ?>><?php echo CODINGTEAM_PROJETLIBRE_200; ?></option>
</select>&nbsp;&nbsp;
<input type="submit" name="soumettre" value="<?php echo CODINGTEAM_PROJETLIBRE_201; ?>"  style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 22px;" />
</p></form>
</div>


<?php $sta = mysql_num_rows(mysql_query("SELECT * FROM ct2_os_bug WHERE projet = '$numero' ")); if ($sta == 1) { ?>
<p><b><?php echo $sta; ?></b><?php echo CODINGTEAM_PROJETLIBRE_102; ?></p>
<?php } else { ?>
<p><b><?php echo $sta; ?></b><?php echo CODINGTEAM_PROJETLIBRE_103; ?></p>
<?php } ?>

<table><tr>
<td style="border-right: 1px #8e8e8e dashed;width:100px;"><b><?php echo CODINGTEAM_PROJETLIBRE_104; ?></b></td>
<td style="padding-left:5px;border-right: 1px #8e8e8e dashed;width:100px;"><b><?php echo CODINGTEAM_PROJETLIBRE_105; ?></b></td>
<td style="padding-left:5px;border-right: 1px #8e8e8e dashed;width:400px;"><b><?php echo CODINGTEAM_PROJETLIBRE_106; ?></b></td>
<td style="padding-left:5px;width:100px;"><b><?php echo CODINGTEAM_PROJETLIBRE_107; ?></b></td>
</tr><?php
$nb_membres_page=20;
@$page=$_GET['page'];
	if(@$debut==""){$debut=0;}  
	if(@$page==""){$page=0;}  
	 $debut=$page*$nb_membres_page;

if(isset($_GET['text'])) {
	$text = harmonise_magic_quotes_gpc(addslashes($_GET['text']));

  	if (isset($_GET['act'])) {
  		if ($_GET['act'] != '' AND !empty($text)) {
			$ac = $_GET['act'];
		
		   $morebeer = "AND (titre LIKE '%$text%' OR message LIKE '%$text%') AND tag = '$ac'";
		}
		else {
			$ac = $_GET['act'];
		
		   $morebeer = "AND tag = '$ac'";
		}
	} elseif (!empty($text)) {
		$morebeer = "AND (titre LIKE '%$text%' OR message LIKE '%$text%')";
	}
}
else 
{
   $morebeer = "";
}


$req1 = "SELECT * FROM ct2_os_bug WHERE projet = '$numero' ".$morebeer;
$req2 = "SELECT * FROM ct2_os_bug WHERE projet = '$numero' ".$morebeer." ORDER BY id DESC LIMIT $debut,$nb_membres_page";


$testouille = mysql_query($req1) or die (mysql_error());
$nb_total=mysql_num_rows($testouille);  

$i = 0;
$result = mysql_query($req2);
while ($row = mysql_fetch_array($result))
{
if ($i & 1) { $couleur="#f0f0f0"; } else { $couleur="#ffffff"; }

$id = $row['id'];
$nb = mysql_num_rows(mysql_query("SELECT * FROM ct2_os_bug_reply WHERE idrep = '$id' "));
?>
<tr><td style="background:<?php echo $couleur; ?>;padding-left:5px;border-right: 1px #8e8e8e dashed;width:100px;">
<?php
$na = mysql_num_rows(mysql_query("SELECT * FROM ct2_os_bug_closed WHERE idbug = '$id' LIMIT 1"));
if ($na == 1) {
echo "<span style='color:#ff0000;'><b>".CODINGTEAM_PROJETLIBRE_89."</b></span>";
} else {
if ($nb == 0) {
echo "<span style='color:orange;'>".CODINGTEAM_PROJETLIBRE_90."</span>";
} else {
  $donc = 0;
  $plopplop = mysql_query("SELECT * FROM ct2_os_bug_reply WHERE idrep = '$id' GROUP BY auteur ");
  while($dcfinalstock = mysql_fetch_array($plopplop)) {
    if ( CheckProjectAdmin($dcfinalstock['auteur']) ) {
    		$donc ++; }
  }
  if($donc == 0) {
   echo "<span style='color:orange;'>".CODINGTEAM_PROJETLIBRE_90."</span>";
  } else {
	echo "<span style='color:green;'>".CODINGTEAM_PROJETLIBRE_91."</span>";  
  }
} }
?></td>
<td style="background:<?php echo $couleur; ?>;padding-left:5px;border-right: 1px #8e8e8e dashed;width:100px;"><i><?php echo $nb; ?></i></td>
<td style="background:<?php echo $couleur; ?>;padding-left:5px;border-right: 1px #8e8e8e dashed;width:400px;"><a href="<?php echo $racine."/".$code."-bugs-affiche-".$row['id']."_".$ct_lang.".html"; ?>" style="background:<?php echo $couleur; ?>;"><?php if ($row['titre'] != "") { echo utf8_encode(htmlspecialchars($row['titre'])); } else { echo"(sans titre)"; } ?></a></td>
<td style="background:<?php echo $couleur; ?>;padding-left:5px;width:100px;"><a href="<?php echo $racine; ?>/profil,<?php echo $row['auteur']; ?>_<?php echo $ct_lang; ?>.html" style="background:<?php echo $couleur; ?>;"><?php echo $row['auteur']; ?></a></td>
</tr>
<?php
$i++;
}
echo"</table><p>&nbsp;</p>";
	if ($page>0) 
		{
		$precedent=$page-1;
		echo "<a href='$racine/$code-bugs-$precedent";
		if (isset($_GET['act'])) { echo "-".$_GET['act']; }
		echo "_".$ct_lang.".html?text=".$text."'>".CODINGTEAM_PROJETLIBRE_41."</a> ";
		}
		$i=0;
		$j=1;
	if($nb_total>$nb_membres_page) 
		{
		while($i<($nb_total/$nb_membres_page))
			{
			if($i!=$page)
			{
			echo" <a href='$racine/$code-bugs-$i";
		if (isset($_GET['act'])) { echo "-".$_GET['act']; }
		echo "_".$ct_lang.".html?text=".$text."'>$j</a> ";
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
		echo " <a href='$racine/$code-bugs-$suivant";
		if (isset($_GET['act'])) { echo "-".$_GET['act']; }
		echo "_".$ct_lang.".html?text=".$text."'>".CODINGTEAM_PROJETLIBRE_42."</a>";
		}
?>
<p>&nbsp;</p>
<div style="margin:10px;padding:20px;border:1px dashed #c0c0c0;background-color:#ffffff;color:#505050;line-height:1.5em;">
<span style="font-size: 190%; letter-spacing: -1px; font-weight: bold; color: #2980DE; margin: 10px 0px 0px 0px; padding: 0px 0px 0px 0px; background-color: inherit;">Avertir d'un Bug</span>
<?php if(!IsLogged()) {
echo"<p><i>".CODINGTEAM_PROJETLIBRE_97."</i></p>";
} else { ?>
<form action="<?php echo $racine; ?>/osverif10.php?id=<?php echo $numero; ?>&amp;url=<?php echo $url; ?>&amp;ct_lang=<?php echo $ct_lang; ?>" method="post" style="margin:0px"><p>
    <?php echo CODINGTEAM_PROJETLIBRE_108; ?><br />
<input type="text" name="titre" style="width:425px;" /><br />
    <?php echo CODINGTEAM_PROJETLIBRE_109; ?><br />
<textarea name="texte" rows="10" cols="95"></textarea><br /><br />
<input type="submit" name="soumettre" value="<?php echo CODINGTEAM_FORUM_31; ?>"  style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 22px;" />
</p></form>
<?php } } ?>
</div>

<?php
if ( $test == False ) 
{
?>
<br /><br />
<?php
echo "<a href=\"".$racine."/".$code."-bugs_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_110."</a>";
}
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>