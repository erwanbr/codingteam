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

        if (empty($this->page[2]))
        {
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.CT_BASEURL.'projects');
            exit();
        }

        if (!mb_ereg("^[0-9a-z_-]+$", $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->downloads = $this->project->getDownloads();
        $this->userid = $this->project->getUserid();
        $this->features = $this->project->getFeatures();

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'roadmap');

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
        $this->metatags = array('title' => i18n('Board - %(name)s', array('name' => $this->name)));

        // Reports arrays
        $this->type = array('bugreport'      => i18n('Bug report'),
                            'featurerequest' => i18n('Feature request'));

        $this->status = array('unconfirmed'      => i18n('Unconfirmed'),
                              'confirmed'        => i18n('Confirmed'),
                              'working'          => i18n('Working'),
                              'needinformations' => i18n('Need informations'),
                              'needcontributors' => i18n('Need contributors'),
                              'needtests'        => i18n('Need tests'),
                              'resolved'         => i18n('Resolved'),
                              'rejected'         => i18n('Rejected'));

        $this->priority = array('blocker'  => i18n('Blocker'),
                                'critical' => i18n('Critical'),
                                'major'    => i18n('Major'),
                                'normal'   => i18n('Normal'),
                                'minor'    => i18n('Minor'),
                                'trivial'  => i18n('Trivial'));

        $this->milestone_forced = FALSE;
        if (isset($this->page[4]))
            $this->milestone_forced = $this->page[4];
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct['__tpl__'] = 'board.tpl';
        $construct['_dbname'] = $this->dbname;

        // Versions arrays
        $available_status = array('planned'     => i18n('Planned'),
                                  'development' => i18n('Development'),
                                  'testing'     => i18n('Testing'),
                                  'alpha'       => i18n('Alpha'),
                                  'beta'        => i18n('Beta'),
                                  'stable'      => i18n('Stable'),
                                  'abandonned'  => i18n('Abandonned'));

        $colors = array('planned'     => 'AFEEEE',
                        'development' => 'E0FFFF',
                        'testing'     => 'FAEBD7',
                        'alpha'       => 'EEE9BF',
                        'beta'        => 'FFFACD',
                        'stable'      => 'C1FFC1',
                        'abandonned'  => 'EEE8AA');

        $pr_color = array('blocker'  => 'CD2626',
                          'critical' => 'FFA500',
                          'major'    => 'FFD700',
                          'normal'   => '0000CD',
                          'minor'    => '4169E1',
                          'trivial'  => '00BFFF');

        $versions = $this->project_versions->getVersions($this->id);
        $classed = $versions;
        usort($classed, 'invertedvsort');

        $first_version = '';
        $available_milestones = array();
        $states = array();
        $i = 0;
        foreach ($classed as $_version)
        {
            $reports = $this->project_bugs->getBugsByVersion($this->id, $_version['version'], '', TRUE);

            if (count($reports) >= 1)
            {
                $version = htmlspecialchars($_version['version']);

                if ($i == 0)
                    $first_version = $version;

                array_push($available_milestones, $version);
                $states[$version] = $_version['status'];
                $i ++;
            }
        }

        $active_milestone = $first_version;

        if ($this->milestone_forced)
            if (in_array($this->milestone_forced, $available_milestones))
                $active_milestone = $this->milestone_forced;

        $construct['milestone'] = $active_milestone;
        $construct['milestone_color'] = $colors[$states[$active_milestone]];
        $construct['milestone_state'] = $available_status[$states[$active_milestone]];
        $construct['milestone_tickets'] = 0;

        $construct['milestones'] = $available_milestones;

        $tickets = $this->project_bugs->getBugsByVersion($this->id,
                    $active_milestone, 'ORDER BY priority', TRUE, 2);

        $construct['tickets'] = array('todo' => array(),
                                      'workinprogress' => array(),
                                      'done' => array());

        foreach ($tickets as $ticket)
        {
            $construct['milestone_tickets'] ++;
            $report = array('title' => map_str(htmlspecialchars($ticket['name']), 90),
                            'id' => $ticket['id'],
                            'priority' => $this->priority[$ticket['priority']],
                            'priority_color' => $pr_color[$ticket['priority']],
                            'status' => $this->status[$ticket['status']],
                            'status_color' => $st_color[$ticket['status']],
                            'date' => i18nDate($ticket['datetime'], $this->lang, TRUE));

            switch ($ticket['status'])
            {
                case 'unconfirmed':
                case 'confirmed':
                    array_push($construct['tickets']['todo'], $report);
                break;

                case 'working':
                case 'needinformations':
                case 'needcontributors':
                case 'needtests':
                    array_push($construct['tickets']['workinprogress'], $report);
                break;

                case 'resolved':
                case 'rejected':
                    array_push($construct['tickets']['done'], $report);
                break;
            }
        }


        return $construct;
    }
}
?>
