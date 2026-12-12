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
           $notice,
           $project_i18n,
           $repository,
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

        require_once(CT_BASEDIR.'/inc/modules/project/models/i18n.php');
        require_once(CT_BASEDIR.'/inc/modules/project/templates/translations-ui.php');
        $this->repository = new TranslationsRepository($this->dbname);

        // Meta tags
        $this->metatags = array('title'      => i18n('Translations - %(name)s - Dashboard', array('name' => $this->name)),
                                'javascript' => array('public/translations.js'));
    }

    function showFeed()
    {
    }


    /**
     * The languages of the project that are translated (not the base one)
     */
    private function translatedLangs()
    {
        $langs = array();
        foreach (explode(' ', $this->translations) as $lang)
            if (!empty($lang) && isset($this->i18n[$lang]) &&
                !($this->baselang && $lang == $this->baselang))
                $langs[$lang] = $this->i18n[$lang];

        return $langs;
    }


    /**
     * The push settings of the project, saved after each push
     */
    private function pushSettings()
    {
        $config = getClass('config', $this->ct_db);
        $saved = json_decode((string)$config->get('i18n-push', $this->dbname), TRUE);

        list($branches, $default) = $this->repository->getBranches();

        $settings = array('path'     => 'po/{lang}.po',
                          'template' => 'po/'.$this->dbname.'.pot',
                          'branch'   => ($default) ? $default : '');
        if (is_array($saved))
            foreach ($settings as $key => $value)
                if (isset($saved[$key]) && is_string($saved[$key]))
                    $settings[$key] = $saved[$key];

        return $settings;
    }


    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;
        $this->notice = FALSE;

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value) && $key != 'langs')
                exit('Error.');

        if (!isset($_POST['type']))
            return;

        if ($_POST['type'] == 'import-pot' || $_POST['type'] == 'import-po')
        {
            $lang = isset($_POST['lang']) ? (string)$_POST['lang'] : '';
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

            if (!isset($_FILES['file_upload']) || !is_uploaded_file($_FILES['file_upload']['tmp_name']))
            {
                $this->form_error = i18n('File not found.');
                return;
            }

            if (!preg_match('/\.(po|pot)$/i', $_FILES['file_upload']['name']))
            {
                $this->form_error = i18n('Choose a gettext file (.po or .pot).');
                return;
            }

            // The file is read where PHP put it: nothing is kept
            $entries = Gettext::import($_FILES['file_upload']['tmp_name']);
            @unlink($_FILES['file_upload']['tmp_name']);

            // An empty or unreadable template would mark every string as
            // not used anymore
            if (count($entries) == 0)
            {
                $this->form_error = i18n('No string was found in this file.');
                return;
            }

            $stats = $this->project_i18n->import($this->id, $entries, $lang, $type);
            deleteCacheVersion('/project/'.$this->dbname.'/i18n', TRUE);

            if ($type == 'pot')
                $this->notice = i18n('%(nb)d strings imported: %(new)d new, %(old)d not used anymore.',
                                     array('nb' => $stats['strings'], 'new' => $stats['new'], 'old' => $stats['obsolete']));
            else
                $this->notice = i18n('%(nb)d translations imported in %(lang)s. %(known)d were already known, %(fuzzy)d approximate ones were left out.',
                                     array('nb' => $stats['translations'], 'lang' => $this->i18n[$lang],
                                           'known' => $stats['known'], 'fuzzy' => $stats['fuzzy']));

            // The base language is set by the first template
            $this->baselang = $this->project_i18n->getBaseLang($this->id);
        }
        elseif ($_POST['type'] == 'export-po' || $_POST['type'] == 'export-pot')
        {
            if ($_POST['type'] == 'export-pot')
            {
                $lang = FALSE;
                $name = $this->dbname.'.pot';
            }
            else
            {
                $lang = isset($_POST['lang']) ? (string)$_POST['lang'] : '';
                if (!array_key_exists($lang, $this->translatedLangs()))
                    $this->error->displayError(i18n('You have to select a language to export.'), 0);
                $name = $this->dbname.'-'.$lang.'.po';
            }

            $phpstruct = $this->project_i18n->export($this->id, $lang);
            $po = Gettext::export($phpstruct, $lang, $this->name);

            Header('Content-Type: text/x-gettext-translation; charset=UTF-8');
            Header('Content-Disposition: attachment; filename="'.$name.'"');
            echo $po;
            exit();
        }
        elseif ($_POST['type'] == 'push')
        {
            if (!$this->repository->kind)
                $this->error->displayError(i18n('Repository not available.'), 0);

            $path = trim(isset($_POST['path']) ? (string)$_POST['path'] : '');
            $template = trim(isset($_POST['template']) ? (string)$_POST['template'] : '');
            $branch = trim(isset($_POST['branch']) ? (string)$_POST['branch'] : '');
            $message = trim(isset($_POST['message']) ? (string)$_POST['message'] : '');
            $langs = (isset($_POST['langs']) && is_array($_POST['langs'])) ? $_POST['langs'] : array();

            if (strpos($path, '{lang}') === FALSE)
            {
                $this->form_error = i18n('The path of the translations must contain {lang}.');
                return;
            }

            $available = $this->translatedLangs();
            $files = array();
            foreach ($langs as $lang)
                if (is_string($lang) && isset($available[$lang]))
                    $files[str_replace('{lang}', $lang, $path)] = Gettext::export($this->project_i18n->export($this->id, $lang), $lang, $this->name);

            if (!empty($_POST['with_template']) && $template !== '')
                $files[$template] = Gettext::export($this->project_i18n->export($this->id, FALSE), FALSE, $this->name);

            if (count($files) == 0)
            {
                $this->form_error = i18n('Choose at least one file to commit.');
                return;
            }

            if ($message === '')
                $message = i18n('Update translations from CodingTeam');

            $email = (string)$this->cuser->getEmail();
            if (!filter_var($email, FILTER_VALIDATE_EMAIL))
                $email = $this->cuser->getNickname().'@'.parse_url(CT_BASEURL, PHP_URL_HOST);

            $result = $this->repository->commit($files, ($branch !== '') ? $branch : 'master', $message,
                                                $this->cuser->getNickname(), $email);

            if ($result[0] == 'error')
            {
                $this->form_error = $result[1];
                return;
            }

            // Remember the settings for the next time
            $config = getClass('config', $this->ct_db);
            $config->update('i18n-push', $this->dbname, json_encode(array('path' => $path, 'template' => $template, 'branch' => $branch)));
            global $ct_dbconfig;
            $ct_dbconfig = NULL;

            if ($result[0] == 'unchanged')
                $this->notice = i18n('The repository already has these files: nothing to commit.');
            else
            {
                deleteCacheVersion('/project/'.$this->dbname.'/browse', TRUE);
                $this->notice = i18n('%(nb)d files committed to the repository.', array('nb' => count($files))).
                                ' <a href="project/'.$this->dbname.'/browse/diff/'.rawurlencode($result[2]).'/'.rawurlencode($result[1]).'">'.
                                i18n('See the changes').'</a>';
            }
        }
        elseif ($_POST['type'] == 'clear-db')
        {
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'translate-reset'))
            {
                $this->project_i18n->clean($this->id);
                deleteCacheVersion('/project/'.$this->dbname.'/i18n', TRUE);
                $this->baselang = FALSE;
                $this->notice = i18n('The strings and their translations are deleted.');
            }
            else
                $this->error->displayError(i18n('Insufficient granted powers.'), 0);
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'i18n.tpl';

        $construct['nick'] = htmlspecialchars($this->cuser->getNickname());
        $construct['prjname'] = $this->name;
        $construct['dbname'] = $this->dbname;
        $construct['ui_lang'] = $this->lang;

        // Every language of the project, for the template's base language
        $construct['langs'] = array();
        foreach (explode(' ', $this->translations) as $lang)
            if (!empty($lang) && isset($this->i18n[$lang]))
                $construct['langs'][$lang] = $this->i18n[$lang];
        asort($construct['langs']);

        $construct['baselang'] = $this->baselang;
        $construct['baselang_name'] = ($this->baselang && isset($this->i18n[$this->baselang])) ? $this->i18n[$this->baselang] : FALSE;

        // The translated languages and their progress
        list($total, $summary) = $this->project_i18n->getSummary($this->id);
        $construct['total'] = $total;
        $construct['exportlangs'] = array();
        foreach ($this->translatedLangs() as $lang => $name)
        {
            $done = isset($summary[$lang]) ? min($summary[$lang]['translated'], $total) : 0;
            $construct['exportlangs'][$lang] = array('name'    => $name,
                                                     'done'    => $done,
                                                     'percent' => ($total > 0) ? floor($done * 1000 / $total) / 10 : 0);
        }

        // The repository
        $construct['repository'] = $this->repository->kind;
        $construct['scm_name'] = array('git' => 'Git', 'svn' => 'Subversion', 'hg' => 'Mercurial', FALSE => '');
        $construct['scm_name'] = $construct['scm_name'][$this->repository->kind];
        if ($this->repository->kind)
        {
            list($construct['branches']) = $this->repository->getBranches();
            $construct['push'] = $this->pushSettings();
            foreach (array('path', 'template', 'branch') as $key)
                if (isset($_POST[$key]) && is_string($_POST[$key]))
                    $construct['push'][$key] = $_POST[$key];
            $construct['push'] = array_map('htmlspecialchars', $construct['push']);
        }

        $construct['can_reset'] = is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                                  is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'translate-reset');

        $construct['form_error'] = $this->form_error;
        $construct['notice'] = $this->notice;

        return $construct;
    }
}
?>
