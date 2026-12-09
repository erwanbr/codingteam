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
    public $baselang,
           $ct_db,
           $ct_session,
           $cuser,
           $dbname,
           $downloads,
           $features,
           $form_error,
           $i18n,
           $id,
           $isprivate,
           $isvalid,
           $logo,
           $name,
           $popularity,
           $position,
           $project,
           $project_i18n,
           $tags,
           $translations,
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
            $this->error->displayError(i18n('Project not found.'), 0);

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
        $this->translations = $this->project->getTranslations();

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'dashboard');

        // Only authorized project admins can see that
        if (!is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'translate') &&
            !is_level($_SESSION['id'], 'administrator', $this->ct_db))
            $this->error->displayError(i18n('Insufficient granted powers.'), 0);

        // i18n
        $this->project_i18n = getClass('project.i18n', $this->ct_db);
        $this->baselang = $this->project_i18n->getBaseLang($this->id);

        require_once(CT_BASEDIR.'/inc/data/i18n.php');
        $this->i18n = $i18n;

        // Meta tags
        $this->metatags = array('title' => i18n('Edit a project - Dashboard'));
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
                is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'translate'))
            {
                if (isset($_POST['type']) && ($_POST['type'] == 'import-pot' ||
                    $_POST['type'] == 'import-po'))
                {
                    $lang = $this->ct_db->cleanentry($_POST['lang'], TRUE);
                    if (!array_key_exists($lang, $this->i18n))
                        exit('Error.');

                    if ($_POST['type'] == 'import-pot')
                    {
                        $type = 'pot';

                        if ($this->baselang && $lang != $this->baselang)
                            $this->error->displayError(i18n('This lang is not your current base language.'), 0);
                    }
                    else
                    {
                        $type = 'po';

                        if ($this->baselang && $lang == $this->baselang)
                            $this->error->displayError(i18n('This lang is your current base language.'), 0);
                    }

                    $content_dir = CT_BASEDIR.'/public/upload/projects/'.$this->dbname.'/i18n/';
                    $tmp_file = $_FILES['file_upload']['tmp_name'];

                    if(!is_uploaded_file($tmp_file))
                        $this->form_error = i18n('File not found.');

                    if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['file_upload']['name']))
                        exit('Error: Unidentified error occurred.');

                    $filename = strtolower($_FILES['file_upload']['name']);

                    if (!is_dir($content_dir))
                        mkdir($content_dir, 0755);

                    if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                        $this->form_error = i18n('Error when trying to upload file.');

                    $pot = Gettext::import($content_dir.$filename);
                    $this->project_i18n->import($this->id, $pot, $lang, $type);

                    unlink($content_dir.$filename);
                    deleteCacheVersion('/project/'.$this->dbname.'/i18n', TRUE);
                }
                elseif (isset($_POST['type']) && ($_POST['type'] == 'export-po'))
                {
                    if (!isset($_POST['lang']))
                        $this->error->displayError(i18n('You have to select a language to export.'), 0);

                    $lang = $this->ct_db->cleanentry($_POST['lang'], TRUE);
                    if (!array_key_exists($lang, $this->i18n))
                        exit('Error.');

                    if ($this->baselang && $lang == $this->baselang)
                        $this->error->displayError(i18n('This lang is your current base language.'), 0);

                    $phpstruct = $this->project_i18n->export($this->id, $lang);
                    $po = Gettext::export($phpstruct, $lang, $this->name);
                    $name = $this->dbname.'-'.$lang.'.po';

                    Header('Content-Type: application/force-download');
                    Header('Content-Type: text/plain');
                    Header('Content-Disposition: attachment; filename="'.$name.'"');
                    echo $po;
                    exit();
                }
                elseif (isset($_POST['type']) && ($_POST['type'] == 'clear-db'))
                {
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                        is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'translate-reset'))
                    {
                        // Fuck yeah.
                        $this->project_i18n->clean($this->id);
                        deleteCacheVersion('/project/'.$this->dbname.'/i18n', TRUE);
                    }
                    else
                        $this->error->displayError(i18n('Insufficient granted powers.'), 0);
                }
            }
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'i18n.tpl';

        $construct['nick'] = htmlspecialchars($this->cuser->getNickname());
        $construct['prjname'] = $this->name;
        $construct['dbname'] = $this->dbname;

        $construct['langs'] = array();
        $i18n_list = explode(' ', $this->translations);
        foreach ($i18n_list as $lang)
            if (!empty($lang))
                $construct['langs'][$lang] = $this->i18n[$lang];

        $construct['exportlangs'] = array();
        foreach ($construct['langs'] as $key => $value)
            if ($this->baselang && $key != $this->baselang)
                $construct['exportlangs'][$key] = $value;

        $construct['form_error'] = $this->form_error;

        return $construct;
    }
}
?>