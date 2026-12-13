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
           $popularity,
           $project,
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
        $this->userid = $this->project->getUserid();
        $this->features = $this->project->getFeatures();
        $this->downloads = $this->project->getDownloads();
        $this->popularity = $this->project->getPopularity();

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'statistics');

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        $this->metatags = array('title'      => i18n('Statistics - %(name)s', array('name' => $this->name)),
                                'javascript' => array('inc/libs/Chart.js', 'public/statistics.js'));

        $this->project_versions = getClass('project.versions', $this->ct_db);
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'statistics.tpl';

        $construct['_lang'] = $this->lang;
        $construct['_dbname'] = $this->dbname;
        $construct['features'] = $this->features;

        $months = array(1  => i18n('January'), 2  => i18n('February'), 3  => i18n('March'),
                        4  => i18n('April'), 5  => i18n('May'), 6  => i18n('June'),
                        7  => i18n('July'), 8  => i18n('August'), 9  => i18n('September'),
                        10 => i18n('October'), 11 => i18n('November'), 12 => i18n('December'));
        $construct['months'] = $months;

        // The history of each kind of contribution, by month
        $commits = getClass('projects.commits', $this->ct_db);
        $histories = array('commits' => $commits->getProjectHistory($this->id),
                           'bugs'    => getClass('project.bugs', $this->ct_db)->getProjectHistory($this->id),
                           'forum'   => getClass('project.forum', $this->ct_db)->getProjectHistory($this->id),
                           'doc'     => getClass('project.doc', $this->ct_db)->getProjectHistory($this->id));

        // Every month from the first contribution to now
        $first = date('Y-m');
        foreach ($histories as $history)
            foreach (array_keys($history) as $month)
                if (preg_match('/^\d{4}-\d{2}$/', $month) && $month < $first)
                    $first = $month;

        $series = array();
        $cursor = strtotime($first.'-01');
        $now = date('Y-m');
        while (date('Y-m', $cursor) <= $now)
        {
            $key = date('Y-m', $cursor);
            $row = array('key'   => $key,
                         'year'  => date('Y', $cursor),
                         'month' => (int)date('n', $cursor));
            foreach ($histories as $kind => $history)
                $row[$kind] = (int)($history[$key] ?? 0);
            $series[] = $row;
            $cursor = strtotime('+1 month', $cursor);
        }
        $nb_months = max(1, count($series));

        $construct['first_month'] = $months[$series[0]['month']].' '.$series[0]['year'];
        $construct['nb_months'] = $nb_months;

        // The chart: every month, the labels written once
        $construct['chart'] = array('labels' => array(), 'titles' => array(),
                                    'commits' => array(), 'bugs' => array(), 'forum' => array(), 'doc' => array());
        foreach ($series as $row)
        {
            $construct['chart']['labels'][] = mb_substr($months[$row['month']], 0, 3).(($row['month'] == 1 || count($construct['chart']['labels']) == 0) ? ' '.$row['year'] : '');
            $construct['chart']['titles'][] = $months[$row['month']].' '.$row['year'];
            foreach (array('commits', 'bugs', 'forum', 'doc') as $kind)
                $construct['chart'][$kind][] = $row[$kind];
        }

        // The table: years, newest first, with their months
        $construct['years'] = array();
        foreach (array_reverse($series) as $row)
        {
            if (!isset($construct['years'][$row['year']]))
                $construct['years'][$row['year']] = array('total' => array('commits' => 0, 'bugs' => 0, 'forum' => 0, 'doc' => 0),
                                                          'months' => array());
            foreach (array('commits', 'bugs', 'forum', 'doc') as $kind)
                $construct['years'][$row['year']]['total'][$kind] += $row[$kind];
            $construct['years'][$row['year']]['months'][] = $row;
        }

        // Totals and averages
        $construct['totals'] = array();
        foreach ($histories as $kind => $history)
            $construct['totals'][$kind] = array_sum($history);

        $construct['commits_number'] = $construct['totals']['commits'];
        $construct['average_commits'] = round($construct['totals']['commits'] / $nb_months, 1);
        $construct['average_contribs'] = round(($construct['totals']['bugs'] + $construct['totals']['forum'] + $construct['totals']['doc']) / $nb_months, 1);

        // The busiest month
        $construct['busiest'] = FALSE;
        $best = 0;
        foreach ($series as $row)
        {
            $sum = $row['commits'] + $row['bugs'] + $row['forum'] + $row['doc'];
            if ($sum > $best)
            {
                $best = $sum;
                $construct['busiest'] = array('title' => $months[$row['month']].' '.$row['year'], 'nb' => $sum);
            }
        }

        // The last 30 days against the 30 days before
        $construct['recent_commits'] = 0;
        $construct['previous_commits'] = 0;
        foreach ($this->ct_db->select('projects_commits', array('projectid' => $this->id,
                                                                'datetime'  => array(date('Y-m-d H:i:s', time() - 60 * 86400), date('Y-m-d H:i:s'), 'BETWEEN')),
                                      'datetime') as $row)
            if (strtotime($row['datetime']) > time() - 30 * 86400)
                $construct['recent_commits'] ++;
            else
                $construct['previous_commits'] ++;

        // Popularity: the share of the visits of the forge
        $overall = $this->config->get('projects', 'overall-popularity');
        $construct['popularity'] = ($overall > 0) ? round($this->popularity / $overall * 100, 2) : 0;
        $construct['visits'] = i18nNumber($this->popularity, $this->lang);

        $construct['overalldownload'] = i18nNumber($this->downloads, $this->lang);
        $construct['o_forum'] = i18nNumber($construct['totals']['forum'], $this->lang);
        $construct['o_bugs'] = i18nNumber($construct['totals']['bugs'], $this->lang);
        $construct['o_news'] = i18nNumber(getClass('project.news', $this->ct_db)->count($this->id), $this->lang);
        $construct['o_doc'] = i18nNumber(count(getClass('project.doc', $this->ct_db)->getPages($this->id)), $this->lang);
        $construct['o_commits'] = i18nNumber($construct['totals']['commits'], $this->lang);

        // The contributors
        $construct['contrib'] = project_contributors($this->id, $this->ct_db, $this->lang, 50);
        $construct['contrib_total'] = i18nNumber($construct['contrib']['total'], $this->lang);

        // The tickets: how many are open, how fast they are closed
        $tickets = array('open' => 0, 'closed' => 0, 'opened30' => 0, 'closed30' => 0, 'delays' => array());
        $req = $this->ct_db->select('', '', 'b.datetime AS opened, b.status, MIN(l.datetime) AS closed '.
                                    'FROM projects_bugs b LEFT JOIN projects_bugs_log l ON l.bugid = b.id '.
                                    "AND l.status IN ('resolved', 'rejected') WHERE b.projectid = ".(int)$this->id.
                                    ' GROUP BY b.id, b.datetime, b.status');
        foreach ((array)$req as $row)
        {
            $done = in_array($row['status'], array('resolved', 'rejected'));
            $tickets[($done) ? 'closed' : 'open'] ++;
            if (strtotime($row['opened']) > time() - 30 * 86400)
                $tickets['opened30'] ++;
            if ($done && $row['closed'])
            {
                if (strtotime($row['closed']) > time() - 30 * 86400)
                    $tickets['closed30'] ++;
                $tickets['delays'][] = max(0, strtotime($row['closed']) - strtotime($row['opened']));
            }
        }
        $tickets['rate'] = ($tickets['open'] + $tickets['closed'] > 0) ? round($tickets['closed'] / ($tickets['open'] + $tickets['closed']) * 100) : 0;
        $tickets['median'] = '';
        if ($tickets['delays'])
        {
            sort($tickets['delays']);
            $days = $tickets['delays'][intdiv(count($tickets['delays']), 2)] / 86400;
            $tickets['median'] = ($days < 1) ? i18n('Less than a day')
                               : (($days < 60) ? i18n('%(nb)s days', array('nb' => i18nNumber(round($days), $this->lang)))
                                               : i18n('%(nb)s months', array('nb' => i18nNumber(round($days / 30), $this->lang))));
        }
        unset($tickets['delays']);
        $construct['tickets'] = $tickets;

        // The analysis of the source code
        require_once(CT_BASEDIR.'/inc/data/language.php');
        $construct['cstats_exists'] = FALSE;
        $cstatsfile = CT_BASEDIR.'/public/codestats/reports/'.$this->dbname;
        if (is_file($cstatsfile))
        {
            $codestats = @unserialize(file_get_contents($cstatsfile), array('allowed_classes' => FALSE));

            if (is_array($codestats) && !empty($codestats['languages']))
            {
                $construct['cstats_exists'] = TRUE;

                $code_total = 0;
                foreach ($codestats['languages'] as $l)
                    $code_total += (int)$l['lines_code'];

                $construct['cstats_langs'] = array();
                $other = 0;
                foreach ($codestats['languages'] as $i => $l)
                {
                    $lines = (int)$l['lines_code'] + (int)$l['lines_comment'];
                    $item = array('key'       => htmlspecialchars($l['name']),
                                  'name'      => htmlspecialchars($language[$l['name']] ?? ucfirst($l['name'])),
                                  'files'     => i18nNumber($l['files'], $this->lang),
                                  'code'      => i18nNumber($l['lines_code'], $this->lang),
                                  'comments'  => i18nNumber($l['lines_comment'], $this->lang),
                                  'ratio'     => ($lines > 0) ? round($l['lines_comment'] / $lines * 100, 1) : 0,
                                  'lines'     => i18nNumber($lines, $this->lang),
                                  'share'     => ($code_total > 0) ? round($l['lines_code'] / $code_total * 100, 1) : 0,
                                  'slot'      => ($i < 5) ? $i + 1 : 0);
                    $construct['cstats_langs'][] = $item;
                }

                // Five languages in the bar, the others together
                $construct['cstats_bar'] = array();
                foreach ($construct['cstats_langs'] as $i => $item)
                    if ($i < 5)
                        $construct['cstats_bar'][] = $item;
                    else
                        $other += $item['share'];
                if ($other > 0)
                    $construct['cstats_bar'][] = array('name' => i18n('Other'), 'share' => round($other, 1), 'slot' => 0, 'key' => '');

                $construct['cstats_main'] = $construct['cstats_langs'][0];
                $construct['cstats_files'] = i18nNumber($codestats['total']['files'] ?? 0, $this->lang);
                $construct['cstats_lines'] = i18nNumber($codestats['total']['lines'] ?? 0, $this->lang);
                $construct['cstats_code'] = i18nNumber($code_total, $this->lang);
                $construct['cstats_ratio'] = $codestats['total']['comment_ratio'] ?? 0;
            }
        }

        return $construct;
    }
}
?>
