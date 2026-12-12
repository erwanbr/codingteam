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
    public $dbname,
           $form_info,
           $id,
           $name,
           $project,
           $scm;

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
        $this->metatags = array('title' => i18n('Delete a project'));

        // Get project
        $this->form_info = 0;
        if (!preg_match('/^[0-9a-z_-]+$/D', $this->page[3]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[3], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0, '404 Not Found');

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->scm = $this->project->getSCM();

        // Exit if not logged
        if (!$this->ct_session->isLogged())
            $this->error->displayError(i18n('You cannot delete a project '.
                                            'before your registration.'), 0);

        // Verify if user can do this
        if (!is_level($_SESSION['id'], 'administrator', $this->ct_db) &&
            !is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'project'))
            $this->error->displayError(i18n('You cannot delete a project that'.
                                            ' are not yours.'), 0);

        // Verify if the project is ready to show
        if (!$this->project->getValidity() &&
            !is_level($_SESSION['id'], 'administrator', $this->ct_db))
            $this->error->displayError(i18n('This project have to be validated.'), 0); 
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        // Delete the project
        if (isset($_POST['delete-project']) && $_POST['delete-project'] === 'valid')
        {
            if (isset($_SESSION['delete_prj_token']) &&
                isset($_SESSION['delete_prj_token_time']) &&
                $_SESSION['delete_prj_token'] == sha1(
                $_SESSION['alea'] + $_SESSION['delete_prj_token_time']) &&
                $_SESSION['delete_prj_token_project'] == $this->id &&
                time() < ($_SESSION['delete_prj_token_time'] + 600000))
            {
                if (empty($this->dbname))
                    exit('Error: empty.');

                $svnadmin = getClass('project.scmadmin', array($this->scm, $this->dbname));
                $svnadmin->deleteRepository();

                exec('rm -rf '.CT_BASEDIR.'/public/upload/projects/'.$this->dbname);

                deleteCacheVersion('/project/'.$this->dbname, TRUE);

                $userid = $this->project->getUserid();
                $dbname = $this->project->getDbname();
                $pname = $this->project->getName();
                $pstate = (bool)$this->project->getValidity();

                $this->project->deleteProject();
                $this->form_info = i18n('%(project)s has been deleted!',
                                        array('project' => $this->name));

                unset($_SESSION['delete_prj_token']);
                unset($_SESSION['delete_prj_token_time']);
                unset($_SESSION['delete_prj_token_project']);

                if (!$pstate)
                {
                    $user = getUser($userid, $this->ct_db);
                    $uname = $user->getNickname();
                    $to = $user->getEmail();

                    // Change locale settings
                    setlocale(LC_ALL, $user->getLang().'.UTF-8');

                    $subject = i18n('%(prj)s has been rejected!',
                                    array('prj' => $pname));
                    $text = i18n("Hi, %(u)s.\n\n".
                                 "Your project %(prj)s has been rejected.\n",
                                 array('prj' => $pname, 'u' => $uname));

                    sendmail($subject, $text, $to, $this->ct_db);

                    // Restore local settings
                    setlocale(LC_ALL, $this->lang.'.UTF-8');
                }
            }
            else
            {
                unset($_SESSION['delete_prj_token']);
                unset($_SESSION['delete_prj_token_time']);
                unset($_SESSION['delete_prj_token_project']);
                exit('Error.');
            }
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'delete.tpl';

        if (!is_string($this->form_info))
        {
            // Fight Cross-Site Request Forgeries with a token
            $_SESSION['delete_prj_token'] = sha1($_SESSION['alea'] + time());
            $_SESSION['delete_prj_token_time'] = time();
            $_SESSION['delete_prj_token_project'] = $this->id;
        }

        $construct['form_info'] = $this->form_info;
        $construct['name'] = $this->name;

        return $construct;
    }
}
?>