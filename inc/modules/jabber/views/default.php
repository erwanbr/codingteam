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

class View {
    private $session, $db, $page, $error, $langlist, $lang;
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
        
        $this->maincontent = '';

        // Meta tags
        $this->metatags = array('title'       => i18n('Chat rooms list - Jabber'),
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Load the Jabber class
        $this->jabber = getClass('jabber.jabber', $this->ct_db);
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function showPage()
    {
        if (!empty($this->page[2]) && $this->page[2] == 'default')
        {
            list($orderby, $rule) = explode(':', $this->page[3]);

            if (!empty($this->page[4]) && is_numeric($this->page[4]))
                $page = $this->page[4] - 1;
        }

        if (!in_array($orderby, array('jid', 'desc', 'nbuser')))
        {
            global $baseurl;
            Header('Location: '.$baseurl.'jabber/default/nbuser:desc');
        }

        if (!in_array($rule, array('desc', 'asc')))
            exit('Error.');

        $max = 50;
        if(!$page)
        {
            $start = 0;
            $page = 0;
        }
        else
            $start = $page * $max;

        $rooms_list = $this->jabber->getRooms();
        $nb_rooms = count($rooms_list);
        $sql = 'ORDER BY LOWER(`'.$orderby.'`) '.strtoupper($rule).', jid ASC LIMIT '.$start.','.$max;

        $disco = $this->jabber->updateDisco($rooms_list, $sql);
        $cfg = getClass('config', $this->ct_db);
        $mucserver = $cfg->get('jabber', 'muc');

        $this->maincontent .= '<h1>'.i18n('Chat rooms list').'</h1>
        <p>'.i18n("This is the list of all the Jabber rooms of every projects hosted on the forge. You can join them even if you don't have a Jabber account.").'</p>
        <table style="width: 100%;margin-top: 15px;">
        <thead><tr>
        <th style="width: 15%;"';
        if ($orderby == 'jid')            
            $this->maincontent .= ' class="current-th"';
        $this->maincontent .= '>
        <a href="jabber/default/jid:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
        <a href="jabber/default/jid:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
        '.i18n('Room name').'</th>
        <th';
        if ($orderby == 'desc')            
            $this->maincontent .= ' class="current-th"';
        $this->maincontent .= '>
        <a href="jabber/default/desc:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
        <a href="jabber/default/desc:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
        '.i18n('Description').'</th>
        <th style="width: 10%;"';
        if ($orderby == 'nbuser')            
            $this->maincontent .= ' class="current-th"';
        $this->maincontent .= '>
        <a href="jabber/default/nbuser:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
        <a href="jabber/default/nbuser:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
        '.i18n('Occupants').'</th>
        <th style="width: 42px;" colspan="2">&nbsp;</th>
        </tr></thead>
        <tfoot>
        <tr>
        <td colspan="2">';

        $i = 0;

        if($nb_rooms > $max)
        {
            while($i < ($nb_rooms / $max))
            {
                if($i != $page)
                {
                    $this->maincontent .= '&nbsp;<a href="jabber/default/'.$orderby.':'.$rule;
                    if ($i != 0)
                        $this->maincontent .= '/'.($i + 1);
                    $this->maincontent .= '">'.($i + 1).'</a>';
                }
                else
                {
                    $this->maincontent .= '&nbsp;<b>'.($i + 1).'</b>';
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
            
        $this->maincontent .= '&nbsp;</td>
        <td style="text-align: right;" colspan="3">'.i18n('%(first)d → %(max)d of %(total)d',
                                                          array('first' => $write,
                                                                'max' => $total,
                                                                'total' => $nb_rooms
                                                         )).'</td>
        </tr>
        </tfoot>
        <tbody>';

        $i = 0;
        foreach ($disco as $room)
        {
            if ($i & 1)
                $color = '#f0f0f0';
            else
                $color = '#fff';

            $prj = getClass('projects.projects', $this->ct_db);
            $prj->load($room['projectid']);
            $projectdbname = htmlspecialchars($prj->getDbname());

            $this->maincontent .= '<tr>
            <td';
            if ($orderby == 'jid')            
                $this->maincontent .= ' class="current-td"';
            else
                $this->maincontent .= ' style="background: '.$color.';"';
                
            $this->maincontent .= '><a href="xmpp:'.htmlspecialchars($room['jid']).'@'.$mucserver.'?join">'.htmlspecialchars($room['jid']).'</a></td>
            <td';
            if ($orderby == 'desc')            
                $this->maincontent .= ' class="current-td"';
            else
                $this->maincontent .= ' style="background: '.$color.';"';
                
            $this->maincontent .= '>'.htmlspecialchars($room['desc']).'</td>
            <td';
            if ($orderby == 'nbuser')            
                $this->maincontent .= ' class="current-td center"';
            else
                $this->maincontent .= ' class="center" style="background: '.$color.';"';
            $this->maincontent .= '>'.$room['nbuser'].'</td>';

            $this->maincontent .= '<td class="center" style="background: '.$color.';"><a href="project/'.$projectdbname.'/jabber/join/'.$room['jid'].'" title="'.i18n('Join the room').'"><img src="public/images/icons/stock/image/stock_draw-callouts.png" alt="Start chat" /></a></td>';

            global $basedir;
            if (is_dir($basedir.'/public/muclogs/'.$room['jid'].'@'.$mucserver))
                $this->maincontent .= '<td class="center" style="background: '.$color.';"><a href="public/muclogs/'.$room['jid'].'@'.$mucserver.'" title="'.i18n('View the log').'"><img src="public/images/icons/apps/logviewer.png" alt="Log viewer" /></a></td>';
            else
                $this->maincontent .= '<td class="center" style="background: '.$color.';">&nbsp;</td>';

            $this->maincontent .= '</tr>';

            $i ++;
        }

        $this->maincontent .= '</tbody>
        </table>';


        return $this->maincontent;
    }
}
?>