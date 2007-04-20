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
?>
 </div>
 <!-- google_ad_section_end --><p>&nbsp;</p></div>

 	</div>

<?php /* ?><span style="color:#8e8e8e;"><i>&nbsp;&nbsp;<?php echo date('d/m/Y'); ?> @ <?php echo date('H:i:s'); ?></i></span><?php */ ?>
<?php
if ( $_SERVER['HTTPS'] == "on")
{
?>
<a href="<?php echo $racineconflit; ?>/index_<?php echo $ct_lang; ?>.php" style="color:#ff0000;text-decoration:none;margin:5px;"><?php echo CODINGTEAM_BAS_1; ?></a>
<?php
}
else
{
?>
<a href="<?php echo $racineconflit; ?>/index_<?php echo $ct_lang; ?>.php" style="color:#33CC00;text-decoration:none;margin:5px;"><?php echo CODINGTEAM_BAS_2; ?></a>
<?php
}
?>
  <div id="footer">
<p style="margin:0;padding:0;">Copyright &copy; 2006-2007 CodingTeam - <a href="<?php echo $racine; ?>/philosophie_<?php echo $ct_lang; ?>.php"><?php echo CODINGTEAM_BAS_3; ?></a> - <a href="<?php echo $racine; ?>/jabber_<?php echo $ct_lang; ?>.php"><b><?php echo CODINGTEAM_BAS_4; ?></b></a><br /><?php
$mj = mysql_query("SELECT * FROM compteur_membre");
$membercon = mysql_num_rows($mj);

if ( $membercon == 0 ) { echo"<i>".CODINGTEAM_BAS_5."</i>"; } else { echo CODINGTEAM_BAS_6; }
while ($rowmembercon = mysql_fetch_array($mj))
  {
$membername = $rowmembercon['pseudo'];
echo"<a href=\"".$racine."/profil,".$membername.".html\">".$membername."</a>&nbsp;";
  }
?></p>
<a href="<?php echo $racine; ?>/admin/index.php" style="background-color:transparent;color:#8e8e8e;text-decoration:none;"><?php echo CODINGTEAM_BAS_7; ?></a> -
<a href="<?php echo $racine; ?>/forumvoir,news,87_<?php echo $ct_lang; ?>.html" style="background-color:transparent;color:#8e8e8e;text-decoration:none;"><b><?php echo CODINGTEAM_BAS_8; ?></b></a><br />
<a href="http://source.codingteam.net" style="font-size:1.5em;"><?php echo CODINGTEAM_TOUT_EMPOWERED."CodingTeam ";
$contents = file_get_contents('VERSION');
echo $contents;  ?></a>
  </div>


	</div>

<!-- <rdf:RDF xmlns="http://web.resource.org/cc/" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#">
	<Work rdf:about="">
		<license rdf:resource="http://creativecommons.org/licenses/by/2.0/fr/" />
	<dc:type rdf:resource="http://purl.org/dc/dcmitype/InteractiveResource" />
	</Work>
	<License rdf:about="http://creativecommons.org/licenses/by/2.0/fr/"><permits rdf:resource="http://web.resource.org/cc/Reproduction"/><permits rdf:resource="http://web.resource.org/cc/Distribution"/><requires rdf:resource="http://web.resource.org/cc/Notice"/><requires rdf:resource="http://web.resource.org/cc/Attribution"/><permits rdf:resource="http://web.resource.org/cc/DerivativeWorks"/></License></rdf:RDF> -->
<?php /* ?>
<script src="<?php if ( $_SERVER['HTTPS'] == "on") { ?>https://ssl.<?php } else { ?>http://www.<?php } ?>google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-287156-1";
urchinTracker();
</script>
<?php */ ?>
