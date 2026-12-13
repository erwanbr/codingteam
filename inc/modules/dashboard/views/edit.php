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
    public $config,
           $ct_db,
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
           $onedesc,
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
        $this->onedesc = htmlspecialchars($this->project->getOneline());

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'dashboard');

        // Only authorized project admins can see that
        if (!is_affiliation($_SESSION['id'], $this->id, $this->ct_db) &&
            !is_level($_SESSION['id'], 'administrator', $this->ct_db))
            $this->error->displayError(i18n('Insufficient granted powers.'), 0);

        $this->config = getClass('config', $this->ct_db);

        // Meta tags
        $this->metatags = array('title' => i18n('Edit a project - Dashboard'));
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
        $construct['__tpl__'] = 'edit.tpl';

        $construct['nick'] = htmlspecialchars($this->cuser->getNickname());
        $construct['prjname'] = $this->name;
        $construct['dbname'] = $this->dbname;

        $construct['_downloads'] = $this->downloads;
        $overall = $this->config->get('projects', 'overall-popularity');
        if ($overall > 0)
            $pop = number_format(($this->popularity / $overall * 100), 2);
        else
            $pop = 0;
        $construct['_popcon_pop'] = $pop;
        $construct['_popcon_pos'] = $this->position;

        $file = 'public/upload/projects/'.$this->dbname.'/'.$this->logo;
        if ($this->logo == '!none!' || $this->logo === '')
            $construct['logourl'] = 'public/images/icons/project-logo_128.png';
        elseif (file_exists(CT_BASEDIR.'/'.$file))
            $construct['logourl'] = 'project/'.$this->dbname.'/upload/'.$this->logo;
        else
            $construct['logourl'] = $this->logo;

        $construct['desc'] = $this->onedesc;

        $construct['_tags'] = array();
        $tags_list = preg_split('/[\s,]+/', $this->tags);
        for($i=0; $i<sizeof($tags_list); $i++)
            if (!empty($tags_list[$i]))
                array_push($construct['_tags'],
                           array(urlencode($tags_list[$i]),
                                 $tags_list[$i]));

        // The project at a glance, and the state of each section
        $count = function ($table) {
            $req = $this->ct_db->select($table, array('projectid' => $this->id), 'COUNT(*)');
            return (int)$req[0]['COUNT(*)'];
        };
        $construct['nb_versions'] = $count('projects_versions');
        $construct['nb_files'] = $count('projects_downloads');
        $construct['nb_news'] = $count('projects_news');
        $construct['nb_shots'] = $count('projects_screenshots');
        $construct['nb_admins'] = $count('projects_admins');
        $req = $this->ct_db->select('', '', 'COUNT(*) AS nb FROM projects_bugs WHERE projectid = '.
                                    (int)$this->id." AND status NOT IN ('resolved', 'rejected')");
        $construct['nb_bugs'] = (int)$req[0]['nb'];
        $construct['is_private'] = (bool)$this->isprivate;
        $construct['is_valid'] = (bool)$this->isvalid;
        $construct['features'] = $this->features;
        $construct['ui_lang'] = $this->lang;

        // The contributors
        $c = project_contributors($this->id, $this->ct_db, $this->lang, 8);
        $construct['contrib_total'] = i18nNumber($c['total'], $this->lang);
        $construct['contrib_people'] = $c['people'];
        $construct['contributors'] = $c['list'];
        $construct['contrib_others'] = $c['others'];

        return $construct;
    }
}
?>