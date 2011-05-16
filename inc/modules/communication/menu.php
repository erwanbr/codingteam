<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2011 Erwan Briand <erwan@codingteam.net>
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

class CommunicationMenu {
    private $ct_db, $lang, $ct_session, $page, $xmlmodule;
    public $notepadmenu, $pagemenu;
    
    function __construct($db, $lang, $session, $page, $xmlmodule)
    {
        // Acces to database
        $this->ct_db = $db;
        $this->lang = $lang;
        $this->ct_session = $session;
        $this->page = $page;
        $this->xmlmodule = $xmlmodule;

        $views = array();
        foreach ($this->xmlmodule as $view)
            $views[(string) $view['name']] = (string) $view['active'];

        // Notepad menu
        $this->notepadmenu = array('module' => 'communication',
                                   'link' => 'communication',
                                   'title' => i18n('Communication'),
                                   'position' => 3,
                                   'force_login' => FALSE);

        // Page menu
        if ($views['default'] == 'TRUE' && $views['fortunes'] == 'TRUE')
            $this->pagemenu .= '<ul id="rootmenu">
            <li '.( (isset($this->page[2]) && $this->page[2] == 'default') ?
            'class="current"><a href="jabber/default/nbuser:desc"><img src="public/images/icons/apps/im-jabber.png" alt="im" style="float: left;padding-right: 5px;" />' :
            '><a href="jabber/default/nbuser:desc">' ).i18n('Chat rooms list').'</a></li>

            <li '.( (isset($this->page[2]) && $this->page[2] == 'fortunes') ?
            'class="current"><a href="jabber/fortunes"><img src="public/images/icons/stock/image/stock_draw-callouts.png" alt="draw" style="float: left;padding-right: 5px;" />' :
            '><a href="jabber/fortunes">' ).i18n('Fortunes').' <img src="public/images/dropdown.png" alt="dropdown" /></a>
            <ul class="submenu">
              <li><a href="jabber/fortunes">'.i18n('Latest fortunes').'</a></li>
              <li><a href="jabber/fortunes/top">'.i18n('Top').'</a></li>
              <li><a href="jabber/fortunes/add"><strong>'.i18n('Add a fortune').'</strong></a></li>
            </ul></li>

            </ul>';
    }

    function getNotepadMenu()
    {
        return $this->notepadmenu;
    }

    function getPageMenu()
    {
        return $this->pagemenu;
    }
}
?>