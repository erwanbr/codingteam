<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2014 Erwan Briand <erwan@codingteam.net>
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

/**
 * @file
 * This file contains the Teams class
 *
 * Team class is used to retrieve datas about a team.
 */


class Teams {
    private $ct_db;
    protected $id, $name, $dbname, $rule, $logo, $text, $allow_nl2br, $date,
              $leader_id, $related_projects, $activate_mailinglist,
              $xmppchatroom;

    function __construct($db)
    {
        $this->ct_db = $db;
        $this->loaded = FALSE;
    }


    /**
     * Add team
     *
     * Register a new team on the forge.
     *
     * @return
     *   Database treatment output.
     */
    function addTeam($team_array)
    {    
        return $this->ct_db->insert('teams',
                      array('name'                 => $team_array['name'],
                            'dbname'               => $team_array['dbname'],
                            'rule'                 => $team_array['rule'],
                            'logo'                 => $team_array['logo'],
                            'text'                 => $team_array['text'],
                            'allow_nl2br'          => $team_array['allow_nl2br'],
                            'date'                 => $team_array['date'],
                            'leader_id'            => $team_array['leader_id'],
                            'related_projects'     => $team_array['related_projects'],
                            'activate_mailinglist' => $team_array['activate_mailinglist'],
                            'xmppchatroom'         => $team_array['xmppchatroom']));
    }


    /**
     * Get involved teams
     *
     * Get teams in which the user is involved.
     *
     * @param $id
     *   The user identifier.
     * @return
     *   An array.
     */
     function getInvolvedTeam($id)
     {
        return $this->ct_db->select('teams', array('leader_id' => $id));
     }


    /**
     * Team exists?
     *
     * Return TRUE if a team exists, FALSE if not.
     *
     * @param $keyword
     *   A value.
     * @param $field
     *   A key in the DB table.
     * @return
     *   A boolean.
     */
    function teamExists($keyword, $field)
    {
        $req = $this->ct_db->select('teams', array($field => $keyword), '*');
        if (count($req))
            return TRUE;
        else
            return FALSE;
    }


    function unload()
    {
        $this->loaded = FALSE;
        
        unset($this->id, $this->name, $this->dbname, $this->logo, $this->text,
              $this->allow_nl2br, $this->date, $this->initiator_id,
              $this->leader_id);
    }

    function load($team_id, $loadby='id')
    {
        if ($this->loaded)
            return TRUE;
        else
        {
            $req = $this->ct_db->select('teams', array($loadby => $team_id),
                                                               '*', 'LIMIT 1');

            if (count($req) == 1)
            {
                $this->id = $req[0]['id'];
                $this->name = $req[0]['name'];
                $this->dbname = $req[0]['dbname'];
                $this->rule = $req[0]['rule'];
                $this->logo = $req[0]['logo'];
                $this->text = $req[0]['text'];
                $this->allow_nl2br = $req[0]['allow_nl2br'];
                $this->date = $req[0]['date'];
                $this->leader_id = $req[0]['leader_id'];
                $this->related_projects = $req[0]['related_projects'];
                $this->activate_mailinglist = $req[0]['activate_mailinglist'];
                $this->xmppchatroom = $req[0]['xmppchatroom'];

                $this->loaded = TRUE;
                return TRUE;
            }
            else
                return FALSE;
        }
    }

    function deleteTeam()
    {
        if (isset($this->id))
        {
            $this->ct_db->delete('teams', array('id' => $this->id));
            $this->unload();
        }
    }

    function updateField($field, $value)
    {
        if (isset($this->id))
            $this->ct_db->update('teams', array($field => $value),
                                          array('id' => $this->id));
    }

    function getId()
    {
        if ($this->loaded)
            return $this->id;
    }

    function setId($id)
    {
        $this->updateField('id', $id);
        $this->id = $id;
    }

    function getName()
    {
        if ($this->loaded)
            return $this->name;
    }

    function setName($name)
    {
        $this->updateField('name', $name);
        $this->name = $name;
    }

    function getDbname()
    {
        if ($this->loaded)
            return $this->dbname;
    }

    function setDbname($dbname)
    {
        $this->updateField('dbname', $dbname);
        $this->dbname = $dbname;
    }

    function getRule()
    {
        if ($this->loaded)
            return $this->rule;
    }

    function setRule($rule)
    {
        $this->updateField('rule', $rule);
        $this->rule = $rule;
    }

    function getLogo()
    {
        if ($this->loaded)
            return $this->logo;
    }

    function setLogo($logo)
    {
        $this->updateField('logo', $logo);
        $this->logo = $logo;
    }

    function getText()
    {
        if ($this->loaded)
            return $this->text;
    }

    function setText($text)
    {
        $this->updateField('text', $text);
        $this->text = $text;
    }

    function getAllownl2br()
    {
        if ($this->loaded)
            return $this->allow_nl2br;
    }

    function setAllownl2br($allow_nl2br)
    {
        $this->updateField('allow_nl2br', $allow_nl2br);
        $this->allow_nl2br = $allow_nl2br;
    }

    function getDate()
    {
        if ($this->loaded)
            return $this->date;
    }

    function setDate($date)
    {
        $this->updateField('date', $date);
        $this->date = $date;
    }

    function getLeaderid()
    {
        if ($this->loaded)
            return $this->leader_id;
    }

    function setLeaderid($leader_id)
    {
        $this->updateField('leader_id', $leader_id);
        $this->leader_id = $leader_id;
    }

    function getRelatedprojects()
    {
        if ($this->loaded)
            return $this->related_projects;
    }

    function setRelatedprojects($related_projects)
    {
        $this->updateField('related_projects', $related_projects);
        $this->related_projects = $related_projects;
    }

    function getActivatemailinglist()
    {
        if ($this->loaded)
            return $this->activate_mailinglist;
    }

    function setActivatemailinglist($activate_mailinglist)
    {
        $this->updateField('activate_mailinglist', $activate_mailinglist);
        $this->activate_mailinglist = $activate_mailinglist;
    }

    function getXmppchatroom()
    {
        if ($this->loaded)
            return $this->xmppchatroom;
    }

    function setXmppchatroom($xmppchatroom)
    {
        $this->updateField('xmppchatroom', $xmppchatroom);
        $this->xmppchatroom = $xmppchatroom;
    }

    function getMembers()
    {
        if ($this->loaded)
        {
            $req = $this->ct_db->select('teams_members', array('team_id' => $this->id));
            $return = array();

            foreach ($req as $item)
                array_push($return, $item['user_id']);

            return $return;
        }
    }

    function getMailingListSettingMember($id)
    {
        if ($this->loaded)
        {
            $req = $this->ct_db->select('teams_members', array('team_id' => $this->id, 'user_id' => $id));
            return (bool)$req[0]['activate_mailinglist'];
        }
    }

    function addMember($teamid, $userid)
    {
        return $this->ct_db->insert('teams_members',
                                    array('team_id'              => $teamid,
                                          'user_id'              => $userid,
                                          'activate_mailinglist' => TRUE));
    }

    function deleteMember($teamid, $userid)
    {
        $this->ct_db->delete('teams_members', array('team_id' => $teamid,
                                                    'user_id' => $userid));
    }

    function changeMember($teamid, $userid)
    {
        if ($this->loaded)
        {
            $bool = self::getMailingListSettingMember($userid);
            if ($bool)
                $nbool = FALSE;
            else
                $nbool = TRUE;

            $this->ct_db->update('teams_members',
                                    array('activate_mailinglist' => $nbool),
                                    array('team_id' => $this->id,
                                          'user_id' => $userid));
        }
    }
}
?>