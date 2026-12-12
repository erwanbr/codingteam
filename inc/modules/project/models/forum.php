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
 * This file contains the Forum class for projects.
 */


class Forum {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $datetime,
           $loaded;

    private $ct_db;
    public $id, $projectid, $category, $title, $text, $allow_nl2br,
           $unregistered_nick, $registered_id, $author_ip, $answers,
           $last_answer_id, $is_open;

    function __construct($db)
    {
        $this->ct_db = $db;
        $this->loaded = FALSE;
    }


    /**
     * Count
     *
     * Return the overall number of reported bugs.
     * @return
     *   An integer.
     */
    function count()
    {
        $sql = $this->ct_db->select('projects_forum', NULL, 'COUNT(id)');
        return $sql[0]['COUNT(id)'];
    }


    /**
     * Get topics
     *
     * Get the list of topics posted in all projects forum.
     * @param $sql (optional)
     *   SQL rules to append.
     * @return
     *   An array.
     */
    function getAllTopics($sql='')
    {
        $req = $this->ct_db->select('projects_forum, projects_forum_answers, projects',
        'WHERE (projects_forum.last_answer_id=projects_forum_answers.id AND projects.id=projects_forum.projectid AND projects.is_private=0) ORDER BY IFNULL(last_answer_datetime, '.
        'UNIX_TIMESTAMP(projects_forum.datetime)) DESC '.$sql,
        'projects_forum.*, UNIX_TIMESTAMP(projects_forum_answers.datetime) as last_answer_datetime, projects.dbname, projects.is_private, projects.name, projects.logo');

        return $req;
    }


    /**
     * Get project history
     *
     * Return a complete history for a project.
     *
     * @param $projectid
     *   A project's unique identifier.
     * @return
     *   An array of topics classed by datetime.
     */
    function getProjectHistory($projectid)
    {
        $sql = $this->ct_db->select('projects_forum',
                                 array('projectid' => $projectid),
                                 'datetime', 'ORDER BY datetime DESC');

        $forums = array();
        foreach ($sql as $forum)
        {
            $datetime = mb_substr($forum['datetime'], 0, 7);

            if (isset($forums[$datetime]))
                $forums[$datetime] = $forums[$datetime] + 1;
            else
                $forums[$datetime] = 1; 
        }

        return $forums;
    }


    /**
     * Get topics by interval
     *
     * Get all topics added in a given date interval.
     * @param $projectid
     *   The project's identifier.
     * @param $date
     *   The date to start from.
     * @param $days
     *   The number of days to go back.
     * @return
     *   An array of topics.
     */
    function getTopicsByInterval($projectid, $date, $days)
    {
        $date_up = strtotime($date);
        $date_down = ($date_up - (86400 * $days));

        $l = date('Y-m-d H:i:s', $date_up);
        $f = date('Y-m-d H:i:s', $date_down);

        return $this->ct_db->select('projects_forum',
                                    array('projectid' => $projectid,
                                          'datetime' => array($f, $l, 'BETWEEN')),
                                    '*', 'ORDER BY id DESC');
    }


    /**
     * Get answers by interval
     *
     * Get all answers added in a given date interval.
     * @param $projectid
     *   The project's identifier.
     * @param $date
     *   The date to start from.
     * @param $days
     *   The number of days to go back.
     * @return
     *   An array of answers.
     */
    function getAnswersByInterval($projectid, $date, $days)
    {
        $date_up = strtotime($date);
        $date_down = ($date_up - (86400 * $days));

        $l = date('Y-m-d H:i:s', $date_up);
        $f = date('Y-m-d H:i:s', $date_down);
        $s = date('Y-m-d H:i:s', 0);

        return $this->ct_db->select('projects_forum, projects_forum_answers',
array('projects_forum.projectid'        => $projectid,
      'projects_forum.datetime'         => array($s, $l, 'BETWEEN'),
      'projects_forum_answers.datetime' => array($f, $l, 'BETWEEN'),
      'projects_forum_answers.postid'   => array('projects_forum.id', 'FIELD')),
      '*', 'ORDER BY projects_forum_answers.id DESC');
    }


    /**
     * Get latest messages
     *
     * Get all latest topics posted on a project's forum.
     * @param $pid
     *   The project's identifier.
     * @return
     *   An array of topics.
     */
    function getLatestMessages($pid)
    {
        return $this->ct_db->select('projects_forum',
                                    array('projectid' => $pid),
                                    '*', 'ORDER BY id DESC LIMIT 5');
    }


