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
 * This file contains the Commits class
 *
 * Commits class is used to get latests commits, get a list of commit for a
 * given project, get a list of contributors for a given project and to add
 * a new commit in the database.
 */


class Commits {
    private $ct_db;
    protected $id, $projectid, $prev_rev, $new_rev, $log, $author, $datetime;

    function __construct($db)
    {
        $this->ct_db = $db;
    }


    /**
     * Count
     *
     * Return the overall number of reported bugs.
     *
     * @return
     *   An integer.
     */
    function count()
    {
        $sql = $this->ct_db->select('projects_commits', FALSE, 'COUNT(id)');
        return $sql[0]['COUNT(id)'];
    }


    /**
     * Get latests commits
     *
     * Return the latests commits for the whole forge or one project.
     *
     * @param $projectid (optional)
     *   A project's unique identifier.
     * @param $limit (optional)
     *   A limit for commits return.
     * @return
     *   An array of commits.
     */
    function getLatests($projectid=FALSE, $limit=5)
    {
        if ($projectid)
            return $this->ct_db->select('projects_commits',
                                     array('projectid' => $projectid), '*',
                                     'ORDER BY id DESC LIMIT '.$limit);
        else
            return $this->ct_db->select('projects_commits', FALSE, '*',
                                     'ORDER BY id DESC LIMIT '.$limit);
    }


    /**
     * Get by interval
     *
     * Get all commits in a given date interval.
     * @param $projectid
     *   The project's identifier.
     * @param $date
     *   The date to start from.
     * @param $days
     *   The number of days to go back.
     * @return
     *   An array of commits.
     */
    function getByInterval($projectid, $date, $days)
    {
        $date_up = strtotime($date);
        $date_down = ($date_up - (86400 * $days));

        $l = date('Y-m-d H:i:s', $date_up);
        $f = date('Y-m-d H:i:s', $date_down);

        return $this->ct_db->select('projects_commits',
                                 array('projectid' => $projectid,
                                       'datetime' => array($f, $l, 'BETWEEN')),
                                 '*', 'ORDER BY id DESC');
    }


    /**
     * Get project history
     *
     * Return a complete history for a project.
     *
     * @param $projectid
     *   A project's unique identifier.
     * @return
     *   An array of commits classed by authors.
     */
    function getProjectHistory($projectid)
    {
        $sql = $this->ct_db->select('projects_commits',
                                 array('projectid' => $projectid),
                                 'datetime', 'ORDER BY author DESC');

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


    /**
     * Get project contributors
     *
     * Get all commit's authors.
     *
     * @param $projectid
     *   A project's unique identifier.
     * @return
     *   An array of contributors with contributions number.
     */
    function getProjectContributors($projectid)
    {
        $sql = $this->ct_db->select('projects_commits',
                                 array('projectid' => $projectid),
                                 'author', 'ORDER BY author DESC');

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


    /**
     * Retrieve commit
     *
     * Attempt to retrieve a commit given a project id and its identifier in
     * the SCM, not the database one.
     *
     * @param $projectid
     *   A project's unique identifier.
     * @param $commitid
     *   Some external value id/new_rev.
     * @return
     *   An array of data describing it, or FALSE.
     */
    function retrieveCommit($projectid, $commitid)
    {
        $req = $this->ct_db->select('projects_commits',
                                    array('projectid' => $projectid,
                                          'new_rev'   => $commitid),
                                          '*', 'LIMIT 1');

        if (count($req) == 1)
            return array($req[0]['log'], $req[0]['datetime'], $req[0]['author'],
                         array($req[0]['prev_rev'], $req[0]['new_rev']));
        else
            return FALSE;
    }


    /**
     * Push a commit in the database
     *
     * Add a commit in the database.
     *
     * @param $projectid
     *   A project's unique identifier.
     * @param $new_rev
     *   The new revision.
     * @param $prev_rev
     *   The previous revision.
     * @param $log
     *   The commit's log message.
     * @param $author
     *   The commit's author.
     * @param $datetime
     *   The commit's datetime.
     * @return
     *   Database treatment output.
     */
    function push($projectid, $new_rev, $prev_rev, $log, $author, $datetime)
    {
        return $this->ct_db->insert('projects_commits',
                                 array('projectid' => $projectid,
                                       'prev_rev' => $prev_rev,
                                       'new_rev' => $new_rev,
                                       'log' => $log,
                                       'author' => $author,
                                       'datetime' => $datetime));
    }
}
?>
