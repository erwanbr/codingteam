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

        // Get current item
        $t = $this->page;

        $module = (isset($t[2]) ? $t[2] : $t[1]);
        $view = (isset($t[3]) ? $t[3] : NULL);
        $opt = (isset($t[4]) ? $t[4] : NULL);

        // Page menu
        $this->pagemenu .= '<div class="precontent"></div>

        <form style="display: block;width: 450px;margin: 20px auto 0px auto;padding: 10px;background-color: #f0f0f0;border-radius: 10px;text-align: center;">
          <label for="jscboxurl"><strong>'.i18n('Choose an action:').'</strong></label>
          <select id="jscboxurl" name="sel" onChange="window.location=document.getElementById(\'jscboxurl\').value" style="width: 250px;">
            <option value="admin" '.(($module == 'admin' && is_null($view)) ? 'selected="selected"' : '').'>'.i18n('Main administration page').'</option>
            <option disabled="disabled" style="text-align: center;">- '.i18n('Tools').' -</option>
            <option value="admin/admin/keys" '.(($module == 'admin' && $view == 'keys') ? 'selected="selected"' : '').'>'.i18n('Key editor').'</option>
            <option value="admin/admin/modules" '.(($module == 'admin' && $view == 'modules') ? 'selected="selected"' : '').'>'.i18n('Modules configuration').'</option>
            <option value="admin/admin/filemanager" '.(($module == 'admin' && $view == 'filemanager') ? 'selected="selected"' : '').'>'.i18n('File manager').'</option>';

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

                $menu = new $class($this->ct_db, $this->lang, array($module,
                                                                    $view,
                                                                    $opt));
                $this->pagemenu .= $menu->showMenu();
            }
        }

        $this->pagemenu .= '
            <option disabled="disabled" style="text-align: center;">- '.i18n('Edit data').' -</option>
            <option value="admin/admin/data/categories" '.(($module == 'admin' && $view == 'data' && $opt == 'categories') ? 'selected="selected"' : '').'>'.i18n('Categories').'</option>
            <option value="admin/admin/data/i18n" '.(($module == 'admin' && $view == 'data' && $opt == 'i18n') ? 'selected="selected"' : '').'>'.i18n('Translations').'</option>
            <option value="admin/admin/data/languages" '.(($module == 'admin' && $view == 'data' && $opt == 'languages') ? 'selected="selected"' : '').'>'.i18n('Languages').'</option>
            <option value="admin/admin/data/licenses" '.(($module == 'admin' && $view == 'data' && $opt == 'licenses') ? 'selected="selected"' : '').'>'.i18n('Licenses').'</option>
          </select>
        </form>';
    }

    function getNotepadMenu()
    {
        return $this->notepadmenu;
    }

    function getPageMenu($page_title = '')
    {
        return array(// Module menu
                     $this->pagemenu,
                     // Page title and URL
                     array(),
                     // Additional menu
                     '',
                     // Page logo
                     'public/images/logos/ct_cube.png'
                     );
    }
}
?>