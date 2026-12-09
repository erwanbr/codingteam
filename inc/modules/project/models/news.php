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
 * This file contains the News class for projects.
 */


class News {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $allow_nl2br,
           $authorid,
           $datetime,
           $id,
           $link,
           $loaded,
           $projectid,
           $text,
           $title;

    private $ct_db;

    function __construct($db)
    {
        $this->ct_db = $db;
        $this->loaded = FALSE;
    }


    /**
     * Count
     *
     * Count all items.
     * @param $project
     *   A project identifier.
     * @ return
     *   An integer.
     */
     function count($projectid)
     {
        $sql = $this->ct_db->select('projects_news',
                                    array('projectid' => $projectid),
                                    'COUNT(*)');

        return $sql[0]['COUNT(*)'];
     }


    /**
     * Get global last news
     *
     * Get latest news for all projects.
     * @param $l (optional)
     *   A limit.
     * @return
     *   The latest news posted on the forge.
     */
    function getGlobalLastNews($l=4)
    {
        return $this->ct_db->select('projects_news', FALSE,
                                    '*', 'ORDER BY id DESC LIMIT '.$l);
    }


    /**
     * Get news by interval
     *
     * Get all news added in a given date interval.
     * @param $projectid
     *   The project's identifier.
     * @param $date
     *   The date to start from.
     * @param $days
     *   The number of days to go back.
     * @return
     *   An array of news.
     */
    function getNewsByInterval($projectid, $date, $days)
    {
        $date_up = strtotime($date);
        $date_down = ($date_up - (86400 * $days));

        $l = date('Y-m-d H:i:s', $date_up);
        $f = date('Y-m-d H:i:s', $date_down);

        return $this->ct_db->select('projects_news',
                                    array('projectid' => $projectid,
                                          'datetime' => array($f, $l, 'BETWEEN')),
                                    '*', 'ORDER BY id DESC');
    }


    /**
     * Get latest news
     *
     * Get all latest news for a given project.
     * @param $projectid
     *   The project's identifier.
     * @param $limit (optional)
     *   A limit (5 by default).
     * @return
     *   An array.
     */
    function getLatestNews($projectid, $limit=5)
    {
        return $this->ct_db->select('projects_news',
                                    array('projectid' => $projectid), '*',
                                    'ORDER BY id DESC LIMIT '.$limit);
    }


    /**
     * Add a news
     *
     * Post a news into a project.
     * @param $projectid
     *   The project's identifier.
     * @param $array
     *   An array describing the news.
     * @return
     *   The PDO output.
     */
    function addNews($projectid, $array)
    {
        return $this->ct_db->insert('projects_news',
                array('projectid' => $projectid,
                      'link' => $array['link'],
                      'title' => $array['title'],
                      'text' => $array['text'],
                      'allow_nl2br' => $array['allow_nl2br'],
                      'authorid' => $array['authorid'],
                      'datetime' => $array['datetime']));
    }


    /**
     * Get news
     *
     * Get news for a project and according a limit.
     * @param $projectid
     *   The project's identifier.
     * @param $limit
     *   A numerical limit for news.
     * @return
     *   An array for the pagination.
     */
    function getNews($projectid, $limit)
    {
        $req0 = $this->ct_db->select('projects_news',
                                     array('projectid' => $projectid), 'id');

        $req1 = $this->ct_db->select('projects_news',
                                     array('projectid' => $projectid), '*',
                                     'ORDER BY ABS(id) DESC '.$limit);

        return array(count($req0), $req1);
    }


    /**
     * Load
     *
     * Load a news.
     * @param $array
     *   An array: [0] is the id and [1] is the link.
     * @return
     *   TRUE if loaded.
     */
    function load($array)
    {
        if ($this->loaded)
            return TRUE;
        else
        {
            $req = $this->ct_db->select('projects_news',
                               array('id' => $array[0], 'link' => $array[1]),
                               '*', 'LIMIT 1');

            if (count($req) == 1)
            {
                $this->id = $req[0]['id'];
                $this->projectid = $req[0]['projectid'];
                $this->link = $req[0]['link'];
                $this->title = $req[0]['title'];
                $this->text = $req[0]['text'];
                $this->allow_nl2br = $req[0]['allow_nl2br'];
                $this->authorid = $req[0]['authorid'];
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
            $this->ct_db->delete('projects_news', array('id' => $this->id));
    }

    function updateField($field, $value)
    {
        if (isset($this->id))
            $this->ct_db->update('projects_news', array($field => $value),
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

    function getLink()
    {
        if ($this->loaded)
            return $this->link;
    }

    function setLink($link)
    {
        $this->updateField('link', $link);
        $this->link = $link;
    }

    function getTitle()
    {
        if ($this->loaded)
            return $this->title;
    }

    function setTitle($title)
    {
        $this->updateField('title', $title);
        $this->title = $title;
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