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

class Config {
    private $db;
    
    function __construct ($db)
    {
        $this->db = $db;
    }

    function update($group, $field, $value)
    {
        $idn = count($this->db->select('config', array('group' => $group, 'field' => $field)));
        if ($idn == 0)
            $insert = $this->db->insert('config', array('group' => $group,
                                                        'field' => $field,
                                                        'value' => $value));
        else
            $insert = $this->db->update('config', array('value' => $value)
                                                , array('group' => $group, 'field' => $field));
    }

    function listkeys()
    {
        $req = $this->db->select('config', FALSE, '*', 'GROUP BY `group`');
        $return = array();

        foreach ($req as $group)
        {
            $group = $group['group'];

            array_push($return, array('group' => $group, 'keys' => $this->db->select('config', array('group' => $group), '*')));
        }

        return $return;
    }

    function get($group, $field)
    {
        $req = $this->db->select('config', array('group' => $group, 'field' => $field), 'value');
        if (count($req) == 1) 
            $return = $req[0]['value'];
        else
            $return = FALSE;

        if ($return)
        {
            if (in_array($return, array('true', 'false')))
            {
                switch ($return)
                {
                case 'true':
                    return TRUE;
                    break;
            
                case 'false':
                    return FALSE;
                }
            }
            else
                return $return;
        }
        else
            return FALSE;
    }
}
?>