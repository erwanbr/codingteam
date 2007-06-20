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

$ps = $_GET['ps'];

if (isset($_GET['action']))
{
	$idtomodif = $_GET['id'];

	if ($_GET['action'] == "avatar")
	{
		$TYPEDETRAITEMENT = $_POST['typetraitement'];

		$rw1 = mysql_fetch_array(mysql_query("SELECT * FROM member WHERE id = '$idtomodif' "));
		if ($rw1['avatar'] != "" && dirname($rw1['avatar']) != "../images/avatar")
		{
			$stock = explode("../member/",$rw1['avatar']);
			if(file_exists($stock[1])) {
				unlink($stock[1]);
			}
		}

		if($TYPEDETRAITEMENT == "upload")
		{
			require('include/vignettes.inc.php');
			$rep = "upload/";
			$pseudoins = $pseudo;

  			if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['fichier']['name']))
    			exit('ERROR : Unidentified error occurred');
    		
			$type_file = $_FILES['userfile']['type'];
			
   		if( !strstr($type_file, 'jpg') && !strstr($type_file, 'jpeg') && !strstr($type_file, 'gif') && !strstr($type_file, 'png') )
   		{
				exit('Error (Filetype).');
			}
	
			$savefile= $rep."".$pseudoins."".$_FILES['userfile']['name'];
			$temp = $_FILES['userfile']['tmp_name'];
			
			if (move_uploaded_file($temp, $savefile))
			{
				$file = $pseudoins."".$_FILES['userfile']['name'];
				$avatarCHO = "../member/".vignette("upload/".$file,100,100);
			}
		
		}		
		else
		{
			$predef=addslashes($_POST['predef']);	
			$avatarCHO = $predef;
		}
	
			mysql_query("UPDATE member SET avatar='$avatarCHO' WHERE id='$idtomodif'") or die (mysql_error());


	}
	elseif ($_GET['action'] == "mail")
	{
		$affichemail = $_POST['affiche'];
			if($affichemail != "oui") { $affichemail = "non"; }
		$newsletter = $_POST['news'];
			if($newsletter != "oui") { $newsletter = "non"; }
		
		if (mysql_num_rows(mysql_query(" SELECT * FROM ct2_member_mail_pref WHERE member = '$idtomodif' ")) == 0)
		{ 
			mysql_query(" INSERT INTO ct2_member_mail_pref (member,affiche,newsletter) VALUES ('$idtomodif','$affichemail','$newsletter') ");
		}
		else
		{
			mysql_query(" UPDATE ct2_member_mail_pref SET affiche = '$affichemail', newsletter = '$newsletter' WHERE member = '$idtomodif' ");
		}
	}
}

$cadreonecat = "communaute";
$ct_title =  CODINGTEAM_GAUCHE_9.' - CodingTeam.net';
$ct_description = '';
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo CODINGTEAM_GAUCHE_9; ?></h2>

