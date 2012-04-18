<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2012 Erwan Briand <erwan@codingteam.net>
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

class AdminMenu {
    private $ct_db, $lang, $ct_session, $page;
    public $notepadmenu, $pagemenu;

    function __construct($db, $lang, $session, $page)
    {
        // Acces to database
        $this->ct_db = $db;
        $this->lang = $lang;
        $this->ct_session = $session;
        $this->page = $page;

        // Notepad menu
        $this->notepadmenu = '';

        // Page menu
        $this->pagemenu .= '<div class="precontent"></div>
        <ul id="rootmenu">

          <li><a href="admin">'.i18n('Tools').' <img src="public/images/dropdown.png" alt="dropdown" /></a>
            <ul class="submenu">
              <li><a href="admin/admin/keys">'.i18n('Key editor').'</a></li>
              <li><a href="admin/admin/modules">'.i18n('Modules configuration').'</a></li>
              <li><a href="admin/admin/filemanager">'.i18n('File manager').'</a></li>
              <li>
                <a href="admin/admin/data"><span style="float: right;">»</span>'.i18n('Edit data').'</a>
                <ul class="subsubmenu">
                  <li><a href="admin/admin/data/categories">'.i18n('Categories').'</a></li>
                  <li><a href="admin/admin/data/i18n">'.i18n('Translations').'</a></li>
                  <li><a href="admin/admin/data/languages">'.i18n('Languages').'</a></li>
                  <li><a href="admin/admin/data/licenses">'.i18n('Licenses').'</a></li>
                </ul>
              </li>
            </ul>
          </li>';

        if ($handle = opendir(dirname(__FILE__).'/../'))
        {
            $i = 0;
            while (false !== ($file = readdir($handle)))
            {
                $file_ = dirname(__FILE__).'/../'.$file.'/_admin/menu.php';
                if (is_file($file_))
                    $modules[$i] = array($file_, $file);;

                $i ++;
            }
            closedir($handle);

            sort($modules);

            for ($i=0; $i<count($modules); $i++)
            {
                $class = ucfirst($modules[$i][1].'AdminMenu');
                require($modules[$i][0]);

                $menu = new $class($this->ct_db, $this->lang);
                $this->pagemenu .= $menu->showMenu();
            }
        }

        $this->pagemenu .= '</ul>';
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