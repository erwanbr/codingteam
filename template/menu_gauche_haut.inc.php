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
$stock = "ok";
?>
<div id="topofpage"></div>

	<div id="container">

<div id="radiolibre">
<span style="font-family: Arial, Helvetica, sans-serif;font-weight: normal;font-size: 16px;color: #6DA6E2;background-color: #FFFFFF;"><?php echo CODINGTEAM_GAUCHE_1; ?></span>
<table style="margin-top:10px;"><tr>
<td style="width:30px;"><a href="<?php echo $racine; ?>/index_fr.php" style="text-decoration:none;">
<img src="<?php echo $racine; ?>/images/trad/fr.gif" alt="fr" style="margin:5px;border:0px;" /></a></td><td style="width:150px;"><a href="<?php echo $racine; ?>/index_fr.php" style="text-decoration:none;">Français</a></td>
<td style="width:30px;"><a href="<?php echo $racine; ?>/index_en.php" style="text-decoration:none;">
<img src="<?php echo $racine; ?>/images/trad/en.gif" alt="en" style="margin:5px;border:0px;" /></a></td><td style="width:150px;"><a href="<?php echo $racine; ?>/index_en.php" style="text-decoration:none;">English</a></td>
</tr></table>
	</div>

<div id="right">
<?php
if (IsLogged() == FALSE) {
?>
<p><?php echo CODINGTEAM_GAUCHE_2; ?><br />
<a href="<?php echo $racine; ?>/inscription_<?php echo $ct_lang; ?>.php"><?php echo CODINGTEAM_GAUCHE_3; ?></a> -
<a href="<?php echo $racine; ?>/motpasse_<?php echo $ct_lang; ?>.php"><?php echo CODINGTEAM_GAUCHE_4; ?></a></p>
<form action="veriflogin_<?php echo $ct_lang; ?>.php" method="post">
<div style="float:right;margin-top:10px;margin-right:10px;"><input type="submit" value="<?php echo CODINGTEAM_GAUCHE_5; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/></div>
<div>
<input id="textform1" name="idpseudo" type="text"></input><br />
<input id="textform2" name="idpasse" type="password"></input><br />
<input id="textform3" name="autoconnect" value="ok" type="checkbox" checked="checked" /><label for="textform3">&nbsp;<?php echo CODINGTEAM_GAUCHE_6; ?></label>
</div>
</form>
<?php
} else {
$rq1 = mysql_query("SELECT * FROM member WHERE pseudo = '$pseudo' ");
$rw1 = mysql_fetch_array($rq1);
$avatar = $rw1['avatar'];
$avatar = str_replace("../","",$avatar);
?><p>
<img src="<?php echo $racine."/".$avatar; ?>" alt="Photo de <?php echo $pseudo; ?>" style="margin-right:5px;margin-bottom:5px;float:right;width:100px;height:100px;" />
<?php echo CODINGTEAM_GAUCHE_7; ?><b><?php echo $pseudo; ?></b><br />
<a href="<?php echo $racine; ?>/messagerie_<?php echo $ct_lang; ?>.php"><?php echo CODINGTEAM_GAUCHE_8; ?></a><br />
<a href="<?php echo $racine; ?>/modprofil_<?php echo $ct_lang; ?>.php"><?php echo CODINGTEAM_GAUCHE_9; ?></a><br />
<a href="<?php echo $racine; ?>/logout_<?php echo $ct_lang; ?>.php"><?php echo CODINGTEAM_GAUCHE_10; ?></a><br /><br />
<?php
	$select_mess=mysql_query("SELECT * FROM member_mess WHERE destinataire='$pseudo' AND open='0'");
	$nb_mess=mysql_num_rows($select_mess);
	$messrow=mysql_fetch_array($select_mess);
	$id_mess_voir=$messrow['id'];
if ($nb_mess == "0")
{
echo"<i>".CODINGTEAM_GAUCHE_11."</i>";
}
if ($nb_mess == "1")
{
echo"<a href='".$racine."/messagerie,mess,".$id_mess_voir."_".$ct_lang.".html'><b>".$nb_mess."</b> ";
echo CODINGTEAM_GAUCHE_12;
echo"</a>";
}
if ($nb_mess >> "1")
{
echo"<a href='".$racine."/messagerie_".$ct_lang.".php'><b>".$nb_mess."</b> ";
echo CODINGTEAM_GAUCHE_13;
echo"</a>";
}
?>
</p>
<?php } ?>
</div>

	<div id="header">
<h1>CodingTeam</h1>
<p><?php echo CODINGTEAM_TOUT_SLOGAN; ?></p>
	
<div id="navcontainer">
	<ul id="navlist">