    /**
     * Add an answer
     *
     * Add an answer to a topic.
     * @param $postid
     *   The topic's identifier.
     * @return
     *   The PDO output.
     */
    function addAnswer($postid, $array)
    {
        return $this->ct_db->insert('projects_forum_answers',
                      array('postid'            => $postid,
                            'text'              => $array['text'],
                            'allow_nl2br'       => $array['allow_nl2br'],
                            'unregistered_nick' => $array['unregistered_nick'],
                            'registered_id'     => $array['registered_id'],
                            'author_ip'         => $array['author_ip'],
                            'datetime'          => $array['datetime']));
    }


    /**
     * Edit an answer
     *
     * Edit an already posted answer.
     * @param $postid
     *   The answer's identifier.
     * @param $array
     *   An array describing the new answer.
     * @return
     *   The PDO output.
     */
    function editAnswer($postid, $array)
    {
        return $this->ct_db->update('projects_forum_answers',
                                 array('text'        => $array['text'],
                                       'allow_nl2br' => $array['allow_nl2br']),
                                 array('id' => $postid));
    }


    /**
     * Load an answer
     *
     * Get an answer by id.
     * @param $postid
     *   The answer's identifier.
     * @return
     *   The answer.
     */
    function loadAnswer($postid)
    {
        $req = $this->ct_db->select('projects_forum_answers',
                                    array('id' => $postid),
                                    '*');

        return $req[0];
    }


    /**
     * Delete an answer
     *
     * Delete an answer by id and postid.
     * @param $id
     *   The answer's identifier.
     * @param $postid
     *   The topic's identifier.
     * @return
     *   The PDO output.
     */
    function deleteAnswer($id, $postid)
    {
        return $this->ct_db->delete('projects_forum_answers',
                                    array('id' => $id, 'postid' => $postid));
    }


    /**
     * Add a topic
     *
     * Post a topic on the project's forum.
     * @param $projectid
     *   The project's identifier.
     * @param $array
     *   An array describing the new topic.
     * @return
     *   The PDO output.
     */
    function addTopic($projectid, $array)
    {
        return $this->ct_db->insert('projects_forum',
                      array('projectid'         => $projectid,
                            'category'          => $array['category'],
                            'title'             => $array['title'],
                            'text'              => $array['text'],
                            'allow_nl2br'       => $array['allow_nl2br'],
                            'unregistered_nick' => $array['unregistered_nick'],
                            'registered_id'     => $array['registered_id'],
                            'author_ip'         => $array['author_ip'],
                            'datetime'          => $array['datetime'],
                            'is_open'           => TRUE));
    }


    /**
     * Count topics
     *
     * Return the number of topics in a category of a project's forum.
     * @param $category
     *   The category of the topics.
     * @param $projectid
     *   The project's identifier.
     * @return
     *   The number of topics.
     */
    function countTopics($category, $projectid)
    {
        return count($this->ct_db->select('projects_forum',
                                          array('projectid' => $projectid,
                                                'category'  => $category), 'id'));
    }


    /**
     * Count messages
     *
     * Return the number of messages (topics and answers) in a category
     * of a project's forum.
     * @param $category
     *   The category of the messages.
     * @param $projectid
     *   The project's identifier.
     * @return
     *   The number of messages.
     */
    function countMessages($category, $projectid)
    {
        $topics = $this->ct_db->select('projects_forum',
                                       array('projectid' => $projectid,
                                             'category'  => $category),
                                       'answers');
        $global = count($topics);

        foreach ($topics as $topic)
            $global = $global + $topic['answers'];

        return $global;
    }


    /**
     * Get topics
     *
     * Get the list of topics posted in a category of a project's forum.
     * @param $category
     *   The category of the messages.
     * @param $projectid
     *   The project's identifier.
     * @param $sql (optional)
     *   SQL rules to append.
     * @return
     *   An array.
     */
    function getTopics($category, $projectid, $sql='')
    {
        $req = $this->ct_db->select('projects_forum',
        'AS a WHERE a.projectid='.$projectid.' AND a.category="'.$category.'"'.
        ' ORDER BY IFNULL(last_answer_datetime, UNIX_TIMESTAMP(a.datetime)) '.
        'DESC '.$sql,
        '*, (SELECT UNIX_TIMESTAMP(datetime) FROM `projects_forum_answers` '.
        'AS b WHERE b.id=a.last_answer_id) AS last_answer_datetime');

        return $req;
    }


    /**
     * Get latest topics
     *
     * Get the topics of every category of a project's forum, the latest
     * active first.
     * @param $projectid
     *   The project's identifier.
     * @param $sql (optional)
     *   SQL to add (a LIMIT).
     * @return
     *   An array of topics.
     */
    function getLatestTopics($projectid, $sql='')
    {
        return $this->ct_db->select('projects_forum',
        'AS a WHERE a.projectid='.(int)$projectid.
        ' ORDER BY IFNULL(last_answer_datetime, UNIX_TIMESTAMP(a.datetime)) '.
        'DESC '.$sql,
        '*, (SELECT UNIX_TIMESTAMP(datetime) FROM `projects_forum_answers` '.
        'AS b WHERE b.id=a.last_answer_id) AS last_answer_datetime');
    }


