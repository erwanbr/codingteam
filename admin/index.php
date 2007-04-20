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
require_once("../include/config.inc.php");
require_once("../include/members.inc.php");
require_once("../include/bbcode.inc.php");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Interface d'Administration</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link href="admin.css" rel="stylesheet" type="text/css">
<?php
require_once("../include/javascript.inc.php");
?>
</head>

<body>

<h1>Interface d'Administration</h1><div align=right><b><font size=1>Interface d'Administration de CodingTeam</font></b></div>


<?php

if(!isset($_SESSION['pseudo']) || !isset($_SESSION['passe']))
	{
echo"<p>&nbsp;</p><center><font color=red><b>Vous devez être administrateur du site.</font></center>";;
	}
else
	{
$select_c = mysql_query("SELECT * FROM member WHERE pseudo = '$pseudo' ") or die (mysql_error());
$row = mysql_fetch_array($select_c);
$niveau = $row['niveau'];

if ($niveau != "Administrateur") {
echo"<p>&nbsp;</p><center><font color=red><b>Erreur d'identification, ce formulaire est réservé à l'administrateur du site<br>votre statut (".$niveau.") ne vous permet pas de vous connecter à cette page</font></center>";
 exit; 
}
include("menu.php");
?>
    <td width="85%"><h2>Désactiver l'accès du site à un membre</h2>
<p>&nbsp;</p>

<?php
if (!IsAdmin ($pseudo))
{
?>
<p>Page réservée à l'administrateur !!!!</p>
<?php
}
else
{
?>
<p>
Choisissez le membre à désactiver :
<form method=post action='desactivate.php' style='margin:0px;'>
&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="member" />&nbsp;<input type=submit value='Désactiver'>
</form>
</p>
<?php
}
?>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <p align="center">CodingTeam
    </p></td>
  </tr>
</table>
<?php
	}
?>
</body>
</html>
