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

        if (empty($this->page[2]))
        {
            global $baseurl;
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.$baseurl.'projects');
            exit(); 
        }

        if (!ereg("^[0-9a-z_-]+$", $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0);

        $this->isvalid = $this->project->getValidity();
        if (!$this->isvalid)
            $this->error->displayError(i18n('This project have to be validated.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->downloads = $this->project->getDownloads();

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_versions = getClass('project.versions', $this->ct_db);
        $this->project_todo = getClass('project.todo', $this->ct_db);

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        if (empty($this->page[4]))
            $title = i18n('Todo list - %(name)s', array('name' => $this->name));
        elseif (!empty($this->page[4]) && ( $this->page[4] == 'add' || !empty($this->page[4]) && $this->page[4] == 'edit' ))
        {
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $title = i18n('Administration - Todo list - %(name)s', array('name' => $this->name));
                else
                    exit('Error.');
            else
                exit('Error.');
                
            if ($this->page[4] == 'edit')
            {
                $task = $this->project_todo->load($this->page[5]);
                if (!$task)
                    $this->error->displayError(i18n('Task not found.'), 0);

                $this->projectid = $this->project_todo->getProjectid();
                if ($this->projectid != $this->id)
                    $this->error->displayError(i18n('You cannot edit or delete a task that are not yours.'), 0);

                if (!empty($this->page[6]) && $this->page[6] == 'delete')
                {
                    $this->project_todo->deleteTask(); 
                    deleteCacheVersion('/project/'.$this->dbname.'/todo', TRUE);

                    global $baseurl;
                    Header('Location: '.$baseurl.'project/'.$this->dbname.'/todo/version/'.$this->project_todo->getVersion());
                }
            }
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'version')
        {
            if (!$this->project_versions->versionExist($this->id, $this->page[5]))
                exit('Error.');
            else
                $this->version = htmlspecialchars($this->page[5]);

            $title = i18n('Version %(version)s- Todo list - %(name)s',
                          array('version' => $this->version.' ',
                                'name' => $this->name
                         ));
        }

        $this->metatags = array('title'       => $title,
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Arrays
        $this->status = array('done' => i18n('Done'),
                              'todo' => i18n('Todo'),
                              'working' => i18n('Working')
                             );
        $this->versions = $this->project_versions->getVersions($this->id);
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
            {
                // Clean POST values
                foreach ($_POST as $key => $value)
                    if (!is_scalar($value))
                        exit('Error.');

                if (count($_POST) == 3 && isset($_POST['task']))
                {
                    $this->form_task = $this->ct_db->cleanentry($_POST['task'], TRUE);
                    $this->form_version = $this->ct_db->cleanentry($_POST['version'], TRUE);
                    $this->form_status = $this->ct_db->cleanentry($_POST['status'], TRUE);

                    if (!in_array($this->form_status, array_keys($this->status)))
                        exit('Error.');

                    if (!$this->project_versions->versionExist($this->id, $this->form_version))
                        exit('Error.');

                    if (empty($this->form_task))
                        exit('Error.');

                    $this->project_todo->addTask($this->id, array('version' => $this->form_version,
                                                                  'status' => $this->form_status,
                                                                  'task' => $this->form_task
                                                                 ));

                    deleteCacheVersion('/project/'.$this->dbname.'/todo', TRUE);

                    global $baseurl;
                    Header('Location: '.$baseurl.'project/'.$this->dbname.'/todo/version/'.$this->form_version);
                }
                elseif (count($_POST) == 4 && isset($_POST['action']) && $_POST['action'] === 'edit')
                {
                    $this->form_task = $this->ct_db->cleanentry($_POST['task'], TRUE);
                    $this->form_version = $this->ct_db->cleanentry($_POST['version'], TRUE);
                    $this->form_status = $this->ct_db->cleanentry($_POST['status'], TRUE);

                    if (!in_array($this->form_status, array_keys($this->status)))
                        exit('Error.');

                    if (!$this->project_versions->versionExist($this->id, $this->form_version))
                        exit('Error.');

                    if (empty($this->form_task))
                        exit('Error.');

                    $previous_version = $this->project_todo->getVersion();

                    $this->project_todo->setTask($this->form_task);
                    $this->project_todo->setVersion($this->form_version);
                    $this->project_todo->setStatus($this->form_status);

                    deleteCacheVersion('/project/'.$this->dbname.'/todo', TRUE);

                    global $baseurl;
                    Header('Location: '.$baseurl.'project/'.$this->dbname.'/todo/version/'.$this->form_version);
                }
            }
    }

    function showPage()
    {
        $available_status = array('planned' => i18n('Planned'),
                                  'development' => i18n('Development'),
                                  'testing' => i18n('Testing'),
                                  'alpha' => i18n('Alpha'),
                                  'beta' => i18n('Beta'),
                                  'stable' => i18n('Stable'),
                                  'abandonned' => i18n('Abandonned')
                                 );
        $colors = array('todo' => 'FAEBD7',
                        'working' => 'FFFACD',
                        'done' => 'C1FFC1'
                       );
        $this->maincontent .= '<h1>'.i18n('Todo list').'</h1>';

        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                $this->maincontent .= '<a href="project/'.$this->dbname.'/todo/add">'.i18n('Add a task to the todo list').'</a>';

        if (empty($this->page[4]))
        {
            $this->maincontent .= '<table style="padding-left: 10px;padding-top: 5px;margin-bottom: 10px;width: 65%;margin-left: auto;margin-right: auto;">
            <tr>';

            foreach ($colors as $state => $color)
                $this->maincontent .= '<td style="width: 0.7em;border: 1px #8e8e8e solid;background: #'.$color.';">&nbsp;</td>
                                       <td style="background: #fff;padding-right: 20px;">'.$this->status[$state].'</td>';

            $this->maincontent .= '</tr>
            </table>';

            $i = 0;
            while($i < count($this->versions))
            {
                $tasks = $this->project_todo->getTasksByVersion($this->id, $this->versions[$i]['version']);

                if (count($tasks) >= 1)
                {
                    $bg = $colors[$this->versions[$i]['status']];
                    $version = htmlspecialchars($this->versions[$i]['version']);
            
                    $this->maincontent .= '<h2><a href="project/'.$this->dbname.'/todo/version/'.$version.'">'.$version.'</a></h2>';

                    $total_tasks = $this->project_todo->countTasks($this->id, $version);
                    $todo_tasks = $this->project_todo->countTasksByStatus($this->id, 'todo', $this->versions[$i]['version']);
                    $working_tasks = $this->project_todo->countTasksByStatus($this->id, 'working', $this->versions[$i]['version']);
                    $done_tasks = $this->project_todo->countTasksByStatus($this->id, 'done', $this->versions[$i]['version']);

                    $total_tasks_percent = $total_tasks * 100 / $total_tasks;
                    $todo_tasks_percent = ($todo_tasks * 100 / $total_tasks);
                    $working_tasks_percent = ($working_tasks * 100 / $total_tasks);
                    $done_tasks_percent = ($done_tasks * 100 / $total_tasks);

                    $this->maincontent .= '
                    <div style="float: left;">
                      <div style="float: left;background: #'.$colors['done'].';width: '.(int)( $done_tasks_percent * 7 ).'px;height: 30px;border-top: 1px #8e8e8e solid;border-bottom: 1px #8e8e8e solid;border-left: 1px #8e8e8e solid;">&nbsp;</div>
                      <div style="float: left;background: #'.$colors['working'].';width: '.(int)( $working_tasks_percent * 7 ).'px;height: 30px;border-top: 1px #8e8e8e solid;border-bottom: 1px #8e8e8e solid;">&nbsp;</div>
                      <div style="float: left;background: #'.$colors['todo'].';width: '.(int)( $todo_tasks_percent * 7 ).'px;height: 30px;border-top: 1px #8e8e8e solid;border-bottom: 1px #8e8e8e solid;border-right: 1px #8e8e8e solid;">&nbsp;</div>
                    </div>

                    <div style="margin-top: 17px;">
                      <span style="padding-left: 20px;">'.(int)$done_tasks_percent.'%</span>
                    </div>

                    <div style="padding-top: 30px;margin-bottom: 30px;">'.i18n('%(done)s task(s) on %(total)s are marked as done.',
                                                                               array('done' => '<strong>'.$done_tasks.'</strong>',
                                                                                     'total' => '<strong>'.$total_tasks.'</strong>'
                                                                         )).'&nbsp;</div>';

                }

                $i ++;
            }
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'add')
        {
            $this->maincontent .= '<div class="adminbox"><h3>'.i18n('Add a task').'</h3>
            <form action="'.getURLbyTags($this->page).'" method="post">
            <p>
            
            <strong>'.i18n('Task: ').'<span style="color: red;">&nbsp;*</span></strong><br />
            <input type="text" name="task" style="margin-bottom: 5px;width: 200px;" /><br />

            <strong>'.i18n('Version: ').'<span style="color: red;">&nbsp;*</span></strong><br />&nbsp;<select name="version" style="margin-bottom: 8px;width: 205px;">';
            for ($i=0; $i<count($this->versions); $i++)
                $this->maincontent .= '<option value="'.$this->versions[$i]['version'].'">'.$this->versions[$i]['version'].' ('.$available_status[$this->versions[$i]['status']].')</option>';
            $this->maincontent .= '</select><br />

            <strong>'.i18n('Status: ').'<span style="color: red;">&nbsp;*</span></strong><br />&nbsp;<select name="status" style="margin-bottom: 8px;width: 205px;">';
            foreach ($this->status as $key => $value)
                $this->maincontent .= '<option value="'.$key.'">'.$value.'</option>';
            $this->maincontent .= '</select><br />

            <br /><input style="width: 200px;" class="submit" type="submit" value="'.i18n('Add this task').'" />
            </p>
            </form>
            </div>';
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'edit')
        {
            $this->maincontent .= '<div class="adminbox"><h3>'.i18n('Edit %(name)s', array('name' => htmlspecialchars($this->project_todo->getTask()))).'</h3>
            <form action="'.getURLbyTags($this->page).'" method="post">
            <input type="hidden" name="action" value="edit" />
            <p>
            
            <strong>'.i18n('Task: ').'<span style="color: red;">&nbsp;*</span></strong><br />
            <input type="text" name="task" style="margin-bottom: 5px;width: 200px;" value="';
            if (!empty($this->form_task))
                $this->maincontent .= htmlspecialchars($this->form_task);
            else
                $this->maincontent .= htmlspecialchars($this->project_todo->getTask());

            $this->maincontent .= '" /><br />

            <strong>'.i18n('Version: ').'<span style="color: red;">&nbsp;*</span></strong><br />&nbsp;<select name="version" style="margin-bottom: 8px;width: 205px;">';
            if (!empty($this->form_version))
                $editversion = $this->form_version;
            else
                $editversion = $this->project_todo->getVersion();

            for ($i=0; $i<count($this->versions); $i++)
            {
                $this->maincontent .= '<option value="'.$this->versions[$i]['version'].'"';

                if ($this->versions[$i]['version'] == $editversion)
                    $this->maincontent .= ' selected="selected"';

                $this->maincontent .= '>'.$this->versions[$i]['version'].' ('.$available_status[$this->versions[$i]['status']].')</option>';
            }
            $this->maincontent .= '</select><br />

            <strong>'.i18n('Status: ').'<span style="color: red;">&nbsp;*</span></strong><br />&nbsp;<select name="status" style="margin-bottom: 8px;width: 205px;">';
            if (!empty($this->form_status))
                $editstatus = $this->form_status;
            else
                $editstatus = $this->project_todo->getStatus();

            foreach ($this->status as $key => $value)
            {
                $this->maincontent .= '<option value="'.$key.'"';
                
                if ($key == $editstatus)
                    $this->maincontent .= ' selected="selected"';

                $this->maincontent .= '>'.$value.'</option>';
            }
            $this->maincontent .= '</select><br />

            <br /><input style="width: 200px;" class="submit" type="submit" value="'.i18n('Edit this task').'" />
            </p>
            </form>
            </div>
                            
            <div class="adminbox"><h3>'.i18n('Delete').'</h3>
            '.i18n('If you are sure of what you are doing, %(link)s to delete this task.',
                   array('link' => '<a href="project/'.$this->dbname.'/todo/edit/'.$this->page[5].'/delete">'.i18n('click here').'</a>'
                  )).'</div>';
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'version')
        {
            $tasks = $this->project_todo->getTasksByVersion($this->id, $this->version, 'ORDER BY status ASC, id DESC');

            $this->maincontent .= '<h2>'.$this->version.'</h2>
            <table style="width: 100%;">
              <thead>
                <tr>
                  <th style="width: 90%;">'.i18n('Task').'</th>
                  <th style="width: 10%;" class="center">'.i18n('Status').'</th>
                </tr>
              </thead>

              <tbody>';

            for ($i=0; $i<count($tasks); $i++)
            {
                if ($i & 1)
                    $bg = '#fff';
                else
                    $bg = '#f0f0f0';

                $this->maincontent .= '<tr>
                  <td style="background: '.$bg.';">'.htmlspecialchars($tasks[$i]['task']);

                if ($this->ct_session->isLogged())
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                        $this->maincontent .= ' - <a href="project/'.$this->dbname.'/todo/edit/'.$tasks[$i]['id'].'">'.i18n('Edit').'</a>';

                $this->maincontent .= '</td>
                  <td style="background: #'.$colors[$tasks[$i]['status']].'" class="center">'.$this->status[$tasks[$i]['status']].'</td>
                </tr>';
            }

            $this->maincontent .= '</tbody>
            </table>';
        }

        return $this->maincontent;
    }
}
?>
