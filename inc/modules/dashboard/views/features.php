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
           $id,
           $isprivate,
           $isvalid,
           $logo,
           $name,
           $popularity,
           $position,
           $project,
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
        if (!is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'feature') &&
            !is_level($_SESSION['id'], 'administrator', $this->ct_db))
            $this->error->displayError(i18n('Insufficient granted powers.'), 0);

        // Meta tags
        $this->metatags = array('title' => i18n('Edit a project - Dashboard'));
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if ($this->ct_session->isLogged())
        {
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'feature'))
            {
                if (isset($_POST['chk']))
                {
                    $has_deactivated = FALSE;
                    $nviews = array();
                    $views = array('statistics', 'timeline', 'download',
                                   'browse', 'bugs', 'roadmap', 'i18n', 'doc',
                                   'news', 'forum');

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

                    Header('Location: '.CT_BASEURL.'dashboard/features/'.$this->dbname);
                }
            }
        }

        deleteCacheVersion('/project/'.$this->dbname);
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'features.tpl';

        $construct['nick'] = htmlspecialchars($this->cuser->getNickname());
        $construct['prjname'] = $this->name;
        $construct['dbname'] = $this->dbname;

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