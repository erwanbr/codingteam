<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2014 Erwan Briand <erwan@codingteam.net>
//
//   This program is free software: you can redistribute it and/or modify it
//   under the terms of the GNU Affero General Public License as published by
//   the Free Software Foundation, version 3 only.
//
//   This program is distributed in the hope that it will be useful, but
//   WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY
//   or FITNESS FOR A PARTICULAR PURPOSE. See the GNU Affero General Public
//   License for more details.
//
//   You should have received a copy of the GNU Affero General Public License
//   along with this program. If not, see <http://www.gnu.org/licenses/>.

class View {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $categories,
           $checkone,
           $checktwo,
           $header,
           $keyword,
           $listby,
           $project;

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

        // Cleaning URL
        if (isset($this->page[1]) && $this->page[1] == 'api')
            array_pop($this->page);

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
                // Decode the raw tag first, then escape it for the page:
                // escaping before urldecode() let "%3Cscript%3E" through.
                $this->keyword = urldecode($this->page[4]);
                $html_tag = htmlspecialchars($this->keyword);
                $this->header = i18n('Browsing <strong>%d</strong> projects available related to <strong>%(tag)s</strong>.', array('tag' => str_replace('%', '%%', $html_tag)));
                $title = i18n('Browsing projects available related to %(tag)s', array('tag' => $html_tag));
                break;
            }

            if (isset($this->page[5]))
                $this->checkone = $this->page[5];

            if (isset($this->page[6]))
                $this->checktwo = $this->page[6];
        }
        else
        {
            $this->listby = 'all';
            $this->header = i18n('Browsing <strong>%s</strong> projects');
            $title = i18n('Projects list');

            if (isset($this->page[3]))
                $this->checkone = $this->page[3];

            if (isset($this->page[4]))
                $this->checktwo = $this->page[4];
        }

        // Meta tags
        $this->metatags = array('title'      => $title,
                                'feed'       => 'projects');
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    private function gatherContent()
    {
        $page_data = array();

        $news_limit = 5;
        $this->project = getClass('projects.projects', $this->ct_db);

        // Welcome message
        $staticpage = getStaticPage($this->ct_db, 'default');
        $users = getClass('users.user', $this->ct_db);
        if ($staticpage)
            $page_data['static'] = array('title' => $staticpage['title'],
                                         'content' => $staticpage['text']);
        else
            $page_data['static'] = FALSE;

        // Statisctics
        $nbu = i18nNumber($users->getUsersNumber(), $this->lang);
        $nbp = i18nNumber($this->project->countProjects(), $this->lang);

        $page_data['stats_projects'] = $nbp;
        $page_data['stats_users'] = $nbu;

        // Projects statistics
        $pr_commits = getClass('projects.commits', $this->ct_db);
        $pr_bugs = getClass('project.bugs', $this->ct_db);
        $pr_forum = getClass('project.forum', $this->ct_db);
        $pr_doc = getClass('project.doc', $this->ct_db);

        $page_data['stats_bugs'] = i18nNumber($pr_bugs->count(), $this->lang);
        $page_data['stats_ci'] = i18nNumber($pr_commits->count(), $this->lang);
        $page_data['stats_forum'] = i18nNumber($pr_forum->count(), $this->lang);
        $page_data['stats_doc'] = i18nNumber($pr_doc->count(), $this->lang);

        // Projects browsing
        $projects = $this->project;

        if (isset($this->listby))
        {
            // Select
            if (!empty($this->checkone) && in_array($this->checkone,
                array('name:asc', 'name:desc', 'date:asc', 'date:desc',
                      'downloads:asc', 'popularity:asc', 'downloads:desc')))
                $order = $this->checkone;
            elseif (!empty($this->checkone) && preg_match('/^[0-9]+$/D', $this->checkone))
                $page = $this->checkone;

            if (!isset($order))
                $order = 'popularity:desc';

            if (!isset($page) && !empty($this->checktwo) &&
                preg_match('/^[0-9]+$/D', $this->checktwo))
                $page = $this->checktwo;
            elseif (!isset($page))
                $page = FALSE;

            $max = 15;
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

            if ($this->listby == 'tags')
                $link = '/tags/'.htmlspecialchars(rawurlencode($this->keyword)).'/';
            elseif ($this->listby != 'all')
                $link = '/'.$this->listby.'/'.$this->keyword.'/';
            else
               $link = '/';

            $page_data['link'] = $link;

            $number = i18nNumber($projects_list[0], $this->lang);
            $page_data['subtitle'] = sprintf($this->header, $number);

            if ($this->listby == 'tags' && !empty($this->keyword))
                $link = '/tags/'.htmlspecialchars(rawurlencode($this->keyword));
            elseif ($this->listby != 'all' && !empty($this->keyword))
                $link = '/'.$this->listby.'/'.$this->keyword;
            else
                $link = '';

            $pagination = generate_pagination($projects_list[0], $max, $page, 'index/default/'.$link.(($order != 'date:desc') ? '/'.$order : '').'/');
            $write = $pagination[1]['write'];
            $total = $pagination[1]['total'];
            $p_list = $pagination[0];
            $p_infos = i18n('%(start)d → %(max)d of %(total)d',
                            array('start' => $write,
                                  'max'   => $total,
                                  'total' => $projects_list[0]));

            $page_data['pagination'] = array('list' => $p_list,
                                             'infos' => $p_infos);

            $page_data['orderby'] = $orderby;
            $page_data['nb_prj'] = $projects_list[0];

            // Projects
            $page_data['noproject'] = i18n('No project found.');
            if ($projects_list[0] > 0)
            {
                $page_data['projects'] = array();
                foreach ($projects_list[1] as $project)
                {
                    $name = htmlspecialchars($project['name']);
                    $dbname = htmlspecialchars($project['dbname']);
                    $logo = htmlspecialchars($project['logo']);
                    $text = htmlspecialchars($project['oneline']);
                    $website = htmlspecialchars($project['website']);
                    $downloads = $project['downloads'];
                    $category = $project['category'];
                    $date = mb_substr($project['date'], 0, 10);

                    $file = 'public/upload/projects/'.$dbname.'/'.$logo;

                    if ($logo == '!none!')
                        $logourl = 'public/images/icons/project-logo_128.png';
                    elseif (file_exists(CT_BASEDIR.'/'.$file))
                        $logourl = 'project/'.$dbname.'/upload/'.$logo;
                    else
                        $logourl = $logo;

                    $categories = array();
                    $catarray = explode('-', $category);
                    $pjcat = '';
                    for ($j=0; $j<count($catarray); $j++)
                    {
                        if ($j == 0)
                            $cat = $catarray[$j];
                        else
                            $cat = $catarray[0].'-'.$catarray[$j];

                        $pjcat .= '<a href="index/default/category/'.$cat.'">'.$this->categories[$cat].'</a>';
                        if (count($catarray) > 1 && $j == 0)
                            $pjcat .= ' » ';

                        array_push($categories, array(
                                   'URL'  => 'index/default/category/'.$cat,
                                   'code' => $cat,
                                   'name' => $this->categories[$cat]));
                    }

                    array_push($page_data['projects'],
                                array('name'       => $name,
                                      'dbname'     => $dbname,
                                      'logourl'    => $logourl,
                                      'text'       => $text,
                                      'website'    => $website,
                                      'downloads'  => i18nNumber($downloads, $this->lang),
                                      'category'   => $pjcat,
                                      'categories' => $categories,
                                      'date'       => i18nDate($date, $this->lang)));
                }
            }

            if ($this->listby == 'category')
            {
                $page_data['show_subcategories'] = TRUE;

                $base = explode('-', $this->keyword);
                $bigcat = $base[0].'-';

                $page_data['cat_key'] = $base[0];
                $page_data['cat_value'] = $this->categories[$base[0]];

                $page_data['subcats'] = array();

                foreach ($this->categories as $subkey => $subvalue)
                    if (substr_count($subkey, $bigcat))
                        $page_data['subcats'][$subkey] = $subvalue;
            }
            else
                $page_data['show_subcategories'] = FALSE;
        }

        return $page_data;
    }

    function showAPI()
    {
        $xml = new DOMDocument('1.0', 'utf-8');
        $openforge = $xml->createElement('openforge');
        $xml->appendChild($openforge);

        // Get page data
        $page_data = $this::gatherContent();

        // Append the forge info
        $version = file_get_contents(CT_BASEDIR.'/VERSION');
        $forge = $openforge->appendChild($xml->createElement('forge'));
        $forge->appendChild($xml->createElement('name', 'CodingTeam'));
        $forge->appendChild($xml->createElement('url', CT_BASEURL));
        $forge->appendChild($xml->createElement('version', $version));
        $forge->appendChild($xml->createElement('apiversion', '0.1'));

        // Welcome message
        if (is_array($page_data['static']))
        {
            $welcome = $openforge->appendChild($xml->createElement('welcome'));
            $welcome->appendChild($xml->createElement('title', $page_data['static']['title']));
            $welcome->appendChild($xml->createElement('message', $page_data['static']['content']));
        }

        // Forge statistics
        $statistics = $openforge->appendChild($xml->createElement('statistics'));
        $statistics->appendChild($xml->createElement('projects', $page_data['stats_projects']));
        $statistics->appendChild($xml->createElement('users', $page_data['stats_users']));
        $statistics->appendChild($xml->createElement('tasks', $page_data['stats_bugs']));
        $statistics->appendChild($xml->createElement('commits', $page_data['stats_ci']));
        $statistics->appendChild($xml->createElement('conversations', $page_data['stats_forum']));
        $statistics->appendChild($xml->createElement('documentations', $page_data['stats_doc']));

        // Projects browsing
        $projects = $openforge->appendChild($xml->createElement('projects'));
        foreach ($page_data['projects'] as $project)
        {
            $project_xml = $projects->appendChild($xml->createElement('project'));
            $project_xml->appendChild($xml->createElement('name', $project['name']));
            $project_xml->appendChild($xml->createElement('creation_date', $project['date']));
            $project_xml->appendChild($xml->createElement('downloads_total', $project['downloads']));
            $project_xml->appendChild($xml->createElement('image', CT_BASEURL.$project['logourl']));
            $project_xml->appendChild($xml->createElement('URL', CT_BASEURL.'project/'.$project['dbname']));
            $project_xml->appendChild($xml->createElement('description_text', $project['text']));
            $project_categories = $project_xml->appendChild($xml->createElement('categories'));
            foreach ($project['categories'] as $category)
            {
                $category_xml = $project_categories->appendChild($xml->createElement('category'));
                $category_xml->appendChild($xml->createElement('URL', CT_BASEURL.$category['URL']));
                $category_xml->appendChild($xml->createElement('code', $category['code']));
                $category_xml->appendChild($xml->createElement('name', $category['name']));
            }
        }






        // Show XML error
        $xml->formatOutput = TRUE;
        echo $xml->saveXML();
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'default.tpl';

        $page_data = $this::gatherContent();

        foreach ($page_data as $key => $value)
            $construct[$key] = $value;

        /* TODO: Delete or re-integrate ?
        // Latest news
        $a = 0;
        $news = getClass('project.news', $this->ct_db);
        $list = $news->getGlobalLastNews($news_limit * 2);
        $_news = array();
        for ($i=0; $i<count($list); $i++)
        {
            $this->project->load($list[$i]['projectid']);
            $project_dbname = htmlspecialchars($this->project->getDbname());
            $project_name = htmlspecialchars($this->project->getName());
            $project_logo = htmlspecialchars($this->project->getLogo());

            $valid = $this->project->getValidity();
            $private = $this->project->getPrivacy();

            if (!$valid || $private)
            {
                $this->project->unload();
                continue;
            }

            if ($a >= $news_limit)
            {
                $this->project->unload();
                break;
            }

            $user = getUser($list[$i]['authorid'], $this->ct_db);
            $user_name = htmlspecialchars($user->getNickname());

            $_new['link'] = 'project/'.$project_dbname.'/news/show/'.
                            $list[$i]['id'].'-'.
                            htmlspecialchars($list[$i]['link']);

            $_new['title'] = htmlspecialchars($list[$i]['title']);
            $_new['news'] = map_str(htmlspecialchars($list[$i]['title']), 73);
            $_new['news_full'] = htmlspecialchars($list[$i]['title']);

            require_once(CT_BASEDIR.'/inc/classes/textview.php');
            $textview = new Textview();

            $basetext = map_str($list[$i]['text'], 100);
            $txt = $textview->prepare($basetext, $list[$i]['allow_nl2br']);
            $_new['text'] = $txt;

            $_new['infos_a'] = i18n('Written by %(author)s',
                                     array('author' => '<a href="users/show/'.
                                           $user_name.'">'.$user_name.'</a>'));

            $_new['infos_b'] = i18nDate($list[$i]['datetime'],
                                        $this->lang, TRUE);

            $_new['project'] = 'project/'.$project_dbname;

            $fi = 'public/upload/projects/'.$project_dbname.'/'.$project_logo;
            if ($project_logo == '!none!')
                $_new['logourl'] = 'public/images/icons/project-logo_128.png';
            elseif (file_exists(CT_BASEDIR.'/'.$fi))
                $_new['logourl'] = 'project/'.$project_dbname.
                                   '/upload/'.$project_logo;
            else
                $_new['logourl'] = $project_logo;

            $_new['infos_date'] = i18nDate($list[$i]['datetime'], $this->lang);

            array_push($_news, $_new);
            $this->project->unload();

            $a ++;
        }
        $construct['news'] = $_news;
        */



        return $construct;
    }
}
?>
