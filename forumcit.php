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

if(!empty($_POST['texte']))
{
	require('include/members.inc.php');
	require('include/mail.inc.php');
if(!IsLogged())
{
$cap = $_POST['captcha1'];
if ($cap == 0) { $result = "4"; }
if ($cap == 1) { $result = "8"; }
if ($cap == 2) { $result = "6"; }
if ($cap == 3) { $result = "7"; }

if(!isset($_POST['captcha2']))
{
exit("Vous devez remplir la protection anti spam.");
}
else
{
if($_POST['captcha2'] != $result)
{
exit("Vous n'avez pas bien répondu à la question ! Utilisez une calculatrice.");
}
}

$pseudom="ANONYME_".harmonise_magic_quotes_gpc(addslashes($_POST['captcha3']));
}
else
{
$pseudom=addslashes($pseudo);
}
		$date = date("d/m/Y");
		$heure = date("H:i:s");
	$post=$_GET['idb'];
	$cat=$_GET['ida'];
	$message=harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['texte'])));

	mysql_query("INSERT INTO forum_commentaire (sujet,auteur,message,date,heure) VALUES ('$post','$pseudom','$message','$date','$heure')") or die (mysql_error()); 
	mysql_insert_id();

$testouille = mysql_query("SELECT * FROM forum_sujet WHERE id='$post'") or die (mysql_error());
$row = mysql_fetch_array($testouille);
$auteur = $row['auteur'];

$plaintext = "Bonjour, ".$auteur.". Ce mail vous a été envoyé automatiquement car vous avez reçu une réponse à votre message dans le forum intitulé : ".utf8_encode($row['titre']).". Voyez à cette adresse : http://www.codingteam.net/forumvoir,".$cat.",".$post.".html";

$txthtml = '<p>Bonjour '.$auteur.',</p>
<p>Vous recevez ce mail car vous venez de recevoir une réponse à un de vos messages du forum : <b>'.utf8_encode($row['titre']).'</b></p><p><a href="http://www.codingteam.net/forumvoir,'.$cat.','.$post.'.html">Voir votre message</a></p>';

codingteam_send_mail($auteur,harmonise_magic_quotes_gpc(addslashes(utf8_decode("Notification de réponse au sujet : "))).$row['titre'],$plaintext,$txthtml);

$nb_total=mysql_num_rows(mysql_query("SELECT * FROM forum_commentaire WHERE sujet='$post' "));  
$i = 0;
if($nb_total>10) { while($i<($nb_total/10)) {
$i++;
} } else { $i == 0; }
if ($i != 0) { $a = $i - 1; } else { $a = 0; }
Header("Location: ".$racine."/forumvoir,".$cat.",".$post.",".$a.".html");

}

$id=$_GET['idb'];
$ida=$_GET['ida'];
if ($ida == "news") { $cat = CODINGTEAM_FORUM_5; }
if ($ida == "libre") { $cat = CODINGTEAM_FORUM_7; }
if ($ida == "programmation") { $cat = CODINGTEAM_FORUM_9; }
if ($ida == "projets") { $cat = CODINGTEAM_FORUM_11; }
if ($ida == "team") { $cat = CODINGTEAM_FORUM_13; }
if ($ida == "ubunture") { $cat = "Ubuntu Réunion"; } 

 $cadreonecat = 'communaute';
 $ct_title = CODINGTEAM_FORUM_23.' - '.CODINGTEAM_GAUCHE_28.' - CodingTeam.net';
 require(dirname(__FILE__).'/prepend.core.php'); ?>


   <h2><?php echo CODINGTEAM_FORUM_23; ?></h2>


<form id="form" action="<?php echo $racine; ?>/forumcit,<?php echo $ida.','.$id.'_'.$ct_lang; ?>.html" method="post">
<p>
<?php echo CODINGTEAM_FORUM_33; ?><br />
<?php require('template/form.inc.php'); ?>
&nbsp;<textarea name="texte" rows="30" cols="90"><?php
$cite = $_GET['cite'];
$codecite = $_GET['codecite'];

if($cite == "rep") 
{
$array = mysql_fetch_array(mysql_query("SELECT message,auteur FROM forum_commentaire WHERE id = '$codecite' "));
echo "[quote=".$array['auteur']."]".htmlspecialchars(utf8_encode($array['message']))."[/quote]\n\n";
}
else
{
$array = mysql_fetch_array(mysql_query("SELECT message,auteur FROM forum_sujet WHERE id = '$codecite' "));
echo "[quote=".$array['auteur']."]".htmlspecialchars(utf8_encode($array['message']))."[/quote]\n\n";
}
?></textarea><br />


<?php
if(!IsLogged())
{
?>
<p style="margin:20px;border-left:1px #8e8e8e dotted;padding:10px;background:#f4f4f4;">
<b><?php echo CODINGTEAM_DIVERS_22; ?></b><br />
<i><?php echo CODINGTEAM_DIVERS_23; ?></i><br /><br />
<?php 
$nbsites=3;
$nomsite[0]="2+2";
$nomsite[1]="7+1";
$nomsite[2]="4+2";
$nomsite[3]="4+3";

srand((double)microtime()*1000000);
$sitefinal=rand(0,$nbsites);
$captcha = $nomsite[$sitefinal];
?>
<b><?php echo $captcha; ?></b> ?
<input type="hidden" name="captcha1" value="<?php echo $sitefinal; ?>" />
<input type="text" name="captcha2" /><br /><br />
<b><?php echo CODINGTEAM_FORUM_30; ?></b><br /><i>ANONYME_</i><input type="text" name="captcha3" maxlength="7" />
</p>
<?php
}
?>

<br /><input type="submit" value="<?php echo CODINGTEAM_FORUM_31; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>


</p>
</form>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