<?php
if ($cadreonecat == "index" || $cadreonecat == "codingteam_index") {
?>
		<li><a href="<?php echo $racine; ?>/index_<?php echo $ct_lang; ?>.php" id="current">CodingTeam</a></li>
		<li><a href="<?php echo $racine; ?>/projetslibres-aff_<?php echo $ct_lang; ?>.html"><?php echo CODINGTEAM_GAUCHE_14; ?></a></li>
		<li><a href="<?php echo $racine; ?>/communaute_<?php echo $ct_lang; ?>.php"><?php echo CODINGTEAM_GAUCHE_15; ?></a></li>
<?php
} elseif ($cadreonecat == "communaute") {
?>
		<li><a href="<?php echo $racine; ?>/index_<?php echo $ct_lang; ?>.php">CodingTeam</a></li>
		<li><a href="<?php echo $racine; ?>/projetslibres-aff_<?php echo $ct_lang; ?>.html"><?php echo CODINGTEAM_GAUCHE_14; ?></a></li>
		<li><a href="<?php echo $racine; ?>/communaute_<?php echo $ct_lang; ?>.php" id="current"><?php echo CODINGTEAM_GAUCHE_15; ?></a></li>
<?php
} else {
?>
		<li><a href="<?php echo $racine; ?>/index_<?php echo $ct_lang; ?>.php">CodingTeam</a></li>
		<li><a href="<?php echo $racine; ?>/projetslibres-aff_<?php echo $ct_lang; ?>.html" id="current"><?php echo CODINGTEAM_GAUCHE_14; ?></a></li>
		<li><a href="<?php echo $racine; ?>/communaute_<?php echo $ct_lang; ?>.php"><?php echo CODINGTEAM_GAUCHE_15; ?></a></li>
<?php
}
?>
	</ul>
</div>

	</div>

	<div id="content">

<div style="float:right;">
<a href="<?php echo $racine; ?>/osadd_<?php echo $ct_lang; ?>.php"><b><?php echo CODINGTEAM_ACCUEIL_TEXT2; ?></b></a>&nbsp;
<?php /*
if ( $_SERVER['HTTPS'] == "on")
{
?>
<img src="<?php echo $racine; ?>/images/cadenas.gif" alt="CodingTeam : connexion sécurisée via SSL / secure connection using SSL" style="border:0px;margin:5px;" />
<?php
} */
?>
</div>

