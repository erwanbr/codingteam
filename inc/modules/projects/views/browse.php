<?php
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2010 CodingTeam (See AUTHORS and THANKS for details)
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

class View {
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

        // List project by tags if tag specified
        if (!empty($this->page[3]) && !empty($this->page[4]))
        {
            $this->listby = htmlspecialchars($this->page[3]);
            $this->keyword = htmlspecialchars($this->page[4]); 
        }

        require(CT_BASEDIR.'/inc/data/language.php');
        require(CT_BASEDIR.'/inc/data/i18n.php');
        require(CT_BASEDIR.'/inc/data/categories.php');
        require(CT_BASEDIR.'/inc/data/licenses.php');
        $this->categories = $categories;

        $platformslist = array('posix'  => 'POSIX (GNU/Linux, BSD, UNIX)',
                               'bsd'    => 'BSD (*BSD, Mac OS)',
                               'msdos'  => 'MS-DOS - Microsoft Windows',
                               'others' => i18n('Others'),
                               'all'    => i18n('Platform independant'));

        if (isset($this->listby) && in_array($this->listby, array('category',
            'license', 'language', 'translation', 'system', 'versions', 'tags')))
        {
            switch ($this->listby)
            {
            case 'category':
                if (!array_key_exists($this->keyword, $categories))
                    $this->error->displayError(i18n('Bad request.'), 0);
                else
                {
                    $this->header = i18n('Browsing <strong>%d</strong> projects filed in <strong>%(category)s</strong>.', array('category' => $categories[$this->keyword]));
                    $title = i18n('Browsing projects filed under %(category)s', array('category' => $categories[$this->keyword]));
                }
                break;
            
            case 'license':
                if (!array_key_exists($this->keyword, $licenses))
                    $this->error->displayError(i18n('Bad request.'), 0);
                else
                {
                    $this->header = i18n('Browsing <strong>%d</strong> projects published under <strong>%(license)s</strong>.', array('license' => $licenses[$this->keyword]));
                    $title = i18n('Browsing projects published under %(license)s', array('license' => $licenses[$this->keyword]));
                }
                break;

            case 'language':
                if (!array_key_exists($this->keyword, $language))
                    $this->error->displayError(i18n('Bad request.'), 0);
                else
                {
                    $this->header = i18n('Browsing <strong>%d</strong> projects programmed with <strong>%(language)s</strong>.', array('language' => $language[$this->keyword]));
                    $title = i18n('Browsing projects programmed with %(language)s', array('language' => $language[$this->keyword]));
                }
                break;

            case 'translation':
                if (!array_key_exists($this->keyword, $i18n))
                    $this->error->displayError(i18n('Bad request.'), 0);
                else
                {
                    $this->header = i18n('Browsing <strong>%d</strong> projects available in <strong>%(i18n)s</strong>.', array('i18n' => $i18n[$this->keyword]));
                    $title = i18n('Browsing projects available in %(i18n)s', array('i18n' => $i18n[$this->keyword]));
                }
                break;

            case 'system':
                if (!array_key_exists($this->keyword, $platformslist))
                    $this->error->displayError(i18n('Bad request.'), 0);
                else
                {
                    $this->header = i18n('Browsing <strong>%d</strong> projects available under <strong>%(platform)s</strong>.', array('platform' => $platformslist[$this->keyword]));
                    $title = i18n('Browsing projects available under %(platform)s', array('platform' => $platformslist[$this->keyword]));
                }
                break;

            case 'tags':
                $this->keyword = urldecode($this->keyword);
                $this->header = i18n('Browsing <strong>%d</strong> projects available related to <strong>%(tag)s</strong>.', array('tag' => $this->keyword));
                $title = i18n('Browsing projects available related to %(tag)s', array('tag' => $this->keyword));
                break;
            }

            if (isset($this->page[5]))
                $this->checkone = $this->page[5];

            if (isset($this->page[6]))
                $this->checktwo = $this->page[6];
        }
        elseif (isset($this->page[3]) && $this->page[3] == 'map')
        {
            $title = i18n('Projects map');
            unset($this->listby);
        }
        else
        {
            $this->listby = 'all';
            $this->header = i18n('Browsing <strong>%s</strong> projects.');
            $title = i18n('Browsing projects');

            if (isset($this->page[3]))
                $this->checkone = $this->page[3];

            if (isset($this->page[4]))
                $this->checktwo = $this->page[4];
        }

