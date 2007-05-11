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
include('include/config.inc.php');
include('include/members.inc.php');

if( IsLogged() )
{

    $content_dir = 'upload/';

    $tmp_file = $_FILES['fichier']['tmp_name'];

    if( !is_uploaded_file($tmp_file) )
    {
        exit("ERROR : Not found.");
    }

    $type_file = $_FILES['fichier']['type'];

    if( !strstr($type_file, 'jpg') && !strstr($type_file, 'jpeg') && !strstr($type_file, 'bmp') && !strstr($type_file, 'gif') && !strstr($type_file, 'png') && !strstr($type_file, 'tar') && !strstr($type_file, 'gz') && !strstr($type_file, 'bz')  && !strstr($type_file, 'zip') )
    {
        exit("ERROR : Filetype not compatible.");
    }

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

    if( preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $name_file) )
    {
        exit("ERROR : Filetype not compatible.");
    }
    else 
    {

	    if( !move_uploaded_file($tmp_file, $content_dir . $name_file) )
   	 {
      	  exit("ERROR: $content_dir not writable.");
    	 }


		$ip = $_SERVER['REMOTE_ADDR'];
	  	$date = date("d/m/Y");
	  	$heure = date("H:i:s");
	  	mysql_query("INSERT INTO BHIST_ct2_upload (fichier,pseudo,ip,heure,date) VALUES ('$name_file','$pseudo','$ip','$heure','$date') ") or die (mysql_error()); 

		Header('Location: /contribution-file_".$ct_lang.".php');
	 }


}
else
{
	exit("ERROR : AUTHENTIFICATION.");
}

/*	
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
 */
 
?>