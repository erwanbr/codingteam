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

class View {
    private $session, $db, $page, $error, $langlist, $lang;
    public $is_cachable, $metatags, $maincontent;
    
    function __construct($session, $db, $page, $error, $langlist, $lang)
    {
        // Variables
        $this->ct_session = $session;
        $this->ct_db = $db;
        $this->page = $page;
        $this->error = $error;
        $this->langlist = $langlist;
        $this->lang = $lang;
        
        $this->maincontent = '';
        
        // Cache activation
        $this->is_cachable = FALSE;

        // Meta tags
        $this->metatags = array('title'       => _('Notepad'),
                                'rss'         => 'paste',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Delete
        $this->paste = getClass('paste.paste', $db, FALSE);
        $list = $this->paste->getAllPaste();

        if ($list)
        {
            $i = 0;
            while ($i < count($list))
            {
                $date_a = explode('-', mb_substr($list[$i]['date'], 0, 10));
                $date_b = explode(':', mb_substr($list[$i]['date'], 11, 19));
        
                $date_src = mktime();
                $date_post = mktime($date_b[0], $date_b[1], $date_b[2], $date_a[1], $date_a[2], $date_a[0]);
            
                $result = $date_src - $date_post;
                $days = (int)$result / (60 * 60 * 24);
            
                if ($list[$i]['time'] == 'd' AND $days > 1)
                    $this->paste->removePaste($list[$i]['id']);
                elseif ($list[$i]['time'] == 'm' AND $days > 30)
                    $this->paste->removePaste($list[$i]['id']);

                $i ++;
            }
        }
    }

    function showRSS()
    {
        global $baseurl;
        $rss_array['title'] = _('Notepad');
        $rss_array['link'] = $baseurl.'paste';
        $rss_array['description'] = _('Lastest pastes in the notepad.');

        $list = $this->paste->getLastPaste(5);

        if ($list)
        {
            for ($i=0; $i<count($list); $i++)
            {
                list($date, $hours) = split(' ', $list[$i]['date']);
                list($year, $month, $day) = split('-',$date);
                list($hour, $min, $sec) = split(':',$hours);
                $rfcdate = date(r, mktime($hour, $min, $sec, $month, $day, $year));

                // Colorize the code
                global $basedir;
                require($basedir.'/inc/data/language.php');
                if(array_key_exists($list[$i]['language'], $language))
                {
                    require_once($basedir.'/inc/libs/geshi.php');
                    if (file_exists($basedir.'/inc/libs/geshi/'.$list[$i]['language'].'.php'))
                    {
                        $geshi = new GeSHi($list[$i]['source'], $list[$i]['language']);
                        $geshi->enable_line_numbers(GESHI_FANCY_LINE_NUMBERS, 2);
                        $geshi->set_line_style('background: #fcfcfc;', 'background: #f0f0f0;');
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

                $rss_array['threads'][$i]['title'] = htmlspecialchars($list[$i]['title']);
                $rss_array['threads'][$i]['pubDate'] = $rfcdate;
                $rss_array['threads'][$i]['guid'] = $baseurl.'paste/show/'.$list[$i]['id'];
                $rss_array['threads'][$i]['link'] = $baseurl.'paste/show/'.$list[$i]['id'];
                $rss_array['threads'][$i]['dc:creator'] = $nick;
                $rss_array['threads'][$i]['description'] = htmlspecialchars($code);
            }
        }

        return $rss_array;
    }

    function treatForms()
    {
    }

    function showPage()
    {
        $list = $this->paste->getLastPaste(20);
        $this->maincontent .= '<h1 style="margin-bottom: 20px;">'._('Notepad').'</h1>';

        if (!$list)
            $this->maincontent .= '<em>'._('Not yet.').'</em>';
        else
        {
            $this->maincontent .= '<h2>'._('Last 20 pastes').'</h2>
            <a href="rss/paste" class="feed"><img src="public/images/feed.png" alt="feed" />'._('Get the RSS 2.0 feed').'</a>
            <table style="width: 100%;">
            <thead>
            <tr>
              <th>'._('Snippet title').'</th>
              <th>'._('Author').'</th>
              <th>'._('Language').'</th>
            </tr>
            </thead>
            <tbody>';
            $i = 0;
            while ($i < count($list))
            {
                if ($i & 1)
                    $color = '#f0f0f0';
                else
                    $color = '#ffffff';
                
                $this->maincontent .= '<tr><td style="width: 50%;background: '.$color.';"><a href="paste/show/'.$list[$i]['id'].'"><strong>
                        '.map_str(htmlspecialchars($list[$i]['title']), 45).'</strong></a></td>';
                        
                if (!empty($list[$i]['unregistered_nick']))
                    $this->maincontent .= '<td style="width: 25%;background: '.$color.';">'.htmlspecialchars($list[$i]['unregistered_nick']).'</td>';
                else
                {
                    $user = getUser($list[$i]['registered_id'], $this->ct_db);
                    $nick = htmlspecialchars($user->getNickname());
                    $this->maincontent .= '<td style="width: 25%;background: '.$color.';"><a href="users/show/'.$nick.'">'.$nick.'</a></td>';
                }

                global $basedir;
                require($basedir.'/inc/data/language.php');
                $this->maincontent .= '<td style="width: 25%;background: '.$color.';"><em>'.$language[$list[$i]['language']].'</em></td></tr>';
                $i ++;
            }
            $this->maincontent .= '</tbody>
            </table>';
        }

        return $this->maincontent;
    }
}
?>