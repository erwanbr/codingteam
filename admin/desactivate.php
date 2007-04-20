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

require_once("../include/config.inc.php");require_once("../include/members.inc.php");

if (IsAdmin ($pseudo)) {

$member = $_POST['member'];
$niveau = utf8_decode("Membre Désactivé");

$test = mysql_query("SELECT * FROM member WHERE pseudo = '$member' LIMIT 1");
if (mysql_num_rows($test) == 1) {

mysql_query("UPDATE member SET niveau='$niveau' WHERE pseudo='$member'") or die (mysql_error());

echo "<font face=verdana size=1 color=#ff0000><b>".$member." a été désactivé... (bon débaras !)</b></font>";
} else {
echo "Y en a trop.";
}

} else {
echo "ça ne va pas être possible.";
}
?>