<?php
if(IsLogged())
{
	$select_c = mysql_query("SELECT * FROM member WHERE  pseudo = '$pseudo'") or die (mysql_error());
 	$row = mysql_fetch_array($select_c);
$pseudom = $row['pseudo'];
$mdppassem = $row['passe'];
$prenom = $row['prenom'];
$nom = $row['nom'];
$prenom = $row['prenom'];
$email = $row['email'];
$jid = $row['jid']; 
$url = $row['url'];
$signature = $row['signature'];
$description = $row['description'];
$sexe = $row['sexe'];
$ville = $row['ville'];
$pays = $row['pays'];

$id = $row['id'];
?>

<p>&nbsp;</p>
<h3><?php echo CODINGTEAM_MEMBER_45; ?></h3>
<form action='<?php echo $racine; ?>/modprofil-mail-<?php echo $row['id']; ?>_<?php echo $ct_lang; ?>.html' method='post' enctype="multipart/form-data">
<p>
<b><?php echo CODINGTEAM_MEMBER_46; ?></b><br />
<input type="checkbox" name="affiche" id="chkb_0" value="oui" <?php if (IsAuthorized($id,"affiche")) { echo "checked=\"checked\""; } ?> /><label for="chkb_0">&nbsp;<?php echo CODINGTEAM_MEMBER_47; ?></label>
<br /><?php /* ?></p>

<p>
<b>Projets</b><br />
 - <i>Wiki</i><br />
<input type="checkbox" name="wiki_creator" id="chkb_1" value="oui" checked="checked" /><label for="chkb_1">&nbsp;Recevoir les mails de suivi (en tant qu'initiateur du projet)</label><br />
<input type="checkbox" name="wiki_admin" id="chkb_2" value="oui" /><label for="chkb_2">&nbsp;Recevoir les mails de suivi (en tant qu'administrateur du projet)</label><br />
 - <i>Bugs</i><br />
<input type="checkbox" name="bugs_creator" id="chkb_3" value="oui" checked="checked" /><label for="chkb_3">&nbsp;Recevoir les mails de suivi (en tant qu'initiateur du projet)</label><br />
<input type="checkbox" name="bugs_admin" id="chkb_4" value="oui" /><label for="chkb_4">&nbsp;Recevoir les mails de suivi (en tant qu'administrateur du projet)</label>
</p>

<p>
<b>Divers</b><br />
<input type="checkbox" name="forum" id="chkb_5" value="oui" checked="checked" /><label for="chkb_5">&nbsp;Recevoir une notification de réponse dans le forum</label><br />
<?php */ ?>
<input type="checkbox" name="news" id="chkb_6" value="oui" <?php if (IsAuthorized($id,"newsletter")) { echo "checked=\"checked\""; } ?> /><label for="chkb_6">&nbsp;<?php echo CODINGTEAM_MEMBER_48; ?></label>
</p>

<br /><input type="submit" value="<?php echo CODINGTEAM_MEMBER_49; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</form>

<p>&nbsp;</p>
<h3><?php echo CODINGTEAM_MEMBER_50; ?></h3>

<form id="form1" action="<?php echo $racine; ?>/modprofil-avatar-<?php echo $row['id']; ?>_<?php echo $ct_lang; ?>.html" method="post" enctype="multipart/form-data">

<?php /* ?>
<div style="float:right;text-align:center;">
<img src="../images/avatar/1.gif" id="predef_name" style="width:100px;" alt="avatar" /><br />
<?php echo"<a href='#' onclick=\"window.open('".$racine."/liste_avatars.php','_blank','toolbar=0, location=0, directories=0, status=0, scrollbars=1, resizable=0, copyhistory=0, menuBar=0, width=500, height=400');return(false)\">".CODINGTEAM_INSCRIPTION_32."</a>"; ?>
</div>
<p>

<input type="radio" id="rad_1" name="typetraitement" value="avatar" checked="checked" /><label for="rad_1"><?php echo CODINGTEAM_INSCRIPTION_29; ?></label><br />
<select name='predef' onchange='showimage()'>
<?php
$rep_dir = "images/avatar/";
$mis=opendir($rep_dir);
while ($fichiers = readdir($mis)) 
	{
	$list_fichiers[] = $fichiers;
	}
	asort($list_fichiers);
while (list ($key, $fichiers) = each ($list_fichiers)) 
{
	if (ereg("Default", $fichiers)) 
		{
		$sel = "selected";
		}
	else 
		{
		$sel = "";
		}
		ereg(".gif|.jpg",$fichiers);
	if ($fichiers == "." || $fichiers == ".." || $fichiers == ".svn") 
		{
		$a=1;
		}
	else 
		{
		echo "<option value='../images/avatar/$fichiers'>$fichiers</option>";
		} 
}
echo"</select><br />";
*/
?>

<input type="radio" id="rad_0" name="typetraitement" value="upload" checked="checked" /><label for="rad_0"><?php echo CODINGTEAM_INSCRIPTION_30; ?></label><br /><input name="userfile" type='file' />
</p>

<p><br />
<input type="submit" value="Changer l'avatar pour votre compte." style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/></p>
</form>
<p><i><?php echo CODINGTEAM_MEMBER_51; ?><a href="<?php echo $row['avatar']; ?>"><b><?php echo $row['avatar']; ?></b></a></i></p>

<p>&nbsp;</p>
<h3><?php echo CODINGTEAM_MEMBER_52; ?></h3>

<form action="<?php echo $racine; ?>/verifmodif_<?php echo $ct_lang; ?>.php" method="post">
<p>
<br />&nbsp;<?php echo CODINGTEAM_INSCRIPTION_25; ?><br />&nbsp<input type="text" name="nom" class="input2" value="<?php echo $nom; ?>" style="width:250px;" /><br />
<br />&nbsp;<?php echo CODINGTEAM_INSCRIPTION_26; ?><br />&nbsp<input type="text" name="prenom" class="input2" value="<?php echo $prenom; ?>" style="width:250px;" /><br />
<br />&nbsp;<?php echo CODINGTEAM_INSCRIPTION_27; ?><br />&nbsp<input type="text" name="email" class="input2" value="<?php echo $email; ?>" style="width:250px;" /><br />
<br />&nbsp;<?php echo CODINGTEAM_INSCRIPTION_42; ?><br />&nbsp<input type="text" name="jid" class="input2" value="<?php echo $jid; ?>" style="width:250px;" /><br />
&nbsp;&nbsp;&nbsp;&nbsp;<?php echo CODINGTEAM_MEMBER_60; ?><a href="xmpp:presence.jabberfr.org">presence.jabberfr.org</a><br />  
<br />&nbsp;<?php echo CODINGTEAM_MEMBER_54; ?><br />&nbsp<input type="text" name="url1" value="<?php echo $url; ?>" style="width:250px;" /><br />
<br />&nbsp;<?php echo CODINGTEAM_MEMBER_55; ?><br />&nbsp<input type="text" name="ville" value="<?php echo $ville; ?>" style="width:250px;" /><br />
<br />&nbsp;<?php echo CODINGTEAM_MEMBER_56; ?><br />&nbsp<input type="text" name="pays" value="<?php echo $pays; ?>" style="width:250px;" /><br />
<br />&nbsp;<?php echo CODINGTEAM_MEMBER_57; ?><br />&nbsp<textarea rows=7 cols=61 name="description"><?php echo $description; ?></textarea><br />
<br />&nbsp;<?php echo CODINGTEAM_MEMBER_58; ?><br />&nbsp<textarea rows=5 cols=61 name="signature"><?php echo $signature; ?></textarea><br />

<br /><br />&nbsp;<?php echo CODINGTEAM_INSCRIPTION_21; ?><br />
&nbsp;<input type="radio" name="what" value="Femme">&nbsp;<?php echo CODINGTEAM_INSCRIPTION_22; ?><br />
&nbsp;<input type="radio" name="what" value="Homme" checked>&nbsp;<?php echo CODINGTEAM_INSCRIPTION_23; ?>

</p>
<p><br />
<input type="submit" value="<?php echo CODINGTEAM_MEMBER_53; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
</p>
</form>

<?php
}
else
{
echo"<p><i>Commencez par vous identifier !</i></p>";
}
?>


<?php require(dirname(__FILE__).'/append.core.php'); ?>