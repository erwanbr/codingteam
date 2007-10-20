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

function cmdlaunch($cmd)
{
    $output = array();
    $err = false;

    $descriptorspec = array(
        0 => array('pipe', 'r'),
        1 => array('pipe', 'w'),
        2 => array('pipe', 'w')
    );

    $resource = proc_open($cmd, $descriptorspec, $pipes);
    $error = '';
        
    if (stream_get_contents($pipes[2]) != ''){
        proc_close($resource);
        return false;
    }
    if (!is_resource($resource)){
        proc_close($resource);
        return false;
    }
    else{
        $temp = stream_get_contents($pipes[1]);
        proc_close($resource);
        return $temp;
       }
}
?>
