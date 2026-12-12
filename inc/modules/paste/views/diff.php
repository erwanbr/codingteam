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
    public $firstpaste,
           $paste,
           $secondpaste;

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

        // Security
        $explode = explode(':', $this->page[3]);
        $this->firstpaste = $explode[0];
        $this->secondpaste = $explode[1];
        if (!array_key_exists(3, $this->page) ||
            !isset($this->firstpaste) ||
            !isset($this->secondpaste))
            exit('Error.');

        // Meta tags
        $title = i18n('Differences %(id)s - Paste', array('id' => $this->page[3]));
        $this->metatags = array('title' => $title);
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'diff.tpl';

        $this->paste = getClass('paste.paste', $this->ct_db);

        // Load datas for the first paste
        if (!$this->paste->load_by_id($this->firstpaste))
            exit('Error.');

        $first_text = $this->paste->getSource();
        $construct['first_title'] = htmlspecialchars($this->paste->getTitle());
        $construct['first_id'] = (int)$this->firstpaste;

        // Unload
        $this->paste->unload();

        // Load datas for the second paste
        if (!$this->paste->load_by_id($this->secondpaste))
            exit('Error.');

        $second_text = $this->paste->getSource();

        // Request diff lib
        require(CT_BASEDIR.'/inc/libs/diff.class.php');
        $diff = new Diff(explode("\n", $first_text),
                         explode("\n", $second_text), 1);

        $construct['title'] = htmlspecialchars($this->paste->getTitle());
        $construct['infos'] = i18n('Differences between revision %(first)s and %(second)s',
        array('first' => '<a href="paste/show/'.$this->firstpaste.'">'.$this->firstpaste.'</a>',
              'second' => '<a href="paste/show/'.$this->secondpaste.'">'.$this->secondpaste.'</a>'));

        $construct['second_id'] = (int)$this->secondpaste;

        // Classes instead of the colours of the library
        $construct['diff'] = str_replace(array('<div style="background: #C1FFC1;">', '<div style="background: #FAEBD7;">', "<br />\n", '<br />'),
                                         array('<div class="ps-diff-add">', '<div class="ps-diff-del">', '<pre> </pre>', '<pre> </pre>'),
                                         $diff->output);
        $construct['added'] = substr_count($construct['diff'], 'ps-diff-add');
        $construct['removed'] = substr_count($construct['diff'], 'ps-diff-del');

        return $construct;
    }
}
?>