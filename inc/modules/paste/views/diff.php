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
        
        $this->maincontent = '';
        
        // Security
        $explode = explode(':', $this->page[3]);
        $this->firstpaste = $explode[0];
        $this->secondpaste = $explode[1];
        if (!array_key_exists(3, $this->page) || !isset($this->firstpaste) || !isset($this->secondpaste))
            exit('Error.');

        // Meta tags
        $this->metatags = array('title'       => i18n('Differences %(id)s - Paste', array('id' => $this->page[3])),
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function showPage()
    {
        $this->paste = getClass('paste.paste', $this->ct_db);

        // Load datas for the first paste
        if (!$this->paste->load_by_id($this->firstpaste))
            exit('Error.');

        $first_text = $this->paste->getSource();

        // Unload
        $this->paste->unload();

        // Load datas for the second paste
        if (!$this->paste->load_by_id($this->secondpaste))
            exit('Error.');

        $second_text = $this->paste->getSource();

        // Request diff lib
        global $basedir;
        require($basedir.'/inc/libs/diff.class.php');
        $diff = new Diff(explode("\n", $first_text), explode("\n", $second_text), 1);

        $this->maincontent .= '<h1>'.htmlspecialchars($this->paste->getTitle()).'</h1>
        <h2>'.i18n('Differences between revision %(first)s and %(second)s',
                   array('first' => '<a href="paste/show/'.$this->firstpaste.'">'.$this->firstpaste.'</a>',
                         'second' => '<a href="paste/show/'.$this->secondpaste.'">'.$this->secondpaste.'</a>'
                  )).'</h2>'.$diff->output;

        return $this->maincontent;
    }
}
?>