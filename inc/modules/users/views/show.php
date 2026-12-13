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
           $nickname;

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

        // Security
        $this->nickname = $this->ct_db->cleanentry($this->page[3], TRUE);

        // Meta tags
        $this->metatags = array('title' => htmlspecialchars($this->nickname));
    }

    function showAPI()
    {
        $classadm = getClass('project.admins', $this->ct_db);
        $classprj = getClass('projects.projects', $this->ct_db);
        $user_obj = getUser($this->nickname, $this->ct_db, 'nickname');

        // Create the OpenForge document
        Header("Content-Type: application/xml; charset=utf-8");
        $xml = new DOMDocument('1.0', 'utf-8');
        $openforge = $xml->createElement('openforge');
        $xml->appendChild($openforge);

        // Append the forge info
        $version = file_get_contents(CT_BASEDIR.'/VERSION');
        $forge = $openforge->appendChild($xml->createElement('forge'));
        $forge->appendChild($xml->createElement('name', 'CodingTeam'));
        $forge->appendChild($xml->createElement('url', CT_BASEURL));
        $forge->appendChild($xml->createElement('version', $version));
        $forge->appendChild($xml->createElement('apiversion', '0.1'));

        // Append the results sended by the module
        $user = $xml->createElement('user');

        $user->appendChild($xml->createElement('nickname',
                                               $user_obj->getNickname()));
        $user->appendChild($xml->createElement('firstname',
                                               $user_obj->getName()));
        $user->appendChild($xml->createElement('lastname',
                                               $user_obj->getSurname()));

        $user->appendChild($xml->createElement('date',
                                               convertDate($user_obj->getDate(),
                                               'datetime', 'rfc')));

        $projects = $xml->createElement('projects');
        foreach (array('projects', 'projects_admins') as $type)
        {
            $projects_ = $classadm->getAdmins($user_obj->getId(), 'user', $type);

            foreach ($projects_ as $prj)
                if (isset($prj['dbname']) &&
                          $prj['is_valid'] &&
                         !$prj['is_private'])
                    $projects->appendChild($xml->createElement('project',
                                                               $prj['dbname']));
        }
        $user->appendChild($projects);

        $openforge->appendChild($user);

        // Show the result
        $xml->formatOutput = TRUE;
        echo $xml->saveXML();
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    /**
     * The projects whose contributions can be shown: valid ones, public or
     * seen by the member themself
     */
    private function visibleProjects($userid)
    {
        $list = array();
        foreach ($this->ct_db->select('projects', array('is_valid' => 1), 'id, name, dbname, is_private') as $p)
            if (!$p['is_private'] || (isset($_SESSION['id']) && $_SESSION['id'] == $userid))
                $list[(int)$p['id']] = array('name'   => htmlspecialchars($p['name']),
                                             'dbname' => htmlspecialchars($p['dbname']));

        return $list;
    }


    /**
     * Every contribution of a member to the visible projects: the type, the
     * project, the date, a title and a link
     */
    private function contributions($user, $projects)
    {
        $uid = (int)$user->getId();
        $items = array();
        $add = function ($type, $projectid, $datetime, $title, $url, $ai='') use (&$items, $projects) {
            if (!isset($projects[(int)$projectid]))
                return;
            $p = $projects[(int)$projectid];
            $items[] = array('type'     => $type,
                             'project'  => $p,
                             'datetime' => $datetime,
                             'title'    => $title,
                             'ai'       => $ai,
                             'url'      => 'project/'.$p['dbname'].'/'.$url);
        };

        foreach ($this->ct_db->select('projects_bugs', array('registered_id' => $uid),
                                      'id_projectunique, projectid, name, datetime') as $r)
            $add('ticket', $r['projectid'], $r['datetime'], $r['name'], 'bugs/show/'.$r['id_projectunique']);

        foreach ($this->ct_db->select('', '',
                     'a.id, a.datetime, b.projectid, b.name, b.id_projectunique FROM projects_bugs_answers AS a JOIN projects_bugs AS b ON b.id = a.bugid WHERE a.registered_id = '.$uid) as $r)
            $add('comment', $r['projectid'], $r['datetime'], $r['name'], 'bugs/show/'.$r['id_projectunique']);

        foreach ($this->ct_db->select('projects_forum', array('registered_id' => $uid),
                                      'id, projectid, title, datetime') as $r)
            $add('topic', $r['projectid'], $r['datetime'], $r['title'], 'forum/show/'.$r['id']);

        foreach ($this->ct_db->select('', '',
                     'a.id, a.datetime, b.id AS postid, b.projectid, b.title FROM projects_forum_answers AS a JOIN projects_forum AS b ON b.id = a.postid WHERE a.registered_id = '.$uid) as $r)
            $add('reply', $r['projectid'], $r['datetime'], $r['title'], 'forum/show/'.$r['postid'].'#answer'.$r['id']);

        foreach ($this->ct_db->select('projects_doc', array('registered_id' => $uid),
                                      'projectid, link, log, datetime') as $r)
            $add('doc', $r['projectid'], $r['datetime'],
                 ucfirst(mb_strtolower(preg_replace('/(?<=[a-z0-9])(?=[A-Z])/', ' ', $r['link']))),
                 'doc/'.rawurlencode($r['link']));

        foreach ($this->ct_db->select('projects_news', array('authorid' => $uid),
                                      'id, projectid, link, title, datetime') as $r)
            $add('news', $r['projectid'], $r['datetime'], $r['title'], 'news/show/'.$r['id'].'-'.rawurlencode($r['link']));

        // Commits are signed with a name and an email, not an account
        $who = array(array('<'.$user->getEmail().'>', 'LIKE'), $user->getNickname());
        $fullname = trim($user->getName().' '.$user->getSurname());
        if ($fullname !== '')
        {
            $who[] = $fullname;
            $who[] = array($fullname.' <', 'LIKE');
        }
        foreach ($this->ct_db->select('projects_commits', array('author' => $who),
                                      'projectid, prev_rev, new_rev, log, datetime') as $r)
        {
            $log = trim(strtok((string)$r['log'], "\n"));
            $rev = (strlen($r['new_rev']) == 40) ? mb_substr($r['new_rev'], 0, 7) : 'r'.$r['new_rev'];
            $add('commit', $r['projectid'], $r['datetime'], ($log !== '') ? $log : $rev,
                 'browse/diff/'.rawurlencode($r['prev_rev']).'/'.rawurlencode($r['new_rev']),
                 commitAIBadge($r['log'], TRUE));
        }

        usort($items, function ($a, $b) {
            return strcmp($b['datetime'], $a['datetime']);
        });

        return $items;
    }


    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'show.tpl';

        require_once(CT_BASEDIR.'/inc/data/categories.php');
        $user = getUser($this->nickname, $this->ct_db, 'nickname');
        if (!$user)
            $this->error->displayError(i18n('User not found.'), 0, '404 Not Found');

        $uid = (int)$user->getId();
        $me = $_SESSION['id'] ?? 0;
        $is_fr = (mb_substr($this->lang, 0, 2) == 'fr');

        $construct['ui_lang'] = $this->lang;
        $construct['nick'] = htmlspecialchars($user->getNickname());
        $construct['level'] = $user->getLevel();
        $construct['name'] = trim(htmlspecialchars($user->getName()).' '.htmlspecialchars($user->getSurname()));
        $construct['avatar'] = user_avatar_url($user, $this->ct_db);
        $construct['is_me'] = ($me && $me == $uid);
        $construct['is_logged'] = $this->ct_session->isLogged();
        $construct['can_edit'] = ($construct['is_me'] ||
                                  ($me && is_level($me, 'administrator', $this->ct_db)));
        $construct['since'] = i18nDay($user->getDate(), $this->lang);
        $construct['since_rel'] = i18nDate($user->getDate(), $this->lang, TRUE);

        // Ways to get in touch
        $website = trim((string)$user->getUrl());
        $construct['website'] = (preg_match('#^https?://#i', $website)) ? htmlspecialchars($website) : '';
        $construct['website_label'] = htmlspecialchars(preg_replace('#^https?://(www\.)?|/$#i', '', $website));
        $jid = trim((string)$user->getJid());
        $construct['jid'] = ($jid !== '') ? cryptmail($jid) : '';
        $email = trim((string)$user->getEmail());
        $construct['email'] = ($email !== '' && $construct['is_logged']) ? cryptmail($email) : '';
        $construct['can_message'] = ($construct['is_logged'] && !$construct['is_me'] &&
                                     !in_array($construct['level'], array('banned', 'deleted')));

        if ($construct['level'] == 'deleted')
            return $construct;

        // Projects
        $classadm = getClass('project.admins', $this->ct_db);
        $classprj = getClass('projects.projects', $this->ct_db);
        $working = array('projectleader'   => i18n('Project leader'),
                         'graphicdesigner' => i18n('Graphic designer'),
                         'developer'       => i18n('Developer'),
                         'translater'      => i18n('Translater'),
                         'packager'        => i18n('Packager'),
                         'contributer'     => i18n('Contributer'));

        $construct['projects'] = array();
        $seen = array();
        foreach (array('projects', 'projects_admins') as $type)
            foreach ($classadm->getAdmins($uid, 'user', $type) as $project)
            {
                $id = (int)($project['projectid'] ?? $project['id']);
                if (isset($seen[$id]) || !$classprj->load($id))
                    continue;
                $seen[$id] = TRUE;

                if ($classprj->getValidity() && (!$classprj->getPrivacy() || $construct['is_me']))
                {
                    $role = $classadm->getRole($id, $uid);
                    $dbname = htmlspecialchars($classprj->getDbname());
                    $logo = htmlspecialchars($classprj->getLogo());
                    $file = 'public/upload/projects/'.$dbname.'/'.$logo;

                    if ($logo == '!none!' || $logo === '')
                        $logourl = 'public/images/icons/project-logo_128.png';
                    elseif (file_exists(CT_BASEDIR.'/'.$file))
                        $logourl = 'project/'.$dbname.'/upload/'.$logo;
                    else
                        $logourl = $logo;

                    $cats = array();
                    $catarray = explode('-', (string)$classprj->getCategory());
                    foreach ($catarray as $j => $c)
                    {
                        $cat = ($j == 0) ? $c : $catarray[0].'-'.$c;
                        if (isset($categories[$cat]))
                            $cats[] = array('url' => 'projects/browse/category/'.$cat, 'name' => $categories[$cat]);
                    }

                    $construct['projects'][] = array('name'      => htmlspecialchars($classprj->getName()),
                                                     'dbname'    => $dbname,
                                                     'role'      => $working[$role ?: 'projectleader'],
                                                     'is_leader' => (!$role || $role == 'projectleader'),
                                                     'text'      => htmlspecialchars($classprj->getOneline()),
                                                     'logourl'   => $logourl,
                                                     'private'   => (bool)$classprj->getPrivacy(),
                                                     'downloads' => (int)$classprj->getDownloads(),
                                                     'category'  => end($cats));
                }
                $classprj->unload();
            }
        usort($construct['projects'], function ($a, $b) {
            return ($b['is_leader'] <=> $a['is_leader']) ?: strcasecmp($a['name'], $b['name']);
        });

        // Teams
        $construct['teams'] = array();
        foreach ($this->ct_db->select('', '',
                     't.name, t.dbname, t.logo, t.rule, t.leader_id FROM teams AS t LEFT JOIN teams_members AS m ON m.team_id = t.id AND m.user_id = '.$uid.' WHERE (m.user_id IS NOT NULL OR t.leader_id = '.$uid.') AND t.rule != "private" GROUP BY t.id',
                     'ORDER BY t.name') as $t)
        {
            $dbname = htmlspecialchars($t['dbname']);
            $logo = htmlspecialchars($t['logo']);
            if ($logo == '!none!' || $logo === '')
                $logourl = 'public/images/icons/teams_128.png';
            elseif (is_file(CT_BASEDIR.'/public/upload/teams/'.$dbname.'/'.$logo))
                $logourl = 'public/upload/teams/'.$dbname.'/'.$logo;
            else
                $logourl = $logo;
            $construct['teams'][] = array('name'    => htmlspecialchars($t['name']),
                                          'url'     => 'teams/show/'.$dbname,
                                          'logourl' => $logourl,
                                          'leader'  => ($t['leader_id'] == $uid));
        }

        // Contributions
        $items = $this->contributions($user, $this->visibleProjects($uid));
        $types = array('commit'  => array(i18n('Commits'), 'fas fa-code-branch'),
                       'ticket'  => array(i18n('Tickets'), 'fas fa-bug'),
                       'comment' => array(i18n('Ticket comments'), 'far fa-comment'),
                       'topic'   => array(i18n('Forum topics'), 'fas fa-comments'),
                       'reply'   => array(i18n('Forum replies'), 'fas fa-reply'),
                       'doc'     => array(i18n('Documentation edits'), 'fas fa-book'),
                       'news'    => array(i18n('News'), 'far fa-newspaper'));
        $verbs = array('commit'  => i18n('Committed in %(project)s'),
                       'ticket'  => i18n('Opened a ticket in %(project)s'),
                       'comment' => i18n('Commented a ticket in %(project)s'),
                       'topic'   => i18n('Started a topic in %(project)s'),
                       'reply'   => i18n('Replied in %(project)s'),
                       'doc'     => i18n('Edited the documentation of %(project)s'),
                       'news'    => i18n('Published a news in %(project)s'));

        $counts = array_fill_keys(array_keys($types), 0);
        $per_project = array();
        foreach ($items as $it)
        {
            $counts[$it['type']]++;
            $per_project[$it['project']['dbname']] = ($per_project[$it['project']['dbname']] ?? 0) + 1;
        }
        $construct['stats'] = array();
        foreach ($types as $key => $t)
            if ($counts[$key] > 0)
                $construct['stats'][] = array('key' => $key, 'label' => $t[0], 'icon' => $t[1], 'nb' => $counts[$key]);
        $construct['total'] = count($items);
        foreach ($construct['projects'] as &$p)
            $p['contributions'] = $per_project[$p['dbname']] ?? 0;
        unset($p);

        // Projects the member contributed to without being in their team
        $members_of = array();
        foreach ($construct['projects'] as $p)
            $members_of[$p['dbname']] = TRUE;
        $names = array();
        foreach ($items as $it)
            $names[$it['project']['dbname']] = $it['project']['name'];
        arsort($per_project);
        $construct['also'] = array();
        foreach ($per_project as $dbname => $nb)
            if (!isset($members_of[$dbname]))
            {
                $logo = $this->ct_db->select('projects', array('dbname' => $dbname), 'logo');
                $logo = htmlspecialchars($logo[0]['logo'] ?? '!none!');
                if ($logo == '!none!' || $logo === '')
                    $logourl = 'public/images/icons/project-logo_128.png';
                elseif (file_exists(CT_BASEDIR.'/public/upload/projects/'.$dbname.'/'.$logo))
                    $logourl = 'project/'.$dbname.'/upload/'.$logo;
                else
                    $logourl = $logo;
                $construct['also'][] = array('dbname' => $dbname, 'name' => $names[$dbname],
                                             'nb' => $nb, 'logourl' => $logourl);
            }

        // A calendar of the last 53 weeks, a column a week from Monday
        $days = array();
        $start = new DateTime('monday this week');
        $start->modify('-52 weeks');
        $first = $start->format('Y-m-d');
        foreach ($items as $it)
        {
            $d = mb_substr($it['datetime'], 0, 10);
            if ($d >= $first)
                $days[$d] = ($days[$d] ?? 0) + 1;
        }
        $max = max(array_merge(array(0), array_values($days)));
        $year_total = array_sum($days);
        $months = array(1 => 'January', 'February', 'March', 'April', 'May', 'June', 'July',
                        'August', 'September', 'October', 'November', 'December');
        $weeks = array();
        $month_labels = array();
        $today = date('Y-m-d');
        $cursor = clone $start;
        for ($w = 0; $w < 53; $w++)
        {
            $col = array();
            for ($d = 0; $d < 7; $d++)
            {
                $key = $cursor->format('Y-m-d');
                if ($key > $today)
                    $col[] = NULL;
                else
                {
                    $nb = $days[$key] ?? 0;
                    $level = ($nb == 0) ? 0 : (($max <= 4) ? min(4, $nb) : (int)ceil(4 * $nb / $max));
                    $col[] = array('level' => $level,
                                   'title' => i18n('%(nb)d contributions on %(date)s',
                                                   array('nb' => $nb, 'date' => i18nDay($key, $this->lang))));
                }
                if ($cursor->format('j') == 1 || ($w == 0 && $d == 0))
                {
                    $m = i18n($months[(int)$cursor->format('n')]);
                    $m = $is_fr ? mb_strtolower($m) : $m;
                    $month_labels[$w] = (mb_strlen($m) > 4) ? mb_substr($m, 0, 3).'.' : $m;
                }
                $cursor->modify('+1 day');
            }
            $weeks[] = $col;
        }
        // No label squeezed against the next one
        if (isset($month_labels[0]) && isset($month_labels[1]))
            unset($month_labels[0]);
        foreach (array_keys($month_labels) as $w)
            if ($w > 0 && isset($month_labels[$w - 1]))
                unset($month_labels[$w - 1]);
        $construct['weeks'] = $weeks;
        $construct['month_labels'] = $month_labels;
        $construct['year_total'] = $year_total;
        $construct['day_names'] = array(i18n('Mon'), i18n('Wed'), i18n('Fri'));

        // The latest contributions
        $construct['recent'] = array();
        foreach (array_slice($items, 0, 12) as $it)
            $construct['recent'][] = array('icon'  => $types[$it['type']][1],
                                           'type'  => $it['type'],
                                           'what'  => str_replace('%(project)s', '<a href="project/'.$it['project']['dbname'].'">'.$it['project']['name'].'</a>', $verbs[$it['type']]),
                                           'title' => htmlspecialchars($it['title']),
                                           'ai'    => $it['ai'],
                                           'url'   => $it['url'],
                                           'date'  => i18nDate($it['datetime'], $this->lang, TRUE),
                                           'full'  => i18nDate($it['datetime'], $this->lang));
        $construct['last_active'] = (count($items) > 0) ? i18nDate($items[0]['datetime'], $this->lang, TRUE) : '';

        return $construct;
    }
}
?>
