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
    public $as,
           $as_array,
           $in,
           $in_array,
           $keyword,
           $max,
           $previous_keyword,
           $project,
           $projects_results,
           $search_results,
           $users_results,
           $version;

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

        // Meta tags
        $this->metatags = array('title' => i18n('Search'));

        // Available criterias
        $this->as_array = array('name' => i18n('Name/Title'),
                                'author' => i18n('Author'),
                                'date' => i18n('Date <em>(Y-m-d H:i:s)</em>'),
                                'content' => i18n('Content'));

        $this->in_array = array('projects' => i18n('Projects'),
                                'projects-bugs' => i18n('Bugs'),
                                'projects-doc' => i18n('Documentation'),
                                'projects-forum' => i18n('Forum'),
                                'projects-news' => i18n('News'),
                                'notepad' => i18n('Notepad'),
                                'users' => i18n('Users'));

        // Retrieve all search criterias
        $this->keyword = $_GET['keyword'] ?? '';
        $this->in = $_GET['in'] ?? '';

        foreach (array('as', 'project', 'version', 'max') as $key)
            if (!empty($_GET[$key]))
                $this->$key = $_GET[$key];
            else
                $this->$key = '';

        // Protecting `as`
        if (!empty($this->as) && !array_key_exists($this->as, $this->as_array))
            exit('Error');
        elseif (empty($this->as))
            $this->as = 'name';

        // Change $this->keyword if $this->as == author
        if ($this->as == 'author')
        {
            $user = getUser($this->keyword, $this->ct_db, 'nickname');
            if ($user)
            {
                $this->previous_keyword = $this->keyword; 
                $this->keyword = (int)$user->getId();
            }
        }

        // Protecting `in`
        if (!empty($this->in) && !array_key_exists($this->in, $this->in_array))
            exit('Error');
        elseif (empty($this->in))
            $this->in = 'projects';

        // Rules to associate as/in with real database structure
        $dbrules['projects'] = array('name'     => array('name', 'dbname'),
                                     'author'   => 'userid',
                                     'date'     => 'date',
                                     'content'  => array('oneline', 'text'),
                                     'db-table' => 'projects');

        $dbrules['projects-bugs'] = array('name'     => 'name',
                                          'author'   => 'registered_id',
                                          'author_'  => 'unregistered_nick',
                                          'date'     => 'datetime',
                                          'content'  => 'text',
                                          'db-table' => 'projects_bugs');

        $dbrules['projects-doc'] = array('name'      => 'link',
                                          'author'   => 'registered_id',
                                          'author_'  => 'unregistered_nick',
                                          'date'     => 'datetime',
                                          'content'  => 'text',
                                          'db-table' => 'projects_doc');

        $dbrules['projects-forum'] = array('name'     => 'title',
                                           'author'   => 'registered_id',
                                           'author_'  => 'unregistered_nick',
                                           'date'     => 'datetime',
                                           'content'  => 'text',
                                           'db-table' => 'projects_forum');

        $dbrules['projects-news'] = array('name'     => 'title',
                                          'author'   => 'authorid',
                                          'date'     => 'datetime',
                                          'content'  => 'text',
                                          'db-table' => 'projects_news');

        $dbrules['notepad'] = array('name'     => 'title',
                                    'author'   => 'registered_id',
                                    'author_'  => 'unregistered_nick',
                                    'date'     => 'date',
                                    'content'  => 'source',
                                    'db-table' => 'notepad');

        $dbrules['users'] = array('name' => array('nickname', 'name', 'surname'),
                            'author' => array('nickname', 'name', 'surname'),
                            'date' => 'date',
                            'content' => array('nickname', 'name', 'surname'),
                            'db-table' => 'users');

        // Search in database
        $rules = $dbrules[$this->in];

        foreach ($rules as $key => $value)
            if ($this->as == $key)
            {
                if (is_array($value))
                {
                    foreach ($value as $field)
                        $where[$field] = array($this->keyword, 'LIKE');
                }
                else
                {
                    if (is_int($this->keyword))
                        $where = array($value => $this->keyword);
                    elseif (in_array($value.'_', $rules) &&
                            $this->as == 'author')
                        $where = array($value.'_' => array($this->keyword,
                                                           'LIKE'));
                    else
                        $where = array($value => array($this->keyword, 'LIKE'));
                }
            }

        // Show by project/version
        $sql = '';
        if (!in_array($this->in, array('projects', 'users')))
        {
            if (!empty($this->project))
            {
                $prjclass = getClass('projects.projects', $this->ct_db);
                if ($prjclass->load($this->project, 'dbname'))
                    $sql .= 'AND `projectid` = '.(int)$prjclass->getId().' ';
            }

            if (!empty($this->version) && !in_array($this->in,
                array('projects-doc', 'projects-forum', 'projects-news')))
            {
                $prjclass = getClass('projects.projects', $this->ct_db);
                if ($prjclass->load($this->project, 'dbname'))
                {
                    $vrnclass = getClass('project.versions', $this->ct_db);
                    if ($vrnclass->versionExist($prjclass->getId(),
                                                $this->version))
                        $sql .= 'AND `version` = '.
                                $this->ct_db->dbclass->quote($this->version).' ';
                }
            }
        }

        // Don't show not yet validated projects
        if ($this->in == 'projects')
            $sql .= 'AND is_valid = 1 AND is_private = 0 ';

        // Don't show bugs, docs, forums or news of private or not yet
        // validated projects
        if (in_array($this->in, array('projects-bugs', 'projects-doc',
                                      'projects-forum', 'projects-news')))
            $sql .= 'AND `projectid` IN (SELECT `id` FROM `projects` '.
                    'WHERE is_valid = 1 AND is_private = 0) ';

        // Show newer before
        $sql .= 'ORDER BY '.$rules['date'].' DESC';

        // Retrieve the keyword if API
        if ($this->page[1] == 'api')
            $this->keyword = $this->page[3];

        if (!empty($this->keyword))
        {
            // Never concatenate the raw value into the SQL request
            if (isset($_GET['max']) && in_array($_GET['max'], array('20', '40',
                '60', '80', '100', '120'), TRUE))
                $max = (int)$_GET['max'];
            else
                $max = 20;

            // API or not
            if ($this->page[1] == 'api')
            {
                $p_where = array('name' => array($this->keyword, 'LIKE'),
                                 'dbname' => array($this->keyword, 'LIKE')
                                );
                $u_where = array('nickname' => array($this->keyword, 'LIKE'),
                                 'name' => array($this->keyword, 'LIKE'),
                                 'surname' => array($this->keyword, 'LIKE')
                                );

                $this->projects_results = $this->ct_db->select('projects',
                                        $p_where, '*', 'AND is_valid = 1 AND '.
                                        'is_private = 0 LIMIT 0, '.$max, 'OR');
                $this->users_results = $this->ct_db->select('users',
                                        $u_where, '*', 'LIMIT 0, '.$max, 'OR');
            }
            else
                $this->search_results = $this->ct_db->select($rules['db-table'],
                                    $where, '*', $sql.' LIMIT 0, '.$max, 'OR');
        }

        // Show the real nickname to user
        if (isset($this->previous_keyword))
            $this->keyword = $this->previous_keyword;
    }

    function showFeed()
    {
    }

    function showAPI()
    {
        // Create the OpenForge document
        Header("Content-Type: application/xml; charset=utf-8");
        $xml = new DOMDocument('1.0', 'utf-8');
        $openforge = $xml->createElement('openforge');
        $xml->appendChild($openforge);

        $version = file_get_contents(CT_BASEDIR.'/VERSION');

        // Append the forge info
        $forge = $openforge->appendChild($xml->createElement('forge'));
        $forge->appendChild($xml->createElement('name', 'CodingTeam'));
        $forge->appendChild($xml->createElement('url', CT_BASEURL));
        $forge->appendChild($xml->createElement('version', $version));
        $forge->appendChild($xml->createElement('apiversion', '0.1'));

        // Append the results sended by the module
        $search = $xml->createElement('search');

        // Users
        if (count($this->users_results) > 0)
        {
            $users = $xml->createElement('users');

            rsort($this->users_results);
            foreach ($this->users_results as $user)
            {
                $usr = $xml->createElement('user');

                $usr->setAttribute('nickname', $user['nickname']);
                $usr->setAttribute('firstname', $user['name']);
                $usr->setAttribute('lastname', $user['surname']);
                $usr->setAttribute('url', CT_BASEURL.'users/show/'.
                                          $user['nickname']);

                $users->appendChild($usr);
            }

            $search->appendChild($users);
        }

        // Projects
        if (count($this->projects_results) > 0)
        {
            $projects = $xml->createElement('projects');

            rsort($this->projects_results);
            foreach ($this->projects_results as $project)
            {
                $prj = $xml->createElement('project');

                $prj->setAttribute('name', $project['dbname']);
                $prj->setAttribute('title', $project['name']);
                $prj->setAttribute('url', CT_BASEURL.'project/'.
                                          $project['dbname']);

                $projects->appendChild($prj);
            }

            $search->appendChild($projects);
        }

        $openforge->appendChild($search);

        // Show the result
        $xml->formatOutput = TRUE;
        echo $xml->saveXML();
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'default.tpl';

        $construct['as_array'] = $this->as_array;
        $construct['in_array'] = $this->in_array;
        $construct['as'] = $this->as;
        $construct['in'] = $this->in;
        $construct['keyword'] = $this->keyword;
        $construct['project'] = $this->project;
        $construct['version'] = $this->version;
        $construct['max'] = ((isset($_GET['max']) && in_array($_GET['max'], array('20', '40', '60', '80', '100', '120'), TRUE)) ? (int)$_GET['max'] : 20);

        $results = array();
        if (!empty($this->keyword) && count($this->search_results) > 0)
        {
            $construct['has_results'] = TRUE;

            foreach ($this->search_results as $result)
            {
                $prjname = '';
                if (isset($result['projectid']))
                {
                    $prjclass = getClass('projects.projects', $this->ct_db);
                    $prjclass->load($result['projectid']);
                    $dbname = htmlspecialchars($prjclass->getDbname());
                    $prjname = htmlspecialchars($prjclass->getName());
                }
                $count_before = count($results);

                switch ($this->in)
                {
                    case 'projects':
                        $re = array('width' => 27,
                                    'image' => 'public/images/icons/project-homepage.png',
                                    'link' => 'project/'.htmlspecialchars($result['dbname']),
                                    'name' => htmlspecialchars($result['name']),
                                    'text' => map_str(htmlspecialchars($result['oneline']), 120));
                        array_push($results, $re);
                        break;

                    case 'projects-bugs':
                        $re = array('width' => 27,
                                    'image' => 'public/images/icons/project-bug.png',
                                    'link' => 'project/'.$dbname.'/bugs/show/'.$result['id'],
                                    'name' => map_str(htmlspecialchars($result['name']), 42),
                                    'text' => map_str(htmlspecialchars($result['text']), 120));
                        array_push($results, $re);
                        break;

                    case 'projects-doc':
                        $re = array('width' => 16,
                                    'image' => 'public/images/icons/project-documentation.png',
                                    'link' => 'project/'.$dbname.'/doc/'.htmlspecialchars($result['link']).':'.
                                              convertDate($result['datetime'], 'datetime', 'timestamp'),
                                    'name' => map_str(htmlspecialchars($result['link']), 20),
                                    'text' => map_str(htmlspecialchars($result['log']), 120));
                        array_push($results, $re);
                        break;

                    case 'projects-forum':
                        $re = array('width' => 27,
                                    'image' => 'public/images/icons/project-forum.png',
                                    'link' => 'project/'.$dbname.'/forum/show/'.$result['id'],
                                    'name' => map_str(htmlspecialchars($result['title']), 42),
                                    'text' => map_str(htmlspecialchars($result['text']), 120));
                        array_push($results, $re);
                        break;

                    case 'projects-news':
                        $re = array('width' => 27,
                                    'image' => 'public/images/icons/project-news.png',
                                    'link' => 'project/'.$dbname.'/news/show/'.$result['id'],
                                    'name' => map_str(htmlspecialchars($result['title']), 42),
                                    'text' => map_str(htmlspecialchars($result['text']), 120));
                        array_push($results, $re);
                        break;

                    case 'notepad':
                        $re = array('width' => 20,
                                    'image' => 'public/images/icons/paste.png',
                                    'link' => 'paste/show/'.$result['id'],
                                    'name' => map_str(htmlspecialchars($result['title']), 32),
                                    'text' => map_str(htmlspecialchars($result['source']), 120));
                        array_push($results, $re);
                        break;

                    case 'users':
                        $re = array('width' => 20,
                                    'image' => 'public/images/icons/user-profile.png',
                                    'link' => 'users/show/'.htmlspecialchars($result['nickname']),
                                    'name' => htmlspecialchars($result['nickname']),
                                    'text' => htmlspecialchars($result['name']).' '.htmlspecialchars($result['surname']));
                        array_push($results, $re);
                        break;
                }

                // The project and the date of the result, for the page
                if (count($results) > $count_before)
                {
                    $datefield = array('projects' => 'date', 'notepad' => 'date', 'users' => 'date');
                    $datefield = $datefield[$this->in] ?? 'datetime';
                    $results[count($results) - 1]['project'] = $prjname;
                    $results[count($results) - 1]['date'] = (empty($result[$datefield]) ? '' :
                        i18nDate(mb_substr($result[$datefield], 0, 10), $this->lang));
                }
            }

            $construct['results'] = $results;
        }
        else
        {
            $construct['results'] = array();
            $construct['has_results'] = FALSE;
        }

        /* External search.
         * The next code implements external search based on the OpenForge
         * API version 0.1. You should take a look at http://openforge.info
         */
        $construct['external_search'] = FALSE;
        if (!empty($this->keyword))
        {
            // OpenForge - external search
            $config = getClass('config', $this->ct_db);
            if (in_array($this->in, array('projects', 'users')) &&
                $config->get('openforge', 'esearch-active'))
            {
                $construct['external_search'] = TRUE;

                $servers_list = $config->get('openforge', 'esearch-servers');

                if (!empty($servers_list))
                {
                    if (strstr($servers_list, ';'))
                        $servers = explode(';', $servers_list);
                    else
                        $servers = array($servers_list);

                    $construct['external_servers'] = array();

                    foreach ($servers as $server)
                    {
                        $array = array('name' => $server);

                        // Max
                        if (!isset($_GET['max']))
                            $max = 20;
                        elseif (in_array($_GET['max'], array(20, 40, 60,
                                                             80, 100, 120)))
                            $max = $_GET['max'];
                        else
                            $max = 20;

                        // Load the XML file for search results
                        $xml = simplexml_load_file($server.'search/'.
                                                   $this->keyword);
                        $nb = 0;

                        // Search a project
                        if ($this->in == 'projects')
                        {
                            $path = $xml->search->projects->project;

                            if (isset($xml->search->projects))
                                $nb = count($xml->search->projects->children());
                        }
                        // Search an user
                        else
                        {
                            $path = $xml->search->users->user;

                            if (isset($xml->search->users))
                                $nb = count($xml->search->users->children());
                        }

                        $array['results'] = array();

                        $i = 0;
                        if ($nb > 0)
                        {
                            foreach ($path as $element)
                            {
                                if ($i > $max)
                                    break;

                                $attributes = $element->attributes();

                                if ($this->in == 'projects')
                                    array_push($array['results'], array(
                                    'image' => 'public/images/icons/project-homepage.png',
                                    'link' => htmlspecialchars($attributes->url),
                                    'name' => htmlspecialchars($attributes->title),
                                    'text' => htmlspecialchars($attributes->title)));
                                else
                                    array_push($array['results'], array(
                                    'image' => 'public/images/icons/user-profile.png',
                                    'link' => htmlspecialchars($attributes->url),
                                    'name' => htmlspecialchars($attributes->nickname),
                                    'text' => htmlspecialchars($attributes->firstname).' '.htmlspecialchars($attributes->lastname)));

                                $i ++;
                            }
                        }

                        $array['nb'] = $nb;
                        array_push($construct['external_servers'], $array);
                    }
                }
            }
        }

        return $construct;
    }
}
?>