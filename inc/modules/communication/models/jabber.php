<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2012 Erwan Briand <erwan@codingteam.net>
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
 * This file contains the Jabber class
 *
 * Implement XMPP Discovery on a conferece component to get a list of all
 * chatrooms.
 */


class Jabber {
    private $ct_db;

    function __construct($db)
    {
        $this->ct_db = $db;
    }


    /**
     * Get rooms
     *
     * Get the list of all chatrooms.
     * @return
     *   An array.
     */
    function getRooms()
    {
        return $this->ct_db->select('projects_jabber', FALSE);
    }


    /**
     * Update disco
     *
     * Start a XMPP connection to make a disco on the conference component.
     * @param $authorized_rooms
     *   The list of rooms to check.
     * @param $sql
     *   If you want to put something in the SQL request.
     * @return
     *   An array.
     */
    function updateDisco($authorized_rooms, $sql='')
    {
        $cfg = getClass('config', $this->ct_db);
        $return = array();

        $timestamp = $cfg->get('jabber', 'disco-timestamp');
        if (!$timestamp || ( $timestamp + (60 * 15) ) < time())
        {
            set_time_limit(0);

            $cfg->update('jabber', 'disco-timestamp', time());
            require_once(CT_BASEDIR.'/inc/libs/class.jabber.php');

            $mucserver = $cfg->get('jabber', 'muc');

            $jab = new JabberPHP;
            $jab->server = $cfg->get('jabber', 'server');
            $jab->port = 5222;
            $jab->username = $cfg->get('jabber', 'username');
            $jab->password = $cfg->get('jabber', 'password');
            $jab->resource = 'DISCOBOT';

            $jab->Connect();
            $jab->SendAuth();

            foreach ($authorized_rooms as $room)
            {
                $jid = $room['jid'].'@'.$mucserver;

                if (!$packet_info = $jab->SendIq($jid, 'get', 'info1',
                                    'http://jabber.org/protocol/disco#info'))
                    break;

                $desc = '';
                $nb = 0;

                if (isset($packet_info['iq']['#']['query']['0']['#']['identity']['0']['@']['name']))
                    $desc = $packet_info['iq']['#']['query']['0']['#']['identity']['0']['@']['name'];

                // Search in data form if there's a field containing the occupants number
		if (isset($packet_info['iq']['#']['query']['0']['#']['x']['0']['#']['field']))
		{
                    $data_form_fields = $packet_info['iq']['#']['query']['0']['#']['x']['0']['#']['field'];

                    foreach ($data_form_fields as $field)
                    {
                        if (isset($field['@']['var']) and $field['@']['var'] == 'muc#roominfo_occupants' and isset($field['#']['value']['0']['#']))
                        {
                            $nb = $field['#']['value']['0']['#'];
                            break;
                        }
                    }
                }

                $this->ct_db->update('projects_jabber',
                                     array('desc' => $desc, 'nbuser' => $nb),
                                     array('jid' => $room['jid']));
            }
            $jab->Disconnect();

            deleteCacheVersion('/jabber', TRUE);
        }

        $req = $this->ct_db->select('projects_jabber', FALSE, '*', $sql);
        for ($i=0; $i<count($req); $i++)
             array_push($return, array('jid' => $req[$i]['jid'],
                                       'desc' => $req[$i]['desc'],
                                       'nbuser' => $req[$i]['nbuser'],
                                       'projectid' => $req[$i]['projectid']));

        return $return;
    }
}
?>