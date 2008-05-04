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

class IndexAdminMenu {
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
        $this->adminmenu .= '
          <li><a href="admin/index/default">'._('Index').' <img src="../../public/images/dropdown.png" alt="dropdown" /></a>
            <ul class="submenu">
              <li><a href="admin/index/default">'._('Default').'</a></li>
              <li><a href="admin/index/about">'._('About').'</a></li>
            </ul>
          </li>';
        
        return $this->adminmenu;
    }
}
?>
