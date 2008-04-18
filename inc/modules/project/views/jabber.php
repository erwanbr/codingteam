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
    public $is_cachable, $metatags, $maincontent;
    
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
        
        // Cache activation
        if (!empty($this->page[4]) && !empty($this->page[5]) && $this->page[4] == 'join')
            $this->is_cachable = FALSE;
        else
        {
            // Cache activation for 15 minutes only
            $this->is_cachable = TRUE;
            $this->time_expire = 60 * 15;
        }

        if (empty($this->page[2]))
        {
            global $baseurl;
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.$baseurl.'projects');
            exit(); 
        }

        if (!ereg("^[0-9a-z_-]+$", $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError(_('Project not found.'), 0);

        $this->isvalid = $this->project->getValidity();
        if (!$this->isvalid)
            $this->error->displayError(_('This project have to be validated.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->downloads = $this->project->getDownloads();

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_jabber = getClass('project.jabber', $this->ct_db);

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        $this->metatags = array('title'       => sprintf(_('Jabber - %s'), $this->name),
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showRSS()
    {
    }

    function treatForms()
    {
        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
            {
                // Clean POST values
                foreach ($_POST as $key => $value)
                    if (!is_scalar($value))
                        exit('Error.');

                if (count($_POST) == 1)
                {
                    
                    $this->form_jid = $this->ct_db->cleanentry($_POST['jid'], TRUE);

                    if (empty($this->form_jid))
                        exit('Error.');

                    $this->project_jabber->addRoom($this->id, array('jid' => $this->form_jid));
                    global $baseurl;
                    Header('Location: '.$baseurl.'project/'.$this->dbname.'/jabber');
                }
            }
    }

    function showPage()
    {
        if (!empty($this->page[4]) && $this->page[4] == 'delete' && !empty($this->page[5])) 
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $this->project_jabber->deleteRoom($this->id, $this->page[5], $this->dbname);

        $cfg = getClass('config', $this->ct_db);
        $mucserver = $cfg->get('jabber', 'muc');
        $this->maincontent .= '<h1>'._('Jabber').'</h1>';

        if (!empty($this->page[4]) && !empty($this->page[5]) && $this->page[4] == 'join')
        {
            if (!$this->project_jabber->roomExists($this->id, $this->page[5]))
                exit('Error.');

            $this->maincontent .= '<h2>'.sprintf(_('You are currently speaking on %s room'), '<a href="xmpp:'.htmlspecialchars($this->page[5]).'@'.$mucserver.'?join">'.htmlspecialchars($this->page[5]).'</a>').'</h2>';

            if (!$this->ct_session->isLogged() && !isset($_POST['nickname']))
            {
                $this->maincontent .= '<form action="'.getURLByTags($this->page).'" method="post">
                <p>
                <strong>'._('Nickname:').'</strong>&nbsp;<input type="text" name="nickname" /><br />
                <input type="submit" class="submit" value="'._('Join the room!').'" />
                </p>
                </form>';
            }
            else
            {
                if (!$this->ct_session->isLogged() && isset($_POST['nickname']))
                    $this->maincontent .= '<iframe src ="inc/libs/muckl/muckl.html?nick='.htmlspecialchars($_POST['nickname']).'&room='.htmlspecialchars($this->page[5]).'" width="100%" scrolling="no" height="500px"></iframe>';
                else
                {
                    $user = getUser($_SESSION['id'], $this->ct_db);
                    $nick = htmlspecialchars($user->getNickname());

                    $this->maincontent .= '<iframe src ="inc/libs/muckl/muckl.html?nick='.htmlspecialchars($nick).'&room='.htmlspecialchars($this->page[5]).'" width="100%" scrolling="no" height="500px"></iframe>';
                }
            } 
        }
        else
        {
            $this->maincontent .= '<table style="width: 100%;margin-top: 15px;">
            <thead><tr>
            <th style="width: 15%;">'._('Room name').'</th>
            <th>'._('Description').'</th>
            <th style="width: 10%;" class="current-th center">'._('Occupants').'</th>
            <th style="width: 42px;" colspan="2">&nbsp;</th>
            </tr></thead>
            <tbody>';

            if (count($this->project_jabber->getRooms($this->id)) > 0)
            {
                foreach ($this->project_jabber->getRooms($this->id) as $room)
                {
                    $this->maincontent .= '<tr>
                    <td><a href="xmpp:'.htmlspecialchars($room['jid']).'@'.$mucserver.'?join">'.htmlspecialchars($room['jid']).'</a></td>
                    <td>'.htmlspecialchars($room['desc']);

                    if ($this->ct_session->isLogged())
                        if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                            $this->maincontent .= ' <a href="project/'.$this->dbname.'/jabber/delete/'.$room['jid'].'">'._('(delete)').'</a>';

                    $this->maincontent .= '</td>
                    <td class="current-td center">'.$room['nbuser'].'</td>';

                    $this->maincontent .= '<td class="center"><a href="project/'.$this->dbname.'/jabber/join/'.$room['jid'].'" title="'._('Join the room').'"><img src="public/images/icons/stock/image/stock_draw-callouts.png" alt="Start chat" /></a></td>';

                    global $basedir;
                    if (is_dir($basedir.'/public/muclogs/'.$room['jid'].'@'.$mucserver))
                        $this->maincontent .= '<td class="center"><a href="public/muclogs/'.$room['jid'].'@'.$mucserver.'" title="'._('View the log').'"><img src="public/images/icons/apps/logviewer.png" alt="Log viewer" /></a></td>';
                    else
                        $this->maincontent .= '<td class="center">&nbsp;</td>';

                    $this->maincontent .= '</tr>';
                }
            }
            else
                $this->maincontent .= '<tr><td><em>'._('No rooms.').'</em></td></tr>';

            $this->maincontent .= '</tbody>
            </table>';

            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                {
                    $this->maincontent .= '<div style="clear: left;" class="adminbox"><h3>'._('Add a room').'</h3>';

                    $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post" enctype="multipart/form-data">
                    <p>
                    <strong>'._('Jabber ID: ').'</strong>&nbsp;<input type="text" name="jid" style="width: 200px;" />@'.$mucserver.'<br /><br />
                    <input class="submit" type="submit" value="'._('Add this room').'" />
                    </p>
                    </form>
                    </div>';
                }
        }

        return $this->maincontent;
    }
}
?>