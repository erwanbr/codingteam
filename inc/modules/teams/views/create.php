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
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $action,
           $form_allow_nl2br,
           $form_dbname,
           $form_error,
           $form_logo,
           $form_logo_,
           $form_mailinglist,
           $form_name,
           $form_projects,
           $form_rule,
           $form_text,
           $form_xmppchatroom,
           $project_allow_nl2br,
           $team,
           $team_dbname,
           $team_logo,
           $team_mailinglist,
           $team_name,
           $team_projects,
           $team_rule,
           $team_text,
           $team_xmppchatroom,
           $title;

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
        if (!empty($this->page[3]) && preg_match('/^[0-9a-z_-]+$/D', $this->page[3]))
        {
            // Load informations
            $team = $this->team->load($this->page[3], 'dbname');
            if (!$team)
                $this->error->displayError(i18n('Team not found.'), 0, '404 Not Found');

            $this->team_name = htmlspecialchars($this->team->getName());
            $this->team_dbname = htmlspecialchars($this->team->getDbname());
            $this->team_rule = $this->team->getRule();
            $this->team_mailinglist = $this->team->getMailinglist();
            $this->team_logo = htmlspecialchars($this->team->getLogo());
            $this->team_xmppchatroom = htmlspecialchars($this->team->getXmppchatroom());
            require_once(CT_BASEDIR.'/inc/classes/textview.php');
            $this->team_text = htmlspecialchars(Textview::forEdition($this->team->getText(),
                                                                     $this->team->getAllownl2br()));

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
                                'javascript' => array('public/textview-func.js', 'public/forms.js'));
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

            // Texts are now written in Markdown
            require_once(CT_BASEDIR.'/inc/classes/textview.php');
            $this->form_allow_nl2br = Textview::FORMAT_MARKDOWN;

            $this->form_name = $this->ct_db->cleanentry($_POST['name'], TRUE);
            if (empty($this->form_name))
                $this->form_error = i18n('You should write the name of your team.');

            if ($this->action == 'add')
            {
                $this->form_dbname = $this->ct_db->cleanentry($_POST['dbname'], TRUE);
                if (empty($this->form_dbname) && $this->action == 'add')
                    $this->form_error = i18n('You should write the URL name of your team.');
                if (!preg_match('/^[0-9a-z-]+$/D', $this->form_dbname) && $this->action == 'add')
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

                if(!is_safe_upload_name($_FILES['logo-upload']['name']))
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
            $this->form_mailinglist = $this->ct_db->cleanentry($_POST['mailinglist'], TRUE);

            $this->form_rule = $this->ct_db->cleanentry($_POST['rule'], TRUE);
            if (!in_array($this->form_rule, array('public', 'restricted', 'private')))
                exit('Error.');

            $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);
            if (empty($this->form_text))
                $this->form_error = i18n('You should write the text of your team.');

            if ($this->action == 'add' && $this->form_logo_ == 'savesettings')
                exit('Error.');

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
                                                      'mailinglist'          => $this->form_mailinglist,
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
                    $this->team->setMailinglist($this->form_mailinglist);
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

        if (!empty($this->form_mailinglist))
            $construct['form_mailinglist'] = $this->form_mailinglist;
        elseif (isset($this->team_mailinglist))
            $construct['form_mailinglist'] = $this->team_mailinglist;
        else
            $construct['form_mailinglist'] = '';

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
            foreach ($classadm->getAdmins($_SESSION['id'], 'user', $type) as $project)
            {
                $id = (int)($project['projectid'] ?? $project['id']);
                if (isset($_projects[$id]) || !$classprj->load($id))
                    continue;

                $dbname = htmlspecialchars($classprj->getDbname());
                $logo = htmlspecialchars((string)$classprj->getLogo());
                if ($logo == '!none!' || $logo === '')
                    $logourl = 'public/images/icons/project-logo_128.png';
                elseif (file_exists(CT_BASEDIR.'/public/upload/projects/'.$dbname.'/'.$logo))
                    $logourl = 'project/'.$dbname.'/upload/'.$logo;
                else
                    $logourl = $logo;

                $_projects[$id] = array('name'    => htmlspecialchars($classprj->getName()),
                                        'id'      => $id,
                                        'logourl' => $logourl,
                                        'oneline' => htmlspecialchars((string)$classprj->getOneline()));
                $classprj->unload();
            }
        usort($_projects, function ($a, $b) { return strcasecmp($a['name'], $b['name']); });

        $construct['logo_none'] = 'public/images/icons/teams_128.png';
        $construct['form_logo_url'] = ($construct['form_select'] == 'url') ? htmlspecialchars((string)$this->form_logo_) : '';
        $construct['base'] = CT_BASEURL;
        $construct['projects_list'] = $_projects;

        return $construct;
    }
}
?>