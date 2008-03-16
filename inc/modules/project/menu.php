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
        $tag = explode('/', $_SERVER['REQUEST_URI']);
        foreach ($tag as $key => $value)
            if (empty($value))
                unset($tag[$key]);

        // Project name
        if (!ereg("^[0-9a-z_-]+$", $tag[2]))
            exit('Error.');

        $project = getClass('projects.projects', $this->ct_db, FALSE);
        $projects = $project->load($tag[2], 'dbname');
        if ($projects)
        {

            $name = htmlspecialchars($project->getName());
            $dbname = htmlspecialchars($project->getDbname());
            $website = htmlspecialchars($project->getWebsite());

            $this->pagemenu .= '<div id="menu">
              <div class="submenu">
                <a href="project/'.$dbname.'"><span class="element element8">'.$name.'</span></a>';

            if (!empty($website))
                $this->pagemenu .= '
                <a href="'.$website.'"><span class="element element9">'._('Webiste').'</span></a>';
                
            $this->pagemenu .= '
                <a href="project/'.$dbname.'/download"><span class="element element10">'._('Download').'</span></a>
                <div class="hr"></div>
                <a href="project/'.$dbname.'/wiki"><span class="element element11">'._('Documentation').'</span></a>
                <a href="project/'.$dbname.'/news"><span class="element element12">'._('News').'</span></a>
                <a href="project/'.$dbname.'/screenshots"><span class="element element13">'._('Screenshots').'</span></a>
                <div class="hr"></div>
                <a href="project/'.$dbname.'/code"><span class="element element14">'._('Browse the code').'</span></a>
                <a href="project/'.$dbname.'/bugs"><span class="element element15">'._('Bug tracking').'</span></a>
                <a href="project/'.$dbname.'/todo"><span class="element element16">'._('Todo list').'</span></a>
                <a href="project/'.$dbname.'/i18n"><span class="element element17">'._('Translation').'</span></a>
                <div class="hr"></div>
                <a href="project/'.$dbname.'/comments"><span class="element element18">'._('Comments').'</span></a>
                <a href="project/'.$dbname.'/jabber"><span class="element element19">'._('Jabber').'</span></a>
              </div>
              </div>';

        }

        return $this->pagemenu;
    }
}
?>