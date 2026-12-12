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
           $edit,
           $features,
           $form_description,
           $form_error,
           $form_file,
           $form_file_,
           $form_filename,
           $form_info,
           $form_version,
           $id,
           $isprivate,
           $isvalid,
           $logo,
           $name,
           $popularity,
           $position,
           $project,
           $project_downloads,
           $project_versions,
           $projectid,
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
        if (!is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'download') &&
            !is_level($_SESSION['id'], 'administrator', $this->ct_db))
            $this->error->displayError(i18n('Insufficient granted powers.'), 0);

        // Meta tags
        $this->metatags = array('title' => i18n('Edit a project - Dashboard'));

        $this->project_versions = getClass('project.versions', $this->ct_db);
        $this->project_downloads = getClass('project.downloads', $this->ct_db);

        // Select view
        if (isset($_GET['edit']))
        {
            $id = $this->ct_db->cleanentry($_GET['edit'], TRUE);
            if (!is_numeric($id))
                exit('Error.');

            $this->edit = (int)$id;
        }
        else
            $this->edit = FALSE;
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;
        $this->form_info = 0;

        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'download'))
            {
                // Clean POST values
                foreach ($_POST as $key => $value)
                    if (!is_scalar($value))
                        exit('Error.');

                if (isset($_POST['delete']))
                {
                    $downid = $this->ct_db->cleanentry($_POST['downid'], TRUE);

                    $down = $this->project_downloads->load($downid);
                    if (!$down)
                        $this->error->displayError(i18n('Download not found.'), 0, '404 Not Found');

                    if ($this->project_downloads->getProjectid() != $this->id)
                        $this->error->displayError(i18n('You cannot edit or delete a download that are not yours.'), 0);

                    $file = CT_BASEDIR.'/public/upload/projects/'.$this->dbname.'/releases/'.$this->project_downloads->getFile();

                    // getFile() may be an URL typed by the user: only delete
                    // a real file of the releases directory.
                    if (is_release_file($this->project_downloads->getFile()) &&
                        is_file($file))
                        unlink($file);

                    $new = $this->project->getDownloads() - $this->project_downloads->getDownloads();
                    $this->project->setDownloads($new);

                    $this->project_downloads->deleteDownload();

                    deleteCacheVersion('/project/'.$this->dbname.'/download', TRUE);
                    deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);

                    Header('Location: '.CT_BASEURL.'dashboard/downloads/'.$this->dbname);
                    exit();
                }
                elseif (count($_POST) >= 4 && isset($_POST['edit']))
                {
                    $load = $this->project_downloads->load($this->edit);
                    if (!$load)
                        exit('Error.');

                    $this->form_filename = $this->ct_db->cleanentry($_POST['filename'], TRUE);
                    $this->form_description = $this->ct_db->cleanentry($_POST['description'], TRUE);
                    $this->form_version = $this->ct_db->cleanentry($_POST['version'], TRUE);

                    if (empty($this->form_filename))
                        $this->form_error = i18n('You should write a download name!');

                    if (!$this->project_versions->versionExist($this->id, $this->form_version))
                        exit('Error.');

                    $this->form_file = $this->ct_db->cleanentry($_POST['file'], TRUE);
                    switch ($this->form_file)
                    {
                    case 'nochange':
                        $this->form_file_ = FALSE;
                        break;

                    case 'url':
                        $this->form_file_ = $this->ct_db->cleanentry($_POST['file_url'], TRUE);
                        if (empty($this->form_file_))
                            $this->form_error = i18n('You should choose the URL of the file.');
                        break;
            
                    case 'upload':
                        $content_dir = CT_BASEDIR.'/public/upload/projects/'.$this->dbname.'/releases/';
                        $tmp_file = $_FILES['file_upload']['tmp_name'];

                        if(!is_uploaded_file($tmp_file))
                            $this->form_error = i18n('File not found.');

                        if(!is_safe_upload_name($_FILES['file_upload']['name']))
                            exit('Error: Unidentified error occurred.');

                        $filename = strtolower($_FILES['file_upload']['name']);

                        if (!is_dir($content_dir))
                            mkdir($content_dir, 0755, TRUE);

                        if ($this->project_downloads->getFile() != $filename)
                            if (file_exists($content_dir.$filename))
                                $this->form_error = i18n('This file already exists!');

                        if (!$this->form_error)
                        {
                            if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                                $this->form_error = i18n('Error when trying to upload file.');
                            
                            $this->form_file_ = $filename;
                        }
                        break;

                    default:
                        exit('Error.');
                    }

                    if (!$this->form_error)
                    {
                        if ($this->form_file_)
                        {
                            $file = CT_BASEDIR.'/public/upload/projects/'.$this->dbname.'/releases/'.$this->project_downloads->getFile();

                            if (!is_release_file($this->project_downloads->getFile()))
                            {
                                // Previous download was an URL: nothing to delete
                            }
                            elseif (isset($filename))
                            {
                                if ($this->project_downloads->getFile() != $filename)
                                    if (is_file($file))
                                        unlink($file);
                            }
                            elseif ($this->form_file_)
                                if (is_file($file))
                                    unlink($file);

                            $this->project_downloads->setFile($this->form_file_);
                        }

                        $previous_version = $this->project_downloads->getVersion();

                        $this->project_downloads->setName($this->form_filename);
                        $this->project_downloads->setText($this->form_description);
                        $this->project_downloads->setVersion($this->form_version);

                        $this->form_info = i18n('Your download has been edited!');

                        deleteCacheVersion('/project/'.$this->dbname.'/download');
                        deleteCacheVersion('/project/'.$this->dbname.'/download/'.$this->form_version);
                        deleteCacheVersion('/project/'.$this->dbname.'/download/'.$previous_version);
                    }
                }
                elseif (count($_POST) >= 4 && !isset($_POST['edit']))
                {
                    $this->form_filename = $this->ct_db->cleanentry($_POST['filename'], TRUE);
                    $this->form_description = $this->ct_db->cleanentry($_POST['description'], TRUE);
                    $this->form_version = $this->ct_db->cleanentry($_POST['version'], TRUE);

                    if (!$this->project_versions->versionExist($this->id, $this->form_version))
                        exit('Error.');

                    $this->form_file = $this->ct_db->cleanentry($_POST['file'], TRUE);
                    switch ($this->form_file)
                    {
                    case 'url':
                        $this->form_file_ = $this->ct_db->cleanentry($_POST['file_url'], TRUE);
                        if (empty($this->form_file_))
                            $this->form_error = i18n('You should choose the URL of the file.');

                        $str = explode('/', $this->form_file_);
                        if (empty($this->form_filename))
                            $this->form_filename = $str[count($str) - 1];
                        break;
            
                    case 'upload':
                        $content_dir = CT_BASEDIR.'/public/upload/projects/'.$this->dbname.'/releases/';
                        $tmp_file = $_FILES['file_upload']['tmp_name'];

                        if(!is_uploaded_file($tmp_file))
                            $this->form_error = i18n('File not found.');

                        if(!is_safe_upload_name($_FILES['file_upload']['name']))
                            exit('Error: Unidentified error occurred.');

                        $filename = strtolower($_FILES['file_upload']['name']);

                        if (!is_dir($content_dir))
                            mkdir($content_dir, 0755, TRUE);

                        if (file_exists($content_dir.$filename))
                            $this->form_error = i18n('This file already exists!');
                
                        if (!$this->form_error)
                        {
                            if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                                $this->form_error = i18n('Error when trying to upload file.');
                            
                            $this->form_file_ = $filename;

                            if (empty($this->form_filename))
                                $this->form_filename = $filename;
                        }
                        break;

                    default:
                        exit('Error.');
                    }

                    if (empty($this->form_filename))
                        $this->form_error = i18n('You should write a download name!');

                    if (!$this->form_error)
                    {
                        $this->project_downloads->addDownload($this->id, array('filename' => $this->form_filename,
                                                                               'description' => $this->form_description,
                                                                               'version' => $this->form_version,
                                                                               'file' => $this->form_file_
                                                                              ));
                        $this->form_info = i18n('Your download have been added!');

                        deleteCacheVersion('/project/'.$this->dbname.'/download');
                        deleteCacheVersion('/project/'.$this->dbname.'/download/'.$this->form_version);
                        deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);
                    }
                }
            }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'downloads.tpl';

        $construct['nick'] = htmlspecialchars($this->cuser->getNickname());
        $construct['prjname'] = $this->name;
        $construct['dbname'] = $this->dbname;

        // Project administration
        $construct['form_error'] = $this->form_error;
        $construct['form_info'] = $this->form_info;

        // Versions
        $available_status = $construct['available_status'] =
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
            $versions = $construct['adm_versions'] = $this->project_versions->getVersions($this->id);
        }
        else
        {
            $versions = array();
            $construct['has_versions'] = FALSE;
        }

        // Views
        if ($this->edit)
        {
            $construct['_view'] = 'edit';

            $down = $this->project_downloads->load($this->edit);
            if (!$down)
                $this->error->displayError(i18n('Download not found.'), 0, '404 Not Found');

            $this->projectid = $this->project_downloads->getProjectid();
            if ($this->projectid != $this->id)
                $this->error->displayError(i18n('You cannot edit or delete a download that are not yours.'), 0);

            $name = htmlspecialchars($this->project_downloads->getName());
            $text = htmlspecialchars($this->project_downloads->getText());
            $version = htmlspecialchars($this->project_downloads->getVersion());
            $file = htmlspecialchars($this->project_downloads->getFile());

            $construct['name'] = $name;
            $construct['text'] = $text;
            $construct['id'] = $this->edit;
            $construct['version'] = $version;

            $construct['versions'] = array();
            foreach ($versions as $version)
            {
                $key = $version['version'];
                $value = $version['version'].' ('.$available_status[$version['status']].')';

                $construct['versions'][$key] = $value;
            }
        }
        else
        {
            $construct['_view'] = 'default';

            $construct['all_versions_array'] = array();

            if ($this->project_downloads->countFiles($this->id) >= 1)
            {
                $colors = array('planned'     => 'AFEEEE',
                                'development' => 'E0FFFF',
                                'testing'     => 'FAEBD7',
                                'alpha'       => 'EEE9BF',
                                'beta'        => 'FFFACD',
                                'stable'      => 'C1FFC1',
                                'abandonned'  => 'EEE8AA');

                $classed = $versions;
                usort($classed, 'invertedvsort');
                foreach ($classed as $ver)
                {
                    $downloads = $this->project_downloads->getDownloadsByVersion($this->id, $ver['version']);

                    foreach ($downloads as $down)
                    {
                        $file = 'public/upload/projects/'.$this->dbname.'/releases/'.$down['file'];

                        if (file_exists(CT_BASEDIR.'/'.$file))
                            $url = 'project/'.$this->dbname.'/download/file/'.urlencode(htmlspecialchars($down['file']));
                        else
                            $url = 'project/'.$this->dbname.'/download/file?extern='.urlencode(htmlspecialchars($down['file']));

                        if (file_exists(CT_BASEDIR.'/'.$file))
                            $size = format_size(filesize(CT_BASEDIR.'/'.$file));
                        else
                            $size = '-';

                        array_push($construct['all_versions_array'],
                            array('url'     => $url,
                                  'title'   => htmlspecialchars($down['name']),
                                  'id'      => $down['id'],
                                  'text'    => htmlspecialchars($down['text']),
                                  'number'  => $down['downloads'],
                                  'size'    => $size,
                                  'version' => $ver['version'],
                                  'status'  => $ver['status'],
                                  'status_label' => $available_status[$ver['status']],
                                  'color'   => $colors[$ver['status']]));
                    }
                }
            }

            // Add a download
            $construct['add_down'] = FALSE;
            if ($this->ct_session->isLogged() && ((isset($this->page[4]) &&
                $this->page[4] != 'edit') || !isset($this->page[4])))
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                {
                    if (count($versions) >= 1)
                    {
                        $construct['add_down'] = TRUE;
                        $construct['form_error'] = $this->form_error;
                        $construct['form_info'] = $this->form_info;

                        $construct['add_down_array'] = array();

                        if (is_string($this->form_error))
                            $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';

                        if (is_string($this->form_info))
                            $this->maincontent .= '<div class="box info">'.$this->form_info.'</div>';

                        $i = 0;
                        while($i < count($versions))
                        {
                            $construct['add_down_array'][$versions[$i]['version']] = $versions[$i]['version'].' ('.$available_status[$versions[$i]['status']].')';
                            $i ++;
                        }
                    }
                }
        }

        return $construct;
    }
}
?>