<?php
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2009 CodingTeam (See AUTHORS and THANKS for details)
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

        if (empty($this->page[2]))
        {
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.CT_BASEURL.'projects');
            exit(); 
        }

        if (!ereg("^[0-9a-z_-]+$", $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->downloads = $this->project->getDownloads();
        $this->userid = $this->project->getUserid();

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error);

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_versions = getClass('project.versions', $this->ct_db);
        $this->project_downloads = getClass('project.downloads', $this->ct_db);

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        $this->metatags = array('title'       => i18n('Download - %(name)s', array('name' => $this->name)),
                                'description' => '',
                                'keywords'    => ''
                               );

        // Download the file
        if (!empty($_GET['extern']))
        {
            if ($this->project_downloads->downloadFile($this->id, urldecode($_GET['extern'])))
            {
                $new = $this->downloads + 1;
                $this->project->setDownloads($new);
            }

            Header('Location: '.$_GET['extern']);

            exit();
        }
        elseif (!empty($this->page[4]) && $this->page[4] == 'file' && !empty($this->page[5]))
        {
            $file = CT_BASEDIR.'/public/upload/projects/'.$this->dbname.'/releases/'.urldecode($this->page[5]);

            if ($this->project_downloads->downloadFile($this->id, urldecode($this->page[5])))
            {
                $new = $this->downloads + 1;
                $this->project->setDownloads($new);
            }
    
            if (file_exists($file))
            {
                Header('Content-Type: application/force-download');
                Header('Content-Type: '.mime_content_type($file));
                Header('Content-Disposition: attachment; filename="'.urldecode($this->page[5]).'"');
                echo file_get_contents($file);
            }
            else
                exit('Error.');

            exit();
        }

        // Add feed
        if (!isset($this->page[4]))
            $this->metatags['feed'] = 'project/'.$this->dbname.'/download';
    }

    function showFeed()
    {
        if (!isset($this->page[4]))
        {
            $feed_array['title'] = i18n('%(name)s download', array('name' => $this->name));
            $feed_array['link'] = CT_BASEURL.'project/'.$this->dbname.'/download';
            $feed_array['description'] = i18n('Latest downloads for %(name)s.', array('name' => $this->name));

            $download_list = $this->project_downloads->getLatestDownloads($this->id);

            $i = 0;
            foreach ($download_list as $downfile)
            {
                $feed_array['threads'][$i]['title'] = htmlspecialchars($downfile['name']);
                $feed_array['threads'][$i]['pubDate'] = $downfile['date'];
                $feed_array['threads'][$i]['guid'] = CT_BASEURL.'project/'.$this->dbname.'/download/'.$downfile['version'];
                $feed_array['threads'][$i]['link'] = CT_BASEURL.'project/'.$this->dbname.'/download/'.$downfile['version'];
                $feed_array['threads'][$i]['dc:creator'] = $this->name;
                $feed_array['threads'][$i]['description'] = htmlspecialchars($downfile['text']);

                $i ++;
            }

            return $feed_array;
        }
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
                        $this->error->displayError(i18n('Download not found.'), 0);

                    if ($this->project_downloads->getProjectid() != $this->id)
                        $this->error->displayError(i18n('You cannot edit or delete a download that are not yours.'), 0);

                    $file = CT_BASEDIR.'/public/upload/projects/'.$this->dbname.'/releases/'.$this->project_downloads->getFile();
        
                    if (file_exists($file) && is_file($file))
                        unlink($file);

                    $new = $this->project->getDownloads() - $this->project_downloads->getDownloads();
                    $this->project->setDownloads($new);

                    $this->project_downloads->deleteDownload();

                    deleteCacheVersion('/project/'.$this->dbname.'/download', TRUE);
                    deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);

                    Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/download');
                    exit();
                }
                elseif (count($_POST) >= 4 && isset($_POST['edit']))
                {
                    $load = $this->project_downloads->load($this->page[5]);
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

                        if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['file_upload']['name']))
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
        
                            if (file_exists($file) && is_file($file))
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

                        if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['file_upload']['name']))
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
        $versions = $this->project_versions->getVersions($this->id);
        $available_status = array('planned'     => i18n('Planned'),
                                  'development' => i18n('Development'),
                                  'testing'     => i18n('Testing'),
                                  'alpha'       => i18n('Alpha'),
                                  'beta'        => i18n('Beta'),
                                  'stable'      => i18n('Stable'),
                                  'abandonned'  => i18n('Abandonned'));

        if (!empty($this->page[4]) && $this->page[4] == 'edit' &&
            !empty($this->page[5]))
        {
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                {
                    //Downloads: edit
                    $down = $this->project_downloads->load($this->page[5]);
                    if (!$down)
                        $this->error->displayError(i18n('Download not found.'), 0);

                    $this->projectid = $this->project_downloads->getProjectid();
                    if ($this->projectid != $this->id)
                        $this->error->displayError(i18n('You cannot edit or delete a download that are not yours.'), 0);

                    $name = htmlspecialchars($this->project_downloads->getName());
                    $text = htmlspecialchars($this->project_downloads->getText());
                    $version = htmlspecialchars($this->project_downloads->getVersion());
                    $file = htmlspecialchars($this->project_downloads->getFile());

                    $construct['__tpl__'] = 'download-edit.tpl';

                    $construct['form_error'] = $this->form_error;
                    $construct['form_info'] = $this->form_info;

                    $construct['name'] = $name;
                    $construct['text'] = $text;
                    $construct['id'] = htmlspecialchars($this->page[5]);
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
                    $this->error->displayError(i18n('You cannot edit or delete a download that are not yours.'), 0);
            else
                $this->error->displayError(i18n('You cannot edit or delete a download before your registration.'), 0);
        }
        elseif (!empty($this->page[4]) && $this->project_versions->versionExist($this->id, $this->page[4]))
        {
            // Downloads: version
            $downloads = $this->project_downloads->getDownloadsByVersion($this->id, $this->page[4]);
            $construct['__tpl__'] = 'download-version.tpl';

            $construct['is_project_admin'] = FALSE;
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $construct['is_project_admin'] = TRUE;

            $construct['_dbname'] = $this->dbname;
            $construct['version'] = htmlspecialchars($this->page[4]);

            if(count($downloads) == 0)
                $construct['has_downloads'] = FALSE;
            else
            {
                $construct['has_downloads'] = TRUE;
                $construct['downloads'] = array();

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

                    array_push($construct['downloads'],
                        array('url'    => $url,
                              'title'  => htmlspecialchars($down['name']),
                              'id'     => $down['id'],
                              'text'   => htmlspecialchars($down['text']),
                              'number' => $down['downloads'],
                              'size'   => $size));
                }
            }
        }
        else
        {
            // Downloads: home
            $construct['__tpl__'] = 'download-default.tpl';
            $construct['_dbname'] = $this->dbname;

            $construct['is_project_admin'] = FALSE;
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $construct['is_project_admin'] = TRUE;

            // Feed
            $construct['feed'] = i18n('Feed subscription: %(rss)s or %(atom)s.',
             array('rss' => '<a href="rss/project/'.$this->dbname.'/download">'.
                            i18n('RSS').'</a>',
                   'atom' => '<a href="atom/project/'.$this->dbname.'/download">'.
                             i18n('Atom').'</a>'));

            if (count($versions) >= 1)
            {
                $construct['has_version'] = TRUE;
                $construct['last_stable'] = FALSE;

                $laststable = $this->project_versions->getLastVersion($this->id, 'stable');
                if ($laststable)
                {
                    $downloads = $this->project_downloads->getDownloadsByVersion($this->id, $laststable[0]['version']);
                    if(count($downloads) >= 1)
                    {
                        $construct['last_stable'] = TRUE;

                        $construct['last_stable_header'] = i18n('Last stable : %(version)s',
                          array('version' => htmlspecialchars($laststable[0]['version'])));

                        $construct['last_stable_downloads'] = array();
                        foreach ($downloads as $down)
                        {
                            $file = 'public/upload/projects/'.$this->dbname.'/releases/'.$down['file'];

                            if (file_exists(CT_BASEDIR.'/'.$file))
                                $url = 'project/'.$this->dbname.'/download/file/'.htmlspecialchars($down['file']);
                            else
                                $url = 'project/'.$this->dbname.'/download/file?extern='.urlencode(htmlspecialchars($down['file']));

                            if (file_exists(CT_BASEDIR.'/'.$file))
                                $size = format_size(filesize(CT_BASEDIR.'/'.$file));
                            else
                                $size = '-';

                            array_push($construct['last_stable_downloads'],
                                       array('url'    => $url,
                                             'title'  => htmlspecialchars($down['name']),
                                             'id'     => $down['id'],
                                             'text'   => htmlspecialchars($down['text']),
                                             'number' => $down['downloads'],
                                             'size'   => $size));
                        }

                        $this->maincontent .= '</tbody>
                        </table>';
                    }
                }
            }
            else
                $construct['has_version'] = FALSE;
        }

        // Show all versions
        $construct['all_versions'] = FALSE;

        if ($this->project_downloads->countFiles($this->id) >= 1)
        {
            $construct['all_versions'] = TRUE;
            $construct['all_versions_array'] = array();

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
            
                if (count($downloads) >= 1)
                {
                    $bg = $colors[$ver['status']];
                    $version = htmlspecialchars($ver['version']);

                    array_push($construct['all_versions_array'],
                               array('bg'      => $bg,
                                     'status'  => $available_status[$ver['status']],
                                     'version' => $ver['version'],
                                     'infos'   => i18n('%(n)s file(s) released',
                                                    array('n' => '<strong>'.$this->project_downloads->countFiles($this->id, $ver['version']).'</strong>'))));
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

                    if (is_string($this->form_error))
                        $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';

                    if (is_string($this->form_info))
                        $this->maincontent .= '<div class="box info">'.$this->form_info.'</div>';
                    else
                    {
                        $construct['add_down_array'] = array();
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