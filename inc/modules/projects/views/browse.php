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

        // List project by tags if tag specified
        if (!empty($this->page[3]))
        {
            $this->listby = htmlspecialchars($this->page[3]);
            $this->keyword = htmlspecialchars($this->page[4]);
            
            $title = sprintf(_('Browsing %s projects'), $this->keyword);
        }
        else
        {
            global $baseurl;
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.$baseurl.'projects');
            exit(); 
        }

        // Meta tags
        $this->metatags = array('title'       => $title,
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function treatForms()
    {
        return TRUE;
    }

    function showPage()
    {
        $projects = getClass('projects.projects', $this->ct_db);
        global $basedir;
        require($basedir.'/inc/data/language.php');
        require($basedir.'/inc/data/i18n.php');
        require($basedir.'/inc/data/categories.php');
        require($basedir.'/inc/data/licenses.php');

        $platformslist = array('posix' => 'POSIX (GNU/Linux, BSD, UNIX)',
                               'bsd' => 'BSD (*BSD, Mac OS)',
                               'msdos' => 'MS-DOS - Microsoft Windows',
                               'others' => _('Others'),
                               'all' => _('Platform independant')
                              );
        $statuslist = array('planned' => _('Planned'),
                            'development' => _('Development'),
                            'testing' => _('Testing'),
                            'alpha' => _('Alpha'),
                            'beta' => _('Beta'),
                            'stable' => _('Stable'),
                            'abandonned' => _('Abandonned')
                           );

        if (in_array($this->listby, array('category', 'license', 'language', 'translation', 'system', 'status')))
        {
            switch ($this->listby)
            {
            case 'category':
                if (!array_key_exists($this->keyword, $categories))
                    $this->error->displayError(_('Bad request.'), 0);
                else
                    $header = sprintf(_('Browsing <strong>%s</strong> projects filed under <strong>%s</strong>.'), '%s', $categories[$this->keyword]);
                break;
            
            case 'license':
                if (!array_key_exists($this->keyword, $licenses))
                    $this->error->displayError(_('Bad request.'), 0);
                else
                    $header = sprintf(_('Browsing <strong>%s</strong> projects published under <strong>%s</strong>.'), '%s', $licenses[$this->keyword]);
                break;

            case 'language':
                if (!array_key_exists($this->keyword, $language))
                    $this->error->displayError(_('Bad request.'), 0);
                else
                    $header = sprintf(_('Browsing <strong>%s</strong> projects programmed with <strong>%s</strong>.'), '%s', $language[$this->keyword]);
                break;

            case 'translation':
                if (!array_key_exists($this->keyword, $i18n))
                    $this->error->displayError(_('Bad request.'), 0);
                else
                    $header = sprintf(_('Browsing <strong>%s</strong> projects available in <strong>%s</strong>.'), '%s', $i18n[$this->keyword]);
                break;

            case 'system':
                if (!array_key_exists($this->keyword, $platformslist))
                    $this->error->displayError(_('Bad request.'), 0);
                else
                    $header = sprintf(_('Browsing <strong>%s</strong> projects available under <strong>%s</strong>.'), '%s', $platformslist[$this->keyword]);
                break;

            case 'status':
                if (!array_key_exists($this->keyword, $statuslist))
                    $this->error->displayError(_('Bad request.'), 0);
                else
                    $header = sprintf(_('Browsing <strong>%s</strong> projects in <strong>%s</strong> phase.'), '%s', $statuslist[$this->keyword]);
                break;
            }
        }
        else
            $this->error->displayError(_('404 Document not found.'), 0);

        if (!isset($this->listby))
        {
            $tags = $projects->getTagsArray();

            $max_size = 5;
            $min_size = 1;
       
            $max_qty = max(array_values($tags));
            $min_qty = min(array_values($tags));
       
            $spread = $max_qty - $min_qty;
            if ($spread == 0)
                $spread = 1;

            $step = ($max_size - $min_size) / ($spread);
           
            foreach ($tags as $key => $value)
            {
                $size = round($min_size + (($value - $min_qty) * $step));
                $this->maincontent .= '<a href="projects/tags/'.$key.'" style="font-size: '.$size.'em;" title="'.$value.'">'.$key.'</a> ';
            }
        }
        else
        {
            if (!empty($this->page[5]) && in_array($this->page[5], array('name', 'status', 'downloads')))
                $orderby = $this->page[5];
            elseif (!empty($this->page[5]) && ereg("^[0-9]+$", $this->page[5]))
                $page = ($this->page[5] - 1);

            if (!isset($orderby))
                $orderby = 'date';

            if (!isset($page) && !empty($this->page[6]) && ereg("^[0-9]+$", $this->page[6]))
                $page = ($this->page[6] - 1);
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

            if ($this->listby == 'language')
                $field = 'languages';
            elseif ($this->listby == 'translation')
                $field = 'translations';
            elseif ($this->listby == 'system')
                $field = 'platforms';
            else
                $field = $this->listby;

            $projects_list = $projects->getProjectsByWhere(array($field => $this->keyword, 'is_valid' => TRUE), $orderby, $page, 'LIMIT '.$start.','.$max);
            
            $this->maincontent .= '<h4>'.sprintf($header, $projects_list[0]).'</h4>
            
            <table>
            <thead><tr>
            <th style="width:250px;"';
            if ($orderby == 'name')            
                $this->maincontent .= ' class="current-th"';
            $this->maincontent .= ' colspan="2"><a href="projects/browse/'.$this->listby.'/'.$this->keyword.'/name"><img src="public/images/sort.gif" alt="sort" /></a>'._('Project name').'</th>
            <th style="width:150px;"';
            if ($orderby == 'status')            
                $this->maincontent .= ' class="current-th"';
            $this->maincontent .= '><a href="projects/browse/'.$this->listby.'/'.$this->keyword.'/status"><img src="public/images/sort.gif" alt="sort" /></a>'._('Status').'</th>
            <th style="width:150px;"';
            if ($orderby == 'date')            
                $this->maincontent .= ' class="current-th"';
            $this->maincontent .= '><a href="projects/browse/'.$this->listby.'/'.$this->keyword.'"><img src="public/images/sort.gif" alt="sort" /></a>'._('Registered').'</th>
            <th style="width:150px;"';
            if ($orderby == 'downloads')            
                $this->maincontent .= ' class="current-th"';
            $this->maincontent .= '><a href="projects/browse/'.$this->listby.'/'.$this->keyword.'/downloads"><img src="public/images/sort.gif" alt="sort" /></a>'._('Downloads').'</th>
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
                        $this->maincontent .= '&nbsp;<a href="projects/browse/'.$this->listby.'/'.$this->keyword;
                        if ($orderby != 'date')
                            $this->maincontent .= '/'.$orderby;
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
            <td style="text-align: right;">'.sprintf(_('%s - %s of %s'), $write, $total, $projects_list[0]).'</td>
            </tr>
            </tfoot>
            <tbody>';

            foreach ($projects_list[1] as $key => $value)
            {

                $name = htmlspecialchars($value['name']);
                $dbname = htmlspecialchars($value['dbname']);
                $logo = htmlspecialchars($value['logo']);
                $text = htmlspecialchars($value['oneline']);
                $website = htmlspecialchars($value['website']);
                $downloads = $value['downloads'];
                $category = $value['category'];
                $status = $value['status'];
                $date = mb_substr($value['date'], 0, 10);
                $userid = $value['userid'];

                $available_status = array('planned' => _('Planned'),
                                          'development' => _('Development'),
                                          'testing' => _('Testing'),
                                          'alpha' => _('Alpha'),
                                          'beta' => _('Beta'),
                                          'stable' => _('Stable'),
                                          'abandonned' => _('Abandonned')
                                         );

                global $basedir;
                require($basedir.'/inc/data/categories.php');
                $file = 'public/upload/users/'.$userid.'/'.$dbname;
        
                if ($logo == '!none!')
                    $logourl = 'public/images/icons/mimetypes/application-x-executable_big.png';
                elseif (file_exists($basedir.'/'.$file))
                    $logourl = $file;
                else
                    $logourl = $logo;

                $this->maincontent .= '<tr>
                <td class="center" style="width: 45px;" rowspan="2"><img src="'.$logourl.'" alt="'.$dbname.'" style="width: 42px;height: 42px;" /></td>

                <td';
                if ($orderby == 'name')            
                    $this->maincontent .= ' class="current-td"';
                else
                    $this->maincontent .= ' style="background: #f0f0f0;"';
                $this->maincontent .= '><a href="project/'.$dbname.'"><strong>'.$name.'</strong></a></td>
                <td';
                if ($orderby == 'status')            
                    $this->maincontent .= ' class="current-td"';
                else
                    $this->maincontent .= ' style="background: #f0f0f0;"';
                $this->maincontent .= '><a href="projects/browse/status/'.$status.'">'.$available_status[$status].'</a></td>
                <td';
                if ($orderby == 'date')            
                    $this->maincontent .= ' class="current-td center"';
                else
                    $this->maincontent .=' style="background: #f0f0f0;" class="center"';
                $this->maincontent .= '>'.i18nDate($date, $this->lang).'</td>
                <td';
                if ($orderby == 'downloads')            
                    $this->maincontent .= ' class="current-td center"';
                else
                    $this->maincontent .=' style="background: #f0f0f0;" class="center"';
                $this->maincontent .= '><strong>'.$downloads.'</strong></td>
                </tr>
                <tr>
                <td colspan="3">
                '.$text.'&nbsp;
                </td>
                <td class="center"><a href="project/'.$dbname.'/download"><strong>'._('Download').'</strong></a></td>';

                $this->maincontent .= '</tr>
                <tr>
                <td style="padding-bottom: 15px;" colspan="4">
                <ul><li>'._('Filed in: ');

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
                    $this->maincontent .= '<td class="center"><a href="'.$website.'"><strong>'._('Website').'</strong></a></td>';
                else
                    $this->maincontent .= '<td>&nbsp;</td>';

                $this->maincontent .= '</tr>';
                
            }

            $this->maincontent .= '</tbody>
            </table>';

        }

        return $this->maincontent;
    }
}
?>