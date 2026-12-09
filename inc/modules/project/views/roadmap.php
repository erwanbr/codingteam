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
        $this->metatags = array('title' => i18n('Roadmap - %(name)s', array('name' => $this->name)),
                                'javascript' => 'inc/libs/Chart.js');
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

        $adminrefid = array();

        $admins = $this->project_admins->getAdmins($this->id, 'project');
        $admins[] = array('userid' => $this->userid);
        foreach ($admins as $admin)
        {
            $onenewadmin = getUser($admin['userid'], $this->ct_db);
            $nick = htmlspecialchars($onenewadmin->getNickname());

            $adminrefid[$onenewadmin->getId()] = $nick;
        }

        $versions = $this->project_versions->getVersions($this->id);
        $states = array('open'   => i18n('Issues still open'),
                        'closed' => i18n('Issues closed'));

        $classed = $versions;
        usort($classed, 'invertedvsort');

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

        // By milestone
        $construct['widget'] = '';

        foreach ($classed as $_version)
        {
            $downloads = $this->project_bugs->getBugsByVersion($this->id, $_version['version'], '', TRUE);

            if (count($downloads) >= 1)
            {
                $version = htmlspecialchars($_version['version']);

                $total_bugs = $this->project_bugs->countReports($this->id, $version, '', TRUE);

                $rejected = $this->project_bugs->countReportsByStatus($this->id, 'rejected', $_version['version'], TRUE);
                $resolved = $this->project_bugs->countReportsByStatus($this->id, 'resolved', $_version['version'], TRUE);
                $closed = $rejected + $resolved;
                $open = $total_bugs - $closed;

                $total_bugs_percent = $total_bugs * 100 / $total_bugs;

                $open_bugs_percent = ($open * 100 / $total_bugs);
                $closed_bugs_percent = ($closed * 100 / $total_bugs);

                $color = $colors[$_version['status']];
                $state = $available_status[$_version['status']];

                $construct['widget'] .= '<div class="prettylist_box"><h2 style="overflow: visible;"><a href="project/'.$this->dbname.'/bugs/?nbbugs=30&amp;withmilestone=1&amp;milestone='.$version.'">'.$version.'</a>
                <span class="version_tag" style="background-color: #'.$color.';"><strong/>'.$state.'</strong></span>
                <span class="download_tag"><i class="fas fa-spinner fa-fw"></i> '.(int)$closed_bugs_percent.'%</span>
                </h2>

                <ul class="prettylist_content">
                  <li>

                <div class="progressbar" style="height: 15px;">
                  <div class="progressbar_left" style="width: '.(int)( $closed_bugs_percent * 2).'px;">
                    <a href="project/'.$this->dbname.'/bugs/?nbbugs=30&amp;withmilestone=1&amp;milestone='.$version.'&amp;closed=1">&nbsp;</a></div>

                  <div class="progressbar_right" style="width: '.(int)( $open_bugs_percent * 2).'px;">
                    <a href="project/'.$this->dbname.'/bugs/?nbbugs=30&amp;withmilestone=1&amp;milestone='.$version.'&amp;active=1&amp;waiting=1&amp;unconfirmed=1">&nbsp;</a></div>
                </div>

                <div style="margin-top: 10px;"><span style="margin-left: 20px;">'.
                i18n('%(done)s bug(s) on %(total)s are closed.',
                     array('done'  => '<strong>'.$closed.'</strong>',
                           'total' => '<strong>'.$total_bugs.'</strong>')).
                '</span></div>

                    </li>
                  </ul>
                </div>
                <div class="spacer">&nbsp;</div>';
            }
        }

        // By users

        $stats_repart_total = 0;
        $stats_repart = array();

        $stats_dev_prog = array();

        $construct['widgets'] = array();
        $construct['admins'] = array();

        $devs = $this->project_bugs->getDevelopersByProject($this->id);

        foreach ($devs as $dev)
        {
            $admin = $adminrefid[$dev];
            array_push($construct['admins'], $admin);
            $str = '';

            $tmp_closed = 0;
            $tmp_total = 0;

            $stats_repart[$admin] = 0;

            foreach ($classed as $_version)
            {
                $milestones = $this->project_bugs->getBugsByVersion($this->id, $_version['version'], '', TRUE);

                if (count($milestones) > 0)
                {
                    $version = htmlspecialchars($_version['version']);

                    $total_bugs = $this->project_bugs->getBugsCountByAssignation($this->id, $dev, $version);
                    if ($total_bugs == 0)
                        continue;

                    $stats_repart[$admin] += $total_bugs;
                    $stats_repart_total += $total_bugs;

                    $rejected = $this->project_bugs->getBugsCountByAssignation($this->id, $dev, $version, 'rejected');
                    $resolved = $this->project_bugs->getBugsCountByAssignation($this->id, $dev, $version, 'resolved');
                    $closed = $rejected + $resolved;
                    $open = $total_bugs - $closed;

                    $total_bugs_percent = $total_bugs * 100 / $total_bugs;

                    $open_bugs_percent = ($open * 100 / $total_bugs);
                    $closed_bugs_percent = ($closed * 100 / $total_bugs);

                    $tmp_closed += $closed;
                    $tmp_total += $total_bugs;
                }
            }

            // Global version stats
            if ($tmp_total > 0)
                $stats_dev_prog[$admin] = array('bar_closed'  => (int)($tmp_closed * 100 / $tmp_total),
                                                'bar_open'    => (int)(($tmp_total - $tmp_closed) * 100 / $tmp_total),
                                                'bar_percent' => (int)($tmp_closed * 100 / $tmp_total),
                                                'nickname'    => show_user_infos($dev, $this->ct_db, $this->lang, 'simple'),
                                                'id'          => $dev);
        }

        natcasesort($construct['admins']);

        $listadm = '';
        foreach ($construct['admins'] as $adm)
            $listadm .= "'".$adm."', ";

        $construct['listadm'] = mb_substr($listadm, 0, -2);

        // Statistics
        $all = $this->project_bugs->count(array('projectid' => $this->id));
        $res = $this->project_bugs->count(array('projectid' => $this->id, 'status' => 'resolved')) + $this->project_bugs->count(array('projectid' => $this->id, 'status' => 'rejected'));

        $construct['all_bugs'] = $all;
        $construct['res_bugs'] = $res;
        $construct['ope_bugs'] = $all - $res;
        $construct['unv_bugs'] = $this->project_bugs->count(array('projectid' => $this->id, 'version' => ''));
        $construct['fea_bugs'] = $this->project_bugs->count(array('projectid' => $this->id, 'type' => 'featurerequest')) - ( $this->project_bugs->count(array('projectid' => $this->id, 'type' => 'featurerequest', 'status' => 'resolved')) + $this->project_bugs->count(array('projectid' => $this->id, 'type' => 'featurerequest', 'status' => 'rejected')) );

        if ($all > 0)
        {
            $construct['global_closed'] = (int)(($res * 100 / $all) * 2);
            $construct['global_open'] = ($all - $res) * 2;
            $construct['global_percent'] = (int)($res * 100 / $all);
        }
        else
        {
            Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/bugs');
        }

        $contribs_sum = 0;
        $contribs_str = '';
        $others_sum = 0;

        asort($stats_repart);
        $stats_repart = array_reverse($stats_repart);

        $i = 1;
        foreach ($stats_repart as $key => $value)
        {
            if ($i > 3 && count($stats_repart) > 4)
            {
                $others_sum += $value;
            }
            else
            {
                $contribs_sum += $value;
                $contribs_str .= urlencode(map_str($key, 15, FALSE)).':'.$value.'/';
            }

            $i ++;
        }

        $construct['stats_repart_total'] = ((count($stats_repart) > 4) ? $contribs_sum + $others_sum : $contribs_sum);
        $construct['stats_repart'] = ((count($stats_repart) > 4) ? $contribs_str.i18n('Others').':'.$others_sum : $contribs_str);

        $construct['stats_repart_array'] = $stats_repart;

        $construct['stats_dev_prog'] = array();
        foreach ($construct['admins'] as $admin)
            if (array_key_exists($admin, $stats_dev_prog))
                $construct['stats_dev_prog'][$admin] = $stats_dev_prog[$admin];

        return $construct;
    }
}
?>
