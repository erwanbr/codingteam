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
        $this->maincontent .= '<h3>'._('Categories').'</h3>
        <p><br />&nbsp;<br /></p>';

        $projects = getClass('projects.projects', $this->ct_db);
        $projects_list = $projects->listProjects(array('is_valid' => TRUE), 5);

        $this->maincontent .= '<h4>'._('Lastest projects registered').'</h4>
        
        <table>
        <thead><tr>
        <th style="width:250px;"';
        if ($orderby == 'name')            
            $this->maincontent .= ' class="current-th"';
        $this->maincontent .= ' colspan="2">'._('Project name').'</th>
        <th style="width:150px;"';
        if ($orderby == 'status')            
            $this->maincontent .= ' class="current-th"';
        $this->maincontent .= '>'._('Status').'</th>
        <th style="width:150px;"';
        if ($orderby == 'date')            
            $this->maincontent .= ' class="current-th"';
        $this->maincontent .= '>'._('Registered').'</th>
        <th style="width:150px;"';
        if ($orderby == 'downloads')            
            $this->maincontent .= ' class="current-th"';
        $this->maincontent .= '>'._('Downloads').'</th>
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
                $status = $projects_list[$i]['status'];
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

                global $basedir;
                require_once($basedir.'/inc/data/categories.php');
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

                $this->maincontent .= '</tr>';
            }
        }

        $this->maincontent .= '</tbody>
        </table>';

        return $this->maincontent;
    }
}
?>