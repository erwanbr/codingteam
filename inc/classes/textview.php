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

/**
 * @file
 * This file contains the Textview class
 *
 * Get a textarea (with optional Javascript content).
 * Parse texts for CodingTeam.
 */

// The following two lines are ugly, yes.
// But, it's the more "sexy" way to do what I want to do:
// allow users to click a line number for each code posted
// on a page and avoid conflicts.
global $textview_number_of_code_in_this_page;
$textview_number_of_code_in_this_page = 0;

/**
 * Textview class
 */
class Textview {
    private $value, $id;


    /**
     * Load the view
     *
     * Generate a pretty textarea with optional Javascript content.
     * @param $value
     *   The content of the textarea.
     * @param $check
     *   If TRUE, allow_nl2br is checked.
     * @param $serious (optional)
     *   If TRUE, don't show the toolbar
     * @return
     *   The pretty textarea.
     */
    function loadView ($value, $check=TRUE, $serious=FALSE)
    {
        $this->value = $value;
        $this->id = 'text';

        // Include programming languages list
        global $basedir;
        require($basedir.'/inc/data/language.php');

        // Require functions.js
        // If Javascript is disabled, this functions are not shown to the user
        $view = (( !$serious ) ? "<script type='text/javascript' src='public/functions.js'></script>" : '' ). "
                 <script type='text/javascript'>
                    document.write('".i18n('Insert specified code:')."&nbsp;<select style=\"width: 150px;margin-right: 50px;\" onchange=\"document.getElementById(\'form\').text.value+=this.options[this.selectedIndex].value;\"> \\";
        foreach ($language as $key_ => $value_)
            $view .= "<option value=\"&lt;code=".$key_."&gt;&lt;/code&gt;\">".$value_."</option>";
        $view .= "</select>');
                  </script>
                  <label><input type=\"checkbox\" name=\"allow_nl2br\" value=\"TRUE\" ".( ($check) ? 'checked="checked"' : '' )." />&nbsp;".i18n('Allow automatic line breaks')."</label>
                  <textarea name=\"".$this->id."\" cols=\"100\" rows=\"20\" style=\"width: 98%;\">".$this->value."</textarea>
                  <br /><a href=\"http://www.w3.org/MarkUp/Guide/\">".i18n('Need help?')."</a> - ".i18n('Authorized (X)HTML tags: %(markups)s.', array('markups' => '<em>a, img, acronym, blockquote, code, ul, ol, li, h3, h4, p, br, hr, strong, em, pre, span, div, sub, sup, table, thead, tr, th, tfoot, tbody, td</em>'));

        return $view;
    }


    /**
     * Prepare
     *
     * Parse users's HTML
     * @param $txt
     *   The text that have to be prepared.
     * @param $allow_nl2br (optional)
     *   The nl2br rule.
     * @param $is_wiki (optional)
     *   TRUE if the text is from a wiki.
     * @return
     *   The safe text.
     */
    function prepare($txt, $allow_nl2br=TRUE, $is_wiki=FALSE)
    {
        if (!function_exists('code_parse'))
        {

            /**
             * Code parse
             *
             * Use GESHI to colorize the code
             * @param $code
             *   The code.
             * @return
             *   The colorized code.
             */
            function code_parse($code)
            {
                global $basedir;
                require($basedir.'/inc/data/language.php');
                require_once($basedir.'/inc/libs/geshi.php');

                if (!empty($code[2]))
                {
                    $lang = $code[1];
                    $txt = $code[2];
        
                    // Colorize the code
                    if(array_key_exists($lang, $language) && file_exists($basedir.'/inc/libs/geshi/'.$lang.'.php'))
                        $geshi = new GeSHi($txt, $lang);
                    else
                        $geshi = new GeSHi($code[1], 'text');
                }
                else
                    $geshi = new GeSHi($code[1], 'text');

                $geshi->enable_line_numbers(GESHI_NO_LINE_NUMBERS, 2);
                $_code = $geshi->parse_code();

                global $textview_number_of_code_in_this_page;
                $textview_number_of_code_in_this_page ++;
                $hash = $textview_number_of_code_in_this_page;
/*
                $code_ = explode("\n", $_code);
                $code = '<table style="width: 100%;border-top: 1px #ccc solid;border-left: 1px #ccc solid;margin-top: 10px;margin-bottom: 10px;overflow: auto;display: block;">';
                $i = 1;
                foreach ($code_ as $line)
                {
                    if ($i & 1)
                        $color = '#F0FFFF';
                    else
                        $color = '#FFF0F5';

                    $code .= '<tr id="'.$hash.'-line-'.$i.'"><td style="width: 1%;background: #FAF0E6;border-right: 1px #ccc solid;text-align: right;"><a href="'.$_SERVER['REQUEST_URI'].'#'.$hash.'-line-'.$i.'">'.$i.'</a></td><td style="padding-left: 10px;background: '.$color.';"><pre>'.$line.'</pre></td></tr>';

                    $i ++;
                }
                $code .= '</table>';
*/

                $code_ = explode("\n", $_code);
                $code_future = '';
                $code = '<table style="width: 100%;border-top: 1px #ccc solid;border-left: 1px #ccc solid;margin-top: 10px;margin-bottom: 10px;"><tr><td style="padding: 0;width: 1%;"><table>';
                $i = 1;
                foreach ($code_ as $line)
                {
                    if ($i & 1)
                        $color = '#F0FFFF';
                    else
                        $color = '#FFF0F5';

                    $code .= '<tr id="c'.$hash.'-line-'.$i.'"><td style="width: 100%;background: #FAF0E6;border-right: 1px #ccc solid;text-align: right;"><a href="'.$_SERVER['REQUEST_URI'].'#c'.$hash.'-line-'.$i.'">'.$i.'</a></td></tr>';
                    $code_future .= '<tr><td style="padding-left: 10px;background: '.$color.';"><pre>'.$line.'</pre></td></tr>';

                    $i ++;
                }
                $code .= '</table></td><td style="padding: 0;width: 99%;"><table style="width: 100%;overflow: auto;">'.$code_future.'</table></td></tr></table>';

                return $code;
            }
        }

        // Match all `code` markups
        $txt = preg_replace_callback('#\<code>(.+?)\</code\>#si','code_parse', $txt);
        $txt = preg_replace_callback('#\<code=(.+?)\>(.+?)\</code\>#si','code_parse', $txt);

        // Removing markups if not in list.
        $allowed_tags = array('a', 'img', 'acronym', 'blockquote', 'code', 'ul', 'ol', 'li',
                              'h3', 'h4', 'p', 'br', 'hr', 'strong', 'em', 'pre', 'span', 'div',
                              'sub', 'sup', 'table', 'thead', 'tr', 'th', 'tfoot', 'tbody', 'td');

        // Edit all markups that are not in the allowed list
        preg_match_all('!<\s*(/)?\s*([a-zA-Z0-9]+)[^>]*>!', $txt, $all_tags);
        array_shift($all_tags);
        $slashes = $all_tags[0];
        $all_tags = $all_tags[1];
        foreach ($all_tags as $i => $tag)
            if (!in_array($tag, $allowed_tags))
                $txt = preg_replace('!<(\s*'.$slashes[$i].'\s*'.$tag.'[^>]*)>!', '&lt;'.'$1'.'&gt;', $txt);

        // Delete all attributes listed below
        $all_attributes = "'\\s(onload|onunload|onchange|onsubmit|onreset|onselect|onblur|onfocus|onkeydown|onkeypress|onkeyup|onclick|ondblclick|onmousedown|onmousemove|onmouseover|onmouseout|onmouseup)=(\"|\')(.*?)(\"|\')'i";
        $txt = preg_replace($all_attributes, '', $txt);

        // Smileys
        $txt = str_replace(' :()', '&nbsp;<img src="/public/images/icons/stock/emoticons/stock_smiley-22.png" alt=":()" />', $txt);
        $txt = str_replace(' :)', '&nbsp;<img src="/public/images/icons/stock/emoticons/stock_smiley-1.png" alt=":)" />', $txt);
        $txt = str_replace(' ;)', '&nbsp;<img src="/public/images/icons/stock/emoticons/stock_smiley-3.png" alt=";)" />', $txt);
        $txt = str_replace(' :(', '&nbsp;<img src="/public/images/icons/stock/emoticons/stock_smiley-4.png" alt=":(" />', $txt);
        $txt = str_replace(' :o', '&nbsp;<img src="/public/images/icons/stock/emoticons/stock_smiley-5.png" alt=":o" />', $txt);
        $txt = str_replace(' :D', '&nbsp;<img src="/public/images/icons/stock/emoticons/stock_smiley-6.png" alt=":D" />', $txt);
        $txt = str_replace(' :|', '&nbsp;<img src="/public/images/icons/stock/emoticons/stock_smiley-8.png" alt=":|" />', $txt);
        $txt = str_replace(' :/', '&nbsp;<img src="/public/images/icons/stock/emoticons/stock_smiley-9.png" alt=":/" />', $txt);
        $txt = str_replace(' :P', '&nbsp;<img src="/public/images/icons/stock/emoticons/stock_smiley-10.png" alt=":P" />', $txt);
        $txt = str_replace(" :'(", '&nbsp;<img src="/public/images/icons/stock/emoticons/stock_smiley-11.png" alt=":\'(" />', $txt);
        $txt = str_replace(' :S', '&nbsp;<img src="/public/images/icons/stock/emoticons/stock_smiley-17.png" alt=":S" />', $txt);
        $txt = str_replace(' 8)', '&nbsp;<img src="/public/images/icons/stock/emoticons/stock_smiley-25.png" alt="8)" />', $txt);

        // Add automatic line breaks and uggly correct known errors
        if ($allow_nl2br)
        {
            $txt = nl2br($txt);
            $arr0 = array('<ol><br />', '</li><br />', '</ol><br />', '<ul><br />', '</ul><br />', '<table><br />', '</table><br />', '<thead><br />', '</thead><br />','<tr><br />',  '</tr><br />', '<tfoot><br />', '</tfoot><br />', '<tbody><br />', '</tbody><br />', '</h3><br />', '</h4><br />');
            $arr1 = array('<ol>', '</li>', '</ol>', '<ul>', '</ul>', '<table>', '</table>', '<thead>', '</thead>', '<tr>', '</tr>', '<tfoot>', '</tfoot>', '<tbody>', '</tbody>', '</h3>', '</h4>');
            $txt = str_replace($arr0, $arr1, $txt);
        }

        //Special rules if the text is a page from a wiki
        if ($is_wiki)
        {
            // Set the name of the project
            global $projectdbname;
            $projectdbname = $is_wiki;

            /**
             * Wiki parse
             *
             * Treatment for forced wiki link via [wiki=PageName Link name]
             * @param $arg
             *   The text matched by preg_replace_callback.
             * @return
             *   The link.
             */
            function wiki_parse($arg)
            {
                global $projectdbname;

                if ($arg[0][0] == '!')
                    return mb_substr($arg[0], 1);
                else
                    if (ereg("^(([A-Z]{1}[a-z]+){2,})$", $arg[1]))
                        return $arg[0][0].'<a href="project/'.$projectdbname.'/doc/'.$arg[1].'">'.$arg[3].'</a>';
                    else
                        return $arg[0];
            }
            $txt = preg_replace_callback('#[^.]\[wiki=(([A-Z]{1}[a-z]+){2,})\s(.+?)\]#s', 'wiki_parse', $txt);

            /**
             * Wiki parse automatic
             *
             * Treatment for automatic wiki link via Pagename
             * @param $arg
             *   The text matched by preg_replace_callback.
             * @return
             *   The link.
             */
            function wiki_parse_automatic($arg)
            {
                global $projectdbname;

                if ($arg[0][0] == '!')
                    return mb_substr($arg[0], 1);
                elseif ($arg[0][0] == '/')
                    return $arg[0][0].$arg[1];
                else
                    return $arg[0][0].'<a href="project/'.$projectdbname.'/doc/'.$arg[1].'">'.$arg[1].'</a>';
            }
            $txt = preg_replace_callback('#[^.](([A-Z]{1}[a-z]+){2,})#s', 'wiki_parse_automatic', $txt);

            // Generate the menu with <h3>/<h4>
            global $menu, $i;
            $menu = array();
            $i = 0;

            /**
             * Generate the menu
             *
             * Use all the h3 and h4 of the text to generate a menu
             * @param $arg
             *   The text matched by preg_replace_callback.
             * @return
             *   The menu.
             */
            function gen_menu($arg)
            {
                global $menu, $i;

                if (mb_substr($arg[0], 0, 4) == '<h4>')
                    $id = array_push($menu[count($menu) - 1][1], $arg[1]);
                else
                    $id = array_push($menu, array($arg[1] , array()));

                if (mb_substr($arg[0], 0, 4) == '<h3>')
                    $return = '<h3 id="title-'.$id.'">'.$arg[1].'</h3>';
                else
                {
                    $return = '<h4 id="subtitle-'.$i.'">'.$arg[1].'</h4>';
                    $i ++;
                }
                
                return $return;
            }
            $txt = preg_replace_callback('#<h[4|3]>(.+?)</h[4|3]>#s', 'gen_menu', $txt);

            return array('menu' => $menu, 'content' => $txt);
        }
        else
            return $txt;
    }
}
?>