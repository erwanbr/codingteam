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

$ct_title =  utf8_encode(htmlspecialchars($titre)). ' - CodingTeam.net : '.CODINGTEAM_GAUCHE_26;
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo utf8_encode(htmlspecialchars($titre)); ?> - <?php echo CODINGTEAM_GAUCHE_26; ?></h2>

<p><?php echo '<a href="'.$racine.'/rss/rss4-projets-'.$numero.'.xml"><img src="'.$racine.'/images/rss.png" alt="rss syndication" style="border:0px;" /></a>'; ?></p>

<?php
$testouille = mysql_query("SELECT * FROM ct2_os_com WHERE projet = '$numero' ") or die (mysql_error());
$nb_total=mysql_num_rows($testouille); 
$nbmbr = 15;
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
$req = mysql_query("SELECT * FROM ct2_os_com WHERE projet = '$numero' ORDER BY ID DESC LIMIT $debut,$nbmbr");


if ($nb_total == 0) {
echo "<i>".CODINGTEAM_PROJETLIBRE_66."</i><br />";
} else {
while($rowz = mysql_fetch_array($req)) {

echo "<table style=\"margin-bottom:10px;\"><tr><td style=\"background:#ffffff;width:100px;margin-right:10px;vertical-align:top;\"><a href=\"".$racine."/profil,".$rowz['auteur']."_".$ct_lang.".html\">".$rowz['auteur']."</a></td><td style=\"border-left:1px #8e8e8e solid;background:#f0f0f0;padding-left:15px;width:600px;\"><p><strong>".utf8_encode(htmlspecialchars($rowz['titre']))."</strong></p>".bb_parse($rowz['message'])."</td></tr></table>";

} }
?>

<p><?php
if ($page>0) 
	{
	$precedent=$page-1;
	echo "<a href=\"".$racine."/".$code."-com-".$precedent."_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_41."</a>&nbsp;";
	}
	$i=0;
	$j=1;
if($nb_total>$nbmbr) 
	{
	while($i<($nb_total/$nbmbr))
		{
		if($i!=$page)
		{
		echo"&nbsp;<a href=\"".$racine."/".$code."-com-".$i."_".$ct_lang.".html\">$j</a>&nbsp;";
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
	echo "&nbsp;<a href=\"".$racine."/".$code."-com-".$suivant."_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_42."</a>";
	}
?></p>


<br /><b><?php echo CODINGTEAM_PROJETLIBRE_62; ?></b><br />
<?php
if(!isset($_SESSION['pseudo']) || !isset($_SESSION['passe']))
	{
?>
<i><a href="<?php echo $racine; ?>/inscription.php"><?php echo CODINGTEAM_GAUCHE_3; ?></a> !
<?php
	}
else
	{
?>
<form id="form" action="<?php echo $racine; ?>/osverif7.php?id=<?php echo $numero; ?>&amp;title=<?php echo $url; ?>&amp;ct_lang=<?php echo $ct_lang; ?>" method="post" style="margin:0px;">
<p>
<input type="hidden" name="auteur" value="<?php echo $pseudo; ?>" />
<?php echo CODINGTEAM_PROJETLIBRE_63; ?>
<br /><input type="text" name="titre" value="" style="width:500px;" /><br /><br />

<?php echo CODINGTEAM_PROJETLIBRE_64; ?><br />
<?php
	echo"	<a onclick=\"ajsmiley(' :D');\"><img src=\"".$racine."/images/smileys/big_smile.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :cool:');\"><img src=\"".$racine."/images/smileys/cool.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :/');\"><img src=\"".$racine."/images/smileys/hmm.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :lol:');\"><img src=\"".$racine."/images/smileys/lol.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :@');\"><img src=\"".$racine."/images/smileys/mad.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :|');\"><img src=\"".$racine."/images/smileys/neutral.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' oO');\"><img src=\"".$racine."/images/smileys/roll.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :(');\"><img src=\"".$racine."/images/smileys/sad.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :)');\"><img src=\"".$racine."/images/smileys/smile.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :P');\"><img src=\"".$racine."/images/smileys/tongue.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' ;)');\"><img src=\"".$racine."/images/smileys/wink.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :o');\"><img src=\"".$racine."/images/smileys/yikes.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>";
?>
<br /><textarea rows="5" cols="61" name="texte"></textarea>
<br /><br />
<input type="submit" value="<?php echo CODINGTEAM_FORUM_31; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 22px;" />
</p>
</form>
<p><a href="<?php echo $racine; ?>/forum,projets_<?php echo $ct_lang; ?>.html"><?php echo CODINGTEAM_PROJETLIBRE_65; ?></a></p>
<?php
	}
?>


<?php require(dirname(__FILE__).'/append.core.php'); ?>
