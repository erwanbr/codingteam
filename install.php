<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 CodingTeam (See AUTHORS and THANKS for details)
#
#    This program is free software: you can redistribute it and/or modify
#    it under the terms of the GNU Affero General Public License as
#    published by the Free Software Foundation, version 3 only.
#
#    This program is distributed in the hope that it will be useful,
#    but WITHOUT ANY WARRANTY; without even the implied warranty of
#    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
#    GNU Affero General Public License for more details.
#
#    You should have received a copy of the GNU Affero General Public License
#    along with this program.  If not, see <http://www.gnu.org/licenses/>.
#
# ***** END LICENSE BLOCK *****

echo '<html><head>
      <title>CodingTeam installation.</title>
      <style>
* {
  border: 0;
  padding: 0;
  margin: 0;
  font-family: "DejaVu sans", Verdana, sans-serif;
  font-size: 11px;
}

body {
  background: #f0f0f0;
}

#content {
  width: 500px;
  background: #ffffff;
  border: 1px #8e8e8e solid;
  margin-left: auto;
  margin-right: auto;
  margin-top: 10px;
  padding: 5px;
}

h1 {
  margin-left: 15px;
  margin-bottom: 5px;
  font-weight: normal;
  font-size: 14px;
  color: #00C5CD;
}

p {
  margin-bottom: 5px;
  padding-bottom: 5px;
}

input {
  border: 1px #8e8e8e solid;
  background: #FAF0E6;
  width: 200px;
  float: right;
}

textarea {
  border: 1px #8e8e8e solid;
  margin-left: 25px;
}
      </style>
      </head><body><div id="content">';

if (count($_POST))
{

    foreach ($_POST as $key => $value)
        if (empty($value))
            exit('All fields are required.');
    
    echo '<h1>CodingTeam config file generated!</h1>
    <p><i>Please copy the text below and paste it in this file: <b>./inc/codingteam.cfg</b>.</i></p>
    <p><textarea name="cfg" cols="5" rows="5" style="width: 450px;height: 300px;">';

    echo "<?xml version='1.0' encoding='UTF-8'?>
<codingteam>
    <jabber>
        <server>".$_POST['js']."</server>
        <username>".$_POST['ju']."</username>
        <password>".$_POST['jp']."</password>
        <nickname>".$_POST['jn']."</nickname>
        <resource>".$_POST['jr']."</resource>
        <omnipresencejid>".$_POST['joj']."</omnipresencejid>
        <omnipresenceurl>".$_POST['jou']."</omnipresenceurl>
    </jabber>
    <mysql>
        <hostname>".$_POST['mh']."</hostname>
        <database>".$_POST['md']."</database>
        <username>".$_POST['mu']."</username>
        <password>".$_POST['mp']."</password>
    </mysql>
    <server>
        <local>".$_POST['sl']."</local>
        <domain>".$_POST['sd']."</domain>
        <mailfrom>".$_POST['mf']."</mailfrom>
    </server>
</codingteam>";

    echo '</textarea></p>
    <p><i>For security reason, you should delete <b>./install.php</b>.</i></p>';

}
else
{
    $php          = FALSE;
    $phpgettext   = FALSE;
    $chmod        = FALSE;

    if (phpversion() >= 5)
        $php = TRUE;

    if (function_exists('bindtextdomain'))
        $phpgettext = TRUE;

    if (is_writable(dirname(__FILE__).'/public/cache') && is_writable(dirname(__FILE__).'/public/upload'))
        $chmod = TRUE;

    if ($php)
        echo '<div style="border: 1px #8e8e8e dotted;padding: 10px;margin: 10px;background: #98FB98;font-weight: bold;">
        The PHP version ('.phpversion().') is good.</div>';
    else
        echo '<div style="border: 1px #8e8e8e dotted;padding: 10px;margin: 10px;background: #FF6347;font-weight: bold;">
        The PHP version ('.phpversion().') is bad.</div>';

    if ($phpgettext)
        echo '<div style="border: 1px #8e8e8e dotted;padding: 10px;margin: 10px;background: #98FB98;font-weight: bold;">
        php-gettext found.</div>';
    else
        echo '<div style="border: 1px #8e8e8e dotted;padding: 10px;margin: 10px;background: #FF6347;font-weight: bold;">
        php-gettext not found.</div>';

    if ($chmod)
        echo '<div style="border: 1px #8e8e8e dotted;padding: 10px;margin: 10px;background: #98FB98;font-weight: bold;">
        Directories <i>/public/cache</i> and <i>/public/upload</i> are writable.</div>';
    else
        echo '<div style="border: 1px #8e8e8e dotted;padding: 10px;margin: 10px;background: #FF6347;font-weight: bold;">
        Directories <i>/public/cache</i> and <i>/public/upload</i> are not writable.</div>';

    if ($php && $phpgettext && $chmod)
    {
        echo '<h1>CodingTeam installation.</h1>
        <p>&nbsp;</p>
        <form name="cfg" method="post">
        <p><b>» Jabber configuration</b></p>
        <p><input type="text" name="js" />Server: </p>
        <p><input type="text" name="ju" />Username: </p>
        <p><input type="text" name="jp" />Password: </p>
        <p><input type="text" name="jn" />Nickname: </p>
        <p><input type="text" name="jr" />Resource: </p>
        <p><input type="text" name="joj" value="presence.jabberfr.org" />Omnipresence JID: </p>
        <p><input type="text" name="jou" value="http://presence.jabberfr.org/" />Omnipresence URL: </p>
        <p>&nbsp;</p>
        <p><b>» MySQL configuration</b></p>
        <p><input type="text" name="mh" value="localhost" />Hostname: </p>
        <p><input type="text" name="md" />Database: </p>
        <p><input type="text" name="mu" />Username: </p>
        <p><input type="text" name="mp" />Password: </p>
        <p>&nbsp;</p>
        <p><b>» Server configuration</b></p>
        <p><input type="text" name="sl" value="http://127.0.0.1/" />Local: </p>
        <p><input type="text" name="sd" />Domain: </p>
        <p><input type="text" name="mf" value="mail@domain.net" />`From` header in mail: </p>
        <p>&nbsp;</p>
        <p><input type="submit" value="Proceed to installation »»" /><i>All fields are required.</i></p>
        </form>';
    }
    else
    {
        echo '<h1>CodingTeam cannot be installed here.</h1>';
    }
}

echo '</div></body></html>';
?>