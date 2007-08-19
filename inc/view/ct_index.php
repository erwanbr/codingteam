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
    public $title, $meta;

    function getPageData()
    {
        $this->title = _('Index');
        
        ob_start();
        echo '';
        $this->meta = ob_get_clean(); 
    }

    function getPageMenu()
    {


    }

    function getPageContent()
    {
?>

<strong>This is la page d'accueil de codingteam</strong><br />
coucou aux gens qui s'y trouvent !

<?php
    }
}
?>