<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2014 Erwan Briand <erwan@codingteam.net>
//
//   This program is free software: you can redistribute it and/or modify it
//   under the terms of the GNU Affero General Public License as published by
//   the Free Software Foundation, version 3 only.
//
//   This program is distributed in the hope that it will be useful, but
//   WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY
//   or FITNESS FOR A PARTICULAR PURPOSE. See the GNU Affero General Public
//   License for more details.
//
//   You should have received a copy of the GNU Affero General Public License
//   along with this program. If not, see <http://www.gnu.org/licenses/>.

/**
 * @file
 * This file contains the Textview class
 *
 * Get a textarea (with optional Javascript content).
 * Parse texts for CodingTeam.
 */


/* The following two lines are ugly, yes.
 * But, it's the more "sexy" way to do what I want to do:
 * allow users to click a line number for each code posted
 * on a page and avoid conflicts.
 */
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
     *   If TRUE, don't show the toolbar.
     * @param $tiny (optional)
     *   If TRUE, show a tiny textarea.
     * @return
     *   The pretty textarea.
     */
    function loadView ($value, $check=TRUE, $serious=FALSE, $tiny=FALSE)
    {
        $this->value = $value;
        $this->id = 'text';

        // Include programming languages list
        require(CT_BASEDIR.'/inc/data/language.php');

        // Require functions.js
        // If Javascript is disabled, this functions are not shown to the user
        $view = "<span class=\"text_minus\"><script type='text/javascript'>
                    document.write('".i18n('Insert specified code:')."&nbsp;<select style=\"width: 150px;margin-right: 50px;\" onchange=\"insert_in_textarea(this.options[this.selectedIndex].value, \'</code>\');\"> \\";
        foreach ($language as $key_ => $value_)
            $view .= "<option value=\"&lt;code=".$key_."&gt;\">".$value_."</option>";
        $view .= "</select>');
                  </script>
                  <label style=\"display: inline-block;\"><input type=\"checkbox\" name=\"allow_nl2br\" value=\"TRUE\" ".( ($check) ? 'checked="checked"' : '' )." />&nbsp;".i18n('Allow automatic line breaks')."</label>
                  </span>
                  <textarea name=\"".$this->id."\" cols=\"100\" ".(($tiny) ? 'rows="5"' : 'rows="20"')." style=\"width: 98%;\">".$this->value."</textarea>
                  <br />
                  <span class=\"text_minus\">".i18n('Authorized (X)HTML tags: %(markups)s.', array('markups' => '<em>a, img, abbr, blockquote, code, ul, ol, li, h3, h4, p, br, hr, strong, em, pre, sub, sup, table, caption, thead, tr, th, tfoot, tbody, td</em>'))."</span>";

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
    function prepare($txt, $nl2br=TRUE, $is_wiki=FALSE)
    {
        global $allow_nl2br;
        $allow_nl2br = (bool)$nl2br;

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
                if (!empty($code[2]))
                {
                    $lang = $code[1];
                    $txt = $code[2];

                    require(CT_BASEDIR.'/inc/data/language.php');
                    if(array_key_exists($lang, $language) &&
                       file_exists(CT_BASEDIR.'/inc/libs/geshi/'.$lang.'.php'))
                        $lang = $lang;
                    else
                        $lang = 'text';
                }
                else
                {
                    $txt = $code[1];
                    $lang = 'text';
                }

                global $textview_number_of_code_in_this_page;
                $textview_number_of_code_in_this_page ++;
                $hash = $textview_number_of_code_in_this_page;

                global $allow_nl2br;
                if ($allow_nl2br)
                {
                    $cleantxt = '';
                    foreach (explode("\n", $txt) as $line)
                    {
                        $line = str_replace("\r", '', $line);

                        if (mb_substr($line, -6, mb_strlen($line)) == '<br />')
                            $cleantxt .= mb_substr($line, 0, -6)."\n";
                        else
                            $cleantxt .= $line."\n";
                    }

                    $cleantxt = mb_substr($cleantxt, 0, -1);
                }
                else
                    $cleantxt = $txt;

                $link = array($_SERVER['REQUEST_URI'], 'c'.$hash);
                $code = HTMLSourceView($cleantxt, $lang, FALSE, $link, TRUE);

                return $code;
            }
        }

        // Add automatic line breaks and correct uggly known errors
        if ($allow_nl2br)
        {
            $txt = nl2br($txt);
            $arr0 = array('<ol><br />', '</li><br />', '</ol><br />', '<ul><br />', '</ul><br />', '<table><br />', '</table><br />', '<thead><br />', '</thead><br />','<tr><br />',  '</tr><br />', '<tfoot><br />', '</tfoot><br />', '<tbody><br />', '</tbody><br />', '</h3><br />', '</h4><br />');
            $arr1 = array('<ol>', '</li>', '</ol>', '<ul>', '</ul>', '<table>', '</table>', '<thead>', '</thead>', '<tr>', '</tr>', '<tfoot>', '</tfoot>', '<tbody>', '</tbody>', '</h3>', '</h4>');
            $txt = str_replace($arr0, $arr1, $txt);
        }

        // Match all `code` markups. Their HTML is generated by CodingTeam
        // (GeSHi), so it is kept apart from the user's HTML while that one
        // is cleaned, and put back afterwards.
        global $textview_code_blocks;
        $textview_code_blocks = array();
        $code_token = 'ctcode'.bin2hex(random_bytes(8)).'x';

        $store_code = function ($code) use ($code_token)
        {
            global $textview_code_blocks;
            $textview_code_blocks[] = code_parse($code);
            return $code_token.(count($textview_code_blocks) - 1).'x';
        };

        $txt = preg_replace_callback('#\<code>(.+?)\</code\>#si', $store_code, $txt);
        $txt = preg_replace_callback('#\<code=(.+?)\>(.+?)\</code\>#si', $store_code, $txt);

        // Removing markups if not in list.
        $allowed_tags = array('a', 'img', 'abbr', 'blockquote', 'code', 'ul', 'ol', 'li',
                              'h3', 'h4', 'p', 'br', 'hr', 'strong', 'em', 'pre', 'sub', 'sup',
                              'table', 'caption', 'thead', 'tr', 'th', 'tfoot', 'tbody', 'td');

        // Show as text all markups that are not in the allowed list
        $txt = preg_replace_callback('!<\s*(/)?\s*([a-zA-Z0-9]+)[^>]*>!',
            function ($m) use ($allowed_tags)
            {
                if (in_array(strtolower($m[2]), $allowed_tags))
                    return $m[0];

                return htmlspecialchars($m[0], ENT_NOQUOTES);
            }, $txt);

        // Keep only known safe attributes (whitelist)
        $txt = self::sanitize($txt, $allowed_tags);

        // Put back the code blocks
        $txt = preg_replace_callback('#'.$code_token.'([0-9]+)x#',
            function ($m)
            {
                global $textview_code_blocks;
                return $textview_code_blocks[(int)$m[1]] ?? '';
            }, $txt);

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
                    if (preg_match('/^(([A-Z]{1}[a-z]+){2,})$/D', $arg[1]))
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

                if (mb_substr($arg[0], 0, 4) == '<h4>' && array_key_exists(count($menu) - 1, $menu))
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


    /**
     * Sanitize
     *
     * Parse the HTML written by an user and keep only the allowed elements
     * and attributes. Links and images may only point to http(s), mailto or
     * relative URLs.
     * @param $html
     *   The HTML fragment.
     * @param $allowed_tags
     *   The list of allowed elements.
     * @return
     *   The cleaned HTML fragment.
     */
    public static function sanitize($html, $allowed_tags)
    {
        $allowed_attributes = array('a'    => array('href', 'title'),
                                    'img'  => array('src', 'alt', 'title',
                                                    'width', 'height'),
                                    'abbr' => array('title'),
                                    'td'   => array('colspan', 'rowspan'),
                                    'th'   => array('colspan', 'rowspan'),
                                    'ol'   => array('start'));
        $url_attributes = array('href', 'src');

        if (trim($html) === '')
            return $html;

        $doc = new DOMDocument('1.0', 'UTF-8');
        $loaded = $doc->loadHTML('<?xml encoding="UTF-8"?><div>'.$html.'</div>',
                                 LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD |
                                 LIBXML_NOERROR | LIBXML_NOWARNING |
                                 LIBXML_NONET);
        $root = $doc->getElementsByTagName('div')->item(0);
        if (!$loaded || !$root)
            return htmlspecialchars($html, ENT_NOQUOTES);

        $clean = function ($node) use (&$clean, $allowed_tags,
                                        $allowed_attributes, $url_attributes)
        {
            $children = array();
            foreach ($node->childNodes as $child)
                $children[] = $child;

            foreach ($children as $child)
            {
                if ($child instanceof DOMElement)
                {
                    $name = strtolower($child->nodeName);

                    if (in_array($name, array('script', 'style', 'iframe',
                                              'object', 'embed', 'svg',
                                              'math', 'template')))
                    {
                        $node->removeChild($child);
                        continue;
                    }

                    $clean($child);

                    if (!in_array($name, $allowed_tags))
                    {
                        // Unknown element: keep its content only
                        while ($child->firstChild)
                            $node->insertBefore($child->firstChild, $child);
                        $node->removeChild($child);
                        continue;
                    }

                    $keep = $allowed_attributes[$name] ?? array();
                    $attributes = array();
                    foreach ($child->attributes as $attribute)
                        $attributes[] = $attribute->nodeName;

                    foreach ($attributes as $attribute)
                    {
                        $value = $child->getAttribute($attribute);
                        $attr = strtolower($attribute);

                        if (!in_array($attr, $keep))
                            $child->removeAttribute($attribute);
                        elseif (in_array($attr, $url_attributes) &&
                                !self::isSafeURL($value))
                            $child->removeAttribute($attribute);
                    }
                }
                elseif ($child instanceof DOMComment ||
                        $child instanceof DOMProcessingInstruction)
                    $node->removeChild($child);
            }
        };

        $clean($root);

        $out = '';
        foreach ($root->childNodes as $child)
            $out .= $doc->saveHTML($child);

        return $out;
    }


    /**
     * Is safe URL
     *
     * Check that an URL written by an user cannot run Javascript.
     * @param $url
     *   The URL.
     * @return
     *   TRUE for http(s), mailto, ftp and relative URLs.
     */
    public static function isSafeURL($url)
    {
        // Browsers ignore control characters and spaces inside the scheme
        $url = preg_replace('/[\x00-\x20\x7F]+/', '', html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        if (!preg_match('/^([a-zA-Z][a-zA-Z0-9+.-]*):/', $url, $scheme))
            return TRUE;

        return in_array(strtolower($scheme[1]), array('http', 'https', 'mailto', 'ftp'));
    }
}
?>