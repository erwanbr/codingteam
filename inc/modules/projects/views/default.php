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
    public $is_cachable, $metatags, $maincontent;
    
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
        
        // Cache activation
        $this->is_cachable = TRUE;

        // Meta tags
        $this->metatags = array('title'       => _('Projects'),
                                'rss'         => 'projects',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showRSS()
    {
        global $baseurl;
        $rss_array['title'] = _('Projects');
        $rss_array['link'] = $baseurl.'projects';
        $rss_array['description'] = _('Lastest projects registered.');
        $rss_array['content'] = '';

        $projects = getClass('projects.projects', $this->ct_db);
        $list = $projects->listProjects(array('is_valid' => TRUE), 'id DESC', 5);

        if ($list)
        {
            for ($i=0; $i<count($list); $i++)
            {
                list($date, $hours) = split(' ', $list[$i]['date']);
                list($year, $month, $day) = split('-',$date);
                list($hour, $min, $sec) = split(':',$hours);
                $rfcdate = date(r, mktime($hour, $min, $sec, $month, $day, $year));

                $textview = getClass('textview', $this->ct_db);
                $text = $textview->prepare($list[$i]['text']);

                $user = getUser($list[$i]['userid'], $this->ct_db);
                $nick = htmlspecialchars($user->getNickname());

                $rss_array['content'] .= '
                <item>
                  <title>'.htmlspecialchars($list[$i]['name']).'</title>
                  <pubDate>'.$rfcdate.'</pubDate>
                  <guid>'.$baseurl.'project/'.$list[$i]['dbname'].'</guid>
                  <link>'.$baseurl.'project/'.$list[$i]['dbname'].'</link>
                  <description>'.htmlspecialchars($text).'</description>
                  <dc:creator>'.$nick.'</dc:creator>
                </item>';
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
        $this->maincontent .= '<h3>'._('Categories').'</h3><ul>';

        asort ($categories);
        foreach ($categories as $key => $value)
        {
            $catarray = explode('-', $key);
            
            if (empty($catarray[1]))
            {
                $this->maincontent .= '<li style="float: left;width: 30%;">
                <a href="projects/browse/category/'.$key.'"><strong>'.$value.'</strong></a>';

                /* $bigcat = $key.'-';
                foreach ($subcategories as $subkey => $subvalue)
                    if (substr_count($subkey, $bigcat))
                        $this->maincontent .= '<br />»
                        <a href="projects/browse/category/'.$subkey.'">'.$subvalue.'</a>'; */

                $this->maincontent .= '</li>';
            }

        }
        $this->maincontent .= '</ul>';

        $projects = getClass('projects.projects', $this->ct_db);
        $projects_list = $projects->listProjects(array('is_valid' => TRUE), 'id DESC', 5);

        $this->maincontent .= '

        <h4 style="clear: left;padding-top: 15px;">'._('Lastest projects registered').'</h4>
        <a href="rss/projects" class="feed"><img src="public/images/feed.png" alt="feed" />'._('Get the RSS 2.0 feed').'</a>
        <table style="width: 100%;">
        <thead><tr>
        <th style="width: 60%;" colspan="2">'._('Project name').'</th>
        <th style="width: 15%;" class="center">'._('Registered').'</th>
        <th style="width: 10%;" class="center">'._('Versions').'</th>
        <th style="width: 15%;" class="center">'._('Downloads').'</th>
        </tr></thead>
        <tbody>';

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
                $versions = $projects_list[$i]['versions'];
                $date = mb_substr($projects_list[$i]['date'], 0, 10);
                $userid = $projects_list[$i]['userid'];

                $available_status = array('planned' => _('Planned'),
                                          'development' => _('Development'),
                                          'testing' => _('Testing'),
                                          'alpha' => _('Alpha'),
                                          'beta' => _('Beta'),
                                          'stable' => _('Stable'),
                                          'abandonned' => _('Abandonned')
                                         );

                $file = 'public/upload/projects/'.$dbname.'/'.$logo;
        
                if ($logo == '!none!')
                    $logourl = 'public/images/icons/mimetypes/application-x-executable_big.png';
                elseif (file_exists($basedir.'/'.$file))
                    $logourl = $file;
                else
                    $logourl = $logo;

                $this->maincontent .= '<tr>
                <td class="center" rowspan="2"><img src="'.$logourl.'" alt="'.$dbname.'" style="width: 42px;height: 42px;" /></td>

                <td style="background: #f0f0f0;"><a href="project/'.$dbname.'"><strong>'.$name.'</strong></a></td>
                <td style="background: #f0f0f0;" class="center">'.i18nDate($date, $this->lang).'</td>
                <td style="background: #f0f0f0;" class="center"><strong>'.$versions.'</strong></td>
                <td style="background: #f0f0f0;" class="center"><strong>'.$downloads.'</strong></td>
                </tr>
                <tr>
                <td colspan="3">
                 '.$text.'&nbsp;
                </td>
                <td class="center"><a href="project/'.$dbname.'/download"><strong>'._('Download').'</strong></a></td>';
                $this->maincontent .= '</tr>
                <tr>
                <td colspan="4">
                <ul><li>'._('Filed in: ');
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
                    $this->maincontent .= '<td class="center"><a href="'.$website.'"><strong>'._('Website').'</strong></a></td>';
                else
                    $this->maincontent .= '<td>&nbsp;</td>';

                $this->maincontent .= '</tr>
                <tr><td style="height: 15px;">&nbsp;</td></tr>';
            }
        }

        $this->maincontent .= '</tbody>
        </table>';

        return $this->maincontent;
    }
}
?>