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
    public $classadm,
           $classprj,
           $config,
           $ct_db,
           $ct_session,
           $cuser,
           $f,
           $project_timeline,
           $tdate,
           $tdays,
           $tfeeds,
           $timeline,
           $tlink;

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

        // Security
        if (isset($_GET['hashkey']))
        {
            $split = explode('-', $_GET['hashkey']);
            if (count($split) != 2 || !is_numeric($split[0]))
                exit('Error.');

            $this->cuser = getUser((int)$split[0], $this->ct_db);
            if (!$this->cuser)
                exit('Error.');

            $user_keyid = md5($this->cuser->getKeyid());
            if ($user_keyid != $split[1])
                exit('Error.');
        }
        elseif (!$this->ct_session->isLogged())
            $this->error->displayError(i18n('Please log-in…'), 0);

        // Create user
        if (!isset($this->cuser))
            $this->cuser = getUser($_SESSION['id'], $this->ct_db);

        $finallink = '&amp;hashkey='.$this->cuser->getId().'-'.
                                     md5($this->cuser->getKeyid());

        // Meta tags
        $this->metatags = array('title' => i18n('Dashboard'),
                                'javascript' => 'public/dashboard.js');

        // Timeline
        $this->project_timeline = getClass('project.timeline', $this->ct_db);

        // The period: the last 30 days unless another one is asked
        $this->tdate = date('Y-m-d');
        if (isset($_GET['date']) && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', (string)$_GET['date'], $d) &&
            checkdate((int)$d[2], (int)$d[3], (int)$d[1]) && $_GET['date'] < $this->tdate)
            $this->tdate = $_GET['date'];
        $this->tdays = 30;
        if (isset($_GET['days']) && ctype_digit((string)$_GET['days']) && (int)$_GET['days'] >= 1)
            $this->tdays = min(3650, (int)$_GET['days']);

        $feed = array('download', 'bugs', 'bugs-updates', 'news', 'doc',
                      'code', 'forum', 'forum-answers', 'i18n');
        $this->tfeeds = array();
        $this->f = array();

        $i = 0;
        foreach ($feed as $item)
            if (isset($_GET[$item]) && $_GET[$item])
            {
                $this->tfeeds[$item] = TRUE;
                array_push($this->f, $item);
                $i ++;
            }
            else
                $this->tfeeds[$item] = FALSE;

        if ($i == 0)
        {
            $this->tfeeds = array('download'      => TRUE,
                                  'bugs'          => TRUE,
                                  'bugs-updates'  => TRUE,
                                  'news'          => TRUE,
                                  'doc'           => TRUE,
                                  'code'          => TRUE,
                                  'forum'         => TRUE,
                                  'forum-answers' => TRUE,
                                  'i18n'          => TRUE);
            $this->f = array('download', 'bugs', 'bugs-updates', 'news', 'doc',
                             'code', 'forum', 'forum-answers', 'i18n');
        }

        $more = '';
        foreach ($this->tfeeds as $key => $value)
            if ($value)
                $more .= '&amp;'.$key.'=1';
            else
                $more .= '&amp;'.$key.'=0';

        $this->tlink = '/?vars=yes&amp;days='.$this->tdays.$more.$finallink;

        // Get the global timeline
        $this->classadm = getClass('project.admins', $this->ct_db);
        $this->classprj = getClass('projects.projects', $this->ct_db);

        $prjids = array();
        foreach (array('projects', 'projects_admins') as $type)
        {
            $projects = $this->classadm->getAdmins($this->cuser->getId(), 'user', $type);

            if (count($projects) > 0)
                foreach ($projects as $project)
                {
                    if (isset($project['projectid']))
                        $id = $project['projectid'];
                    else
                        $id = $project['id'];

                    $this->classprj->load($id);

                    if ($this->classprj->getValidity())
                        array_push($prjids, $this->classprj->getId());

                    $this->classprj->unload();
                }
        }
        // A project the user leads may also list them as an administrator
        $prjids = array_values(array_unique($prjids));

        $this->timeline = $this->project_timeline->getTimeline($prjids,
                                                               $this->f,
                                                               $this->tdate,
                                                               $this->tdays);
    }

    function showFeed()
    {
        $nick = htmlspecialchars($this->cuser->getNickname());

        $feed_array['title'] = i18n("%(nick)s's dashboard", array('nick' => $nick));
        $feed_array['link'] = CT_BASEURL.'users/dashboard';
        $feed_array['description'] = i18n('Latest events for %(nick)s.', array('nick' => $nick));
        $feed_array['threads'] = array();

        krsort($this->timeline);
        foreach ($this->timeline as $date)
        {
            $date_entries = $this->timeline[$date[0]];
            krsort($date_entries[1], SORT_NUMERIC);

            foreach ($date_entries[1] as $timestamp_entries)
            {
                foreach ($timestamp_entries as $item)
                {
                        array_push($feed_array['threads'],
                          array('title' => '['.$item['prj_name'].'] '.htmlspecialchars($item['title']),
                                'pubDate' => $date[0].' '.$item['time'],
                                'guid' => $date[0].' '.$item['time'].'//'.htmlspecialchars($item['link']),
                                'link' => htmlspecialchars($item['link']),
                                'dc:creator' => htmlspecialchars($item['author']),
                                'description' => htmlspecialchars($item['text'])));
                }
            }
        }

        return $feed_array;
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'default.tpl';

        $uid = (int)$this->cuser->getId();
        $construct['nick'] = htmlspecialchars($this->cuser->getNickname());
        $construct['ui_lang'] = $this->lang;

        // The member
        $name = trim(htmlspecialchars((string)$this->cuser->getName()).' '.htmlspecialchars((string)$this->cuser->getSurname()));
        $construct['name'] = ($name !== '') ? $name : $construct['nick'];
        $construct['avatar'] = user_avatar_url($this->cuser, $this->ct_db);
        $construct['unread'] = (int)$this->cuser->getUnread_messages();

        $folder = CT_BASEDIR.'/public/upload/briefcase/'.$construct['nick'];
        $construct['briefcase'] = (is_dir($folder)) ? count(array_filter(scandir($folder), function ($f) use ($folder) {
            return $f[0] != '.' && is_file($folder.'/'.$f);
        })) : 0;

        // Projects: the ones the member leads first
        $working = array('projectleader'   => i18n('Project leader'),
                         'graphicdesigner' => i18n('Graphic designer'),
                         'developer'       => i18n('Developer'),
                         'translater'      => i18n('Translater'),
                         'packager'        => i18n('Packager'),
                         'contributer'     => i18n('Contributer'));

        $construct['projects'] = array();
        $seen = array();
        foreach (array('projects', 'projects_admins') as $type)
            foreach ($this->classadm->getAdmins($uid, 'user', $type) as $project)
            {
                $id = (int)($project['projectid'] ?? $project['id']);
                if (isset($seen[$id]) || !$this->classprj->load($id))
                    continue;
                $seen[$id] = TRUE;

                if ($this->classprj->getValidity())
                {
                    $role = ($type == 'projects') ? 'projectleader' : $this->classadm->getRole($id, $uid);
                    $dbname = htmlspecialchars($this->classprj->getDbname());
                    $logo = htmlspecialchars((string)$this->classprj->getLogo());

                    if ($logo == '!none!' || $logo === '')
                        $logourl = 'public/images/icons/project-logo_128.png';
                    elseif (file_exists(CT_BASEDIR.'/public/upload/projects/'.$dbname.'/'.$logo))
                        $logourl = 'project/'.$dbname.'/upload/'.$logo;
                    else
                        $logourl = $logo;

                    $construct['projects'][] = array('name'      => htmlspecialchars($this->classprj->getName()),
                                                     'dbname'    => $dbname,
                                                     'logourl'   => $logourl,
                                                     'role'      => $working[$role ?: 'projectleader'] ?? $working['contributer'],
                                                     'is_leader' => (!$role || $role == 'projectleader'),
                                                     'private'   => (bool)$this->classprj->getPrivacy());
                }
                $this->classprj->unload();
            }
        usort($construct['projects'], function ($a, $b) {
            return ($b['is_leader'] <=> $a['is_leader']) ?: strcasecmp($a['name'], $b['name']);
        });
        $construct['leading'] = count(array_filter($construct['projects'], function ($p) { return $p['is_leader']; }));

        $construct['timeline'] = array();
        $construct['tfeeds'] = $this->tfeeds;

        // Teams: the ones the member leads, and the ones they belong to
        $construct['teams'] = array();
        foreach ($this->ct_db->select('', '',
                     't.name, t.dbname, t.logo, t.rule, t.leader_id FROM teams AS t LEFT JOIN teams_members AS m ON m.team_id = t.id AND m.user_id = '.$uid.' WHERE (m.user_id IS NOT NULL OR t.leader_id = '.$uid.') GROUP BY t.id',
                     'ORDER BY t.name') as $t)
        {
            $dbname = htmlspecialchars($t['dbname']);
            $logo = htmlspecialchars((string)$t['logo']);
            if ($logo == '!none!' || $logo === '')
                $logourl = 'public/images/icons/teams_128.png';
            elseif (is_file(CT_BASEDIR.'/public/upload/teams/'.$dbname.'/'.$logo))
                $logourl = 'public/upload/teams/'.$dbname.'/'.$logo;
            else
                $logourl = $logo;

            $construct['teams'][] = array('name'    => htmlspecialchars($t['name']),
                                          'dbname'  => $dbname,
                                          'logourl' => $logourl,
                                          'private' => ($t['rule'] == 'private'),
                                          'leader'  => ((int)$t['leader_id'] == $uid));
        }
        usort($construct['teams'], function ($a, $b) {
            return ($b['leader'] <=> $a['leader']) ?: strcasecmp($a['name'], $b['name']);
        });

        // Kinds of events of the timeline
        $construct['filters'] = array();
        foreach (array('bugs'          => array(i18n('Bugs'), 'fas fa-bug', 'bugs'),
                       'bugs-updates'  => array(i18n('Bugs updates'), 'fas fa-history', 'bugs'),
                       'code'          => array(i18n('Code'), 'fas fa-code', 'browse'),
                       'forum'         => array(i18n('Forum'), 'fas fa-comments', 'forum'),
                       'forum-answers' => array(i18n('Forum answers'), 'fas fa-reply', 'forum'),
                       'news'          => array(i18n('News'), 'fas fa-newspaper', 'news'),
                       'download'      => array(i18n('Download'), 'fas fa-download', 'download'),
                       'doc'           => array(i18n('Documentation'), 'fas fa-book', 'doc'),
                       'i18n'          => array(i18n('Internationalization'), 'fas fa-globe-africa', 'i18n')) as $key => $f)
            $construct['filters'][] = array('key'     => $key,
                                            'label'   => $f[0],
                                            'icon'    => $f[1],
                                            'kind'    => $f[2],
                                            'checked' => !empty($this->tfeeds[$key]));
        $construct['all_kinds'] = (count($this->f) == count($construct['filters']));
        $construct['days'] = $this->tdays;
        $construct['tdate'] = $this->tdate;
        $construct['ttoday'] = ($this->tdate == date('Y-m-d'));
        $construct['tdate_label'] = i18nDay($this->tdate, $this->lang);
        $construct['tdefault'] = ($construct['ttoday'] && $this->tdays == 30 && $construct['all_kinds']);

        // Feed
        $construct['feed_rss'] = 'rss/dashboard/default'.$this->tlink;
        $construct['feed_atom'] = 'atom/dashboard/default'.$this->tlink;
        $construct['feed'] = i18n('Feed subscription: %(rss)s or %(atom)s.',
         array('rss' => '<a href="rss/dashboard/default'.$this->tlink.'">'.
                        i18n('RSS').'</a>',
               'atom' => '<a href="atom/dashboard/default'.$this->tlink.'">'.
                         i18n('Atom').'</a>'));

        // Translation
        $types = array('download'      => i18n('download'),
                       'bugs'          => i18n('bugs'),
                       'news'          => i18n('news'),
                       'doc'           => i18n('documentation'),
                       'browse'        => i18n('source code'),
                       'forum'         => i18n('forum'),
                       'i18n'          => i18n('internationalization'));

        // Get a timeline
        $construct['timeline'] = array();
        krsort($this->timeline);
        $first_item = 0;

        foreach ($this->timeline as $date)
        {
            $items = array(i18nDay($date[0], $this->lang), array());

            $date_entries = $this->timeline[$date[0]];
            krsort($date_entries[1], SORT_NUMERIC);

            foreach ($date_entries[1] as $timestamp_entries)
            {
                foreach ($timestamp_entries as $item)
                {
                    if ($first_item == 0)
                    {
                        // Save this item as last seen item of the dashboard
                        $element = $date[0].'/'.md5(implode(':', $item));
                        $this->cuser->setDashboard_lastelement($element);
                        $first_item ++;
                    }

                    if ($user = getUser($item['author'], $this->ct_db, 'nickname'))
                    {
                        $_usr = $user->getId();
                        $nick = '<a href="users/show/'.htmlspecialchars($user->getNickname()).'">'.htmlspecialchars($user->getNickname()).'</a>';
                    }
                    else
                    {
                        $_usr = $item['author'];
                        $nick = '<em>'.map_str(htmlspecialchars($item['author']), 20).'</em>';
                    }

                    $title = '<a href="'.htmlspecialchars($item['link']).'" class="text_important">'.htmlspecialchars($item['title']).'</a>';
                    $type = '<a href="project/'.$item['prj_dbname'].'/'.$item['type'].'">'.$types[$item['type']].'</a>';
                    $text = htmlspecialchars($item['text']);

                    array_push($items[1],
                               array('nick'       => $nick,
                                     'time'       => $item['time'],
                                     'title'      => $title,
                                     'type'       => $type,
                                     '_type'      => $item['type'],
                                     'text'       => $text,
                                     'ai'         => $item['ai'] ?? '',
                                     'prj_dbname' => $item['prj_dbname'],
                                     'prj_name'   => $item['prj_name'],
                                     'prj_logo'   => $item['prj_logo'],
                                     'author'     => show_user_infos($_usr, $this->ct_db, $this->lang, 'simple'),
                                     'idate'      => i18nDate($date[0].' '.$item['time'], $this->lang, TRUE)));
                }
            }

            array_push($construct['timeline'], $items);
        }
        $construct['events'] = array_sum(array_map(function ($day) { return count($day[1]); }, $construct['timeline']));

        return $construct;
    }
}
?>