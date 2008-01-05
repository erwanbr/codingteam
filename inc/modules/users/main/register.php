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
$captcha = generateCaptcha();

global $register_form_error;
global $register_form_step;
global $register_form_nickname;
global $register_form_mail;
global $register_form_jabberid;
global $register_form_website;
global $register_form_name;
global $register_form_surname;
global $register_form_signature;

if (is_string($register_form_error))
    echo '<div class="box error">'.$register_form_error.'</div>';


echo '<form action="'.getURLbyTags($this->page).'" method="post" enctype="multipart/form-data">
      <input type="hidden" name="register_" value="TRUE" />';

if ($register_form_step == 0)
{
    echo '<p><b>'._('Captcha security:').'</b><br />'.
        _('In order to check you are not a robot, please answer to that simple question:').'<br /></p>
            <div class="justify" style="width: 180px;"><p>'.$captcha[0].' + '.$captcha[1].'&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;<input type="text" style="width:40px;" maxlength="255" name="captcha" value="" />
            <input type="hidden" name="captcha_" value="'.$captcha[2].'" /></p></div>';

    $page = getStaticPage($basedir, $this->ct_db, 'tou');

    if ($page)
        echo '<p><br /><br /><b>'.$page['title'].'</b></p>
              <div class="evidence">
                '.$page['text'].'
              <br /><br /><span style="font-style: italic;">'._('Last modification:').' '.i18nDate($page['date'], $this->lang).'</span>
              </div>
              <p><input type="checkbox" name="tou" value="yes" checked="checked" disabled="disabled" />
                '._('I have read and I accept this Term of use.').'</p>';
}
elseif ($register_form_step == 1)
{
    echo '<div style="margin-left: 700px;position: absolute;height: 160px;"><h3>'._('Avatar').'</h3><p>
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
    if (!empty($register_form_mail))
        echo htmlspecialchars($register_form_mail);
    echo '" />
        <br /><br /><b>'._('Jabber ID:').'</b><br />
        <input type="text" style="width:250px;" maxlength="30" name="jabberid" value="';
    if (!empty($register_form_jabberid))
        echo htmlspecialchars($register_form_jabberid);
    echo '" />
        <br /><br /><b>'._('Website:').'</b><br />
        <input type="text" style="width:250px;" maxlength="30" name="website" value="';
    if (!empty($register_form_website))
        echo htmlspecialchars($register_form_website);
    echo '" />
    </p></div><h3>'._('Account information').'</h3>
    <div style="position: relative;width: 250px;"><p><b>'._('Nickname:').'</b><br />
        <input type="text" style="width:250px;" maxlength="30" name="nickname" value="';
    if (!empty($register_form_nickname))
        echo htmlspecialchars($register_form_nickname);
    echo '" />
        <br /><br /><b>'._('Password:').'</b><br />
        <input type="password" style="width:250px;" maxlength="30" name="password1" value="" />
        <br /><br /><b>'._('Retype your password:').'</b><br />
        <input type="password" style="width:250px;" maxlength="30" name="password2" value="" />
    <br /><br /></p></div>
    <div style="margin-left: 700px;position: fixed;"><h3>'._('Personnal information').'</h3><p>
        <b>'._('Name:').'</b><br />
        <input type="text" style="width:250px;" maxlength="30" name="name" value="';
    if (!empty($register_form_name))
        echo htmlspecialchars($register_form_name);
    echo '" />
        <br /><br /><b>'._('Surname:').'</b><br />
        <input type="text" style="width:250px;" maxlength="30" name="surname" value="';
    if (!empty($register_form_surname))
        echo htmlspecialchars($register_form_surname);
    echo '" />
    </p></div>
    <div style="position: relative; width: 600px;"><h3>'._('Signature').'</h3><p>
        <b>'._('This signature will be added after all your messages.').'</b><br />
        <textarea name="signature" rows="5" cols="70" style="width: 600px;height: 90px;">';
    if (!empty($register_form_signature))
        echo htmlspecialchars($register_form_signature);
    echo '</textarea></p></div>';
}

echo '<p><br /><br /><input class="submit" style="width:200px;" type="submit" value="'._('Register a new account').'" /></p></form>';
?>
