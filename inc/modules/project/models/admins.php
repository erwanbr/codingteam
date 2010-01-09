<?php
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2010 CodingTeam (See AUTHORS and THANKS for details)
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

class Admins {
    private $ct_db;

    function __construct($db)
    {
        $this->ct_db = $db;
    }

    function addAdmin($projectid, $userid, $role, $powers)
    {
        return $this->ct_db->insert('projects_admins',
                                    array('projectid' => $projectid,
                                          'userid'    => $userid,
                                          'role'      => $role,
                                          'powers'    => $powers));
    }

    function removeAdmin($projectid, $userid)
    {
        return $this->ct_db->delete('projects_admins',
                                    array('projectid' => $projectid,
                                          'userid'    => $userid));
    }

    function getAdmins($keyword, $by, $table='projects_admins')
    {
        switch ($by)
        {
        case 'project':
            $array = array('projectid' => $keyword);
            break;
        
        case 'user':
            $array = array('userid' => $keyword);
            break;
        
        default:
            exit('Error.');
        }

        if ($table == 'projects_admins')
            $sql = 'ORDER BY role';
        else
            $sql = '';

        return $this->ct_db->select($table, $array, '*', $sql);
    }

    function getRole($projectid, $userid)
    {
        $sql = $this->ct_db->select('projects_admins',
                                    array('projectid' => $projectid,
                                          'userid'    => $userid));

        if (count($sql) == 0)
            return FALSE;
        else
            return $sql[0]['role'];
    }
}
?>