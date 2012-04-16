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

        // Security
        if (!$this->ct_session->isLogged())
            $this->error->displayError(i18n('Please log-in…'), 0);

        $this->cuser = getUser($_SESSION['id'], $this->ct_db);

        // Project
        if (!isset($this->page[3]) || !mb_ereg("^[0-9a-z_-]+$", $this->page[3]))
            exit('Error.');

        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[3], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->userid = $this->project->getUserid();
        $this->features = $this->project->getFeatures();
        $this->logo = $this->project->getLogo();
        $this->downloads = $this->project->getDownloads();
        $this->popularity = $this->project->getPopularity();
        $this->position = $this->project->getPopularityPosition();
        $this->tags = htmlspecialchars($this->project->getTags());

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'dashboard');

        // Only authorized project admins can see that
        if (!is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'chatroom') &&
            !is_level($_SESSION['id'], 'administrator', $this->ct_db))
            $this->error->displayError(i18n('Insufficient granted powers.'), 0);

        // Meta tags
        $this->metatags = array('title' => i18n('Edit a project - Dashboard'));

        $this->project_versions = getClass('project.versions', $this->ct_db);
        $this->project_jabber = getClass('project.jabber', $this->ct_db);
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

                if (isset($_POST['delete-chatroom']))
                {
                    $room = $this->ct_db->cleanentry($_POST['jid'], TRUE);

                    $this->project_jabber->deleteRoom($this->id, $room, $this->dbname);
                    deleteCacheVersion('/project/'.$this->dbname.'/jabber', TRUE);
                }
                else
                {
                    if (count($_POST) == 1)
                    {
                        $this->form_jid = $this->ct_db->cleanentry($_POST['jid'], TRUE);

                        if (empty($this->form_jid))
                            exit('Error.');

                        $this->project_jabber->addRoom($this->id, array('jid' => $this->form_jid));
                        deleteCacheVersion('/project/'.$this->dbname.'/jabber', TRUE);
                        Header('Location: '.CT_BASEURL.'dashboard/chatrooms/'.$this->dbname);
                    }
                }
            }
    }

    function constructView()
    {
        $construct = array();

        $construct['__tpl__'] = 'chatrooms.tpl';

        $construct['nick'] = htmlspecialchars($this->cuser->getNickname());
        $construct['prjname'] = $this->name;
        $construct['dbname'] = $this->dbname;

        $cfg = getClass('config', $this->ct_db);
        $mucserver = $cfg->get('jabber', 'muc');
        $construct['mucserver'] = $mucserver;

        $construct['rooms'] = array();

        if (count($this->project_jabber->getRooms($this->id)) > 0)
        {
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

        return $construct;
    }
}
?>