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

if(isset($_GET['zid'])) {
 require(dirname(__FILE__).'/include/members.inc.php');
 $numero = $_GET['zid'];

 if (IsProjectAdmin()) {

	if (@$_GET['action'] == "ok")
	{
		$titre = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['version'])));
		$id = $_GET['id'];
		$projet = $_GET['p'];

		if($titre == "")
		{
			mysql_query("DELETE FROM ct2_os_todo_v WHERE id = '$id' AND projet = '$projet' ") or die (mysql_error());
		}
		else
		{
			$testingreq = mysql_query("SELECT * FROM ct2_os_todo_v WHERE projet = '$projet' AND id = '$id' ");
			if (mysql_num_rows($testingreq) == 0) 
			{
				mysql_query("INSERT INTO ct2_os_todo_v (id,version,projet) VALUES ('$id','$titre','$projet') ") or die (mysql_error());
			}
			elseif  (mysql_num_rows($testingreq) == 1) 
			{
				mysql_query("UPDATE ct2_os_todo_v SET version = '$titre' WHERE id = '$id' AND projet = '$projet' ") or die (mysql_error());
			}
		}
  }
  elseif($_POST['typedeformulaire'] == "todolist") {
  		$id = $_GET['id'];
		$titre = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['titre'])));
		mysql_query("INSERT INTO ct2_os_todo (projet,etat,description) VALUES ('$id','0','$titre') ") or die (mysql_error()); 
		mysql_insert_id();
  }

		Header('Location: '.$_GET['p'].'-todo_'.$ct_lang.'.html');
 } else { exit('Error'); }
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

$cadreonecat = "os";

$ct_title =  utf8_encode(htmlspecialchars($titre)). ' - CodingTeam.net : '.CODINGTEAM_GAUCHE_24;
 require(dirname(__FILE__).'/prepend.core.php'); ?>


   <h2><?php echo utf8_encode(htmlspecialchars($titre)); ?> - <?php echo CODINGTEAM_GAUCHE_24; ?></h2>

<?php if (IsProjectAdmin()) { ?>
	<div style="margin:10px;padding:10px;border:1px #505050 dotted;background:#f4f4f4;">
		<h4><?php echo CODINGTEAM_GAUCHE_27; ?></h4>
		<b><?php echo CODINGTEAM_PROJETLIBRE_127; ?></b>
		
		<form action="<?php echo $racine; ?>/osvoirf.php?zid=<?php echo $numero; ?>&amp;p=<?php echo $code; ?>&amp;ct_lang=<?php echo $ct_lang; ?>&amp;id=<?php echo $numero; ?>" method="post" enctype="multipart/form-data" id="form">
			<p style="padding-left:15px;">
				<input type="hidden" name="typedeformulaire" value="todolist" />		
			
				<b><?php echo CODINGTEAM_PROJETLIBRE_60; ?></b><br />
				<input type="text" name="titre" style="width:250px;" /><br />

				<br /><input type="submit" value="<?php echo CODINGTEAM_FORUM_31; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
			</p>
		</form>
		
	</div>
<?php } ?>


