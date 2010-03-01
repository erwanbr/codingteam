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

        if (empty($this->page[2]))
        {
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.CT_BASEURL.'projects');
            exit(); 
        }

        if (!mb_ereg("^[0-9a-z_-]+$", $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->downloads = $this->project->getDownloads();
        $this->userid = $this->project->getUserid();
        $this->features = $this->project->getFeatures();

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'jabber');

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
        $this->metatags = array('title' => i18n('Jabber - %(name)s', array('name' => $this->name)));
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'chatroom'))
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
                    deleteCacheVersion('/project/'.$this->dbname.'/jabber', TRUE);
                    Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/jabber');
                }
            }
    }

    function constructView()
    {
        $construct = array();

        if (!empty($this->page[4]) && $this->page[4] == 'delete' && !empty($this->page[5])) 
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'chatroom'))
                {
                    $this->project_jabber->deleteRoom($this->id, $this->page[5], $this->dbname);
                    deleteCacheVersion('/project/'.$this->dbname.'/jabber', TRUE);
                }

        $cfg = getClass('config', $this->ct_db);
        $mucserver = $cfg->get('jabber', 'muc');

        if (!empty($this->page[4]) && !empty($this->page[5]) && $this->page[4] == 'join')
        {
            $construct['__tpl__'] = 'jabber-joinroom.tpl';

            if (!$this->project_jabber->roomExists($this->id, $this->page[5]))
                exit('Error.');

            $construct['jabberid'] = '<a href="xmpp:'.htmlspecialchars($this->page[5]).'@'.$mucserver.'?join">'.htmlspecialchars($this->page[5]).'</a>';

            if (!$this->ct_session->isLogged() && !isset($_POST['nickname']))
                $construct['need_nickname'] = TRUE;
            else
            {
                $construct['need_nickname'] = FALSE;

                if (!$this->ct_session->isLogged() && isset($_POST['nickname']))
                    $construct['args'] = '?nick='.htmlspecialchars($_POST['nickname']).'&room='.htmlspecialchars($this->page[5]);
                else
                {
                    $user = getUser($_SESSION['id'], $this->ct_db);
                    $nick = htmlspecialchars($user->getNickname());

                    $construct['args'] = '?nick='.$nick.'&room='.htmlspecialchars($this->page[5]);
                }
            }
        }
        else
        {
            $construct['__tpl__'] = 'jabber-listrooms.tpl';

            $construct['_dbname'] = $this->dbname;
            $construct['mucserver'] = $mucserver;

            if (count($this->project_jabber->getRooms($this->id)) > 0)
            {
                $construct['rooms'] = array();

                foreach ($this->project_jabber->getRooms($this->id) as $room)
                {
                    if (is_dir(CT_BASEDIR.'/public/muclogs/'.$room['jid'].'@'.$mucserver))
                        $is_log = TRUE;
                    else
                        $is_log = FALSE;

                    array_push($construct['rooms'],
                     array('jid'    => htmlspecialchars($room['jid']),
                           'desc'   => htmlspecialchars($room['desc']),
                           'nbuser' => $room['nbuser'],
                           'is_log' => $is_log));
                }

            }
            else
                $construct['rooms'] = FALSE;

            $construct['_is_projectadmin'] = FALSE;
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $construct['_is_projectadmin'] = TRUE;
        }

        return $construct;
    }
}
?>