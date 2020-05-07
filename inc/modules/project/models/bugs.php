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

class Bugs {
    private $ct_db;
    public $id, $uniqueprojectid, $projectid, $name, $text, $unregistered_nick,
           $registered_id, $author_ip, $version, $milestone, $priority, $type,
           $status, $assignedid, $tags, $datetime;

    function __construct($db)
    {
        $this->ct_db = $db;
        $this->loaded = FALSE;
    }


    /**
     * Count
     *
     * Return the overall number of reported bugs.
     * @param $where (optional)
     *   A SQL rule.
     * @return
     *   An integer.
     */
    function count($where=FALSE)
    {
        $sql = $this->ct_db->select('projects_bugs', $where, 'COUNT(id)');
        return $sql[0]['COUNT(id)'];
    }


    /**
     * Get project history
     *
     * Return a complete history for a project.
     * @param $projectid
     *   A project's unique identifier.
     * @return
     *   An array of bugs reported by datetime.
     */
    function getProjectHistory($projectid)
    {
        $sql = $this->ct_db->select('projects_bugs',
                                 array('projectid' => $projectid),
                                 'datetime', 'ORDER BY datetime DESC');

        $bugs = array();
        foreach ($sql as $bug)
        {
            $author = mb_substr($bug['datetime'], 0, 7);

            if (isset($bugs[$author]))
                $bugs[$author] = $bugs[$author] + 1;
            else
                $bugs[$author] = 1;
        }

        return $bugs;
    }


    /**
     * Bug has attachement
     *
     * Return the number of attachements for a bug report.
     * @param $id
     *   The bug's identifier.
     * @return
     *   An integer.
     */
    function bugHasAttachement($id)
    {
        return count($this->ct_db->select('projects_bugs_attachements',
                                          array('bugid' => $id), '*', 'LIMIT 1'));
    }


    /**
     * Get attachement by id
     *
     * Get a bug's attachement by its identifier.
     * @param $id
     *   The attachement's identifier.
     * @return
     *   The attachement.
     */
    function getAttachementById($id)
    {
        return $this->ct_db->select('projects_bugs_attachements',
                                    array('id' => $id), '*', 'LIMIT 1');
    }


    /**
     * Get answer by id
     *
     * Get a bug's answer by its identifier.
     * @param $id
     *   The answer's identifier.
     * @return
     *   The asnwer.
     */
    function getAnswerById($id)
    {
        return $this->ct_db->select('projects_bugs_answers',
                                    array('id' => $id), '*', 'LIMIT 1');
    }


    /**
     * Delete answer by id
     *
     * Delete a bug's answer by its identifier.
     * @param $id
     *   The answer's identifier.
     * @return
     *   The PDO output.
     */
    function deleteAnswerById($id)
    {
        return $this->ct_db->delete('projects_bugs_answers',
                                    array('id' => $id));
    }


    /**
     * Add a bug
     *
     * Add a bug into a project.
     * @param $projectid
     *   The project's identifier.
     * @param $array
     *   An array describing the bug.
     * @return
     *   The PDO output.
     */
    function addBug($projectid, $array)
    {
        $id =  $this->ct_db->insert('projects_bugs',
                      array('projectid'         => $projectid,
                            'name'              => $array['name'],
                            'text'              => $array['text'],
                            'allow_nl2br'       => $array['allow_nl2br'],
                            'unregistered_nick' => $array['unregistered_nick'],
                            'registered_id'     => $array['registered_id'],
                            'author_ip'         => $array['author_ip'],
                            'version'           => $array['version'],
                            'milestone'         => '',
                            'priority'          => 'normal',
                            'type'              => $array['type'],
                            'status'            => 'unconfirmed',
                            'tags'              => '',
                            'datetime'          => $array['datetime']));

        // Get unique projects identifier
        $ticket = $this->load($id);
        return $this->getUniqueProjectid();
    }


