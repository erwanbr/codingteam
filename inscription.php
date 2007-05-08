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

$inscriptionpageencours = "ok";
$cadreonecat = "index";
$ct_title =  CODINGTEAM_INSCRIPTION_1.' - CodingTeam.net';
$ct_description = CODINGTEAM_INSCRIPTION_2;

 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo CODINGTEAM_INSCRIPTION_41; ?></h2>

<?php
$redo = 'ok';
if(isset($_POST['form']))
{
$redo = 'no';

if (empty($_POST['pseudoins']))
{
?>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<b><?php echo CODINGTEAM_INSCRIPTION_3; ?></b><br />
<?php echo CODINGTEAM_INSCRIPTION_4; ?>
</div>
<?php
$redo = 'ok';
}
if (empty($_POST['pass1']))
{
?>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<b><?php echo CODINGTEAM_INSCRIPTION_3; ?></b><br />
<?php echo CODINGTEAM_INSCRIPTION_5; ?>
</div>
<?php
$redo = 'ok';
}
if (empty($_POST['email']))
{
?>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<b><?php echo CODINGTEAM_INSCRIPTION_3; ?></b><br />
<?php echo CODINGTEAM_INSCRIPTION_6; ?>
</div>
<?php
}
if (empty($_POST['nom']))
{
?>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<b><?php echo CODINGTEAM_INSCRIPTION_3; ?></b><br />
<?php echo CODINGTEAM_INSCRIPTION_7; ?>
</div>
<?php
$redo = 'ok';
}
if (empty($_POST['prenom']))
{
?>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<b><?php echo CODINGTEAM_INSCRIPTION_3; ?></b><br />
<?php echo CODINGTEAM_INSCRIPTION_8; ?>
</div>
<?php
$redo = 'ok';
}
if (!ereg("^[0-9A-Za-z ]+$", $_POST['pseudoins']))
{
?>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<b><?php echo CODINGTEAM_INSCRIPTION_3; ?></b><br />
<?php echo CODINGTEAM_INSCRIPTION_9; ?>
</div>
<?php
$redo = 'ok';
}

if (!ereg("^[0-9A-Za-z ]+$", $_POST['pass1']))
{
?>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<b><?php echo CODINGTEAM_INSCRIPTION_3; ?></b><br />
<?php echo CODINGTEAM_INSCRIPTION_10; ?>
</div>
<?php
$redo = 'ok';
}

$TYPEDETRAITEMENT = $_POST['typetraitement'];

$nom=harmonise_magic_quotes_gpc(addslashes($_POST['nom']));
$prenom=harmonise_magic_quotes_gpc(addslashes($_POST['prenom']));
$pseudoins=harmonise_magic_quotes_gpc(addslashes($_POST['pseudoins']));
$pass1=addslashes($_POST['pass1']);
$pass2=addslashes($_POST['pass2']);
$email=addslashes($_POST['email']);

$predef=addslashes($_POST['predef']);

$what=addslashes($_POST['what']);
		$date = date("d/m/Y");
		$heure = date("H:i:s");


$testouille = mysql_query("SELECT * FROM member WHERE pseudo='$pseudoins'") or die (mysql_error());
$nb_total=mysql_num_rows($testouille);  
if ($nb_total == "1")
	{
?>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<b><?php echo CODINGTEAM_INSCRIPTION_3; ?></b><br />
<?php echo CODINGTEAM_INSCRIPTION_11; ?>
</div>
<?php
$redo = 'ok';
	}
if($pass1 != $pass2)
	{
?>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<b><?php echo CODINGTEAM_INSCRIPTION_3; ?></b><br />
<?php echo CODINGTEAM_INSCRIPTION_12; ?>
</div>
<?php
$redo = 'ok';
	}

$mdp = md5($pass1);
$rep="upload/";

if($TYPEDETRAITEMENT == "upload")
	{

	$fichier = $_FILES['fichier']['type'];
	if ($fichier == "text/html" OR $fichier == "text/php")
	{ 
?>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<b><?php echo CODINGTEAM_INSCRIPTION_3; ?></b><br />
<?php echo CODINGTEAM_INSCRIPTION_13; ?>
</div>
<?php
$redo = 'ok';
	}
	
	}

if ($redo == 'no')
{
if($TYPEDETRAITEMENT == "upload")
	{

	$fichier = $_FILES['fichier']['type'];


   $savefile= $rep."".$pseudoins."".$_FILES['userfile']['name'];
   $temp = $_FILES['userfile']['tmp_name'];
   if (move_uploaded_file($temp, $savefile))
		{
$file = $pseudoins."".$_FILES['userfile']['name'];
	
$avatarCHO = "../member/".vignette("upload/".$file,100,100);

mysql_query("INSERT INTO member (pseudo,passe,prenom,nom,heureins,dateins,email,avatar,sexe,niveau) VALUES ('$pseudoins','$mdp','$prenom','$nom','$heure','$date','$email','$avatarCHO','$what','Membre')") or die (mysql_error()); 
mysql_insert_id();
		}
	}
elseif ($TYPEDETRAITEMENT == "avatar")
	{
$avatarCHO = $predef; 
mysql_query("INSERT INTO member (pseudo,passe,prenom,nom,heureins,dateins,email,avatar,sexe,niveau) VALUES ('$pseudoins','$mdp','$prenom','$nom','$heure','$date','$email','$avatarCHO','$what','Membre')") or die (mysql_error()); 
mysql_insert_id();
	}

$plaintext = CODINGTEAM_INSCRIPTION_38.$pseudoins.".
".CODINGTEAM_INSCRIPTION_39.$pass1."";

$txthtml = '<p>'.CODINGTEAM_INSCRIPTION_38.$pseudoins.'.</p>
<p>'.CODINGTEAM_INSCRIPTION_39.'<i>'.$pass1.'</i></p>';

codingteam_send_mail($pseudoins,CODINGTEAM_INSCRIPTION_40,$plaintext,$txthtml);

?>
<div style="margin:10px;padding:10px;border:1px #8e8e8e dotted;">
<b><?php echo CODINGTEAM_INSCRIPTION_14; ?></b><br />
<?php echo CODINGTEAM_INSCRIPTION_15; ?><br />
<i><?php echo CODINGTEAM_INSCRIPTION_16; ?></i>
</div>
<?php
}

}

