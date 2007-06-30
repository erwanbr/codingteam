<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 Erwan Briand <xbright2005@gmail.com> (JID: xbright@codingteam.net)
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

class User
{
    private $ip;
    private $method;
    
    function __construct($ip, $method)
    {
        // Construct session
        session_start();
    }

    function __destruct()
    {
        // Destroy current session and cookie if exist
        session_unset();
        session_destroy();
        if(isset($HTTP_COOKIE_VARS['CTAutoConnectv3']))
            setcookie("CTAutoConnectv3","",0,"/","",0);
    }
    
    function login()
    {
    
    }
}
?>