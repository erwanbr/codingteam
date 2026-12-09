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
    public $form_code,
           $form_error,
           $form_language,
           $form_nickname,
           $form_time,
           $form_title,
           $paste;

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
        $this->metatags = array('title' => i18n('Paste to the notepad'));

        // Paste class
        $this->paste = getClass('paste.paste', $this->ct_db);
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;
        $this->form_nickname = '';
        $this->form_time = '';
        $this->form_language = '';

        if (count($_POST) >= 4)
        {
            // Clean POST values
            foreach ($_POST as $key => $value)
                if (!is_scalar($value))
                    exit('Error.');

            // Time available
            if (isset($_POST['time']))
                if ($_POST['time'] == 0)
                    $this->form_time = 'd';
                elseif ($_POST['time'] == 1)
                    $this->form_time = 'm';
                else
                    $this->form_time = 'f';
             else
                exit('Error.');

            $this->form_title = $this->ct_db->cleanentry($_POST['title'], TRUE);
            $this->form_nickname = $this->ct_db->cleanentry($_POST['nickname'], TRUE);
            $this->form_language = $this->ct_db->cleanentry($_POST['language'], TRUE);
            $this->form_code = $this->ct_db->cleanentry($_POST['code'], FALSE);

            // Set username
            $registered_id = 0;
            $unregistered_nick = '';
            if ($this->ct_session->isLogged())
            {
                $registered_id = $_SESSION['id'];

                // Test
                if (empty($this->form_title) OR empty($this->form_code) OR
                    empty($this->form_language))
                    $this->form_error = i18n('You need to choose a title, a '.
                                             'language and you have to enter '.
                                             'the text to paste.');
            }
            else
            {
                // No special chars in the nickname
                if (!preg_match('/^[0-9A-Za-z_-]+$/D', $this->form_nickname))
                    $this->form_error = i18n('No special characters in '.
                                             'nickname (Authorized characters '.
                                             'are 0-9, A-Z and a-z).');
    
                $unregistered_nick = $this->form_nickname;
    
                // Captcha
                $captcha = $this->ct_db->cleanentry($_POST[$_SESSION['captcha']], TRUE);
                $captcha_ = $this->ct_db->cleanentry($_POST['captcha_'], TRUE);
        
                // Test
                if (empty($this->form_title) OR empty($this->form_nickname) OR
                    empty($this->form_code) OR empty($this->form_language))
                    $this->form_error = i18n('You need to choose a title, a '.
                                             'nickname, a language and you '.
                                             'have to enter the text to paste.');
    
                // Check captcha
                if (!preg_match('/^([0-9a-z]{40})$/D', $captcha_))
                    exit('Error.');
                if (sha1($captcha . $_SESSION['alea']) != $captcha_)
                    $this->form_error = i18n('Please verify the captcha.');

                // Filter
                if (spamfilter($this->form_code, $this->ct_db))
                    $this->form_error = i18n('<strong>Post refused!</strong>'.
                                        ' You are an anonymous user. If you '.
                                        'want to post content without any '.
                                        'restrictions, please register and '.
                                        'login.');
            }

            if (!$this->form_error)
            {
                // Colorize the code
                require(CT_BASEDIR.'/inc/data/language.php');
                if(!array_key_exists($this->form_language, $language))
                    exit('Error.');

                if (!empty($_POST['pid']))
                    $pid = $_POST['pid'];
                else
                    $pid = 0;
        
                // Insert in the database
                $id = $this->paste->addPaste(
                             array('pid' => $pid,
                                   'title' => $this->form_title,
                                   'registered_id' => $registered_id,
                                   'unregistered_nick' => $unregistered_nick,
                                   'language' => $this->form_language,
                                   'source' => $this->form_code,
                                   'time' => $this->form_time));

                deleteCacheVersion('/paste');
                
                if ($pid != 0)
                    deleteCacheVersion('/paste/show/'.$pid);

                Header('Location: '.CT_BASEURL.'paste/show/'.$id);
            }
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'new.tpl';

        $construct['captcha'] = generateCaptcha();
        $construct['form_error'] = $this->form_error;
        $construct['form_nickname'] = $this->form_nickname;
        $construct['form_time'] = $this->form_time;

        if (!empty($this->page[3]) AND preg_match('/^([0-9]+)$/D', $this->page[3]))
        {
            $object = $this->paste->load_by_id($this->page[3]);
            if ($object)
            {
                $pid_form_title = 'Re: '.htmlspecialchars($this->paste->getTitle());
                $pid_form_language = $this->paste->getLanguage();
                $pid_form_source = $this->paste->getSource();
            }
            elseif (isset($this->page[3]))
                $this->error->displayError((i18n('Error: paste not found.')), 0);
        }

        if (!empty($this->page[4]) AND preg_match('/^([0-9]+)$/D', $this->page[4]))
            $construct['pid'] = $this->page[4];
        elseif (!empty($this->page[3]) AND preg_match('/^([0-9]+)$/D', $this->page[3]))
            $construct['pid'] = $this->page[3];
        else
            $construct['pid'] = '';

        if (!empty($this->form_title))
            $construct['snippet_title'] = htmlspecialchars($this->form_title);
        elseif (!empty($pid_form_title))
            $construct['snippet_title'] = $pid_form_title;
        else
            $construct['snippet_title'] = '';

        $construct['snippet_language'] = array();
        require(CT_BASEDIR.'/inc/data/language.php');
        foreach ($language as $key => $value)
            if ($key == 'text' AND empty($this->form_language) AND empty($pid_form_language))
                array_push($construct['snippet_language'], array('key' => $key,
                                                                 'val' => $value,
                                                                 'sel' => TRUE));
            elseif ($this->form_language == $key)
                array_push($construct['snippet_language'], array('key' => $key,
                                                                 'val' => $value,
                                                                 'sel' => TRUE));
            elseif (isset($pid_form_language) && $pid_form_language == $key)
                array_push($construct['snippet_language'], array('key' => $key,
                                                                 'val' => $value,
                                                                 'sel' => TRUE));
            else
                array_push($construct['snippet_language'], array('key' => $key,
                                                                 'val' => $value,
                                                                 'sel' => FALSE));

        if (!empty($this->form_code))
            $construct['snippet_code'] = htmlspecialchars($this->form_code);
        elseif (!empty($pid_form_source))
            $construct['snippet_code'] = htmlspecialchars($pid_form_source);
        else
            $construct['snippet_code'] = '';

        $construct['is_logged'] = $this->ct_session->isLogged();

        if (!empty($this->page[3]) AND preg_match('/^([0-9]+)$/D', $this->page[3]))
            $construct['ask_time'] = FALSE;
        else
            $construct['ask_time'] = TRUE;

        return $construct;
    }
}
?>