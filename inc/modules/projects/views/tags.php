<?php
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2010 CodingTeam (See AUTHORS and THANKS for details)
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

class View {
    private $ct_session, $ct_db, $page, $error, $langlist, $lang;
    public $metatags, $maincontent;
    
    function __construct($session, $db, $page, $error, $langlist, $lang)
    {
        // Variables
        $this->ct_session = $session;
        $this->ct_db = $db;
        $this->page = $page;
        $this->error = $error;
        $this->langlist = $langlist;
        $this->lang = $lang;

        // Meta tags
        $this->metatags = array('title' => i18n('Tags cloud'));
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'tagscloud.tpl';

        $projects = getClass('projects.projects', $this->ct_db);

        $tags = $projects->getTagsArray();
        $construct['tags'] = array();

        if (count($tags) > 0)
        {
            $max_size = 5.0;
            $min_size = 0.99;
       
            $max_qty = max(array_values($tags));
            $min_qty = min(array_values($tags));

            $spread = $max_qty - $min_qty;
            if ($spread == 0)
                $spread = 1;

            $step = ($max_size - $min_size) / ($spread);
           
            foreach ($tags as $key => $value)
            {
                $size = str_replace(',', '.', ($min_size + (($value - $min_qty)
                                                * $step)));

                $tag = array('urlname' => urlencode(htmlspecialchars($key)),
                             'name' => htmlspecialchars($key),
                             'size' => $size,
                             'value' => $value);

                array_push($construct['tags'], $tag);
            }
        }

        return $construct;
    }
}
?>