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

if (isset($_POST['texte']))
{
$num = $_GET['numero'];
$texte = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['texte'])));

if(mysql_num_rows(mysql_query("SELECT * FROM ct2_os_svn WHERE idprojet = '$num' ")) == 0)
{
mysql_query("INSERT INTO ct2_os_svn (idprojet,texte) VALUES ('$num','$texte')") or die (mysql_error()); 
}
else
{
mysql_query("UPDATE ct2_os_svn SET texte = '$texte' WHERE idprojet = '$num' ") or die (mysql_error()); 
}

$mb = mysql_fetch_array(mysql_query("SELECT * FROM ct2_os WHERE id = '$num' "));
$add = $mb['adresse'];

Header("Location: ".$racine."/".$add."-code_".$ct_lang.".html");
}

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

$ct_title =  utf8_encode(htmlspecialchars($titre)). ' - CodingTeam.net : '.CODINGTEAM_GAUCHE_22;
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo utf8_encode(htmlspecialchars($titre)); ?> - <?php echo CODINGTEAM_GAUCHE_22; ?></h2>

<?php
if(file_exists(dirname(__FILE__).'/code/'.$url.'')) {

echo '<a href="'.$racine.'/websvn/rss.php?repname='.$code.'"><img src="'.$racine.'/images/rss.png" alt="rss syndication" style="border:0px;" /></a>';

if(mysql_num_rows(mysql_query("SELECT * FROM ct2_os_svn WHERE idprojet = '$numero' ")) == 0)
{

$pageaafficher = utf8_decode("[h3]".CODINGTEAM_PROJETLIBRE_68."[/h3]
[h4]".CODINGTEAM_PROJETLIBRE_69."[/h4]
[i]".CODINGTEAM_PROJETLIBRE_70."[/i]
[code]svn checkout http://svn.codingteam.net/code/".$mb['adresse']."[/code]
[i][lien=http://www.codingteam.net/websvn/listing.php?repname=".$mb['adresse']."]".CODINGTEAM_PROJETLIBRE_71."[/lien][/i]


[h4]".CODINGTEAM_PROJETLIBRE_72."[/h4]
[i]".CODINGTEAM_PROJETLIBRE_73."[/i]
[url=mailto:webmaster@codingteam.net]".CODINGTEAM_PROJETLIBRE_74."[/url]");
echo bb_parse($pageaafficher);

}
else
{

$req = mysql_fetch_array(mysql_query("SELECT * FROM ct2_os_svn WHERE idprojet = '$numero' "));
$txt = $req['texte'];
$pageaafficher = $txt;
echo bb_parse($txt);

}
if (IsProjectAdmin()) { ?>
<p style="border-bottom:1px #8e8e8e dotted;">&nbsp;</p>
<h3><?php echo CODINGTEAM_PROJETLIBRE_75; ?></h3>
<p><i><?php echo CODINGTEAM_PROJETLIBRE_76; ?></i></p>

<form id="form" action="<?php echo $racine; ?>/osvoiri.php?numero=<?php echo $numero; ?>&amp;ct_lang=<?php echo $ct_lang; ?>" method="post">
<p>
<?php echo CODINGTEAM_PROJETLIBRE_77; ?><br />
<?php include('template/form.inc.php'); ?>
&nbsp;<textarea name="texte" rows="30" cols="90"><?php echo utf8_encode($pageaafficher); ?></textarea><br />

<br /><input type="submit" value="<?php echo CODINGTEAM_FORUM_31; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</form>

<?php } 
} else {

if (IsProjectAdmin()) {
echo '<h3>'.CODINGTEAM_PROJETLIBRE_138.'</h3>
<p>'.CODINGTEAM_PROJETLIBRE_139.'</p>';

echo '<p><i>'.CODINGTEAM_PROJETLIBRE_140.'</i></p>';
} else {
echo '<h3>'.CODINGTEAM_PROJETLIBRE_138.'</h3>
<p>'.CODINGTEAM_PROJETLIBRE_139.'</p>';

}

}
?>

<div style="margin:50px;border: 1px #6DA6E2 dashed;">
<p style="padding-left:30px;font-weight:bold;text-transform:uppercase;"><?php echo CODINGTEAM_PROJETLIBRE_78; ?></p>
<p style="padding-left:20px;"><?php echo CODINGTEAM_PROJETLIBRE_79; ?><br />
<a href="<?php echo $racine; ?>/forumvoir,news,87.html"><?php echo CODINGTEAM_BAS_8; ?></a></p>
</div>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
