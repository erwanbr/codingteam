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

class View {
    private $session, $db, $page, $error, $langlist, $lang;
    public $is_cachable, $metatags, $maincontent;
    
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
        
        // Cache activation
        $this->is_cachable = FALSE;

        // Meta tags
        $this->metatags = array('title'       => _('Terms of use - Users - Administration'),
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Only admins
        if ($session->isLogged())
        {
            $user = getUser($_SESSION['id'], $db);
            $level = $user->getLevel();

            if ($level == 'administrator')
                $this->authorized = $level;
            else
                $error->displayError('401 Unauthorized.', 0);
        }
        else
            $error->displayError('401 Unauthorized.', 0);
    }

    function treatForms()
    {
        if (count($_POST))
        {
            global $basedir;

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
                $this->form_error = _('You need to write a title and a text for this document.');

            require($basedir.'/inc/classes/textview.php');    
            $textview = new TextView();
            $txt = $textview->verifyText($this->form_text);
            if ($txt != $this->form_text)
                $this->form_error = _('You tried to use (X)HTML tags that are not allowed.');

            if (!$this->form_error)
            {
                if (isset($_POST['previsualise']))
                    $this->form_previsualise = $this->form_text;
                else
                {
                    require($basedir.'/inc/classes/texts.php');    
                    $texts = new Texts($this->ct_db);
                    $texts->update('tou', $this->form_title, $this->form_text, $this->form_nickname, $this->form_date);
    
                    $this->form_finalize = sprintf(_('<strong>%s</strong> has been updated.'), $this->form_title);
                }
            }
        }
    }

    function showPage()
    {
        global $basedir;

        require_once($basedir.'/inc/classes/textview.php');    
        $textview = new TextView();

        require_once($basedir.'/inc/classes/texts.php');    
        $texts = new Texts($this->ct_db);

        $txtval = $texts->get('tou');

        if (is_string($this->form_previsualise))
            $txt = $textview->verifyText($this->form_previsualise);
            if ($txt == $this->form_previsualise and !empty($txt))
                $this->maincontent .= '<div style="margin: 5px;padding: 5px;border: 1px #8e8e8e solid;">'.$textview->colorizeCode($txt).'</div>';

        if (is_string($this->form_finalize))
            $this->maincontent .= '<div class="box info">'.$this->form_finalize.'</div>';

        if (is_string($this->form_error))
            $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';


        $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post" id="form">
              <input type="hidden" name="adminmodule" value="users" />
              <input type="hidden" name="formid" value="tou" />
              
              <strong>'._('Document title:').'</strong><br />
              <input type="text" style="width:200px;" maxlength="255" name="title" value="';
        if (!empty($this->form_title))
            $this->maincontent .= htmlspecialchars($this->form_title);
        elseif (!empty($txtval['title']))
            $this->maincontent .= $txtval['title'];
        else
            $this->maincontent .= _('Terms of Use');

        $this->maincontent .= '" /><br /><br />
        <strong>'._('Content:').'</strong><br />';

        if (!empty($this->form_text))
            $value = htmlspecialchars($this->form_text);
        elseif (!empty($txtval['text']))
            $value = htmlspecialchars($txtval['text']);
        else
            $value = '';
        
        $this->maincontent .= $textview->loadView($value).
        '<br /><br />
        <input class="submit" style="width: 100px;" type="submit" name="previsualise" value="'._('Previsualise').'" />
              <input class="submit" style="width: 100px;font-weight: bold;" type="submit" value="'._('Set up').'" />
              </p>
              </form>';

        return $this->maincontent;
    }
}
?>