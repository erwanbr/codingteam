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


<form method="post" enctype="multipart/form-data" action="osverif18_<?php echo $ct_lang; ?>.php">
<p>
<input type="file" name="fichier" size="30" /><br /><br />
<input type="checkbox" name="regagree" value="valeur" onclick="ChangeStatut(this.form)" id="regagree" />&nbsp;<label for="regagree"><?php echo CODINGTEAM_PROJETLIBRE_122; ?></label><br />
<textarea name="texte" rows="10" cols="60" readonly="readonly"><?php echo CODINGTEAM_PROJETLIBRE_123; ?></textarea><br />


<br /><input type="submit" name="validation" value="<?php echo CODINGTEAM_FORUM_31; ?>" disabled="disabled" />

<br /><br /><?php echo CODINGTEAM_PROJETLIBRE_124; ?>
</p>
</form>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
