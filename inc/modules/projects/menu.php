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

class Menu {
    private $db, $lang;
    public $toolbarmenu, $pagemenu;
    
    function __construct($db, $lang)
    {
        // Acces to database
        $this->ct_db = $db;
        $this->lang = $lang;
        
        // Outputs
        $this->toolbarmenu = '';
        $this->pagemenu = '';
    }

    function ToolbarMenu()
    {
        $this->toolbarmenu .= '<a href="projects/browse">'._('Browse all projects').'</a> -
                               <a href="projects/add">'._('Add your project').'</a>
                               {plugin:menu:top}';
        return $this->toolbarmenu;
    }

    function PageMenu()
    {
        $this->pagemenu .= '<div id="menu">
          <div class="submenu">
              <a href="projects/browse"><span class="element element6">'._('Browse').'</span></a>
              <a href="projects/tags"><span class="element element5">'._('Tags cloud').'</span></a>
              <div class="hr"></div>
              <a href="projects/add"><span class="element element2">'._('Add a project').'</span></a>
              {plugin:menu:left}
          </div>
          </div>';

        return $this->pagemenu;
    }
}
?>