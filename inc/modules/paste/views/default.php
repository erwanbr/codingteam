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

class View {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $paste;

    private $ct_session, $ct_db, $page, $error, $langlist, $lang;
    public $metatags, $maincontent;
    
    function __construct($session, $db, $page, $error, $langlist, $lang)
    {
        // Variables
        $this->ct_session = $session;
        $this->ct_db = $db;
        $this->page = $page;
        $this->error = $error;
        $this->langlist = $langlist;
        $this->lang = $lang;

        // Meta tags
        $this->metatags = array('title' => i18n('Notepad'),
                                'feed'  => 'paste');

        // Delete
        $this->paste = getClass('paste.paste', $db);
        $list = $this->paste->getAllPaste();

        if ($list)
        {
            $i = 0;
            while ($i < count($list))
            {
                $date_a = explode('-', mb_substr($list[$i]['date'], 0, 10));
                $date_b = explode(':', mb_substr($list[$i]['date'], 11, 19));

                $date_src = time();
                $date_post = mktime($date_b[0], $date_b[1], $date_b[2],
                                    $date_a[1], $date_a[2], $date_a[0]);

                $result = $date_src - $date_post;
                $days = (int)$result / (60 * 60 * 24);

                if ( ($list[$i]['time'] == 'd' AND $days > 1) OR
                     ($list[$i]['time'] == 'm' AND $days > 30) )
                {
                    $this->paste->removePaste($list[$i]['id']);
                    deleteCacheVersion('/paste/show/'.$list[$i]['id']);
                }

                $i ++;
            }
        }
    }

    function showFeed()
    {
        $feed_array['title'] = i18n('Notepad');
        $feed_array['link'] = CT_BASEURL.'paste';
        $feed_array['description'] = i18n('Latest pastes in the notepad.');

        $list = $this->paste->getLastPaste(5);

        if ($list)
        {
            for ($i=0; $i<count($list); $i++)
            {
                // Colorize the code
                require(CT_BASEDIR.'/inc/data/language.php');
                if(array_key_exists($list[$i]['language'], $language))
                {
                    require_once(CT_BASEDIR.'/inc/libs/geshi/geshi.php');
                    if (file_exists(CT_BASEDIR.'/inc/libs/geshi/geshi/'.
                        $list[$i]['language'].'.php'))
                    {
                        $geshi = new GeSHi($list[$i]['source'],
                                           $list[$i]['language']);
                        $geshi->enable_line_numbers(GESHI_FANCY_LINE_NUMBERS, 2);
                        $geshi->set_line_style('background: #fcfcfc;',
                                               'background: #f0f0f0;');
                        $geshi->set_tab_width(4);
                        $code = $geshi->parse_code();
                    }
                    else
                        exit('Error.');
                }
                else
                    exit('Error.');

                if (!empty($list[$i]['unregistered_nick']))
                    $nick = htmlspecialchars($list[$i]['unregistered_nick']);
                else
                {
                    $user = getUser($list[$i]['registered_id'], $this->ct_db);
                    $nick = htmlspecialchars($user->getNickname());
                }

                $feed_array['threads'][$i]['title'] = htmlspecialchars($list[$i]['title']);
                $feed_array['threads'][$i]['pubDate'] = $list[$i]['date'];
                $feed_array['threads'][$i]['guid'] = CT_BASEURL.'paste/show/'.$list[$i]['id'];
                $feed_array['threads'][$i]['link'] = CT_BASEURL.'paste/show/'.$list[$i]['id'];
                $feed_array['threads'][$i]['dc:creator'] = $nick;
                $feed_array['threads'][$i]['description'] = htmlspecialchars($code);
            }
        }

        return $feed_array;
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'default.tpl';

        require(CT_BASEDIR.'/inc/data/language.php');
        $list = $this->paste->getLastPaste(20);

        if ($list)
            $construct['has_paste'] = TRUE;
        else
            $construct['has_paste'] = FALSE;

        $_list = array();
        foreach ($list as $paste)
        {
            $avatar = 'public/images/icons/user-avatar_128.png';
            if (!empty($paste['unregistered_nick']))
                $nick = htmlspecialchars($paste['unregistered_nick']);
            else
            {
                $user = getUser($paste['registered_id'], $this->ct_db);
                $nck = htmlspecialchars($user->getNickname());
                $nick = '<a href="users/show/'.$nck.'">'.$nck.'</a>';
                $avatar = user_avatar_url($user, $this->ct_db);
            }

            // The first lines of the code, for a preview
            $lines = explode("\n", str_replace("\r", '', (string)$paste['source']));
            $preview = array_slice($lines, 0, 8);

            array_push($_list,
            array('link' => 'paste/show/'.$paste['id'],
                  'title' => map_str(htmlspecialchars($paste['title']), 45),
                  'nick' => $nick,
                  'avatar' => $avatar,
                  'lang' => $language[$paste['language']] ?? htmlspecialchars($paste['language']),
                  'lang_key' => htmlspecialchars($paste['language']),
                  'preview' => htmlspecialchars(rtrim(implode("\n", $preview))),
                  'more' => max(0, count($lines) - count($preview)),
                  'lines' => count($lines),
                  'date' => i18nDate(mb_substr($paste['date'], 0, 10), $this->lang)));

        }
        $construct['list'] = $_list;

        // The languages of the listed snippets, to filter them
        $construct['languages'] = array();
        foreach ($_list as $item)
            $construct['languages'][$item['lang_key']] = $item['lang'];
        asort($construct['languages']);
        $construct['is_logged'] = $this->ct_session->isLogged();

        $construct['feed'] = i18n('Feed subscription: %(rss)s or %(atom)s.',
                                  array('rss' => '<a href="rss/paste">'.
                                                 i18n('RSS').'</a>',
                                        'atom' => '<a href="atom/paste">'.
                                                  i18n('Atom').'</a>'));

        return $construct;
    }
}
?>