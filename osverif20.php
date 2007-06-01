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
require_once("include/config.inc.php");

if (IsLogged() && IsAdmin ($pseudo)) {

	$projet = $_GET['id'];
		
	$req = mysql_query("SELECT id FROM ct2_os WHERE id = '$projet' LIMIT 1");
	if (mysql_num_rows($req) == 1)
	{

		// Suppression du projet 
		mysql_query("DELETE FROM ct2_os WHERE id = '$projet' LIMIT 1");
	
		// Suppression des actualités
	
		// Suppression des téléchargements
	
		// Suppression des bugs (fermés, réponses)
	
		// Suppression des commentaires (forum de discussion)
	
		// Suppression de l'étât d'avancement
	
		// Suppression des copies d'écran
	
		// Suppression de la page pour le dépôt SVN
	
		// Suppression des administrateurs du projet
	
		// Suppression des objectifs (planifiés)
	
		// Suppression des traductions (propositions, étât)
	
		// Suppression des pages de wiki (fermées)

	}
	else {
		exit('Error.');
	}

}
else {
	exit('Error.');
}
?>