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
    public $categories,
           $checkone,
           $checktwo,
           $header,
           $keyword,
           $listby,
           $project;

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

        // Cleaning URL
        if (isset($this->page[1]) && $this->page[1] == 'api')
            array_pop($this->page);

        // List project by tags if tag specified
        if (!empty($this->page[3]) && !empty($this->page[4]))
        {
            $this->listby = htmlspecialchars($this->page[3]);
            $this->keyword = htmlspecialchars($this->page[4]);
        }

        require(CT_BASEDIR.'/inc/data/language.php');
        require(CT_BASEDIR.'/inc/data/i18n.php');
        require(CT_BASEDIR.'/inc/data/categories.php');
        require(CT_BASEDIR.'/inc/data/licenses.php');
        $this->categories = $categories;

        $platformslist = array('posix'  => 'POSIX (GNU/Linux, BSD, UNIX)',
                               'bsd'    => 'BSD (*BSD, Mac OS)',
                               'msdos'  => 'MS-DOS - Microsoft Windows',
                               'others' => i18n('Others'),
                               'all'    => i18n('Platform independant'));

        if (isset($this->listby) && in_array($this->listby, array('category',
            'license', 'language', 'translation', 'system', 'versions', 'tags')))
        {
            switch ($this->listby)
            {
            case 'category':
                if (!array_key_exists($this->keyword, $categories))
                    $this->error->displayError(i18n('Bad request.'), 0);
                else
                {
                    $this->header = i18n('Browsing <strong>%d</strong> projects filed in <strong>%(category)s</strong>.', array('category' => $categories[$this->keyword]));
                    $title = i18n('Browsing projects filed under %(category)s', array('category' => $categories[$this->keyword]));
                }
                break;

            case 'license':
                if (!array_key_exists($this->keyword, $licenses))
                    $this->error->displayError(i18n('Bad request.'), 0);
                else
                {
                    $this->header = i18n('Browsing <strong>%d</strong> projects published under <strong>%(license)s</strong>.', array('license' => $licenses[$this->keyword]));
                    $title = i18n('Browsing projects published under %(license)s', array('license' => $licenses[$this->keyword]));
                }
                break;

            case 'language':
                if (!array_key_exists($this->keyword, $language))
                    $this->error->displayError(i18n('Bad request.'), 0);
                else
                {
                    $this->header = i18n('Browsing <strong>%d</strong> projects programmed with <strong>%(language)s</strong>.', array('language' => $language[$this->keyword]));
                    $title = i18n('Browsing projects programmed with %(language)s', array('language' => $language[$this->keyword]));
                }
                break;

            case 'translation':
                if (!array_key_exists($this->keyword, $i18n))
                    $this->error->displayError(i18n('Bad request.'), 0);
                else
                {
                    $this->header = i18n('Browsing <strong>%d</strong> projects available in <strong>%(i18n)s</strong>.', array('i18n' => $i18n[$this->keyword]));
                    $title = i18n('Browsing projects available in %(i18n)s', array('i18n' => $i18n[$this->keyword]));
                }
                break;

            case 'system':
                if (!array_key_exists($this->keyword, $platformslist))
                    $this->error->displayError(i18n('Bad request.'), 0);
                else
                {
                    $this->header = i18n('Browsing <strong>%d</strong> projects available under <strong>%(platform)s</strong>.', array('platform' => $platformslist[$this->keyword]));
                    $title = i18n('Browsing projects available under %(platform)s', array('platform' => $platformslist[$this->keyword]));
                }
                break;

            case 'tags':
                // Decode the raw tag first, then escape it for the page:
                // escaping before urldecode() let "%3Cscript%3E" through.
                $this->keyword = urldecode($this->page[4]);
                $html_tag = htmlspecialchars($this->keyword);
                $this->header = i18n('Browsing <strong>%d</strong> projects available related to <strong>%(tag)s</strong>.', array('tag' => str_replace('%', '%%', $html_tag)));
                $title = i18n('Browsing projects available related to %(tag)s', array('tag' => $html_tag));
                break;
            }

            if (isset($this->page[5]))
                $this->checkone = $this->page[5];

            if (isset($this->page[6]))
                $this->checktwo = $this->page[6];
        }
        else
        {
            $this->listby = 'all';
            $this->header = i18n('Browsing <strong>%s</strong> projects');
            $title = i18n('Projects list');

            if (isset($this->page[3]))
                $this->checkone = $this->page[3];

            if (isset($this->page[4]))
                $this->checktwo = $this->page[4];
        }

        // Meta tags
        $this->metatags = array('title'      => $title,
                                'feed'       => 'projects');
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    private function gatherContent()
    {
        $page_data = array();

        $news_limit = 5;
        $this->project = getClass('projects.projects', $this->ct_db);

        // Welcome message
        $staticpage = getStaticPage($this->ct_db, 'default');
        $users = getClass('users.user', $this->ct_db);
        if ($staticpage)
            $page_data['static'] = array('title' => $staticpage['title'],
                                         'content' => $staticpage['text']);
        else
            $page_data['static'] = FALSE;

        // Statistics: one card per kind of content, each with its total,
        // a 12-month trend and the latest public items.
        $pr_commits = getClass('projects.commits', $this->ct_db);
        $pr_bugs = getClass('project.bugs', $this->ct_db);
        $pr_forum = getClass('project.forum', $this->ct_db);
        $pr_doc = getClass('project.doc', $this->ct_db);

        $totals = array('projects' => (int)$this->project->countProjects(),
                        'users'    => (int)$users->getUsersNumber(),
                        'bugs'     => (int)$pr_bugs->count(),
                        'commits'  => (int)$pr_commits->count(),
                        'forum'    => (int)$pr_forum->count(),
                        'doc'      => (int)$pr_doc->count());

        $page_data['stats_projects'] = i18nNumber($totals['projects'], $this->lang);
        $page_data['stats_users'] = i18nNumber($totals['users'], $this->lang);
        $page_data['stats_bugs'] = i18nNumber($totals['bugs'], $this->lang);
        $page_data['stats_ci'] = i18nNumber($totals['commits'], $this->lang);
        $page_data['stats_forum'] = i18nNumber($totals['forum'], $this->lang);
        $page_data['stats_doc'] = i18nNumber($totals['doc'], $this->lang);

        $page_data['stats_cards'] = $this->statsCards($totals, $page_data);

        // Projects browsing
        $projects = $this->project;

        if (isset($this->listby))
        {
            // Select
            if (!empty($this->checkone) && in_array($this->checkone,
                array('name:asc', 'name:desc', 'date:asc', 'date:desc',
                      'downloads:asc', 'popularity:asc', 'downloads:desc')))
                $order = $this->checkone;
            elseif (!empty($this->checkone) && preg_match('/^[0-9]+$/D', $this->checkone))
                $page = $this->checkone;

            if (!isset($order))
                $order = 'popularity:desc';

            if (!isset($page) && !empty($this->checktwo) &&
                preg_match('/^[0-9]+$/D', $this->checktwo))
                $page = $this->checktwo;
            elseif (!isset($page))
                $page = FALSE;

            $max = 15;
            if(!$page)
            {
                $start = 0;
                $page = 0;
            }
            else
                $start = ($page-1) * $max;

            if ($this->listby == 'language')
                $field = 'languages';
            elseif ($this->listby == 'translation')
                $field = 'translations';
            elseif ($this->listby == 'system')
                $field = 'platforms';
            else
                $field = $this->listby;

            if ($field == 'platforms' && $this->keyword == 'all')
                $this->keyword = 0;

            list($orderby, $rule) = explode(':', $order);

            if ($this->listby == 'all')
                $where = array('is_valid' => TRUE, 'is_private' => FALSE);
            elseif (in_array($this->listby, array('language', 'translation',
                                                  'system')))
                $where = array($field => array($this->keyword, 'LIKE'),
                               'is_valid' => TRUE,
                               'is_private' => FALSE);
            else
                $where = array($field => $this->keyword,
                               'is_valid' => TRUE,
                               'is_private' => FALSE);

            if ($this->listby != 'tags')
                $projects_list = $projects->getProjectsByWhere($where, $orderby,
                                   'LIMIT '.$start.','.$max, strtoupper($rule));
            else
                $projects_list = $projects->getProjectsByTag($this->keyword,
                                 $orderby, 'LIMIT '.$start.','.$max,
                                 strtoupper($rule));

            if ($this->listby == 'tags')
                $link = '/tags/'.htmlspecialchars(rawurlencode($this->keyword)).'/';
            elseif ($this->listby != 'all')
                $link = '/'.$this->listby.'/'.$this->keyword.'/';
            else
               $link = '/';

            $page_data['link'] = $link;

            $number = i18nNumber($projects_list[0], $this->lang);
            $page_data['subtitle'] = sprintf($this->header, $number);

            if ($this->listby == 'tags' && !empty($this->keyword))
                $link = '/tags/'.htmlspecialchars(rawurlencode($this->keyword));
            elseif ($this->listby != 'all' && !empty($this->keyword))
                $link = '/'.$this->listby.'/'.$this->keyword;
            else
                $link = '';

            $pagination = generate_pagination($projects_list[0], $max, $page, 'index/default/'.$link.(($order != 'date:desc') ? '/'.$order : '').'/');
            $write = $pagination[1]['write'];
            $total = $pagination[1]['total'];
            $p_list = $pagination[0];
            $p_infos = i18n('%(start)d → %(max)d of %(total)d',
                            array('start' => $write,
                                  'max'   => $total,
                                  'total' => $projects_list[0]));

            $page_data['pagination'] = array('list' => $p_list,
                                             'infos' => $p_infos);

            $page_data['orderby'] = $orderby;
            $page_data['nb_prj'] = $projects_list[0];

            // Projects
            $page_data['noproject'] = i18n('No project found.');
            if ($projects_list[0] > 0)
            {
                $page_data['projects'] = array();
                foreach ($projects_list[1] as $project)
                {
                    $name = htmlspecialchars($project['name']);
                    $dbname = htmlspecialchars($project['dbname']);
                    $logo = htmlspecialchars($project['logo']);
                    $text = htmlspecialchars($project['oneline']);
                    $website = htmlspecialchars($project['website']);
                    $downloads = $project['downloads'];
                    $category = $project['category'];
                    $date = mb_substr($project['date'], 0, 10);

                    $file = 'public/upload/projects/'.$dbname.'/'.$logo;

                    if ($logo == '!none!' || $logo === '')
                        $logourl = 'public/images/icons/project-logo_128.png';
                    elseif (file_exists(CT_BASEDIR.'/'.$file))
                        $logourl = 'project/'.$dbname.'/upload/'.$logo;
                    else
                        $logourl = $logo;

                    $categories = array();
                    $catarray = explode('-', $category);
                    $pjcat = '';
                    for ($j=0; $j<count($catarray); $j++)
                    {
                        if ($j == 0)
                            $cat = $catarray[$j];
                        else
                            $cat = $catarray[0].'-'.$catarray[$j];

                        $pjcat .= '<a href="index/default/category/'.$cat.'">'.$this->categories[$cat].'</a>';
                        if (count($catarray) > 1 && $j == 0)
                            $pjcat .= ' » ';

                        array_push($categories, array(
                                   'URL'  => 'index/default/category/'.$cat,
                                   'code' => $cat,
                                   'name' => $this->categories[$cat]));
                    }

                    array_push($page_data['projects'],
                                array('name'       => $name,
                                      'dbname'     => $dbname,
                                      'logourl'    => $logourl,
                                      'text'       => $text,
                                      'website'    => $website,
                                      'downloads'  => i18nNumber($downloads, $this->lang),
                                      'category'   => $pjcat,
                                      'categories' => $categories,
                                      'date'       => i18nDate($date, $this->lang)));
                }
            }

            if ($this->listby == 'category')
            {
                $page_data['show_subcategories'] = TRUE;

                $base = explode('-', $this->keyword);
                $bigcat = $base[0].'-';

                $page_data['cat_key'] = $base[0];
                $page_data['cat_value'] = $this->categories[$base[0]];

                $page_data['subcats'] = array();

                foreach ($this->categories as $subkey => $subvalue)
                    if (substr_count($subkey, $bigcat))
                        $page_data['subcats'][$subkey] = $subvalue;
            }
            else
                $page_data['show_subcategories'] = FALSE;
        }

        return $page_data;
    }

    /**
     * Statistics cards
     *
     * Build the data of the home page statistics cards: label, total,
     * items added in the last 30 days, a 12-month series and the latest
     * public items, each with a link.
     */
    private function statsCards($totals, $page_data)
    {
        // table, date column, icon, label, latest items title
        $cards = array(
            'projects' => array('projects', 'date', 'projects',
                                '%(val)s registered projects',
                                'Latest projects'),
            'users'    => array('users', 'date', 'users',
                                '%(val)s registered users',
                                'Latest members'),
            'bugs'     => array('projects_bugs', 'datetime', 'bugs',
                                '%(val)s tasks reported',
                                'Latest tasks'),
            'commits'  => array('projects_commits', 'datetime', 'commits',
                                '%(val)s commits stored',
                                'Latest commits'),
            'forum'    => array('projects_forum', 'datetime', 'forumtopics',
                                '%(val)s forum topics',
                                'Latest forum topics'),
            'doc'      => array('projects_doc', 'datetime', 'doc',
                                '%(val)s documentation pages',
                                'Latest documentation changes'));

        $formatted = array('projects' => $page_data['stats_projects'],
                           'users'    => $page_data['stats_users'],
                           'bugs'     => $page_data['stats_bugs'],
                           'commits'  => $page_data['stats_ci'],
                           'forum'    => $page_data['stats_forum'],
                           'doc'      => $page_data['stats_doc']);

        $result = array();
        $i = 1;
        foreach ($cards as $key => list($table, $column, $icon, $label, $latest))
        {
            $series = $this->monthlySeries($table, $column);
            $recent = $this->countSince($table, $column, 30);

            $result[] = array(
                'key'      => $key,
                'num'      => $i++,
                'icon'     => 'public/images/icons/homepage_grid_'.$icon.'.png',
                'total'    => $totals[$key],
                'label'    => i18n($label, array('val' => '<strong class="statcard_value" data-count="'.$totals[$key].'">'.$formatted[$key].'</strong>')),
                'recent'   => $recent,
                'trend'    => i18n('+%(val)s in the last 30 days', array('val' => i18nNumber($recent, $this->lang))),
                'series'   => $series,
                'max'      => max(1, max(array_column($series, 'count'))),
                'latest_title' => i18n($latest),
                'latest'   => $this->latestItems($key));
        }

        return $result;
    }


    /**
     * Monthly series
     *
     * Count the rows of a table created in each of the last 12 months,
     * oldest first. The current month is the last one.
     */
    private function monthlySeries($table, $column)
    {
        $first = new DateTimeImmutable('first day of this month 00:00:00');
        $first = $first->modify('-11 months');

        $rows = $this->ct_db->select($table,
                    array($column => array($first->format('Y-m-d H:i:s'),
                                           date('Y-m-d H:i:s', time() + 86400),
                                           'BETWEEN')),
                    'LEFT(`'.$column.'`, 7) AS month, COUNT(*) AS n',
                    'GROUP BY month');

        $counts = array();
        foreach ((array)$rows as $row)
            $counts[$row['month']] = (int)$row['n'];

        $series = array();
        for ($m = 0; $m < 12; $m++)
        {
            $month = $first->modify('+'.$m.' months')->format('Y-m');
            $series[] = array('month' => $month,
                              'count' => $counts[$month] ?? 0);
        }

        return $series;
    }


    /**
     * Count since
     *
     * Count the rows of a table created in the last $days days.
     */
    private function countSince($table, $column, $days)
    {
        $rows = $this->ct_db->select($table,
                    array($column => array(date('Y-m-d H:i:s', time() - 86400 * $days),
                                           date('Y-m-d H:i:s', time() + 86400),
                                           'BETWEEN')),
                    'COUNT(*) AS n');

        return (int)($rows[0]['n'] ?? 0);
    }


    /**
     * Latest items
     *
     * The 5 latest items of a kind. Items of private or not yet validated
     * projects are left out, so are hidden documentation pages and banned
     * or deleted users.
     */
    private function latestItems($key)
    {
        $public = 'p.`is_private` = 0 AND p.`is_valid` = 1';
        $limit = 'LIMIT 5';

        switch ($key)
        {
        case 'projects':
            $rows = $this->ct_db->select('projects',
                        array('is_valid' => TRUE, 'is_private' => FALSE),
                        '`name`, `dbname`, `date`', 'ORDER BY `date` DESC '.$limit);
            $items = array();
            foreach ((array)$rows as $r)
                $items[] = array('link' => 'project/'.$r['dbname'],
                                 'name' => $r['name'],
                                 'info' => '',
                                 'date' => $r['date']);
            break;

        case 'users':
            $rows = $this->ct_db->select('users',
                        "WHERE `level` IN ('administrator', 'member')",
                        '`nickname`, `date`', 'ORDER BY `date` DESC '.$limit);
            $items = array();
            foreach ((array)$rows as $r)
                $items[] = array('link' => 'users/show/'.rawurlencode($r['nickname']),
                                 'name' => $r['nickname'],
                                 'info' => '',
                                 'date' => $r['date']);
            break;

        case 'bugs':
            $rows = $this->ct_db->select('',
                        'FROM `projects_bugs` b JOIN `projects` p ON p.`id` = b.`projectid` WHERE '.$public,
                        'b.`id`, b.`id_projectunique`, b.`name`, b.`datetime`, p.`name` AS project, p.`dbname`',
                        'ORDER BY b.`datetime` DESC '.$limit);
            $items = array();
            foreach ((array)$rows as $r)
                $items[] = array('link' => 'project/'.$r['dbname'].'/bugs/show/'.($r['id_projectunique'] ?? $r['id']),
                                 'name' => map_str($r['name'], 60),
                                 'info' => $r['project'],
                                 'date' => $r['datetime']);
            break;

        case 'commits':
            $rows = $this->ct_db->select('',
                        'FROM `projects_commits` c JOIN `projects` p ON p.`id` = c.`projectid` WHERE '.$public,
                        'c.`log`, c.`author`, c.`datetime`, p.`name` AS project, p.`dbname`',
                        'ORDER BY c.`datetime` DESC '.$limit);
            $items = array();
            foreach ((array)$rows as $r)
            {
                $log = trim(strtok((string)$r['log'], "\n"));
                $items[] = array('link' => 'project/'.$r['dbname'].'/timeline',
                                 'name' => map_str($log !== '' ? $log : '…', 60).commitAIBadge($r['log'], TRUE),
                                 'info' => $r['project'].' · '.$r['author'],
                                 'date' => $r['datetime']);
            }
            break;

        case 'forum':
            $rows = $this->ct_db->select('',
                        'FROM `projects_forum` f JOIN `projects` p ON p.`id` = f.`projectid` WHERE '.$public,
                        'f.`id`, f.`title`, f.`datetime`, p.`name` AS project, p.`dbname`',
                        'ORDER BY f.`datetime` DESC '.$limit);
            $items = array();
            foreach ((array)$rows as $r)
                $items[] = array('link' => 'project/'.$r['dbname'].'/forum/show/'.$r['id'],
                                 'name' => map_str($r['title'], 60),
                                 'info' => $r['project'],
                                 'date' => $r['datetime']);
            break;

        case 'doc':
            $rows = $this->ct_db->select('',
                        'FROM `projects_doc` d JOIN `projects` p ON p.`id` = d.`projectid` WHERE d.`is_public` = 1 AND '.$public,
                        'd.`link`, d.`log`, d.`datetime`, p.`name` AS project, p.`dbname`',
                        'ORDER BY d.`datetime` DESC '.$limit);
            $items = array();
            foreach ((array)$rows as $r)
                $items[] = array('link' => 'project/'.$r['dbname'].'/doc/'.rawurlencode($r['link']),
                                 'name' => $r['link'],
                                 'info' => $r['project'].($r['log'] !== '' ? ' · '.map_str($r['log'], 40) : ''),
                                 'date' => $r['datetime']);
            break;

        default:
            $items = array();
        }

        // Everything below goes to the page as is: escape it here.
        foreach ($items as &$item)
        {
            $item['link'] = htmlspecialchars($item['link']);
            $item['name'] = htmlspecialchars($item['name']);
            $item['info'] = htmlspecialchars($item['info']);
            $item['date'] = i18nDate(mb_substr($item['date'], 0, 10), $this->lang);
        }

        return $items;
    }

    /**
     * Top categories
     *
     * The main categories that hold public projects, with the number of
     * projects in each, the fullest first.
     */
    private function topCategories()
    {
        $rows = $this->ct_db->select('projects',
                    array('is_valid' => TRUE, 'is_private' => FALSE),
                    '`category`, COUNT(*) AS n', 'GROUP BY `category`');

        $counts = array();
        foreach ((array)$rows as $row)
        {
            $main = explode('-', (string)$row['category'])[0];
            if (!isset($this->categories[$main]))
                continue;
            $counts[$main] = ($counts[$main] ?? 0) + (int)$row['n'];
        }
        arsort($counts);

        $list = array();
        foreach ($counts as $key => $n)
            $list[] = array('key' => $key, 'name' => $this->categories[$key], 'count' => $n);

        return $list;
    }


    /**
     * Top tags
     *
     * The tags most used by public projects.
     */
    private function topTags($limit)
    {
        $rows = $this->ct_db->select('projects',
                    array('is_valid' => TRUE, 'is_private' => FALSE), '`tags`');

        $counts = array();
        foreach ((array)$rows as $row)
            foreach (preg_split('/[\s,]+/', (string)$row['tags'], -1, PREG_SPLIT_NO_EMPTY) as $tag)
                $counts[$tag] = ($counts[$tag] ?? 0) + 1;
        arsort($counts);

        $list = array();
        foreach (array_slice($counts, 0, $limit, TRUE) as $tag => $n)
            $list[] = array('url' => htmlspecialchars(rawurlencode($tag)),
                            'name' => htmlspecialchars($tag), 'count' => $n);

        return $list;
    }


    /**
     * Latest news
     *
     * The latest news of public projects.
     */
    private function latestNews($limit)
    {
        $rows = $this->ct_db->select('',
                    'FROM `projects_news` n JOIN `projects` p ON p.`id` = n.`projectid` '.
                    'LEFT JOIN `users` u ON u.`id` = n.`authorid` '.
                    'WHERE p.`is_private` = 0 AND p.`is_valid` = 1',
                    'n.`id`, n.`link`, n.`title`, n.`text`, n.`datetime`, p.`name` AS project, '.
                    'p.`dbname`, p.`logo`, u.`nickname`',
                    'ORDER BY n.`datetime` DESC LIMIT '.(int)$limit);

        $list = array();
        foreach ((array)$rows as $r)
        {
            $text = trim(preg_replace('/[#*_`>\[\]()!]+/', '', strip_tags((string)$r['text'])));
            $list[] = array('link' => htmlspecialchars('project/'.$r['dbname'].'/news/show/'.$r['id'].'-'.$r['link']),
                            'title' => htmlspecialchars($r['title']),
                            'text' => htmlspecialchars(map_str(preg_replace('/\s+/', ' ', $text), 120)),
                            'project' => htmlspecialchars($r['project']),
                            'dbname' => htmlspecialchars($r['dbname']),
                            'logourl' => $this->logoUrl($r['dbname'], $r['logo']),
                            'author' => htmlspecialchars((string)$r['nickname']),
                            'date' => i18nDate(mb_substr($r['datetime'], 0, 10), $this->lang));
        }

        return $list;
    }


    /**
     * Top contributors
     *
     * The authors of the most commits on public projects in the last days.
     */
    private function topContributors($days, $limit)
    {
        $since = date('Y-m-d H:i:s', time() - 86400 * $days);
        $rows = $this->ct_db->select('',
                    'FROM `projects_commits` c JOIN `projects` p ON p.`id` = c.`projectid` '.
                    "WHERE p.`is_private` = 0 AND p.`is_valid` = 1 AND c.`datetime` >= '".$since."'",
                    'c.`author`, COUNT(*) AS n, COUNT(DISTINCT c.`projectid`) AS projects',
                    'GROUP BY c.`author` ORDER BY n DESC LIMIT '.(int)$limit);

        $list = array();
        $max = 1;
        foreach ((array)$rows as $r)
        {
            $name = trim(preg_replace('/<[^>]*>/', '', (string)$r['author']));
            $max = max($max, (int)$r['n']);
            $list[] = array('name' => htmlspecialchars($name !== '' ? $name : '?'),
                            'initial' => htmlspecialchars(mb_strtoupper(mb_substr($name !== '' ? $name : '?', 0, 1))),
                            'commits' => (int)$r['n'],
                            'projects' => (int)$r['projects']);
        }
        foreach ($list as &$item)
            $item['share'] = round($item['commits'] / $max * 100);

        return $list;
    }


    /**
     * The address of the logo of a project
     */
    private function logoUrl($dbname, $logo)
    {
        $dbname = htmlspecialchars($dbname);
        $logo = htmlspecialchars((string)$logo);
        if ($logo == '!none!' || $logo === '')
            return 'public/images/icons/project-logo_128.png';
        if (file_exists(CT_BASEDIR.'/public/upload/projects/'.$dbname.'/'.$logo))
            return 'project/'.$dbname.'/upload/'.$logo;
        return $logo;
    }

    function showAPI()
    {
        $xml = new DOMDocument('1.0', 'utf-8');
        $openforge = $xml->createElement('openforge');
        $xml->appendChild($openforge);

        // Get page data
        $page_data = $this::gatherContent();

        // Append the forge info
        $version = file_get_contents(CT_BASEDIR.'/VERSION');
        $forge = $openforge->appendChild($xml->createElement('forge'));
        $forge->appendChild($xml->createElement('name', 'CodingTeam'));
        $forge->appendChild($xml->createElement('url', CT_BASEURL));
        $forge->appendChild($xml->createElement('version', $version));
        $forge->appendChild($xml->createElement('apiversion', '0.1'));

        // Welcome message
        if (is_array($page_data['static']))
        {
            $welcome = $openforge->appendChild($xml->createElement('welcome'));
            $welcome->appendChild($xml->createElement('title', $page_data['static']['title']));
            $welcome->appendChild($xml->createElement('message', $page_data['static']['content']));
        }

        // Forge statistics
        $statistics = $openforge->appendChild($xml->createElement('statistics'));
        $statistics->appendChild($xml->createElement('projects', $page_data['stats_projects']));
        $statistics->appendChild($xml->createElement('users', $page_data['stats_users']));
        $statistics->appendChild($xml->createElement('tasks', $page_data['stats_bugs']));
        $statistics->appendChild($xml->createElement('commits', $page_data['stats_ci']));
        $statistics->appendChild($xml->createElement('conversations', $page_data['stats_forum']));
        $statistics->appendChild($xml->createElement('documentations', $page_data['stats_doc']));

        // Projects browsing
        $projects = $openforge->appendChild($xml->createElement('projects'));
        foreach ($page_data['projects'] as $project)
        {
            $project_xml = $projects->appendChild($xml->createElement('project'));
            $project_xml->appendChild($xml->createElement('name', $project['name']));
            $project_xml->appendChild($xml->createElement('creation_date', $project['date']));
            $project_xml->appendChild($xml->createElement('downloads_total', $project['downloads']));
            $project_xml->appendChild($xml->createElement('image', CT_BASEURL.$project['logourl']));
            $project_xml->appendChild($xml->createElement('URL', CT_BASEURL.'project/'.$project['dbname']));
            $project_xml->appendChild($xml->createElement('description_text', $project['text']));
            $project_categories = $project_xml->appendChild($xml->createElement('categories'));
            foreach ($project['categories'] as $category)
            {
                $category_xml = $project_categories->appendChild($xml->createElement('category'));
                $category_xml->appendChild($xml->createElement('URL', CT_BASEURL.$category['URL']));
                $category_xml->appendChild($xml->createElement('code', $category['code']));
                $category_xml->appendChild($xml->createElement('name', $category['name']));
            }
        }






        // Show XML error
        $xml->formatOutput = TRUE;
        echo $xml->saveXML();
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'default.tpl';

        $page_data = $this::gatherContent();

        foreach ($page_data as $key => $value)
            $construct[$key] = $value;

        // The rest only serves the page, not the API
        $cfg = getClass('config', $this->ct_db);
        $construct['forge_title'] = htmlspecialchars($cfg->get('global', 'title'));
        $construct['is_logged'] = $this->ct_session->isLogged();
        $construct['allow_adding'] = ($cfg->get('projects', 'allow-adding') !== 'false');
        $construct['allow_registration'] = ($cfg->get('users', 'allow-registration') !== 'false');
        $construct['is_home'] = ($this->listby == 'all');
        $construct['listby'] = $this->listby;
        $construct['home_categories'] = $this->topCategories();
        $construct['home_tags'] = $this->topTags(18);
        $construct['home_news'] = $this->latestNews(4);
        $construct['home_contributors'] = $this->topContributors(90, 5);



        return $construct;
    }
}
?>
