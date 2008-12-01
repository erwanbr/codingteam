<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2008 CodingTeam (See AUTHORS and THANKS for details)
#
#    This program is free software: you can redistribute it and/or modify
#    it under the terms of the GNU Affero General Public License as
#    published by the Free Software Foundation, version 3 only.
#
#    This program is distributed in the hope that it will be useful,
#    but WITHOUT ANY WARRANTY; without even the implied warranty of
#    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
#    GNU Affero General Public License for more details.
#
#    You should have received a copy of the GNU Affero General Public License
#    along with this program.  If not, see <http://www.gnu.org/licenses/>.
#
# ***** END LICENSE BLOCK *****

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
        
        $this->maincontent = '';

        if (empty($this->page[2]))
        {
            global $baseurl;
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.$baseurl.'projects');
            exit(); 
        }

        if (!ereg("^[0-9a-z_-]+$", $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0);

        $this->isvalid = $this->project->getValidity();
        if (!$this->isvalid)
            $this->error->displayError(i18n('This project have to be validated.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->downloads = $this->project->getDownloads();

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
        $this->metatags = array('title'       => i18n('Timeline - %(name)s', array('name' => $this->name)),
                                'feed'        => 'project/'.$this->dbname.'/timeline',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showFeed()
    {
        global $baseurl;

        // Get a timeline
        $timeline = $this->project_timeline->getTimeline($this->id);

        $feed_array['title'] = i18n('%(name)s timeline', array('name' => $this->name));
        $feed_array['link'] = $baseurl.'project/'.$this->dbname.'/timeline';
        $feed_array['description'] = i18n('Latest events for %(name)s.', array('name' => $this->name));
        $feed_array['threads'] = array();

        $i = 0;
        krsort($timeline);
        foreach ($timeline as $date)
        {
            $this->maincontent .= '<h2>'.i18nDate($date[0], $this->lang).'</h2>
            <ul class="timeline">'; 

            $date_entries = $timeline[$date[0]];
            krsort($date_entries[1], SORT_NUMERIC);

            foreach ($date_entries[1] as $timestamp_entries)
            {
                foreach ($timestamp_entries as $item)
                {
                    $i ++;

                    if ($i <= 5)
                        array_push($feed_array['threads'], array('title' => htmlspecialchars($item['title']),
                                                                 'pubDate' => $date[0].' '.$item['time'],
                                                                 'guid' => $date[0].' '.$item['time'].'//'.htmlspecialchars($item['link']),
                                                                 'link' => htmlspecialchars($item['link']),
                                                                 'dc:creator' => htmlspecialchars($item['author']),
                                                                 'description' => htmlspecialchars($item['text'])
                                                                ));
                    else
                        break;
                }
            }
        }

        return $feed_array;
    }

    function treatForms()
    {
    }

    function showPage()
    {
        $this->maincontent .= '<h1>'.i18n('Timeline').'</h1>

        <div class="feed" style="background-image: url(\'public/images/feed.png\');">
        '.i18n('Feed subscription: %(rss)s or %(atom)s.',
               array('rss' => '<a href="rss/project/'.$this->dbname.'/timeline">'.i18n('RSS').'</a>',
                     'atom' => '<a href="atom/project/'.$this->dbname.'/timeline">'.i18n('Atom').'</a>'
              )).'</div>';

        // Translation :)
        $types = array('download' => i18n('downloads'),
                       'bugs'     => i18n('bugs'),
                       'news'     => i18n('news'),
                       'doc'      => i18n('documentation'),
                       'browse'   => i18n('source code')
                      );

        // Get a timeline
        $timeline = $this->project_timeline->getTimeline($this->id);
        krsort($timeline);
        foreach ($timeline as $date)
        {
            $this->maincontent .= '<h2>'.i18nDate($date[0], $this->lang).'</h2>
            <ul class="timeline">'; 

            $date_entries = $timeline[$date[0]];
            krsort($date_entries[1], SORT_NUMERIC);

            foreach ($date_entries[1] as $timestamp_entries)
            {
                foreach ($timestamp_entries as $item)
                {
                    if ($user = getUser($item['author'], $this->ct_db, 'nickname'))
                        $nick = '<a href="users/show/'.htmlspecialchars($user->getNickname()).'">'.htmlspecialchars($user->getNickname()).'</a>';
                    else
                        $nick = '<em>'.htmlspecialchars($item['author']).'</em>';

                    $this->maincontent .= '<li>
                    <em>'.$item['time'].'</em>
                    '.i18n('%(title)s by %(nick)s in %(type)s',
                           array('title' => '<a href="'.htmlspecialchars($item['link']).'" class="text_important">'.htmlspecialchars($item['title']).'</a>',
                                 'nick' => $nick,
                                 'type' => '<a href="/project/'.$this->dbname.'/'.$item['type'].'">'.$types[$item['type']].'</a>'
                          )).'<br /><span style="font-style: italic;" class="text_normal">'.htmlspecialchars($item['text']).'</span>
                    </li>';
                }
            }
        }

        return $this->maincontent;
    }
}
?>