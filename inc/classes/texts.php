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

class Texts {
    private $db;
    
    function __construct ($db)
    {
        $this->db = $db;
    }

    function update ($page, $title, $text, $allow_nl2br, $nickname, $date)
    {
        $idn = count($this->db->select('texts', array('page' => $page), 'page'));
        if ($idn === 0)
            $this->db->insert('texts', array('page' => $page,
                                             'title' => $title,
                                             'text' => $text,
                                             'allow_nl2br' => $allow_nl2br,
                                             'date' => $date,
                                             'author' => $nickname,
                                            ));
        else
            $this->db->update('texts', array('title' => $title,
                                             'text' => $text,
                                             'allow_nl2br' => $allow_nl2br,
                                             'date' => $date,
                                             'author' => $nickname,
                                            ), array('page' => $page));

    }

    function get ($page)
    {
        $req = $this->db->select('texts', array('page' => $page), 'page, title, text, allow_nl2br, date, author');
        if (count($req) == 1) 
            return array('title' => $req[0]['title'],
                         'text' => $req[0]['text'],
                         'allow_nl2br' => $req[0]['allow_nl2br'],
                         'date' => $req[0]['date'],
                         'author' => $req[0]['author']);
        else
            return FALSE;
    }
}
?>