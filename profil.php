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
 
 $cadreonecat = "communaute";
 $pss = $_GET['ps'];
 $ct_title = htmlspecialchars($pss).' - CodingTeam.net';
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo htmlspecialchars($pss); ?></h2>

<?php
if (mysql_num_rows(mysql_query("SELECT * FROM member WHERE pseudo = '$pss' ")) == 0)
{
echo "<p>Not found!</p>";
}
else
{
?>

<?php
	$select_c = mysql_query("SELECT * FROM member WHERE pseudo = '$pss' ") or die (mysql_error());
	$select_v = mysql_num_rows($select_c);
while ($row = mysql_fetch_array($select_c))
{

$pseudom = $row['pseudo'];
$prenom = $row['prenom'];
$nom = $row['nom'];
$prenom = $row['prenom'];
$heureins = $row['heureins'];
$dateins = $row['dateins'];
$email = $row['email'];
$jid = $row['jid'];
$url = $row['url'];
$avatar = $row['avatar'];
$description = $row['description'];
$sexe = $row['sexe'];
$ville = $row['ville'];
$pays = $row['pays'];
$niveau = $row['niveau'];
?>
<table style="width:700px;">
<tr><td bgcolor="#f0f0f0" style="width:350px;" colspan="2">
<?php
	if($sexe=="Homme")
		{	
		echo"<img src=\"".$forlink."images/h.gif\" alt=\"Homme\" style=\"border:0px;margin:0px 0px 0px 0px;padding:0px;\" />";
		}
	else
		{
		echo"<img src=\"".$forlink."images/f.gif\" alt=\"Femme\" style=\"border:0px;margin:0px 0px 0px 0px;padding:0px;\" />";
		}
?>&nbsp;<b><?php echo $pseudom; ?></b>
</td><td bgcolor=#f0f0f0 style="width:200px;">

<?php
echo "<b><font color='#527bad'>";

if($niveau == "Administrateur") { echo CODINGTEAM_MEMBER_17; }
if(utf8_encode($niveau) == "Modérateur") { echo CODINGTEAM_MEMBER_18; }
if(utf8_encode($niveau) == "Membre Désactivé") { echo CODINGTEAM_MEMBER_19; }
if(utf8_encode($niveau) == "Membre") { echo CODINGTEAM_MEMBER_20; }

echo "</font></b>";
?>

</td></tr>
</table>
<table>
<tr><td style="width:150px;">
<div style="text-align:center;"><a href="<?php echo $avatar; ?>"><img src='<?php echo $avatar; ?>' style="width:100px;border:0px;height:100px;" /></a></div>
</td><td>
<b><?php echo CODINGTEAM_MEMBER_21; ?></b> <?php echo $pseudom; ?><br />
<b><?php echo CODINGTEAM_MEMBER_22; ?></b> <?php echo htmlspecialchars($nom); ?><br />
<b><?php echo CODINGTEAM_MEMBER_23; ?></b> <?php echo htmlspecialchars($prenom); ?><br />
<b><?php echo CODINGTEAM_MEMBER_24; ?></b> <?php echo htmlspecialchars($ville); ?><br />
<b><?php echo CODINGTEAM_MEMBER_25; ?></b> <?php echo htmlspecialchars($pays); ?><br />
<b><?php echo CODINGTEAM_MEMBER_26; ?></b> <a href='<?php echo $url; ?>'><?php echo $url; ?></a><br />
<b><?php echo CODINGTEAM_MEMBER_27; ?></b> <?php if (IsAuthorized($row['id'],"affiche")) {
 echo "<a href=\"mailto:".cryptmail($email)."\">".str_replace("@", "-AT-",$email)."</a>"; 
} else {
 echo "<i>".CODINGTEAM_MEMBER_28."</i>";
} 
?><br />
<b><?php echo CODINGTEAM_MEMBER_29; ?></b> <?php echo $dateins; ?><b> @ </b> <?php echo $heureins; ?>
</td></tr>
<tr><td colspan="2">
<?php echo "<i>".nl2br(htmlspecialchars($description))."</i>"; ?></td></tr>
</table>
<?php
}
?>

<?php  
if (!empty($jid)) {  
 	 
$fp=@fopen('http://presence.jabberfr.org/'.md5($jid).'/text-'.$ct_lang.'.txt','r');  
 
$contenu = '';  
while(!feof($fp)) {  
$contenu .= fgets($fp,1024);  
}  
 	 
$fp2=@fopen('http://presence.jabberfr.org/'.md5($jid).'/message.txt','r');  
$contenu2 = '';  
while(!feof($fp2)) {  
$contenu2 .= fgets($fp2,1024);  
}  
 	 
if ($contenu != '') {  
	echo '<p><a href="xmpp:'.$jid.'" style="font-weight:bold;">'.CODINGTEAM_MEMBER_59.'</a><br />';
 	echo '<img src="http://presence.jabberfr.org/'.md5($jid).'/image.png"/ style="float:left;margin-right:10px;">';  
 	echo $contenu.'<br /><i>'.$contenu2.'</i>';
 	echo '</p>';  
}  
 	 
}  
?>    

<p>&nbsp;</p>
<h2><?php echo CODINGTEAM_MEMBER_30; ?></h2>

<table>
<tr>
<td style="background:#f0f0f0;width:340px;"><b><?php echo CODINGTEAM_MEMBER_31; ?></b></td>
<td style="background:#f0f0f0;width:340px;"><b><?php echo CODINGTEAM_MEMBER_32; ?></b></td>
</tr>

<tr>
<td style="background:#ffffff;width:300px;vertical-align:top;">
<?php echo CODINGTEAM_MEMBER_33; ?><b><?php $mess = mysql_num_rows(mysql_query("SELECT id FROM forum_sujet WHERE auteur = '$pseudom' ")); echo $mess; ?></b><br />
<?php echo CODINGTEAM_MEMBER_34; ?><b><?php $rep = mysql_num_rows(mysql_query("SELECT id FROM forum_commentaire WHERE auteur = '$pseudom' ")); echo $rep; ?></b><br />
<?php echo CODINGTEAM_MEMBER_35; ?><b><?php echo $mess + $rep; ?></b><br />
<?php echo CODINGTEAM_MEMBER_36; ?><b><?php
$TOTAL = mysql_num_rows(mysql_query("SELECT id FROM forum_sujet")) + mysql_num_rows(mysql_query("SELECT id FROM forum_commentaire "));
if ($TOTAL != 0) {
$calcul = ( $mess + $rep ) / $TOTAL * 100;
echo number_format($calcul,2);
} else {
echo $TOTAL;
}
?>%</b>
</td>

<td style="background:#ffffff;width:300px;vertical-align:top;">
<?php echo CODINGTEAM_MEMBER_37; ?><b><?php $m1 = mysql_num_rows(mysql_query("SELECT id FROM ct2_os_bug WHERE auteur = '$pseudom' ")); echo $m1; ?></b><br />
<?php echo CODINGTEAM_MEMBER_38; ?><b><?php $m4 = mysql_num_rows(mysql_query("SELECT id FROM ct2_os_com WHERE auteur = '$pseudom' ")); echo $m4; ?></b><br />
<?php echo CODINGTEAM_MEMBER_39; ?><b><?php $m2 = mysql_num_rows(mysql_query("SELECT id FROM ct2_os_trad_prop WHERE auteur = '$pseudom' ")); echo $m2; ?></b><br />
<?php echo CODINGTEAM_MEMBER_40; ?><b><?php $m3 = mysql_num_rows(mysql_query("SELECT id FROM ct2_os_wiki WHERE auteur = '$pseudom' ")); echo $m3; ?></b><br />
<?php echo CODINGTEAM_MEMBER_41; ?><b><?php
$TOTAL = mysql_num_rows(mysql_query("SELECT id FROM ct2_os_bug")) + mysql_num_rows(mysql_query("SELECT id FROM ct2_os_com")) + mysql_num_rows(mysql_query("SELECT id FROM ct2_os_trad_prop")) + mysql_num_rows(mysql_query("SELECT id FROM ct2_os_wiki"));
if ($TOTAL != 0) {  
$calcul = ( $m1 + $m2 + $m3 + $m4 ) / $TOTAL * 100;
echo number_format($calcul,2);
} else {  
echo $TOTAL;  
}  
?>%</b>
</td>
</tr>
</table>

<p>&nbsp;</p>
<h2><?php echo CODINGTEAM_GAUCHE_14; ?></h2>

<table>
<tr>
<td style="background:#f0f0f0;width:680px;"><b><?php echo CODINGTEAM_MEMBER_42; ?></b></td>
</tr>

<tr>
<td style="background:#ffffff;width:300px;">
<?php
$reqtopr = mysql_query("SELECT adresse,titre FROM ct2_os WHERE auteur = '$pseudom' ORDER BY id DESC ");
while ($rowlibre = mysql_fetch_array($reqtopr))
{
?>
<a href="<?php echo $racine; ?>/<?php echo $rowlibre['adresse']; ?>-aff_<?php echo $ct_lang; ?>.html"><?php echo htmlentities($rowlibre['titre']); ?></a><br />
<i><?php echo CODINGTEAM_MEMBER_43; ?></i><br /><br />
<?php
}
?>

<?php
$reqtopr = mysql_query("SELECT idprojet FROM ct2_os_team WHERE pseudo = '$pseudom' ORDER BY id DESC ");
while ($rowlibre2 = mysql_fetch_array($reqtopr))
{
$ido = $rowlibre2['idprojet'];
$reqtopr = mysql_query("SELECT adresse,titre FROM ct2_os WHERE id = '$ido' ORDER BY id DESC ");
while ($rowlibre = mysql_fetch_array($reqtopr))
{
?>
<a href="<?php echo $racine; ?>/<?php echo $rowlibre['adresse']; ?>-aff_<?php echo $ct_lang; ?>.html"><?php echo htmlentities($rowlibre['titre']); ?></a><br />
<i><?php echo CODINGTEAM_MEMBER_44; ?></i><br /><br />
<?php
}
}
?>

</td>
</tr>
</table>

<?php
}
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>