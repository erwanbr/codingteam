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

// Variables that are needed in new.php
global $paste_form_time;
global $paste_form_title;
global $paste_form_nickname;
global $paste_form_language;
global $paste_form_code;
global $paste_form_error;

if (count($_POST))
{
    // Start error handler
    $paste_form_error = 0;        

    // Clean POST values
    foreach ($_POST as $key => $value)
        if (!is_scalar($value))
            exit('Error.');

    // Time available
    if (isset($_POST['time']))
        if ($_POST['time'] == 0)
            $paste_form_time = 'd';
        elseif ($_POST['time'] == 1)
            $paste_form_time = 'm';
        else
            $paste_form_time = 'f';
     else
        exit('Error.');

    $paste_form_title = $this->ct_db->cleanentry($_POST['title'], TRUE);
    $paste_form_nickname = $this->ct_db->cleanentry($_POST['nickname'], TRUE);
    $paste_form_language = $this->ct_db->cleanentry($_POST['language'], TRUE);
    $paste_form_code = $this->ct_db->cleanentry($_POST['code'], FALSE);

    // Set username
    $registered_id = 0;
    $unregistered_nick = '';
    if ($this->ct_session->isLogged())
    {
        $registered_id = $_SESSION['id'];

        // Test
        if (empty($paste_form_title) OR empty($paste_form_code) OR empty($paste_form_language))
            $paste_form_error = _('You need to choose a title, a language and you have to enter the text to paste.');
    }
    else
    {
        // No special chars in the nickname
        if (!ereg("^[0-9A-Za-z]+$", $paste_form_nickname))
            $paste_form_error = _('No special characters in nickname (Authorized characters are 0-9, A-Z and a-z).');

        $unregistered_nick = $paste_form_nickname;

        // Captcha
        $captcha = $this->ct_db->cleanentry($_POST['captcha'], TRUE);
        $captcha_ = $this->ct_db->cleanentry($_POST['captcha_'], TRUE);

        // Test
        if (empty($paste_form_title) OR empty($paste_form_nickname) OR empty($paste_form_code) OR empty($paste_form_language))
            $paste_form_error = _('You need to choose a title, a nickname, a language and you have to enter the text to paste.');

        // Check captcha
        if (!ereg("^([0-9a-z]{40})$" , $captcha_))
            exit('Error.');
        if (sha1($captcha + $_SESSION['alea']) != $captcha_)
            $paste_form_error = _('Please verify the captcha.');
    }

    if (!$paste_form_error)
    {
        // Colorize the code
        require($basedir.'/inc/data/language.array.php');
        if(array_key_exists($paste_form_language, $language))
        {
            require($basedir.'/inc/libs/geshi.php');
            if (file_exists($basedir.'/inc/libs/geshi/'.$paste_form_language.'.php'))
            {
                $geshi = new GeSHi($paste_form_code, $paste_form_language);
                $geshi->enable_line_numbers(GESHI_FANCY_LINE_NUMBERS, 2);
                $geshi->set_line_style('background: #fcfcfc;', 'background: #f0f0f0;');
                $geshi->set_tab_width(4);
                $code_colorized = $geshi->parse_code();
            }
            else
                exit('Error.');
        }
        else
            exit('Error.');
                    
        if (!empty($_POST['pid']))
            $pid = $_POST['pid'];
        else
            $pid = 0;

        // Insert in the database
        $insert = $this->ct_db->insert('notepad', array('pid' => $pid,
                                                        'title' => $paste_form_title,
                                                        'registered_id' => $registered_id,
                                                        'unregistered_nick' => $unregistered_nick,
                                                        'author_ip' => $_SESSION['ip'],
                                                        'language' => $paste_form_language,
                                                        'source' => $paste_form_code,
                                                        'code' => $code_colorized,
                                                        'time' => $paste_form_time,
                                                        'date' => date('Y-m-d H:i:s')
                                                        ));

        global $baseurl;
        Header('Location: '.$baseurl.$this->lang.'/paste/show/'.$insert);
    }
}
?>