    /**
     * Get bugs count by assignation
     *
     * Get the number of bugs filed that are assigned to someone.
     * @param $projectid
     *   The project's identifier.
     * @param $userid
     *   The user's identifier.
     * @param $milestone
     *   A milestone.
     * @param $status (optional)
     *   A status.
     * @return
     *   An integer.
     */
     function getBugsCountByAssignation($projectid, $userid, $milestone,
                                        $status=FALSE)
     {
        if ($status)
            $where = array('projectid' => $projectid, 'assignedid' => $userid,
                           'milestone' => $milestone, 'status' => $status);
        else
            $where = array('projectid' => $projectid, 'assignedid' => $userid,
                           'milestone' => $milestone);

        $req = $this->ct_db->select('projects_bugs', $where, 'COUNT(*)');
        return $req[0]['COUNT(*)'];
    }


    /**
     * Get developers
     *
     * Get the developers that have assigned bugs.
     * @param $projectid
     *   The project's identifier.
     * @return
     *   An array of developers.
     */
    function getDevelopersByProject($projectid)
    {
        $req = $this->ct_db->select('projects_bugs', array('projectid' => $projectid), 'assignedid', 'GROUP BY assignedid');

        $assign = array();
        foreach ($req as $item)
            if ($item['assignedid'] != 0)
                array_push($assign, $item['assignedid']);

        return $assign;
    }

