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

class Data {
    public $title, $meta, $authorized;
    private $tag, $session, $error;
    
    function __construct($tag, $session, $error)
    {
        if ($session->isLogged() && in_array($session->getUserLevel($_SESSION['nickname']), array('administrator', 'moderator')))
            $this->authorized = $session->getUserLevel($_SESSION['nickname']);
        else
            $error->displayError('401 Unauthorized.', 0);

        // Set the displayed name of the module
        $this->title = _('Admin');
    
        // Set the displayed meta of the module
        ob_start();
        echo '';
        $this->meta = ob_get_clean(); 
    }
}
?>
