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
 * Get a Markdown textarea and render the texts written by the users.
 *
 * Texts are written in Markdown (CommonMark-like, rendered by Parsedown).
 * Code blocks (```lang) are highlighted by GeSHi.
 *
 * Texts written before Markdown contain a subset of HTML and <code=lang>
 * blocks: Markdown allows inline HTML, so they are rendered by the same
 * engine. Whatever the source, the HTML that comes out is cleaned with a
 * whitelist of elements and attributes before being shown.
 */

require_once(CT_BASEDIR.'/inc/libs/parsedown/Parsedown.php');


/**
 * Parsedown for CodingTeam
 *
 * The page already uses <h1> and <h2>: Markdown titles start at <h3>.
 */
class CodingTeamParsedown extends Parsedown {
    protected function blockHeader($Line)
    {
        return self::shiftTitle(parent::blockHeader($Line));
    }

    protected function blockSetextHeader($Line, ?array $Block = null)
    {
        return self::shiftTitle(parent::blockSetextHeader($Line, $Block));
    }

    private static function shiftTitle($Block)
    {
        if (isset($Block['element']['name']) &&
            preg_match('/^h([1-6])$/D', $Block['element']['name'], $m))
            $Block['element']['name'] = 'h'.min(6, (int)$m[1] + 2);

        return $Block;
    }
}


/**
 * Textview class
 */
class Textview {

    /** Value of allow_nl2br for a text written in Markdown. Texts written
     * before Markdown keep 0 or 1 (automatic line breaks) and HTML. */
    const FORMAT_MARKDOWN = 2;

    /** Longest text the preview renders */
    const PREVIEW_MAX_LENGTH = 200000;

    /** Elements kept in the rendered HTML */
    const ALLOWED_TAGS = array('a', 'img', 'abbr', 'blockquote', 'code', 'ul',
                               'ol', 'li', 'h3', 'h4', 'h5', 'h6', 'p', 'br',
                               'hr', 'strong', 'em', 'del', 'pre', 'sub',
                               'sup', 'table', 'caption', 'thead', 'tr', 'th',
                               'tfoot', 'tbody', 'td');

    /** Elements allowed in texts written before Markdown */
    const LEGACY_TAGS = array('a', 'img', 'abbr', 'blockquote', 'code', 'ul',
                              'ol', 'li', 'h3', 'h4', 'p', 'br', 'hr',
                              'strong', 'em', 'pre', 'sub', 'sup', 'table',
                              'caption', 'thead', 'tr', 'th', 'tfoot',
                              'tbody', 'td');

    /** Short names accepted after ``` and their GeSHi language */
    const LANGUAGE_ALIASES = array('c++' => 'cpp', 'cs' => 'csharp',
                                   'c#' => 'csharp', 'h' => 'c',
                                   'hpp' => 'cpp', 'html' => 'html5',
                                   'htm' => 'html5', 'js' => 'javascript',
                                   'json' => 'javascript',
                                   'ts' => 'javascript',
                                   'typescript' => 'javascript',
                                   'py' => 'python', 'python3' => 'python',
                                   'rb' => 'ruby', 'sh' => 'bash',
                                   'shell' => 'bash', 'zsh' => 'bash',
                                   'console' => 'bash', 'yml' => 'yaml',
                                   'patch' => 'diff', 'makefile' => 'make',
                                   'pl' => 'perl', 'rs' => 'rust',
                                   'kt' => 'kotlin', 'golang' => 'go',
                                   'vb' => 'vbnet', 'plain' => 'text',
                                   'txt' => 'text', 'plaintext' => 'text',
                                   'md' => 'text', 'markdown' => 'text',
                                   'conf' => 'ini');

    /** Number of code blocks already shown on this page (line anchors) */
    private static $code_blocks_count = 0;

    /** TRUE once a text written before Markdown was converted for edition */
    private static $converted = FALSE;

    /** Languages of the current project, listed first in the editor */
    private $project_languages = array();


    /**
     * Set project languages
     *
     * List the languages of a project first in the code block menu.
     * @param $languages
     *   The languages of the project, as stored (keys separated by spaces).
     */
    function setProjectLanguages($languages)
    {
        $known = self::getLanguages();
        $this->project_languages = array();

        foreach (preg_split('/\s+/', (string)$languages, -1, PREG_SPLIT_NO_EMPTY) as $key)
            if (array_key_exists($key, $known))
                $this->project_languages[$key] = $known[$key];
    }


    /**
     * Load the view
     *
     * Generate a Markdown textarea with a toolbar and a preview.
     * @param $value
     *   The content of the textarea (Markdown), already escaped for HTML.
     * @param $check (optional)
     *   Unused, kept for compatibility.
     * @param $serious (optional)
     *   Unused, kept for compatibility.
     * @param $tiny (optional)
     *   If TRUE, show a tiny textarea.
     * @return
     *   The editor.
     */
    function loadView ($value, $check=TRUE, $serious=FALSE, $tiny=FALSE)
    {
        $languages = self::getLanguages();
        uasort($languages, 'strnatcasecmp');

        $buttons = array(array('bold', 'fa-bold', i18n('Bold'), 'Ctrl+B'),
                         array('italic', 'fa-italic', i18n('Italic'), 'Ctrl+I'),
                         array('strike', 'fa-strikethrough', i18n('Strikethrough'), ''),
                         array('title', 'fa-heading', i18n('Title'), ''),
                         array('link', 'fa-link', i18n('Link'), 'Ctrl+K'),
                         array('image', 'fa-image', i18n('Image'), ''),
                         array('ul', 'fa-list-ul', i18n('List'), ''),
                         array('ol', 'fa-list-ol', i18n('Numbered list'), ''),
                         array('quote', 'fa-quote-right', i18n('Quote'), ''),
                         array('code', 'fa-terminal', i18n('Inline code'), ''),
                         array('table', 'fa-table', i18n('Table'), ''),
                         array('hr', 'fa-minus', i18n('Horizontal line'), ''));

        $view = '<span class="mdeditor">';

        if (self::$converted)
            $view .= '<span class="box info mdeditor_notice">'.
                     i18n('This text was written before Markdown and has been converted: check it before saving.').
                     '</span>';

        $view .= '<span class="mdeditor_toolbar" hidden="hidden">'.
                 '<span class="mdeditor_tabs">'.
                 '<button type="button" class="mdeditor_tab mdeditor_tab_active" data-tab="write">'.
                 i18n('Write').'</button>'.
                 '<button type="button" class="mdeditor_tab" data-tab="preview">'.
                 i18n('Preview').'</button></span>'.
                 '<span class="mdeditor_buttons">';

        foreach ($buttons as $button)
            $view .= '<button type="button" class="mdeditor_button" '.
                     'data-md="'.$button[0].'" title="'.$button[2].
                     (($button[3]) ? ' ('.$button[3].')' : '').'">'.
                     '<i class="fas '.$button[1].' fa-fw"></i></button>';

        $view .= '<select class="mdeditor_lang" title="'.
                 i18n('Insert a code block').'">'.
                 '<option value="">'.i18n('Code block…').'</option>';

        $option = function ($key, $name)
        {
            return '<option value="'.htmlspecialchars($key).'">'.
                   htmlspecialchars($name).'</option>';
        };

        if ($this->project_languages)
        {
            // Languages of the project first, then all the others
            $view .= '<optgroup label="'.i18n('Languages of the project').'">';
            foreach ($this->project_languages as $key => $name)
                $view .= $option($key, $name);
            $view .= '</optgroup><optgroup label="'.i18n('Other languages').'">';
            foreach ($languages as $key => $name)
                if (!isset($this->project_languages[$key]))
                    $view .= $option($key, $name);
            $view .= '</optgroup>';
        }
        else
            foreach ($languages as $key => $name)
                $view .= $option($key, $name);

        $view .= '</select></span></span>';

        $view .= '<textarea name="text" class="mdeditor_text" cols="100" '.
                 (($tiny) ? 'rows="6"' : 'rows="20"').' style="width: 98%;">'.
                 $value.'</textarea>'.
                 // Some forms count their fields: keep the one of the old
                 // "automatic line breaks" checkbox.
                 '<input type="hidden" name="allow_nl2br" value="'.self::FORMAT_MARKDOWN.'" />'.
                 '<span class="mdeditor_preview usertextcontent" hidden="hidden" '.
                 'data-empty="'.i18n('Nothing to preview.').'" '.
                 'data-error="'.i18n('The preview is not available.').'"></span>';

        $view .= '<span class="text_minus mdeditor_help">'.
                 i18n('Formatting with %(markdown)s: %(examples)s.',
                      array('markdown' => '<a href="https://commonmark.org/help/" '.
                                          'rel="noopener noreferrer" target="_blank">Markdown</a>',
                            'examples' => '<code>**'.i18n('bold').'**</code>, '.
                                          '<code>*'.i18n('italic').'*</code>, '.
                                          '<code>[link](https://…)</code>, '.
                                          '<code>- '.i18n('list').'</code>, '.
                                          '<code>```php</code>')).
                 '</span></span>'.
                 '<script type="text/javascript" src="public/textview-func.js" defer="defer"></script>';

        return $view;
    }


    /**
     * For edition
     *
     * Get a stored text ready to be edited: texts written before Markdown
     * are converted to Markdown.
     * @param $txt
     *   The stored text.
     * @param $format
     *   The stored value of allow_nl2br.
     * @return
     *   The Markdown text (not escaped).
     */
    public static function forEdition($txt, $format)
    {
        if ((int)$format === self::FORMAT_MARKDOWN || trim((string)$txt) === '')
            return (string)$txt;

        self::$converted = TRUE;
        return self::legacyToMarkdown((string)$txt, (bool)$format);
    }


    /**
     * Get languages
     *
     * @return
     *   The languages known by GeSHi, as an array id => name.
     */
    public static function getLanguages()
    {
        static $languages = NULL;

        if ($languages === NULL)
        {
            require(CT_BASEDIR.'/inc/data/language.php');
            $languages = $language;
        }

        return $languages;
    }


    /**
     * Get GeSHi language
     *
     * @param $lang
     *   The language written by the user after ``` or in <code=lang>.
     * @return
     *   A language GeSHi knows, or 'text'.
     */
    public static function getGeshiLanguage($lang)
    {
        $lang = strtolower(trim((string)$lang));
        $lang = self::LANGUAGE_ALIASES[$lang] ?? $lang;

        if (preg_match('/^[a-z0-9_-]+$/D', $lang) &&
            array_key_exists($lang, self::getLanguages()) &&
            file_exists(CT_BASEDIR.'/inc/libs/geshi/geshi/'.$lang.'.php'))
            return $lang;

        return 'text';
    }


    /**
     * Highlight
     *
     * Use GeSHi to colorize a code block.
     * @param $code
     *   The code.
     * @param $lang
     *   The language written by the user.
     * @return
     *   The colorized code (HTML generated by CodingTeam).
     */
    public static function highlight($code, $lang)
    {
        self::$code_blocks_count ++;

        $url = htmlspecialchars($_SERVER['REQUEST_URI'] ?? '', ENT_QUOTES);
        $link = array($url, 'c'.self::$code_blocks_count);

        return HTMLSourceView(rtrim($code, "\n"), self::getGeshiLanguage($lang),
                              FALSE, $link, TRUE, 1);
    }


    /**
     * Prepare
     *
     * Render a text written by an user.
     * @param $txt
     *   The text that have to be prepared.
     * @param $format (optional)
     *   The stored value of allow_nl2br: FORMAT_MARKDOWN for a Markdown
     *   text, else a text written before Markdown (HTML), with automatic
     *   line breaks if TRUE.
     * @param $is_wiki (optional)
     *   The name of the project if the text is a page from a wiki.
     * @param $options (optional)
     *   For a Markdown text: 'breaks' (FALSE: a single line break does not
     *   break the line, as in a README) and 'base' (see rebaseURLs()).
     * @return
     *   The safe HTML, or for a wiki an array with the menu and the content.
     */
    function prepare($txt, $format=self::FORMAT_MARKDOWN, $is_wiki=FALSE,
                     $options=array())
    {
        $txt = str_replace(array("\r\n", "\r"), "\n", (string)$txt);

        // The code blocks are colorized apart, and put back once the HTML
        // is cleaned.
        $code_blocks = array();
        $code_token = 'ctcode'.bin2hex(random_bytes(8)).'x';
        $store_code = function ($html) use (&$code_blocks, $code_token)
        {
            $code_blocks[] = $html;
            return $code_token.(count($code_blocks) - 1).'x';
        };

        if ((int)$format === self::FORMAT_MARKDOWN)
        {
            // Raw HTML is shown as text and URLs are checked by Parsedown;
            // the output is still cleaned below.
            $parsedown = new CodingTeamParsedown();
            $parsedown->setSafeMode(TRUE);
            $parsedown->setBreaksEnabled($options['breaks'] ?? TRUE);
            $parsedown->setUrlsLinked(TRUE);
            $html = $parsedown->text($txt);

            $html = self::extractCodeBlocks($html, $store_code);
            $html = self::sanitize($html, self::ALLOWED_TAGS);

            if (isset($options['base']))
                $html = self::rebaseURLs($html, $options['base']);
        }
        else
            $html = self::prepareLegacy($txt, (bool)$format, $store_code);

        $menu = array();
        if ($is_wiki)
        {
            $html = self::wikiLinks($html, $is_wiki);
            list($html, $menu) = self::wikiMenu($html);
        }

        // Put back the code blocks (a block alone in a paragraph replaces it)
        $restore = function ($m) use (&$code_blocks)
        {
            return $code_blocks[(int)$m[1]] ?? '';
        };
        $html = preg_replace_callback('#<p>\s*'.$code_token.'([0-9]+)x\s*</p>#',
                                      $restore, $html);
        $html = preg_replace_callback('#'.$code_token.'([0-9]+)x#', $restore, $html);

        if ($is_wiki)
            return array('menu' => $menu, 'content' => $html);

        return $html;
    }


    /**
     * Prepare legacy
     *
     * Render a text written before Markdown: a subset of HTML, with
     * <code>…</code> and <code=lang>…</code> blocks.
     * @param $txt
     *   The text.
     * @param $nl2br
     *   If TRUE, add automatic line breaks.
     * @param $store_code
     *   The function that keeps a colorized block and returns its token.
     * @return
     *   The safe HTML (with the tokens of the code blocks).
     */
    private static function prepareLegacy($txt, $nl2br, $store_code)
    {
        $txt = preg_replace_callback('#<code(?:=([^>]*))?>\n?(.+?)</code>#si',
            function ($m) use ($store_code)
            {
                return $store_code(self::highlight($m[2], $m[1]));
            }, $txt);

        // Add automatic line breaks and correct uggly known errors
        if ($nl2br)
        {
            $txt = nl2br($txt);
            $txt = preg_replace('#(<(?:/?(?:ol|ul|table|thead|tfoot|tbody|tr)|/li|/h[34])>)<br />#i',
                                '$1', $txt);
        }

        // Show as text all markups that are not in the allowed list
        $txt = preg_replace_callback('!<\s*(/)?\s*([a-zA-Z0-9]+)[^>]*>!',
            function ($m)
            {
                if (in_array(strtolower($m[2]), self::LEGACY_TAGS))
                    return $m[0];

                return htmlspecialchars($m[0], ENT_NOQUOTES);
            }, $txt);

        // Keep only known safe attributes (whitelist)
        return self::sanitize($txt, self::LEGACY_TAGS);
    }


    /**
     * Legacy to Markdown
     *
     * Convert a text written before Markdown (HTML) to Markdown, so that it
     * can be edited.
     * @param $txt
     *   The text.
     * @param $nl2br
     *   TRUE if line breaks of the text were line breaks on the page.
     * @return
     *   The Markdown text.
     */
    public static function legacyToMarkdown($txt, $nl2br)
    {
        $txt = str_replace(array("\r\n", "\r"), "\n", (string)$txt);

        // Code blocks become fenced code blocks
        $codes = array();
        $token = 'ctmdcode'.bin2hex(random_bytes(8)).'x';
        $txt = preg_replace_callback('#<code(?:=([^>]*))?>\n?(.+?)</code>#si',
            function ($m) use (&$codes, $token)
            {
                $code = rtrim($m[2], "\n");
                preg_match_all('/`+/', $code, $ticks);
                $len = max(array_merge(array(2), array_map('strlen', $ticks[0]))) + 1;
                $fence = str_repeat('`', $len);
                $lang = preg_replace('/[^a-zA-Z0-9_+#-]/', '', (string)$m[1]);

                $codes[] = $fence.$lang."\n".$code."\n".$fence;
                return "\n\n".$token.(count($codes) - 1)."x\n\n";
            }, $txt);

        if ($nl2br)
            $txt = nl2br($txt, FALSE);

        $doc = self::loadFragment($txt);
        if (!$doc)
            $md = $txt;
        else
        {
            list($doc, $root) = $doc;
            $md = self::nodeToMarkdown($root);
        }

        $md = preg_replace_callback('#[ ]*'.$token.'([0-9]+)x[ ]*#',
            function ($m) use ($codes)
            {
                return "\n\n".($codes[(int)$m[1]] ?? '')."\n\n";
            }, $md);

        $md = preg_replace("/[ \t]+\n/", "\n", $md);
        return trim(preg_replace("/\n{3,}/", "\n\n", $md));
    }


    /**
     * Node to Markdown
     *
     * @param $node
     *   A DOM node of a text written before Markdown.
     * @param $list (optional)
     *   The depth of lists around the node.
     * @return
     *   The Markdown of its children.
     */
    private static function nodeToMarkdown($node, $list=0)
    {
        $md = '';

        foreach ($node->childNodes as $child)
        {
            if ($child instanceof DOMText)
            {
                $text = preg_replace('/[ \t\n]+/', ' ', $child->nodeValue);
                if ($md === '' || substr($md, -1) === "\n")
                    $text = ltrim($text, ' ');
                $md .= self::escapeMarkdown($text);
                continue;
            }

            if (!($child instanceof DOMElement))
                continue;

            $name = strtolower($child->nodeName);
            $inner = function () use ($child, $list)
            {
                return trim(self::nodeToMarkdown($child, $list));
            };

            switch ($name)
            {
                case 'br':
                    $md .= "\n";
                    break;

                case 'p':
                case 'div':
                    $md .= "\n\n".$inner()."\n\n";
                    break;

                case 'strong':
                case 'b':
                    $content = $inner();
                    $md .= ($content !== '') ? '**'.$content.'**' : '';
                    break;

                case 'em':
                case 'i':
                    $content = $inner();
                    $md .= ($content !== '') ? '*'.$content.'*' : '';
                    break;

                case 'h3':
                case 'h4':
                    $md .= "\n\n".(($name == 'h3') ? '# ' : '## ').
                           str_replace("\n", ' ', $inner())."\n\n";
                    break;

                case 'a':
                    $href = $child->getAttribute('href');
                    $content = $inner();
                    if ($href === '' || !self::isSafeURL($href))
                        $md .= $content;
                    elseif ($content === '' || $content === self::escapeMarkdown($href))
                        $md .= '<'.$href.'>';
                    else
                        $md .= '['.$content.']('.self::markdownURL($href).')';
                    break;

                case 'img':
                    $src = $child->getAttribute('src');
                    if ($src !== '' && self::isSafeURL($src))
                        $md .= '!['.self::escapeMarkdown($child->getAttribute('alt')).
                               ']('.self::markdownURL($src).')';
                    break;

                case 'ul':
                case 'ol':
                    $i = (int)($child->getAttribute('start') ?: 1);
                    $items = '';
                    foreach ($child->childNodes as $li)
                    {
                        if (!($li instanceof DOMElement) ||
                            strtolower($li->nodeName) != 'li')
                            continue;

                        $marker = ($name == 'ol') ? ($i++).'. ' : '- ';
                        $content = trim(self::nodeToMarkdown($li, $list + 1));
                        $content = preg_replace("/\n{2,}/", "\n", $content);
                        $content = str_replace("\n", "\n".str_repeat(' ', strlen($marker)), $content);
                        $items .= $marker.$content."\n";
                    }
                    $items = rtrim($items, "\n");
                    if ($list > 0)
                        $md .= "\n".$items."\n";
                    else
                        $md .= "\n\n".$items."\n\n";
                    break;

                case 'blockquote':
                    $content = $inner();
                    $md .= "\n\n> ".str_replace("\n", "\n> ", $content)."\n\n";
                    break;

                case 'pre':
                    $code = rtrim($child->textContent, "\n");
                    $md .= "\n\n```\n".$code."\n```\n\n";
                    break;

                case 'code':
                    $md .= '`'.str_replace('`', '', $child->textContent).'`';
                    break;

                case 'hr':
                    $md .= "\n\n---\n\n";
                    break;

                case 'table':
                    $md .= "\n\n".self::tableToMarkdown($child)."\n\n";
                    break;

                case 'script':
                case 'style':
                    break;

                default:
                    // abbr, sub, sup and unknown elements: their text only
                    $md .= self::nodeToMarkdown($child, $list);
            }
        }

        return $md;
    }


    /**
     * Table to Markdown
     *
     * @param $table
     *   A <table> element.
     * @return
     *   The Markdown table.
     */
    private static function tableToMarkdown($table)
    {
        $rows = array();
        $xpath = new DOMXPath($table->ownerDocument);
        foreach ($xpath->query('.//tr', $table) as $tr)
        {
            $row = array();
            foreach ($tr->childNodes as $cell)
                if ($cell instanceof DOMElement &&
                    in_array(strtolower($cell->nodeName), array('td', 'th')))
                    $row[] = str_replace(array("\n", '|'), array(' ', '\\|'),
                                         trim(self::nodeToMarkdown($cell, 1)));
            if ($row)
                $rows[] = $row;
        }

        if (!$rows)
            return '';

        $cols = max(array_map('count', $rows));
        $md = '';
        foreach ($rows as $i => $row)
        {
            $row = array_pad($row, $cols, '');
            $md .= '| '.implode(' | ', $row)." |\n";
            if ($i == 0)
                $md .= '|'.str_repeat(' --- |', $cols)."\n";
        }

        return rtrim($md, "\n");
    }


    /**
     * Escape Markdown
     *
     * Escape the characters of a text that Markdown would read as syntax.
     * @param $text
     *   A plain text.
     * @return
     *   The text for Markdown.
     */
    private static function escapeMarkdown($text)
    {
        $text = preg_replace('/([\\\\`*\[\]<>])/', '\\\\$1', $text);
        $text = preg_replace('/(^|(?<=\s))_|_(?=\s|$)/', '\\\\_', $text);
        // Characters that start a block, at the start of a line
        return preg_replace('/(^|\n)(\s*)([#>+-]|[0-9]+\.)(?=\s)/', '$1$2\\\\$3', $text);
    }


    /**
     * Markdown URL
     *
     * @param $url
     *   An URL.
     * @return
     *   The URL, written for a Markdown link.
     */
    private static function markdownURL($url)
    {
        return str_replace(array(' ', '(', ')'), array('%20', '%28', '%29'), $url);
    }


    /**
     * Extract code blocks
     *
     * Replace each <pre><code> made by Parsedown with a colorized block.
     * @param $html
     *   The HTML made by Parsedown.
     * @param $store
     *   The function that keeps the colorized block and returns its token.
     * @return
     *   The HTML.
     */
    private static function extractCodeBlocks($html, $store)
    {
        return preg_replace_callback(
            '#<pre><code(?: class="language-([^"]*)")?>(.*?)</code></pre>#s',
            function ($m) use ($store)
            {
                $code = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                return $store(self::highlight($code, $m[1]));
            }, $html);
    }


    /**
     * Wiki links
     *
     * Link CamelCase words and [wiki=PageName Link name] to the wiki pages,
     * outside links and code. Write !CamelCase to avoid a link.
     * @param $html
     *   The clean HTML.
     * @param $project
     *   The name of the project.
     * @return
     *   The HTML.
     */
    private static function wikiLinks($html, $project)
    {
        $doc = self::loadFragment($html);
        if (!$doc)
            return $html;
        list($doc, $root) = $doc;

        $base = 'project/'.rawurlencode($project).'/doc/';
        $xpath = new DOMXPath($doc);
        $nodes = $xpath->query('.//text()[not(ancestor::a) and not(ancestor::code) and not(ancestor::pre)]', $root);

        foreach ($nodes as $node)
        {
            $text = $node->nodeValue;
            $parts = preg_split('/(\[wiki=(?:[A-Z][a-z]+){2,}\s[^\]]+\]|!?\b(?:[A-Z][a-z]+){2,}\b)/u',
                                $text, -1, PREG_SPLIT_DELIM_CAPTURE);
            if (count($parts) == 1)
                continue;

            $fragment = $doc->createDocumentFragment();
            foreach ($parts as $i => $part)
            {
                if ($i % 2 == 0)
                {
                    if ($part !== '')
                        $fragment->appendChild($doc->createTextNode($part));
                    continue;
                }

                if ($part[0] == '!')
                {
                    $fragment->appendChild($doc->createTextNode(substr($part, 1)));
                    continue;
                }

                if ($part[0] == '[')
                {
                    preg_match('/^\[wiki=(\S+)\s(.+)\]$/s', $part, $m);
                    list(, $page, $label) = $m;
                }
                else
                    $page = $label = $part;

                $a = $doc->createElement('a');
                $a->setAttribute('href', $base.$page);
                $a->appendChild($doc->createTextNode($label));
                $fragment->appendChild($a);
            }

            $node->parentNode->replaceChild($fragment, $node);
        }

        return self::saveFragment($doc, $root);
    }


    /**
     * Wiki menu
     *
     * Use the <h3> and <h4> of a page to generate its menu.
     * @param $html
     *   The HTML.
     * @return
     *   An array with the HTML (titles have an id) and the menu.
     */
    private static function wikiMenu($html)
    {
        $menu = array();
        $i = 0;

        // The highest level of title in the page gives the entries of the
        // menu, the next one their sub-entries: "#" or "##" in Markdown
        if (!preg_match_all('#<h([345])>#', $html, $levels))
            return array($html, $menu);
        $top = min($levels[1]);
        $sub = $top + 1;

        $html = preg_replace_callback('#<h(['.$top.$sub.'])>(.+?)</h\1>#s',
            function ($arg) use (&$menu, &$i, $sub)
            {
                if ($arg[1] == $sub && count($menu) > 0)
                {
                    $menu[count($menu) - 1][1][] = $arg[2];
                    $return = '<h'.$sub.' id="subtitle-'.$i.'">'.$arg[2].'</h'.$sub.'>';
                    $i ++;
                }
                else
                {
                    $id = array_push($menu, array($arg[2], array()));
                    $return = '<h'.$arg[1].' id="title-'.$id.'">'.$arg[2].'</h'.$arg[1].'>';
                }

                return $return;
            }, $html);

        return array($html, $menu);
    }


    /**
     * Load fragment
     *
     * @param $html
     *   An HTML fragment.
     * @return
     *   An array with the DOMDocument and the element that holds the
     *   fragment, or FALSE.
     */
    private static function loadFragment($html)
    {
        $doc = new DOMDocument('1.0', 'UTF-8');
        $loaded = $doc->loadHTML('<?xml encoding="UTF-8"?><div>'.$html.'</div>',
                                 LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD |
                                 LIBXML_NOERROR | LIBXML_NOWARNING |
                                 LIBXML_NONET);
        $root = $doc->getElementsByTagName('div')->item(0);
        if (!$loaded || !$root)
            return FALSE;

        return array($doc, $root);
    }


    /**
     * Save fragment
     *
     * @return
     *   The HTML of the children of $root.
     */
    private static function saveFragment($doc, $root)
    {
        $out = '';
        foreach ($root->childNodes as $child)
            $out .= $doc->saveHTML($child);

        return $out;
    }


    /**
     * Sanitize
     *
     * Parse the HTML and keep only the allowed elements and attributes.
     * Links and images may only point to http(s), mailto, ftp or relative
     * URLs.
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

        $doc = self::loadFragment($html);
        if (!$doc)
            return htmlspecialchars($html, ENT_NOQUOTES);
        list($doc, $root) = $doc;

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
                                              'math', 'template', 'textarea',
                                              'noscript', 'title')))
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

                    // Links written by users are not endorsed
                    if ($name == 'a' && $child->hasAttribute('href'))
                        $child->setAttribute('rel', 'nofollow noopener');
                }
                elseif ($child instanceof DOMComment ||
                        $child instanceof DOMProcessingInstruction)
                    $node->removeChild($child);
            }
        };

        $clean($root);

        return self::saveFragment($doc, $root);
    }


    /**
     * Rebase URLs
     *
     * Make the relative links and images of a text taken from a repository
     * (a README) point to the code browser.
     * @param $html
     *   The cleaned HTML.
     * @param $base
     *   An array: 'dir' (the directory of the text in the repository, empty
     *   or ending with a slash), 'link' (the URL that shows a file, ending
     *   with a slash) and 'file' (the URL that sends a file, for images).
     * @return
     *   The HTML.
     */
    public static function rebaseURLs($html, $base)
    {
        if (trim($html) === '')
            return $html;

        $doc = self::loadFragment($html);
        if (!$doc)
            return $html;
        list($doc, $root) = $doc;

        $targets = array('a' => array('href', $base['link']),
                         'img' => array('src', $base['file']));

        foreach ($targets as $tag => $target)
        {
            list($attribute, $url) = $target;

            foreach ($root->getElementsByTagName($tag) as $element)
            {
                $value = trim($element->getAttribute($attribute));

                // Absolute URLs, anchors and paths from the site root stay
                if ($value === '' ||
                    preg_match('#^([a-zA-Z][a-zA-Z0-9+.-]*:|[/\\#?])#', $value))
                    continue;

                // The path inside the repository (a scheme that Parsedown
                // made harmless by encoding it is dropped)
                $path = rawurldecode(preg_replace('/[?#].*$/s', '', $value));
                if (preg_match('#^[a-zA-Z][a-zA-Z0-9+.-]*:#', $path))
                {
                    $element->removeAttribute($attribute);
                    continue;
                }
                $segments = array();
                foreach (explode('/', $base['dir'].$path) as $segment)
                {
                    if ($segment === '' || $segment === '.')
                        continue;

                    if ($segment === '..')
                    {
                        if (count($segments) == 0)
                        {
                            // Outside the repository
                            $segments = FALSE;
                            break;
                        }
                        array_pop($segments);
                    }
                    else
                        $segments[] = rawurlencode($segment);
                }

                if ($segments === FALSE || count($segments) == 0)
                    $element->removeAttribute($attribute);
                else
                    $element->setAttribute($attribute, $url.implode('/', $segments));
            }
        }

        return self::saveFragment($doc, $root);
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
