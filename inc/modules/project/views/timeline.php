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
           $project_timeline,
           $project_versions,
           $tdate,
           $tdays,
           $tfeeds,
           $timeline,
           $tlink,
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
                              $this->error, $this->features, 'timeline');

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_versions = getClass('project.versions', $this->ct_db);
        $this->project_timeline = getClass('project.timeline', $this->ct_db);

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        $this->metatags = array('title'      => i18n('Timeline - %(name)s', array('name' => $this->name)),
                                'feed'       => 'project/'.$this->dbname.'/timeline',
                                'javascript' => 'public/dashboard.js');

        // Timeline options
        if (isset($_GET['date']))
        {
            $exp = explode('-', $_GET['date']);
            foreach ($exp as $it)
                if (!is_numeric($it))
                    exit('Error.');

            $this->tdate = $_GET['date'];
        }
        else
            $this->tdate = date('Y-m-d');

        if (isset($_GET['days']))
        {
            if (!is_numeric($_GET['days']))
                exit('Error.');

            $this->tdays = (int)$_GET['days'];
        }
        else
            $this->tdays = 30;

        $feed = array('download', 'bugs', 'bugs-updates', 'news', 'doc',
                      'code', 'forum', 'forum-answers', 'i18n');
        $this->tfeeds = array();
        $f = array();

        $i = 0;
        foreach ($feed as $item)
            if (isset($_GET[$item]) && $_GET[$item])
            {
                $this->tfeeds[$item] = TRUE;
                array_push($f, $item);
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
            $f = array('download', 'bugs', 'bugs-updates', 'news', 'doc',
                       'code', 'i18n', 'forum', 'forum-answers');
        }

        // Get a timeline
        $this->timeline = $this->project_timeline->getTimeline($this->id, $f,
                                                               $this->tdate,
                                                               $this->tdays);

        // Timeline link
        $more = '';
        foreach ($this->tfeeds as $key => $value)
            if ($value)
                $more .= '&amp;'.$key.'=1';
            else
                $more .= '&amp;'.$key.'=0';

        $this->tlink = '/?days='.htmlspecialchars($this->tdays).$more;
    }

    function showFeed()
    {
        $feed_array['title'] = i18n('%(name)s Timeline', array('name' => $this->name));
        $feed_array['link'] = CT_BASEURL.'project/'.$this->dbname.'/timeline';
        $feed_array['description'] = i18n('Latest events for %(name)s.', array('name' => $this->name));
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
                          array('title' => htmlspecialchars($item['title']),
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
        $construct['__tpl__'] = 'timeline.tpl';

        $construct['tdate'] = htmlspecialchars($this->tdate);
        $construct['tdays'] = htmlspecialchars($this->tdays);
        $construct['tfeeds'] = $this->tfeeds;
        $construct['tdbname'] = $this->dbname;
        $construct['tdate_label'] = i18nDay($this->tdate, $this->lang);
        $construct['ttoday'] = ($this->tdate == date('Y-m-d'));
        $construct['tdefault'] = ($construct['ttoday'] && $this->tdays == 30 && !in_array(FALSE, $this->tfeeds, TRUE));
        $construct['feed_rss'] = 'rss/project/'.$this->dbname.'/timeline'.$this->tlink;
        $construct['feed_atom'] = 'atom/project/'.$this->dbname.'/timeline'.$this->tlink;

        // The kinds of events, as on the dashboard
        $construct['filters'] = array();
        foreach (array('bugs'          => array(i18n('Bugs'), 'fas fa-bug', 'bugs'),
                       'bugs-updates'  => array(i18n('Bugs updates'), 'fas fa-history', 'bugs'),
                       'code'          => array(i18n('Code'), 'fas fa-code', 'browse'),
                       'download'      => array(i18n('Download'), 'fas fa-download', 'download'),
                       'news'          => array(i18n('News'), 'fas fa-newspaper', 'news'),
                       'doc'           => array(i18n('Documentation'), 'fas fa-book', 'doc'),
                       'forum'         => array(i18n('Forum'), 'fas fa-comments', 'forum'),
                       'forum-answers' => array(i18n('Forum answers'), 'fas fa-reply', 'forum'),
                       'i18n'          => array(i18n('Internationalization'), 'fas fa-globe-africa', 'i18n')) as $key => $f)
            $construct['filters'][] = array('key' => $key, 'label' => $f[0], 'icon' => $f[1], 'kind' => $f[2],
                                            'checked' => $this->tfeeds[$key]);

        // Feed
        $construct['feed'] = i18n('Feed subscription: %(rss)s or %(atom)s.',
         array('rss' => '<a href="rss/project/'.$this->dbname.'/timeline'.$this->tlink.'">'.
                        i18n('RSS').'</a>',
               'atom' => '<a href="atom/project/'.$this->dbname.'/timeline'.$this->tlink.'">'.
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
        foreach ($this->timeline as $date)
        {
            $items = array(i18nDay($date[0], $this->lang), array());

            $date_entries = $this->timeline[$date[0]];
            krsort($date_entries[1], SORT_NUMERIC);

            foreach ($date_entries[1] as $timestamp_entries)
            {
                foreach ($timestamp_entries as $item)
                {
                    if ($user = getUser($item['author'], $this->ct_db, 'nickname'))
                    {
                        $_usr = $user->getId();
                        $nick = '<a href="users/show/'.htmlspecialchars($user->getNickname()).'">'.htmlspecialchars($user->getNickname()).'</a>';
                    }
                    else
                    {
                        $_usr = $item['author'];
                        $nick = '<em>'.htmlspecialchars($item['author']).'</em>';
                    }

                    $title = '<a href="'.htmlspecialchars($item['link']).'" class="text_important">'.htmlspecialchars($item['title']).'</a>';
                    $type = '<a href="project/'.$this->dbname.'/'.$item['type'].'">'.$types[$item['type']].'</a>';
                    $text = htmlspecialchars($item['text']);

                    array_push($items[1],
                               array('nick'   => $nick,
                                     'time'   => $item['time'],
                                     'title'  => $title,
                                     'type'   => $type,
                                     '_type'  => $item['type'],
                                     'text'   => $text,
                                     'ai'     => $item['ai'] ?? '',
                                     'author' => show_user_infos($_usr, $this->ct_db, $this->lang, 'simple'),
                                     'idate'  => i18nDate($date[0].' '.$item['time'], $this->lang, TRUE)));
                }
            }

            array_push($construct['timeline'], $items);
        }

        return $construct;
    }
}
?>