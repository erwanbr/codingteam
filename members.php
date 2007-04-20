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

$ct_title =  CODINGTEAM_GAUCHE_30.' - CodingTeam.net';
$ct_description = '';

 require(dirname(__FILE__).'/prepend.core.php'); ?>


   <h2><?php echo CODINGTEAM_GAUCHE_30; ?></h2>

<p>
<?php echo CODINGTEAM_MEMBER_13; ?><b><?php
$nb_total = mysql_num_rows(mysql_query("SELECT * FROM member"));
echo $nb_total; ?></b>
</p>

<table>
<tr>
<td style="width:350px;border-right:1px #8e8e8e dotted;"><a href="<?php echo $racine; ?>/psd-members_<?php echo $ct_lang; ?>.html"><b><?php echo CODINGTEAM_MEMBER_14; ?></b></a></td>
<td style="width:200px;border-right:1px #8e8e8e dotted;padding-left:15px;"><a href="<?php echo $racine; ?>/date-members_<?php echo $ct_lang; ?>.html"><b><?php echo CODINGTEAM_MEMBER_15; ?></b></a></td>
<td style="width:150px;padding-left:15px;"><a href="<?php echo $racine; ?>/stat-members_<?php echo $ct_lang; ?>.html"><b><?php echo CODINGTEAM_MEMBER_16; ?></b></a></td>
</tr>
</table>

<table>
<?php
$i=0;

$nbmbr = 30;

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

if(isset($_GET['order']))
{
$order = $_GET['order'];
if ($_GET['order'] == "psd")
  {
	$select_c = mysql_query("SELECT * FROM member ORDER BY pseudo ASC LIMIT $debut,$nbmbr") or die (mysql_error());
  }
if ($_GET['order'] == "date")
  {
	$select_c = mysql_query("SELECT * FROM member ORDER BY id ASC LIMIT $debut,$nbmbr") or die (mysql_error());
  }
if ($_GET['order'] == "stat")
  {
	$select_c = mysql_query("SELECT * FROM member ORDER BY niveau ASC LIMIT $debut,$nbmbr") or die (mysql_error());
  }
}
else
{
	$select_c = mysql_query("SELECT * FROM member ORDER BY pseudo ASC LIMIT $debut,$nbmbr") or die (mysql_error());
	$order = "psd";
}

while ($row = mysql_fetch_array($select_c))
{

if ($i & 1) { $couleur="#f0f0f0"; } else { $couleur="#ffffff"; }

$pseudom = $row['pseudo'];
$dateins = $row['dateins'];
$membernivolevel = $row['niveau'];

echo "<tr><td style=\"width:350px;border-right:1px #8e8e8e dotted;background:".$couleur.";\"><a href=\"".$racine."/profil,".$pseudom."_".$ct_lang.".html\" style=\"background:".$couleur.";\">".$pseudom."</a></td>";

echo "<td style=\"width:200px;border-right:1px #8e8e8e dotted;padding-left:15px;background:".$couleur.";\">".$dateins;
if ($dateins == date("d/m/Y"))
{
echo"&nbsp;&nbsp;&nbsp;<i>aujourd'hui</i>";
}
echo "</td>";

echo "<td style=\"width:150px;padding-left:15px;background:".$couleur.";\">";
if($membernivolevel == "Administrateur") { echo"<span style='color:#ffcc00;font-weight:bold;'>".CODINGTEAM_MEMBER_17."</span>"; }
if(utf8_encode($membernivolevel) == "Modérateur") { echo"<span style='color:#99cc00;font-weight:bold;'>".CODINGTEAM_MEMBER_18."</span>"; }
if(utf8_encode($membernivolevel) == "Membre Désactivé") { echo"<span style='color:#8e8e8e;font-weight:bold;'>".CODINGTEAM_MEMBER_19."</span>"; }
if(utf8_encode($membernivolevel) == "Membre") { echo"<span style='color:#527bad;font-weight:bold;'>".CODINGTEAM_MEMBER_20."</span>"; }
echo "</td></tr>";

$i++;
}
?>
</table>

<p>&nbsp;</p>

<?php
if ($page>0) 
	{
	$precedent=$page-1;
	echo "<a href=\"".$racine."/".$order."-members-".$precedent."_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_41."</a>&nbsp;";
	}
	$i=0;
	$j=1;
if($nb_total>$nbmbr) 
	{
	while($i<($nb_total/$nbmbr))
		{
		if($i!=$page)
		{
		echo"&nbsp;<a href=\"".$racine."/".$order."-members-".$i."_".$ct_lang.".html\">$j</a>&nbsp;";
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
	echo "&nbsp;<a href=\"".$racine."/".$order."-members-".$suivant."_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_42."</a>";
	}
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>