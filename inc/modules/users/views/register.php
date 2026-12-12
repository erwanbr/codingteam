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
    public $config,
           $form_avatar,
           $form_error,
           $form_jabberid,
           $form_lang,
           $form_mail,
           $form_name,
           $form_nickname,
           $form_notifs,
           $form_password1,
           $form_password2,
           $form_step,
           $form_surname,
           $form_website,
           $method,
           $user;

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
        if ($this->ct_session->isLogged() && isset($this->page[3]))
        {
            $this->metatags = array('title' => i18n('Edit an account'),
                                    'javascript' => 'public/forms.js');
            $this->form_step = 1;

            // Test if the user exists
            $this->user = getUser($this->page[3], $this->ct_db, 'nickname');
            if (!$this->user)
                $this->error->displayError(i18n('No user was found!'), 0);

            // Exit if not admin or not username
            if ($_SESSION['id'] != $this->user->getId() &&
                !is_level($_SESSION['id'], 'administrator', $this->ct_db))
                {
                    $notaccount = i18n('This is not your account!');
                    $this->error->displayError($notaccount, 0);
                }

            // Exit if the user account is dead
            if ($this->user->getLevel() == 'deleted')
            {
                $deleted = i18n('This account has been deleted.');
                $this->error->displayError($deleted, 0);
            }

            $this->method = 'edit';
        }
        elseif (!$this->ct_session->isLogged())
        {
            $this->metatags = array('title' => i18n('Register an account'),
                                    'javascript' => 'public/forms.js');
            $this->method = 'add';
        }
        else
            exit('Error.');

        $this->config = getClass('config', $this->ct_db);

        if (!$this->config->get('users', 'allow-registration') &&
            $this->method == 'add')
            $this->error->displayError(i18n('User registration has been '.
                                            'temporarily disabled.'), 0);
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;

        if ($this->method == 'add')
            $this->form_step = 0;

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if (count($_POST) == 2 && isset($_POST['captcha_']))
        {
            $this->form_step = 0;

            $captcha = $this->ct_db->cleanentry($_POST[$_SESSION['captcha']], TRUE);
            $captcha_ = $this->ct_db->cleanentry($_POST['captcha_'], TRUE);
                
            if (!empty($_POST['tou']))
                exit('Error.');

            // Check captcha
            if (!preg_match('/^([0-9a-z]{40})$/D', $captcha_))
                exit('Error.');
            if (sha1($captcha . $_SESSION['alea']) != $captcha_)
                $this->form_error = i18n('Please verify the captcha.');

            if (!$this->form_error)
                $this->form_step = 1;
        }
        elseif (count($_POST) >= 7)
        {
            $this->form_step = 1;        

            if ($this->method == 'add')
            {
                $this->form_nickname = $this->ct_db->cleanentry($_POST['nickname'], TRUE);
                $this->form_password1 = $this->ct_db->cleanentry($_POST['password1'], TRUE);
                $this->form_password2 = $this->ct_db->cleanentry($_POST['password2'], TRUE);
            }

            $this->form_jabberid = $this->ct_db->cleanentry($_POST['jabberid'], TRUE);
            $this->form_mail = $this->ct_db->cleanentry($_POST['mail'], TRUE);
            $this->form_website = $this->ct_db->cleanentry($_POST['website'], TRUE);
            $this->form_name = $this->ct_db->cleanentry($_POST['name'], TRUE);
            $this->form_surname = $this->ct_db->cleanentry($_POST['surname'], TRUE);
            $this->form_lang = $this->ct_db->cleanentry($_POST['lang'], TRUE);

            // Check if lang prefs is correct
            if (!in_array($this->form_lang, $this->langlist))
                exit('Error.');

            // Routines dedicated to the registration
            if ($this->method == 'add')
            {
                // No special chars in the nickname
                if (!preg_match('/^[0-9A-Za-z_-]+$/D', $this->form_nickname))
                    $this->form_error = i18n('No special characters in '.
                    'nickname (Authorized characters are 0-9, A-Z and a-z, '.
                    '- and _).');

                // Check password
                if ($this->form_password1 != $this->form_password2)
                    $this->form_error = i18n('Please confirm your password.');

                // Test
                if (empty($this->form_nickname) || empty($this->form_mail) ||
                    empty($this->form_name) || empty($this->form_surname))
                    $this->form_error = i18n('Nickname, mail, name and surname'.
                    ' fields are required to proceed the account creation.');

                // Another test :)
                if (empty($this->form_password1) || empty($this->form_password2))
                    $this->form_error = i18n('Please enter a password.');

                // Check if there are already an user
                $user = getUser($this->form_nickname, $this->ct_db, 'nickname');
                if ($user)
                    $this->form_error = i18n('This nickname is owned by someone else.');
    
                $user = getUser($this->form_mail, $this->ct_db, 'email');
                if ($user)
                    $this->form_error = i18n('This email is owned by someone else.');

                if (!empty($this->form_jabberid) && CT_AUTHENTIFICATION_METHOD == 'xmpp')
                {
                    $user = getUser($this->form_jabberid, $this->ct_db, 'jid');
                    if ($user)
                        $this->form_error = i18n('This Jabber ID is owned by someone else.');
                }
                elseif (CT_AUTHENTIFICATION_METHOD == 'xmpp')
                    $this->form_error = i18n('You need to enter a Jabber ID.');

                 // Generate an unique ID for the new user
                 $hash = generateUniqueID();
                 while(getUser($hash, $this->ct_db, 'keyid'))
                     $hash = generateUniqueID();

                // Generate Apache password for SVN repositories
                $escn = escapeshellarg($this->form_nickname);
                $escp = escapeshellarg($this->form_password1);
                exec(escapeshellcmd('htpasswd -nbm '.$escn.' '.$escp), $output);
                $line = explode(':', $output[0]);
            }
            else
                $this->form_nickname = $this->user->getNickname();

            // Website URL
            if (!empty($this->form_website) && !preg_match('/^(https?:\/\/).*$/', $this->form_website))
                $this->form_error = i18n('Website address should start with http:// or https://.');

            // Notifications
            $this->form_notifs = $this->ct_db->cleanentry($_POST['notifs'], TRUE);
            if(!in_array($this->form_notifs, array('mail', 'xmpp', 'no')))
                exit('Error.');

            // Avatars
            if (!in_array($_POST['avatar'], array('jabber', 'upload',
                                                  'no', 'nochange')))
                exit('Error.');
            if ($this->method == 'add' && $_POST['avatar'] == 'nochange')
                exit('Error');

            switch ($_POST['avatar'])
            {
                case 'jabber':
                    if (empty($this->form_jabberid))
                        $this->form_error = i18n('You should set up a Jabber ID for your avatar.');
                    else
                        $this->form_avatar = '!jabber!';
                    break;

                case 'no':
                    $this->form_avatar = '!no!';
                    break;

                case 'nochange':
                    $this->form_avatar = '!nochange!';
                    break;

                default:
                    if (!$this->form_error)
                    {
                        $content_dir = CT_BASEDIR.'/public/upload/avatars/';
                        $tmp_file = $_FILES['userfile']['tmp_name'];

                        if(!is_uploaded_file($tmp_file))
                            $this->form_error = i18n('File not found.');

                        if(!is_safe_upload_name($_FILES['userfile']['name']))
                            exit('Error: Unidentified error occurred.');
    
                        $type_file = $_FILES['userfile']['type'];

                        if(!strstr($type_file, 'jpg') &&
                           !strstr($type_file, 'jpeg') &&
                           !strstr($type_file, 'bmp') &&
                           !strstr($type_file, 'gif') &&
                           !strstr($type_file, 'png'))
                            $this->form_error = i18n('Filetype not acceptable.');

                        $filename = $this->form_nickname;

                        if (file_exists($content_dir.$filename))
                            unlink($content_dir.$filename);

                        if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                            $this->form_error = i18n('Error when trying to upload file.');
                            
                        $this->form_avatar = $filename;
                    }
                    break;
            }

            if (!$this->form_error && $this->method == 'add')
            {
                $user = getClass('users.user', $this->ct_db);
                $numb = $user->getUsersNumber();
                if ($numb == 0)
                    $level = 'administrator';
                else
                    $level = 'member';    

                if ($user->addUser($this->form_nickname, $this->form_password1,
                                   $line[1], $this->form_surname,
                                   $this->form_name, $this->form_mail,
                                   $this->form_jabberid, $this->form_website,
                                   $this->form_avatar, $level, $hash,
                                   $this->form_lang, $this->form_notifs))
                {
                    if (CT_AUTHENTIFICATION_METHOD == 'sql')
                        // Log in with nickname/password
                        $this->ct_session->login($this->form_nickname,
                                                 $this->form_password1, 0);
                    elseif (CT_AUTHENTIFICATION_METHOD == 'xmpp')
                        // Log in with XMPP
                        $this->ct_session->login($this->form_jabberid, 0);

                    Header('Location: '.CT_BASEURL.'index');
                }
            }
            elseif (!$this->form_error && $this->method == 'edit')
            {
                $this->user->setName($this->form_name);
                $this->user->setSurname($this->form_surname);
                $this->user->setEmail($this->form_mail);
                $this->user->setJid($this->form_jabberid);
                $this->user->setUrl($this->form_website);
                $this->user->setLang($this->form_lang);
                $this->user->setNotifs($this->form_notifs);

                if ($this->form_avatar != '!nochange!')
                    $this->user->setAvatar($this->form_avatar);

                deleteCacheVersion('/users/show/'.$this->form_nickname);

                Header('Location: '.CT_BASEURL.'users/show/'.$this->form_nickname);
            }
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'register.tpl';

        $construct['captcha'] = generateCaptcha();
        $construct['form_error'] = $this->form_error;
        $construct['form_step'] = $this->form_step;

        $construct['method'] = $this->method;

        if ($this->form_step == 0)
        {
            $construct['terms'] = getStaticPage($this->ct_db, 'tou');
            if ($construct['terms'])
                $construct['terms_d'] = i18nDate($construct['terms']['date'],
                                                 $this->lang);
            else
                $construct['terms_d'] = '';
        }

        $construct['omnij'] = $this->config->get('jabber', 'omnipresence-jid');
        $construct['allow_xmpp_notifs'] = $this->config->get('jabber', 'allow-notifications');

        // Account
        if (!empty($this->form_nickname))
            $construct['form_nickname'] = htmlspecialchars($this->form_nickname);
        elseif ($this->method == 'edit')
            $construct['form_nickname'] = htmlspecialchars($this->user->getNickname());
        else
            $construct['form_nickname'] = '';

        if (!empty($this->form_jabberid))
            $construct['form_jabberid'] = htmlspecialchars($this->form_jabberid);
        elseif ($this->method == 'edit')
            $construct['form_jabberid'] = htmlspecialchars($this->user->getJid());
        else
            $construct['form_jabberid'] = '';

        // Personnal
        if (!empty($this->form_name))
            $construct['form_name'] = htmlspecialchars($this->form_name);
        elseif ($this->method == 'edit')
            $construct['form_name'] = htmlspecialchars($this->user->getName());
        else
            $construct['form_name'] = '';

        if (!empty($this->form_surname))
            $construct['form_surname'] = htmlspecialchars($this->form_surname);
        elseif ($this->method == 'edit')
            $construct['form_surname'] = htmlspecialchars($this->user->getSurname());
        else
            $construct['form_surname'] = '';

        require(CT_BASEDIR.'/inc/data/i18n.php');
        $construct['i18n'] = $i18n;
        if (!empty($this->form_lang))
            $construct['form_lang'] = $this->form_lang;
        elseif ($this->method == 'edit')
            $construct['form_lang'] = htmlspecialchars($this->user->getLang());
        else
            $construct['form_lang'] = mb_substr($this->lang, 0, 2);

        // Contact
        if (!empty($this->form_mail))
            $construct['form_mail'] = htmlspecialchars($this->form_mail);
        elseif ($this->method == 'edit')
            $construct['form_mail'] = htmlspecialchars($this->user->getEmail());
        else
            $construct['form_mail'] = '';

        if (!empty($this->form_website))
            $construct['form_website'] = htmlspecialchars($this->form_website);
        elseif ($this->method == 'edit')
            $construct['form_website'] = htmlspecialchars($this->user->getUrl());
        else
            $construct['form_website'] = '';

        if (!empty($this->form_notifs))
            $construct['form_notifs'] = $this->form_notifs;
        elseif ($this->method == 'edit')
            $construct['form_notifs'] = $this->user->getNotifs();
        else
            $construct['form_notifs'] = 'mail';

        $construct['avatar_none'] = 'public/images/icons/user-avatar_128.png';
        $construct['form_avatar'] = in_array($_POST['avatar'] ?? '', array('jabber', 'upload', 'no', 'nochange')) ? $_POST['avatar'] : '';
        $construct['xmpp_auth'] = (CT_AUTHENTIFICATION_METHOD == 'xmpp');

        // Avatar
        if ($this->method == 'edit')
        {
            $config = getClass('config', $this->ct_db);
            $baseavatar = 'public/images/icons/user-avatar_128.png';
            $omnipresence_url = $config->get('jabber', 'omnipresence-url');

            $avatar = $this->user->getAvatar();
            $nickname = $this->user->getNickname();
            $jabberid = $this->user->getJid();
            $file = 'public/upload/avatars/'.$nickname;

            if ($avatar == '!jabber!')
                $logourl = $omnipresence_url.'avatar.php?hash='.md5($jabberid).
                           '&amp;default='.CT_BASEURL.$baseavatar;
            elseif ($avatar == '!no!')
                $logourl = $baseavatar;
            elseif ($avatar == '!deleted!')
                $logourl = $deleavatar;
            elseif (is_file(CT_BASEDIR.'/'.$file))
                $logourl = 'users/avatar/'.$nickname;
            else
                $logourl = $baseavatar;

            $construct['form_preview_avatar'] = $logourl;
        }

        return $construct;
    }
}
?>