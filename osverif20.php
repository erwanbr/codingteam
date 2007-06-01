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
require_once("include/members.inc.php");

if (IsLogged() && IsAdmin ($pseudo)) {

	$projet = $_GET['id'];
		
	$req = mysql_query("SELECT id FROM ct2_os WHERE id = '$projet' LIMIT 1");
	if (mysql_num_rows($req) == 1)
	{

		// Suppression du projet 
		mysql_query("DELETE FROM ct2_os WHERE id = '$projet' LIMIT 1") or die( mysql_error() );
	
		// Suppression des actualités
		mysql_query("DELETE FROM ct2_os_actu WHERE projet = '$projet' ") or die( mysql_error() );
	
		// Suppression des téléchargements (nombre)
		
		// SUPPRESSION DES FICHIERS UPLOADéS AVEC 
	
		// Suppression des bugs (fermés, réponses)
		$delete = mysql_query("SELECT id FROM ct2_os_bug WHERE projet = '$projet' ") or die( mysql_error() );
		where($row = mysql_fetch_array($delete)
		{
			mysql_query("DELETE FROM ct2_os_bug_closed WHERE idbug = '".$row['id']."' ") or die( mysql_error() );
			mysql_query("DELETE FROM ct2_os_bug_reply WHERE idrep = '".$row['id']."' ") or die( mysql_error() );
		}
		mysql_query("DELETE FROM ct2_os_bug WHERE projet = '$projet' ") or die( mysql_error() );	
	
		// Suppression des commentaires (forum de discussion)
		mysql_query("DELETE FROM ct2_os_com WHERE projet = '$projet' ") or die( mysql_error() );	
	
		// Suppression de l'étât d'avancement
		mysql_query("DELETE FROM ct2_os_etat WHERE idprojet = '$projet' LIMIT 1") or die( mysql_error() );			
	
		// Suppression des copies d'écran
	
		// SUPPRESSION DES FICHIERS UPLOADéS AVEC 	
	
		// Suppression de la page pour le dépôt SVN
		mysql_query("DELETE FROM ct2_os_svn WHERE idprojet = '$projet' LIMIT 1") or die( mysql_error() );
	
		// Suppression des administrateurs du projet
		mysql_query("DELETE FROM ct2_os_team WHERE idprojet = '$projet' ") or die( mysql_error() );
	
		// Suppression des objectifs (planifiés)
		$delete = mysql_query("SELECT id FROM ct2_os_todo WHERE projet = '$projet' ") or die( mysql_error() );
		where($row = mysql_fetch_array($delete)
		{
			mysql_query("DELETE FROM ct2_os_todo_v WHERE id = '".$row['id']."' ") or die( mysql_error() );
		}
		mysql_query("DELETE FROM ct2_os_todo WHERE projet = '$projet' ") or die( mysql_error() );	
	
		// Suppression des traductions (propositions, étât)
	
		// ON VA FINIR L'APPLICATION DE TRADUCTION AVANT ;-)	
	
		// Suppression des pages de wiki (fermées)
		$delete = mysql_query("SELECT id FROM ct2_os_wiki WHERE projet = '$projet' ") or die( mysql_error() );
		where($row = mysql_fetch_array($delete)
		{
			mysql_query("DELETE FROM ct2_os_todo_v WHERE idpage = '".$row['id']."' AND idprojet = '$projet' ") or die( mysql_error() );
		}
		mysql_query("DELETE FROM ct2_os_wiki WHERE projet = '$projet' ") or die( mysql_error() );	

	}
	else {
		exit('Error.');
	}

}
else {
	exit('Error.');
}
?>