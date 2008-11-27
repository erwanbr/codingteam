<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2008 CodingTeam (See AUTHORS and THANKS for details)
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

class View {
    private $session, $db, $page, $error, $langlist, $lang;
    public $metatags, $maincontent;
    
    function __construct($session, $db, $page, $error, $langlist, $lang)
    {
        // Variables
        $this->ct_session = $session;
        $this->ct_db = $db;
        $this->page = $page;
        $this->error = $error;
        $this->langlist = $langlist;
        $this->lang = $lang;
        
        $this->maincontent = '';

        // Meta tags
        $this->metatags = array('title'       => i18n('About - Index - Administration'),
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator', $this->ct_session, $this->error, $this->ct_db);
    }

    function treatForms()
    {
        if (count($_POST))
        {
            global $basedir;

            if (isset($_POST['allow_nl2br']))
                $this->form_allow_nl2br = TRUE;
            else
                $this->form_allow_nl2br = FALSE;

            // Others variables
            $user = getUser($_SESSION['id'], $this->ct_db);
            $this->form_nickname = $user->getNickname();
            $this->form_date = date('Y-m-d H:i:s');
    
            // Start error handler
            $this->form_error = 0;
            $this->form_finalize = 0;

            // Clean POST values
            foreach ($_POST as $key => $value)
                if (!is_scalar($value))
                    exit('Error.');

            //Retrieve $_POST datas
            $this->form_title = $this->ct_db->cleanentry($_POST['title'], TRUE);
            $this->form_text = $this->ct_db->cleanentry($_POST['text'], TRUE);

            if (empty($this->form_title) OR empty($this->form_text))
                $this->form_error = i18n('You need to write a title and a text for this document.');

            if (!$this->form_error)
            {
                if (isset($_POST['previsualise']))
                    $this->form_previsualise = $this->form_text;
                else
                {
                    $texts = getClass('texts', $this->ct_db);
                    $texts->update('about', $this->form_title, $this->form_text, $this->form_allow_nl2br, $this->form_nickname, $this->form_date);
    
                    $this->form_finalize = i18n('<strong>%(title)s</strong> has been updated.', array('title' => $this->form_title));
                    deleteCacheVersion('/index/about');
                }
            }
        }
    }

    function showPage()
    {
        global $basedir;

        $textview = getClass('textview');
        $texts = getClass('texts', $this->ct_db);

        $txtval = $texts->get('about');

        if (is_string($this->form_previsualise))
            $this->maincontent .= '<div style="margin: 5px;padding: 5px;" class="border_top border_bottom border_left border_right">'.
                                   $textview->prepare($this->form_previsualise, $this->form_allow_nl2br).'</div>';

        if (is_string($this->form_finalize))
            $this->maincontent .= '<div class="box info">'.$this->form_finalize.'</div>';

        if (is_string($this->form_error))
            $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';

    
        $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post" id="form">
        <p>
              <input type="hidden" name="adminmodule" value="index" />
              <input type="hidden" name="formid" value="about" />
      
              <strong>'.i18n('Document title:').'</strong><br />
              <input type="text" style="width:200px;" maxlength="255" name="title" value="';
        if (!empty($this->form_title))
            $this->maincontent .= htmlspecialchars($this->form_title);
        elseif (!empty($txtval['title']))
            $this->maincontent .= $txtval['title'];
        else
            $this->maincontent .= i18n('About');

        $this->maincontent .= '" /><br /><br />
        <strong>'.i18n('Content:').'</strong><br />';

        if (!empty($this->form_text))
            $value = htmlspecialchars($this->form_text);
        elseif (!empty($txtval['text']))
            $value = htmlspecialchars($txtval['text']);
        else
            $value = '';

        if (isset($this->form_allow_nl2br))
            $check = $this->form_allow_nl2br;
        elseif (isset($txtval['allow_nl2br']))
            $check = $txtval['allow_nl2br'];
        else
            $check = TRUE;

        $this->maincontent .= $textview->loadView($value, $check).
        '<br /><br />
        <input class="submit" style="width: 100px;" type="submit" name="previsualise" value="'.i18n('Preview').'" />
              <input class="submit" style="width: 100px;font-weight: bold;" type="submit" value="'.i18n('Set up').'" />
              </p>
              </form>';
            
        return $this->maincontent;
    }
}
?>