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

    function __construct ($page, $file)
    {
        // Globals
        global $ct_session;

        // Cache
        require(dirname(__FILE__).'/cache.php');
        $ct_cache = new Cache();

        // Template
        require(dirname(__FILE__).'/template.php');
        $ct_tpl = new Template();

        // Import static view (menus...)
        $ct_tpl->staticview();

        // Start the view
        if ($ct_session->isLogged())
        {
            echo 'DEBUG -----  '.$page.'  -----  '.$file.'  -----  0: NO CACHE  -----<br /><br />';
            $ct_tpl->parse($page);
        }
        else
            if ($ct_cache->isCached($page))
            {
                echo 'DEBUG -----  '.$page.'  -----  '.$file.'  -----  0: CACHE  -----<br /><br />';
                $ct_cache->getCached($page);
            }
            else
            {
                echo 'DEBUG -----  '.$page.'  -----  '.$file.'  -----  0: SET CACHE  -----<br /><br />';
                $ct_cache->setCached($page);
                $ct_tpl->parse($page);
            }
    }

}
?>