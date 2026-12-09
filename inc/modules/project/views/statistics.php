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
            $this->error->displayError(i18n('Project not found.'), 0);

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
                                'javascript' => array('public/notepad.js', 'inc/libs/Chart.js'));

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

        $overall = $this->config->get('projects', 'overall-popularity');
        if ($overall > 0)
            $pop = number_format(($this->popularity / $overall * 100), 2);
        else
            $pop = 0;

        $construct['overalldownload'] = i18nNumber($this->downloads, $this->lang);
        $construct['popularity'] = $pop;

        $construct['months'] = array(1  => i18n('January'),
                                     2  => i18n('February'),
                                     3  => i18n('March'),
                                     4  => i18n('April'),
                                     5  => i18n('May'),
                                     6  => i18n('June'),
                                     7  => i18n('July'),
                                     8  => i18n('August'),
                                     9  => i18n('September'),
                                     10 => i18n('October'),
                                     11 => i18n('November'),
                                     12 => i18n('December'));

        $commits = getClass('projects.commits', $this->ct_db);

        // Contributors
        $contribs_temp = $commits->getProjectContributors($this->id);
        asort($contribs_temp);
        $contribs_datas = array_reverse($contribs_temp);

        $stats_repart = array();
        foreach ($contribs_datas as $key => $value)
        {
            if (array_key_exists($key, $stats_repart))
                $stats_repart[$key] += $value;
            else
                $stats_repart[$key] = $value;
        }

        $contribs_sum = 0;
        $contribs_str = '';

        asort($stats_repart);
        $stats_repart = array_reverse($stats_repart);

        foreach ($stats_repart as $key => $value)
        {
                $contribs_sum += $value;
                $contribs_str .= urlencode(map_str($key, 15, FALSE)).':'.$value.'/';
        }

        $construct['stats_repart_total'] = $contribs_sum;
        $construct['stats_repart'] = $contribs_str;

        $construct['stats_repart_array'] = $stats_repart;

        // Activity
        $datas = $commits->getProjectHistory($this->id);
        ksort($datas);

        $construct['commits_number'] = 0;
        foreach ($datas as $k => $v)
            $construct['commits_number'] += $v;

        $construct['commits_history'] = array();
        $construct['commits_year'] = array();

        foreach ($datas as $key => $value)
        {
            list($year, $month) = explode('-', $key);

            if (!array_key_exists($year, $construct['commits_history']))
            {
                $construct['commits_history'][$year] = array();
                $construct['commits_year'][$year] = 0;
            }

            $construct['commits_history'][$year][(int)$month] = $value;
            $construct['commits_year'][$year] += $value;
            krsort($construct['commits_history'][$year]);
        }
        krsort($construct['commits_history']);

        $bugs = getClass('project.bugs', $this->ct_db);
        $b_datas = $bugs->getProjectHistory($this->id);
        ksort($b_datas);

        $construct['bugs_year'] = array();
        foreach ($b_datas as $key => $value)
        {
            list($year, $month) = explode('-', $key);

            if (!array_key_exists($year, $construct['bugs_year']))
                $construct['bugs_year'][$year] = 0;

            $construct['bugs_year'][$year] += $value;
        }

        $forums = getClass('project.forum', $this->ct_db);
        $f_datas = $forums->getProjectHistory($this->id);
        ksort($f_datas);

        $construct['forum_year'] = array();
        foreach ($f_datas as $key => $value)
        {
            list($year, $month) = explode('-', $key);

            if (!array_key_exists($year, $construct['forum_year']))
                $construct['forum_year'][$year] = 0;

            $construct['forum_year'][$year] += $value;
        }

        $doc = getClass('project.doc', $this->ct_db);
        $d_datas = $doc->getProjectHistory($this->id);
        ksort($d_datas);

        $construct['doc_year'] = array();
        foreach ($d_datas as $key => $value)
        {
            list($year, $month) = explode('-', $key);

            if (!array_key_exists($year, $construct['doc_year']))
                $construct['doc_year'][$year] = 0;

            $construct['doc_year'][$year] += $value;
        }

        $months_number = 0;

        reset($datas);
        reset($b_datas);
        reset($f_datas);
        reset($d_datas);

        $_firsts = array(key($datas), key($b_datas), key($f_datas), key($d_datas));
        $vfirsts = array();
        foreach ($_firsts as $item)
            if (!is_null($item))
                array_push($vfirsts, $item);
            else
                array_push($vfirsts, date('Y-m'));

        $firsts = array_values($vfirsts);

        sort($firsts);
        $first_date = current($firsts);
        $exp = explode('-', $first_date);
        $c_years = date('Y') - $exp[0];
        $c_months_s = $exp[1];
        $c_months_e = date('m');
        $dates = array();
        for ($i=0; $i<=$c_years; $i++)
        {
            $year = $exp[0] + $i;

            for ($month=1; $month<=12; $month++)
            {
                if ($i == 0 && $month < $c_months_s)
                    continue;

                $data = $year.'-'.(($month < 10) ? '0' : '').$month;
                $dates[$data] = NULL;

                if (date('Y-m') == $data)
                    break;
            }
        }
        $construct['dates'] = array();
        foreach ($dates as $key => $value)
        {
            list($year, $month) = explode('-', $key);

            if (!array_key_exists($year, $construct['dates']))
            {
                $construct['dates'][$year] = array();
            }

            $construct['dates'][$year][(int)$month] = array(( (array_key_exists($year.'-'.$month, $datas)) ? $datas[$year.'-'.$month] : 0),
                                                            ( (array_key_exists($year.'-'.$month, $b_datas)) ? $b_datas[$year.'-'.$month] : 0),
                                                            ( (array_key_exists($year.'-'.$month, $f_datas)) ? $f_datas[$year.'-'.$month] : 0),
                                                            ( (array_key_exists($year.'-'.$month, $d_datas)) ? $d_datas[$year.'-'.$month] : 0)
                                                           );
            krsort($construct['dates'][$year]);
            $months_number += 1;
        }
        krsort($construct['dates']);

        $construct['years_list'] = '';
        $i = 1;
        foreach($construct['dates'] as $key => $value)
        {
            $endstr = (($i == count($construct['dates'])) ? "'" : "', ");
            $construct['years_list'] .= "'".$key.$endstr;
            $i ++;
        }

        $contribs_sum = array_sum($b_datas) + array_sum($f_datas) + array_sum($d_datas);

        $construct['average_contribs'] = round($contribs_sum / $months_number, 2);
        $construct['average_commits'] = round(array_sum($datas) / $months_number, 2);

        $cstatsfile = CT_BASEDIR.'/public/codestats/reports/'.$this->dbname;
        if (is_file($cstatsfile))
        {
            $data = file_get_contents($cstatsfile);
            $codestats = unserialize($data);

            if (count($codestats['languages']) > 0)
            {
                $construct['cstats_exists'] = TRUE;

                require_once(CT_BASEDIR.'/inc/data/language.php');

                $codestatsdata = array();

                $others_sum = 0;
                $i = 1;

                foreach ($codestats['languages'] as $lang)
                {
                    if ($i > 4 && count($codestats['languages']) > 5)
                        $others_sum += $lang['lines_code'];
                    else
                    {
                        $count = $lang['lines_code'];
                        $name = $language[$lang['name']];

                        $codestatsdata[$name] = $count;
                    }

                    $i ++;
                }

                $construct['cstatsarray'] = $codestatsdata;

                $construct['cstats'] = $codestats;
                $construct['first_lang_name'] = $codestats['languages'][0]['name'];
            }
            else
                $construct['cstats_exists'] = FALSE;
        }
        else
            $construct['cstats_exists'] = FALSE;

        require_once(CT_BASEDIR.'/inc/data/language.php');
        $construct['langs'] = $language;

        $construct['o_forum'] = i18nNumber(array_sum($f_datas), $this->lang);
        $construct['o_bugs'] = i18nNumber(array_sum($b_datas), $this->lang);

        $news = getClass('project.news', $this->ct_db);
        $construct['o_news'] = i18nNumber($news->count($this->id), $this->lang);

        $doc = getClass('project.doc', $this->ct_db);
        $construct['o_doc'] = i18nNumber($doc->count($this->id), $this->lang);

        return $construct;
    }
}
?>
