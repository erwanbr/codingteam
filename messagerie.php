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
 
$cadreonecat = "index";
$ps = $_GET['ps'];
 $ct_title = CODINGTEAM_DIVERS_57.' - CodingTeam.net';
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo CODINGTEAM_DIVERS_57; ?></h2>

<?php
if (IsLogged())
{
?>

<p><a href="<?php echo $racine; ?>/messagerie_<?php echo $ct_lang; ?>.php"><?php echo CODINGTEAM_FORUM_50; ?></a> |
<a href="<?php echo $racine; ?>/messagerie,env_<?php echo $ct_lang; ?>.html"><?php echo CODINGTEAM_FORUM_51; ?></a> |
<a href="<?php echo $racine; ?>/messagerie,new_<?php echo $ct_lang; ?>.html"><?php echo CODINGTEAM_FORUM_52; ?></a></p>

<?php
if(isset($_GET['action']))
	{
	$action=$_GET['action'];
	
	
	if($action=="new")
		{
	/////////////// MP ECRIRE UN NOUVEAU MESSAGE
?>

<form id="form" action="verif_<?php echo $ct_lang; ?>.php" method="post">
    <b><?php echo CODINGTEAM_FORUM_32; ?></b><br>
&nbsp;<input type = "text" name = "titre"><br>
    <b><?php echo CODINGTEAM_FORUM_49; ?></b><br>
&nbsp;<input type = "text" name = "member" ><br>

<p>
<?php echo CODINGTEAM_FORUM_33; ?><br />
<?php include('template/form.inc.php');  ?>
&nbsp;<textarea name="texte" rows="10" cols="90"><?php if(isset($_POST['texte'])) { echo htmlspecialchars($_POST['texte']); } ?></textarea><br />

    <center><input type = "submit" name = "soumettre" value = "<?php echo CODINGTEAM_FORUM_31; ?>"></center>
  </form>
<?php

	/////////////// MP ECRIRE UN NOUVEAU MESSAGE
		}

	elseif($action=="rep")
		{
	/////////////// MP REPONDRE A UN MESSAGE

$id = $_GET['id'];
$db = mysql_connect($myhost,$myname,$mypass); 
mysql_select_db($mybdd,$db); 
$messagerie=mysql_query("SELECT * FROM member_mess WHERE id='$id' AND destinataire='$pseudo'") or die (mysql_error());
while($row=mysql_fetch_array($messagerie))
{
?>
<form id="form" action="verif_<?php echo $ct_lang; ?>.php" method="post">
    <b><?php echo CODINGTEAM_FORUM_32; ?></b><br>
&nbsp;<input type = "text" name = "titre" value="Re : <?php echo htmlspecialchars(utf8_encode($row['sujet'])); ?>"><br>
    <b><?php echo CODINGTEAM_FORUM_49; ?></b><br>
&nbsp;<input type = "text" name = "member" value="<?php echo $row['auteur']; ?>"><br>

<p>
<?php echo CODINGTEAM_FORUM_33; ?><br />
<?php include('template/form.inc.php');  ?>
&nbsp;<textarea name="texte" rows="10" cols="90"><?php echo "[quote]".htmlspecialchars(utf8_encode($row['message']))."[/quote]"; ?></textarea><br />


    <center><input type = "submit" name = "soumettre" value = "<?php echo CODINGTEAM_FORUM_31; ?>"></center>
  </form>
<?php
}

	/////////////// MP REPONDRE A UN MESSAGE
		}
	
	elseif($action=="env")
		{
	/////////////// MP VOIR ENVOYE

$taille = 450;
@$page=$_GET['page'];
$nb_messages_page = 10;
	if(@$debut==""){$debut=0;}  
	if(@$page==""){$page=0;}  
	 $debut=$page*$nb_messages_page;
	 $messa=mysql_query(" SELECT * FROM member_mess WHERE auteur='$pseudo' ") or die (mysql_error());
	 $nb_total=mysql_num_rows($messa);  
$messagerie=mysql_query(" SELECT * FROM member_mess WHERE auteur='$pseudo' ORDER BY id DESC LIMIT $debut,$nb_messages_page ") or die (mysql_error());
$nb_message=mysql_num_rows($messagerie);
echo"    <table>
        <TBODY>
        <TR>
          <TD class='tdtexte'>
            <TABLE >
              <TBODY>
              <TR align=middle bgColor=#f0f0f0>
                <TD width='15'></TD>
                <TD width='650'>".CODINGTEAM_FORUM_46."</TD>
                <TD width='200'>".CODINGTEAM_FORUM_49."</TD>
</tr></TBODY>";
while($row=mysql_fetch_array($messagerie))	
	{
	echo"<tr align='center'><TD class='tdtexte'>";
	if($row['open']=="0")
		{
		echo"<TR align=middle bgColor=#ffffff><TD align=left><center><img src='../images/ferme.gif'></center></TD>";
		}
	else
		{
		echo"<TR align=middle bgColor=#ffffff><TD align=left><center><img src='../images/ouvert.gif'></center></TD>";
		}
echo"	<TD class='tdtexte' ><strong>";

$max_caracteres=40;
$texteamodif = htmlentities($row['sujet']);
if (strlen($texteamodif) > $max_caracteres)
{
$texteamodif = substr($texteamodif, 0, $max_caracteres);
$position_espace = strrpos($texteamodif, " ");
$texteamodif = substr($texteamodif, 0, $position_espace);
$texteamodif = $texteamodif."...";
}

echo $texteamodif."</strong></td>

		<TD class='tdtexte' ><a href='profil,".$row['destinataire']."_".$ct_lang.".html'>".$row['destinataire']."</a></td>

		";
	}	
	echo"<tr><td colspan='4' class='tdtexte'>";
	if($nb_message==0)
		{
		echo"<center>".CODINGTEAM_FORUM_45."</center>";
		}
	echo"</td></tr>
		</table></tbody></tr></td></table><p>";
if ($page>0) 
	{
	$precedent=$page-1;
	echo "<a href='messagerie,env,".$precedent."_".$ct_lang.".html' class='lien'>".CODINGTEAM_PROJETLIBRE_41."</a>&nbsp;";
	}
	$i=0;
	$j=1;
if($nb_total>$nb_messages_page) 
	{
	while($i<($nb_total/$nb_messages_page))
		{
		if($i!=$page)
		{
		echo"&nbsp;<a href='messagerie,env,".$i."_".$ct_lang.".html'  class='lien'>$j</a>&nbsp;";
		}
		else
		{
		echo"<b>$j</b>";
		}
	$i++;$j++;
	}
	}
if($debut+$nb_messages_page<$nb_total) 
	{
	$suivant=$page+1;
	echo "<a href='messagerie,env,".$suivant."_".$ct_lang.".html'  class='lien'>".CODINGTEAM_PROJETLIBRE_42."</a>";
	}
	echo"</p>";

	/////////////// MP VOIR ENVOYE
		}

	elseif($action=="mess")
		{

$id = $_GET['id'];

mysql_query("UPDATE member_mess SET open='1'  WHERE id='$id' AND destinataire='$pseudo'") or die (mysql_error());
$messagerie=mysql_query("SELECT * FROM member_mess WHERE id='$id' AND destinataire='$pseudo'") or die (mysql_error());
while($row=mysql_fetch_array($messagerie))
{

echo "<p><i>".$row['date']." @ ".$row['heure']."</i> <a href=\"".$racine."/profil,".$row['auteur']."_".$ct_lang.".html\">".$row['auteur']."</a>.<br />
		<b>".utf8_encode($row['sujet'])."</b><p>";


 echo bb_parse($row['message']); 

echo "<div style=\"float:right;margin-right:10px;margin-top:20px;\"><a href=\"messagerie,rep,".$row['id']."_".$ct_lang.".html\" style=\"font-weight:bold;\">".CODINGTEAM_FORUM_23."</a></div>";
			
}
		}
	}
else
	{
	/////////////// MP VOIR RECU
	
$taille = '450';
@$page=$_GET['page'];
$nb_messagerieages_page = "10";
	if(@$debut==""){$debut=0;}  
	if(@$page==""){$page=0;}  
	 $debut=$page*$nb_messagerieages_page;
	 $messageriea=mysql_query(" SELECT * FROM member_mess WHERE destinataire='$pseudo' ") or die (mysql_error());
	 $nb_total=mysql_num_rows($messageriea);  
$messagerieagerie=mysql_query(" SELECT * FROM member_mess WHERE destinataire='$pseudo' ORDER BY id DESC LIMIT $debut,$nb_messagerieages_page ") or die (mysql_error());
$nb_messagerieage=mysql_num_rows($messagerieagerie);

echo"    <table>
        <TBODY>
        <TR>
          <TD class='tdtexte'>
            <TABLE >
              <TBODY>
              <TR align=middle bgColor=#f0f0f0>
                <TD width='15'></TD>
                <TD width='450'>".CODINGTEAM_FORUM_46."</TD>
                <TD width='200'>".CODINGTEAM_FORUM_47."</TD>
                <TD width='70'>".CODINGTEAM_FORUM_48."</TD>
</tr></TBODY>";
while($row=mysql_fetch_array($messagerieagerie))	
	{
	echo"<tr align='center'><TD class='tdtexte'>";
	if($row['open']=="0")
		{
		echo"<TR align=middle bgColor=#ffffff><TD align=left><center><img src='images/ferme.gif'></center></TD>";
		}
	else
		{
		echo"<TR align=middle bgColor=#ffffff><TD align=left><center><img src='images/ouvert.gif'></center></TD>";
		}
echo"	<TD class='tdtexte'><a href='messagerie,mess,".$row['id']."_".$ct_lang.".html'  class='lien'>";

$max_caracteres=50;
$texteamodif = htmlentities($row['sujet']);
if (strlen($texteamodif) > $max_caracteres)
{
$texteamodif = substr($texteamodif, 0, $max_caracteres);
$position_espace = strrpos($texteamodif, " ");
$texteamodif = substr($texteamodif, 0, $position_espace);
$texteamodif = $texteamodif."...";
}

echo $texteamodif."</a></td>
	<TD class='tdtexte' ><a href='profil,".$row['auteur']."_".$ct_lang.".html'>".$row['auteur']."</a></td>

		<TD class='tdtexte' >".$row['date']."<br>".$row['heure']."</td>

		";
	}	
	echo"<tr><td colspan='4' class='tdtexte'>";
	if($nb_messagerieage==0)
		{
		echo"<center>".CODINGTEAM_FORUM_45."</center>";
		}
	echo"</td></tr>
		</table></tbody></tr></td></table><p>";
if ($page>0) 
	{
	$precedent=$page-1;
	echo "<a href='messagerie,".$precedent."_".$ct_lang.".html' class='lien'>".CODINGTEAM_PROJETLIBRE_41."</a>&nbsp;";
	}
	$i=0;
	$j=1;
if($nb_total>$nb_messagerieages_page) 
	{
	while($i<($nb_total/$nb_messagerieages_page))
		{
		if($i!=$page)
		{
		echo"&nbsp;<a href='messagerie,".$i."_".$ct_lang.".html'  class='lien'>$j</a>&nbsp;";
		}
		else
		{
		echo"<b>$j</b>";
		}
	$i++;$j++;
	}
	}
if($debut+$nb_messagerieages_page<$nb_total) 
	{
	$suivant=$page+1;
	echo "<a href='messagerie,".$suivant."_".$ct_lang.".html'  class='lien'>".CODINGTEAM_PROJETLIBRE_42."</a>";
	}
	echo"</p>";


	/////////////// MP VOIR RECU
	}
?>


<?php
}
else
{
exit('Error !');
}
?>


<?php require(dirname(__FILE__).'/append.core.php'); ?>
