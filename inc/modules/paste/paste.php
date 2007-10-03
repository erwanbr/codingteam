<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 CodingTeam Team (See AUTHORS and THANKS for details)
#
#    This program is free software: you can redistribute it and/or modify
#    it under the terms of the GNU General Public License as published by
#    the Free Software Foundation, either version 3 of the License, or
#    (at your option) any later version.
#
#    This program is distributed in the hope that it will be useful,
#    but WITHOUT ANY WARRANTY; without even the implied warranty of
#    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
#    GNU General Public License for more details.
#
#    You should have received a copy of the GNU General Public License
#    along with this program.  If not, see <http://www.gnu.org/licenses/>.
#
# ***** END LICENSE BLOCK *****

class Module {
    private $mod_config, $ct_session, $ct_db, $page;
    public $title, $meta, $menu;

    function __construct($ct_session, $ct_db, $page)
    {
        require('config.php');
        $this->mod_config = new Config($page);
        $this->tag = $this->mod_config->tag;
        $this->lang = $this->mod_config->lang;
        $this->ct_session = $ct_session;
        $this->ct_db = $ct_db;
        $this->page = $page;
    }

    function treatForms()
    {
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
            if ($this->ct_session->isLogged())
                $nick = $_SESSION['nickname'];
            else
            {
                $nick = $paste_form_nickname;

                // Captcha
                $captcha = $this->ct_db->cleanentry($_POST['captcha'], TRUE);
                $captcha_ = $this->ct_db->cleanentry($_POST['captcha_'], TRUE);

                // Test
                if (empty($paste_form_title) OR empty($paste_form_nickname)
                        OR empty($paste_form_code) OR empty($paste_form_language))
                    $paste_form_error = _('You need to choose a title, a nickname,
                                            a language and you have to enter the text to paste.');

                // Check captcha
                if (!ereg("^([0-9a-z]{40})$" , $captcha_))
                    exit('Spam');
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
                                                                'nickname' => $nick,
                                                                'language' => $paste_form_language,
                                                                'source' => $paste_form_code,
                                                                'code' => $code_colorized,
                                                                'time' => $paste_form_time,
                                                                'date' => date('Y-m-d H:i:s'),
                                                                ));

                global $baseurl;
                Header('Location: '.$baseurl.$this->lang.'/paste/show/'.$insert);
             }
        }
    }

    function getPageData()
    {
        if ($this->mod_config->data)
        {
            require($this->mod_config->data);
            $data = new Data($this->mod_config->tag, $this->ct_db);
            $this->title = $data->title;
            $this->meta = $data->meta;
        }
        else
            exit(_('Error: requested data could not be found.'));
    }

    function getPageMenu()
    {
        if ($this->mod_config->menu)
            require($this->mod_config->menu);
    }

    function getPageContent()
    {
        if ($this->mod_config->content)
            require($this->mod_config->content);
        else
            echo(_('Error: requested main view could not be found.'));
    }
}
?>