if ($redo == 'ok')
{
?>
<p>
<?php echo CODINGTEAM_INSCRIPTION_17; ?><br />
<i><?php echo CODINGTEAM_INSCRIPTION_18; ?></i>
</p>

<form id="form1" action="inscription_<?php echo $ct_lang; ?>.php" method="post" enctype="multipart/form-data">
<p>&nbsp;</p>
<input type="hidden" name="form" value="ok" />
<div style="float:right;">
<table><tr><td style="padding:5px;margin:5px;border-right:1px #8e8e8e dashed;width:300px;">
<i><?php echo CODINGTEAM_INSCRIPTION_19; ?><br />
<?php echo CODINGTEAM_INSCRIPTION_20; ?></i>
</td><td style="padding:5px;margin:5px;width:110px;">
<?php echo CODINGTEAM_INSCRIPTION_21; ?><br />
&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" id="sex_0" name="what" value="Femme" /><label for="sex_0">&nbsp;<?php echo CODINGTEAM_INSCRIPTION_22; ?></label><br />
&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" id="sex_1" name="what" value="Homme" checked="checked" /><label for="sex_1">&nbsp;<?php echo CODINGTEAM_INSCRIPTION_23; ?></label>
</td></tr></table>
</div>

<h4><?php echo CODINGTEAM_INSCRIPTION_24; ?></h4>
<p>
<?php echo CODINGTEAM_INSCRIPTION_25; ?><br />
&nbsp;&nbsp;<input type="text" name="nom" style="background-color:#ECF3FB;border-left : 1px solid #b6b6b6; border-right : 1px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; font-size : 12px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; width: 145px;height: 19px;font-weight: bold;" /><br />
<?php echo CODINGTEAM_INSCRIPTION_26; ?><br />
&nbsp;&nbsp;<input type="text" name="prenom" style="background-color:#ECF3FB;border-left : 1px solid #b6b6b6; border-right : 1px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; font-size : 12px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; width: 145px;height: 19px;font-weight: bold;" /><br />
<?php echo CODINGTEAM_INSCRIPTION_27; ?><br />
&nbsp;&nbsp;<input type="text" name="email" style="background-color:#ECF3FB;border-left : 1px solid #b6b6b6; border-right : 1px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; font-size : 12px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; width: 145px;height: 19px;font-weight: bold;" />
</p>
<p>&nbsp;</p>

<div style="float:right;">
<table><tr><td style="padding:5px;margin:5px;border-right:1px #8e8e8e dashed;width:300px;">
<b><?php echo CODINGTEAM_INSCRIPTION_28; ?></b><br /><br />
<?php /* ?><input type="radio" id="rad_1" name="typetraitement" value="avatar" checked="checked" /><label for="rad_1"><?php echo CODINGTEAM_INSCRIPTION_29; ?></label><br />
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
*/ ?>

<input type="radio" id="rad_0" name="typetraitement" value="upload" checked="checked" /><label for="rad_0"><?php echo CODINGTEAM_INSCRIPTION_30; ?></label><br /><input name="userfile" type='file' />
<br /><i><?php echo CODINGTEAM_INSCRIPTION_31; ?></i>
</td><td style="padding:5px;margin:5px;width:110px;"><?php /* ?>
<img src="../images/avatar/1.gif" id="predef_name" style="width:100px;" alt="avatar" /><br />
<?php echo"<a href='#' onclick=\"window.open('".$racine."/liste_avatars.php','_blank','toolbar=0, location=0, directories=0, status=0, scrollbars=1, resizable=0, copyhistory=0, menuBar=0, width=500, height=400');return(false)\">".CODINGTEAM_INSCRIPTION_32."</a>"; ?>
<?php */ ?></td></tr></table>
</div>

<h4><?php echo CODINGTEAM_INSCRIPTION_33; ?></h4>
<p>
<?php echo CODINGTEAM_INSCRIPTION_34; ?><br />
&nbsp;&nbsp;<input type="text" name="pseudoins" onBlur="verifPseudo2(this.value)" style="background-color:#ECF3FB;border-left : 1px solid #b6b6b6; border-right : 1px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; font-size : 12px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; width: 145px;height: 19px;font-weight: bold;"  maxlength="30" /><br />
<?php echo CODINGTEAM_INSCRIPTION_35; ?><br />
&nbsp;&nbsp;<input type="password" name="pass1" style="background-color:#ECF3FB;border-left : 1px solid #b6b6b6; border-right : 1px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; font-size : 12px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; width: 145px;height: 19px;font-weight: bold;" /><br />
<?php echo CODINGTEAM_INSCRIPTION_36; ?><br />
&nbsp;&nbsp;<input type="password" name="pass2" style="background-color:#ECF3FB;border-left : 1px solid #b6b6b6; border-right : 1px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; font-size : 12px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; width: 145px;height: 19px;font-weight: bold;" />
</p>

<p>&nbsp;</p>

<p style="float:center;">
<input type="submit" value="<?php echo CODINGTEAM_INSCRIPTION_37; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;"/>
<div id="pseudobox2"></div>
</p>
</form>

<?php
}
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>