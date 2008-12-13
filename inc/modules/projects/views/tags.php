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

        // List project by tags if tag specified
        if (!empty($this->page[3]))
        {
            $this->listby = htmlspecialchars(urldecode($this->page[3]));
            $title = i18n('Projects with tag %(tag)s', array('tag' => $this->listby));
        }
        else
            $title = i18n('Tags cloud'); 

        // Meta tags
        $this->metatags = array('title'       => $title,
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function showPage()
    {
        $projects = getClass('projects.projects', $this->ct_db);
        
        $this->maincontent .= '<h1>'.i18n('Tags cloud').'</h1>';

        if (!isset($this->listby))
        {
            $tags = $projects->getTagsArray();

            $max_size = 5.0;
            $min_size = 0.99;
       
            $max_qty = max(array_values($tags));
            $min_qty = min(array_values($tags));

            $spread = $max_qty - $min_qty;
            if ($spread == 0)
                $spread = 1;

            $step = ($max_size - $min_size) / ($spread);
           
            foreach ($tags as $key => $value)
            {
                $size = str_replace(',', '.', ($min_size + (($value - $min_qty) * $step)));
                $this->maincontent .= '<a href="projects/tags/'.htmlspecialchars($key).'" style="font-size: '.$size.'em;" title="'.$value.'">'.htmlspecialchars($key).'</a> ';
            }
        }
        else
        {
            if (!empty($this->page[4]) && in_array($this->page[4], array('name:asc', 'name:desc',
                                                                         'date:asc',
                                                                         'popularity:asc', 'popularity:desc', 
                                                                         'downloads:asc', 'downloads:desc')))
                $order = $this->page[4];
            elseif (!empty($this->page[4]) && ereg("^[0-9]+$", $this->page[4]))
                $page = ($this->page[4] - 1);

            if (!isset($order))
                $order = 'date:desc';

            if (!isset($page) && !empty($this->page[5]) && ereg("^[0-9]+$", $this->page[5]))
                $page = ($this->page[5] - 1);
            elseif (!isset($page))
                $page = FALSE; 

            $max = 10;
            if(!$page)
            {
                $start = 0;
                $page = 0;
            }
            else
                $start = $page * $max;

            list($orderby, $rule) = explode(':', $order);

            $projects_list = $projects->getProjectsByTag($this->listby, $orderby, $page, 'LIMIT '.$start.','.$max, $rule);

            $this->config = getClass('config', $this->ct_db);
            $overall = $this->config->get('projects', 'overall-popularity');

            $this->maincontent .= '<h4>'.i18n('Browsing <strong>%(n)d</strong> projects found with tag <strong>%(tag)s</strong>.',
                                              array('n' => $projects_list[0],
                                                    'tag' => $this->listby
                                             )).'</h4>
            
            <table style="width: 100%;">
            <thead><tr>
            <th';
            if ($orderby == 'name')            
                $this->maincontent .= ' class="current-th"';
            $this->maincontent .= ' colspan="2">
            <a href="projects/tags/'.$this->listby.'/name:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
            <a href="projects/tags/'.$this->listby.'/name:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
            '.i18n('Project name').'</th>
            <th style="width: 20%;"';
            if ($orderby == 'date')            
                $this->maincontent .= ' class="current-th"';
            $this->maincontent .= '>
            <a href="projects/tags/'.$this->listby.'/date:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
            <a href="projects/tags/'.$this->listby.'/"><img src="public/images/sort-desc.gif" alt="sort" /></a>
            '.i18n('Registered').'</th>
            <th style="width: 20%;"';
            if ($orderby == 'popularity')            
                $this->maincontent .= ' class="current-th"';
            $this->maincontent .= '>
            <a href="projects/tags/'.$this->listby.'/popularity:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
            <a href="projects/tags/'.$this->listby.'/popularity:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
            '.i18n('Popularity').'</th>
            <th style="width: 20%;"';
            if ($orderby == 'downloads')            
                $this->maincontent .= ' class="current-th"';
            $this->maincontent .= '>
            <a href="projects/tags/'.$this->listby.'/downloads:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
            <a href="projects/tags/'.$this->listby.'/downloads:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
            '.i18n('Downloads').'</th>
            </tr></thead>          
            <tfoot>
            <tr>
            <td colspan="4">';

            $i = 0;

            if($projects_list[0] > $max)
            {
                while($i < ($projects_list[0] / $max))
                {
                    if($i != $page)
                    {
                        $this->maincontent .= '&nbsp;<a href="projects/tags/'.$this->listby;
                        if ($orderby != 'date')
                            $this->maincontent .= '/'.$order;
                        if ($i != 0)
                            $this->maincontent .= '/'.($i + 1);
                        $this->maincontent .= '">'.($i + 1).'</a>';
                    }
                    else
                    {
                        $this->maincontent .= '&nbsp;<b>'.($i + 1).'</b>';
                    }

                    $i++;
                }
            }

            if ($i > ($page + 1))
                $total = $max * ($page + 1);
            else
                $total = $projects_list[0];

            if ($projects_list[0] == 0)
                $write = $start;
            else
                $write = ($start + 1);
            
            $this->maincontent .= '</td>
            <td style="text-align: right;">'.i18n('%(start)d → %(max)d of %(total)d',
                                                  array('start' => $write,
                                                        'max' => $total,
                                                        'total' => $projects_list[0]
                                                 )).'</td>
            </tr>
            </tfoot>
            <tbody>';

            if ($projects_list[0] == 0)
            {
                $this->maincontent .= '<tr><td colspan="5"><em>No project found</em></td></tr>';
            }
            else
            {
                foreach ($projects_list[1] as $key => $value)
                {

                    $name = htmlspecialchars($value['name']);
                    $dbname = htmlspecialchars($value['dbname']);
                    $logo = htmlspecialchars($value['logo']);
                    $text = htmlspecialchars($value['oneline']);
                    $website = htmlspecialchars($value['website']);
                    $downloads = $value['downloads'];
                    $category = $value['category'];
                    $popularity = $value['popularity'];
                    $date = mb_substr($value['date'], 0, 10);
                    $userid = $value['userid'];

                    $available_status = array('planned' => i18n('Planned'),
                                              'development' => i18n('Development'),
                                              'testing' => i18n('Testing'),
                                              'alpha' => i18n('Alpha'),
                                              'beta' => i18n('Beta'),
                                              'stable' => i18n('Stable'),
                                              'abandonned' => i18n('Abandonned')
                                             );
    
                    global $basedir;
                    require($basedir.'/inc/data/categories.php');
                    $file = 'public/upload/projects/'.$dbname.'/'.$logo;
            
                    if ($logo == '!none!')
                        $logourl = 'public/images/icons/mimetypes/application-x-executable_big.png';
                    elseif (file_exists($basedir.'/'.$file))
                        $logourl = 'project/'.$dbname.'/upload/'.$logo;
                    else
                        $logourl = $logo;

                    $this->maincontent .= '<tr>
                    <td class="center" style="width: 45px;" rowspan="2"><img src="'.$logourl.'" alt="'.$dbname.'" style="width: 42px;height: 42px;" /></td>

                    <td';
                    if ($orderby == 'name')            
                        $this->maincontent .= ' class="current-td"';
                    else
                        $this->maincontent .= ' class="background_table_second"';
                    $this->maincontent .= '><a href="project/'.$dbname.'"><strong>'.map_str($name, 20).'</strong></a></td>
                    <td';
                    if ($orderby == 'date')            
                        $this->maincontent .= ' class="current-td center"';
                    else
                        $this->maincontent .=' class="background_table_second center"';
                    $this->maincontent .= '>'.i18nDate($date, $this->lang).'</td>
                    <td';
                    if ($orderby == 'popularity')            
                        $this->maincontent .= ' class="current-td center"';
                    else
                        $this->maincontent .= ' class="background_table_second center"';
                    $this->maincontent .= '><strong>'.(($overall > 0) ? number_format(($popularity / $overall * 100), 2) : 0 ).'%</strong></td>
                    <td';
                    if ($orderby == 'downloads')            
                        $this->maincontent .= ' class="current-td center"';
                    else
                        $this->maincontent .=' class="background_table_second center"';
                    $this->maincontent .= '><strong>'.$downloads.'</strong></td>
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

                    for ($i=0; $i<count($catarray); $i++)
                    {
                        if ($i == 0)
                            $cat = $catarray[$i];
                        else
                            $cat = $catarray[0].'-'.$catarray[$i];

                        $this->maincontent .= '<a href="projects/browse/category/'.$cat.'">'.$categories[$cat].'</a>';

                        if ($category == $catarray[0].'-'.$catarray[$i + 1])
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
            </table>';

        }

        return $this->maincontent;
    }
}
?>