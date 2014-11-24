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

        // Exit if not logged
        if (!$this->ct_session->isLogged())
            $this->error->displayError(i18n('You cannot create a team before '.
                                            'your registration.'), 0);

        $this->team = getClass('teams.teams', $this->ct_db);

        // Check if ADD or EDIT
        if (!empty($this->page[3]) && mb_ereg("^[0-9a-z_-]+$", $this->page[3]))
        {
            // Load informations
            $team = $this->team->load($this->page[3], 'dbname');
            if (!$team)
                $this->error->displayError(i18n('Team not found.'), 0);

            $this->team_name = htmlspecialchars($this->team->getName());
            $this->team_dbname = htmlspecialchars($this->team->getDbname());
            $this->team_rule = $this->team->getRule();
            $this->team_activatemailinglist = $this->team->getActivatemailinglist();
            $this->team_logo = htmlspecialchars($this->team->getLogo());
            $this->team_xmppchatroom = htmlspecialchars($this->team->getXmppchatroom());
            $this->team_text = htmlspecialchars($this->team->getText());

            $this->team_projects = explode(',', $this->team->getRelatedprojects());

            if ($_SESSION['id'] != $this->team->getLeaderid())
                $this->error->displayError(i18n('You are not allowed to do this.'), 0);

            $this->action = 'edit';
        }
        else
            $this->action = 'add';

        if ($this->action == 'add')
            $this->title = i18n('Create a team');
        else
            $this->title = i18n('Edit %(team)s', array('team' => $this->team_name));

        // Meta tags
        $this->metatags = array('title'      => $this->title,
                                'javascript' => 'public/textview-func.js');
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;

        if (count($_POST) >= 4)
        {
            // Clean POST values
            foreach ($_POST as $key => $value)
                if ($key != 'projects' && !is_scalar($value))
                    exit('Error.');

            if (isset($_POST['allow_nl2br']))
                $this->form_allow_nl2br = TRUE;
            else
                $this->form_allow_nl2br = FALSE;

            $this->form_name = $this->ct_db->cleanentry($_POST['name'], TRUE);
            if (empty($this->form_name))
                $this->form_error = i18n('You should write the name of your team.');

            if ($this->action == 'add')
            {
                $this->form_dbname = $this->ct_db->cleanentry($_POST['dbname'], TRUE);
                if (empty($this->form_dbname) && $this->action == 'add')
                    $this->form_error = i18n('You should write the URL name of your team.');
                if (!mb_ereg("^[0-9a-z-]+$", $this->form_dbname) && $this->action == 'add')
                    $this->form_error = i18n('No special characters in URL name '.
                                             '(Authorized characters are 0-9, a-z and -).');
                if ($this->action == 'add' && $this->team->teamExists($this->form_dbname, 'dbname'))
                    $this->form_error = i18n('This team already exists.');
            }

            $this->form_logo = $this->ct_db->cleanentry($_POST['logo'], TRUE);
            switch ($this->form_logo)
            {
            case 'no':
                $this->form_logo_ = '!none!';
                break;

            case 'url':
                $this->form_logo_ = $this->ct_db->cleanentry($_POST['logo-url'], TRUE);
                if (empty($this->form_logo_))
                    $this->form_error = i18n('You should choose the URL of '.
                                             'the logo for your team.');
                break;
            
            case 'upload':
                if (empty($this->form_dbname) && !empty($this->team_dbname))
                    $dbn = $this->team_dbname;
                else
                    $dbn = $this->form_dbname;
                $content_dir = CT_BASEDIR.'/public/upload/teams/'.strtolower($dbn).'/';
                $tmp_file = $_FILES['logo-upload']['tmp_name'];

                if(!is_uploaded_file($tmp_file))
                    $this->form_error = i18n('File not found.');

                if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['logo-upload']['name']))
                    exit('Error: Unidentified error occurred.');
    
                $type_file = $_FILES['logo-upload']['type'];

                if(!strstr($type_file, 'jpg') && !strstr($type_file, 'jpeg') &&
                   !strstr($type_file, 'bmp') && !strstr($type_file, 'gif') &&
                   !strstr($type_file, 'png'))
                    $this->form_error = i18n('Filetype not acceptable.');

                $filename = strtolower($_FILES['logo-upload']['name']);

                if (!is_dir($content_dir))
                    mkdir($content_dir, 0755);

                if (is_file($content_dir.$filename))
                    unlink($content_dir.$filename);

                if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                    $this->form_error = i18n('Error when trying to upload file.');
                            
                $this->form_logo_ = $filename;
                break;

            case 'savesettings':
                $this->form_logo_ = 'savesettings';
                break;

            default:
                exit('Error.');
            }

            if (isset($_POST['projects']))
            {
                $prj = '';
                $this->form_projects = $this->ct_db->cleanentry($_POST['projects'], TRUE);
                foreach ($this->form_projects as $value)
                    if (is_numeric($value))
                        $prj .= $value.',';

                $projects_list = mb_substr($prj, 0, -1);
            }
            else
                $this->form_error = i18n('You have to select at least one project.');

            $this->form_xmppchatroom = $this->ct_db->cleanentry($_POST['xmpp'], TRUE);

            $this->form_rule = $this->ct_db->cleanentry($_POST['rule'], TRUE);
            if (!in_array($this->form_rule, array('public', 'restricted', 'private')))
                exit('Error.');

            $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);
            if (empty($this->form_text))
                $this->form_error = i18n('You should write the text of your team.');

            if ($this->action == 'add' && $this->form_logo_ == 'savesettings')
                exit('Error.');

            // Mailing lists
            $ml = getClass('teams.mailinglists', $this->ct_db);
            if (isset($this->form_dbname))
                $ml->load($this->form_dbname);
            else
                $ml->load($this->team_dbname);

            if (isset($_POST['mailinglist']))
            {
                if (!$this->form_error)
                {
                    $this->form_activatemailinglist = TRUE;

                    if ($this->action == 'edit')
                        $u = getUser($this->team->getLeaderid(), $this->ct_db);
                    else
                        $u = getUser($_SESSION['id'], $this->ct_db);

                    $ml_em = htmlspecialchars($u->getEmail());
                    $ml->createList($ml_em);

                    if ($this->action == 'edit')
                    {
                        // Add members to the list
                        $members = $this->team->getMembers();
                        foreach ($members as $member)
                        {
                            $u = getUser($member, $this->ct_db);
                            $ml_em = htmlspecialchars($u->getEmail());
                            $ml->addMember($ml_em);
                        }
                    }
                }
            }
            else
            {
                $this->form_activatemailinglist = FALSE;
                $ml->deleteList();
            }

            if (!$this->form_error)
            {
                if ($this->action == 'add')
                {
                    $lid = $this->team->addTeam(array('name'                 => $this->form_name,
                                                      'dbname'               => strtolower($this->form_dbname),
                                                      'rule'                 => $this->form_rule,
                                                      'logo'                 => $this->form_logo_,
                                                      'text'                 => $this->form_text,
                                                      'allow_nl2br'          => $this->form_allow_nl2br,
                                                      'date'                 => date('Y-m-d H:i:s'),
                                                      'leader_id'            => $_SESSION['id'],
                                                      'related_projects'     => $projects_list,
                                                      'activate_mailinglist' => $this->form_activatemailinglist,
                                                      'xmppchatroom'         => $this->form_xmppchatroom));

                    $this->team->addMember($lid, $_SESSION['id']);

                    $db_ = $this->form_dbname;
                }
                else
                {
                    $this->team->setName($this->form_name);
                    $this->team->setRule($this->form_rule);
                    if ($this->form_logo_ != 'savesettings')
                        $this->team->setLogo($this->form_logo_);
                    $this->team->setText($this->form_text);
                    $this->team->setAllownl2br($this->form_allow_nl2br);

                    $this->team->setRelatedprojects($projects_list);
                    $this->team->setActivatemailinglist($this->form_activatemailinglist);
                    $this->team->setXmppchatroom($this->form_xmppchatroom);

                    $db_ = $this->team_dbname;
                }

                deleteCacheVersion('/teams/show', TRUE);

                Header('Location: '.CT_BASEURL.'teams/show/'.$db_);
            }
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'create.tpl';

        $construct['form_submit'] = $this->title;
        $construct['form_action'] = $this->action;
        $construct['form_error'] = $this->form_error;

        if (!empty($this->form_name))
            $construct['form_name'] = htmlspecialchars($this->form_name);
        elseif (isset($this->team_name))
            $construct['form_name'] = $this->team_name;
        else
            $construct['form_name'] = '';

        if (!empty($this->form_dbname))
            $construct['form_dbname'] = htmlspecialchars($this->form_dbname);
        elseif (isset($this->team_dbname))
            $construct['form_dbname'] = $this->team_dbname;
        else
            $construct['form_dbname'] = '';

        if (!empty($this->form_xmppchatroom))
            $construct['form_xmppchatroom'] = htmlspecialchars($this->form_xmppchatroom);
        elseif (isset($this->team_xmppchatroom))
            $construct['form_xmppchatroom'] = $this->team_xmppchatroom;
        else
            $construct['form_xmppchatroom'] = '';

        if (!empty($this->form_rule))
            $construct['form_rule'] = $this->form_rule;
        elseif (isset($this->team_rule))
            $construct['form_rule'] = $this->team_rule;
        else
            $construct['form_rule'] = 'public';

        if (!empty($this->form_activatemailinglist))
            $construct['form_activatemailinglist'] = $this->form_activatemailinglist;
        elseif (isset($this->team_activatemailinglist))
            $construct['form_activatemailinglist'] = $this->team_activatemailinglist;
        else
            $construct['form_activatemailinglist'] = TRUE;

        if (!empty($this->form_projects))
            $construct['form_projects'] = $this->form_projects;
        elseif (isset($this->team_projects))
            $construct['form_projects'] = $this->team_projects;
        else
            $construct['form_projects'] = array();

        $construct['form_select'] = '';
        if (!empty($this->form_logo))
            if ($this->form_logo == 'url')
                $construct['form_select'] = 'url';
            elseif ($this->form_logo == 'upload')
                $construct['form_select'] = 'upload';

        // Logo (if edit)
        if ($this->action == 'edit')
        {
            $logo = $this->team_logo;
            $file = 'public/upload/teams/'.$this->team_dbname.'/'.$logo;
        
            if ($logo == '!none!')
                $logourl = 'public/images/icons/teams_128.png';
            elseif (file_exists(CT_BASEDIR.'/'.$file))
                $logourl = $file;
            else
                $logourl = $logo;

            $construct['form_preview_logo'] = $logourl;
        }

        $textview = getClass('textview', $this->ct_db);

        if (isset($this->form_allow_nl2br))
            $check = $this->form_allow_nl2br;
        elseif (isset($this->project_allow_nl2br))
            $check = $this->project_allow_nl2br;
        else
            $check = TRUE;

        if (!empty($this->form_text))
            $construct['textview'] = $textview->loadView(htmlspecialchars($this->form_text), $check);
        elseif (!empty($this->team_text))
            $construct['textview'] = $textview->loadView($this->team_text, $check);
        else
            $construct['textview'] = $textview->loadView('', $check);

        // List projets
        $classadm = getClass('project.admins', $this->ct_db);
        $classprj = getClass('projects.projects', $this->ct_db);
 
        $_projects = array();
        foreach (array('projects', 'projects_admins') as $type)
        {
            $projects = $classadm->getAdmins($_SESSION['id'], 'user', $type);
 
            if (count($projects) > 0)
                foreach ($projects as $project)
                {
                    if (isset($project['projectid']))
                        $id = $project['projectid'];
                    else
                        $id = $project['id'];
 
                    $classprj->load($id);
                    $prj = array();
 
                    $prj['name'] = htmlspecialchars($classprj->getName());
                    $prj['id'] = $classprj->getId();
 
                    array_push($_projects, $prj);
                    $classprj->unload();
                }
        }
 
        function users_projects_cmp($a, $b)
        {
            if (strtoupper($a['name']) == strtoupper($b['name'])) {
                return 0;
            }
            return (strtoupper($a['name']) < strtoupper($b['name'])) ? -1 : 1;
        }
        usort($_projects, 'users_projects_cmp');

        $construct['projects_list'] = $_projects;

        return $construct;
    }
}
?>