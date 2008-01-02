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
global $about_form_previsualise;
global $about_form_finalize;
global $about_form_error;
global $about_form_title;
global $about_form_text;

require_once($basedir.'/inc/classes/textview.php');    
$textview = new TextView();

require_once($basedir.'/inc/classes/texts.php');    
$texts = new Texts($this->ct_db);

$txtval = $texts->get('about');

if (is_string($about_form_previsualise))
    $txt = $textview->verifyText($about_form_previsualise);
    if ($txt == $about_form_previsualise and !empty($txt))
        echo '<div style="margin: 5px;padding: 5px;border: 1px #8e8e8e solid;">'.$textview->colorizeCode($txt).'</div>';

if (is_string($about_form_finalize))
    echo '<div class="box info">'.$about_form_finalize.'</div>';

if (is_string($about_form_error))
    echo '<div class="box error">'.$about_form_error.'</div>';


echo '<form action="'.getURLbyTags($this->page).'" method="post" id="form">
      <input type="hidden" name="adminmodule" value="index" />
      <input type="hidden" name="formid" value="about" />
      
      <strong>'._('Document title:').'</strong><br />
      <input type="text" style="width:200px;" maxlength="255" name="title" value="';
if (!empty($about_form_title))
    echo htmlspecialchars($about_form_title);
elseif (!empty($txtval['title']))
    echo $txtval['title'];
else
    echo _('About');
echo '" /><br /><br />'."\n";

echo '<strong>'._('Content:').'</strong><br />';
if (!empty($about_form_text))
    $value = htmlspecialchars($about_form_text);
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