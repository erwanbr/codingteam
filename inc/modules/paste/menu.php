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

        return $this->toolbarmenu;
    }

    function PageMenu()
    {
        $this->pagemenu .= '<div id="menu">
          <div class="submenu">
          '._('Latest entries:').'<br />';

        $paste = getClass('paste.paste', $this->ct_db, FALSE);
        $list = $paste->getLastPaste(5);

        if (!$list)
            $this->pagemenu .= '<em>'._('Not yet.').'</em>';
        else
        {
            $i = 0;
            while ($i < count($list))
            {
                $this->pagemenu .= '<a href="paste/show/'.$list[$i]['id'].'">
                        <span class="element element1">'.map_str(htmlspecialchars($list[$i]['title']), 24).'</span></a>';
                $i ++;
            }
        }

        $this->pagemenu .= '<div class="hr"></div>
          <a href="paste/new">
          <span class="element element2">'._('Paste!').'</span></a>
          {plugin:menu:left}
          </div>
          </div>';

        return $this->pagemenu;
    }
}
?>