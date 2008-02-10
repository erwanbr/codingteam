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

// DRAFT

class RSS
{
    private $page, $db;

    function __construct($page, $db)
    {
        $this->page = $page;
        $this->db = $db;

        global $baseurl, $basedir;
        $this->tpl = $basedir.'/inc/templates/main.rss';       

        // Insert vars in tpl
        $this->tpl_file = file_get_contents($this->tpl);

        $temp['rss:title'] = '';
        $temp['rss:link'] = '';
        $temp['rss:description'] = '';




        foreach ($temp as $key => $value)
        {
            $search[] = '{'.$key.'}';
            $replace[] = $value;
        }
        $tpl_show = str_replace($search, $replace, $this->tpl_file);
        
        // Show the result
        echo $tpl_show;
    }
}
?>