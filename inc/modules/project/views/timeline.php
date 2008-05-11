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
            $this->error->displayError(_('Project not found.'), 0);

        $this->isvalid = $this->project->getValidity();
        if (!$this->isvalid)
            $this->error->displayError(_('This project have to be validated.'), 0);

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
        $this->metatags = array('title'       => sprintf(_('Timeline - %s'), $this->name),
                                'feed'        => 'project/'.$this->dbname.'/timeline',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showFeed()
    {
        global $baseurl;

        // Get a timeline
        $timeline = $this->project_timeline->getTimeline($this->id, TRUE);

        $feed_array['title'] = sprintf(_('%s timeline'), $this->name);
        $feed_array['link'] = 'project/'.$this->dbname.'/timeline';
        $feed_array['description'] = sprintf(_('Latest events for %s.'), $this->name);

        foreach ($timeline as $date_)
        {
            $date = $date_[0];

            $i = 0;
            $a = 0;
            foreach ($date_ as $item)
            {
                if (isset($item['title']) && $i > 0)
                {
                    $feed_array['threads'][$a]['title'] = htmlspecialchars($item['title']);
                    $feed_array['threads'][$a]['pubDate'] = $date.' '.$item['time'];
                    $feed_array['threads'][$a]['guid'] = htmlspecialchars($item['link']);
                    $feed_array['threads'][$a]['link'] = htmlspecialchars($item['link']);
                    $feed_array['threads'][$a]['dc:creator'] = htmlspecialchars($item['author']);
                    $feed_array['threads'][$a]['description'] = htmlspecialchars($item['text']);

                    $a ++;
                }

                $i ++;
            }

            $this->maincontent .= '</ul>';
        }

        return $feed_array;
    }

    function treatForms()
    {
    }

    function showPage()
    {
        $this->maincontent .= '<h1>'._('Timeline').'</h1>
        '._('This page show all recent events like bugs reports, downloads files, documentation pages, or news for the whole project.').'

        <div class="feed" style="background-image: url(\'public/images/feed.png\');">
        '.sprintf(
        _('Feed subscription: %s or %s.'), '<a href="rss/project/'.$this->dbname.'/timeline">'._('RSS').'</a>',
        '<a href="atom/project/'.$this->dbname.'/timeline">'._('Atom').'</a>').'
        </div>';

        // Translation :)
        $types = array('download' => _('downloads'),
                       'bugs'     => _('bugs'),
                       'news'     => _('news'),
                       'doc'      => _('documentation')
                      );

        // Get a timeline
        $timeline = $this->project_timeline->getTimeline($this->id);

        foreach ($timeline as $date)
        {
            $this->maincontent .= '<h2>'.i18nDate($date[0], $this->lang).'</h2>
            <ul class="timeline">'; 

            $i = 0;
            foreach ($date as $item)
            {
                if (isset($item['title']) && $i > 0)
                {
                    if ($user = getUser($item['author'], $this->ct_db, 'nickname'))
                        $nick = '<a href="users/show/'.htmlspecialchars($user->getNickname()).'">'.htmlspecialchars($user->getNickname()).'</a>';
                    else
                        $nick = '<em>'.htmlspecialchars($item['author']).'</em>';


                    $this->maincontent .= '<li>
                    <em>'.$item['time'].'</em>
                    '.sprintf(_('%s by %s in %s'), '<a href="'.htmlspecialchars($item['link']).'" style="font-weight: bold;color: #000;">'.htmlspecialchars($item['title']).'</a>',
                                                   $nick,
                                                   '<a href="/project/'.$this->dbname.'/'.$item['type'].'">'.$types[$item['type']].'</a>').
                    '<br /><span style="color: #8e8e8e;font-style: italic;">'.htmlspecialchars($item['text']).'</span>
                    </li>';
                }

                $i ++;
            }

            $this->maincontent .= '</ul>';
        }

        return $this->maincontent;
    }
}
?>