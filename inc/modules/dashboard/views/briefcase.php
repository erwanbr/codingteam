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
    public $content,
           $ct_db,
           $ct_session,
           $cuser,
           $dbname,
           $downloads,
           $features,
           $files,
           $folder,
           $form_error,
           $id,
           $isprivate,
           $isvalid,
           $logo,
           $name,
           $popularity,
           $position,
           $project,
           $quota,
           $size,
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

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'dashboard');

        // Only authorized project admins can see that
        if (!is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'briefcase') &&
            !is_level($_SESSION['id'], 'administrator', $this->ct_db))
            $this->error->displayError(i18n('Insufficient granted powers.'), 0);

        // Create user directory
        $this->folder = CT_BASEDIR.'/public/upload/projects/'.$this->dbname.'/briefcase';

        if (!file_exists($this->folder))
            mkdir($this->folder, 0755, TRUE);

        // Preferences
        $cfg = getClass('config', $this->ct_db);
        $this->quota = $cfg->get('global', 'briefcase-max');

        // Walk
        $this->content = array();
        $this->size = 0;
        $this->files = 0;

        $fis = array();
        $ctn = array();
        $dir = opendir($this->folder);
        while ($file = readdir($dir))
            if (!in_array($file, array('.', '..')))
            {
                $f = $this->folder.'/'.$file;
                $s = filesize($f);

                $l = 'project/'.$this->dbname.'/upload/briefcase/'.$file;

                $this->size += $s;
                $this->files ++;

                $ctn[$file] = array(format_size($s), $l);
                array_push($fis, $file);
            }
        closedir($dir);

        natcasesort($fis);
        foreach ($fis as $item)
            array_push($this->content, array($ctn[$item][0],
                                             $item,
                                             $ctn[$item][1]));

        // Meta tags
        $this->metatags = array('title' => i18n('Edit a project - Dashboard'));
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        $this->form_error = 0;
        $form_quota = $this->quota * 1000000;

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if (isset($_POST['delete-file']))
        {
            $file = $this->ct_db->cleanentry($_POST['delete-file'], TRUE);

            // Only a file of this briefcase (no "../", no sub-directory)
            if ($file !== '' && $file === basename($file) &&
                $file != '.' && $file != '..' &&
                is_file($this->folder.'/'.$file))
                unlink($this->folder.'/'.$file);

            Header('Location: '.CT_BASEURL.'dashboard/briefcase/'.$this->dbname);
        }
        elseif (isset($_FILES['file_upload']))
        {
            if (($this->size >= $form_quota))
                $this->form_error = i18n('Your quota is exceeded.');

            $content_dir = $this->folder.'/';
            $tmp_file = $_FILES['file_upload']['tmp_name'];

            if(!is_uploaded_file($tmp_file))
                $this->form_error = i18n('File not found.');

            if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['file_upload']['name']))
                exit('Error: Unidentified error occurred.');

            $filename = strtolower($_FILES['file_upload']['name']);

            if (file_exists($content_dir.$filename))
                $this->form_error = i18n('This file already exists!');

            if (!$this->form_error)
            {
                if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                    $this->form_error = i18n('Error when trying to upload file.');

                Header('Location: '.CT_BASEURL.'dashboard/briefcase/'.$this->dbname);
            }
       }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'briefcase.tpl';

        $construct['nick'] = htmlspecialchars($this->cuser->getNickname());
        $construct['prjname'] = $this->name;
        $construct['dbname'] = $this->dbname;

        $construct['form_error'] = $this->form_error;
        $construct['quota'] = $this->quota;
        $construct['size'] = round($this->size / 1000000, 1);
        $construct['nb'] = $this->files;
        $construct['files'] = $this->content;

        return $construct;
    }
}
?>