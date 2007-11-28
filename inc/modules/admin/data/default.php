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

class Data {
    public $title, $meta, $authorized;
    private $tag, $session;
    
    function __construct($tag, $session)
    {
        if ($session->isLogged() && in_array($session->getUserLevel($_SESSION['nickname']), array('administrator', 'moderator')))
            $this->authorized = $session->getUserLevel($_SESSION['nickname']);
        else
            exit('<h1>401 Unauthorized.</h1>');

        // Set the displayed name of the module
        $this->title = _('Admin');
    
        // Set the displayed meta of the module
        ob_start();
        echo '';
        $this->meta = ob_get_clean(); 
    }
}
?>
