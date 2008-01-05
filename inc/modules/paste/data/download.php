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
    private $tag, $db;
    
    function __construct($tag, $db)
    {

        if (!array_key_exists(4, $tag) || !is_numeric($tag[4]))
            exit('Error.');

        $paste = getClass('paste', $db, FALSE);
        $paste->load_by_id($tag[4]);
        
        $id = $paste->getId();
        $source = $paste->getSource();        
        
        if (!$paste)
            exit(_('Error: paste not found.'));
        else
        {
            Header('Content-type: text/plain');
            Header('Content-Type: application/force-download');
			Header('Content-Disposition: attachment; filename="'.$id.'.txt"');
    
            echo $source;
            exit();
        }
    }
}
?>