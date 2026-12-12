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
    public $config,
           $dbname,
           $downloads,
           $features,
           $id,
           $isprivate,
           $isvalid,
           $name,
           $project,
           $project_admins,
           $project_bugs,
           $project_versions,
           $userid;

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

        if (!preg_match('/^[0-9a-z_-]+$/D', $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0, '404 Not Found');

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
        $this->metatags = array('title' => i18n('Roadmap - %(name)s', array('name' => $this->name)));

        require_once(CT_BASEDIR.'/inc/modules/project/templates/tickets-ui.php');
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct['__tpl__'] = 'roadmap.tpl';
        $construct['_dbname'] = $this->dbname;

        $all = $this->project_bugs->count(array('projectid' => $this->id));
        $construct['empty'] = ($all == 0);
        if ($construct['empty'])
            return $construct;

        // The milestones, the latest first
        $versions = $this->project_versions->getVersions($this->id);
        usort($versions, 'invertedvsort');

        $construct['milestones'] = array();
        $current = FALSE;
        foreach ($versions as $_version)
        {
            $tickets = $this->project_bugs->getBugsByVersion($this->id, $_version['version'],
                                                             'ORDER BY FIELD(priority, "blocker", "critical", "major", "normal", "minor", "trivial"), id_projectunique',
                                                             TRUE);
            $count = array('todo' => 0, 'workinprogress' => 0, 'done' => 0);
            $kinds = array('bugreport' => 0, 'featurerequest' => 0);
            $open = array();

            foreach ($tickets as $ticket)
            {
                $count[tk_column($ticket['status'])] ++;

                if (!tk_is_closed($ticket['status']))
                {
                    $kinds[$ticket['type']] ++;
                    $open[] = array('id'       => $ticket['id_projectunique'],
                                    'name'     => htmlspecialchars($ticket['name']),
                                    'status'   => $ticket['status'],
                                    'priority' => $ticket['priority'],
                                    'type'     => $ticket['type'],
                                    'assignee' => ($ticket['assignedid'] != 0) ? show_user_infos($ticket['assignedid'], $this->ct_db, $this->lang, 'mini') : '');
                }
            }

            $total = count($tickets);
            $version = htmlspecialchars($_version['version']);
            $is_current = (!$current && $total > 0 && in_array($_version['status'], array('development', 'testing', 'alpha', 'beta')));
            if ($is_current)
                $current = TRUE;

            $construct['milestones'][] = array('version'    => $version,
                                               'url'        => rawurlencode($_version['version']),
                                               'status'     => $_version['status'],
                                               'total'      => $total,
                                               'count'      => $count,
                                               'kinds'      => $kinds,
                                               'percent'    => ($total > 0) ? (int)floor($count['done'] * 100 / $total) : 0,
                                               'open'       => $open,
                                               'is_current' => $is_current);
        }

        // The whole project
        $res = $this->project_bugs->count(array('projectid' => $this->id, 'status' => 'resolved')) +
               $this->project_bugs->count(array('projectid' => $this->id, 'status' => 'rejected'));
        $working = 0;
        foreach (array('working', 'needinformations', 'needcontributors', 'needtests') as $status)
            $working += $this->project_bugs->count(array('projectid' => $this->id, 'status' => $status));

        $construct['all_bugs'] = $all;
        $construct['res_bugs'] = $res;
        $construct['ope_bugs'] = $all - $res;
        $construct['wip_bugs'] = $working;
        $construct['global_percent'] = (int)floor($res * 100 / $all);
        $construct['unv_bugs'] = $this->project_bugs->count(array('projectid' => $this->id, 'milestone' => ''));
        $construct['fea_bugs'] = $this->project_bugs->count(array('projectid' => $this->id, 'type' => 'featurerequest')) -
                                 ($this->project_bugs->count(array('projectid' => $this->id, 'type' => 'featurerequest', 'status' => 'resolved')) +
                                  $this->project_bugs->count(array('projectid' => $this->id, 'type' => 'featurerequest', 'status' => 'rejected')));
        $construct['bug_bugs'] = $construct['ope_bugs'] - $construct['fea_bugs'];

        // The team: who works on what
        $construct['team'] = array();
        foreach ($this->project_bugs->getDevelopersByProject($this->id) as $dev)
        {
            $total = $this->project_bugs->count(array('projectid' => $this->id, 'assignedid' => $dev));
            $closed = $this->project_bugs->count(array('projectid' => $this->id, 'assignedid' => $dev, 'status' => 'resolved')) +
                      $this->project_bugs->count(array('projectid' => $this->id, 'assignedid' => $dev, 'status' => 'rejected'));

            $construct['team'][] = array('id'      => (int)$dev,
                                         'user'    => show_user_infos($dev, $this->ct_db, $this->lang, 'simple'),
                                         'total'   => $total,
                                         'open'    => $total - $closed,
                                         'percent' => ($total > 0) ? (int)floor($closed * 100 / $total) : 0);
        }
        usort($construct['team'], function ($a, $b) { return $b['open'] <=> $a['open']; });

        $construct['unassigned'] = 0;
        foreach (array('unconfirmed', 'confirmed', 'working', 'needinformations', 'needcontributors', 'needtests') as $status)
            $construct['unassigned'] += $this->project_bugs->count(array('projectid' => $this->id, 'assignedid' => 0, 'status' => $status));

        return $construct;
    }
}
?>
