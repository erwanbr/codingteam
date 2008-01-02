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

global $basedir;
global $tou_form_previsualise;
global $tou_form_finalize;
global $tou_form_error;
global $tou_form_title;
global $tou_form_text;

require_once($basedir.'/inc/classes/textview.php');    
$textview = new TextView();

require_once($basedir.'/inc/classes/texts.php');    
$texts = new Texts($this->ct_db);

$txtval = $texts->get('tou');

if (is_string($tou_form_previsualise))
    $txt = $textview->verifyText($tou_form_previsualise);
    if ($txt == $tou_form_previsualise and !empty($txt))
        echo '<div style="margin: 5px;padding: 5px;border: 1px #8e8e8e solid;">'.$textview->colorizeCode($txt).'</div>';

if (is_string($tou_form_finalize))
    echo '<div class="box info">'.$tou_form_finalize.'</div>';

if (is_string($tou_form_error))
    echo '<div class="box error">'.$tou_form_error.'</div>';


echo '<form action="'.getURLbyTags($this->page).'" method="post" id="form">
      <input type="hidden" name="adminmodule" value="users" />
      <input type="hidden" name="formid" value="tou" />
      
      <strong>'._('Document title:').'</strong><br />
      <input type="text" style="width:200px;" maxlength="255" name="title" value="';
if (!empty($tou_form_title))
    echo htmlspecialchars($tou_form_title);
elseif (!empty($txtval['title']))
    echo $txtval['title'];
else
    echo _('Terms of Use');
echo '" /><br /><br />'."\n";

echo '<strong>'._('Content:').'</strong><br />';
if (!empty($tou_form_text))
    $value = htmlspecialchars($tou_form_text);
elseif (!empty($txtval['text']))
    $value = htmlspecialchars($txtval['text']);
else
    $value = '';

echo $textview->loadView($value);

echo '<br /><br />'."\n";

echo '<input class="submit" style="width: 100px;" type="submit" name="previsualise" value="'._('Previsualise').'" />
      <input class="submit" style="width: 100px;font-weight: bold;" type="submit" value="'._('Set up').'" />
      </p>
      </form>';

?>