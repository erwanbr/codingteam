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

class head_search {
    private $ct_session, $ct_db, $page, $url;

    function __construct($ct_session, $ct_db, $page, $url)
    {
        $this->ct_session = $ct_session;
        $this->ct_db = $ct_db;
        $this->page = $page;
        $this->url = $url;
    }

    function treatForms()
    {
        if (isset($_POST['headsearch']))
        {
            if (!is_scalar($_POST['headsearch']))
                exit('Error.');

            Header('Location: '.$this->url.'search/'.$this->ct_db->cleanentry($_POST['headsearch'], TRUE));
        }
    }

    function getPageContent()
    {
        echo '
        <form action="'.getURLbyTags($this->page).'" method="post">
          <p style="float: left;padding-right: 3px;">
            <input type="text" size="15" maxlength="255" name="headsearch" value="" />
            <input class="submit" style="font-weight: bold;" type="submit" value="'._('Search').'" />
          </p>
        </form>

        <form action="search/advanced" method="post">
          <p>
            <input class="submit" type="submit" value="'._('Advanced search').'" />
          </p>
        </form>';
    }
}
?>