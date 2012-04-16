<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2012 Erwan Briand <erwan@codingteam.net>
//
//   This program is free software: you can redistribute it and/or modify it
//   under the terms of the GNU Affero General Public License as published by
//   the Free Software Foundation, version 3 only.
//
//   This program is distributed in the hope that it will be useful, but
//   WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY
//   or FITNESS FOR A PARTICULAR PURPOSE. See the GNU Affero General Public
//   License for more details.
//
//   You should have received a copy of the GNU Affero General Public License
//   along with this program. If not, see <http://www.gnu.org/licenses/>.

class Admins {
    private $ct_db;

    function __construct($db)
    {
        $this->ct_db = $db;
    }

    public function getAvailablePowers()
    {
        $powers = array('project', 'commit', 'version', 'download', 'bug-full',
        'bug-basic', 'translate', 'translate-reset', 'news-full', 'news-basic',
        'forum-full', 'forum-basic', 'chatroom', 'screenshot', 'accessright',
        'feature', 'briefcase');

        $bpowers = array(
            'projectleader'   => array('project', 'commit', 'version',
                                       'download', 'bug-full', 'translate',
                                       'translate-reset', 'news-full',
                                       'forum-full', 'chatroom', 'screenshot',
                                       'accessright', 'feature', 'briefcase'),
            'graphicdesigner' => array('screenshot', 'briefcase'),
            'developer'       => array('commit', 'version', 'download',
                                       'bug-basic', 'screenshot', 'briefcase'),
            'translater'      => array('translate', 'briefcase'),
            'packager'        => array('download', 'briefcase'),
            'contributer'     => array('commit', 'bug-basic', 'news-basic',
                                       'forum-basic', 'chatroom', 'screenshot',
                                       'briefcase')
        );

        return array($powers, $bpowers);
    }

    public function addAdmin($projectid, $userid, $role, $powers)
    {
        $exists = $this->ct_db->select('projects_admins',
                                       array('userid'    => $userid,
                                             'projectid' => $projectid));

        if (count($exists) == 1)
            $this->ct_db->update('projects_admins',
                                 array('role'   => $role,
                                       'powers' => $powers),
                                 array('userid'    => $userid,
                                       'projectid' => $projectid));
        else
            $this->ct_db->insert('projects_admins',
                                 array('projectid' => $projectid,
                                       'userid'    => $userid,
                                       'role'      => $role,
                                       'powers'    => $powers));
    }

    public function removeAdmin($projectid, $userid)
    {
        return $this->ct_db->delete('projects_admins',
                                    array('projectid' => $projectid,
                                          'userid'    => $userid));
    }

    public function getAdmins($keyword, $by, $table='projects_admins')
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

    public function getRole($projectid, $userid)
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