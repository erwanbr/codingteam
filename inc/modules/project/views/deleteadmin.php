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

        $id = $this->project->getId();
        $dbname = $this->project->getDbname();

        if ($this->ct_session->isLogged())
             if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $id, $this->ct_db))
             {
                // Get exadmin
                if (!ereg("^[0-9A-Za-z_-]+$", $this->page[4]))
                    exit('Error.');

                $exadmin = getUser($this->page[4], $this->ct_db, 'nickname');
                $userid = $exadmin->getId();

                $project_admins = getClass('project.admins', $this->ct_db);

                // Remove administrator rights
                $project_admins->removeAdmin($id, $userid);
                
                $svnadmin = getClass('project.svnadmin', $dbname);
                if ($svnadmin)
                    $svnadmin->deleteUser($exadmin->getNickname());

                deleteCacheVersion('/project/'.$this->dbname);

                global $baseurl;
                Header ('Location: '.$baseurl.'project/'.$this->page[2]);
                exit();
             }
             else
                 $this->error->displayError(_("This project isn't yours."), 0);

        // Meta tags
        $this->metatags = array('title'       => '',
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
    }

    function showPage()
    {
    }
}
?>