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
echo"	<a onclick=\"ajsmiley('[jamagic]jamagic code[/jamagic]');\"><img src=\"images/bb_code_jamagic.png\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[php]php code[/php]');\"><img src=\"images/bb_code_php.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[cpp]c++ code[/cpp]');\"><img src=\"images/bb_code_cpp.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[code]code[/code]');\"><img src=\"images/bb_code_code.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a><br />
	<a onclick=\"ajsmiley('[g]text[/g]');\"><img src=\"images/bb_bold.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[i]text[/i]');\"><img src=\"images/bb_italicize.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[s]text[/s]');\"><img src=\"images/bb_underline.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[quote]quote[/quote]');\"><img src=\"images/bb_quote.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[mail]email[/mail]');\"><img src=\"images/bb_email.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[img]image[/img]');\"><img src=\"images/bb_image.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley('[lien=http://www.example.com]example[/lien]');\"><img src=\"images/bb_url.gif\" style=\"width:23px;height:22px:cursor:hand;\" alt=\"pixmap\" /></a>
	<br />
	<select onchange='document.getElementById(\"form\").texte.value+=this.options[this.selectedIndex].value;'>
	<option class='textfield' value=''>".CODINGTEAM_DIVERS_28."</option>
	<option value='[color=Red]text[/color]' style='color:red;'>".CODINGTEAM_DIVERS_37."</option>
	<option value='[color=darkred]text[/color]' style='color:darkred;'>".CODINGTEAM_DIVERS_38."</option>
	<option value='[color=blue]text[/color]' style='color:blue;'>".CODINGTEAM_DIVERS_39."</option>
	<option value='[color=darkblue]text[/color]' style='color:darkblue;'>".CODINGTEAM_DIVERS_40."</option>
	<option value='[color=orange]text[/color]' style='color:orange;'>".CODINGTEAM_DIVERS_41."</option>
	<option value='[color=brown]text[/color]' style='color:brown;'>".CODINGTEAM_DIVERS_42."</option>
	<option value='[color=yellow]text[/color]' style='color:yellow;'>".CODINGTEAM_DIVERS_43."</option>
	<option value='[color=green]text[/color]' style='color:green;'>".CODINGTEAM_DIVERS_44."</option>
	<option value='[color=violet]text[/color]' style='color:violet;'>".CODINGTEAM_DIVERS_45."</option>
	<option value='[color=olive]text[/color]' style='color:olive;'>".CODINGTEAM_DIVERS_46."</option>
	<option value='[color=cyan]text[/color]' style='color:cyan;'>".CODINGTEAM_DIVERS_47."</option>
	<option value='[color=indigo]text[/color]' style='color:indigo;'>".CODINGTEAM_DIVERS_48."</option>
	<option value='[color=white]text[/color]' style='color:white;'>".CODINGTEAM_DIVERS_49."</option>
	<option value='[color=black]text[/color]' style='color:black;'>".CODINGTEAM_DIVERS_50."</option>
	</select>&nbsp;&nbsp;
	<select onchange='document.getElementById(\"form\").texte.value+=this.options[this.selectedIndex].value;'>
	<option class='textfield' value=''>".CODINGTEAM_DIVERS_29."</option>
	<option value='[h2]text[/h2] '>".CODINGTEAM_DIVERS_30."</option>
	<option value='[h3]text[/h3] '>".CODINGTEAM_DIVERS_31."</option>
	<option value='[h4]text[/h4] '>".CODINGTEAM_DIVERS_32."</option>
	</select>&nbsp;&nbsp;
	<select class='textfield' onchange='document.getElementById(\"form\").texte.value+=this.options[this.selectedIndex].value;'>
	<option value=''>".CODINGTEAM_DIVERS_33."</option>
	<option value='[droite]text[/droite]'>".CODINGTEAM_DIVERS_34."</option>
	<option value='[centrer]text[/centrer]'>".CODINGTEAM_DIVERS_35."</option>
	<option value='[gauche]text[/gauche]'>".CODINGTEAM_DIVERS_36."</option>
	</select>
	<br />
	<a onclick=\"ajsmiley(' :*D');\"><img src=\"".$racine."/images/smileys/face-devil-grin.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :D');\"><img src=\"".$racine."/images/smileys/face-smile-big.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :o');\"><img src=\"".$racine."/images/smileys/face-surprise.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' ;)');\"><img src=\"".$racine."/images/smileys/face-wink.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' B-)');\"><img src=\"".$racine."/images/smileys/face-glasses.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' 0:-)');\"><img src=\"".$racine."/images/smileys/face-angel.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :-(|)');\"><img src=\"".$racine."/images/smileys/face-monkey.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :-*');\"><img src=\"".$racine."/images/smileys/face-kiss.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :)');\"><img src=\"".$racine."/images/smileys/face-smile.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :(');\"><img src=\"".$racine."/images/smileys/face-sad.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' :|');\"><img src=\"".$racine."/images/smileys/face-plain.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>
	<a onclick=\"ajsmiley(' ;(');\"><img src=\"".$racine."/images/smileys/face-crying.png\" style=\"border=0px;cursor:hand;\" alt=\"pixmap\" /></a>";
?>