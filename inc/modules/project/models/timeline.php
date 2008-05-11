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

class Timeline {
    private $ct_db;

    function __construct($db)
    {
        $this->ct_db = $db;
    }

    function getTimeline($projectid, $_feed_=FALSE)
    {
        $project = getClass('projects.projects', $this->ct_db);
        $projects = $project->load($projectid);

        if ($projects)
            $dbname = htmlspecialchars($project->getDbname());
        else
            exit('Error.');

        global $baseurl;

        $timeline = array();

        $feeds = array('atom/project/'.$dbname.'/download' => 'download',
                       'atom/project/'.$dbname.'/bugs'     => 'bugs',
                       'atom/project/'.$dbname.'/news'    => 'news',
                       'atom/project/'.$dbname.'/doc'    => 'doc'
                      );

        // Fetch all feeds
        foreach ($feeds as $feed => $type)
        {
            if ($file = simplexml_load_file($baseurl.$feed))
            {
                foreach ($file->entry as $item)
                {
                    $title = (string)$item->title;
                    $date = date('Y-m-d H:i:s', strtotime($item->published));
                    $link = (string)$item->link['href'];
                    $author = (string)$item->author->name;
                    $text = (string)$item->content;

                    $global_date = explode(' ', $date);
                    if (!isset($timeline[$global_date[0]]))
                        $timeline[$global_date[0]] = array($global_date[0]);

                    if ($type == 'doc')
                    {
                        $title_ = explode(' - ', $title);
                        $title = $title_[0];
                    }

                    array_push($timeline[$global_date[0]], array('title'  => $title,
                                                                 'time'   => $global_date[1],
                                                                 'link'   => $link,
                                                                 'author' => $author,
                                                                 'text'   => map_str($text, 50),
                                                                 'type'   => $type
                                                                ));

                }
            }
        }

        // Sort by date
        global $is_feed;
        $is_feed = $_feed_;

        function sort_timeline_by_date($a, $b)
        {
            global $is_feed;

            if ($a[0] == $b[0])
                return 0;

            if ($is_feed)
                return ($a[0] < $b[0]) ? -1 : 1;
            else
                return ($a[0] < $b[0]) ? 1 : -1;
        }

        usort($timeline, 'sort_timeline_by_date');
        return $timeline;
    }
}
?>