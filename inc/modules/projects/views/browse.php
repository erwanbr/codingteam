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
            $this->listby = htmlspecialchars($this->page[3]);
            $this->keyword = htmlspecialchars($this->page[4]); 
        }

        global $basedir;
        require($basedir.'/inc/data/language.php');
        require($basedir.'/inc/data/i18n.php');
        require($basedir.'/inc/data/categories.php');
        require($basedir.'/inc/data/licenses.php');
        $this->categories = $categories;

        $platformslist = array('posix' => 'POSIX (GNU/Linux, BSD, UNIX)',
                               'bsd' => 'BSD (*BSD, Mac OS)',
                               'msdos' => 'MS-DOS - Microsoft Windows',
                               'others' => _('Others'),
                               'all' => _('Platform independant')
                              );

        if (in_array($this->listby, array('category', 'license', 'language', 'translation', 'system', 'versions')))
        {
            switch ($this->listby)
            {
            case 'category':
                if (!array_key_exists($this->keyword, $categories))
                    $this->error->displayError(_('Bad request.'), 0);
                else
                {
                    $this->header = sprintf(_('Browsing %s projects filed in <strong>%s</strong>.'), '<strong>%s</strong>', $categories[$this->keyword]);
                    $title = sprintf(_('Browsing projects filed under %s.'), $categories[$this->keyword]);
                }
                break;
            
            case 'license':
                if (!array_key_exists($this->keyword, $licenses))
                    $this->error->displayError(_('Bad request.'), 0);
                else
                {
                    $this->header = sprintf(_('Browsing %s projects published under <strong>%s</strong>.'), '<strong>%s</strong>', $licenses[$this->keyword]);
                    $title = sprintf(_('Browsing projects published under %s.'), $licenses[$this->keyword]);
                }
                break;

            case 'language':
                if (!array_key_exists($this->keyword, $language))
                    $this->error->displayError(_('Bad request.'), 0);
                else
                {
                    $this->header = sprintf(_('Browsing %s projects programmed with <strong>%s</strong>.'), '<strong>%s</strong>', $language[$this->keyword]);
                    $title = sprintf(_('Browsing projects programmed with %s.'), $language[$this->keyword]);
                }
                break;

            case 'translation':
                if (!array_key_exists($this->keyword, $i18n))
                    $this->error->displayError(_('Bad request.'), 0);
                else
                {
                    $this->header = sprintf(_('Browsing %s projects available in <strong>%s</strong>.'), '<strong>%s</strong>', $i18n[$this->keyword]);
                    $title = sprintf(_('Browsing projects in %s phase.'), $i18n[$this->keyword]);
                }
                break;

            case 'system':
                if (!array_key_exists($this->keyword, $platformslist))
                    $this->error->displayError(_('Bad request.'), 0);
                else
                {
                    $this->header = sprintf(_('Browsing %s projects available under <strong>%s</strong>.'), '<strong>%s</strong>', $platformslist[$this->keyword]);
                    $title = sprintf(_('Browsing projects available under %s.'), $platformslist[$this->keyword]);
                }
                break;
            }
            
            $this->checkone = $this->page[5];
            $this->checktwo = $this->page[6];
        }
        elseif ($this->page[3] == 'map')
        {
            $title = _('Projects map');
            unset($this->listby);
        }
        else
        {
            $this->listby = 'all';
            $this->header = _('Browsing <strong>%s</strong> projects.');
            $title = _('Browsing projects.');

            $this->checkone = $this->page[3];
            $this->checktwo = $this->page[4];
        }

        // Meta tags
        $this->metatags = array('title'       => $title,
                                'feed'         => 'projects',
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

        if (isset($this->listby))
        {
            if (!empty($this->checkone) && in_array($this->checkone, array('name:asc', 'name:desc',
                                                                           'date:asc',
                                                                           'popularity:asc', 'popularity:desc', 
                                                                           'downloads:asc', 'downloads:desc')))
                $order = $this->checkone;
            elseif (!empty($this->checkone) && ereg("^[0-9]+$", $this->checkone))
                $page = ($this->checkone - 1);

            if (!isset($order))
                $order = 'date:desc';

            if (!isset($page) && !empty($this->checktwo) && ereg("^[0-9]+$", $this->checktwo))
                $page = ($this->checktwo - 1);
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

            if ($field == 'platforms' && $this->keyword == 'all')
                $this->keyword = 0;

            list($orderby, $rule) = explode(':', $order);

            $projects_list = $projects->getProjectsByWhere(array($field => $this->keyword, 'is_valid' => TRUE), $orderby, $page, 'LIMIT '.$start.','.$max, strtoupper($rule), $this->listby);

            if ($this->listby != 'all')
                $link = '/'.$this->listby.'/'.$this->keyword.'/';
            else
               $link = '/';

            $this->config = getClass('config', $this->ct_db);
            $overall = $this->config->get('projects', 'overall-popularity');

            $this->maincontent .= '<h4>'.sprintf($this->header, $projects_list[0]).'</h4>
            
            <table style="width: 100%;">
            <thead><tr>
            <th';
            if ($orderby == 'name')            
                $this->maincontent .= ' class="current-th"';
            $this->maincontent .= ' colspan="2">
            <a href="projects/browse'.$link.'name:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
            <a href="projects/browse'.$link.'name:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
            '._('Project name').'</th>
            <th style="width: 20%;"';
            if ($orderby == 'date')            
                $this->maincontent .= ' class="current-th"';
            $this->maincontent .= '>
            <a href="projects/browse'.$link.'date:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
            <a href="projects/browse'.$link.'"><img src="public/images/sort-desc.gif" alt="sort" /></a>
            '._('Registered').'</th>
            <th style="width: 20%;"';
            if ($orderby == 'popularity')            
                $this->maincontent .= ' class="current-th"';
            $this->maincontent .= '>
            <a href="projects/browse'.$link.'popularity:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
            <a href="projects/browse'.$link.'popularity:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
            '._('Popularity').'</th>
            <th style="width: 20%;"';
            if ($orderby == 'downloads')            
                $this->maincontent .= ' class="current-th"'; 
            $this->maincontent .= '>
            <a href="projects/browse'.$link.'downloads:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
            <a href="projects/browse'.$link.'downloads:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
            '._('Downloads').'</th>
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
                        if (!empty($this->keyword))
                            $link = '/'.$this->listby.'/'.$this->keyword;
                        else
                            $link = '';

                        $this->maincontent .= '&nbsp;<a href="projects/browse'.$link;
                        if ($order != 'date:asc')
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
            
            $this->maincontent .= '&nbsp;</td>
            <td style="text-align: right;">'.sprintf(_('%s - %s of %s'), $write, $total, $projects_list[0]).'</td>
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
                        $this->maincontent .= ' style="background: #f0f0f0;"';
                    $this->maincontent .= '><a href="project/'.$dbname.'"><strong>'.map_str($name, 20).'</strong></a></td>
                    <td';
                    if ($orderby == 'date')            
                        $this->maincontent .= ' class="current-td center"';
                    else
                        $this->maincontent .=' style="background: #f0f0f0;" class="center"';
                    $this->maincontent .= '>'.i18nDate($date, $this->lang).'</td>
                    <td';
                    if ($orderby == 'popularity')            
                        $this->maincontent .= ' class="current-td center"';
                    else
                        $this->maincontent .= ' style="background: #f0f0f0;" class="center"';
                    $this->maincontent .= '><strong>'.(int)($popularity / $overall * 100).'%</strong></td>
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
                    <td colspan="4">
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
    
                    $this->maincontent .= '</tr>
                    <tr><td style="height: 15px;">&nbsp;</td></tr>';
                }
            }
                
            $this->maincontent .= '</tbody>
            </table>';
    
            if ($this->listby == 'category')
            {
                $base = explode('-', $this->keyword);
                $bigcat = $base[0].'-';

                $this->maincontent .= '<ul>
                <li><a href="projects/browse/category/'.$base[0].'"><strong>'.$this->categories[$base[0]].'</strong></a></li>
                </ul>
                <ul style="margin-left: 20px;">';

                $i = 0;
                foreach ($this->categories as $subkey => $subvalue)
                {
                    if (substr_count($subkey, $bigcat))
                    {
                        $this->maincontent .= '<li>
                        <a href="projects/browse/category/'.$subkey.'">'.$subvalue.'</a></li>';

                        $i ++;
                    }
                }
                
                $this->maincontent .= '</ul>';
            }
        }
        elseif ($this->page[3] == 'map')
        {
            global $basedir;
            $this->maincontent .= '<h1>'._('Projects map').'</h1>
            
            <h2 id="category">'._('Category').'</h2>
            <ul>';
            require($basedir.'/inc/data/categories.php');
            asort ($categories);

            foreach ($categories as $key => $value)
            {
                $catarray = explode('-', $key);

                if (empty($catarray[1]))
                {
                    $this->maincontent .= '<li style="float: left;width: 30%;"><a href="projects/browse/category/'.$key.'">'.$value.'</a></li>';
                }

            }
            $this->maincontent .= '</ul>

            <div style="clear: left;height: 5px;">&nbsp;</div>
            <h2 id="system">'._('System').'</h2>
            <ul>';

            $systems = array('posix' => 'POSIX (GNU/Linux, BSD, UNIX)',
                             'bsd' => 'BSD (*BSD, Mac OS)',
                             'msdos' => 'MS-DOS - Microsoft Windows',
                             'others' => _('Others'),
                             'all' => _('Platform independant')
                            );

            foreach ($systems as $key => $value)
                $this->maincontent .= '<li style="float: left;width: 30%;"><a href="projects/browse/system/'.$key.'">'.$value.'</a></li>';

            $this->maincontent .= '</ul>

            <div style="clear: left;height: 5px;">&nbsp;</div>
            <h2 id="license">'._('License').'</h2>
            <ul>';
            require($basedir.'/inc/data/licenses.php');
            asort ($licenses);

            foreach ($licenses as $key => $value)
                $this->maincontent .= '<li style="float: left;width: 30%;"><a href="projects/browse/license/'.$key.'">'.$value.'</a></li>';
  
            $this->maincontent .= '</ul>

            <div style="clear: left;height: 5px;">&nbsp;</div>
            <h2 id="language">'._('Language').'</h2>
            <ul>';
            require($basedir.'/inc/data/language.php');
            asort ($language);

            foreach ($language as $key => $value)
                $this->maincontent .= '<li style="float: left;width: 15%;"><a href="projects/browse/language/'.$key.'">'.$value.'</a></li>';
  
            $this->maincontent .= '</ul>

            <div style="clear: left;height: 5px;">&nbsp;</div>
            <h2 id="translation">'._('Translation').'</h2>
            <ul>';
            require($basedir.'/inc/data/i18n.php');
            asort ($i18n);

            foreach ($i18n as $key => $value)
                $this->maincontent .= '<li style="float: left;width: 15%;"><a href="projects/browse/translation/'.$key.'">'.$value.'</a></li>';

            $this->maincontent .= '</ul>';
        }

        return $this->maincontent;
    }
}
?>