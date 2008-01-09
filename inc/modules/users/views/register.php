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
    private $session, $db, $page, $error;
    public $is_cachable, $metatags, $maincontent;
    
    function __construct($session, $db, $page, $error)
    {
        // Variables
        $this->ct_session = $session;
        $this->ct_db = $db;
        $this->page = $page;
        $this->error = $error;
        $this->lang = $this->page[1];
        
        $this->maincontent = '';
        
        // Cache activation
        $this->is_cachable = FALSE;

        // Meta tags
        $this->metatags = array('title'       => _('Register an account'),
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Exit if logged
        if ($this->ct_session->isLogged())
            $this->error->displayError(_('You cannot register a new account as a registered user.'), 0);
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
                $this->form_error = _('Please verify the captcha.');

            if (!$this->form_error)
                $this->form_step = 1;

        }
        elseif (count($_POST) == 10)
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
            $this->form_signature = $this->ct_db->cleanentry($_POST['signature'], FALSE);
        
            // No special chars in the nickname
            if (!ereg("^[0-9A-Za-z]+$", $this->form_nickname))
                $this->form_error = _('No special characters in nickname (Authorized characters are 0-9, A-Z and a-z).');

            // Check password
            if ($this->form_password1 != $this->form_password2)
                $this->form_error = _('Please confirm your password.');

            // Test
            if (empty($this->form_nickname) OR empty($this->form_password1) OR empty($this->form_password2)
                OR empty($this->form_mail) OR empty($this->form_name) OR empty($this->form_surname))
                    $this->form_error = _('Nickname, passwords, mail, name and surname fields are required to proceed the account creation.');
    
            // Check if there are already an user
            $user = getUser($this->form_nickname, $this->ct_db, 'nickname');
            if ($user)
                $this->form_error = _('This nickname is owned by someone else.');
    
            $user = getUser($this->form_mail, $this->ct_db, 'email');
            if ($user)
                $this->form_error = _('This email is owned by someone else.');
        
            // Avatars
            if (!in_array($_POST['avatar'], array('jabber', 'upload', 'no')))
                exit('Error.');
    
            switch ($_POST['avatar'])
            {
                case 'jabber':
                    if (empty($this->form_jabberid))
                        $this->form_error = _('You should set up a Jabber ID for your avatar.');
                    else
                        $this->form_avatar = 'jabber';
                    break;
        
                case 'no':
                    $this->form_avatar = 'no';
                    break;
        
                default:
                    global $basedir;
                    $content_dir = $basedir.'/public/upload/avatars/';
                    $tmp_file = $_FILES['userfile']['tmp_name'];

                    if(!is_uploaded_file($tmp_file))
                        $this->form_error = _('File not found.');

                    if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['userfile']['name']))
                        exit('Error: Unidentified error occurred.');
    
                    $type_file = $_FILES['userfile']['type'];

                    if(!strstr($type_file, 'jpg') && !strstr($type_file, 'jpeg') && !strstr($type_file, 'bmp') && !strstr($type_file, 'gif') && !strstr($type_file, 'png'))
                        $this->form_error = _('Filetype not acceptable.');

                    $filename = $this->form_nickname;

                    if (file_exists($content_dir.$filename))
                        unlink($content_dir.$filename);

                    if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                        $this->form_error = _('Error when trying to upload file.');
                            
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
                $this->form_mail, $this->form_jabberid, $this->form_website, $this->form_avatar,
                $this->form_signature, $level, $hash))
                {
                    // Send mail
                    $text = sprintf(_('Welcome on CodingTeam, %s!'."\n".'Remember your password is `%s`.'),
                                    $this->form_nickname, $this->form_password1);
                    $mail = sendmail(_('CodingTeam registration'), $text, $this->form_mail);
        
                    // Log in and redirect
                    $this->ct_session->login($this->form_nickname, $this->form_password1, 0);
                    global $baseurl;
                    Header('Location: '.$baseurl.$this->lang.'/index');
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
            $this->maincontent .= '<p><b>'._('Captcha security:').'</b><br />'.
                _('In order to check you are not a robot, please answer to that simple question:').'<br /></p>
                <div class="justify" style="width: 180px;"><p>'.$captcha[0].' + '.$captcha[1].'&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;<input type="text" style="width:40px;" maxlength="255" name="'.$_SESSION['captcha'].'" value="" />
                <input type="text" name="captcha_" value="'.$captcha[2].'" class="captcha" /></p></div>';
    
            $page = getStaticPage($basedir, $this->ct_db, 'tou');
    
            if ($page)
                $this->maincontent .= '<p><br /><br /><b>'.$page['title'].'</b></p>
                      <div class="evidence">
                        '.$page['text'].'
                      <br /><br /><span style="font-style: italic;">'._('Last modification:').' '.i18nDate($page['date'], $this->lang).'</span>
                      </div>
                      <p><input type="checkbox" name="tou" value="yes" checked="checked" disabled="disabled" />
                        '._('I have read and I accept this Term of use.').'</p>';
        }
        elseif ($this->form_step == 1)
        {
            $this->maincontent .= '<div style="margin-left: 700px;position: absolute;height: 160px;"><h3>'._('Avatar').'</h3><p>
                <label><input type="radio" name="avatar" value="jabber" checked="checked" /><b>&nbsp;'.('Avatar of your Jabber account').'</b></label>
                <br /><br />
                <label><input type="radio" name="avatar" value="upload" /><b>&nbsp;'.('This avatar:').'</b><br />
                <input name="userfile" type="file" /></label>
                <br /><br />
                <label><input type="radio" name="avatar" value="no" /><b>&nbsp;'.('No avatar').'</b></label>
                </p></div>
                <div style="margin-left: 350px;position: fixed;width: 250px;"><h3>'._('Contact information').'</h3><p>
                <b>'._('Mail:').'</b><br />
                <input type="text" style="width:250px;" maxlength="30" name="mail" value="';
            if (!empty($this->form_mail))
                $this->maincontent .= htmlspecialchars($this->form_mail);
            $this->maincontent .= '" />
                <br /><br /><b>'._('Jabber ID:').'</b><br />
                <input type="text" style="width:250px;" maxlength="30" name="jabberid" value="';
            if (!empty($this->form_jabberid))
                $this->maincontent .= htmlspecialchars($this->form_jabberid);
            $this->maincontent .= '" />
                <br /><br /><b>'._('Website:').'</b><br />
                <input type="text" style="width:250px;" maxlength="30" name="website" value="';
            if (!empty($this->form_website))
                $this->maincontent .= htmlspecialchars($this->form_website);
            $this->maincontent .= '" />
            </p></div><h3>'._('Account information').'</h3>
            <div style="position: relative;width: 250px;"><p><b>'._('Nickname:').'</b><br />
                <input type="text" style="width:250px;" maxlength="30" name="nickname" value="';
            if (!empty($this->form_nickname))
                $this->maincontent .= htmlspecialchars($this->form_nickname);
            $this->maincontent .= '" />
                <br /><br /><b>'._('Password:').'</b><br />
                <input type="password" style="width:250px;" maxlength="30" name="password1" value="" />
                <br /><br /><b>'._('Retype your password:').'</b><br />
                <input type="password" style="width:250px;" maxlength="30" name="password2" value="" />
            <br /><br /></p></div>
            <div style="margin-left: 700px;position: fixed;"><h3>'._('Personnal information').'</h3><p>
                <b>'._('Name:').'</b><br />
                    <input type="text" style="width:250px;" maxlength="30" name="name" value="';
            if (!empty($this->form_name))
                $this->maincontent .= htmlspecialchars($this->form_name);
            $this->maincontent .= '" />
                <br /><br /><b>'._('Surname:').'</b><br />
                <input type="text" style="width:250px;" maxlength="30" name="surname" value="';
            if (!empty($this->form_surname))
                $this->maincontent .= htmlspecialchars($this->form_surname);
            $this->maincontent .= '" />
                </p></div>
                <div style="position: relative; width: 600px;"><h3>'._('Signature').'</h3><p>
                    <b>'._('This signature will be added after all your messages.').'</b><br />
                <textarea name="signature" rows="5" cols="70" style="width: 600px;height: 90px;">';
            if (!empty($this->form_signature))
                $this->maincontent .= htmlspecialchars($this->form_signature);
            $this->maincontent .= '</textarea></p></div>';
        }

        $this->maincontent .= '<p><br /><br /><input class="submit" style="width:200px;" type="submit" value="'._('Register a new account').'" /></p></form>';
      
        return $this->maincontent;
    }
}
?>