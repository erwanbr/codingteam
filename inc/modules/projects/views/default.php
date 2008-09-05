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

        // Meta tags
        $this->metatags = array('title'       => i18n('Projects'),
                                'feed'         => 'projects',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showFeed()
    {
        global $baseurl;
        $rss_array['title'] = i18n('Projects');
        $rss_array['link'] = $baseurl.'projects';
        $rss_array['description'] = i18n('Latest projects registered.');

        $projects = getClass('projects.projects', $this->ct_db);
        $list = $projects->listProjects(array('is_valid' => TRUE), 'id DESC', 5);

        if ($list)
        {
            for ($i=0; $i<count($list); $i++)
            {
                $textview = getClass('textview', $this->ct_db);
                $text = $textview->prepare($list[$i]['text']);

                $user = getUser($list[$i]['userid'], $this->ct_db);
                $nick = htmlspecialchars($user->getNickname());

                $rss_array['threads'][$i]['title'] = htmlspecialchars($list[$i]['name']);
                $rss_array['threads'][$i]['pubDate'] = $list[$i]['date'];
                $rss_array['threads'][$i]['guid'] = $baseurl.'project/'.$list[$i]['dbname'];
                $rss_array['threads'][$i]['link'] = $baseurl.'project/'.$list[$i]['dbname'];
                $rss_array['threads'][$i]['dc:creator'] = $nick;
                $rss_array['threads'][$i]['description'] = htmlspecialchars($text);
            }
        }

        return $rss_array;
    }

    function treatForms()
    {
    }

    function showPage()
    {
        global $basedir;
        require_once($basedir.'/inc/data/categories.php');
        $subcategories = $categories;
        $this->maincontent .= '<h1>'.i18n('Projects').'</h1>
        <h2>'.i18n('Categories').'</h2><ul>';

        asort ($categories);
        foreach ($categories as $key => $value)
        {
            $catarray = explode('-', $key);
            
            if (empty($catarray[1]))
            {
                $this->maincontent .= '<li style="float: left;width: 30%;">
                <a href="projects/browse/category/'.$key.'"><strong>'.$value.'</strong></a></li>';
            }

        }
        $this->maincontent .= '</ul>';

        $projects = getClass('projects.projects', $this->ct_db);
        $projects_list = $projects->listProjects(array('is_valid' => TRUE), 'id DESC', 5);

        $this->maincontent .= '
        <div style="height: 10px;clear: left;">&nbsp;</div>
        <h2>'.i18n('Latest projects registered').'</h2>
        <table style="width: 100%;">
        <thead><tr>
        <th colspan="2">'.i18n('Project name').'</th>
        <th style="width: 15%;" class="center">'.i18n('Registered').'</th>
        <th style="width: 10%;" class="center">'.i18n('Popularity').'</th>
        <th style="width: 15%;" class="center">'.i18n('Downloads').'</th>
        </tr></thead>
        <tbody>';

        $this->config = getClass('config', $this->ct_db);
        $overall = $this->config->get('projects', 'overall-popularity');

        for ($i=0; $i<=count($projects_list); $i++)
        {
            if (!empty($projects_list[$i]['dbname']))
            {
                $name = htmlspecialchars($projects_list[$i]['name']);
                $dbname = htmlspecialchars($projects_list[$i]['dbname']);
                $logo = htmlspecialchars($projects_list[$i]['logo']);
                $text = htmlspecialchars($projects_list[$i]['oneline']);
                $website = htmlspecialchars($projects_list[$i]['website']);
                $downloads = $projects_list[$i]['downloads'];
                $category = $projects_list[$i]['category'];
                $popularity = $projects_list[$i]['popularity'];
                $date = mb_substr($projects_list[$i]['date'], 0, 10);
                $userid = $projects_list[$i]['userid'];

                $available_status = array('planned' => i18n('Planned'),
                                          'development' => i18n('Development'),
                                          'testing' => i18n('Testing'),
                                          'alpha' => i18n('Alpha'),
                                          'beta' => i18n('Beta'),
                                          'stable' => i18n('Stable'),
                                          'abandonned' => i18n('Abandonned')
                                         );

                $file = 'public/upload/projects/'.$dbname.'/'.$logo;
        
                if ($logo == '!none!')
                    $logourl = 'public/images/icons/mimetypes/application-x-executable_big.png';
                elseif (file_exists($basedir.'/'.$file))
                    $logourl = 'project/'.$dbname.'/upload/'.$logo;
                else
                    $logourl = $logo;

                $this->maincontent .= '<tr>
                <td class="center" rowspan="2" style="width: 45px;"><img src="'.$logourl.'" alt="'.$dbname.'" style="width: 42px;height: 42px;" /></td>

                <td style="background: #f0f0f0;"><a href="project/'.$dbname.'"><strong>'.$name.'</strong></a></td>
                <td style="background: #f0f0f0;" class="center">'.i18nDate($date, $this->lang).'</td>
                <td style="background: #f0f0f0;" class="center"><strong>'.(($overall > 0) ? number_format(($popularity / $overall * 100), 2) : 0 ).'%</strong></td>
                <td style="background: #f0f0f0;" class="center"><strong>'.$downloads.'</strong></td>
                </tr>
                <tr>
                <td colspan="3">
                 '.$text.'&nbsp;
                </td>
                <td class="center"><a href="project/'.$dbname.'/download"><strong>'.i18n('Download').'</strong></a></td>';
                $this->maincontent .= '</tr>
                <tr>
                <td colspan="4">
                <ul><li>'.i18n('Filed in: ');
                $catarray = explode('-', $category);
                for ($j=0; $j<count($catarray); $j++)
                {
                    if ($j == 0)
                        $cat = $catarray[$j];
                    else
                        $cat = $catarray[0].'-'.$catarray[$j];

                    $this->maincontent .= '<a href="projects/browse/category/'.$cat.'">'.$categories[$cat].'</a>';
                    if ($category == $catarray[0].'-'.$catarray[$j + 1])
                        $this->maincontent .= ' » ';
                }
                $this->maincontent .= '</li></ul></td>';

                if (!empty($website))
                    $this->maincontent .= '<td class="center"><a href="'.$website.'"><strong>'.i18n('Website').'</strong></a></td>';
                else
                    $this->maincontent .= '<td>&nbsp;</td>';

                $this->maincontent .= '</tr>
                <tr><td style="height: 15px;">&nbsp;</td></tr>';
            }
        }

        $this->maincontent .= '</tbody>
        </table>

        <div class="feed" style="background-image: url(\'public/images/feed.png\');">
        '.i18n('Feed subscription: %(rss)s or %(atom)s.',
               array('rss' => '<a href="rss/projects">'.i18n('RSS').'</a>',
                     'atom' => '<a href="atom/projects">'.i18n('Atom').'</a>'
              )).'
        </div>';

        return $this->maincontent;
    }
}
?>