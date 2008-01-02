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

class TextView {
    private $value, $id;

    function loadView ($value)
    {
        $this->value = $value;
        $this->id = 'text';

        global $basedir;
        require($basedir.'/inc/data/language.array.php');

        $view = "<script type='text/javascript' src='public/functions.js'></script>
                 <script type='text/javascript'>
                    document.write('<br />"._('Insert specified code:')."&nbsp;<select style=\"width: 150px;\" onchange=\"document.getElementById(\'form\').text.value+=this.options[this.selectedIndex].value;\"> \\";

        foreach ($language as $key_ => $value_)
            $view .= "<option value=\"[code=".$key_."][/code]\">".$value_."</option>";
        $view .= "</select>');
                  </script>
                  <textarea name=\"".$this->id."\" cols=\"100\" rows=\"20\" style=\"width: 700px;\">".$this->value."</textarea>";

        $view .= "<br /><a href=\"http://www.w3.org/MarkUp/Guide/\">"._('Need help?')."</a> - ".sprintf(
        _('Authorized (X)HTML tags: <i>%s</i>. For quotting use <i>%s</i>.'), 
        'p, ul, li, strong, span, h3, a, img', 'p class="quote"');
        
        return $view;
    }

    function verifyText($txt)
    {
        $strip = strip_tags($txt, '<p><ul><li><strong><span><h3><a><img>');
        
        if ($strip == $txt)
            return $strip;
        else
            return FALSE;
    }

    function colorizeCode($txt)
    {
        function code_parse($code)
        {
            $lang = $code[1];
            $txt = $code[2];
        
            // Colorize the code
            global $basedir;
            require($basedir.'/inc/data/language.array.php');
            if(array_key_exists($lang, $language))
            {
                require($basedir.'/inc/libs/geshi.php');
                if (file_exists($basedir.'/inc/libs/geshi/'.$lang.'.php'))
                {
                    $geshi = new GeSHi($txt, $lang);
                    $geshi->enable_line_numbers(GESHI_FANCY_LINE_NUMBERS, 2);
                    $geshi->set_line_style('background: #fcfcfc;', 'background: #f0f0f0;');
                    $geshi->set_tab_width(4);
                    return '<strong>Code '.$language[$lang].'</strong><div style="margin-left: 20px;">'.$geshi->parse_code().'</div>';
                }
                else
                    return '<strong>Code '.$lang.'</strong><br />'.$txt;
            }
            else
                return '<strong>Code '.$lang.'</strong><br />'.$txt;
        }

        $txt = preg_replace_callback('#\[code=(.+?)\](.+?)\[/code\]#si','code_parse', $txt);
        $txt = str_replace(' :()', '<img src="/public/images/icons/stock/emoticons/stock_smiley-22.png" alt=":()" />', $txt);
        $txt = str_replace(' :)', '<img src="/public/images/icons/stock/emoticons/stock_smiley-1.png" alt=":)" />', $txt);
        $txt = str_replace(' ;)', '<img src="/public/images/icons/stock/emoticons/stock_smiley-3.png" alt=";)" />', $txt);
        $txt = str_replace(' :(', '<img src="/public/images/icons/stock/emoticons/stock_smiley-4.png" alt=":(" />', $txt);
        $txt = str_replace(' :o', '<img src="/public/images/icons/stock/emoticons/stock_smiley-5.png" alt=":o" />', $txt);
        $txt = str_replace(' :D', '<img src="/public/images/icons/stock/emoticons/stock_smiley-6.png" alt=":D" />', $txt);
        $txt = str_replace(' :|', '<img src="/public/images/icons/stock/emoticons/stock_smiley-8.png" alt=":|" />', $txt);
        $txt = str_replace(' :/', '<img src="/public/images/icons/stock/emoticons/stock_smiley-9.png" alt=":/" />', $txt);
        $txt = str_replace(' :P', '<img src="/public/images/icons/stock/emoticons/stock_smiley-10.png" alt=":P" />', $txt);
        $txt = str_replace(" :'(", '<img src="/public/images/icons/stock/emoticons/stock_smiley-11.png" alt=":\'(" />', $txt);
        $txt = str_replace(' :S', '<img src="/public/images/icons/stock/emoticons/stock_smiley-17.png" alt=":S" />', $txt);
        $txt = str_replace(' 8)', '<img src="/public/images/icons/stock/emoticons/stock_smiley-25.png" alt="8)" />', $txt);
        return nl2br($txt);
    }
}
?>