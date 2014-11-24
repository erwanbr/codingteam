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

        if (empty($this->page[3]))
            exit('Error.');

        if (!mb_ereg("^[0-9a-z-]+$", $this->page[3]))
            exit('Error.');

        // Load project informations
        $this->team = getClass('teams.teams', $this->ct_db);
        $team = $this->team->load($this->page[3], 'dbname');
        if (!$team)
            $this->error->displayError(i18n('Team not found.'), 0);

        $this->id = $this->team->getId();
        $this->name = htmlspecialchars($this->team->getName());
        $this->dbname = htmlspecialchars($this->team->getDbname());
        $this->rule = $this->team->getRule();
        $this->logo = htmlspecialchars($this->team->getLogo());
        $this->text = $this->team->getText();
        $this->allow_nl2br = $this->team->getAllownl2br();
        $this->date = $this->team->getDate();
        $this->leader_id = $this->team->getLeaderid();
        $this->related_projects = $this->team->getRelatedprojects();

        // Can we reach this page?
        $members = $this->team->getMembers();
        $this->user_in_team = FALSE;

        if (!$this->ct_session->isLogged())
            $this->user_in_team = FALSE;
        else
        {
            if (in_array($_SESSION['id'], $members))
                $this->user_in_team = TRUE;
            else
                $this->user_in_team = FALSE;
        }

        if ($this->rule == 'private' && $this->user_in_team == FALSE)
            $this->error->displayError(i18n('Team not found.'), 0);

        // Get the role
        if ($_SESSION['id'] == $this->leader_id)
            $this->user_is_leader = TRUE;
        else
            $this->user_is_leader = FALSE;

        // Mailing Lists
        $this->ml = getClass('teams.mailinglists', $this->ct_db);
        if (!$this->team->getActivatemailinglist())
            $this->ml_activated = FALSE;
        else
        {
            $this->ml_activated = TRUE;
            $this->ml->load($this->dbname);
        }

        // Meta tags
        $this->metatags = array('title' => $this->name);
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;
        $this->form_info = 0;
        $reload = FALSE;

        if ($this->ct_session->isLogged())
        {
            // Join the team
            if (isset($_POST['join']))
            {
                if ($this->rule == 'public')
                {
                    if (!$this->user_in_team)
                    {
                        $this->team->addMember($this->id, $_SESSION['id']);
                        $reload = TRUE;

                        if ($this->ml_activated)
                            $this->ml->addMember($_SESSION['id']);
                    }
                }
                else
                    exit('Error.');
            }

            // Quit the team
            if (isset($_POST['quit']))
            {
                if ($this->user_in_team)
                {
                    if ($this->user_is_leader)
                        $this->error->displayError(i18n('You can not leave this team as you are the team leader.'), 0);

                    $this->team->deleteMember($this->id, $_SESSION['id']);
                    $reload = TRUE;

                    if ($this->ml_activated)
                        $this->ml->removeMember($_SESSION['id']);
                }
            }

            // Mailing list, opt in/out
            if (isset($_POST['mailinglist']))
            {
                if ($this->user_in_team)
                {
                    $this->team->changeMember($this->id, $_SESSION['id']);
                    $reload = TRUE;

                    if ($this->ml_activated)
                    {
                        $bool = $this->team->getMailingListSettingMember($_SESSION['id']);
                        if ($bool)
                            $this->ml->addMember($_SESSION['id']);
                        else
                            $this->ml->removeMember($_SESSION['id']);
                    }
                }
            }

            // Actions for team leaders
            if ($this->user_is_leader)
            {
                if (isset($_POST['account']))
                {
                    // Remove someone from the team
                    if (isset($_POST['removeaccounts']))
                    {
                        $id = $this->ct_db->cleanentry($_POST['account'], TRUE);

                        if (in_array($id, $this->team->getMembers()))
                        {
                            if ($id == $this->leader_id)
                                $this->error->displayError(i18n('You can not leave this team as you are the team leader.'), 0);
                            else
                            {
                                $this->team->deleteMember($this->id, $id);
                                $reload = TRUE;

                                if ($this->ml_activated)
                                    $this->ml->removeMember($id);
                            }
                        }
                    }
                    // Add someone to the team
                    elseif (isset($_POST['addaccount']))
                    {
                        $nick = $this->ct_db->cleanentry($_POST['account'], TRUE);

                        $user = getUser($nick, $this->ct_db, 'nickname');
                        if (!$user)
                            $this->form_error = i18n('This member was not found!');
                        else
                        {
                            $userid = $user->getId();

                            if (!in_array($userid, $this->team->getMembers()))
                            {
                                $this->team->addMember($this->id, $userid);
                                $reload = TRUE;

                                if ($this->ml_activated)
                                    $this->ml->addMember($userid);
                            }
                        }
                    }
                }
            }

            if ($reload)
            {
                deleteCacheVersion('/teams/show', TRUE);
                Header('Location: '.CT_BASEURL.'teams/show/'.$this->dbname);
            }
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'show.tpl';

        $construct['_team_rule'] = $this->rule;

        $construct['_user_is_logged'] = $this->ct_session->isLogged();
        $construct['_user_in_team'] = $this->user_in_team;
        $construct['_user_is_leader'] = $this->user_is_leader;

        if ($construct['_user_is_logged'] && $construct['_user_in_team'])
            $construct['_user_ml'] = $this->team->getMailingListSettingMember($_SESSION['id']);

        $construct['_dbname'] = $this->dbname;
        $construct['_name'] = $this->name;
        $construct['_date'] = i18nDate($this->date, $this->lang);

        $construct['_leader_infos'] = show_user_infos($this->leader_id,
                                                      $this->ct_db, $this->lang);

        $construct['_ctuserslist'] = array();
        $userclass = getClass('users.user', $this->ct_db);
        $userslist = $userclass->getUsersList(FALSE, '');
        foreach ($userslist[1] as $user)
            array_push($construct['_ctuserslist'], htmlspecialchars($user['nickname']));
        natsort($construct['_ctuserslist']);

        $file = 'public/upload/teams/'.$this->dbname.'/'.$this->logo;

        if ($this->logo == '!none!')
            $construct['logourl'] = 'public/images/icons/teams_128.png';
        elseif (file_exists(CT_BASEDIR.'/'.$file))
            $construct['logourl'] = $file;
        else
            $construct['logourl'] = htmlspecialchars($this->logo);

        $textview = getClass('textview');
        $construct['_text'] = $textview->prepare($this->text, $this->allow_nl2br);

        $construct['members'] = array();
        $construct['members_arr'] = array();
        $members = $this->team->getMembers();
        foreach ($members as $member)
        {
            array_push($construct['members'], show_user_infos($member, $this->ct_db, $this->lang, 'mini'));

            $user = getUser($member, $this->ct_db);
            $user_name = htmlspecialchars($user->getNickname());
            $construct['members_arr'][$member] = $user_name;
        }

        if ($this->rule == 'public')
            $st = i18n('public');
        elseif ($this->rule == 'restricted')
            $st = i18n('restricted');
        else
            $st = i18n('private');

        $construct['status'] = '<strong>'.$st.'</strong>';

        $construct['numbers'] = '<strong>'.count($members).'</strong>';

        $construct['ml_activated'] = $this->team->getActivatemailinglist();
        $construct['ml_address'] = cryptmail($this->dbname.'@'.CT_ML_DOMAIN);

        $construct['xmpp_chatroom'] = htmlspecialchars($this->team->getXmppchatroom());

        $prj = explode(',', $this->related_projects);
        $projects = array();

        foreach ($prj as $k => $value)
        {
            $project = getClass('projects.projects', $this->ct_db);
            $project->load($value);

            $project_dbname = htmlspecialchars($project->getDbname());
            $project_name = htmlspecialchars($project->getName());

            $project_logo = htmlspecialchars($project->getLogo());
            $fi = 'public/upload/projects/'.$project_dbname.'/'.$project_logo;
            if ($project_logo == '!none!')
                $logourl = 'public/images/icons/project-logo_128.png';
            elseif (file_exists(CT_BASEDIR.'/'.$fi))
                $logourl = 'project/'.$project_dbname.
                           '/upload/'.$project_logo;
            else
                $logourl = $project_logo;

            array_push($projects, array('name'   => $project_name,
                                        'dbname' => $project_dbname,
                                        'logo'   => $logourl));

            $project->unload();
        }

        if (!empty($this->related_projects))
            $construct['related_projects'] = $projects;
        else
            $construct['related_projects'] = array();

        return $construct;
    }
}
?>