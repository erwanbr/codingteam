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

        // Security
        if (!array_key_exists(3, $this->page) || !is_numeric($this->page[3]))
            exit('Error.');

        // Paste class
        $this->paste = getClass('paste.paste', $this->ct_db, FALSE);
        $id = $this->page[3];

        // Delete if rights
        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_level($_SESSION['id'], 'moderator', $this->ct_db))
            {
                $this->paste->removePaste($id);
            
                global $baseurl;
                Header ('Location: '.$baseurl.'paste');
                exit();
            }
            else
                exit('Error.');
        else
            exit('Error.');

        // Meta tags
        $this->metatags = array('title'       => '',
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showRSS()
    {
    }

    function treatForms()
    {
    }

    function showPage()
    {
        return $this->maincontent;
    }
}
?>