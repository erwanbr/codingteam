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

/* Script pour le BBcode */

Function jamagicauto($source)
{
	$source = str_replace('=','<font color=blue><b>=</b></font>',$source); 
	$source = str_replace('0','<font color=red>0</font>',$source); 
	$source = str_replace('1','<font color=red>1</font>',$source); 
	$source = str_replace('2','<font color=red>2</font>',$source); 
	$source = str_replace('3','<font color=red>3</font>',$source); 
	$source = str_replace('4','<font color=red>4</font>',$source); 
	$source = str_replace('5','<font color=red>5</font>',$source); 
	$source = str_replace('6','<font color=red>6</font>',$source); 
	$source = str_replace('7','<font color=red>7</font>',$source); 
	$source = str_replace('8','<font color=red>8</font>',$source); 
	$source = str_replace('9','<font color=red>9</font>',$source); 
		$source = str_replace('"','<font color=darkblue><b>"</b></font>',$source); 
		$source = str_replace('(','<font color=blue><b>(</b></font>',$source); 
		$source = str_replace(')','<font color=blue><b>)</b></font>',$source); 
		$source = str_replace(',','<font color=blue><b>,</b></font>',$source); 
		$source = str_replace(';','<font color=blue><b>;</b></font>',$source); 
		$source = str_replace('//','<font color=green><b>//</b></font>',$source); 
		$source = str_replace('.','<font color=blue><b>.</b></font>',$source); 
		$source = str_replace('{','<font color=blue><b>{</b></font>',$source); 
		$source = str_replace('}','<font color=blue><b>}</b></font>',$source); 
		$source = str_replace('!','<font color=blue><b>!</b></font>',$source); 
		$source = str_replace(':','<font color=blue><b>:</b></font>',$source); 
		$source = str_replace('&','<font color=blue><b>&</b></font>',$source); 
		$source = str_replace('+','<font color=blue><b>+</b></font>',$source);
		$source = str_replace('Var','<font color=blue><b>Var</b></font>',$source); 
		$source = str_replace('This','<font color=blue><b>This</b></font>',$source); 
		$source = str_replace('FALSE','<font color=blue><b>FALSE</b></font>',$source); 
		$source = str_replace('TRUE','<font color=blue><b>TRUE</b></font>',$source); 
		$source = str_replace('Function','<font color=blue><b>Function</b></font>',$source); 
		$source = str_replace('While','<font color=blue><b>While</b></font>',$source); 
		$source = str_replace('If','<font color=blue><b>If</b></font>',$source); 
		$source = str_replace('Else','<font color=blue><b>Else</b></font>',$source); 
		$source = str_replace('For','<font color=blue><b>For</b></font>',$source); 
		$source = str_replace('Switch','<font color=blue><b>Switch</b></font>',$source); 
		$source = str_replace('Case','<font color=blue><b>Case</b></font>',$source); 
		$source = str_replace('Break','<font color=blue><b>Break</b></font>',$source); 
		$source = str_replace('New','<font color=blue><b><b>New</b></b></font>',$source);
		$source = str_replace('function','<font color=blue><b>function</b></font>',$source); 
		$source = str_replace('while','<font color=blue><b>while</b></font>',$source); 
		$source = str_replace('if','<font color=blue><b>if</b></font>',$source); 
		$source = str_replace('else','<font color=blue><b>else</b></font>',$source); 
		$source = str_replace('for','<font color=blue><b>for</b></font>',$source); 
		$source = str_replace('case','<font color=blue><b>case</b></font>',$source); 
		$source = str_replace('break','<font color=blue><b>break</b></font>',$source); 
		$source = str_replace('switch','<font color=blue><b>switch</b></font>',$source);
		$source = str_replace('new','<font color=blue><b>new</b></font>',$source);
		$source = str_replace('Window','<font color=blue><u>Window</u></font>',$source); 
		$source = str_replace('Edit','<font color=blue><u>Edit</u></font>',$source); 
		$source = str_replace('Button','<font color=blue><u>Button</u></font>',$source); 
		$source = str_replace('StaticText','<font color=blue><u>StaticText</u></font>',$source); 
		$source = str_replace('CheckBox','<font color=blue><u>CheckBox</u></font>',$source); 
		$source = str_replace('ComboBox','<font color=blue><u>ComboBox</u></font>',$source); 
		$source = str_replace('GroupBox','<font color=blue><u>GroupBox</u></font>',$source); 
		$source = str_replace('ListBox','<font color=blue><u>ListBox</u></font>',$source); 
		$source = str_replace('MessageBox','<font color=blue><u>MessageBox</u></font>',$source); 
		$source = str_replace('RadioButton','<font color=blue><u>RadioButton</u></font>',$source); 
		$source = str_replace('ScrollBar','<font color=blue><u>ScrollBar</u></font>',$source); 
		$source = str_replace('Selector','<font color=blue><u>Selector</u></font>',$source); 
		$source = str_replace('Slider','<font color=blue><u>Slider</u></font>',$source); 
		$source = str_replace('Surface','<font color=blue><u>Surface</u></font>',$source); 
		$source = str_replace('Sprite','<font color=blue><u>Sprite</u></font>',$source); 
		$source = str_replace('Font','<font color=blue><u>Font</u></font>',$source); 
		$source = str_replace('Animation','<font color=blue><u>Animation</u></font>',$source); 
		$source = str_replace('Display','<font color=blue><u>Display</u></font>',$source); 
		$source = str_replace('Moo','<font color=blue><u>Moo</u></font>',$source); 
		$source = str_replace('CDAudio','<font color=blue><u>CDAudio</u></font>',$source); 
		$source = str_replace('Music','<font color=blue><u>Music</u></font>',$source); 
		$source = str_replace('MODPlayer','<font color=blue><u>MODPlayer</u></font>',$source); 
		$source = str_replace('QTime','<font color=blue><u>QTime</u></font>',$source); 
		$source = str_replace('Voice','<font color=blue><u>Voice</u></font>',$source); 
		$source = str_replace('Sound','<font color=blue><u>Sound</u></font>',$source); 
		$source = str_replace('Video','<font color=blue><u>Video</u></font>',$source); 
		$source = str_replace('Clipboard','<font color=blue><u>Clipboard</u></font>',$source); 
		$source = str_replace('Binary','<font color=blue><u>Binary</u></font>',$source); 
		$source = str_replace('Disk','<font color=blue><u>Disk</u></font>',$source); 
		$source = str_replace('File','<font color=blue><u>File</u></font>',$source); 
		$source = str_replace('Ini','<font color=blue><u>Ini</u></font>',$source); 
		$source = str_replace('GameInput','<font color=blue><u>GameInput</u></font>',$source); 
		$source = str_replace('FFDevice','<font color=blue><u>FFDevice</u></font>',$source); 
		$source = str_replace('Keyboard','<font color=blue><u>Keyboard</u></font>',$source); 
		$source = str_replace('Menu','<font color=blue><u>Menu</u></font>',$source); 
		$source = str_replace('Printer','<font color=blue><u>Printer</u></font>',$source); 
		$source = str_replace('Process','<font color=blue><u>Process</u></font>',$source); 
		$source = str_replace('Timer','<font color=blue><u>Timer</u></font>',$source); 
		$source = str_replace('Serial','<font color=blue><u>Serial</u></font>',$source); 
		$source = str_replace('System','<font color=blue><u>System</u></font>',$source); 
		$source = str_replace('RichEdit','<font color=blue><u>RichEdit</u></font>',$source); 
		$source = str_replace('SharedLibrary','<font color=blue><u>SharedLibrary</u></font>',$source); 
		$source = str_replace('Registry','<font color=blue><u>Registry</u></font>',$source); 
		$source = str_replace('TrayIcon','<font color=blue><u>TrayIcon</u></font>',$source);
		$source = str_replace('ProgressBar','<font color=blue><u>ProgressBar</u></font>',$source);  
		$source = str_replace('Spin','<font color=blue><u>Spin</u></font>',$source);  
		$source = str_replace('Moo','<font color=blue><u>Moo</u></font>',$source);  
		$source = str_replace('MooPlayer','<font color=blue><u>MooPlayer</u></font>',$source);  
		$source = str_replace('MooUser','<font color=blue><u>MooUser</u></font>',$source);  
		$source = str_replace('MooServer','<font color=blue><u>MooServer</u></font>',$source);  
		$source = str_replace('MooChannel','<font color=blue><u>MooChannel</u></font>',$source);  
		$source = str_replace('MooConnection','<font color=blue><u>MooConnection</u></font>',$source);  
		$source = str_replace('MooSession','<font color=blue><u>MooSession</u></font>',$source);  
		$source = str_replace('MooSocket','<font color=blue><u>MooSocket</u></font>',$source);  
		$source = str_replace('MooStats','<font color=blue><u>MooStats</u></font>',$source);   
		$source = str_replace('Blob','<font color=blue><u>Blob</u></font>',$source);  
		$source = str_replace('Camera','<font color=blue><u>Camera</u></font>',$source);  
		$source = str_replace('Light','<font color=blue><u>Light</u></font>',$source);  
		$source = str_replace('Material','<font color=blue><u>Material</u></font>',$source);  
		$source = str_replace('Matrix','<font color=blue><u>Matrix</u></font>',$source);  
		$source = str_replace('Object','<font color=blue><u>Object</u></font>',$source);  
		$source = str_replace('Point3D','<font color=blue><u>Point3D</u></font>',$source);  
		$source = str_replace('PointArray','<font color=blue><u>PointArray</u></font>',$source);  
		$source = str_replace('Polygon','<font color=blue><u>Polygon</u></font>',$source);  
		$source = str_replace('Position','<font color=blue><u>Position</u></font>',$source);  
		$source = str_replace('Quaternion','<font color=blue><u>Quaternion</u></font>',$source);  
		$source = str_replace('Speaker','<font color=blue><u>Speaker</u></font>',$source);  
		$source = str_replace('Texture','<font color=blue><u>Texture</u></font>',$source);  
		$source = str_replace('Vector','<font color=blue><u>Vector</u></font>',$source);  
		$source = str_replace('World','<font color=blue><u>World</u></font>',$source);  
		$source = str_replace('Zone','<font color=blue><u>Zone</u></font>',$source);  
return $source;
}

function links_parse($code){ 
    return str_replace('','',"<a href='$code[1]'>".$code[2]."</a>");
}  
function jamagic_parse($code){ 
    return str_replace('','',"<div class=\"codejama\">".jamagicauto(html_entity_decode($code[1]))."</div>");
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

		$message = preg_replace_callback('#\[jamagic](.+?)\[/jamagic]#si','jamagic_parse',$message);  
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