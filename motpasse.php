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

$cadreonecat = "index";
$ct_title =  CODINGTEAM_MEMBER_1.' - CodingTeam.net';
$ct_description = CODINGTEAM_MEMBER_2;

 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo CODINGTEAM_MEMBER_1; ?></h2>

<p>
<?php echo CODINGTEAM_MEMBER_3; ?><br />
<?php echo CODINGTEAM_MEMBER_4; ?>
</p>

<?php
if(isset($_GET['ps'])){ if($_GET['ps']=="oui"){
?><p>&nbsp;</p>
<div id="forum">
<b><?php echo CODINGTEAM_MEMBER_5; ?></b><br />
<?php echo CODINGTEAM_MEMBER_6; ?>
</div><p>&nbsp;</p>
<?php
} }
?>

<form action='<?php echo $racine; ?>/rappelpasse1_<?php echo $ct_lang; ?>.php' method='post' style='margin:0px;'>
<b><?php echo CODINGTEAM_MEMBER_7; ?></b> <?php echo CODINGTEAM_MEMBER_8; ?>
<br /><input type="text" name="titre" value="" style="width:300px;" /><br />
<input type="submit" value="<?php echo CODINGTEAM_MEMBER_11; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 22px;" />
</form>

<br /><br />

<form action='<?php echo $racine; ?>/rappelpasse2_<?php echo $ct_lang; ?>.php' method='post' style='margin:0px;'>
<b><?php echo CODINGTEAM_MEMBER_9; ?></b> <?php echo CODINGTEAM_MEMBER_10; ?>
<br /><input type="text" name="titre" value="" style="width:300px;" /><br />
<table><tr><td style="width:205px;">
<?php echo CODINGTEAM_INSCRIPTION_35; ?><br />
<input type="password" name="op" style="width:200px;" />
</td><td>
<?php echo CODINGTEAM_INSCRIPTION_36; ?><br />
<input type="password" name="po" style="width:200px;" />
</td></tr></table>
<input type="submit" value="<?php echo CODINGTEAM_MEMBER_12; ?>" style="border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 22px;" />
</form>

<?php require(dirname(__FILE__).'/append.core.php'); ?>