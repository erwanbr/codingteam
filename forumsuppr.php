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
$post=$_GET['id'];

require_once("include/config.inc.php");
require_once("include/members.inc.php");

if(IsLogged())
{
if(IsAdminOrModo ($pseudo))
{

$ty ="postver.gif";
mysql_query("UPDATE forum_sujet SET type='$ty' WHERE id='$post'") or die (mysql_error());

echo"<p style=\"color:#ff0000\"><i>Ce sujet a été fermé ! Les participants ne peuvent plus éditer leurs messages et l'on ne peut plus ajouter de réponses.</i></p>";

}
}
?>