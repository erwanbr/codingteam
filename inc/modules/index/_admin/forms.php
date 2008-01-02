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

if (isset($_POST['formid']) && $_POST['formid'] == 'about')
{

    // Variables that are needed in tou.php
    global $basedir;
    global $about_form_previsualise;
    global $about_form_finalize;
    global $about_form_error;
    global $about_form_title;
    global $about_form_text;

    // Others variables
    $user = getUser($_SESSION['id'], $this->ct_db);
    $about_form_nickname = $user->getNickname();
    $about_form_date = date('Y-m-d H:i:s');

    // Start error handler
    $about_form_error = 0;
    $about_form_finalize = 0;

    // Clean POST values
    foreach ($_POST as $key => $value)
        if (!is_scalar($value))
            exit('Error.');

    //Retrieve $_POST datas
    $about_form_title = $this->ct_db->cleanentry($_POST['title'], TRUE);
    $about_form_text = $this->ct_db->cleanentry($_POST['text'], TRUE);

    if (empty($about_form_title) OR empty($about_form_text))
        $about_form_error = _('You need to write a title and a text for this document.');

    require($basedir.'/inc/classes/textview.php');    
    $textview = new TextView();
    $txt = $textview->verifyText($about_form_text);
    if ($txt != $about_form_text)
        $about_form_error = _('You tried to use (X)HTML tags that are not allowed.');

    if (!$about_form_error)
    {
        if (isset($_POST['previsualise']))
            $about_form_previsualise = $about_form_text;
        else
        {
            require($basedir.'/inc/classes/texts.php');    
            $texts = new Texts($this->ct_db);
            $texts->update('about', $about_form_title, $about_form_text, $about_form_nickname, $about_form_date);

            $about_form_finalize = sprintf(_('<b>%s</b> has been updated.'), $about_form_title);
        }
    }
}
?>