<?php
if (IsProjectAdmin())
{
?>
				<p style="margin-left:15px;">
<?php
$stock = mysql_query("SELECT * FROM ct2_os_todo_v WHERE projet = '$code' GROUP BY version ORDER BY version ASC");
if (mysql_num_rows($stock) == 0) 
{
echo "<h3>".CODINGTEAM_PROJETLIBRE_131."</h3>";

$abc=0;
$select_lalala = mysql_query("SELECT * FROM ct2_os_todo WHERE projet = '$numero' ORDER BY etat ASC") or die (mysql_error());
while($rowz = mysql_fetch_array($select_lalala))
{
$abc=$abc+1;
echo "<div style='float:left;background-color:#f0f0f0;'># ".$abc."</div>&nbsp;&nbsp;".utf8_encode(htmlspecialchars($rowz['description']))." (<b>";
if ($rowz['etat'] == 2)
{
echo "<span style=\"color:orange;\">".CODINGTEAM_PROJETLIBRE_128."</span>";
}
if ($rowz['etat'] == 1)
{
echo "<span style=\"color:green;\">".CODINGTEAM_PROJETLIBRE_129."</span>";
}
if ($rowz['etat'] != 2 && $rowz['etat'] != 1)
{
echo "<span style=\"color:red;\">".CODINGTEAM_PROJETLIBRE_130."</span>";
}
echo "</b>)<br />";
}

}
else
{
$u = 0;
while($rz = mysql_fetch_array($stock))
{
$version[$u] = utf8_encode(htmlspecialchars($rz['version']));
$u++;
}


echo "<h3>".CODINGTEAM_PROJETLIBRE_131."</h3>";

$abc=0;
$select_lalala = mysql_query("SELECT * FROM ct2_os_todo WHERE projet = '$numero' ORDER BY etat ASC") or die (mysql_error());
while($rowz = mysql_fetch_array($select_lalala))
{
$v = $rowz['id'];
$stockb = mysql_query("SELECT * FROM ct2_os_todo_v WHERE projet = '$code' AND id = '$v' ");
if(mysql_num_rows($stockb) == 0)
{

$abc=$abc+1;
echo "<div style='float:left;background-color:#f0f0f0;'># ".$abc."</div>&nbsp;&nbsp;".utf8_encode(htmlspecialchars($rowz['description']))." (<b>";
if ($rowz['etat'] == 2)
{
echo "<span style=\"color:orange;\">".CODINGTEAM_PROJETLIBRE_128."</span>";
}
if ($rowz['etat'] == 1)
{
echo "<span style=\"color:green;\">".CODINGTEAM_PROJETLIBRE_129."</span>";
}
if ($rowz['etat'] != 2 && $rowz['etat'] != 1)
{
echo "<span style=\"color:red;\">".CODINGTEAM_PROJETLIBRE_130."</span>";
}
echo "</b>)<br />";
}

}
echo "<p>&nbsp;</p>";

for ($a=0; $a < $u; $a++)
{
echo "<h3>".$version[$a]."</h3>";
$v = $version[$a];
$abc=0;
$stocka = mysql_query("SELECT * FROM ct2_os_todo_v WHERE projet = '$code' AND version = '$v' ");
while($ro= mysql_fetch_array($stocka))
{
$to = $ro['id'];

$select_lalala = mysql_query("SELECT * FROM ct2_os_todo WHERE id = '$to' ORDER BY etat ASC") or die (mysql_error());
while($rowz = mysql_fetch_array($select_lalala))
{
$abc++;
echo "<div style='float:left;background-color:#f0f0f0;'># ".$abc."</div>&nbsp;&nbsp;".utf8_encode(htmlspecialchars($rowz['description']))." (<b>";
if ($rowz['etat'] == 2)
{
echo "<span style=\"color:orange;\">".CODINGTEAM_PROJETLIBRE_128."</span>";
}
if ($rowz['etat'] == 1)
{
echo "<span style=\"color:green;\">".CODINGTEAM_PROJETLIBRE_129."</span>";
}
if ($rowz['etat'] != 2 && $rowz['etat'] != 1)
{
echo "<span style=\"color:red;\">".CODINGTEAM_PROJETLIBRE_130."</span>";
}
echo "</b>)<br />";
}

}
echo "<p>&nbsp;</p>";
}
}

?>
				</p>

<p>&nbsp;</p>

<?php
$abc=0;
$select_lalala = mysql_query("SELECT * FROM ct2_os_todo WHERE projet = '$numero' ORDER BY etat ASC") or die (mysql_error());
while($rowz = mysql_fetch_array($select_lalala))
{
$dodo = $rowz['id'];
$abc=$abc+1;
echo "<div style='float:left;background-color:#f0f0f0;width:700px;'># ".$abc."&nbsp;&nbsp;".utf8_encode(htmlspecialchars($rowz['description']))."</div><br />";

if ($rowz['etat'] == 1)
{
echo "<a href=\"".$racine."/osverif9.php?id=".$rowz['id']."&amp;url=".$code."&amp;opt=0&amp;ct_lang=".$ct_lang."\">".CODINGTEAM_PROJETLIBRE_130."</a><br />";
}
else
{
echo "<p><a href=\"".$racine."/osverif9.php?id=".$rowz['id']."&amp;url=".$code."&amp;opt=1&amp;ct_lang=".$ct_lang."\">".CODINGTEAM_PROJETLIBRE_129."</a><br />";
echo "<a href=\"".$racine."/osverif9.php?id=".$rowz['id']."&amp;url=".$code."&amp;opt=2&amp;ct_lang=".$ct_lang."\">".CODINGTEAM_PROJETLIBRE_128."</a><br />";
echo "<a href=\"".$racine."/osverif9.php?id=".$rowz['id']."&amp;url=".$code."&amp;opt=3&amp;ct_lang=".$ct_lang."\">".CODINGTEAM_PROJETLIBRE_30."</a><br />";
echo CODINGTEAM_PROJETLIBRE_132."<br />";
?>
<form action="<?php echo $racine; ?>/osvoirf.php?action=ok&amp;zid=<?php echo $numero; ?>&amp;id=<?php echo $dodo; ?>&amp;p=<?php echo $code; ?>&ct_lang=<?php echo $ct_lang; ?>" method="post" style="margin:0px;padding-bottom:10px;">
<input type="text" name="version" value="<?php
$stock = mysql_query("SELECT * FROM ct2_os_todo_v WHERE id = '$dodo'");
if (mysql_num_rows($stock) != 0) 
{
$rowz = mysql_fetch_array($stock);
echo utf8_encode(htmlspecialchars($rowz['version']));
}
?>" />&nbsp;&nbsp;
<input type="submit" name="soumettre" value="Ok"  style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 22px;" />
</form>
<?php
echo "</p>";
}
}

}
else								///////// AFFICHAGE DE LA TODO LIST POUR LES VISITEURS
{
$stock = mysql_query("SELECT * FROM ct2_os_todo_v WHERE projet = '$code' GROUP BY version ORDER BY version ASC");
if (mysql_num_rows($stock) == 0) 
{


$abc=0;
$select_lalala = mysql_query("SELECT * FROM ct2_os_todo WHERE projet = '$numero' ORDER BY etat ASC") or die (mysql_error());
while($rowz = mysql_fetch_array($select_lalala))
{
$abc=$abc+1;
echo "<div style='float:left;background-color:#f0f0f0;'># ".$abc."</div>&nbsp;&nbsp;".utf8_encode(htmlspecialchars($rowz['description']))." (<b>";
if ($rowz['etat'] == 2)
{
echo "<span style=\"color:orange;\">".CODINGTEAM_PROJETLIBRE_128."</span>";
}
if ($rowz['etat'] == 1)
{
echo "<span style=\"color:green;\">".CODINGTEAM_PROJETLIBRE_129."</span>";
}
if ($rowz['etat'] != 2 && $rowz['etat'] != 1)
{
echo "<span style=\"color:red;\">".CODINGTEAM_PROJETLIBRE_130."</span>";
}
echo "</b>)<br />";
}

}
else
{
$u = 0;
while($rz = mysql_fetch_array($stock))
{
$version[$u] = utf8_encode(htmlspecialchars($rz['version']));
$u++;
}


$abc=0;
$select_lalala = mysql_query("SELECT * FROM ct2_os_todo WHERE projet = '$numero' ORDER BY etat ASC") or die (mysql_error());
while($rowz = mysql_fetch_array($select_lalala))
{
$v = $rowz['id'];
$stockb = mysql_query("SELECT * FROM ct2_os_todo_v WHERE projet = '$code' AND id = '$v' ");
if(mysql_num_rows($stockb) == 0)
{

$abc=$abc+1;
echo "<div style='float:left;background-color:#f0f0f0;'># ".$abc."</div>&nbsp;&nbsp;".utf8_encode(htmlspecialchars($rowz['description']))." (<b>";
if ($rowz['etat'] == 2)
{
echo "<span style=\"color:orange;\">".CODINGTEAM_PROJETLIBRE_128."</span>";
}
if ($rowz['etat'] == 1)
{
echo "<span style=\"color:green;\">".CODINGTEAM_PROJETLIBRE_129."</span>";
}
if ($rowz['etat'] != 2 && $rowz['etat'] != 1)
{
echo "<span style=\"color:red;\">".CODINGTEAM_PROJETLIBRE_130."</span>";
}
echo "</b>)<br />";
}

}
echo "<p>&nbsp;</p>";

for ($a=0; $a < $u; $a++)
{
echo "<h3>".$version[$a]."</h3>";
$v = $version[$a];
$abc=0;
$stocka = mysql_query("SELECT * FROM ct2_os_todo_v WHERE projet = '$code' AND version = '$v' ");
while($ro= mysql_fetch_array($stocka))
{
$to = $ro['id'];

$select_lalala = mysql_query("SELECT * FROM ct2_os_todo WHERE id = '$to' ORDER BY etat ASC") or die (mysql_error());
while($rowz = mysql_fetch_array($select_lalala))
{
$abc++;
echo "<div style='float:left;background-color:#f0f0f0;'># ".$abc."</div>&nbsp;&nbsp;".utf8_encode(htmlspecialchars($rowz['description']))." (<b>";
if ($rowz['etat'] == 2)
{
echo "<span style=\"color:orange;\">".CODINGTEAM_PROJETLIBRE_128."</span>";
}
if ($rowz['etat'] == 1)
{
echo "<span style=\"color:green;\">".CODINGTEAM_PROJETLIBRE_129."</span>";
}
if ($rowz['etat'] != 2 && $rowz['etat'] != 1)
{
echo "<span style=\"color:red;\">".CODINGTEAM_PROJETLIBRE_130."</span>";
}
echo "</b>)<br />";
}

}
echo "<p>&nbsp;</p>";
}
}

}

?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