    /**
     * Get bugs by version
     *
     * Get all bugs filed under a specified version.
     * @param $projectid
     *   The project's identifier.
     * @param $version
     *   The version.
     * @param $sql (optional)
     *   Optional SQL rules.
     * @param $mile (optional)
     *   Select on milestone and not on version.
     * @param $mode (optional)
     *   Optional mode (O: open bugs, 1: closed bugs, 2: all bugs).
     * @return
     *   An array of bugs.
     */
    function getBugsByVersion($projectid, $version, $sql=FALSE, $mile=FALSE,
                              $mode=2)
    {
        $field = (($mile) ? 'milestone' : 'version');

        $rule = 'SELECT * FROM `projects_bugs` ';
        $paramArray = array();

        $rule .= " WHERE (`projectid` = ? AND `".$field."` = ?";
        array_push($paramArray, $projectid);
        array_push($paramArray, $version);

        if ($mode == 0)
        {
            $rule .= " AND `status` != 'resolved' AND `status` != 'rejected')";
        }
        elseif ($mode == 1)
        {
            $rule .= " AND (`status` = 'resolved' OR `status` = 'rejected'))";
        }
        elseif ($mode == 2)
        {
            $rule .= ")";
        }

        if ($sql)
            $rs = $this->ct_db->dbclass->prepare($rule.' '.$sql);
        else
            $rs = $this->ct_db->dbclass->prepare($rule);

        $rs->execute($paramArray);

        return $rs->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Count reports by status
     *
     * Count all reports filed under a status.
     * @param $projectid
     *   The project's identifier.
     * @param $version
     *   The version.
     * @param $mode
     *   Mode (O: open bugs, 1: closed bugs, 2: all bugs).
     * @param $mile (optional)
     *   If TRUE, count on milestones rather than versions.
     * @return
     *   An array of bugs.
     */
    function countReportsByMode($projectid, $version, $mode, $mile=FALSE)
    {
        $field = (($mile) ? 'milestone' : 'version');

        $rule = 'SELECT * FROM `projects_bugs` ';
        $paramArray = array();

        $rule .= " WHERE (`projectid` = ? AND `".$field."` = ?";
        array_push($paramArray, $projectid);
        array_push($paramArray, $version);

        if ($mode == 0)
        {
            $rule .= " AND `status` != 'resolved' AND `status` != 'rejected')";
        }
        elseif ($mode == 1)
        {
            $rule .= " AND (`status` = 'resolved' OR `status` = 'rejected'))";
        }
        elseif ($mode == 2)
        {
            $rule .= ")";
        }

        $rs = $this->ct_db->dbclass->prepare($rule);
        $rs->execute($paramArray);
        $fetch = $rs->fetchAll(PDO::FETCH_ASSOC);

        return count($fetch);
    }


    /**
     * Get bugs
     *
     * Get all bugs.
     * @param $projectid
     *   The project's identifier.
     * @param $sql
     *   Optional SQL rules.
     * @return
     *   An array of bugs.
     */
    function getBugs($projectid, $sql=FALSE)
    {
        if ($sql)
            return $this->ct_db->select('projects_bugs',
                                        array('projectid' => $projectid),
                                        '*', $sql);
        else
            return $this->ct_db->select('projects_bugs',
                                        array('projectid' => $projectid));
    }


    /**
     * Get reports with filter
     *
     * Get an array of filtered reports.
     * @param $projectid
     *   The project's identifier.
     * @param $condition (optional)
     *   An array of coditon (key for field and value for condition).
     * @param $field (optional)
     *   All requested fields.
     * @return
     *   An array.
     */
    function getBugsWithFilter($projectid, $condition=array(), $field='*',
                               $optional=null)
    {
        $condition['projectid'] = $projectid;

        foreach ($condition as $name => $value)
            if (!in_array($name, array('type', 'status', 'assignedid',
                                       'version', 'milestone', 'projectid',
                                       'priority', 'name', 'text', 'tags')))
                unset($condition[$name]);

        return $this->ct_db->select('projects_bugs', $condition,
                                                     $field, $optional);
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


    /**
     * Get latest bugs
     *
     * Get latest bugs.
     * @param $projectid
     *   The project's identifier.
     * @param $sql
     *   Additional SQL rules.
     * @return
     *   An array of bugs.
     */
    function getLatestBugs($projectid, $sql)
    {
        return $this->ct_db->select('projects_bugs',
                                    array('projectid' => $projectid), '*', $sql);
    }


    /**
     * Count reports by status
     *
     * Count all reports filed under a status.
     * @param $projectid
     *   The project's identifier.
     * @param $status
     *   The status.
     * @param $version
     *   The version.
     * @param $mile (optional)
     *   If TRUE, count on milestones rather than versions.
     * @return
     *   An array of bugs.
     */
    function countReportsByStatus($projectid, $status, $version, $mile=FALSE)
    {
        $field = (($mile) ? 'milestone' : 'version');

        return count($this->ct_db->select('projects_bugs',
                                          array('projectid' => $projectid,
                                                'status'    => $status,
                                                $field      => $version)));
    }


    /**
     * Count reports
     *
     * Count all reports.
     * @param $projectid
     *   The project's identifier.
     * @param $version (optional)
     *   The version.
     * @param $sql (optional)
     *   SQL rules.
     * @param $mile (optional)
     *   If TRUE, count on milestones rather than versions.
     * @return
     *   An integer.
     */
    function countReports($projectid, $version=FALSE, $sql=FALSE, $mile=FALSE)
    {
        $field = (($mile) ? 'milestone' : 'version');

        if ($version)
            $where = array('projectid' => $projectid, $field => $version);
        else
            $where = array('projectid' => $projectid);

        if ($sql)
            $req = $this->ct_db->select('projects_bugs', $where, '*', $sql);
        else
            $req = $this->ct_db->select('projects_bugs', $where);

        return count($req);
    }


    /*
     * Get tags cloud
     *
     * Get all tags used in a project (with all related tickets).
     * @param $projectid
     *   The project's identifier.
     * @return
     *   An arry.
    */
    function getTagsCloud($projectid)
    {
        $_map = array();
        $tagscloud = array();
        $req = $this->ct_db->select('projects_bugs_tags',
                              array('projectid' => $projectid), '*');

        if (count($req) > 0)
            foreach ($req as $item)
            {
                $tagscloud[$item['id']] = array($item['name'], array());
                $_map[$item['name']] = $item['id'];
            }

        foreach ($this->getBugs($projectid) as $bug)
        {
            $bugobj = new Bugs($this->ct_db);

            if ($bugobj->load($bug['id']))
            {
                $tags = $bugobj->getTags();

                foreach ($tags as $tag)
                    array_push($tagscloud[$_map[$tag]][1], $bugobj->getUniqueProjectId());
            }
        }

        return $tagscloud;
    }


    /**
     * Load
     *
     * Load a bug.
     * @param $bug_id
     *   The bug's identifier.
     * @param $loadby
     *   The field.
     * @return
     *   TRUE if loaded.
     */
    function load($bug_id, $loadby='id')
    {
        if ($this->loaded)
            return TRUE;
        else
        {
            $req = $this->ct_db->select('projects_bugs',
                                        array($loadby => $bug_id),
                                        '*', 'LIMIT 1');

            if (count($req) == 1)
            {
                $this->id = $req[0]['id'];
                $this->uniqueprojectid = $req[0]['id_projectunique'];
                $this->projectid = $req[0]['projectid'];
                $this->name = $req[0]['name'];
                $this->text = $req[0]['text'];
                $this->allow_nl2br = $req[0]['allow_nl2br'];
                $this->unregistered_nick = $req[0]['unregistered_nick'];
                $this->registered_id = $req[0]['registered_id'];
                $this->author_ip = $req[0]['author_ip'];
                $this->version = $req[0]['version'];
                $this->priority = $req[0]['priority'];
                $this->type = $req[0]['type'];
                $this->status = $req[0]['status'];
                $this->milestone = $req[0]['milestone'];
                $this->assignedid = $req[0]['assignedid'];
                $this->tags = $req[0]['tags'];
                $this->datetime = $req[0]['datetime'];

                $this->loaded = TRUE;
                return TRUE;
            }
            else
                return FALSE;
        }
    }


    /**
     * Load by project
     *
     * Load a bug from a particular project according to the project's ID.
     * @param $bug_id_project
     *   The unique bug's identifier inside the given project.
     * @param $project_id
     *   The unique project's identifier.
     * @return
     *   TRUE if loaded.
     */
    function load_by_project($bug_id_project, $project_id)
    {
        if ($this->loaded)
            return TRUE;
        else
        {
            $req = $this->ct_db->select('projects_bugs',
                                array('id_projectunique' => $bug_id_project,
                                      'projectid'        => $project_id),
                                '*', 'LIMIT 1');

            if (count($req) == 1)
            {
                $this->id = $req[0]['id'];
                $this->uniqueprojectid = $req[0]['id_projectunique'];
                $this->projectid = $req[0]['projectid'];
                $this->name = $req[0]['name'];
                $this->text = $req[0]['text'];
                $this->allow_nl2br = $req[0]['allow_nl2br'];
                $this->unregistered_nick = $req[0]['unregistered_nick'];
                $this->registered_id = $req[0]['registered_id'];
                $this->author_ip = $req[0]['author_ip'];
                $this->version = $req[0]['version'];
                $this->priority = $req[0]['priority'];
                $this->type = $req[0]['type'];
                $this->status = $req[0]['status'];
                $this->milestone = $req[0]['milestone'];
                $this->assignedid = $req[0]['assignedid'];
                $this->tags = $req[0]['tags'];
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
            return $this->ct_db->select('projects_bugs_answers',
                                        array('bugid' => $this->id),
                                        '*', 'ORDER BY id ASC');
    }

    function addAnswer($array)
    {
        return $this->ct_db->insert('projects_bugs_answers', $array);
    }

    function getAttachements()
    {
        if ($this->loaded)
            return $this->ct_db->select('projects_bugs_attachements',
                                        array('bugid' => $this->id),
                                        '*', 'ORDER BY id ASC');
    }

    function addAttachements($array)
    {
        return $this->ct_db->insert('projects_bugs_attachements', $array);
    }

    function deleteAttachements($id)
    {
        $this->ct_db->delete('projects_bugs_attachements',
                             array('id' => $id, 'bugid' => $this->id));

        $this->ct_db->delete('projects_bugs_log',
                             array('bugid'       => $this->id,
                                   'attachement' => $id));
    }

    function getLog($rule='ASC')
    {
        if ($this->loaded)
            return $this->ct_db->select('projects_bugs_log',
                                        array('bugid' => $this->id),
                                        '*', 'ORDER BY datetime '.$rule);
    }

    function addLog($array)
    {
        return $this->ct_db->insert('projects_bugs_log', $array);
    }

    function getInvolvedUsers()
    {
        $involved = array();

        if ($this->registered_id != 0)
            array_push($involved, $this->registered_id);

        if ($this->loaded)
        {
            $logs = self::getLog();

            foreach ($logs as $log)
            {
                $registeredid = $log['registered_id'];

                if ($registeredid != 0)
                    array_push($involved, $registeredid);
            }
        }

        return array_unique($involved);
    }

    function updateField($field, $value)
    {
        if (isset($this->id))
            $this->ct_db->update('projects_bugs',
                                 array($field => $value),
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

    function getUniqueProjectid()
    {
        if ($this->loaded)
            return $this->uniqueprojectid;
    }

    function setUniqueProjectid($uniqueprojectid)
    {
        $this->updateField('id_projectunique', $uniqueprojectid);
        $this->uniqueprojectid = $uniqueprojectid;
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

    function getUnregistered_nick()
    {
        if ($this->loaded)
            return $this->unregistered_nick;
    }

    function setUnregistered_nick($unregistered_nick)
    {
        $this->updateField('unregistered_nick', $unregistered_nick);
        $this->unregistered_nick = $unregistered_nick;
    }

    function getRegistered_id()
    {
        if ($this->loaded)
            return $this->registered_id;
    }

    function setRegistered_id($registered_id)
    {
        $this->updateField('registered_id', $registered_id);
        $this->registered_id = $registered_id;
    }

    function getAuthor_ip()
    {
        if ($this->loaded)
            return $this->author_ip;
    }

    function setAuthor_ip($author_ip)
    {
        $this->updateField('author_ip', $author_ip);
        $this->author_ip = $author_ip;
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

    function getMilestone()
    {
        if ($this->loaded)
            return $this->milestone;
    }

    function setMilestone($milestone)
    {
        $this->updateField('milestone', $milestone);
        $this->version = $milestone;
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

    function getTags()
    {
        if ($this->loaded)
        {
            $tagsarray = array();
            $_tags = explode(',', $this->tags);

            foreach ($_tags as $item)
                if (is_numeric($item))
                {
                    $req = $this->ct_db->select('projects_bugs_tags',
                                          array('id'        => $item, 
                                                'projectid' => $this->projectid),
                                                '*', 'LIMIT 1');
                    if (count($req) == 1)
                        array_push($tagsarray, $req[0]['name']);
                }

            return $tagsarray;
        }
    }

    function setTags($tags)
    {
        $ticket_tags = $this->getTags();

        // Check for duplicates and add the tags
        foreach ($tags as $tag)
        {
            if (!in_array($tag, $ticket_tags))
            {
                $req = $this->ct_db->select('projects_bugs_tags',
                                      array('projectid' => $this->projectid,
                                            'name'      => $tag),
                                            '*', 'LIMIT 1');
                if (count($req) != 1)
                    $this->ct_db->insert('projects_bugs_tags', array(
                                         'projectid' => $this->projectid,
                                         'name'      => $tag));
            }
        }

        // Attach the tags
        $_tags_string = '';
        foreach ($tags as $item)
            if ($item != '')
                {
                    $req = $this->ct_db->select('projects_bugs_tags',
                                          array('projectid' => $this->projectid,
                                                'name'      => $item),
                                                '*', 'LIMIT 1');

                    foreach ($req as $ritem)
                        $_tags_string .= $ritem['id'].',';
                }

        $_tags_string = mb_substr($_tags_string, 0, mb_strlen($_tags_string) - 1);

        $this->updateField('tags', $_tags_string);
        $this->tags = $_tags_string;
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
