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

/**
 * @file
 * This file contains the Fortunes class
 *
 * Provide abilities to manage and use fortunes.
 */


class Fortunes {
    private $ct_db;
    public $id, $vote, $text, $unregistered_nick,
           $registered_id, $author_ip, $datetime;

    function __construct($db)
    {
        $this->ct_db = $db;
    }


    /**
     * Pretty fortune
     *
     * Colorize nicknames in a fortune.
     * @param $string
     *   The fortune text.
     * @return
     *   The colorized fortune.
     */
    public function pretty_fortune($string)
    {
        $fortune = nl2br(htmlspecialchars($string));

        preg_match_all('!&lt;([a-zA-Z0-9]+)&gt;!', $fortune, $nicks);
        $colors = array('#a34526', '#c000ff', '#32cd32', '#388a99',
                        '#045723', '#7c7c7c', '#ff8a00', '#94452d',
                        '#244b5a', '#32645a', '#527bad', '#8e8e8e',
                        '#ff3030', '#ea4ca6');

        $all_nicks = array();
        foreach ($nicks[1] as $nick)
            if (!in_array($nick, $all_nicks))
                array_push($all_nicks, $nick);

        for ($i=0; $i<count($all_nicks); $i++)
        {
            $color = $colors[rand(0, (count($colors) - 1))];

            $fortune = str_replace('&lt;'.$all_nicks[$i].'&gt;',
                                   '&lt;<span style="color: '.$color.';">'.
                                   $all_nicks[$i].'</span>&gt;', $fortune);

            $fortune = preg_replace("/\* ".$all_nicks[$i]."(.*)/",
                                    '<span style="color: '.$color.
                                    ';font-style: italic;">* '.$all_nicks[$i].
                                    '\\1</span>', $fortune);

            array_splice($colors, array_search($color, $colors), 1);
        }

        return $fortune;
    }


    /**
     * Get latest fortunes
     *
     * Get the latest fortunes from the database.
     * @param $start
     *   The id to start.
     * @param $max
     *   The id to stop.
     * @return
     *   An array with fortunes.
     */
    public function getLatestFortunes($start, $max)
    {
        $req0 = $this->ct_db->select('jabber_fortunes', FALSE);
        $req1 = $this->ct_db->select('jabber_fortunes', FALSE, '*',
                                     'ORDER BY id DESC LIMIT '.$start.','.$max);
        
        return array(count($req0), $req1);
    }


    /**
     * Get top fortunes
     *
     * Get the top-ranked fortunes from the database.
     * @param $start
     *   The id to start.
     * @param $max
     *   The id to stop.
     * @return
     *   An array with fortunes.
     */
    public function getTopFortunes($start, $max)
    {
        $req0 = $this->ct_db->select('jabber_fortunes', FALSE);
        $req1 = $this->ct_db->select('jabber_fortunes', FALSE, '*',
                                     'ORDER BY vote DESC LIMIT '.$start.','.$max);
        
        return array(count($req0), $req1);
    }


    /**
     * Add
     *
     * Add a new fortune in the database.
     * @param $fortune
     *   An array representating the fortune.
     * @return
     *   PDO output.
     */
    public function add($fortune)
    {
        return $this->ct_db->insert('jabber_fortunes',
                    array('text' => $fortune['text'],
                          'unregistered_nick' => $fortune['unregistered_nick'],
                          'registered_id' => $fortune['registered_id'],
                          'author_ip' => $_SESSION['ip'],
                          'datetime' => date('Y-m-d H:i:s')));
    }


    /**
     * Remove
     *
     * Remove a fortune from the database.
     * @param $id
     *   The id of the fortune to delete.
     */
    public function remove($id)
    {
        $this->ct_db->delete('jabber_fortunes', array('id' => $id));
    }


    /**
     * Load
     *
     * Load a fortune object from the database.
     * @param $fortuneid
     *   The id of the fortune to load.
     * @return
     *   TRUE if the fortune exists.
     */
    public function load($fortuneid)
    {
        if ($this->loaded)
            return TRUE;
        else
        {

            $req = $this->ct_db->select('jabber_fortunes',
                                        array('id' => $fortuneid), '*');

            if (count($req) == 1)
            {
                $this->id = $req[0]['id'];
                $this->vote = $req[0]['vote'];
                $this->link = $req[0]['link'];
                $this->text = $req[0]['text'];
                $this->unregistered_nick = $req[0]['unregistered_nick'];
                $this->registered_id = $req[0]['registered_id'];
                $this->author_ip = $req[0]['author_ip'];
                $this->datetime = $req[0]['datetime'];

                $this->loaded = TRUE;
                return TRUE;
            }
            else
                return FALSE;
        }
    }


    protected function updateField($field, $value)
    {
        if (isset($this->id))
            $this->ct_db->update('jabber_fortunes', array($field => $value),
                                                    array('id' => $this->id));
    }

    public function getId()
    {
        if ($this->loaded)
            return $this->id;
    }

    public function setId($id)
    {
        $this->updateField('id', $id);
        $this->id = $id;
    }

    public function getVote()
    {
        if ($this->loaded)
            return $this->vote;
    }

    public function setVote($vote)
    {
        $this->updateField('vote', $vote);
        $this->vote = $vote;
    }

    public function getText()
    {
        if ($this->loaded)
            return $this->text;
    }

    public function setText($text)
    {
        $this->updateField('text', $text);
        $this->text = $text;
    }

    public function getUnregistered_nick()
    {
        if ($this->loaded)
            return $this->unregistered_nick;
    }

    public function setUnregistered_nick($unregistered_nick)
    {
        $this->updateField('unregistered_nick', $unregistered_nick);
        $this->unregistered_nick = $unregistered_nick;
    }

    public function getRegistered_id()
    {
        if ($this->loaded)
            return $this->registered_id;
    }

    public function setRegistered_id($registered_id)
    {
        $this->updateField('registered_id', $registered_id);
        $this->registered_id = $registered_id;
    }

    public function getAuthor_ip()
    {
        if ($this->loaded)
            return $this->author_ip;
    }

    public function setAuthor_ip($author_ip)
    {
        $this->updateField('author_ip', $author_ip);
        $this->author_ip = $author_ip;
    }

    public function getDatetime()
    {
        if ($this->loaded)
            return $this->datetime;
    }

    public function setDatetime($datetime)
    {
        $this->updateField('datetime', $datetime);
        $this->datetime = $datetime;
    }

}
?>