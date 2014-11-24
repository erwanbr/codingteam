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
 * This file contains a Mailman wrapper for CodingTeam.
 */


class Mailinglists {
    private $team, $ct_db;

    function __construct($db)
    {
        $this->team = NULL;
        $this->ct_db = $db;
    }


    public function load ($team)
    {
        $t_cl = getClass('teams.teams', $this->ct_db);
        if (!$t_cl->teamExists($team, 'dbname'))
            return FALSE;
        else
            $this->team = $t_cl->getDbname();
    }


    public function createList ($email)
    {
        if (is_null($this->team))
            return FALSE;

        exec('newlist '.$this->team.' '.$email.' '.uniqid());
    }


    public function deleteList ()
    {
        if (is_null($this->team))
            return FALSE;

        exec('rmlist '.$this->team);
    }


    public function addMember ($email)
    {
        if (is_null($this->team))
            return FALSE;

        exec('echo '.$email.' | add_members -r - '.$this->team);
    }


    public function removeMember ($email)
    {
        if (is_null($this->team))
            return FALSE;

        exec('remove_members '.$this->team.' '.$email);
    }
}
?>