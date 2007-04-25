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

function links_parse($code){ 
    return str_replace('','',"<a href='$code[1]'>".$code[2]."</a>");
}  
function code_parse($code){ 
    return str_replace('','',"<div class=\"codecmd\">".nl2br(str_replace('	','&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;',str_replace(' ','&nbsp;',$code[1])))."</div>");
} 
function php_parse($code){ 
    return '<div class="codephp">'.str_replace('','',highlight_string(str_replace("<br />", "",utf8_encode(html_entity_decode($code[1]))), true)).'</div>'; 
}
function colorCode($txt, $type="") {
$txt = ereg_replace("include","#inc1#",$txt);
$txt = ereg_replace("","#chr1#",$txt);
$txt = ereg_replace("","#chr2#",$txt);
$txt = ereg_replace("##inc1#","#include",$txt);
$txt = ereg_replace("&lt;","<",$txt);
$txt = ereg_replace("&gt; ",">",$txt);
$txt = highlight_string(str_replace("<br />", "",$txt),true);
$txt = ereg_replace("&nbsp;"," ",$txt);
if ($type != "php") {
	$txt = ereg_replace("php","",$txt);
	$txt = ereg_replace("&lt;\?","",$txt);
	$txt = ereg_replace("\?&gt;","",$txt);
}
return $txt;
}
function cpp_parse($code){ 
$code[1] = colorCode("<?php".html_entity_decode($code[1])."?>","");
    return str_replace('','',"<div class=\"codecpp\">".$code[1]."</div>");
} 
function image_parse($code){ 
    return "<img src=\"".$code[2]."\" style=\"width:".$code[1]."px;border:0px;margin:0px 0px 0px 0px;padding:0px;\" alt=\"article\" />";
} 
function bb_parse($message) {
    global $racine;
    $message = utf8_encode(htmlentities($message));

    $xhtml = FALSE;
    $message = nl2br(!$xhtml ? $message : $message); 

if(ereg("[lien=(.*)](.*)[/lien]", $message)) {
$message = preg_replace_callback('#\[lien=(.+?)\](.+?)\[/lien\]#si','links_parse',$message);  
}
if(ereg("[url=(.*)](.*)[/url]", $message)) {
$message = preg_replace_callback('#\[url=(.+?)\](.+?)\[/url\]#si','links_parse',$message);  
}
$message = preg_replace("/\[lien\](.+)\[\/lien\]/", "<a href=\"\\1\">\\1</a>", $message); 
$message = preg_replace("/\[url\](.+)\[\/url\]/", "<a href=\"\\1\">\\1</a>", $message); 
 
		$message = preg_replace_callback('#\[php](.+?)\[/php]#si','php_parse',$message);  
		$message = preg_replace_callback('#\[cpp](.+?)\[/cpp]#si','cpp_parse',$message);  
		$message = preg_replace_callback('#\[code](.+?)\[/code]#si','code_parse',$message);

		$message = preg_replace_callback('#\[img width=(.+?)](.+?)\[/img]#si','image_parse',$message);

$i=-5;
while ($i<strpos($message,"[quote=")) {
		$message = preg_replace("/\[quote=(.*?)\](.*?)\[\/quote]/si","<div class=\"codecitation\"><b>$1 a dit :</b><br />$2</div>",$message); 
		$i++;
}

		$message = str_replace('[quote]','<div class="codecitation">',$message); 
		$message = str_replace('[/quote]','</div>',$message); 

		$message = str_replace("<code>", "", $message);
		$message = str_replace("</code>", "", $message);

		$message = str_replace('[g]','<strong>',$message); 
		$message = str_replace('[/g]','</strong>',$message); 
		$message = str_replace('[b]','<strong>',$message); 
		$message = str_replace('[/b]','</strong>',$message); 
		$message = str_replace('[i]','<i>',$message); 
		$message = str_replace('[/i]','</i>',$message); 
		$message = str_replace('[s]','<u>',$message);
		$message = str_replace('[/s]','</u>',$message);
		$message = str_replace('[u]','<u>',$message);
		$message = str_replace('[/u]','</u>',$message);
		$message = str_replace('[mail]','<a href="mailto:',$message); 
		$message = str_replace('[/mail]','">Email</a>',$message);   
		$message = str_replace('[img]','<img src="',$message); 
		$message = str_replace('[/img]','" alt="article" style="border:0px;margin:0px 0px 0px 0px;padding:0px;" />',$message);   

		$message = str_replace('[droite]','<div style="float:right;margin-left:10px;">',$message); 
		$message = str_replace('[/droite]','</div>',$message);   
		$message = str_replace('[gauche]','<div style="float:left;margin-right:10px;">',$message); 
		$message = str_replace('[/gauche]','</div>',$message);  
		$message = str_replace('[centrer]','<div style="text-align:center;">',$message); 
		$message = str_replace('[/centrer]','</div>',$message);  
		$message = preg_replace("/\[h([1-2]?[0-9])\]/si", "<h\\1>", $message); 
		$message = preg_replace("/\[\/h([1-2]?[0-9])\]/si", "</h\\1>", $message); 
		$message = preg_replace("/\[color=(.+)\](.+)\[\/color\]/", "<font color=\"\\1\">\\2</font>", $message); 

		//Base smileys (Tango)
		$message = str_replace(" :*D"," <img src=\"".$racine."/images/smileys/face-devil-grin.png\" alt=\":*D\" />",$message);
		$message = str_replace(" :D"," <img src=\"".$racine."/images/smileys/face-smile-big.png\" alt=\":D\" />",$message);
		$message = str_replace(" :-D"," <img src=\"".$racine."/images/smileys/face-smile-big.png\" alt=\":-D\" />",$message);
		$message = str_replace(" :o"," <img src=\"".$racine."/images/smileys/face-surprise.png\" alt=\":o\" />",$message);
		$message = str_replace(" :-0"," <img src=\"".$racine."/images/smileys/face-surprise.png\" alt=\":-0\" />",$message);
		$message = str_replace(" ;)"," <img src=\"".$racine."/images/smileys/face-wink.png\" alt=\";)\" />",$message);
		$message = str_replace(" ;-)"," <img src=\"".$racine."/images/smileys/face-wink.png\" alt=\";-)\" />",$message);
		$message = str_replace(" B-)"," <img src=\"".$racine."/images/smileys/face-glasses.png\" alt=\"B-)\" />",$message);
		$message = str_replace(" 0:-)"," <img src=\"".$racine."/images/smileys/face-angel.png\" alt=\"0:-)\" />",$message);
		$message = str_replace(" :-(|)"," <img src=\"".$racine."/images/smileys/face-monkey.png\" alt=\":-(|)\" />",$message);
		$message = str_replace(" :-*"," <img src=\"".$racine."/images/smileys/face-kiss.png\" alt=\":-*\" />",$message);
		$message = str_replace(" :)"," <img src=\"".$racine."/images/smileys/face-smile.png\" alt=\":)\" />",$message);
		$message = str_replace(" :-)"," <img src=\"".$racine."/images/smileys/face-smile.png\" alt=\":-)\" />",$message);
		$message = str_replace(" :|"," <img src=\"".$racine."/images/smileys/face-plain.png\" alt=\":|\" />",$message);
		$message = str_replace(" :("," <img src=\"".$racine."/images/smileys/face-sad.png\" alt=\":(\" />",$message);
		$message = str_replace(" :-("," <img src=\"".$racine."/images/smileys/face-sad.png\" alt=\":-(\" />",$message);
		$message = str_replace(" ;("," <img src=\"".$racine."/images/smileys/face-crying.png\" alt=\";(\" />",$message);
		$message = str_replace(" :'("," <img src=\"".$racine."/images/smileys/face-crying.png\" alt=\":'(\" />",$message);

// Pas cool avec les liens normaux :
//$message = eregi_replace("(http|mailto|news|ftp|https)://(([-éa-z0-9\/\.\?_=#@:~])*)", "<a href=\"\\1://\\2\">\\1://\\2</a>", $message);

return $message;
}

// Pour les wiki
function parsewiki($message){
		$message = preg_replace_callback('#\[(.+?)\]#si','wiki_parse',$message);
		return $message;
}
function wiki_parse($messrecup){ 
global $racine;
global $ct_lang;
    return str_replace('','',"<a href=\"".$racine."/".$_GET['p']."-doc-".str_replace(" ","_",utf8_encode(html_entity_decode($messrecup[1])))."_".$ct_lang.".html\" class=\"wikilink\">".utf8_encode(html_entity_decode($messrecup[1]))."</a>");
}
?>