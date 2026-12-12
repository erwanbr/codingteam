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

class UsersAdminMenu {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $current;

    private $ct_db, $lang;
    public $adminmenu;
    
    function __construct($db, $lang, $current)
    {
        // Acces to database
        $this->ct_db = $db;
        $this->lang = $lang;
        $this->current = $current;

        // Outputs
        $this->adminmenu = '';
    }

    function showMenu()
    {
        $this->adminmenu .= '
            <option disabled="disabled" style="text-align: center;">- '.i18n('Users').' -</option>
            <option value="admin/users/tou" '.(($this->current[0] == 'users' && $this->current[1] == 'tou') ? 'selected="selected"' : '').'>'.i18n('Terms of use').'</option>
            <option value="admin/users/manage" '.(($this->current[0] == 'users' && $this->current[1] == 'manage') ? 'selected="selected"' : '').'>'.i18n('Manage').'</option>';

        return $this->adminmenu;
    }
}
?>