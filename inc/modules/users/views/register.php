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
        $this->metatags = array('title'       => i18n('Register an account'),
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Exit if logged
        if ($this->ct_session->isLogged())
            $this->error->displayError(i18n('You cannot register a new account as a registered user.'), 0);

        $this->config = getClass('config', $this->ct_db);

        if (!$this->config->get('users', 'allow-registration'))
            $this->error->displayError(i18n('Users registration has been temporarily disabled.'), 0);
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if (count($_POST) == 2)
        {
            $this->form_step = 0;
                        
            $captcha = $this->ct_db->cleanentry($_POST[$_SESSION['captcha']], TRUE);
            $captcha_ = $this->ct_db->cleanentry($_POST['captcha_'], TRUE);
                
            if (!empty($_POST['tou']))
                exit('Error.');

            // Check captcha
            if (!ereg("^([0-9a-z]{40})$" , $captcha_))
                exit('Error.');
            if (sha1($captcha + $_SESSION['alea']) != $captcha_)
                $this->form_error = i18n('Please verify the captcha.');

            if (!$this->form_error)
                $this->form_step = 1;
        }
        elseif (count($_POST) == 11)
        {
            $this->form_step = 1;        
            
            $this->form_nickname = $this->ct_db->cleanentry($_POST['nickname'], TRUE);
            $this->form_password1 = $this->ct_db->cleanentry($_POST['password1'], TRUE);
            $this->form_password2 = $this->ct_db->cleanentry($_POST['password2'], TRUE);
            $this->form_mail = $this->ct_db->cleanentry($_POST['mail'], TRUE);
            $this->form_jabberid = $this->ct_db->cleanentry($_POST['jabberid'], TRUE);
            $this->form_website = $this->ct_db->cleanentry($_POST['website'], TRUE);
            $this->form_name = $this->ct_db->cleanentry($_POST['name'], TRUE);
            $this->form_surname = $this->ct_db->cleanentry($_POST['surname'], TRUE);
            $this->form_lang = $this->ct_db->cleanentry($_POST['lang'], TRUE);
            $this->form_notif = $this->ct_db->cleanentry($_POST['notif'], TRUE);

            // Check if notif is correct
            if (!in_array($this->form_notif, array('jabber', 'mail', 'none')))
                exit('Error.');

            // Check if lang prefs is correct
            if (!in_array($this->form_lang, $this->langlist))
                exit('Error.');

            // No special chars in the nickname
            if (!ereg("^[0-9A-Za-z_-]+$", $this->form_nickname))
                $this->form_error = i18n('No special characters in nickname (Authorized characters are 0-9, A-Z and a-z, - and _).');

            // Check password
            if ($this->form_password1 != $this->form_password2)
                $this->form_error = i18n('Please confirm your password.');

            // Test
            if (empty($this->form_nickname) OR empty($this->form_password1) OR empty($this->form_password2)
                OR empty($this->form_mail) OR empty($this->form_name) OR empty($this->form_surname))
                    $this->form_error = i18n('Nickname, passwords, mail, name and surname fields are required to proceed the account creation.');
    
            // Check if there are already an user
            $user = getUser($this->form_nickname, $this->ct_db, 'nickname');
            if ($user)
                $this->form_error = i18n('This nickname is owned by someone else.');
    
            $user = getUser($this->form_mail, $this->ct_db, 'email');
            if ($user)
                $this->form_error = i18n('This email is owned by someone else.');
        
            // Avatars
            if (!in_array($_POST['avatar'], array('jabber', 'upload', 'no')))
                exit('Error.');
    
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
        
                default:
                    global $basedir;
                    $content_dir = $basedir.'/public/upload/avatars/';
                    $tmp_file = $_FILES['userfile']['tmp_name'];

                    if(!is_uploaded_file($tmp_file))
                        $this->form_error = i18n('File not found.');

                    if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['userfile']['name']))
                        exit('Error: Unidentified error occurred.');
    
                    $type_file = $_FILES['userfile']['type'];

                    if(!strstr($type_file, 'jpg') && !strstr($type_file, 'jpeg') && !strstr($type_file, 'bmp') && !strstr($type_file, 'gif') && !strstr($type_file, 'png'))
                        $this->form_error = i18n('Filetype not acceptable.');

                    $filename = $this->form_nickname;

                    if (file_exists($content_dir.$filename))
                        unlink($content_dir.$filename);

                    if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                        $this->form_error = i18n('Error when trying to upload file.');
                            
                    $this->form_avatar = $filename;
                    break;
            }

             // Generate an unique ID for the new user
             $hash = generateUniqueID();
             while(getUser($hash, $this->ct_db, 'keyid'))
                 $hash = generateUniqueID();

            if (!$this->form_error)
            {
                $user = getClass('user', $this->ct_db);
                $numb = $user->getUsersNumber();
                if ($numb == 0)
                    $level = 'administrator';
                else
                    $level = 'member';    

                if ($user->addUser($this->form_nickname, $this->form_password1, $this->form_surname, $this->form_name,
                $this->form_mail, $this->form_jabberid, $this->form_website, $this->form_avatar, $level, $hash,
                $this->form_lang))
                {
                    // Send mail
                    $text = i18n('Welcome on CodingTeam, %(nick)s!'."\n".'Remember your password is `%(pass)s`.',
                                 array('nick' => $this->form_nickname, 'pass' => $this->form_password1));
                    $mail = sendmail(i18n('CodingTeam registration'), $text, $this->form_mail, $this->ct_db);
        
                    // Log in and redirect
                    $this->ct_session->login($this->form_nickname, $this->form_password1, 0);
                    global $baseurl;
                    Header('Location: '.$baseurl.'index');
                }
            }
        }
    }

    function showPage()
    {
        global $basedir;
        $captcha = generateCaptcha();

        if (is_string($this->form_error))
            $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';


        $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post" enctype="multipart/form-data">';

        if ($this->form_step == 0)
        {
            $this->maincontent .= '<p><strong>'.i18n('Captcha security:').'</strong><br />'.
                i18n('In order to check you are not a robot, please answer to that simple question:').'<br /></p>
                <div class="justify" style="width: 180px;"><p>'.$captcha[0].' + '.$captcha[1].'&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;<input type="text" style="width:40px;" maxlength="255" name="'.$_SESSION['captcha'].'" value="" />
                <input type="text" name="captcha_" value="'.$captcha[2].'" class="captcha" /></p></div>';
    
            $page = getStaticPage($this->ct_db, 'tou');
    
            if ($page)
                $this->maincontent .= '<p><br /><br /><strong>'.$page['title'].'</strong></p>
                      <div class="evidence">
                        '.$page['text'].'
                      <br /><br /><span style="font-style: italic;">'.i18n('Last modification:').' '.i18nDate($page['date'], $this->lang).'</span>
                      </div>
                      <p style="font-weight: bold;">'.i18n('» I have read and I accept this Term of use.').'</p>';
        }
        elseif ($this->form_step == 1)
        {
            $omnipresence_jid = $this->config->get('jabber', 'omnipresence-jid');
            $this->maincontent .= '<div style="margin-left: 700px;position: absolute;height: 160px;"><h3>'.i18n('Avatar').'</h3><p>
                <label><input type="radio" name="avatar" value="jabber" checked="checked" /><strong>&nbsp;'.('Avatar of your Jabber account').'</strong><br />'.
                i18n('Register to %(jid)s.', array('jid' => '<a href="xmpp:'.$omnipresence_jid.'">'.$omnipresence_jid.'</a>'))
                .'</label>
                <br /><br />
                <label><input type="radio" name="avatar" value="upload" /><strong>&nbsp;'.('This avatar:').'</strong><br />
                <input name="userfile" type="file" /></label>
                <br /><br />
                <label><input type="radio" name="avatar" value="no" /><strong>&nbsp;'.('No avatar').'</strong></label>
                </p></div>
                <div style="margin-left: 350px;position: absolute;width: 250px;"><h3>'.i18n('Contact information').'</h3><p>
                <strong>'.i18n('Mail:').'</strong><br />
                <input type="text" style="width:232px;" name="mail" class="required-input" value="';
            if (!empty($this->form_mail))
                $this->maincontent .= htmlspecialchars($this->form_mail);
            $this->maincontent .= '" />
                <br /><br /><strong>'.i18n('Jabber ID:').'</strong><br />
                <input type="text" style="width:250px;" name="jabberid" value="';
            if (!empty($this->form_jabberid))
                $this->maincontent .= htmlspecialchars($this->form_jabberid);
            $this->maincontent .= '" />
                <br /><br /><strong>'.i18n('Website:').'</strong><br />
                <input type="text" style="width:250px;" name="website" value="';
            if (!empty($this->form_website))
                $this->maincontent .= htmlspecialchars($this->form_website);
            $this->maincontent .= '" />
            <br /><br /><strong>'.i18n('Notification:').'</strong><br />
            <select name="notif" style="width:250px;">';

            $notifs = array('jabber' => i18n('Send via Jabber'),
                            'mail' => i18n('Send via mail'),
                            'none' => i18n('Do not send')
                           );

            foreach ($notifs as $key => $value)
                $this->maincontent .= '<option value='.$key.' '.( ($key == $this->form_notif) ?
                                      'selected="selected"' :
                                      '' ).'>'.$value.'</option>';

            $this->maincontent .= '</select>
            </p></div>
            <div style="position: relative;width: 250px;"><h3>'.i18n('Account information').'</h3><p><strong>'.i18n('Nickname:').'</strong><br />
                <input type="text" style="width:250px;" maxlength="30" name="nickname" class="required-input" value="';
            if (!empty($this->form_nickname))
                $this->maincontent .= htmlspecialchars($this->form_nickname);
            $this->maincontent .= '" />
                <br /><br /><strong>'.i18n('Password:').'</strong><br />
                <input type="password" style="width:250px;" maxlength="40" name="password1" class="required-input" value="" />
                <br /><br /><strong>'.i18n('Retype your password:').'</strong><br />
                <input type="password" style="width:250px;" maxlength="40" name="password2" class="required-input" value="" />
            <br /><br /></p></div>
            <div style="margin-left: 700px;position: absolute;"><h3>'.i18n('Personnal information').'</h3><p>
                <strong>'.i18n('Name:').'</strong><br />
                    <input type="text" style="width:225px;" name="name" class="required-input" value="';
            if (!empty($this->form_name))
                $this->maincontent .= htmlspecialchars($this->form_name);
            $this->maincontent .= '" />
                <br /><br /><strong>'.i18n('Surname:').'</strong><br />
                <input type="text" style="width:225px;" name="surname" class="required-input" value="';
            if (!empty($this->form_surname))
                $this->maincontent .= htmlspecialchars($this->form_surname);
            $this->maincontent .= '" />
                <br /><br /><strong>'.i18n('Prefered language:').'</strong><br />
                <select style="width:250px;" name="lang">';
            require($basedir.'/inc/data/i18n.php');
            foreach ($this->langlist as $key => $value)
                if ($value == $this->form_lang)
                    $this->maincontent .= '<option value="'.$value.'" selected="selected">'.$i18n[$value].'</option>';
                else
                    $this->maincontent .= '<option value="'.$value.'">'.$i18n[$value].'</option>';
            $this->maincontent .= '</select>
                </p></div>';
        }

        $this->maincontent .= '<p><br /><br /><input class="submit" style="width:200px;" type="submit" value="'.i18n('Register a new account').'" /></p></form>';
      
        return $this->maincontent;
    }
}
?>