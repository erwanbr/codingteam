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

/* Tronque une chaine */
function tronque($chaine,$max=100) { 
    if(strlen($chaine)>=$max){
       $chaine=substr($chaine,0,$max); 
       $espace=strrpos($chaine," "); 
       $chaine=substr($chaine,0,$espace)."..."; 
    } 
    return $chaine;
} 

/* Lit un flux XML */
function lit_xml($fichier,$item,$champs) {
   if($chaine = @implode("",@file($fichier))) {
      $tmp = preg_split("/<\/?".$item.">/",$chaine);
      for($i=1;$i<sizeof($tmp)-1;$i+=2)
         foreach($champs as $champ) {
            $tmp2 = preg_split("/<\/?".$champ.">/",$tmp[$i]);
            $tmp3[$i-1][] = @$tmp2[1];
         }
      return $tmp3;
   }
}

/* Lit la ligne n d'un fichier */
function get_file_line($fichier, $ligne)
{
	$id = fopen($fichier, 'r');

	$i = 0; 
   while(!feof($id))
   {
		$result[$i++]= fgets($id,4096);
	}

   fclose($id);
   return $result[$ligne];
}

?>