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

// Variables that are needed in forms
global $password_form_error;
global $password_form_info;

// Start error handler
$password_form_error = 0;
$password_form_info = 0;

// Clean POST values
foreach ($_POST as $key => $value)
    if (!is_scalar($value))
        exit('Error.');

if (count($_POST) == 2)
{
    $email = $this->ct_db->cleanentry($_POST['mail'], TRUE);

    $user = getUser($email, $this->ct_db, 'email');
    if ($user)
    {
        $key = $user->getKeyid();
        $text = sprintf(_('This is your personnal key for the step 2 of password recovering (please check this string length is 42 characters):'.
        "\n".'%s'), $key);
        $mail = sendmail(_('Recovering password: your key'), $text, $user->getEmail());
        if (!$mail)
            $password_form_error = _('Mail cannot be sended!');
        else
            $password_form_info = _('Please check your mails.');
    }
    else
        $password_form_error = _('No user found with this email.');

}
elseif (count($_POST) == 4)
{
    $key = $this->ct_db->cleanentry($_POST['key'], TRUE);
    $password0 = $this->ct_db->cleanentry($_POST['password0'], TRUE);
    $password1 = $this->ct_db->cleanentry($_POST['password1'], TRUE);

    if (strlen($key) != 42)
        $password_form_error = _('Key length is wrong!');

    if ($password0 != $password1)
        $password_form_error = _('Please confirm your password!');

    if (!$password_form_error)
    {
        $user = getUser($key, $this->ct_db, 'keyid');
        if ($user)
        {
            $user->updateField('password', sha1($password0));
            
            $this->ct_session->login($user->getNickname(), $password0, 0);
            global $baseurl;
            Header('Location: '.$baseurl.$this->lang.'/index');
        }
        else
            $password_form_error = _('No user found with this key.');
    }
}
?>