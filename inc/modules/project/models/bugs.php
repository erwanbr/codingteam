<?php
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2009 CodingTeam (See AUTHORS and THANKS for details)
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

class Bugs {
    private $ct_db;
    public $id, $projectid, $name, $text, $authorid, $version, $priority, $type, $status, $assignedid, $datetime;

    function __construct($db)
    {
        $this->ct_db = $db;
    }

    function bugHasAttachement($id)
    {
        return count($this->ct_db->select('projects_bugs_attachements', array('bugid' => $id), '*', 'LIMIT 1'));
    }

    function getAttachementById($id)
    {
        return $this->ct_db->select('projects_bugs_attachements', array('id' => $id), '*', 'LIMIT 1');
    }

    function getAnswerById($id)
    {
        return $this->ct_db->select('projects_bugs_answers', array('id' => $id), '*', 'LIMIT 1');
    }

    function deleteAnswerById($id)
    {
        return $this->ct_db->delete('projects_bugs_answers', array('id' => $id));
    }

    function addBug($projectid, $array)
    {
        return $this->ct_db->insert('projects_bugs', array('projectid' => $projectid,
                                                           'name' => $array['name'],
                                                           'text' => $array['text'],
                                                           'allow_nl2br' => $array['allow_nl2br'],
                                                           'authorid' => $array['authorid'],
                                                           'version' => $array['version'],
                                                           'priority' => 'normal',
                                                           'type' => $array['type'],
                                                           'status' => 'unconfirmed',
                                                           'datetime' => $array['datetime']
                                                          ));
    }

    function getBugsByVersion($projectid, $version, $sql=FALSE)
    {
        if ($sql)
            return $this->ct_db->select('projects_bugs', array('projectid' => $projectid, 'version' => $version), '*', $sql);
        else
            return $this->ct_db->select('projects_bugs', array('projectid' => $projectid, 'version' => $version));
    }


    /**
     * Get bugs by interval
     *
     * Get all bugs added in a given date interval.
     * @param $projectid
     *   The project's identifier.
     * @param $date
     *   The date to start from.
     * @param $days
     *   The number of days to go back.
     * @return
     *   An array of bugs.
     */
    function getBugsByInterval($projectid, $date, $days)
    {
        $date_up = strtotime($date);
        $date_down = ($date_up - (86400 * $days));

        $l = date('Y-m-d H:i:s', $date_up);
        $f = date('Y-m-d H:i:s', $date_down);

        return $this->ct_db->select('projects_bugs',
                                    array('projectid' => $projectid,
                                          'datetime'  => array($f, $l, 'BETWEEN')),
                                    '*', 'ORDER BY id DESC');
    }


    /**
     * Get activity by interval
     *
     * Get all bugs activities in a given date interval.
     * @param $projectid
     *   The project's identifier.
     * @param $date
     *   The date to start from.
     * @param $days
     *   The number of days to go back.
     * @return
     *   An array of activities.
     */
    function getActivityByInterval($projectid, $date, $days)
    {
        $date_up = strtotime($date);
        $date_down = ($date_up - (86400 * $days));

        $l = date('Y-m-d H:i:s', $date_up);
        $f = date('Y-m-d H:i:s', $date_down);

        return $this->ct_db->select('projects_bugs_log',
                                    array('projectid' => $projectid,
                                          'datetime'  => array($f, $l, 'BETWEEN')),
                                          '*', 'ORDER BY datetime DESC');
    }



    function getLatestBugs($projectid, $sql)
    {
        return $this->ct_db->select('projects_bugs', array('projectid' => $projectid), '*', $sql);
    }

    function countReportsByStatus($projectid, $status, $version)
    {
        return count($this->ct_db->select('projects_bugs', array('projectid' => $projectid, 'status' => $status, 'version' => $version)));
    }

    function countReports($projectid, $version=FALSE, $sql=FALSE)
    {
        if ($version)
            $where = array('projectid' => $projectid, 'version' => $version);
        else
            $where = array('projectid' => $projectid);

        if ($sql)
            $req = $this->ct_db->select('projects_bugs', $where, '*', $sql);
        else
            $req = $this->ct_db->select('projects_bugs', $where);

        return count($req);
    }

