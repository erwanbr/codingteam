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

global $paste_form_time;
global $paste_form_title;
global $paste_form_nickname;
global $paste_form_language;
global $paste_form_code;
global $paste_form_error;

if (is_string($paste_form_error))
    echo '<div class="box error">'.$paste_form_error.'</div>';

if (!empty($this->page[4]) AND ereg("^([0-9]+)$" , $this->page[4]))
{
    $paste = getClass('paste', $this->ct_db, FALSE);
    $object = $paste->load_by_id($this->page[4]);
    if ($object)
    {
        $pid_form_title = 'Re: '.htmlspecialchars($paste->getTitle());
        $pid_form_language = $paste->getLanguage();
        $pid_form_source = $paste->getSource();
    }
    elseif (isset($this->page[4]))
        exit(_('Error: paste not found.'));
}

echo '<form action="'.getURLbyTags($this->page).'" method="post">
      <input type="hidden" name="new_" value="TRUE" />'."\n";
echo '<input type="hidden" name="pid" value="';
if (!empty($this->page[5]) AND ereg("^([0-9]+)$" , $this->page[5]))
    echo $this->page[5];
elseif (!empty($this->page[4]) AND ereg("^([0-9]+)$" , $this->page[4]))
    echo $this->page[4];
echo '" />'."\n";

echo '<div style="float: right;margin-right: 50px;width: 210px;">'."\n";
if (!$this->ct_session->isLogged())
{
    if (!empty($this->page[4]) AND ereg("^([0-9]+)$" , $this->page[4]))
        show_time_available_request($paste_form_time, 0);
    else
        show_time_available_request($paste_form_time, 1);

    echo '<b>'._('Captcha security:').'</b><br />'."\n";
    echo _('In order to check you are not a robot, please answer to that simple question:').'<br />'."\n";
    echo '<div class="justify">'.$captcha[0].' + '.$captcha[1].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <input type="text" style="width:40px;" maxlength="255" name="captcha" value="" />
                <input type="hidden" name="captcha_" value="'.$captcha[2].'" /></div><br /><br />'."\n";
}
echo '</div><p>'."\n";

echo '<b>'._('Snippet title:').'</b><br />'."\n";
echo '<input type="text" style="width:200px;" maxlength="255" name="title" value="';
if (!empty($paste_form_title))
    echo htmlspecialchars($paste_form_title);
elseif (!empty($pid_form_title))
    echo $pid_form_title;
echo '" /><br /><br />'."\n";

if ($this->ct_session->isLogged())
{
    echo '<input type="hidden" name="nickname" value="" />';
    if (!empty($this->page[4]) AND ereg("^([0-9]+)$" , $this->page[4]))
        show_time_available_request($paste_form_time, 0);
    else
        show_time_available_request($paste_form_time, 1);
}
else
{
    echo '<b>'._('Nickname:').'</b><br />'."\n";
    echo '<input type="text" style="width:200px;" maxlength="255" name="nickname" value="';
    if (!empty($paste_form_nickname))
        echo htmlspecialchars($paste_form_nickname);
    echo '" /><br /><br />'."\n";
}

echo '<b>'._('Language:').'</b><br />'."\n";
echo '<select name="language" style="width:205px;">';

require($basedir.'/inc/data/language.array.php');
foreach ($language as $key => $value)
    if ($key == 'text' AND empty($paste_form_language) AND empty($pid_form_language))
        echo '<option value="'.$key.'" selected="selected">'.$value.'</option>';
    elseif ($paste_form_language == $key)
        echo '<option value="'.$key.'" selected="selected">'.$value.'</option>';
    elseif ($pid_form_language == $key)
        echo '<option value="'.$key.'" selected="selected">'.$value.'</option>';
    else
        echo '<option value="'.$key.'">'.$value.'</option>';

echo '</select><br /><br />'."\n";

echo '<b>'._('Code:').'</b><br />'."\n";
echo '<textarea name="code" cols="100" rows="20" style="width:700px;">';
if (!empty($paste_form_code))
    echo htmlspecialchars($paste_form_code);
elseif (!empty($pid_form_source))
    echo htmlspecialchars($pid_form_source);
echo '</textarea><br /><br />'."\n";

echo '<input class="submit" style="width:100px;" type="submit" value="'._('Paste!').'" />'."\n";
echo '</p>'."\n";
echo '</form>';

function show_time_available_request ($pstform, $tag)
{
    echo '<b>'._('Time available:').'</b><br />'."\n";
    
    if ($tag)
    {
        echo '<label><input type="radio" name="time" value="0"';
        if (empty($pstform))
            echo ' checked="checked"';
        else
            if ($pstform == 'd')
                echo ' checked="checked"';
        echo '/>'._('A day').'</label>&nbsp;&nbsp;
                <label><input type="radio" name="time" value="1"';
        if (!empty($pstform))
            if ($pstform == 'm')
                echo ' checked="checked"';
        echo '/>'._('A month').'</label>&nbsp;&nbsp;
                    <label><input type="radio" name="time" value="2"';
        if (!empty($pstform))
            if ($pstform == 'f')
                echo ' checked="checked"';
        echo '/>'._('Forever').'</label><br /><br />'."\n";
    }
    else
    {
        echo '<i>'._('Not available when editing.').'</i><br /><br />';
        echo '<input type="hidden" name="time" value="2" />';
    }
}
?>