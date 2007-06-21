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
 $ct_title = CODINGTEAM_GAUCHE_29.' - CodingTeam.net';
 require(dirname(__FILE__).'/prepend.core.php'); ?>

   <h2><?php echo CODINGTEAM_GAUCHE_29; ?></h2>

<p>
<?php echo CODINGTEAM_DIVERS_1; ?>
</p>

<p>&nbsp;</p>
<h4><?php echo CODINGTEAM_DIVERS_2; ?></h4>
<ul>
<li><a href="<?php echo $racine; ?>/profil,xbright_<?php echo $ct_lang; ?>.html">xbright (Erwan BRIAND)</a><br /><i><?php echo CODINGTEAM_MEMBER_17; ?></i></li>
<li><a href="<?php echo $racine; ?>/profil,jpaul_<?php echo $ct_lang; ?>.html">jpaul (Jérémy PAUL)</a><br /><i><?php echo CODINGTEAM_MEMBER_18; ?></i></li>
<li><a href="<?php echo $racine; ?>/profil,MsieurHappy_<?php echo $ct_lang; ?>.html">MsieurHappy (Vincent BERSET)</a><br /><i><?php echo CODINGTEAM_MEMBER_18; ?></i></li>
</ul>

<p>&nbsp;</p>
<h4><?php echo CODINGTEAM_DIVERS_3; ?></h4>
<ul>
<li><a href="<?php echo $racine; ?>/profil,xbright_<?php echo $ct_lang; ?>.html">xbright (Erwan BRIAND)</a><br /><i><?php echo CODINGTEAM_DIVERS_4; ?></i></li>
<li><a href="<?php echo $racine; ?>/profil,jpaul_<?php echo $ct_lang; ?>.html">jpaul (Jérémy PAUL)</a><br /><i><?php echo CODINGTEAM_MEMBER_17; ?></i></li>
<li><a href="<?php echo $racine; ?>/profil,MsieurHappy_<?php echo $ct_lang; ?>.html">MsieurHappy (Vincent BERSET)</a><br /><i><?php echo CODINGTEAM_MEMBER_17; ?></i></li> 
</ul>

<p>&nbsp;</p>
<h4><?php echo CODINGTEAM_DIVERS_5; ?></h4>

<b><?php echo CODINGTEAM_DIVERS_79; ?></b>
<ul>
<li><a href="<?php echo $racine; ?>/profil,xbright_<?php echo $ct_lang; ?>.html">xbright (Erwan BRIAND)</a></li>
</ul>
<p>&nbsp;</p>

<b><?php echo CODINGTEAM_DIVERS_80; ?></b>
<ul>
<li><a href="<?php echo $racine; ?>/profil,xbright_<?php echo $ct_lang; ?>.html">xbright (Erwan BRIAND)</a><br /><i>fr, en</i></li>

<li><a href="<?php echo $racine; ?>/profil,Stemp_<?php echo $ct_lang; ?>.html">Stemp (Stéphane MARGUET)</a><br /><i>en</i></li>
<li><a href="<?php echo $racine; ?>/profil,jluc_<?php echo $ct_lang; ?>.html">jluc (Jean-luc VILLOUÉ)</a><br /><i>en</i></li>
<li><a href="<?php echo $racine; ?>/profil,Enixos_<?php echo $ct_lang; ?>.html">Enixos (Benoit BATAILLE)</a><br /><i>en</i></li>
<li>fluo® (Matthieu BECQUART)</a><br /><i>en</i></li>
</ul>
<p>&nbsp;</p>
<ul>
<li><i><?php echo CODINGTEAM_PROJETLIBRE_191; ?></i></li>
<li><a href="<?php echo $racine; ?>/profil,emixam_<?php echo $ct_lang; ?>.html">emixam (Maxime MARTINEAU)</a></li>
<li><a href="<?php echo $racine; ?>/profil,sebseb01_<?php echo $ct_lang; ?>.html">sebseb01 (Sebastien PIGUET)</a></li>
<li>elghinn (Anaël VERRIER)</li>
<li>omega (Grégoire MENUEL)</li>
</ul>
<ul>
<li><i><?php echo CODINGTEAM_DIVERS_6; ?><br /><a href="<?php echo $racine; ?>/members_<?php echo $ct_lang; ?>.php"><?php echo CODINGTEAM_DIVERS_7; ?></a></i></li>
</ul>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
