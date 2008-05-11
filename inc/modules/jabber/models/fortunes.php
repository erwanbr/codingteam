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

class Fortunes {
    private $ct_db;
    public $id, $vote, $text, $unregistered_nick, $registered_id, $author_ip, $datetime;

    function __construct($db)
    {
        $this->ct_db = $db;
    }

    function pretty_fortune($string)
    {
        $fortune = nl2br(htmlspecialchars($string));

        preg_match_all('!&lt;([a-zA-Z0-9]+)&gt;!', $fortune, $nicks);
        $colors = array('#a34526', '#c000ff', '#32cd32', '#388a99', '#045723', '#7c7c7c', '#ff8a00',
                        '#94452d', '#244b5a', '#32645a', '#527bad', '#8e8e8e', '#ff3030', '#ea4ca6');

        $all_nicks = array();
        foreach ($nicks[1] as $nick)
            if (!in_array($nick, $all_nicks))
                array_push($all_nicks, $nick);

        for ($i=0; $i<count($all_nicks); $i++)
        {
            $color = $colors[rand(0, (count($colors) - 1))];

            $fortune = str_replace('&lt;'.$all_nicks[$i].'&gt;', '&lt;<span style="color: '.$color.';">'.$all_nicks[$i].'</span>&gt;', $fortune);
            $fortune = preg_replace("/\* ".$all_nicks[$i]."(.*)/", '<span style="color: '.$color.';font-style: italic;">* '.$all_nicks[$i].'\\1</span>', $fortune);

            array_splice($colors, array_search($color, $colors), 1);
        }

        return $fortune;
    }

    function getLatestFortunes($start, $max)
    {
        $req0 = $this->ct_db->select('jabber_fortunes', FALSE);
        $req1 = $this->ct_db->select('jabber_fortunes', FALSE, '*', 'ORDER BY id DESC LIMIT '.$start.','.$max);
        
        return array(count($req0), $req1);
    }

    function getTopFortunes($start, $max)
    {
        $req0 = $this->ct_db->select('jabber_fortunes', FALSE);
        $req1 = $this->ct_db->select('jabber_fortunes', FALSE, '*', 'ORDER BY vote DESC LIMIT '.$start.','.$max);
        
        return array(count($req0), $req1);
    }

    function add($fortune)
    {
        return $this->ct_db->insert('jabber_fortunes', array('text' => $fortune['text'],
                                                             'unregistered_nick' => $fortune['unregistered_nick'],
                                                             'registered_id' => $fortune['registered_id'],
                                                             'author_ip' => $_SESSION['ip'],
                                                             'datetime' => date('Y-m-d H:i:s')
                                                            ));
    }

    function remove($id)
    {
        $this->ct_db->delete('jabber_fortunes', array('id' => $id));
    }

    function load($fortuneid)
    {
        if ($this->loaded)
            return TRUE;
        else
        {

            $req = $this->ct_db->select('jabber_fortunes', array('id' => $fortuneid), '*');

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

    function updateField($field, $value)
    {
        if (isset($this->id))
            $this->ct_db->update('jabber_fortunes', array($field => $value), array('id' => $this->id));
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

    function getVote()
    {
        if ($this->loaded)
            return $this->vote;
    }

    function setVote($vote)
    {
        $this->updateField('vote', $vote);
        $this->vote = $vote;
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