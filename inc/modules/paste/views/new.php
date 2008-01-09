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
        $this->metatags = array('title'       => _('Paste to the notepad'),
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Paste class
        $this->paste = getClass('paste.paste', $this->ct_db, FALSE);
    }

    function treatForms()
    {
        if (count($_POST))
        {
            // Start error handler
            $this->form_error = 0;        

            // Clean POST values
            foreach ($_POST as $key => $value)
                if (!is_scalar($value))
                    exit('Error.');

            // Time available
            if (isset($_POST['time']))
                if ($_POST['time'] == 0)
                    $this->form_time = 'd';
                elseif ($_POST['time'] == 1)
                    $this->form_time = 'm';
                else
                    $this->form_time = 'f';
             else
                exit('Error.');

            $this->form_title = $this->ct_db->cleanentry($_POST['title'], TRUE);
            $this->form_nickname = $this->ct_db->cleanentry($_POST['nickname'], TRUE);
            $this->form_language = $this->ct_db->cleanentry($_POST['language'], TRUE);
            $this->form_code = $this->ct_db->cleanentry($_POST['code'], FALSE);

            // Set username
            $registered_id = 0;
            $unregistered_nick = '';
            if ($this->ct_session->isLogged())
            {
                $registered_id = $_SESSION['id'];

                // Test
                if (empty($this->form_title) OR empty($this->form_code) OR empty($this->form_language))
                    $this->form_error = _('You need to choose a title, a language and you have to enter the text to paste.');
            }
            else
            {
                // No special chars in the nickname
                if (!ereg("^[0-9A-Za-z]+$", $this->form_nickname))
                    $this->form_error = _('No special characters in nickname (Authorized characters are 0-9, A-Z and a-z).');
    
                $unregistered_nick = $this->form_nickname;
    
                // Captcha
                $captcha = $this->ct_db->cleanentry($_POST[$_SESSION['captcha']], TRUE);
                $captcha_ = $this->ct_db->cleanentry($_POST['captcha_'], TRUE);
        
                // Test
                if (empty($this->form_title) OR empty($this->form_nickname) OR empty($this->form_code) OR empty($this->form_language))
                    $this->form_error = _('You need to choose a title, a nickname, a language and you have to enter the text to paste.');
    
                // Check captcha
                if (!ereg("^([0-9a-z]{40})$" , $captcha_))
                    exit('Error.');
                if (sha1($captcha + $_SESSION['alea']) != $captcha_)
                    $this->form_error = _('Please verify the captcha.');
            }

            if (!$this->form_error)
            {
                // Colorize the code
                global $basedir;
                require($basedir.'/inc/data/language.array.php');
                if(array_key_exists($this->form_language, $language))
                {
                    require($basedir.'/inc/libs/geshi.php');
                    if (file_exists($basedir.'/inc/libs/geshi/'.$this->form_language.'.php'))
                    {
                        $geshi = new GeSHi($this->form_code, $this->form_language);
                        $geshi->enable_line_numbers(GESHI_FANCY_LINE_NUMBERS, 2);
                        $geshi->set_line_style('background: #fcfcfc;', 'background: #f0f0f0;');
                        $geshi->set_tab_width(4);
                        $code_colorized = $geshi->parse_code();
                    }
                    else
                        exit('Error.');
                }
                else
                    exit('Error.');
                            
                if (!empty($_POST['pid']))
                    $pid = $_POST['pid'];
                else
                    $pid = 0;
        
                // Insert in the database
                $id = $this->paste->addPaste(array('pid' => $pid,
                                                   'title' => $this->form_title,
                                                   'registered_id' => $registered_id,
                                                   'unregistered_nick' => $unregistered_nick,
                                                   'language' => $this->form_language,
                                                   'source' => $this->form_code,
                                                   'code' => $code_colorized,
                                                   'time' => $this->form_time,
                                                  ));

                global $baseurl;
                Header('Location: '.$baseurl.$this->lang.'/paste/show/'.$id);
            }
        }
    }

    function showPage()
    {
        global $basedir;
        $captcha = generateCaptcha();

        if (is_string($this->form_error))
            $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';

        if (!empty($this->page[4]) AND ereg("^([0-9]+)$" , $this->page[4]))
        {
            $object = $this->paste->load_by_id($this->page[4]);
            if ($object)
            {
                $pid_form_title = 'Re: '.htmlspecialchars($this->paste->getTitle());
                $pid_form_language = $this->paste->getLanguage();
                $pid_form_source = $this->paste->getSource();
            }
            elseif (isset($this->page[4]))
                exit(_('Error: paste not found.'));
        }

        function show_time_available_request ($pstform, $tag)
        {
            $return = '<b>'._('Time available:').'</b><br />'."\n";
        
            if ($tag)
            {
                $return .= '<label><input type="radio" name="time" value="0"';
                if (empty($pstform))
                    $return .= ' checked="checked"';
                else
                    if ($pstform == 'd')
                        $return .= ' checked="checked"';
                $return .= '/>'._('A day').'</label>&nbsp;&nbsp;
                        <label><input type="radio" name="time" value="1"';
                if (!empty($pstform))
                    if ($pstform == 'm')
                        $return .= ' checked="checked"';
                $return .= '/>'._('A month').'</label>&nbsp;&nbsp;
                            <label><input type="radio" name="time" value="2"';
                if (!empty($pstform))
                    if ($pstform == 'f')
                        $return .= ' checked="checked"';
                $return .= '/>'._('Forever').'</label><br /><br />'."\n";
            }
            else
            {
                $return .= '<i>'._('Not available when editing.').'</i><br /><br />';
                $return .= '<input type="hidden" name="time" value="2" />';
            }
            
            return $return;
        }
    
        $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post">
        <input type="hidden" name="pid" value="';
        if (!empty($this->page[5]) AND ereg("^([0-9]+)$" , $this->page[5]))
            $this->maincontent .= $this->page[5];
        elseif (!empty($this->page[4]) AND ereg("^([0-9]+)$" , $this->page[4]))
            $this->maincontent .= $this->page[4];
        $this->maincontent .= '" />
        <div style="float: right;margin-right: 50px;width: 210px;">'."\n";
        
        if (!$this->ct_session->isLogged())
        {
            if (!empty($this->page[4]) AND ereg("^([0-9]+)$" , $this->page[4]))
                $this->maincontent .= show_time_available_request($this->form_time, 0);
            else
                $this->maincontent .= show_time_available_request($this->form_time, 1);
            
            $this->maincontent .= '<b>'._('Captcha security:').'</b><br />
            '._('In order to check you are not a robot, please answer to that simple question:').'<br />
            <div class="justify">'.$captcha[0].' + '.$captcha[1].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <input type="text" style="width:40px;" maxlength="255" name="'.$_SESSION['captcha'].'" value="" />
                <input type="text" name="captcha_" value="'.$captcha[2].'" class="captcha" /></div><br /><br />'."\n";
        }
        $this->maincontent .= '</div><p>
        <b>'._('Snippet title:').'</b><br />
        <input type="text" style="width:200px;" maxlength="255" name="title" value="';
        
        if (!empty($this->form_title))
            $this->maincontent .= htmlspecialchars($this->form_title);
        elseif (!empty($pid_form_title))
            $this->maincontent .= $pid_form_title;
        $this->maincontent .= '" /><br /><br />'."\n";
    
        if ($this->ct_session->isLogged())
        {
            $this->maincontent .= '<input type="hidden" name="nickname" value="" />';
            if (!empty($this->page[4]) AND ereg("^([0-9]+)$" , $this->page[4]))
                $this->maincontent .= show_time_available_request($this->form_time, 0);
            else
                $this->maincontent .= show_time_available_request($this->form_time, 1);
        }
        else
        {
            $this->maincontent .= '<b>'._('Nickname:').'</b><br />
            <input type="text" style="width:200px;" maxlength="255" name="nickname" value="';
            if (!empty($this->form_nickname))
                echo htmlspecialchars($this->form_nickname);
            $this->maincontent .= '" /><br /><br />'."\n";
        }
    
        $this->maincontent .= '<b>'._('Language:').'</b><br />
        <select name="language" style="width:205px;">';
    
        require($basedir.'/inc/data/language.array.php');
        foreach ($language as $key => $value)
            if ($key == 'text' AND empty($this->form_language) AND empty($pid_form_language))
                $this->maincontent .= '<option value="'.$key.'" selected="selected">'.$value.'</option>';
            elseif ($this->form_language == $key)
                $this->maincontent .= '<option value="'.$key.'" selected="selected">'.$value.'</option>';
            elseif ($pid_form_language == $key)
                $this->maincontent .= '<option value="'.$key.'" selected="selected">'.$value.'</option>';
            else
                $this->maincontent .= '<option value="'.$key.'">'.$value.'</option>';

        $this->maincontent .= '</select><br /><br />
        <b>'._('Code:').'</b><br />
        <textarea name="code" cols="100" rows="20" style="width:700px;">';
        
        if (!empty($this->form_code))
            $this->maincontent .= htmlspecialchars($this->form_code);
        elseif (!empty($pid_form_source))
            $this->maincontent .= htmlspecialchars($pid_form_source);

        $this->maincontent .= '</textarea><br /><br />
        <input class="submit" style="width:100px;" type="submit" value="'._('Paste!').'" />
        </p>
        </form>';

        return $this->maincontent;
    }
}
?>