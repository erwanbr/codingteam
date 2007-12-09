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
    echo '<div class="errorbox">'.$register_form_error.'</div>';


echo '<form action="'.getURLbyTags($this->page).'" method="post" enctype="multipart/form-data">
      <input type="hidden" name="register_" value="TRUE" />';

if ($register_form_step == 0)
    echo '<p><b>'._('Captcha security:').'</b><br />'.
        _('In order to check you are not a robot, please answer to that simple question:').'<br /></p>
            <div class="justify" style="width: 180px;"><p>'.$captcha[0].' + '.$captcha[1].'&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;<input type="text" style="width:40px;" maxlength="255" name="captcha" value="" />
            <input type="hidden" name="captcha_" value="'.$captcha[2].'" /></p></div>
            <p><br /><br />'."\n".'<b>'._('Terms of use:').'</b></p>
        <div class="evidence">
            Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Vivamus accumsan suscipit nibh. Nulla dignissim lorem sodales purus. Morbi sit amet sem vitae purus consequat ullamcorper. Sed elit urna, consequat sed, tincidunt non, tristique eget, ligula. Aenean eu enim vel tellus suscipit tincidunt. Nullam et orci. Aenean non elit. Sed hendrerit. Nunc tempus dolor. Duis sem tortor, dictum a, condimentum eu, cursus in, nibh. Pellentesque egestas vestibulum diam. Integer id augue. Aenean massa neque, gravida at, convallis varius, rutrum eu, tortor.<br /><br />
            Nulla facilisi. In ullamcorper mollis nisl. Donec id libero. Maecenas erat nisi, malesuada at, luctus sed, tempor sed, turpis. Phasellus eget est. Phasellus arcu metus, dignissim eget, bibendum at, pretium nec, eros. Praesent arcu. Integer ut augue. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Nulla viverra, massa eget faucibus condimentum, tellus quam mollis lectus, in viverra enim ante eget eros. Ut eu mi eget leo congue eleifend. Duis sed velit nec velit consequat dictum. Morbi tristique aliquam quam. Nam erat orci, aliquet sed, dictum nec, sagittis eget, nunc. Duis faucibus magna at turpis. Morbi eget mauris. Phasellus tempor. Sed interdum. Suspendisse potenti.<br /><br />
            Aenean volutpat dui vel libero. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos hymenaeos. In dignissim tellus id turpis. Cras fermentum gravida erat. Nulla convallis, tortor ut pulvinar tempor, dui turpis vulputate risus, ac venenatis libero nunc quis ligula. Nullam adipiscing, nisl eget lobortis euismod, ipsum lectus condimentum neque, id faucibus tortor libero sed sem. Vivamus imperdiet. Curabitur eu quam sed justo varius fermentum. Aliquam vitae arcu non ipsum tincidunt aliquam. Nam luctus magna in leo. Aliquam vulputate facilisis orci. Phasellus viverra mi sed velit.<br /><br />
            Sed leo mi, commodo non, convallis nec, malesuada vel, nibh. Duis pede felis, tincidunt vitae, adipiscing et, egestas vitae, purus. Aenean nec nulla. Praesent molestie lacinia libero. Etiam molestie fermentum enim. Aenean turpis. Ut fringilla vestibulum magna. Praesent vulputate erat id leo. Mauris diam orci, dignissim euismod, nonummy quis, auctor ut, neque. Nam vitae quam. Aliquam venenatis sagittis lectus. Maecenas posuere ligula ut ligula. Phasellus id magna non lacus vulputate commodo. Suspendisse lacinia aliquam lacus. Aenean erat tellus, porta a, dictum eu, pharetra vitae, dui. Cras tellus urna, aliquam ullamcorper, dictum dapibus, iaculis ac, quam. Maecenas tellus pede, rutrum ac, pretium quis, accumsan at, velit.<br /><br />
            Sed tempor, lacus vitae dictum congue, mauris elit egestas magna, ac blandit dolor sapien id purus. Duis sed urna. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Donec vehicula, libero nec ullamcorper rutrum, erat orci laoreet orci, ac nonummy quam velit nec purus. Cras vitae diam. Vivamus iaculis, leo non dignissim gravida, ipsum augue congue urna, vitae convallis nulla mi at quam. Nullam in eros a pede facilisis consequat. Aliquam nec erat. Mauris magna. Morbi sed ante tristique tortor suscipit gravida. Vivamus in dui et nulla congue nonummy. Nullam felis. Pellentesque suscipit. Ut egestas augue eu felis.
        </div>
        <p><input type="checkbox" name="tou" value="yes" checked="checked" disabled="disabled" /> I have read and I accept this Term of use.</p>';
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