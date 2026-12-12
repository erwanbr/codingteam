<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2014 Erwan Briand <erwan@codingteam.net>
//
//   This program is free software: you can redistribute it and/or modify it
//   under the terms of the GNU Affero General Public License as published by
//   the Free Software Foundation, version 3 only.
//
//   This program is distributed in the hope that it will be useful, but
//   WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY
//   or FITNESS FOR A PARTICULAR PURPOSE. See the GNU Affero General Public
//   License for more details.
//
//   You should have received a copy of the GNU Affero General Public License
//   along with this program. If not, see <http://www.gnu.org/licenses/>.

class View {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $form_allow_nl2br,
           $form_date,
           $form_error,
           $form_finalize,
           $form_nickname,
           $form_previsualise,
           $form_text,
           $form_title;

    private $ct_session, $ct_db, $page, $error, $langlist, $lang;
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

        // Meta tags
        $title = i18n('Terms of use - Users - Administration');
        $this->metatags = array('title'      => $title,
                                'javascript' => 'public/textview-func.js');

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator',
                          $this->ct_session, $this->error, $this->ct_db);
    }

    function treatForms()
    {
        $this->form_previsualise = FALSE;
        $this->form_finalize = FALSE;
        $this->form_error = FALSE;

        if (count($_POST))
        {
            // Texts are now written in Markdown
            require_once(CT_BASEDIR.'/inc/classes/textview.php');
            $this->form_allow_nl2br = Textview::FORMAT_MARKDOWN;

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
                $this->form_error = i18n('You need to write a title and a text'.
                                         ' for this document.');

            if (!$this->form_error)
            {
                if (isset($_POST['previsualise']))
                    $this->form_previsualise = $this->form_text;
                else
                {
                    $texts = getClass('texts', $this->ct_db);
                    $texts->update('tou', $this->form_title,
                                   $this->form_text, $this->form_allow_nl2br,
                                   $this->form_nickname, $this->form_date);
    
                    $this->form_finalize = i18n('<strong>%(title)s</strong> '.
                    'has been updated.', array('title' => $this->form_title));
                    deleteCacheVersion('/index/tou');
                }
            }
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'admin-tou.tpl';

        $textview = getClass('textview');
        $texts = getClass('texts', $this->ct_db);
        $txtval = $texts->get('tou');

        $construct['doc_name'] = i18n('Terms of use');
        $construct['doc_url'] = 'index/tou';
        $construct['doc_desc'] = i18n('The terms that each new member accepts when creating an account.');
        $construct['doc_date'] = (!empty($txtval['date'])) ? rtrim(i18nDate($txtval['date'], $this->lang, TRUE), '.') : '';
        $construct['doc_author'] = (!empty($txtval['author'])) ? htmlspecialchars($txtval['author']) : '';

        $construct['form_previsualise'] = $this->form_previsualise;
        $construct['form_finalize'] = $this->form_finalize;
        $construct['form_error'] = $this->form_error;

        if (!empty($this->form_previsualise))
            $construct['content'] = $textview->prepare($this->form_previsualise,
                                                       $this->form_allow_nl2br);

        if (!empty($this->form_title))
            $construct['form_title'] = htmlspecialchars($this->form_title);
        elseif (!empty($txtval['title']))
            $construct['form_title'] = $txtval['title'];
        else
            $construct['form_title'] = i18n('About');

        if (!empty($this->form_text))
            $value = htmlspecialchars($this->form_text);
        elseif (!empty($txtval['text']))
            $value = htmlspecialchars(Textview::forEdition($txtval['text'],
                                                           $txtval['allow_nl2br']));
        else
            $value = '';

        if (isset($this->form_allow_nl2br))
            $check = $this->form_allow_nl2br;
        elseif (isset($txtval['allow_nl2br']))
            $check = $txtval['allow_nl2br'];
        else
            $check = TRUE;

        $construct['textview'] = $textview->loadView($value, $check);

        return $construct;
    }
}
?>