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

global $password_form_error;
global $password_form_info;

if (is_string($password_form_error))
    echo '<div class="box error">'.$password_form_error.'</div>';

elseif (is_string($password_form_info))
    echo '<div class="box info">'.$password_form_info.'</div>';

echo '<h3>'._('Step 1: Verify your email').'</h3>
      <p>'._('Write the email adress of your account. You will soon receive a key for the step 2.').'</p>
      <form action="'.getURLbyTags($this->page).'" method="post" enctype="multipart/form-data">
      <input type="hidden" name="password_" value="TRUE" />
      <strong>'._('Email: ').'</strong><br />&nbsp;<input type="text" name="mail" />

      <p><input class="submit" type="submit" value="'._('Go!').'" /></p></form>';

echo '<br /><br />';

echo '<h3>'._('Step 2: Create a new password').'</h3>
      <p>'._('Write the key you just receive by mail and set your new password.').'</p>
      <form action="'.getURLbyTags($this->page).'" method="post" enctype="multipart/form-data">
      <input type="hidden" name="password_" value="TRUE" />
      <strong>'._('Key: ').'</strong><br />&nbsp;<input type="text" name="key" style="margin-bottom: 5px;" /><br />
      <strong>'._('New password: ').'</strong><br />&nbsp;<input type="password" name="password0" style="margin-bottom: 5px;" /><br />
      <strong>'._('Password confirm: ').'</strong><br />&nbsp;<input type="password" name="password1" />
      
      <p><input class="submit" type="submit" value="'._('Go!').'" /></p></form>';
?>