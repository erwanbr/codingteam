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
        $this->metatags = array('title'       => i18n('Search'),
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Available criterias
        $this->as_array = array('name' => i18n('Name/Title'),
                                'author' => i18n('Author'),
                                'date' => i18n('Date <em>(Y-m-d H:i:s)</em>'),
                                'content' => i18n('Content')
                               );

        $this->in_array = array('projects' => i18n('Projects'),
                                'projects-bugs' => i18n('Bugs'),
                                'projects-doc' => i18n('Documentation'),
                                'projects-forum' => i18n('Forum'),
                                'projects-news' => i18n('News'),
                                'notepad' => i18n('Notepad'),
                                'users' => i18n('Users')
                                );

        // Retrieve all search criterias
        foreach ($_GET as $key => $value)
            if (!empty($_GET[$key]))
                $this->$key = $value;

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
        $dbrules['projects'] = array('name' => array('name', 'dbname'),
                                     'author' => 'userid',
                                     'date' => 'date',
                                     'content' => array('oneline', 'text'),
                                     'db-table' => 'projects'
                                    );

        $dbrules['projects-bugs'] = array('name' => 'name',
                                          'author' => 'authorid',
                                          'date' => 'datetime',
                                          'content' => 'text',
                                          'db-table' => 'projects_bugs'
                                          );

        $dbrules['projects-doc'] = array('name' => 'link',
                                          'author' => 'registered_id',
                                          'author_' => 'unregistered_nick',
                                          'date' => 'datetime',
                                          'content' => 'text',
                                          'db-table' => 'projects_doc'
                                          );

        $dbrules['projects-forum'] = array('name' => 'title',
                                           'author' => 'registered_id',
                                           'author_' => 'unregistered_nick',
                                           'date' => 'datetime',
                                           'content' => 'text',
                                           'db-table' => 'projects_forum'
                                          );

        $dbrules['projects-news'] = array('name' => 'title',
                                          'author' => 'authorid',
                                          'date' => 'datetime',
                                          'content' => 'text',
                                          'db-table' => 'projects_news'
                                          );

        $dbrules['notepad'] = array('name' => 'title',
                                    'author' => 'registered_id',
                                    'author_' => 'unregistered_nick',
                                    'date' => 'date',
                                    'content' => 'source',
                                    'db-table' => 'notepad'
                                   );

        $dbrules['users'] = array('name' => array('nickname', 'name', 'surname'),
                                  'author' => array('nickname', 'name', 'surname'),
                                  'date' => 'date',
                                  'content' => array('nickname', 'name', 'surname'),
                                  'db-table' => 'users'
                                 );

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
                    elseif (in_array($value.'_', $rules) && $this->as == 'author')
                        $where = array($value.'_' => array($this->keyword, 'LIKE'));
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
                    $sql .= 'AND `projectid` = "'.$prjclass->getId().'" ';
            }

            if (!empty($this->version) && !in_array($this->in, array('projects-doc', 'projects-forum', 'projects-news')))
            {
                $prjclass = getClass('projects.projects', $this->ct_db);
                if ($prjclass->load($this->project, 'dbname'))
                {
                    $vrnclass = getClass('project.versions', $this->ct_db);
                    if ($vrnclass->versionExist($prjclass->getId(), $this->version))
                        $sql .= 'AND `version` = "'.$this->version.'" ';
                }
            }
        }

        // Show newer before
        $sql .= 'ORDER BY '.$rules['date'].' DESC';

        // Retrieve the keyword if API
        if ($this->page[1] == 'api')
            $this->keyword = $this->page[3];

        if (!empty($this->keyword))
        {
            if (isset($_GET['max']))
                $max = $_GET['max'];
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

                $this->projects_results = $this->ct_db->select('projects', $p_where, '*', 'LIMIT 0, '.$max, 'OR');
                $this->users_results = $this->ct_db->select('users', $u_where, '*', 'LIMIT 0, '.$max, 'OR');
            }
            else
                $this->search_results = $this->ct_db->select($rules['db-table'], $where, '*', $sql.' LIMIT 0, '.$max, 'OR');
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
        global $basedir;
        global $baseurl;

        // Create the OpenForge document
        Header("Content-Type: application/xml; charset=utf-8");
        $xml = new DOMDocument('1.0', 'utf-8');
        $openforge = $xml->createElement('openforge');
        $xml->appendChild($openforge);

        // Append the forge info
        $forge = $openforge->appendChild($xml->createElement('forge'));
        $forge->appendChild($xml->createElement('name', 'CodingTeam'));
        $forge->appendChild($xml->createElement('url', $baseurl));
        $forge->appendChild($xml->createElement('version', file_get_contents($basedir.'/VERSION')));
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
                $usr->setAttribute('url', $baseurl.'users/show/'.$user['nickname']);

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
                $prj->setAttribute('url', $baseurl.'project/'.$project['dbname']);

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

    function showPage()
    {
        $this->maincontent .= '<h1>'.i18n('Search in CodingTeam').'</h1>
        <h2>'.i18n('Edit criterias').'</h2>
        <form action="'.getURLbyTags($this->page).'/" method="get">
        <table style="width: 72%;">
         <tr>
          <td style="width: 25%;border-right: 1px #ccc solid;"><strong>'.i18n('Search for:').'</strong></td>
          <td style="padding-left: 10px;"><input type="text" name="keyword" style="width: 95%" value="'.((!empty($this->keyword)) ? htmlspecialchars($this->keyword) : '').'" /></td>
         </tr>
         <tr>
          <td style="width: 25%;vertical-align: top;border-right: 1px #ccc solid;"><strong>'.i18n('As:').'</strong></td>
          <td style="padding-left: 10px;">';

        foreach ($this->as_array as $key => $value)
        {
            $this->maincontent .= '<label><input type="radio" name="as" value="'.$key.'"';

            if ($this->as == $key)
                $this->maincontent .= ' checked="checked"';

            $this->maincontent .= ' />&nbsp;'.$value.'</label><br />';
        }

        $this->maincontent .= '</td>
         <tr>
          <td style="width: 25%;vertical-align: top;border-right: 1px #ccc solid;"><strong>'.i18n('In:').'</strong></td>
          <td style="padding-left: 10px;">
            <select name="in" style="width: 95%;">';

        foreach ($this->in_array as $key => $value)
        {
            $this->maincontent .= '<option value="'.$key.'"';

            if ($this->in == $key)
                $this->maincontent .= ' selected="selected"';

            $this->maincontent .= '>';

            $explode = explode('-', $key);
            if (isset($explode[1]))
                $this->maincontent .= '&nbsp;&nbsp;';

            $this->maincontent .= $value.'</option>';
        }

        $this->maincontent .= '</select>
          </td>
         </tr>
         <tr>
          <td style="width: 25%;border-right: 1px #ccc solid;"><strong>'.i18n('Show by project:').'</strong></td>
          <td style="padding-left: 10px;"><input type="text" name="project" style="width: 50%;" value="'.((!empty($this->project)) ? htmlspecialchars($this->project) : '').'" />
          <strong>'.i18n('version: ').'</strong><input type="text" name="version" style="width: 20%;" value="'.((!empty($this->version)) ? htmlspecialchars($this->version) : '').'" /></td>
         </tr>

         <tr>
          <td style="width: 25%;border-right: 1px #ccc solid;"><strong>'.i18n('Results number:').'</strong></td>
          <td style="padding-left: 10px;padding-bottom: 10px;border-bottom: 1px #ccc solid;"><select name="max">
            <option value="20" '.( (isset($_GET['max']) && $_GET['max'] == 20) ? ' selected="selected"' : '').'>20</option>
            <option value="40" '.( (isset($_GET['max']) && $_GET['max'] == 40) ? ' selected="selected"' : '').'>40</option>
            <option value="60" '.( (isset($_GET['max']) && $_GET['max'] == 60) ? ' selected="selected"' : '').'>60</option>
            <option value="80" '.( (isset($_GET['max']) && $_GET['max'] == 80) ? ' selected="selected"' : '').'>80</option>
            <option value="100" '.( (isset($_GET['max']) && $_GET['max'] == 100) ? ' selected="selected"' : '').'>100</option>
            <option value="120" '.( (isset($_GET['max']) && $_GET['max'] == 120) ? ' selected="selected"' : '').'>120</option>
          </select></td>
         </tr>

        </table>
        <p>
          <input type="submit" class="submit" value="'.i18n('Search').'" style="margin-top: 30px;width: 150px;" />
        </p>
        </form>
        <p>&nbsp;</p>
        <h2>'.i18n('Results').'</h2>

        <table style="width: 100%;">
          <thead>
            <tr>
              <th colspan="2">'.$this->in_array[$this->in].'</th>
            </tr>
          </thead>
          <tbody>';

        if (!empty($this->keyword) && count($this->search_results) > 0)
        {
            $i = 0;
            foreach ($this->search_results as $result)
            {
                if ($i & 1)
                    $color = '#f0f0f0';
                else
                    $color = '#fff';

                if (isset($result['projectid']))
                {
                    $prjclass = getClass('projects.projects', $this->ct_db);
                    $prjclass->load($result['projectid']);
                    $dbname = htmlspecialchars($prjclass->getDbname());
                }

                switch ($this->in)
                {
                    case 'projects':
                        $this->maincontent .= '
                        <tr>
                          <td style="width: 20%;background-image: url(\'public/images/icons/mimetypes/package-x-generic.png\');background-repeat: no-repeat;padding-left: 20px;" class="current-td">
                            <a href="project/'.htmlspecialchars($result['dbname']).'" style="display: block;">
                              '.htmlspecialchars($result['name']).'
                            </a>
                          </td>
                          <td style="background-color: '.$color.';">
                            '.map_str(htmlspecialchars($result['oneline']), 120).'
                          </td>
                        </tr>';
                        break;

                    case 'projects-bugs':
                        $this->maincontent .= '
                        <tr>
                          <td style="width: 27%;background-image: url(\'public/images/icons/categories/preferences-system.png\');background-repeat: no-repeat;padding-left: 20px;" class="current-td">
                            <a href="project/'.$dbname.'/bugs/show/'.$result['id'].'" style="display: block;">
                              '.map_str(htmlspecialchars($result['name']), 42).'
                            </a>
                          </td>
                          <td style="background-color: '.$color.';">
                            '.map_str(htmlspecialchars($result['text']), 120).'
                          </td>
                        </tr>';
                        break;

                    case 'projects-doc':
                        $this->maincontent .= '
                        <tr>
                          <td style="width: 16%;background-image: url(\'public/images/icons/apps/accessories-dictionary.png\');background-repeat: no-repeat;padding-left: 20px;" class="current-td">
                            <a href="project/'.$dbname.'/doc/'.htmlspecialchars($result['link']).':'.convertDate(
                            $result['datetime'], 'datetime', 'timestamp').'" style="display: block;">
                              '.map_str(htmlspecialchars($result['link']), 20).'
                            </a>
                          </td>
                          <td style="background-color: '.$color.';">
                            '.map_str(htmlspecialchars($result['log']), 120).'
                          </td>
                        </tr>';
                        break;

                    case 'projects-forum':
                        $this->maincontent .= '
                        <tr>
                          <td style="width: 27%;background-image: url(\'public/images/icons/actions/mail-reply-all.png\');background-repeat: no-repeat;padding-left: 20px;" class="current-td">
                            <a href="project/'.$dbname.'/forum/show/'.$result['id'].'" style="display: block;">
                              '.map_str(htmlspecialchars($result['title']), 42).'
                            </a>
                          </td>
                          <td style="background-color: '.$color.';">
                            '.map_str(htmlspecialchars($result['text']), 120).'
                          </td>
                        </tr>';
                        break;

                    case 'projects-news':
                        $this->maincontent .= '
                        <tr>
                          <td style="width: 27%;background-image: url(\'public/images/icons/apps/accessories-dictionary.png\');background-repeat: no-repeat;padding-left: 20px;" class="current-td">
                            <a href="project/'.$dbname.'/news/show/'.$result['id'].'-'.$result['link'].'" style="display: block;">
                              '.map_str(htmlspecialchars($result['title']), 42).'
                            </a>
                          </td>
                          <td style="background-color: '.$color.';">
                            '.map_str(htmlspecialchars($result['text']), 120).'
                          </td>
                        </tr>';
                        break;

                    case 'notepad':
                        $this->maincontent .= '
                        <tr>
                          <td style="width: 20%;background-image: url(\'public/images/icons/actions/edit-paste.png\');background-repeat: no-repeat;padding-left: 20px;" class="current-td">
                            <a href="paste/show/'.$result['id'].'" style="display: block;">
                              '.map_str(htmlspecialchars($result['title']), 32).'
                            </a>
                          </td>
                          <td style="background-color: '.$color.';">
                            '.map_str(htmlspecialchars($result['source']), 120).'
                          </td>
                        </tr>';
                        break;

                    case 'users':
                        $this->maincontent .= '
                        <tr>
                          <td style="width: 20%;background-image: url(\'public/images/icons/stock/generic/stock_people.png\');background-repeat: no-repeat;padding-left: 20px;" class="current-td">
                            <a href="users/show/'.htmlspecialchars($result['nickname']).'" style="display: block;">
                              '.htmlspecialchars($result['nickname']).'
                            </a>
                          </td>
                          <td style="background-color: '.$color.';">
                            '.htmlspecialchars($result['name']).' '.htmlspecialchars($result['surname']).'
                          </td>
                        </tr>';
                        break;
                }

                $i ++;
            }
        }
        else
        {
            $this->maincontent .= '
            <tr>
              <td colspan="2">&nbsp;'.i18n('No results.').'</td>
            </tr>';
        }

        $this->maincontent .= '
          </tbody>
        </table>';

        if (!empty($this->keyword))
        {
            // OpenForge - external search
            $this->config = getClass('config', $this->ct_db);
            if (in_array($this->in, array('projects', 'users')) && $this->config->get('openforge', 'esearch-active'))
            {
                $this->maincontent .= '<p>&nbsp;</p>
                <h2>'.i18n('External results').'</h2>
                <table style="width: 100%;">
                  <thead>
                    <tr>
                      <th colspan="2">'.$this->in_array[$this->in].'</th>
                    </tr>
                  </thead>
                  <tbody>';

                $servers_list = $this->config->get('openforge', 'esearch-servers');

                if (!empty($servers_list))
                {
                    if (strstr($servers_list, ';'))
                        $servers = explode(';', $servers_list);
                    else
                        $servers = array($servers_list);

                    foreach ($servers as $server)
                    {
                        $this->maincontent .= '
                        <tr>
                          <td colspan="2" style="background-color: #f4f4f4;">
                            <ul>
                              <li>'.i18n('Results from <strong>%(server)s</strong>:', array('server' => $server)).'</li>
                            </ul>
                          </td>
                        </tr>';

                        // Max
                        if (!isset($_GET['max']))
                            $max = 20;
                        elseif (in_array($_GET['max'], array(20, 40, 60, 80, 100, 120)))
                            $max = $_GET['max'];
                        else
                            $max = 20;

                        // Load the XML file for search results
                        error_reporting(0);
                        $xml = simplexml_load_file($server.'search/'.$this->keyword);
                        $nb = 0;

                        // Select path
                        if ($this->in == 'projects')
                        {
                            $path = $xml->search->projects->project;

                            if (isset($xml->search->projects))
                                $nb = count($xml->search->projects->children());
                        }
                        else
                        {
                            $path = $xml->search->users->user;

                            if (isset($xml->search->users))
                                $nb = count($xml->search->users->children());
                        }

                        $i = 0;
                        if ($nb > 0)
                        {
                            foreach ($path as $element)
                            {
                                if ($i > $max)
                                    break;

                                $attributes = $element->attributes();

                                if ($this->in == 'projects')
                                    $this->maincontent .= '
                                    <tr>
                                      <td style="width: 20%;background-image: url(\'public/images/icons/mimetypes/package-x-generic.png\');background-repeat: no-repeat;padding-left: 20px;" class="current-td">
                                        <a href="'.$attributes->url.'" style="display: block;">
                                          '.htmlspecialchars($attributes->title).'
                                        </a>
                                      </td>
                                      <td>'.htmlspecialchars($attributes->title).'</td>
                                    </tr>';
                                else
                                    $this->maincontent .= '
                                    <tr>
                                      <td style="width: 20%;background-image: url(\'public/images/icons/stock/generic/stock_people.png\');background-repeat: no-repeat;padding-left: 20px;" class="current-td">
                                        <a href="'.$attributes->url.'" style="display: block;">
                                          '.htmlspecialchars($attributes->nickname).'
                                        </a>
                                      </td>
                                      <td>
                                        '.htmlspecialchars($attributes->firstname).' '.htmlspecialchars($attributes->lastname).'
                                      </td>
                                    </tr>';

                                $i ++;
                            }
                        }
                        else
                            $this->maincontent .= '
                            <tr>
                              <td colspan="2">&nbsp;'.i18n('No results.').'</td>
                            </tr>';
                    }
                }

                $this->maincontent .= '
                  </tbody>
                </table>';

            }

        } 

        return $this->maincontent;
    }
}
?>