        // Meta tags
        $this->metatags = array('title' => $title,
                                'feed'  => 'projects');
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct = array();

        $projects = getClass('projects.projects', $this->ct_db);

        // Browse a projects list
        if (isset($this->listby))
        {
            $construct['__tpl__'] = 'browse.tpl';

            // Select
            if (!empty($this->checkone) && in_array($this->checkone,
                array('name:asc', 'name:desc', 'date:asc', 'popularity:asc',
                      'popularity:desc', 'downloads:asc', 'downloads:desc')))
                $order = $this->checkone;
            elseif (!empty($this->checkone) && mb_ereg("^[0-9]+$", $this->checkone))
                $page = $this->checkone;

            if (!isset($order))
                $order = 'date:desc';

            if (!isset($page) && !empty($this->checktwo) &&
                mb_ereg("^[0-9]+$", $this->checktwo))
                $page = $this->checktwo;
            elseif (!isset($page))
                $page = FALSE; 

            $max = 10;
            if(!$page)
            {
                $start = 0;
                $page = 0;
            }
            else
                $start = ($page-1) * $max;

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

            if ($this->listby == 'all')
                $where = array('is_valid' => TRUE, 'is_private' => FALSE);
            elseif (in_array($this->listby, array('language', 'translation',
                                                  'system')))
                $where = array($field => array($this->keyword, 'LIKE'),
                               'is_valid' => TRUE,
                               'is_private' => FALSE);
            else
                $where = array($field => $this->keyword,
                               'is_valid' => TRUE,
                               'is_private' => FALSE);

            if ($this->listby != 'tags')
                $projects_list = $projects->getProjectsByWhere($where, $orderby,
                                   'LIMIT '.$start.','.$max, strtoupper($rule));
            else
                $projects_list = $projects->getProjectsByTag($this->keyword,
                                 $orderby, 'LIMIT '.$start.','.$max,
                                 strtoupper($rule));

            if ($this->listby != 'all')
                $link = '/'.$this->listby.'/'.$this->keyword.'/';
            else
               $link = '/';

            $construct['link'] = $link;

            $this->config = getClass('config', $this->ct_db);
            $overall = $this->config->get('projects', 'overall-popularity');

            $construct['subtitle'] = sprintf($this->header, $projects_list[0]);

            // Pagination
//            $i = 0;
//            $p_list = '';

            if ($this->listby != 'all' && !empty($this->keyword))
                $link = '/'.$this->listby.'/'.$this->keyword;
            else
                $link = '';

/*
            if($projects_list[0] > $max)
            {
                while($i < ($projects_list[0] / $max))
                {
                    if($i != $page)
                    {
                        $p_list .= '&nbsp;<a href="projects/browse'.$link;
                        if ($order != 'date:desc')
                            $p_list .= '/'.$order;
                        if ($i != 0)
                            $p_list .= '/'.($i + 1);
                        $p_list .= '">'.($i + 1).'</a>';
                    }
                    else
                    {
                        $p_list .= '&nbsp;<b>'.($i + 1).'</b>';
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
            */

            $pagination = generate_pagination($projects_list[0], $max, $page, 'projects/browse'.$link.(($order != 'date:desc') ? '/'.$order : '').'/');
            $write = $pagination[1]['write'];
            $total = $pagination[1]['total'];
            $p_list = $pagination[0];
            $p_infos = i18n('%(start)d → %(max)d of %(total)d',
                            array('start' => $write,
                                  'max'   => $total,
                                  'total' => $projects_list[0]));

            $construct['pagination'] = array('list' => $p_list,
                                             'infos' => $p_infos);

            $construct['orderby'] = $orderby;
            $construct['nb_prj'] = $projects_list[0];

            // Projects
            if ($projects_list[0] == 0)
            {
                $construct['noproject'] = i18n('No project found.');
            }
            else
            {
                $construct['projects'] = array();
                foreach ($projects_list[1] as $project)
                {
                    $name = htmlspecialchars($project['name']);
                    $dbname = htmlspecialchars($project['dbname']);
                    $logo = htmlspecialchars($project['logo']);
                    $text = htmlspecialchars($project['oneline']);
                    $website = htmlspecialchars($project['website']);
                    $downloads = $project['downloads'];
                    $category = $project['category'];
                    $popularity = $project['popularity'];
                    $date = mb_substr($project['date'], 0, 10);

                    $file = 'public/upload/projects/'.$dbname.'/'.$logo;
        
                    if ($logo == '!none!')
                        $logourl = 'public/images/icons/mimetypes/application-x-executable_big.png';
                    elseif (file_exists(CT_BASEDIR.'/'.$file))
                        $logourl = 'project/'.$dbname.'/upload/'.$logo;
                    else
                        $logourl = $logo;

                    $catarray = explode('-', $category);
                    $pjcat = '';
                    for ($j=0; $j<count($catarray); $j++)
                    {
                        if ($j == 0)
                            $cat = $catarray[$j];
                        else
                            $cat = $catarray[0].'-'.$catarray[$j];

                        $pjcat .= '<a href="projects/browse/category/'.$cat.'">'.$this->categories[$cat].'</a>';
                        if (count($catarray) > 1 && $j == 0)
                            $pjcat .= ' » ';
                    }

                    if ($overall > 0)
                        $pop = number_format(($popularity / $overall * 100), 2);
                    else
                        $pop = 0;

                    array_push($construct['projects'],
                                array('name'       => $name,
                                      'dbname'     => $dbname,
                                      'logourl'    => $logourl,
                                      'text'       => $text,
                                      'website'    => $website,
                                      'downloads'  => $downloads,
                                      'category'   => $category,
                                      'popularity' => $pop,
                                      'date'       => i18nDate($date, $this->lang),
                                      'categories' => $pjcat));
                }
            }

            if ($this->listby == 'category')
            {
                $construct['show_subcategories'] = TRUE;

                $base = explode('-', $this->keyword);
                $bigcat = $base[0].'-';

                $construct['cat_key'] = $base[0];
                $construct['cat_value'] = $this->categories[$base[0]];

                $construct['subcats'] = array();

                foreach ($this->categories as $subkey => $subvalue)
                    if (substr_count($subkey, $bigcat))
                        $construct['subcats'][$subkey] = $subvalue;
            }
            else
                $construct['show_subcategories'] = FALSE;
        }
        // Show the projects map
        elseif ($this->page[3] == 'map')
        {
            $construct['__tpl__'] = 'projectsmap.tpl';

            $construct['categories'] = array();
            $construct['licenses'] = array();
            $construct['languages'] = array();
            $construct['translation'] = array();

            // Categories
            require(CT_BASEDIR.'/inc/data/categories.php');
            asort ($categories);

            foreach ($categories as $key => $value)
            {
                $catarray = explode('-', $key);

                if (empty($catarray[1]))
                    $construct['categories'][$key] = $value;
            }

            // System
            $construct['systems'] = array(
                                     'posix' => 'POSIX (GNU/Linux, BSD, UNIX)',
                                     'bsd' => 'BSD (*BSD, Mac OS)',
                                     'msdos' => 'MS-DOS - Microsoft Windows',
                                     'others' => i18n('Others'),
                                     'all' => i18n('Platform independant'));

            // Licenses
            require(CT_BASEDIR.'/inc/data/licenses.php');
            asort ($licenses);

            foreach ($licenses as $key => $value)
                $construct['licenses'][$key] = $value;

            // Languages
            require(CT_BASEDIR.'/inc/data/language.php');
            asort ($language);

            foreach ($language as $key => $value)
                $construct['languages'][$key] = $value;

            // i18n
            require(CT_BASEDIR.'/inc/data/i18n.php');
            asort ($i18n);

            foreach ($i18n as $key => $value)
                $construct['translation'][$key] = $value;
        }

        return $construct;
    }
}
?>