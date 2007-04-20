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
 
 $cadreonecat = 'index';
 $ct_title = CODINGTEAM_PROJETLIBRE_121.' - CodingTeam.net';
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo CODINGTEAM_PROJETLIBRE_121; ?></h2>

<?php
  if (IsLogged())
  {
$posting = "no";

  if(isset($_POST['regagree']))
  {

	$fichier = $_FILES['fichier']['type'];
	if ($fichier == "text/html" OR $fichier == "text/php")
	{ 
        exit("ERROR : Filetype not compatible.");
	}

    $content_dir = "upload/";

    $tmp_file = $_FILES['fichier']['tmp_name'];
    if( !is_uploaded_file($tmp_file) )
    {
        exit("ERROR : Unfound.");
    }

    $fichier = $_FILES['fichier']['type'];

	if($fichier != "image/jpeg" && $fichier != "image/png" && $fichier != "image/gif" && $fichier != "multipart/x-gzip" && $fichier != "multipart/x-zip" && $fichier != "multipart/x-bzip" && $fichier != "application/zip" && $fichier != "application/x-ustar" && $fichier != "application/x-tar" )
	{ 

srand ( (double) microtime() * 10000000 );
$input = array ("a","1","b","2","c","3","d","4","e","5","f","6","g","7","h","8","i","9","j","k","l","m","n","o","p","q","r","s","t","u","v","w","x","y","z");
$rand_keys = array_rand ($input, 6);
$car1 = $input[$rand_keys[0]];
$car2 = $input[$rand_keys[1]];
$car3 = $input[$rand_keys[2]];
$car4 = $input[$rand_keys[3]];
$car5 = $input[$rand_keys[4]];
$car6 = $input[$rand_keys[5]];
$pass = $car1.$car2.$car3.$car4.$car5.$car6;

   $name_file = $pass."-".$_FILES['fichier']['name'];

    if( !move_uploaded_file($tmp_file, $content_dir . $name_file) )
    {
        exit("ERROR: $content_dir not writable.");
    }
    
    	$ip = $_SERVER['REMOTE_ADDR'];
	  	$date = date("d/m/Y");
	  	$heure = date("H:i:s");
	  	mysql_query("INSERT INTO BHIST_ct2_upload (fichier,pseudo,ip,heure,date) VALUES ('$name_file','$pseudo','$ip','$heure','$date') ") or die (mysql_error()); 

    ?>
    <div id="forum">
    <b><?php echo CODINGTEAM_PROJETLIBRE_125; ?></b><br />
    <?php echo CODINGTEAM_PROJETLIBRE_126; ?><br />
    <i><?php echo $racine . "/" . $content_dir . $name_file; ?></i>
    </div>
    <?php
	  	 		$posting = "ok";
  }
  }
  if ($posting == "no")
  {
?>
<form method="post" enctype="multipart/form-data" action="contribution-file_<?php echo $ct_lang; ?>.php">
<p>
<input type="file" name="fichier" size="30" /><br /><br />
<input type="checkbox" name="regagree" value="valeur" onclick="ChangeStatut(this.form)" id="regagree" />&nbsp;<label for="regagree"><?php echo CODINGTEAM_PROJETLIBRE_122; ?></label><br />
<textarea name="texte" rows="10" cols="60" readonly="readonly"><?php echo CODINGTEAM_PROJETLIBRE_123; ?></textarea><br />


<br /><input type="submit" name="validation" value="<?php echo CODINGTEAM_FORUM_31; ?>" disabled="disabled" />

<br /><br /><?php echo CODINGTEAM_PROJETLIBRE_124; ?>
</p>
</form>
<?php
	}
	} else { echo"Error."; }
?>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
