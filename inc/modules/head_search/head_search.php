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

class head_search {
    private $ct_session, $ct_db, $page, $url;

    function __construct($ct_session, $ct_db, $page, $url)
    {
        $this->ct_session = $ct_session;
        $this->ct_db = $ct_db;
        $this->page = $page;
        $this->url = $url;
        
        $pagetag = explode('/', $this->page);
        $this->lang = $pagetag[1];
    }

    function treatForms()
    {
        if (isset($_POST['headsearch']))
        {
            if (!is_scalar($_POST['headsearch']))
                exit('Error.');

            Header('Location: '.$this->url.$this->lang.'/search/'.$this->ct_db->cleanentry($_POST['headsearch'], TRUE));
        }
        else
            return TRUE;
    }

    function getPageData()
    {
        exit('Not implemented.');
    }

    function getPageMenu()
    {
        exit('Not implemented.');
    }

    function getPageContent()
    {
        echo '<form action="'.$this->page.'" method="post">
        <p>
        <input type="text" size="15" maxlength="255" name="headsearch" value="" />
        <input class="submit" type="submit" value="'._('Search').'" />
        </p>
        </form>';
    }
}
?>