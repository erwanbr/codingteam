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
    public $ct_db,
           $ct_session,
           $cuser,
           $dbname,
           $downloads,
           $features,
           $form_error,
           $id,
           $isprivate,
           $isvalid,
           $logo,
           $name,
           $popularity,
           $position,
           $project,
           $project_versions,
           $tags,
           $userid;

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

        // Security
        if (!$this->ct_session->isLogged())
            $this->error->displayError(i18n('Please log-in…'), 0);

        $this->cuser = getUser($_SESSION['id'], $this->ct_db);

        // Project
        if (!isset($this->page[3]) || !preg_match('/^[0-9a-z_-]+$/D', $this->page[3]))
            exit('Error.');

        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[3], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0, '404 Not Found');

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->userid = $this->project->getUserid();
        $this->features = $this->project->getFeatures();
        $this->logo = $this->project->getLogo();
        $this->downloads = $this->project->getDownloads();
        $this->popularity = $this->project->getPopularity();
        $this->position = $this->project->getPopularityPosition();
        $this->tags = htmlspecialchars($this->project->getTags());

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'dashboard');

        // Only authorized project admins can see that
        if (!is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'version') &&
            !is_level($_SESSION['id'], 'administrator', $this->ct_db))
            $this->error->displayError(i18n('Insufficient granted powers.'), 0);

        // Meta tags
        $this->metatags = array('title' => i18n('Edit a project - Dashboard'));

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

                    if (!preg_match('/^[0-9A-Za-z._-]+$/D', $version))
                        $this->form_error = i18n('No special characters in version number!');

                    if (!$this->form_error)
                        $this->project_versions->addVersion($projectid, $version, $status);
                }
            }
        }

        deleteCacheVersion('/project/'.$this->dbname);
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'versions.tpl';

        $construct['nick'] = htmlspecialchars($this->cuser->getNickname());
        $construct['prjname'] = $this->name;
        $construct['dbname'] = $this->dbname;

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

        $construct['colors'] = array('planned'     => 'AFEEEE',
                                     'development' => 'E0FFFF',
                                     'testing'     => 'FAEBD7',
                                     'alpha'       => 'EEE9BF',
                                     'beta'        => 'FFFACD',
                                     'stable'      => 'C1FFC1',
                                     'abandonned'  => 'EEE8AA');

        if ($this->project_versions->getLastVersion($this->id))
        {
            $construct['has_versions'] = TRUE;
            $construct['adm_versions'] = $this->project_versions->getVersions($this->id);
        }
        else
            $construct['has_versions'] = FALSE;

        return $construct;
    }
}
?>