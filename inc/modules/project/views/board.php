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
           $milestone_forced,
           $name,
           $priority,
           $project,
           $project_admins,
           $project_bugs,
           $project_versions,
           $status,
           $type,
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
        $this->metatags = array('title' => i18n('Board - %(name)s', array('name' => $this->name)));

        require_once(CT_BASEDIR.'/inc/modules/project/templates/tickets-ui.php');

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

        // Do we have a tag specified?
        if (isset($this->page[4]) && mb_substr($this->page[4], 0, 4) == 'tag:')
            $specified_tag = htmlspecialchars(urldecode(mb_substr($this->page[4], 4)));
        elseif (isset($this->page[5]) && mb_substr($this->page[5], 0, 4) == 'tag:')
            $specified_tag = htmlspecialchars(urldecode(mb_substr($this->page[5], 4)));
        else
            $specified_tag = NULL;

        $versions = $this->project_versions->getVersions($this->id);
        $classed = $versions;
        usort($classed, 'invertedvsort');

        // The milestones that have tickets, the latest first
        $first_version = '';
        $current_version = '';
        $available_milestones = array();
        $states = array();
        $construct['milestones'] = array();
        foreach ($classed as $_version)
        {
            $total = count($this->project_bugs->getBugsByVersion($this->id, $_version['version'], '', TRUE));

            if ($total >= 1)
            {
                $version = htmlspecialchars($_version['version']);
                $open = count($this->project_bugs->getBugsByVersion($this->id, $_version['version'], '', TRUE, 0));

                if ($first_version === '')
                    $first_version = $version;
                if ($current_version === '' && in_array($_version['status'], array('development', 'testing', 'alpha', 'beta')))
                    $current_version = $version;

                $available_milestones[] = $version;
                $states[$version] = $_version['status'];
                $construct['milestones'][] = array('version' => $version,
                                                   'status'  => $_version['status'],
                                                   'open'    => $open,
                                                   'total'   => $total);
            }
        }

        if (count($available_milestones) == 0)
        {
            $construct['milestone'] = FALSE;
            return $construct;
        }

        $active_milestone = ($current_version !== '') ? $current_version : $first_version;
        if ($this->milestone_forced && mb_substr($this->milestone_forced, 0, 4) != 'tag:' &&
            in_array($this->milestone_forced, $available_milestones))
            $active_milestone = $this->milestone_forced;

        $construct['milestone'] = $active_milestone;
        $construct['milestone_status'] = $states[$active_milestone];
        $construct['milestone_tickets'] = 0;

        $tickets = $this->project_bugs->getBugsByVersion($this->id, html_entity_decode($active_milestone),
                    'ORDER BY FIELD(priority, "blocker", "critical", "major", "normal", "minor", "trivial"), id_projectunique', TRUE, 2);

        $construct['tickets'] = array('todo' => array(),
                                      'workinprogress' => array(),
                                      'done' => array());

        $all_tags = array();

        foreach ($tickets as $ticket)
        {
            $_tags = array_values(array_filter(array_map('trim', explode(',', $ticket['tags'])), 'strlen'));

            foreach ($_tags as $item)
                if (!in_array($item, $all_tags))
                    $all_tags[] = $item;

            if ($specified_tag !== NULL && !in_array($specified_tag, $_tags))
                continue;

            $answers = $this->ct_db->select('projects_bugs_answers', array('bugid' => $ticket['id']), 'COUNT(id)');

            $construct['milestone_tickets'] ++;
            $construct['tickets'][tk_column($ticket['status'])][] =
                array('name'        => htmlspecialchars($ticket['name']),
                      'id'          => $ticket['id_projectunique'],
                      'priority'    => $ticket['priority'],
                      'type'        => $ticket['type'],
                      'status'      => $ticket['status'],
                      'tags'        => $_tags,
                      'attachments' => $this->project_bugs->bugHasAttachement($ticket['id']),
                      'answers'     => (int)$answers[0]['COUNT(id)'],
                      'assignee'    => ($ticket['assignedid'] != 0) ? show_user_infos($ticket['assignedid'], $this->ct_db, $this->lang, 'mini') : '',
                      'date'        => i18nDate($ticket['datetime'], $this->lang, TRUE));
        }

        sort($all_tags);
        $construct['_all_tags'] = $all_tags;
        $construct['specified_tag'] = $specified_tag;
        $construct['link_str'] = 'project/'.$this->dbname.'/board/'.rawurlencode(html_entity_decode($active_milestone));

        return $construct;
    }
}
?>
