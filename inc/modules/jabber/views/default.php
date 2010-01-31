<?php
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2010 CodingTeam (See AUTHORS and THANKS for details)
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

class View {
    private $ct_session, $ct_db, $page, $error, $langlist, $lang;
    public $metatags, $maincontent;

    function __construct($session, $db, $page, $error, $langlist, $lang)
    {
        // Variables
        $this->ct_session = $session;
        $this->ct_db = $db;
        $this->page = $page;
        $this->error = $error;
        $this->langlist = $langlist;
        $this->lang = $lang;

        // Meta tags
        $this->metatags = array('title' => i18n('Chat rooms list - Jabber'));

        // Load the Jabber class
        $this->jabber = getClass('jabber.jabber', $this->ct_db);
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'default.tpl';

        // Get an ordered Jabber rooms list
        if (!empty($this->page[2]) && $this->page[2] == 'default')
        {
            list($orderby, $rule) = explode(':', $this->page[3]);

            if (!empty($this->page[4]) && is_numeric($this->page[4]))
                $page = $this->page[4] - 1;
        }

        if (!in_array($orderby, array('jid', 'desc', 'nbuser')))
            Header('Location: '.CT_BASEURL.'jabber/default/nbuser:desc');

        if (!in_array($rule, array('desc', 'asc')))
            exit('Error.');

        $max = 50;
        if(!isset($page))
        {
            $start = 0;
            $page = 0;
        }
        else
            $start = $page * $max;

        $rooms_list = $this->jabber->getRooms();
        $nb_rooms = count($rooms_list);
        $sql = 'ORDER BY '.( ($orderby != 'nbuser') ? 'LOWER(`'.$orderby.'`)' :
               $orderby).' '.strtoupper($rule).', jid ASC LIMIT '.
               $start.','.$max;

        $disco = $this->jabber->updateDisco($rooms_list, $sql);
        $cfg = getClass('config', $this->ct_db);
        $mucserver = $cfg->get('jabber', 'muc');

        // Pagination
        $i = 0;
        $pagination = '';
        if($nb_rooms > $max)
        {
            while($i < ($nb_rooms / $max))
            {
                if($i != $page)
                {
                    $pagination .= '&nbsp;<a href="jabber/default/'.$orderby.
                                   ':'.$rule;
                    if ($i != 0)
                        $pagination .= '/'.($i + 1);
                    $pagination .= '">'.($i + 1).'</a>';
                }
                else
                {
                    $pagination .= '&nbsp;<strong>'.($i + 1).'</strong>';
                }

                $i++;
            }
        }

        if ($i > ($page + 1))
            $total = $max * ($page + 1);
        else
            $total = $nb_rooms;

        if ($nb_rooms == 0)
            $write = $start;
        else
            $write = ($start + 1);

        $construct['pagination'] = array('list' => $pagination,
                                   'infos' => i18n('%(first)d → %(max)d of '.
                                                   '%(total)d',
                                                array('first' => $write,
                                                       'max' => $total,
                                                       'total' => $nb_rooms)));

        // Table content
        $i = 0;
        $rooms_list = array();
        foreach ($disco as $room)
        {
            $prj = getClass('projects.projects', $this->ct_db);
            $prj->load($room['projectid']);
            $projectdbname = htmlspecialchars($prj->getDbname());

            $rooms_list[$i] = array('jid_link' => 'xmpp:'.
                                               htmlspecialchars($room['jid']).
                                               '@'.$mucserver.'?join',
                                    'jid' => htmlspecialchars($room['jid']),
                                    'desc' => htmlspecialchars($room['desc']),
                                    'nbuser' => $room['nbuser'],
                                    'http_link' => 'project/'.$projectdbname.
                                                   '/jabber/join/'.$room['jid']);

            $bd = 'public/muclogs';
            if (is_dir(CT_BASEDIR.'/'.$bd.'/'.$room['jid'].'@'.$mucserver))
                $rooms_list[$i]['logs'] = $bd.'/'.$room['jid'].'@'.$mucserver;
            else
                $rooms_list[$i]['logs'] = FALSE;

            $i ++;
        }
        $construct['rooms'] = $rooms_list;
        $construct['orderby'] = $orderby;

        return $construct;
    }
}
?>