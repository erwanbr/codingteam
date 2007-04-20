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
 
if(!empty($_POST['texte']) && !empty($_POST['titre']))
{
	require('include/members.inc.php');
if(!IsLogged())
{
$cap = $_POST['captcha1'];
if ($cap == 0) { $result = "4"; }
if ($cap == 1) { $result = "8"; }
if ($cap == 2) { $result = "6"; }
if ($cap == 3) { $result = "7"; }

if(!isset($_POST['captcha2']))
{
exit("Error.");
}
else
{
if($_POST['captcha2'] != $result)
{
exit("Error.");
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
	$cat=$_GET['id'];
	$titre=harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['titre'])));
	$message=harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['texte'])));
	mysql_query("INSERT INTO forum_sujet (titre,auteur,message,cat,type,date,heure) VALUES ('$titre','$pseudom','$message','$cat','post.gif','$date','$heure')") or die (mysql_error()); 
	mysql_insert_id();

   if(file_exists("rss/cache/cache-rss-rss-forum.xml")) {
   	unlink("rss/cache/cache-rss-rss-forum.xml");
   }
	Header("Location: ".$racine."/forum,".$cat."_".$ct_lang.".html");
}

 $id=$_GET['id'];
if ($id == "news") { $cat = CODINGTEAM_FORUM_5; }
if ($id == "libre") { $cat = CODINGTEAM_FORUM_7; }
if ($id == "programmation") { $cat = CODINGTEAM_FORUM_9; }
if ($id == "projets") { $cat = CODINGTEAM_FORUM_11; }
if ($id == "team") { $cat = CODINGTEAM_FORUM_13; }
if ($id == "ubunture") { $cat = "Ubuntu Réunion"; } 
 
 $cadreonecat = 'communaute';
 $ct_title = CODINGTEAM_FORUM_29.' - '.CODINGTEAM_GAUCHE_28.' - CodingTeam.net';
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo $cat.' - '.CODINGTEAM_FORUM_29; ?></h2>

<form id="form" action="<?php echo $racine; ?>/forumadd,<?php echo $id; ?>_<?php echo $ct_lang; ?>.html" method="post">
<p>

&nbsp;<?php echo CODINGTEAM_FORUM_32; ?><br>&nbsp;<input type="text" name="titre" maxlength="50" />
<br /><br />

<?php echo CODINGTEAM_FORUM_33; ?><br />
<?php require('template/form.inc.php'); ?>
&nbsp;<textarea name="texte" rows="30" cols="90"></textarea><br />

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
