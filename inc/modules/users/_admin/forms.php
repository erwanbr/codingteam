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

if (isset($_POST['formid']) && $_POST['formid'] == 'tou')
{
    // Variables that are needed in tou.php
    global $basedir;
    global $tou_form_previsualise;
    global $tou_form_finalize;
    global $tou_form_error;
    global $tou_form_title;
    global $tou_form_text;

    // Others variables
    $user = getUser($_SESSION['id'], $this->ct_db);
    $tou_form_nickname = $user->getNickname();
    $tou_form_date = date('Y-m-d H:i:s');

    // Start error handler
    $tou_form_error = 0;
    $tou_form_finalize = 0;

    // Clean POST values
    foreach ($_POST as $key => $value)
        if (!is_scalar($value))
            exit('Error.');

    //Retrieve $_POST datas
    $tou_form_title = $this->ct_db->cleanentry($_POST['title'], TRUE);
    $tou_form_text = $this->ct_db->cleanentry($_POST['text'], TRUE);

    if (empty($tou_form_title) OR empty($tou_form_text))
        $tou_form_error = _('You need to write a title and a text for this document.');

    require($basedir.'/inc/classes/textview.php');    
    $textview = new TextView();
    $txt = $textview->verifyText($tou_form_text);
    if ($txt != $tou_form_text)
        $tou_form_error = _('You tried to use (X)HTML tags that are not allowed.');

    if (!$tou_form_error)
    {
        if (isset($_POST['previsualise']))
            $tou_form_previsualise = $tou_form_text;
        else
        {
            require($basedir.'/inc/classes/texts.php');    
            $texts = new Texts($this->ct_db);
            $texts->update('tou', $tou_form_title, $tou_form_text, $tou_form_nickname, $tou_form_date);

            $tou_form_finalize = sprintf(_('<b>%s</b> has been updated.'), $tou_form_title);
        }
    }
}
?>