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
    public $title, $meta;
    private $tag, $db;
    
    function __construct($tag, $db)
    {

        // Delete post
        $req5 = $db->select('notepad', FALSE, 'date, time, id');
        $i = 0;
        while ($i < count($req5))
        {
            $date_a = explode('-', mb_substr($req5[$i]['date'], 0, 10));
            $date_b = explode(':', mb_substr($req5[$i]['date'], 11, 19));
        
            $date_src = mktime();
            $date_post = mktime($date_b[0], $date_b[1], $date_b[2], $date_a[1], $date_a[2], $date_a[0]);
            
            $result = $date_src - $date_post;
            $days = (int)$result / (60 * 60 * 24);
            
            if ($req5[$i]['time'] == 'd' AND $days > 1)
                $this->delete_post($req5[$i]['id'], $db);
            elseif ($req5[$i]['time'] == 'm' AND $days > 30)
                $this->delete_post($req5[$i]['id'], $db);

            $i++;
        }

        // Set the displayed name of the module
        $this->title = _('Notepad');
    
        // Set the displayed meta of the module
        ob_start();
        echo '';
        $this->meta = ob_get_clean(); 
    }

    function delete_post($id, $db_)
    {
        $db_->delete('notepad', array('id' => $id));
        $req6 = $db_->select('notepad', array('pid' => $id), 'id');
        $i = 0;
        while ($i < count($req6))
        {
            $db_->delete('notepad', array('id' => $req6[$i]['id']));
            $i++;
        }
    }
}
?>