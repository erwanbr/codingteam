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

// DRAFT

class API
{
    private $page, $db;

    function __construct($page, $db)
    {
        $this->page = $page;
        $this->db = $db;

        global $baseurl, $basedir;
        $this->tpl = $basedir.'/inc/templates/main.xml';

        // API Header
        $this->forgename = 'CodingTeam';
        $this->forgeurl = $baseurl;
        $this->forgeversion = file_get_contents($basedir.'/VERSION');
        $this->apiversion = 0.1;        

        // Insert vars in tpl
        $this->tpl_file = file_get_contents($this->tpl);
        $temp['api:forgename'] = $this->forgename;
        $temp['api:forgeurl'] = $this->forgeurl;
        $temp['api:forgeversion'] = $this->forgeversion;
        $temp['api:apiversion'] = $this->apiversion;

        ob_start();
        switch ($this->page[2])
        {
        case 'user':
            $this->showUser();
            break;

        case 'project':
            $this->showProject();
            break;

        case 'search':
            $this->searchForge();
            break;

        default:
            echo '  <error>BAD REQUEST</error>';
            break;
        }
        $temp['api:content'] = ob_get_clean();

        foreach ($temp as $key => $value)
        {
            $search[] = '{'.$key.'}';
            $replace[] = $value;
        }
        $tpl_show = str_replace($search, $replace, $this->tpl_file);
        
        // Show the result
        echo $tpl_show;
    }

    function showUser()
    {
        $APIresults = new OpenForge('user', $this->db, $this->page[3]);
        
        echo '  <user>'."\n";

        echo '  </user>';
    }

    function showProject()
    {
        $APIresults = new OpenForge('project', $this->db, $this->page[3]);
        
        echo '  <project>'."\n";

        echo '  </project>';    
    }

    function searchForge()
    {
        $APIresults = new OpenForge('search', $this->db, $this->page[3]);

        echo '  <search>'."\n";

        echo '  </search>';    
    }
}

class OpenForge {
    private $type, $db, $element;

    function __construct($type, $db, $element)
    {
        $this->type = $type;
        $this->db = $db;
        $this->$element;
        
    }
}
?>