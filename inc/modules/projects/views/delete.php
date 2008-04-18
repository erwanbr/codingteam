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
        $this->is_cachable = FALSE;

        // Meta tags
        $this->metatags = array('title'       => _('Delete a project'),
                                'rss'         => '',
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
            $this->error->displayError(_('Project not found.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());

        // Exit if not logged
        if (!$this->ct_session->isLogged())
            $this->error->displayError(_('You cannot delete a project before your registration.'), 0);

        // Verify if user can do this
        if (!is_level($_SESSION['id'], 'administrator', $this->ct_db) && !is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
            $this->error->displayError(_('You cannot delete a project that are not yours.'), 0);

        // Verify that the project is ready to show
        if (!$this->project->getValidity() && !is_level($_SESSION['id'], 'administrator', $this->ct_db))
            $this->error->displayError(_('This project have to be validated.'), 0); 

        // Delete project
        if (!empty($this->page[4]) && $this->page[4] === 'valid')
        {
            $svnadmin = getClass('project.svnadmin', $this->dbname);
            $svnadmin->deleteRepository();

            global $basedir;
            exec('rm -rf '.$basedir.'/public/upload/projects/'.$this->dbname);

            $this->project->deleteProject();
            $this->form_info = sprintf(_('%s has been deleted!'), $this->name);
        }
    }

    function showRSS()
    {
    }

    function treatForms()
    {
    }

    function showPage()
    {
        if (is_string($this->form_info))
            $this->maincontent .= '<div class="box info">'.$this->form_info.'</div>';
        else
        {
            $this->maincontent .= '<h1>'.sprintf(_('Delete %s!'), $this->name).'</h1>
            <p>'._('Do you <strong>REALLY</strong> want to delete this project ?').'<br />';
            $this->maincontent .= sprintf(_('If you know what you are doing, %s to delete this project.'), '<a href="projects/delete/'.$this->dbname.'/valid">'._('click here').'</a>').'</p>';

        }

        return $this->maincontent;
    }
}
?>