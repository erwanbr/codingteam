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
        $this->downloads = $this->project->getDownloads();

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_versions = getClass('project.versions', $this->ct_db);
        $this->project_bugs = getClass('project.bugs', $this->ct_db);

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        $this->metatags = array('title'       => i18n('Roadmap - %(name)s', array('name' => $this->name)),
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
        $versions = $this->project_versions->getVersions($this->id);
        $this->maincontent .= '<h1>'.i18n('Roadmap').'</h1>';

        $colors = array('cancelled' => 'EE9572',
                        'todo' => 'FAEBD7',
                        'working' => 'FFFACD',
                        'done' => 'C1FFC1'
                       );
        $states = array('cancelled' => i18n('Cancelled'),
                        'todo' => i18n('Todo'),
                        'working' => i18n('Working'),
                        'done' => i18n('Done')
                       );
        $version_colors = array('planned' => 'AFEEEE',
                                'development' => 'E0FFFF',
                                'testing' => 'FAEBD7',
                                'alpha' => 'EEE9BF',
                                'beta' => 'FFFACD',
                                'stable' => 'C1FFC1',
                                'abandonned' => 'EEE8AA'
                               );

        $this->maincontent .= '
        <table style="padding-left: 10px;padding-top: 5px;margin-bottom: 10px;width: 65%;margin-left: auto;margin-right: auto;">
          <tr>';

        foreach ($colors as $state => $color)
            $this->maincontent .= '<td style="width: 0.7em;border: 1px #8e8e8e solid;background: #'.$color.';">&nbsp;</td>
                                   <td style="background: #fff;padding-right: 20px;">'.$states[$state].'</td>';

        $this->maincontent .= '</tr>
        </table>';

        $i = 0;
        while($i < count($versions))
        {
            $downloads = $this->project_bugs->getBugsByVersion($this->id, $versions[$i]['version']);

            if (count($downloads) >= 1)
            {
                $bg = $colors[$versions[$i]['status']];
                $version = htmlspecialchars($versions[$i]['version']);
            
                $this->maincontent .= '<h2><a href="project/'.$this->dbname.'/bugs/version/'.$version.'/forceclosed">'.$version.'</a></h2>';

                $total_bugs = $this->project_bugs->countReports($this->id, $version);
                $cancelled_bugs = $this->project_bugs->countReportsByStatus($this->id, 'rejected', $versions[$i]['version']);
                $todo_bugs = $this->project_bugs->countReportsByStatus($this->id, 'confirmed', $versions[$i]['version']) + $this->project_bugs->countReportsByStatus($this->id, 'needinformations', $versions[$i]['version']) + $this->project_bugs->countReportsByStatus($this->id, 'needcontributors', $versions[$i]['version']) + $this->project_bugs->countReportsByStatus($this->id, 'needtests', $versions[$i]['version']) + $this->project_bugs->countReportsByStatus($this->id, 'unconfirmed', $versions[$i]['version']);
                $working_bugs = $this->project_bugs->countReportsByStatus($this->id, 'working', $versions[$i]['version']);
                $done_bugs = $this->project_bugs->countReportsByStatus($this->id, 'resolved', $versions[$i]['version']);

                $total_bugs_percent = $total_bugs * 100 / $total_bugs;
                $cancelled_bugs_percent = ($cancelled_bugs * 100 / $total_bugs);
                $todo_bugs_percent = ($todo_bugs * 100 / $total_bugs);
                $working_bugs_percent = ($working_bugs * 100 / $total_bugs);
                $done_bugs_percent = ($done_bugs * 100 / $total_bugs);

                $this->maincontent .= '
                <div style="float: left;">
                  <div style="float: left;background: #'.$colors['done'].';width: '.(int)( $done_bugs_percent * 7 ).'px;height: 30px;border-top: 1px #8e8e8e solid;border-bottom: 1px #8e8e8e solid;border-left: 1px #8e8e8e solid;">&nbsp;</div>
                  <div style="float: left;background: #'.$colors['working'].';width: '.(int)( $working_bugs_percent * 7 ).'px;height: 30px;border-top: 1px #8e8e8e solid;border-bottom: 1px #8e8e8e solid;">&nbsp;</div>
                  <div style="float: left;background: #'.$colors['todo'].';width: '.(int)( $todo_bugs_percent * 7 ).'px;height: 30px;border-top: 1px #8e8e8e solid;border-bottom: 1px #8e8e8e solid;">&nbsp;</div>
                  <div style="float: left;background: #'.$colors['cancelled'].';width: '.(int)( $cancelled_bugs_percent * 7 ).'px;height: 30px;border-top: 1px #8e8e8e solid;border-bottom: 1px #8e8e8e solid;border-right: 1px #8e8e8e solid;">&nbsp;</div>
                </div>



                <div style="margin-top: 17px;">
                  <span style="padding-left: 20px;">'.(int)$done_bugs_percent.'%</span>
                </div>

                <div style="padding-top: 30px;margin-bottom: 30px;">'.i18n('%(done)s bug(s) on %(total)s are marked as resolved.',
                                                                           array('done' => '<strong>'.$done_bugs.'</strong>',
                                                                                 'total' => '<strong>'.$total_bugs.'</strong>'
                                                                          )).'&nbsp;</div>';

            }

            $i ++;
        }

        return $this->maincontent;
    }
}
?>