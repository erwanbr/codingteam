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
	$cat = $_GET['idb'];
	$id = $_GET['id'];
	$post = $_GET['rep'];

	$secutest = mysql_query("SELECT auteur FROM forum_commentaire WHERE id = '$post' ");
	$testsecu = mysql_fetch_array($secutest);
	if ($testsecu['auteur'] == $pseudo || IsAdminOrModo($pseudo))
	{

    	$message=harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['texte'])));
    	mysql_query("UPDATE forum_commentaire SET message = '$message' WHERE id = '$post' ");

        $nb_total=mysql_num_rows(mysql_query("SELECT * FROM forum_commentaire WHERE sujet='$id' "));  
        $i = 0;
        if($nb_total>10)
        {
            while($i<($nb_total/10))
                $i++;
        } else
        {
            $i == 0;
        }
        if ($i != 0)
            $a = $i - 1;
        else
            $a = 0;

        Header("Location: ".$racine."/forumvoir,".$cat.",".$id.",".$a."_".$ct_lang.".html");
    } else { exit('Error'); }
}

$post=$_GET['rep'];
$id=$_GET['id'];
$ida=$_GET['idb'];
if ($ida == "news") { $cat = CODINGTEAM_FORUM_5; }
if ($ida == "libre") { $cat = CODINGTEAM_FORUM_7; }
if ($ida == "programmation") { $cat = CODINGTEAM_FORUM_9; }
if ($ida == "projets") { $cat = CODINGTEAM_FORUM_11; }
if ($ida == "team") { $cat = CODINGTEAM_FORUM_13; }
if ($ida == "ubunture") { $cat = "Ubuntu Réunion"; } 

$cadreonecat = "communaute";
 $ct_title = CODINGTEAM_FORUM_26.' - '.CODINGTEAM_GAUCHE_28.' - CodingTeam.net';
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo CODINGTEAM_FORUM_26; ?></h2>

<?php
if(IsLogged())
{

$testouille = mysql_query("SELECT * FROM forum_commentaire WHERE id='$post' ") or die (mysql_error());
$row = mysql_fetch_array($testouille);
$auteur = $row['auteur'];
$message = $row['message'];

if ($pseudo == $auteur || IsAdminOrModo($pseudo))
{
?>
<form id="form" action="<?php echo $racine; ?>/forumeditrep,<?php echo $post; ?>,<?php echo $id; ?>,<?php echo $ida; ?>_<?php echo $ct_lang; ?>.html" method="post">
<p>
<?php echo CODINGTEAM_FORUM_33; ?><br />
<?php require('template/form.inc.php'); ?>
&nbsp;<textarea name="texte" rows="30" cols="90"><?php echo htmlspecialchars(utf8_encode($message)); ?></textarea><br />

<br /><input type="submit" value="<?php echo CODINGTEAM_FORUM_31; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>


</p>
</form>
<?php
}
}
else
{
exit('Error !');
}
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
