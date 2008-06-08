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
        $this->metatags = array('title'       => i18n('Edit an account'),
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Exit if logged
        if (!$this->ct_session->isLogged())
            $this->error->displayError(i18n('You cannot edit an account as an unregistered user.'), 0);

        // Exit if not admin or not username
        $this->user = getUser($this->page[3], $this->ct_db, 'nickname');
        if ($_SESSION['id'] != $this->user->getId() && !is_level($_SESSION['id'], 'administrator', $this->ct_db))
            $this->error->displayError(i18n('This is not your account!'), 0);

        $this->nickname = $this->user->getNickname();

        $this->name = $this->user->getName();
        $this->surname = $this->user->getSurname();
        $this->mail = $this->user->getEmail();
        $this->jabberid = $this->user->getJid();
        $this->website = $this->user->getUrl();
        $this->lang = $this->user->getLang();
        $this->notif = $this->user->getNotif();

        $this->config = getClass('config', $this->ct_db);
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

        if (count($_POST) >= 7)
        {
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

            // Test
            if (empty($this->form_mail) OR empty($this->form_name) OR empty($this->form_surname))
                    $this->form_error = i18n('Mail, name and surname fields are required to proceed the account modification.');
            
            // Avatars
            if (!in_array($_POST['avatar'], array('jabber', 'upload', 'no', 'nochange')))
                exit('Error.');

            global $basedir;
            $content_dir = $basedir.'/public/upload/avatars/';
    
            switch ($_POST['avatar'])
            {
                case 'jabber':
                    if (file_exists($content_dir.$this->nickname))
                        unlink($content_dir.$this->nickname);

                    if (empty($this->form_jabberid))
                        $this->form_error = i18n('You should set up a Jabber ID for your avatar.');
                    else
                        $this->form_avatar = '!jabber!';
                    break;
        
                case 'no':
                    if (file_exists($content_dir.$this->nickname))
                        unlink($content_dir.$this->nickname);

                    $this->form_avatar = '!no!';
                    break;

                case 'nochange':
                    $this->form_avatar = '!nochange!';
                    break;
        
                default:
                    $tmp_file = $_FILES['userfile']['tmp_name'];

                    if(!is_uploaded_file($tmp_file))
                        $this->form_error = i18n('File not found.');

                    if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['userfile']['name']))
                        exit('Error: Unidentified error occurred.');
    
                    $type_file = $_FILES['userfile']['type'];

                    if(!strstr($type_file, 'jpg') && !strstr($type_file, 'jpeg') && !strstr($type_file, 'bmp') && !strstr($type_file, 'gif') && !strstr($type_file, 'png'))
                        $this->form_error = i18n('Filetype not acceptable.');

                    if (file_exists($content_dir.$this->nickname))
                        unlink($content_dir.$this->nickname);

                    if(!move_uploaded_file($tmp_file, $content_dir.$this->nickname))
                        $this->form_error = i18n('Error when trying to upload file.');
                            
                    $this->form_avatar = $this->nickname;
                    break;
            }

            if (!$this->form_error)
            {
                $this->user->setName($this->form_name);
                $this->user->setSurname($this->form_surname);
                $this->user->setEmail($this->form_mail);
                $this->user->setJid($this->form_jabberid);
                $this->user->setUrl($this->form_website);
                $this->user->setLang($this->form_lang);
                $this->user->setNotif($this->form_notif);
                
                if ($this->form_avatar != '!nochange!')
                    $this->user->setAvatar($this->form_avatar);

                deleteCacheVersion('/users/show/'.$this->nickname);

                global $baseurl;
                Header('Location: '.$baseurl.'users/show/'.$this->nickname);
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

        $omnipresence_jid = $this->config->get('jabber', 'omnipresence-jid');
        $this->maincontent .= '<div style="margin-left: 700px;position: absolute;"><h3>'.i18n('Avatar').'</h3><p>
        <label><input type="radio" name="avatar" value="jabber" /><strong>&nbsp;'.('Avatar of your Jabber account').'</strong><br />'.
        i18n('Register to %(jid)s.', array('jid' => '<a href="xmpp:'.$omnipresence_jid.'">'.$omnipresence_jid.'</a>')).'</label>
        <br /><br />
        <label><input type="radio" name="avatar" value="upload" /><strong>&nbsp;'.('This avatar:').'</strong><br />
        <input name="userfile" type="file" /></label>
        <br /><br />
        <label><input type="radio" name="avatar" value="no" /><strong>&nbsp;'.('No avatar').'</strong></label>
        <br /><br />
        <label><input type="radio" name="avatar" value="nochange" checked="checked" /><strong>&nbsp;'.('Do not change avatar').'</strong></label>
        </p></div>
        <div style="margin-left: 350px;position: absolute;width: 250px;"><h3>'.i18n('Contact information').'</h3><p>
        <strong>'.i18n('Mail:').'</strong><br />
        <input type="text" style="width:232px;" name="mail" class="required-input" value="';
        if (!empty($this->mail))
            $this->maincontent .= htmlspecialchars($this->mail);
        elseif (!empty($this->form_mail))
            $this->maincontent .= htmlspecialchars($this->form_mail);
        $this->maincontent .= '" />
            <br /><br /><strong>'.i18n('Jabber ID:').'</strong><br />
            <input type="text" style="width:250px;" name="jabberid" value="';
        if (!empty($this->jabberid))
            $this->maincontent .= htmlspecialchars($this->jabberid);
        elseif (!empty($this->form_jabberid))
            $this->maincontent .= htmlspecialchars($this->form_jabberid);
        $this->maincontent .= '" />
            <br /><br /><strong>'.i18n('Website:').'</strong><br />
            <input type="text" style="width:250px;" name="website" value="';
        if (!empty($this->website))
            $this->maincontent .= htmlspecialchars($this->website);
        elseif (!empty($this->form_website))
            $this->maincontent .= htmlspecialchars($this->form_website);
        $this->maincontent .= '" />
            <br /><br /><strong>'.i18n('Notification:').'</strong><br />
            <select name="notif" style="width:250px;">';

        $notifs = array('jabber' => i18n('Send via Jabber'),
                        'mail' => i18n('Send via mail'),
                        'none' => i18n('Do not send')
                       );

        if (!empty($this->form_notif))
            $_notif = $this->form_notif;
        elseif (!empty($this->notif))
            $_notif = $this->notif;

        foreach ($notifs as $key => $value)
            $this->maincontent .= '<option value='.$key.' '.( ($key == $_notif) ?
                                  'selected="selected"' :
                                  '' ).'>'.$value.'</option>';

        $this->maincontent .= '</select>
            </p></div>
            <div style="position: relative;width: 250px;"><h3>'.i18n('Personnal information').'</h3><p>
            <strong>'.i18n('Name:').'</strong><br />
                <input type="text" style="width:225px;" name="name" class="required-input" value="';
        if (!empty($this->name))
            $this->maincontent .= htmlspecialchars($this->name);
        elseif (!empty($this->form_name))
            $this->maincontent .= htmlspecialchars($this->form_name);
        $this->maincontent .= '" />
            <br /><br /><strong>'.i18n('Surname:').'</strong><br />
            <input type="text" style="width:225px;" name="surname" class="required-input" value="';
        if (!empty($this->surname))
            $this->maincontent .= htmlspecialchars($this->surname);
        elseif (!empty($this->form_surname))
            $this->maincontent .= htmlspecialchars($this->form_surname);
        $this->maincontent .= '" />
            <br /><br /><strong>'.i18n('Prefered language:').'</strong><br />
            <select style="width:250px;" name="lang">';
        if (!empty($this->lang))
            $lg = $this->lang;
        elseif (!empty($this->form_lang))
            $lg = $this->form_lang;

        require($basedir.'/inc/data/i18n.php');
        foreach ($this->langlist as $key => $value)
            if (mb_substr($value, 0, 2) == $lg)
                $this->maincontent .= '<option value="'.$value.'" selected="selected">'.$i18n[$value].'</option>';
            else
                $this->maincontent .= '<option value="'.$value.'">'.$i18n[$value].'</option>';
        $this->maincontent .= '</select>
            </p></div>';

        $this->maincontent .= '<p><br /><br /><input class="submit" style="width:200px;" type="submit" value="'.i18n('Edit your account').'" /></p></form>';
      
        return $this->maincontent;
    }
}
?>