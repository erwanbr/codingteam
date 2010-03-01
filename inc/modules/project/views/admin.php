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

        if (empty($this->page[2]))
        {
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.CT_BASEURL.'projects');
            exit(); 
        }

        if (!mb_ereg("^[0-9a-z_-]+$", $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->userid = $this->project->getUserid();
        $this->scm = $this->project->getSCM();
        $this->features = $this->project->getFeatures();

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'admin');

        // Only project admins can see that
        $first = is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'version');
        $second = is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'project');

        if (!$first || !$second)
            $this->error->displayError(i18n('Insufficient granted powers.'), 0);

        // Meta tags
        $this->metatags = array('title' => i18n('Versions/Features - %(name)s', 
                                                array('name' => $this->name)),
                                'javascript' => 'public/projectadmins.js');

        $this->project_versions = getClass('project.versions', $this->ct_db);
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if ($this->ct_session->isLogged())
        {
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'version'))
            {
                if (isset($_POST['version-currentname']))
                {
                    $version = $this->ct_db->cleanentry($_POST['version-currentname'], TRUE);
                    $status = $this->ct_db->cleanentry($_POST['status'], TRUE);

                    if (!in_array($status, array('planned', 'development', 'testing', 'alpha', 'beta', 'stable', 'abandonned')))
                        exit('Error.');

                    $posid = 0;
                    if (isset($_POST['posid']))
                        if (!empty($_POST['posid']) && !is_numeric($_POST['posid']))
                            $this->form_error = i18n('A position identifier should be an integer.');
                        else
                            $posid = (int)$_POST['posid'];

                    if (!$this->form_error && $this->project_versions->versionExist($this->id, $version))
                    {
                        if (isset($_POST['delete']))
                            $this->project_versions->deleteVersion($this->id, $version);
                        else
                            $this->project_versions->editVersion($this->id, $version, $status, $posid);
                    }
                }
                elseif (isset($_POST['version']) && isset($_POST['status']))
                {
                    $projectid = $this->id;
                    $version = $this->ct_db->cleanentry($_POST['version'], TRUE);
                    $status = $this->ct_db->cleanentry($_POST['status'], TRUE);

                    if (!in_array($status, array('planned', 'development', 'testing', 'alpha', 'beta', 'stable', 'abandonned')))
                        exit('Error.');

                    if (!mb_ereg("^[0-9A-Za-z._-]+$", $version))
                        $this->form_error = i18n('No special characters in version number!');

                    if (!$this->form_error)
                        $this->project_versions->addVersion($projectid, $version, $status);
                }
            }

            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'project'))
            {
                if (isset($_POST['chk']))
                {
                    $has_deactivated = FALSE;
                    $nviews = array();
                    $views = array('screenshots', 'statistics', 'timeline',
                                   'download', 'browse', 'bugs', 'roadmap',
                                   'i18n', 'doc', 'news', 'forum', 'jabber');

                    foreach($_POST as $key => $value)
                        if (in_array($key, $views))
                            $nviews[$key] = TRUE;

                    foreach ($views as $view)
                        if (!array_key_exists($view, $nviews))
                            $has_deactivated = TRUE;

                    if ($has_deactivated)
                    {
                        $knviews = array_keys($nviews);
                        $features = implode('_', $knviews);
                    }
                    else
                        $features = '';

                    $this->project->setFeatures($features);

                    Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/admin');
                }
            }
        }

        deleteCacheVersion('/project/'.$this->dbname);
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'admin.tpl';

        $construct['_dbname'] = $this->dbname;

        // Project administration
        $construct['form_error'] = $this->form_error;

        // Versions
        $construct['available_status'] =
                                    array('planned'     => i18n('Planned'),
                                          'development' => i18n('Development'),
                                          'testing'     => i18n('Testing'),
                                          'alpha'       => i18n('Alpha'),
                                          'beta'        => i18n('Beta'),
                                          'stable'      => i18n('Stable'),
                                          'abandonned'  => i18n('Abandonned'));

        if ($this->project_versions->getLastVersion($this->id))
        {
            $construct['has_versions'] = TRUE;
            $construct['adm_versions'] = $this->project_versions->getVersions($this->id);
        }
        else
            $construct['has_versions'] = FALSE;

        // Features
        $xmlfile = CT_BASEDIR.'/inc/modules/project/infos.xml';
        $xmlmodule = simplexml_load_file($xmlfile);

        $construct['views'] = array();
        foreach ($xmlmodule->views->view as $view)
            $construct['views'][(string)$view['name']] = (bool)$view['active'];

        foreach ($construct['views'] as $key => $value)
        {
            if (!empty($this->features))
            {
                $exp = explode('_', $this->features);

                if (!in_array($key, $exp))
                    $construct['views'][$key] = FALSE;
            }
        }

        return $construct;
    }
}
?>