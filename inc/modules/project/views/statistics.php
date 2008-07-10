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
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function showPage()
    {
        $this->maincontent .= '<h1>'.i18n('Statistics').'</h1>
        
        <h2>'.i18n('Tracker activity').'</h2>

        <div class="statistic">
          <div style="position: absolute;margin-left: 500px;">
            <p>
              <strong>'.i18n('Summary of bugs reported and still open bugs.').'</strong>
            </p>
          </div>

          <p class="export"><a href="svg/project/'.$this->dbname.'/bugs">
             <span style="background-image: url(\'public/images/icons/actions/document-save.png\');" class="button">
             '.i18n('Export this XML/SVG').'</span></a>

             <a href="inc/templates/svg-graphics.css">
             <span style="background-image: url(\'public/images/icons/actions/go-bottom.png\');" class="button">
             '.i18n('Get the stylesheet').'</span></a>
          </p>

          <object data="svg/project/'.$this->dbname.'/bugs" width="450" height="250" type="image/svg+xml"></object>
        </div>';



















        return $this->maincontent;
    }
}
?>