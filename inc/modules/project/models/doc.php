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

class Doc {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $loaded;

    private $ct_db;
    public $id, $projectid, $link, $text, $log, $allow_nl2br, $is_public, 
           $datetime, $unregistered_nick, $registered_id, $author_ip;

    function __construct($db)
    {
        $this->ct_db = $db;
        $this->loaded = FALSE;
    }


    /**
     * Get project history
     *
     * Return a complete history for a project.
     *
     * @param $projectid
     *   A project's unique identifier.
     * @return
     *   An array of pages classed by datetime.
     */
    function getProjectHistory($projectid)
    {
        $sql = $this->ct_db->select('projects_doc',
                                 array('projectid' => $projectid),
                                 'datetime', 'ORDER BY datetime DESC');

        $doc = array();
        foreach ($sql as $_doc)
        {
            $datetime = mb_substr($_doc['datetime'], 0, 7);

            if (isset($doc[$datetime]))
                $doc[$datetime] = $doc[$datetime] + 1;
            else
                $doc[$datetime] = 1; 
        }

        return $doc;
    }


    /**
     * Count
     *
     * Count all items.
     * @param $project (optional)
     *   A project identifier.
     * @ return
     *   An integer.
     */
     function count($projectid=FALSE)
     {
        $sql = $this->ct_db->select('projects_doc',
                                    (($projectid) ? array('projectid' => $projectid) : NULL),
                                    'COUNT(*)');

        return $sql[0]['COUNT(*)'];
     }


    /**
     * Get pages by interval
     *
     * Get all pages added in a given date interval.
     * @param $projectid
     *   The project's identifier.
     * @param $date
     *   The date to start from.
     * @param $days
     *   The number of days to go back.
     * @return
     *   An array of pages.
     */
    function getByInterval($projectid, $date, $days)
    {
        $date_up = strtotime($date);
        $date_down = ($date_up - (86400 * $days));

        $l = date('Y-m-d H:i:s', $date_up);
        $f = date('Y-m-d H:i:s', $date_down);

        return $this->ct_db->select('projects_doc',
                array('projectid' => $projectid,
                      'datetime' => array($f, $l, 'BETWEEN')),
                '*', 'ORDER BY id DESC');
    }


    /**
     * Get pages
     *
     * List the pages of a project.
     * @param $projectid
     *   The project's identifier.
     * @return
     *   An array: the name of each page, the date of its latest revision and
     *   its number of revisions.
     */
    function getPages($projectid)
    {
        return $this->ct_db->select('', '',
                'link, MAX(datetime) AS updated, COUNT(*) AS revisions FROM projects_doc WHERE projectid = '.(int)$projectid.' GROUP BY link',
                'ORDER BY link');
    }


    /**
     * Get latest
     *
     * Get 10 latest documentation pages.
     * @param $projectid
     *   The project's identifier.
     * @return
     *   An array of pages.
     */
    function getLatest($projectid)
    {
        return $this->ct_db->select('projects_doc',
                array('projectid' => $projectid),
                '*', 'ORDER BY id DESC LIMIT 10');
    }


    /**
     * Add a page
     *
     * Add a page in the documentation.
     * @param $projectid
     *   The project's identifier.
     * @param $array
     *   An array describing the new page.
     * @return
     *   The PDO output.
     */
    function addPage($projectid, $array)
    {
        return $this->ct_db->insert('projects_doc',
                array('projectid'         => $projectid,
                      'link'              => $array['link'],
                      'text'              => $array['text'],
                      'log'               => $array['log'],
                      'allow_nl2br'       => $array['allow_nl2br'],
                      'is_public'         => $array['is_public'],
                      'datetime'          => $array['datetime'],
                      'unregistered_nick' => $array['unregistered_nick'],
                      'registered_id'     => $array['registered_id'],
                      'author_ip'         => $array['author_ip']));
    }


    /**
     * Unload
     *
     * Unload a previously loaded page.
     */
    function unload()
    {
        $this->loaded = FALSE;
        
        unset($this->id, $this->projectid, $this->link, $this->text,
              $this->log, $this->allow_nl2br, $this->is_public,
              $this->datetime, $this->unregistered_nick, $this->registered_id,
              $this->author_ip);
    }


    /**
     * Load
     *
     * Load a documentation page.
     * @param $projectid
     *   The project's identifier.
     * @param $link
     *   The link name of the page.
     * @param $timestamp
     *   The timestamp of the page's version (default is LATEST).
     * @return
     *   TRUE if the page is loaded.
     */
    function load($projectid, $link, $timestamp='LATEST')
    {
        if ($this->loaded)
            return TRUE;
        else
        {
            if ($timestamp == 'LATEST')
                $where = array('projectid' => $projectid, 'link' => $link);
            else
            {
                $date = date('Y-m-d H:i:s', $timestamp);
                $where = array('projectid' => $projectid,
                               'link'      => $link,
                               'datetime'  => $date);
            }

            $req = $this->ct_db->select('projects_doc', $where,
                                        '*', 'ORDER BY id DESC LIMIT 1');

            if (count($req) == 1)
            {
                $this->id = $req[0]['id'];
                $this->projectid = $req[0]['projectid'];
                $this->link = $req[0]['link'];
                $this->text = $req[0]['text'];
                $this->log = $req[0]['log'];
                $this->allow_nl2br = $req[0]['allow_nl2br'];
                $this->is_public = $req[0]['is_public'];
                $this->datetime = $req[0]['datetime'];
                $this->unregistered_nick = $req[0]['unregistered_nick'];
                $this->registered_id = $req[0]['registered_id'];
                $this->author_ip = $req[0]['author_ip'];

                $this->loaded = TRUE;
                return TRUE;
            }
            else
                return FALSE;
        }
    }

    function getPageLog()
    {
        if ($this->loaded)
            return $this->ct_db->select('projects_doc',
                    array('projectid' => $this->projectid,
                          'link' => $this->link), '*', 'ORDER BY id DESC');
    }

    function isLatest()
    {
        if ($this->loaded)
        {
            $req = $this->ct_db->select('projects_doc',
                    array('projectid' => $this->projectid,
                          'link' => $this->link),
                    '*', 'ORDER BY id DESC LIMIT 1');

            if ($this->id == $req[0]['id'])
                return TRUE;
            else
                return FALSE; 
        }
        else
            return TRUE;
    }

    function updateField($field, $value)
    {
        if (isset($this->id))
            $this->ct_db->update('projects_doc', array($field => $value),
                                                 array('id' => $this->id));
    }

    function getId()
    {
        if ($this->loaded)
            return $this->id;
    }

    function getProjectid()
    {
        if ($this->loaded)
            return $this->projectid;
    }

    function getLink()
    {
        if ($this->loaded)
            return $this->link;
    }

    function getText(): string
    {
        if ($this->loaded)
            return (string)$this->text;

        return '';
    }

    function getLog()
    {
        if ($this->loaded)
            return $this->log;
    }

    function getAllownl2br()
    {
        if ($this->loaded)
            return $this->allow_nl2br;
    }

    function getIs_public()
    {
        if ($this->loaded)
            return $this->is_public;
    }

    function getDatetime()
    {
        if ($this->loaded)
            return $this->datetime;
    }

    function getUnregistered_nick()
    {
        if ($this->loaded)
            return $this->unregistered_nick;
    }

    function getRegistered_id()
    {
        if ($this->loaded)
            return $this->registered_id;
    }

    function getAuthor_ip()
    {
        if ($this->loaded)
            return $this->author_ip;
    }
}
?>