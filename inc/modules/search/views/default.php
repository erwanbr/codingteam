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
                                'date' => i18n('Date'),
                                'content' => i18n('Content')
                               );

        $this->in_array = array('projects' => i18n('Projects'),
                                'projects-bugs' => i18n('Bugs'),
                                'projects-doc' => i18n('Documentation'),
                                'projects-downloads' => i18n('Downloads'),
                                'projects-forum' => i18n('Forum'),
                                'projects-news' => i18n('News'),
                                'projects-screenshots' => i18n('Screenshots'),
                                'projects-todo' => i18n('Todo list'),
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
                $this->keyword = $user->getId();
            }
        }

        // Protecting `in`
        if (!empty($this->in) && !array_key_exists($this->in, $this->in_array))
            exit('Error');
        elseif (empty($this->in))
            $this->in = 'projects';

        // Rules to associate as/in with real database structure
        $projects_dbrules = array('name' => array('name', 'dbname'),
                                  'author' => 'userid',
                                  'date' => 'date',
                                  'content' => array('oneline', 'text'),
                                  'db-table' => 'projects'
                                  );

        $projectsbugs_dbrules = array('name' => 'name',
                                      'author' => 'authorid',
                                      'date' => 'datetime',
                                      'content' => 'text',
                                      'db-table' => 'projects_bugs'
                                      );



        $projectsforum_dbrules = array('name' => 'projects_forum.title',
                                       'author' => '(projects_forum.registered_id OR projects_forum_answers.registered_id)',
                                       'date' => 'projects_forum.datetime OR projects_forum_answers.datetime',
                                       'content' => 'projects_forum.text OR projects_forum_answers.text',
                                       'db-table' => 'projects_forum, projects_forum_answers'
                                      );




        // Search in database
        if ($this->in == 'projects')
            $rules = $projects_dbrules;
        elseif ($this->in == 'projects-bugs')
            $rules = $projectsbugs_dbrules;

        elseif ($this->in == 'projects-forum')
            $rules = $projectsforum_dbrules;

        foreach ($rules as $key => $value)
            if ($this->as == $key)
            {
                if (is_array($value))
                {
                    foreach ($value as $field)
                        $where[$field] = $this->keyword;
                }
                else
                {
                    $where = array($value => $this->keyword);
                }
            }

        // Show by project/version
        if ($this->in != 'projects')
        {
            $sql = '';
            if (!empty($this->project))
            {
                $prjclass = getClass('projects.projects', $this->ct_db);
                if ($prjclass->load($this->project, 'dbname'))
                    $sql = 'AND `projectid` = "'.$prjclass->getId().'" ';
            }

            if (!empty($this->version))
            {
                $prjclass = getClass('projects.projects', $this->ct_db);
                if ($prjclass->load($this->project, 'dbname'))
                {
                    $vrnclass = getClass('project.versions', $this->ct_db);
                    if ($vrnclass->versionExist($prjclass->getId(), $this->version))
                        $sql = 'AND `version` = "'.$this->version.'" ';
                }
            }
        }

        if (!empty($this->keyword))
        {
            $this->search_results = $this->ct_db->like($rules['db-table'], $where, '*', $sql, 'OR');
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
        // Use $this->page[2] and search in projects and users as name
    }

    function treatForms()
    {
    }

    function showPage()
    {
        $this->maincontent .= '<h1>'.i18n('Search in CodingTeam').'</h1>
        <h2>'.i18n('Edit criterias').'</h2>
        <form action="'.getURLbyTags($this->page).'/" method="get">
        <table style="width: 50%;">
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
          <td style="padding-left: 10px;padding-bottom: 10px;border-bottom: 1px #ccc solid;"><input type="text" name="project" style="width: 50%;" value="'.((!empty($this->project)) ? htmlspecialchars($this->project) : '').'" />
          <strong>'.i18n('version: ').'</strong><input type="text" name="version" style="width: 20%;" value="'.((!empty($this->version)) ? htmlspecialchars($this->version) : '').'" /></td>
         </tr>
        </table>
        <p>
          <input type="submit" class="submit" value="'.i18n('Search').'" style="margin-top: 30px;width: 150px;" />
        </p>
        </form>
        <h2>'.i18n('Results').'</h2>';

        global $baseurl;
        foreach ($this->search_results as $result)
        {
            // Project
            if (isset($result['text']) && isset($result['name']) && isset($result['dbname']))
                $this->maincontent .= '<a href="project/'.htmlspecialchars($result['dbname']).'" style="font-size: 1.2em;color: #0000FF;">'.
                                      htmlspecialchars($result['name']).'</a><br /><span style="padding-left: 5px;">'.map_str(htmlspecialchars($result['text']), 200).
                                      '</span><br />
                                      <a href="project/'.htmlspecialchars($result['dbname']).'" style="color: #228B22;">'.$baseurl.'project/'.htmlspecialchars($result['dbname']).'</a>
                                      <br /><br />';


            // Project - Forum
            if (isset($result['title']) && isset($result['text']) && isset($result['id']))
                $this->maincontent .= '<a href="project/'.htmlspecialchars($result['dbname']).'" style="font-size: 1.2em;color: #0000FF;">'.
                                      htmlspecialchars($result['title']).'</a><br /><span style="padding-left: 5px;">'.map_str(htmlspecialchars($result['text']), 200).
                                      '</span><br />
                                      <a href="project/'.htmlspecialchars($result['dbname']).'" style="color: #228B22;">'.$baseurl.'project/'.htmlspecialchars($result['dbname']).'</a>
                                      <br /><br />';


        }

        return $this->maincontent;
    }
}
?>