    /**
     * Delete a topic
     *
     * Delete a topic in the forum (due to SQL foreign keys, answers will be
     * automatically deleted by the database system - cool, isn't it?).
     * @param $projectid
     *   The project's identifier.
     * @param $id
     *   The topic's identifier.
     * @return
     *   The PDO outpout.
     */
    function deleteTopic($projectid, $id)
    {
        return $this->ct_db->delete('projects_forum',
                                    array('projectid' => $projectid,
                                          'id'        => $id));
    }


    /**
     * Toggle close
     *
     * If a topic is open, close it. And if it's closed, open it. As you can
     * see, this is a hard concept.
     * @param $projectid
     *   The project's identifier.
     * @param $id
     *   The topic's identifier.
     * @return
     *   The PDO outpout.
     */
    function toggleClose($projectid, $id)
    {
        $req = $this->ct_db->select('projects_forum', array('id' => $id),
                                    'is_open');

        if ($req[0]['is_open'])
            $value = FALSE;
        else
            $value = TRUE;

        return $this->ct_db->update('projects_forum',
                                    array('is_open' => $value),
                                    array('projectid' => $projectid,
                                          'id'        => $id));
    }


    /**
     * Unload
     *
     * Unoad a topic.
     */
    function unload()
    {
        $this->loaded = FALSE;
        
        unset($this->id, $this->projectid, $this->category, $this->title,
              $this->text, $this->allow_nl2br, $this->unregistered_nick,
              $this->registered_id, $this->author_ip, $this->answers,
              $this->last_answer_id, $this->is_open);
    }


    /**
     * Load
     *
     * Load a topic.
     * @param $post_id
     *   The topic's identifier.
     * @param $loadby (optional)
     *   Another field than id to load a topic.
     * @return
     *   TRUE if its loaded.
     */
    function load($post_id, $loadby='id')
    {
        if ($this->loaded)
            return TRUE;
        else
        {
            $req = $this->ct_db->select('projects_forum',
                                        array($loadby => $post_id),
                                        '*', 'LIMIT 1');

            if (count($req) == 1)
            {
                $this->id = $req[0]['id'];
                $this->projectid = $req[0]['projectid'];
                $this->category = $req[0]['category'];
                $this->title = $req[0]['title'];
                $this->text = $req[0]['text'];
                $this->allow_nl2br = $req[0]['allow_nl2br'];
                $this->unregistered_nick = $req[0]['unregistered_nick'];
                $this->registered_id = $req[0]['registered_id'];
                $this->author_ip = $req[0]['author_ip'];
                $this->answers = $req[0]['answers'];
                $this->last_answer_id = $req[0]['last_answer_id'];
                $this->datetime = $req[0]['datetime'];
                $this->is_open = $req[0]['is_open'];

                $this->loaded = TRUE;
                return TRUE;
            }
            else
                return FALSE;
        }
    }

    function getAnswersList($sql='')
    {
        $req0 = count($this->ct_db->select('projects_forum_answers',
                                           array('postid' => $this->id)));

        $req1 = $this->ct_db->select('projects_forum_answers',
                                     array('postid' => $this->id), '*', $sql);
        
        return array($req0, $req1);
    }

    function getInvolvedUsers()
    {
        $involved = array();

        if ($this->registered_id != 0)
            array_push($involved, $this->registered_id);

        $answers = self::getAnswersList();
        foreach ($answers[1] as $answer)
        {
            $registeredid = $answer['registered_id'];

            if ($registeredid != 0)
                array_push($involved, $registeredid);
        }

        return array_unique($involved);
    }

    function updateField($field, $value)
    {
        if (isset($this->id))
            $this->ct_db->update('projects_forum', array($field => $value),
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

    function getCategory()
    {
        if ($this->loaded)
            return $this->category;
    }

    function setCategory($category)
    {
        $this->updateField('category', $category);
        $this->category = $category;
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

    function getAnswers()
    {
        if ($this->loaded)
            return $this->answers;
    }

    function setAnswers($answers)
    {
        $this->updateField('answers', $answers);
        $this->answers = $answers;
    }

    function getLast_answer_id()
    {
        if ($this->loaded)
            return $this->last_answer_id;
    }

    function setLast_answer_id($last_answer_id)
    {
        $this->updateField('last_answer_id', $last_answer_id);
        $this->last_answer_id = $last_answer_id;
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

    function getIs_open()
    {
        if ($this->loaded)
            return $this->is_open;
    }

    function setIs_open($is_open)
    {
        $this->updateField('is_open', $is_open);
        $this->is_open = $is_open;
    }
}
?>