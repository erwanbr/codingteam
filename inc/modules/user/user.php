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
        // Variables that are needed in forms
        global $register_form_error;
        global $register_form_step;
        global $register_form_nickname;
        global $register_form_mail;
        global $register_form_jabberid;
        global $register_form_website;
        global $register_form_name;
        global $register_form_surname;
        global $register_form_signature;

        // Start error handler
        $register_form_error = 0;

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if (count($_POST) == 2)
        {
            $register_form_step = 0;
                    
            $captcha = $this->ct_db->cleanentry($_POST['captcha'], TRUE);
            $captcha_ = $this->ct_db->cleanentry($_POST['captcha_'], TRUE);
            
            if (!empty($_POST['tou']))
                exit('Error.');

            // Check captcha
            if (!ereg("^([0-9a-z]{40})$" , $captcha_))
                exit('Error.');
            if (sha1($captcha + $_SESSION['alea']) != $captcha_)
                $register_form_error = _('Please verify the captcha.');
                
            if (!$register_form_error)
                $register_form_step = 1;
        }
        elseif (count($_POST) == 10)
        {
            $register_form_step = 1;        
        
            $register_form_nickname = $this->ct_db->cleanentry($_POST['nickname'], TRUE);
            $register_form_password1 = $this->ct_db->cleanentry($_POST['password1'], TRUE);
            $register_form_password2 = $this->ct_db->cleanentry($_POST['password2'], TRUE);
            $register_form_mail = $this->ct_db->cleanentry($_POST['mail'], TRUE);
            $register_form_jabberid = $this->ct_db->cleanentry($_POST['jabberid'], TRUE);
            $register_form_website = $this->ct_db->cleanentry($_POST['website'], TRUE);
            $register_form_name = $this->ct_db->cleanentry($_POST['name'], TRUE);
            $register_form_surname = $this->ct_db->cleanentry($_POST['surname'], TRUE);
            $register_form_signature = $this->ct_db->cleanentry($_POST['signature'], FALSE);

            // Check if there are already an user
            $req = $this->ct_db->select('user', array('nickname' => $register_form_nickname), 'nickname');
            if (count($req))
                $register_form_error = _('This nickname is owned by someone else.');

            // No special chars in the nickname
            if (!ereg("^[0-9A-Za-z]+$", $register_form_nickname))
                $register_form_error = _('No special characters in nickname (Authorized characters are 0-9, A-Z and a-z).');

            // Check password
            if ($register_form_password1 != $register_form_password2)
                $register_form_error = _('Please confirm your password.');

            // Test
            if (empty($register_form_nickname) OR empty($register_form_password1) OR empty($register_form_password2)
                 OR empty($register_form_mail) OR empty($register_form_name) OR empty($register_form_surname))
                $register_form_error = _('Nickname, passwords, mail, name and surname fields are required to proceed the account creation.');

            // Avatars
            if (!in_array($_POST['avatar'], array('jabber', 'upload', 'no')))
                exit('Error.');

            switch ($_POST['avatar'])
            {
            case 'jabber':
                if (empty($register_form_jabberid))
                    $register_form_error = _('You should set up a Jabber ID for your avatar.');
                else
                    $register_form_avatar = 'jabber';
                break;

            case 'no':
                $register_form_avatar = 'no';
                break;

            default:
                global $basedir;
                $content_dir = $basedir.'/public/upload/avatars/';
                $tmp_file = $_FILES['userfile']['tmp_name'];

                if(!is_uploaded_file($tmp_file))
                    $register_form_error = _('File not found.');

                if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['userfile']['name']))
                    exit('Error: Unidentified error occurred.');

                $type_file = $_FILES['userfile']['type'];

                if(!strstr($type_file, 'jpg') && !strstr($type_file, 'jpeg') && !strstr($type_file, 'bmp') && !strstr($type_file, 'gif') && !strstr($type_file, 'png'))
                    $register_form_error = _('Filetype not acceptable.');

                $hash = substr(md5(md5($_FILES['userfile']['name']).mt_rand()), 0, 6);
                $end_filename = '-'.$_FILES['userfile']['name'];

                while(file_exists($content_dir.$hash.$end_filename))
                    $hash = substr(md5(md5($hash).mt_rand()), 0, 6);

                if(!move_uploaded_file($tmp_file, $content_dir.$hash.$end_filename))
                    $register_form_error = _('Error when trying to upload file.');
                    
                $register_form_avatar = $content_dir.$hash.$end_filename;
                break;
            }

            // Generate an unique ID for the new user
            $hash = generateUniqueID();
            while(count($this->ct_db->select('user', array('keyid' => $hash), 'keyid')))
                $hash = generateUniqueID();

            if (!$register_form_error)
            {
                // Add this account to the database
                $insert = $this->ct_db->insert('user', array('nickname' => $register_form_nickname,
                                                             'password' => sha1($register_form_password1),
                                                             'surname' => $register_form_surname,
                                                             'name' => $register_form_name,
                                                             'date' => date('Y-m-d H:i:s'),
                                                             'email' => $register_form_mail,
                                                             'jid' => $register_form_jabberid,
                                                             'avatar' => $register_form_avatar,
                                                             'signature' => $register_form_signature,
                                                             'level' => 'member',
                                                             'keyid' => $hash
                                                              ));
                
                // Log in and redirect
                $this->ct_session->login($register_form_nickname, $register_form_password1, 0);
                global $baseurl;
                Header('Location: '.$baseurl.$this->lang.'/index');
            }
        }
    }

    function getPageData()
    {
        if ($this->mod_config->data)
        {
            require($this->mod_config->data);
            $data = new Data($this->mod_config->tag, $this->ct_session);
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