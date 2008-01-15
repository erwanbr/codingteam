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
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Delete
        $paste = getClass('paste.paste', $db, FALSE);
        $list = $paste->getAllPaste();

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
                    $paste->removePaste($list[$i]['id']);
                elseif ($list[$i]['time'] == 'm' AND $days > 30)
                    $paste->removePaste($list[$i]['id']);

                $i ++;
            }
        }
        
        global $baseurl;
        Header('Location: '.$baseurl.'paste/new');
        exit();
    }

    function treatForms()
    {
        return TRUE;
    }

    function showPage()
    {
        return $this->maincontent;
    }
}
?>