    function load($bug_id, $loadby='id')
    {
        if ($this->loaded)
            return TRUE;
        else
        {
            $req = $this->ct_db->select('projects_bugs', array($loadby => $bug_id), '*', 'LIMIT 1');

            if (count($req) == 1)
            {
                $this->id = $req[0]['id'];
                $this->projectid = $req[0]['projectid'];
                $this->name = $req[0]['name'];
                $this->text = $req[0]['text'];
                $this->allow_nl2br = $req[0]['allow_nl2br'];
                $this->authorid = $req[0]['authorid'];
                $this->version = $req[0]['version'];
                $this->priority = $req[0]['priority'];
                $this->type = $req[0]['type'];
                $this->status = $req[0]['status'];
                $this->assignedid = $req[0]['assignedid'];
                $this->datetime = $req[0]['datetime'];

                $this->loaded = TRUE;
                return TRUE;
            }
            else
                return FALSE;
        }
    }

    function delete()
    {
        if (isset($this->id))
            $this->ct_db->delete('projects_bugs', array('id' => $this->id));
    }

    function getAnswers()
    {
        if ($this->loaded)
            return $this->ct_db->select('projects_bugs_answers', array('bugid' => $this->id), '*', 'ORDER BY id ASC');
    }

    function addAnswer($array)
    {
        return $this->ct_db->insert('projects_bugs_answers', $array);
    }

    function getAttachements()
    {
        if ($this->loaded)
            return $this->ct_db->select('projects_bugs_attachements', array('bugid' => $this->id), '*', 'ORDER BY id ASC');
    }

    function addAttachements($array)
    {
        return $this->ct_db->insert('projects_bugs_attachements', $array);
    }

    function deleteAttachements($id)
    {
        $this->ct_db->delete('projects_bugs_attachements', array('id' => $id, 'bugid' => $this->id));
        $this->ct_db->delete('projects_bugs_log', array('bugid' => $this->id, 'attachement' => $id));
    }

    function getLog($rule='ASC')
    {
        if ($this->loaded)
            return $this->ct_db->select('projects_bugs_log', array('bugid' => $this->id), '*', 'ORDER BY datetime '.$rule);
    }

    function addLog($array)
    {
        return $this->ct_db->insert('projects_bugs_log', $array);
    }

    function updateField($field, $value)
    {
        if (isset($this->id))
            $this->ct_db->update('projects_bugs', array($field => $value), array('id' => $this->id));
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

    function getProjectid()
    {
        if ($this->loaded)
            return $this->projectid;
    }

    function setProjectid($projectid)
    {
        $this->updateField('projectid', $projectid);
        $this->projectid = $projectid;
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

    function getAuthorid()
    {
        if ($this->loaded)
            return $this->authorid;
    }

    function setAuthorid($authorid)
    {
        $this->updateField('authorid', $authorid);
        $this->authorid = $authorid;
    }

    function getVersion()
    {
        if ($this->loaded)
            return $this->version;
    }

    function setVersion($version)
    {
        $this->updateField('version', $version);
        $this->version = $version;
    }

    function getPriority()
    {
        if ($this->loaded)
            return $this->priority;
    }

    function setPriority($priority)
    {
        $this->updateField('priority', $priority);
        $this->priority = $priority;
    }

    function getType()
    {
        if ($this->loaded)
            return $this->type;
    }

    function setType($type)
    {
        $this->updateField('type', $type);
        $this->type = $type;
    }

    function getStatus()
    {
        if ($this->loaded)
            return $this->status;
    }

    function setStatus($status)
    {
        $this->updateField('status', $status);
        $this->status = $status;
    }

    function getAssignedid()
    {
        if ($this->loaded)
            return $this->assignedid;
    }

    function setAssignedid($assignedid)
    {
        $this->updateField('assignedid', $assignedid);
        $this->assignedid = $assignedid;
    }

    function getDatetime()
    {
        if ($this->loaded)
            return $this->datetime;
    }

    function setDatetime($datetime)
    {
        $this->updateField('datetime', $datetime);
        $this->datetime = $datetime;
    }
}
?>