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

class Commits {
    private $db;
    protected $id, $projectid, $prev_rev, $new_rev, $log, $author, $datetime;

    function __construct($db)
    {
        $this->db = $db;
    }

    function getLatests($projectid=FALSE, $limit=5)
    {
        if ($projectid)
            return $this->db->select('projects_commits', array('projectid' => $projectid), '*', 'ORDER BY datetime DESC LIMIT '.$limit);
        else
            return $this->db->select('projects_commits', FALSE, '*', 'ORDER BY datetime DESC LIMIT '.$limit);
    }

    function getProjectHistory($projectid)
    {
        $sql = $this->db->select('projects_commits', array('projectid' => $projectid), 'datetime', 'ORDER BY author DESC');

        $commits = array();
        foreach ($sql as $commit)
        {
            $author = mb_substr($commit['datetime'], 0, 7);

            if (isset($commits[$author]))
                $commits[$author] = $commits[$author] + 1;
            else
                $commits[$author] = 1; 
        }

        return $commits;
    }

    function getProjectContributors($projectid)
    {
        $sql = $this->db->select('projects_commits', array('projectid' => $projectid), 'author', 'ORDER BY author DESC');

        $commits = array();
        foreach ($sql as $commit)
        {
            $author = $commit['author'];

            if (isset($commits[$author]))
                $commits[$author] = $commits[$author] + 1;
            else
                $commits[$author] = 1; 
        }

        return $commits;
    }

    function push($projectid, $new_rev, $prev_rev, $log, $author, $datetime)
    {
        return $this->db->insert('projects_commits', array('projectid' => $projectid,
                                                           'prev_rev' => $prev_rev,
                                                           'new_rev' => $new_rev,
                                                           'log' => $log,
                                                           'author' => $author,
                                                           'datetime' => $datetime
                                                           ));
    }
}
?>