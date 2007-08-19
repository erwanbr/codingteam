<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 CodingTeam Team (See AUTHORS and THANKS for details)
#
#    This program is free software: you can redistribute it and/or modify
#    it under the terms of the GNU General Public License as published by
#    the Free Software Foundation, either version 3 of the License, or
#    (at your option) any later version.
#
#    This program is distributed in the hope that it will be useful,
#    but WITHOUT ANY WARRANTY; without even the implied warranty of
#    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
#    GNU General Public License for more details.
#
#    You should have received a copy of the GNU General Public License
#    along with this program.  If not, see <http://www.gnu.org/licenses/>.
#
# ***** END LICENSE BLOCK *****

class View {
    private $page, $file;

    function __construct ($page, $file, $ct_session, $ct_db, $basedir)
    {

        // Cache
        require($basedir.'/inc/classes/cache.php');
        $ct_cache = new Cache();

        // Template
        require($basedir.'/inc/classes/template.php');
        $ct_tpl = new Template();
        
        // Start the view
        if ($ct_session->isLogged($ct_db))
        {
            $ct_tpl->parse($page, $file, $ct_session, $ct_db, $basedir);
        }
        else
            if ($ct_cache->isCached($page))
            {
                $ct_cache->getCached($page);
            }
            else
            {
                $ct_cache->setCached($page);
                $ct_tpl->parse($page, $file, $ct_session, $ct_db, $basedir);
            }
    }

}
?>