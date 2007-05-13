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
 require(dirname(__FILE__).'/include/members.inc.php');
 
 if ( IsLogged() && IsAdminOrModo($pseudo) )
 { 
 
 $idpost = $_GET['id']; 
 if ($_GET['type'] == 'rep' )
 {
 	mysql_query("DELETE FROM forum_commentaire WHERE id = '$idpost' LIMIT 1");
 }
 elseif ($_GET['type'] == 'subject' )
 {
 	mysql_query("DELETE FROM forum_sujet WHERE id = '$idpost' LIMIT 1");
 	mysql_query("DELETE FROM forum_commentaire WHERE sujet='$idpost' ");
 }

   echo"<p style=\"color:#ff0000\"><i>Message supprimé !</i></p>";
 }
 else
 {
   exit('Error.');
 }
?>