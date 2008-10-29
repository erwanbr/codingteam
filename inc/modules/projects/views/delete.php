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
        $this->metatags = array('title'       => i18n('Delete a project'),
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Get project
        $this->form_info = 0;
        if (!ereg("^[0-9a-z_-]+$", $this->page[3]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[3], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());

        // Exit if not logged
        if (!$this->ct_session->isLogged())
            $this->error->displayError(i18n('You cannot delete a project before your registration.'), 0);

        // Verify if user can do this
        if (!is_level($_SESSION['id'], 'administrator', $this->ct_db) && !is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
            $this->error->displayError(i18n('You cannot delete a project that are not yours.'), 0);

        // Verify that the project is ready to show
        if (!$this->project->getValidity() && !is_level($_SESSION['id'], 'administrator', $this->ct_db))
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
            if (isset($_SESSION['token']) && isset($_SESSION['token_time']) &&
                $_SESSION['token'] == sha1($_SESSION['alea'] + $_SESSION['token_time']) && 
                $_SESSION['token_project'] == $this->id &&
                time() < ($_SESSION['token_time'] + 600000))
            {
                if (empty($this->dbname))
                    exit('Error: empty.');

                $svnadmin = getClass('project.svnadmin', $this->dbname);
                $svnadmin->deleteRepository();

                global $basedir;
                exec('rm -rf '.$basedir.'/public/upload/projects/'.$this->dbname);

                deleteCacheVersion('/project/'.$this->dbname, TRUE);

                $this->project->deleteProject();
                $this->form_info = i18n('%(project)s has been deleted!', array('project' => $this->name));

                unset($_SESSION['token']);
                unset($_SESSION['token_time']);
                unset($_SESSION['token_project']);
            }
            else
            {
                unset($_SESSION['token']);
                unset($_SESSION['token_time']);
                unset($_SESSION['token_project']);
                exit('Error.');
            }
        }
    }

    function showPage()
    {
        if (is_string($this->form_info))
            $this->maincontent .= '<div class="box info">'.$this->form_info.'</div>';
        else
        {
            // Fight Cross-Site Request Forgeries with a token
            $_SESSION['token'] = sha1($_SESSION['alea'] + time());
            $_SESSION['token_time'] = time();
            $_SESSION['token_project'] = $this->id;

            $this->maincontent .= '<h1>'.i18n('Delete %(project)s!', array('project' => $this->name)).'</h1>
            <p>'.i18n('Do you <strong>REALLY</strong> want to delete this project (and all related datas) ?').'<br />';
            $this->maincontent .= i18n('If you know what you are doing, you can delete this project. This action is not cancelable.').'</p>
            <form action="'.getURLbyTags($this->page).'" method="post"><p>
            <input type="hidden" name="delete-project" value="valid" />
            <input type="submit" value="'.i18n('Delete').'" class="submit"
             onclick="javascript: return confirm(\''.i18n('Do you really want to delete this project?\n'.
             'Deleting a project will delete all relative datas like uploaded files, hosted code, wiki pages...\n'.
             'This action is not cancelable, so if you choose to delete this project, you will can not recover it in the future, '.
             'your friends will leave you alone and you gonna be kicked out from your work.').'\');"/>
            </p></form>';

        }

        return $this->maincontent;
    }
}
?>