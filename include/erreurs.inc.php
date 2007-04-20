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

// Fonction qui génère une page pour l'erreur
function GenerateErrorPage ($errorID , $errorTITLE , $errorTEXT)
{

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr">

<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>CodingTeam.net : Error</title>
</head>
<body>

<?php
if      (!eregi('(cltreq.asp|owssvr.dll|_vti)', $_SERVER['REQUEST_URI']) && $_SERVER['REDIRECT_STATUS'] != 410 ) {
         if      (empty($_SERVER['HTTP_REFERER'])) {
               $provenance = 'URL';
               }
         else   {
               $provenance = $_SERVER['HTTP_REFERER'];
               } 
}
?>

<span style="font-family: 'Trebuchet MS', Arial, Helvetica, sans-serif;font-weight: normal;font-size: 32px;color: 
#6DA6E2;margin-left:20px;margin-top:10px;"><?php 
echo $errorID; ?> - <?php echo $errorTITLE; ?></span>

<div style="background:#f4f4f4;margin-top:30px;margin-left:10px;margin-right:10px;font-family: 'Trebuchet MS', Arial, Helvetica, 
sans-serif;font-weight: normal;font-size: 20px;">CodingTeam</div>
<div style="background:#f0f0f0;margin-left:10px;margin-right:10px;height:30px;margin-bottom:30px;">&nbsp;</div>

<span style="margin-left:35px;font-family: 'Trebuchet MS', Arial, Helvetica, sans-serif;font-weight: normal;font-size: 
14px;color: #ff9933;">Sorry,</span>

<p style="border-left:1px #8e8e8e dotted;margin-left:20px;padding-left:5px;font-family:verdana,'DejaVu sans',helvetica,sans-serif;font-size:11px;color:#8e8e8e;">
There is an error.<br />
<i>You come from: <b><?php echo $provenance; ?></b></i>.<br /><br />
&nbsp;»&nbsp;<a href="javascript:history.go(-1);" style="color:#6DA6E2;background:transparent;"><b>Go back</b></a><br /><br />
<a href="http://www.codingteam.net" style="color:#6DA6E2;background:transparent;">Go to CodingTeam</a><br /><br />
<i>If this is blocking your work, you can contact us at <b>info</b>@<b>codingteam.net</b>!</i></p>

</body>
</html>
<?php

}

?>