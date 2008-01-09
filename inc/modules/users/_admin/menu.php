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

class UsersMenu {
    private $db, $lang;
    public $adminmenu;
    
    function __construct($db, $lang)
    {
        // Acces to database
        $this->db = $db;
        $this->lang = $lang;
        
        // Outputs
        $this->adminmenu = '';
    }

    function showMenu()
    {
        $this->adminmenu .= '<div class="submenu">

          <span class="element element3"><strong>'._('Users').'</strong></span>
          <ul>
              <li><a href="'.$this->lang.'/admin/users/tou">Terms of Use</a></li>
          </ul>

        </div>';
        
        return $this->adminmenu;
    }
}
?>