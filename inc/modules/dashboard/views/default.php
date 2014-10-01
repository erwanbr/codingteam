<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2012 Erwan Briand <erwan@codingteam.net>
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
        $this->metatags = array('title' => i18n('Dashboard'));

        // Timeline
        $this->project_timeline = getClass('project.timeline', $this->ct_db);

        $this->tdate = date('Y-m-d');
        $this->tdays = 30;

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

        $this->tlink = '/?vars=yes'.$more.$finallink;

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

        $construct['nick'] = htmlspecialchars($this->cuser->getNickname());

        $this->config = getClass('config', $this->ct_db);
        $overall = $this->config->get('projects', 'overall-popularity');

        $construct['own_projects'] = array();
        $construct['contrib_projects'] = array();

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
                    $prj = array();

                    if ($this->classprj->getValidity())
                    {
                        $prj['name'] = htmlspecialchars($this->classprj->getName());
                        $prj['lname'] = map_str(htmlspecialchars($this->classprj->getName()), 25);
                        $prj['dbname'] = htmlspecialchars($this->classprj->getDbname());
                        $logo = htmlspecialchars($this->classprj->getLogo());
                        $prj['downloads'] = $this->classprj->getDownloads();
                        $pop = $this->classprj->getPopularity();
                        $prj['popularity'] = (($overall > 0) ?
                               number_format(($pop / $overall * 100), 2) : 0 );

                        $file = 'public/upload/projects/'.$prj['dbname'].'/'.$logo;
                        if ($logo == '!none!')
                            $prj['logourl'] = 'public/images/icons'.
                                 '/mimetypes/application-x-executable_big.png';
                        elseif (file_exists(CT_BASEDIR.'/'.$file))
                            $prj['logourl'] = 'project/'.$prj['dbname'].
                                              '/upload/'.$logo;
                        else
                            $prj['logourl'] = $logo;

                            if ($type == 'projects')
                                $arr = 'own_projects';
                            else
                                $arr = 'contrib_projects';

                            array_push($construct[$arr], $prj);
                    }
                    $this->classprj->unload();
                }
        }
        function dashboard_prjcmp($a, $b)
        {
            if (strtoupper($a['name']) == strtoupper($b['name']))
                return 0;

            return (strtoupper($a['name']) < strtoupper($b['name'])) ? -1 : 1;
        }
        uasort($construct['own_projects'], 'dashboard_prjcmp');
        uasort($construct['contrib_projects'], 'dashboard_prjcmp');

        $construct['timeline'] = array();
        $construct['tfeeds'] = $this->tfeeds;

        // Teams
        $construct['teams'] = array();
        $teams = getClass('team.team', $this->ct_db);
        $teams_array = $teams->getInvolvedTeam($this->cuser->getId());

        foreach ($teams_array as $team)
        {
            $t = array('name'   => htmlspecialchars($team['name']),
                       'dbname' => htmlspecialchars($team['dbname']));

            array_push($construct['teams'], $t);
        }

        // Feed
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
            $items = array(i18nDate($date[0], $this->lang), array());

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
                                     'prj_dbname' => $item['prj_dbname'],
                                     'prj_name'   => $item['prj_name'],
                                     'prj_logo'   => $item['prj_logo'],
                                     'author'     => show_user_infos($_usr, $this->ct_db, $this->lang, 'simple'),
                                     'idate'      => i18nDate($date[0].' '.$item['time'], $this->lang, TRUE)));
                }
            }

            array_push($construct['timeline'], $items);
        }

        return $construct;
    }
}
?>