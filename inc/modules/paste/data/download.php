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
    private $tag, $db;
    
    function __construct($tag, $db)
    {

        if (!array_key_exists(1, $tag))
            exit('Error.');

        $id = $tag[1];

        $req = $db->select('notepad', array('id' => $id), '*', 'LIMIT 1');
        if (count($req))
        {
            Header('Content-type: text/plain');
            Header('Content-Type: application/force-download');
			Header('Content-Disposition: attachment; filename="'.$req[0]['id'].'.txt"');
    
            echo $req[0]['source'];
            exit();
        }
        else
            exit(_('Error: paste not found.'));
   
    }

}
?>