<?php
if ($cadreonecat != "codingteam_index")
{
?>

 <div id="gauche">

<?php
if ($cadreonecat == "os")
{
$stock = "no";
?>
<div class="cadre-one" style="margin-bottom:20px;">
    <div class="rubtopropr"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-aff_<?php echo $ct_lang; ?>.html" style="text-decoration:none;"><span class="propose12"><?php echo utf8_encode(htmlspecialchars($titre)); ?></span></a></div>
    <div class="rubtopropr"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-down_<?php echo $ct_lang; ?>.html" style="text-decoration:none;"><span class="propose9"><?php echo CODINGTEAM_GAUCHE_16; ?></span></a></div>
</div> 

  <div class="cadre-one" style="margin-bottom:20px;">
    <div class="rubtopropr"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-index_<?php echo $ct_lang; ?>.html" style="text-decoration:none;"><span class="propose13"><?php echo CODINGTEAM_GAUCHE_17; ?></span></a></div>
    <div class="rubtopropr"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-doc_<?php echo $ct_lang; ?>.html" style="text-decoration:none;"><span class="propose14"><?php echo CODINGTEAM_GAUCHE_18; ?></span></a></div>
    <div class="rubtopropr"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-actus_<?php echo $ct_lang; ?>.html" style="text-decoration:none;"><span class="propose17"><?php echo CODINGTEAM_GAUCHE_19; ?></span></a></div>
    <div class="rubtopropr"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-screen_<?php echo $ct_lang; ?>.html" style="text-decoration:none;"><span class="propose10"><?php echo CODINGTEAM_GAUCHE_20; ?></span></a></div>
    <?php /* ?><div class="rubtopropr"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-blog.html" style="text-decoration:none;"><span class="propose32"><?php echo CODINGTEAM_GAUCHE_21; ?></span></a></div><?php */ ?>
  </div>
  
  <div class="cadre-one" style="margin-bottom:20px;">
    <div class="rubtopropr"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-code_<?php echo $ct_lang; ?>.html" style="text-decoration:none;"><span class="propose25"><?php echo CODINGTEAM_GAUCHE_22; ?></span></a></div>
    <div class="rubtopropr"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-bugs_<?php echo $ct_lang; ?>.html" style="text-decoration:none;"><span class="propose11"><?php echo CODINGTEAM_GAUCHE_23; ?></span></a></div>
    <div class="rubtopropr"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-todo_<?php echo $ct_lang; ?>.html" style="text-decoration:none;"><span class="propose15"><?php echo CODINGTEAM_GAUCHE_24; ?></span></a></div>    
    <div class="rubtopropr"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-trad_<?php echo $ct_lang; ?>.html" style="text-decoration:none;"><span class="propose16"><?php echo CODINGTEAM_GAUCHE_25; ?></span></a></div>
  </div>

  <div class="cadre-one">
    <div class="rubtopropr"><a href="<?php echo $racine; ?>/<?php echo $code; ?>-com_<?php echo $ct_lang; ?>.html" style="text-decoration:none;"><span class="propose18"><?php echo CODINGTEAM_GAUCHE_26; ?></span></a></div>
  </div>
<?php
}

if ($stock == "ok")
{
?>
  <div class="cadre-one" style="margin-bottom:20px;">

    <div class="rubtopropr"><a href="<?php echo $racine; ?>/forum_<?php echo $ct_lang; ?>.php" style="text-decoration:none;"><span class="propose18"><?php echo CODINGTEAM_GAUCHE_28; ?></span></a></div>
    <div class="rubtopropr"><a href="<?php echo $racine; ?>/forum_<?php echo $ct_lang; ?>.php" style="text-decoration:none;"><a href="<?php echo $racine; ?>/jabber_<?php echo $ct_lang; ?>.php" style="text-decoration:none;"><span class="propose24"><?php echo CODINGTEAM_GAUCHE_32; ?></span></a></div>
    <div style="margin-right:10px;margin-top:5px;margin-bottom:10px;padding-bottom:10px;border-bottom: 1px #8e8e8e dashed;"><a href="<?php echo $racine; ?>/paste" style="text-decoration:none;"><span class="propose7">codingbin</span></a></div>
    <div class="rubtopropr"><a href="<?php echo $racine; ?>/members_<?php echo $ct_lang; ?>.php" style="text-decoration:none;"><span class="propose21"><?php echo CODINGTEAM_GAUCHE_30; ?></span></a></div>

    <div class="rubtopropr"><a href="<?php echo $racine; ?>/equipe_<?php echo $ct_lang; ?>.php" style="text-decoration:none;"><span class="propose20"><?php echo CODINGTEAM_GAUCHE_29; ?></span></a></div>
    <div class="rubtopropr"><a href="<?php echo $racine; ?>/search_<?php echo $ct_lang; ?>.php" style="text-decoration:none;"><span class="propose22"><?php echo CODINGTEAM_GAUCHE_31; ?></span></a></div>


  </div>

<?php
}
?>

 </div>
 
  <div id="page"><!-- google_ad_section_start --> 
<?php
}
else
{
echo "<div id=\"gauche\">";
echo "		<div style=\"border-right: 1px #8e8e8e dotted;border-bottom: 1px #8e8e8e dotted;padding:5px;background:#f4f4f4;min-height:500px;\"> ";

echo CODINGTEAM_GAUCHE_34;
?>
<?php
$stak = mysql_query("SELECT * FROM forum_sujet WHERE cat = 'news' ORDER BY id DESC LIMIT 3");
while($rowi = mysql_fetch_array($stak))
{
$ida = $rowi['id'];
?>
		»&nbsp;<a href="<?php echo $racine."/forumvoir,".$rowi['cat'].",".$ida."_".$ct_lang.".html"; ?>" style="border-bottom: 1px #6DA6E2 dotted;text-decoration:none;"><?php echo(htmlentities($rowi['titre'])); ?></a><br />
<?php
}
?><br />&nbsp;</span>

<?php
echo "		<b>»&nbsp;<a href=\"".$racine."/forum_".$ct_lang.".php\">".CODINGTEAM_GAUCHE_28."</a></b>";
echo "	</div>";
?>
	<div style="margin-top:10px;margin-bottom:10px;">
<script type="text/javascript"><!--
google_ad_client = "pub-6381944163281579";
google_ad_width = 180;
google_ad_height = 150;
google_ad_format = "180x150_as";
google_ad_type = "text";
google_ad_channel = "";
google_color_border = "FFFFFF";
google_color_bg = "FFFFFF";
google_color_link = "6DA6E2";
google_color_text = "000000";
google_color_url = "6DA6E2";
//-->
</script>
<script type="text/javascript"
  src="http://pagead2.googlesyndication.com/pagead/show_ads.js">
</script>
	</div>
</div>
<?php
echo "  <div id=\"page\"><!-- google_ad_section_start --> ";
}
?>


 <div id="WEB20-page">
