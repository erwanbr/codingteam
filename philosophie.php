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

$ct_title =  CODINGTEAM_BAS_3.' - CodingTeam.net';
$ct_description = '';

 require(dirname(__FILE__).'/prepend.core.php'); ?>


   <h2><?php echo CODINGTEAM_BAS_3; ?></h2>

<p>
<?php echo CODINGTEAM_DIVERS_51; ?>
</p> 

<div style="float:right;padding:5px;margin:10px;border:1px #ABDEF6 dotted;background:#f4f4f4;">
<a href="<?php echo $racine; ?>/forumvoir,news,87_<?php echo $ct_lang; ?>.html" style="font-weight:bold;"><?php echo CODINGTEAM_BAS_8; ?></a>
</div>

<p>
<?php echo CODINGTEAM_DIVERS_52; ?><a href="http://tango.freedesktop.org/Tango_Desktop_Project">Tango</a>.<br />
<?php echo CODINGTEAM_DIVERS_53; ?><a href="http://css.maxdesign.com.au/listamatic/">Listamatic</a>.
</p>

<div style="border:1px #ABDEF6 dashed;background:#f0f0f0;margin-right:10px;"><span style="text-decoration:underline;">Remarque aux résidents français</span>
<p style="margin:20px;"><b>Données personnelles :</b><br />
Les données personnelles collectées par CodingTeam sont uniquement destinées à un usage interne. En aucun cas ces données ne seront cédées ou vendues à des tiers.<br />
Vous disposez d'un droit d'accès, de modification, de rectification et de suppression des données qui vous concernent (art. 34 de la loi "Informatique et Libertés"). Pour l'exercer, utilisez le formulaire de <a href="<?php echo $racine; ?>/modprofil.php">modification</a> ou de <a href="mailto:info@codingteam.net">suppression</a> de votre compte.
</p>
Numéro de déclaration : <b>1167877</b>
</div>

<div style="border:1px #ABDEF6 dashed;background:#f0f0f0;margin-right:10px;margin-top:20px;"><span style="text-decoration:underline;"><?php echo CODINGTEAM_DIVERS_54; ?></span>
<p style="margin:20px;">
<?php echo CODINGTEAM_DIVERS_55; ?>
</p>
<p style="margin:5px;">
    <a href="http://validator.w3.org/check?uri=referer"><img
        src="http://www.w3.org/Icons/valid-xhtml10"
        alt="Valid XHTML 1.0 Strict" height="31" width="88" style="border:0px;" /></a>
        
    <a href="http://validator.w3.org/check?uri=referer"><img
        src="http://www.w3.org/Icons/valid-css"
        alt="Valid XHTML 1.0 Strict" height="31" width="88" style="border:0px;" /></a>
</p></div>

<p>&nbsp;</p>

<h4><?php echo CODINGTEAM_DIVERS_56; ?></h4>

<p>
468*60<br />
<img src="<?php echo $racine; ?>/images/banpub.png" alt="CodingTeam : logiciel libre" />
</p>

<p>
190*190<br />
<img src="<?php echo $racine; ?>/images/banlogo.png" alt="CodingTeam : logiciel libre" />
</p>

<p>
88*31<br />
<img src="<?php echo $racine; ?>/images/coding-team.png" alt="CodingTeam : logiciel libre" />
</p>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
