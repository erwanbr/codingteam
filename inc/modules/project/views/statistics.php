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
            $this->error->displayError(i18n('Project not found.'), 0);

        $this->isvalid = $this->project->getValidity();
        if (!$this->isvalid)
            $this->error->displayError(i18n('This project have to be validated.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        $this->metatags = array('title'       => i18n('Statistics - %(name)s', array('name' => $this->name)),
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        $this->project_versions = getClass('project.versions', $this->ct_db);
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function showPage()
    {
        $versions = $this->project_versions->getVersions($this->id);
        $this->maincontent .= '<h1>'.i18n('Statistics').'</h1>
        
        <h2>'.i18n('Tracker').'</h2>

       <object data="svg/project/'.$this->dbname.'/bugs" width="450" height="270" type="image/svg+xml" class="chart"></object>
       <p>'.i18n('This chart show reported bugs and open bugs for each version registered by the project.').'</p>
       <ul>
         <li><a href="svg/project/'.$this->dbname.'/bugs"><strong>'.i18n('View and download the SVG').'</strong></a></li>
         <li><a href="project/'.$this->dbname.'/roadmap">'.i18n('Go to the Roadmap').'</a></li>
       </ul>

        <p style="clear: left;height: 20px;">&nbsp;</p>

        <h2>'.i18n('Contributors').'</h2>

       <object data="svg/project/'.$this->dbname.'/contributors" width="450" height="270" type="image/svg+xml" class="chart"></object>
       <p>'.i18n('A list of contributors with the number of commits they did.').'</p>
       <ul>
         <li><a href="svg/project/'.$this->dbname.'/contributors"><strong>'.i18n('View and download the SVG').'</strong></a></li>
         <li><a href="project/'.$this->dbname.'/browse">'.i18n('Go to code browsing').'</a></li>
       </ul>

        <p style="clear: left;height: 20px;">&nbsp;</p>

        <h2>'.i18n('History').'</h2>

       <object data="svg/project/'.$this->dbname.'/history" width="450" height="270" type="image/svg+xml" class="chart"></object>
       <p>'.i18n('The list of months, with the evolution of commits number.').'</p>
       <ul>
         <li><a href="svg/project/'.$this->dbname.'/history"><strong>'.i18n('View and download the SVG').'</strong></a></li>
         <li><a href="project/'.$this->dbname.'/browse">'.i18n('Go to code browsing').'</a></li>
       </ul>';

        return $this->maincontent;
    }
}
?>