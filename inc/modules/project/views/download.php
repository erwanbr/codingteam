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
            global $basedir;
            $file = $basedir.'/public/upload/projects/'.$this->dbname.'/releases/'.urldecode($this->page[5]);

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
        global $baseurl;

        if (!isset($this->page[4]))
        {
            $feed_array['title'] = i18n('%(name)s download', array('name' => $this->name));
            $feed_array['link'] = $baseurl.'project/'.$this->dbname.'/download';
            $feed_array['description'] = i18n('Latest downloads for %(name)s.', array('name' => $this->name));

            $download_list = $this->project_downloads->getLatestDownloads($this->id);

            $i = 0;
            foreach ($download_list as $downfile)
            {
                $feed_array['threads'][$i]['title'] = htmlspecialchars($downfile['name']);
                $feed_array['threads'][$i]['pubDate'] = $downfile['date'];
                $feed_array['threads'][$i]['guid'] = $baseurl.'project/'.$this->dbname.'/download/'.$downfile['version'];
                $feed_array['threads'][$i]['link'] = $baseurl.'project/'.$this->dbname.'/download/'.$downfile['version'];
                $feed_array['threads'][$i]['dc:creator'] = $this->name;
                $feed_array['threads'][$i]['description'] = htmlspecialchars($downfile['text']);

                $i ++;
            }

            return $feed_array;
        }
    }

    function treatForms()
    {
        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
            {
                // Start error handler
                $this->form_error = 0;
                $this->form_info = 0;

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

                    global $basedir;
                    $file = $basedir.'/public/upload/projects/'.$this->dbname.'/releases/'.$this->project_downloads->getFile();
        
                    if (file_exists($file) && is_file($file))
                        unlink($file);

                    $new = $this->project->getDownloads() - $this->project_downloads->getDownloads();
                    $this->project->setDownloads($new);

                    $this->project_downloads->deleteDownload();

                    global $baseurl;
                    Header('Location: '.$baseurl.'project/'.$this->dbname.'/download');
                    deleteCacheVersion('/project/'.$this->dbname.'/download', TRUE);
                    exit();
                }
                elseif (count($_POST) >= 4 && isset($_POST['edit']))
                {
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
                        global $basedir;
                        $content_dir = $basedir.'/public/upload/projects/'.$this->dbname.'/';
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
                        }
                        break;

                    default:
                        exit('Error.');
                    }

                    if (!$this->form_error)
                    {
                        $load = $this->project_downloads->load($this->page[5]);
                        if (!$load)
                            exit('Error.');

                        if ($this->form_file_)
                        {
                            global $basedir;
                            $file = $basedir.'/public/upload/projects/'.$this->dbname.'/'.$this->project_downloads->getFile();
        
                            if (file_exists($file) && is_file($file))
                                unlink($file);

                            $this->project_downloads->setFile($this->form_file_);
                        }

                        $previous_version = $this->project_downloads->getVersion();

                        $this->project_downloads->setName($this->form_filename);
                        $this->project_downloads->setText($this->form_description);
                        $this->project_downloads->setVersion($this->form_version);

                        $this->form_info = i18n('Your download have been edited!');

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

                    if (empty($this->form_filename))
                        $this->form_error = i18n('You should write a download name!');

                    if (!$this->project_versions->versionExist($this->id, $this->form_version))
                        exit('Error.');

                    $this->form_file = $this->ct_db->cleanentry($_POST['file'], TRUE);
                    switch ($this->form_file)
                    {
                    case 'url':
                        $this->form_file_ = $this->ct_db->cleanentry($_POST['file_url'], TRUE);
                        if (empty($this->form_file_))
                            $this->form_error = i18n('You should choose the URL of the file.');
                        break;
            
                    case 'upload':
                        global $basedir;
                        $content_dir = $basedir.'/public/upload/projects/'.$this->dbname.'/releases/';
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
                        }
                        break;

                    default:
                        exit('Error.');
                    }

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
                        deleteCacheVersion('/project/'.$this->dbname.'/timeline');
                    }
                }
            }
    }

    function showPage()
    {
        $versions = $this->project_versions->getVersions($this->id);
        $available_status = array('planned' => i18n('Planned'),
                                  'development' => i18n('Development'),
                                  'testing' => i18n('Testing'),
                                  'alpha' => i18n('Alpha'),
                                  'beta' => i18n('Beta'),
                                  'stable' => i18n('Stable'),
                                  'abandonned' => i18n('Abandonned')
                                 );

        if (!empty($this->page[4]) && $this->page[4] == 'edit' && !empty($this->page[5]))
        {
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                {
                    $this->maincontent .= '<h1>'.i18n('Download administration').'</h1>';
                        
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

                    if (is_string($this->form_error))
                        $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';

                    if (is_string($this->form_info))
                        $this->maincontent .= '<div class="box info">'.$this->form_info.'</div>';
                    else
                    {
                        $this->maincontent .= '<div class="adminbox"><h3>'.i18n('Edit %(name)s', array('name' => $name)).'</h3>
                        <form action="'.getURLbyTags($this->page).'" method="post" enctype="multipart/form-data">
                        <p style="position: absolute;">
                        <input type="hidden" name="edit" value="TRUE" />
                        <strong>'.i18n('Download name: ').'<span style="color: red;">&nbsp;*</span></strong><br />&nbsp;<input type="text" name="filename" style="margin-bottom: 5px;width: 200px;" value="'.$name.'" /><br />
                        <strong>'.i18n('Small description of the download: ').'</strong><br />&nbsp;<input type="text" name="description" style="margin-bottom: 5px;width: 200px;" value="'.$text.'" /><br />
                        <strong>'.i18n('Version: ').'<span style="color: red;">&nbsp;*</span></strong><br />&nbsp;<select name="version" style="margin-bottom: 8px;width: 205px;margin-right: 40px;">';

                        $i = 0;
                        while($i < count($versions))
                        {
                            $this->maincontent .= '<option value="'.$versions[$i]['version'].'"';

                            if ($versions[$i]['version'] == $version)
                                $this->maincontent .= ' selected="selected"';

                            $this->maincontent .= '>'.$versions[$i]['version'].' ('.$available_status[$versions[$i]['status']].')</option>';
                            $i ++;
                        }
                
                        $this->maincontent .= '</select></p>
                        <p style="position: relative;margin-left: 250px;">
                        <strong>'.i18n('File').'<span style="color: red;">&nbsp;*</span></strong>
                        <span style="display: block;padding: 5px;margin-left: 10px;" class="border_left_dotted">
                        <label><input type="radio" name="file" value="nochange" checked="checked" /><strong>&nbsp;'.("Don't change").'</strong></label><br />
                        <label><input type="radio" name="file" value="upload" /><strong>&nbsp;'.('By upload:').'</strong></label><br />
                        <input name="file_upload" type="file" style="margin-bottom: 5px;width: 200px;" /><br />
                        <label><input type="radio" name="file" value="url" /><strong>&nbsp;'.('By URL:').'</strong></label><br />
                        <input name="file_url" type="text" style="margin-bottom: 5px;width: 200px;" />
                        </span><br />
                        <input style="width: 200px;" class="submit" type="submit" value="'.i18n('Edit this file').'" /></p></form></div>
                            
                        <div class="adminbox"><h3>'.i18n('Delete %(name)s', array('name' => $name)).'</h3>
                        '.i18n('You can delete this download but you will loose downloads number and uploaded files!').'
                          <form action="'.getURLbyTags($this->page).'" method="post">
                            <p>
                              <input type="hidden" name="downid" value="'.$this->page[5].'" />

                              <input type="submit" name="delete" value="'.i18n('Delete').'" onclick="javascript: return confirm(\''.i18n('Do you really want to delete this donwload?').'\');" />
                            </p>
                          </form>
                        </div>';
                    }
                }
                else
                    $this->error->displayError(i18n('You cannot edit or delete a download that are not yours.'), 0);
            else
                $this->error->displayError(i18n('You cannot edit or delete a download before your registration.'), 0);
        }
        elseif (!empty($this->page[4]) && $this->project_versions->versionExist($this->id, $this->page[4]))
        {
            $downloads = $this->project_downloads->getDownloadsByVersion($this->id, $this->page[4]);
                    
            $this->maincontent .= '<h1>'.i18n('Download').'</h1>
            <a href="project/'.$this->dbname.'/download">'.i18n('← Return to the downloads page.').'</a>
            <h2>'.$this->page[4].'</h2>
            <table style="width: 100%;">
            <thead><tr>
            <th>'.i18n('Name').'</th>
            <th style="width: 10%;">'.i18n('Size').'</th>
            <th style="width: 10%;">'.i18n('Downloads').'</th>
            </tr></thead>
            <tbody>';

            if(count($downloads) == 0)
                $this->maincontent .= '<tr><td>'.i18n('No downloads found!').'</td></tr>';
            else
            {
                for ($j=0; $j<count($downloads); $j++)
                {
                    global $basedir;
                    $file = 'public/upload/projects/'.$this->dbname.'/releases/'.$downloads[$j]['file'];
        
                    if (file_exists($basedir.'/'.$file))
                        $url = 'project/'.$this->dbname.'/download/file/'.urlencode(htmlspecialchars($downloads[$j]['file']));
                    else
                        $url = 'project/'.$this->dbname.'/download/file?extern='.urlencode(htmlspecialchars($downloads[$j]['file']));

                    if ($j & 1)
                        $class = 'background_table_second';
                    else
                        $class = 'background_table_first';
    
                    $this->maincontent .= '<tr>
                    <td class="'.$class.'"><a href="'.$url.'"><strong>'.htmlspecialchars($downloads[$j]['name']).'</strong></a>';

                     if ($this->ct_session->isLogged())
                         if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                             $this->maincontent .= '&nbsp;&nbsp;-&nbsp;&nbsp;<a href="project/'.$this->dbname.'/download/edit/'.$downloads[$j]['id'].'">'.i18n('Edit').'</a>';

                    $this->maincontent .= '<br />
                    <em>'.htmlspecialchars($downloads[$j]['text']).'</em></td>
                    <td class="center '.$class.'">'.(
                    (file_exists($basedir.'/'.$file)) ? format_size(filesize($basedir.'/'.$file)) : '-'
                    ).'</td>
                    <td class="center '.$class.'">'.$downloads[$j]['downloads'].'</td>
                    </tr>';
                }
            }

            $this->maincontent .= '</tbody>
            </table>';
        }
        else
        {
            $this->maincontent .= '<h1>'.i18n('Download').'</h1>

            <div class="feed" style="background-image: url(\'public/images/feed.png\');">
            '.i18n('Feed subscription: %(rss)s or %(atom)s.',
                   array('rss' => '<a href="rss/project/'.$this->dbname.'/download">'.i18n('RSS').'</a>',
                         'atom' => '<a href="atom/project/'.$this->dbname.'/download">'.i18n('Atom').'</a>')).'</div>';
        
            if (count($versions) >= 1)
            {
                $laststable = $this->project_versions->getLastVersion($this->id, 'stable');
                if ($laststable)
                {
                    $downloads = $this->project_downloads->getDownloadsByVersion($this->id, $laststable[0]['version']);
                    if(count($downloads) >= 1)
                    {
                        $this->maincontent .= '<h2>'.i18n('Last stable : %(version)s', array('version' => htmlspecialchars($laststable[0]['version']).' ')).'</h2>
                        <table style="margin-bottom: 20px;width: 100%;">
                        <thead><tr>
                        <th>'.i18n('Name').'</th>
                        <th style="width: 10%;">'.i18n('Size').'</th>
                        <th style="width: 10%;">'.i18n('Downloads').'</th>
                        </tr></thead>
                        <tbody>';

                        for ($j=0; $j<count($downloads); $j++)
                        {
                            global $basedir;
                            $file = 'public/upload/projects/'.$this->dbname.'/releases/'.$downloads[$j]['file'];
        
                            if (file_exists($basedir.'/'.$file))
                                $url = 'project/'.$this->dbname.'/download/file/'.htmlspecialchars($downloads[$j]['file']);
                            else
                                $url = 'project/'.$this->dbname.'/download/file?extern='.urlencode(htmlspecialchars($downloads[$j]['file']));

                            if ($j & 1)
                                $class = 'background_table_second';
                            else
                                $class = 'background_table_first';
    
                            $this->maincontent .= '<tr>
                            <td class="'.$class.'"><a href="'.$url.'"><strong>'.htmlspecialchars($downloads[$j]['name']).'</strong></a>';

                            if ($this->ct_session->isLogged())
                                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                                    $this->maincontent .= '&nbsp;&nbsp;-&nbsp;&nbsp;<a href="project/'.$this->dbname.'/download/edit/'.$downloads[$j]['id'].'">'.i18n('Edit').'</a>';

                            $this->maincontent .= '<br />
                            <em>'.htmlspecialchars($downloads[$j]['text']).'</em></td>
                            <td class="center '.$class.'">'.(
                            (file_exists($basedir.'/'.$file)) ? format_size(filesize($basedir.'/'.$file)) : '-'
                            ).'</td>
                            <td class="center '.$class.'">'.$downloads[$j]['downloads'].'</td>
                            </tr>';
                        }

                        $this->maincontent .= '</tbody>
                        </table>';
                    }
                }

                if ($this->project_downloads->countFiles($this->id) >= 1)
                {
                    $this->maincontent .= '<h2>'.i18n('All downloadable versions').'</h2>
                    <table style="padding-left: 10px;padding-top: 5px;margin-bottom: 30px;width: 100%;">';
    
                    $colors = array('planned' => 'AFEEEE',
                                    'development' => 'E0FFFF',
                                    'testing' => 'FAEBD7',
                                    'alpha' => 'EEE9BF',
                                    'beta' => 'FFFACD',
                                    'stable' => 'C1FFC1',
                                    'abandonned' => 'EEE8AA'
                                   );

                    $i = 0;
                    while($i < count($versions))
                    {
                        $downloads = $this->project_downloads->getDownloadsByVersion($this->id, $versions[$i]['version']);
            
                        if (count($downloads) >= 1)
                        {
                            $bg = $colors[$versions[$i]['status']];
                            $version = htmlspecialchars($versions[$i]['version']);
            
                            $this->maincontent .= '<tr>
                            <td style="width: 2%;background: #'.$bg.';" class="border_bottom_dotted" title="'.$available_status[$versions[$i]['status']].'">&nbsp;</td>
                            <td style="width: 78%;" class="border_bottom_dotted"><a href="project/'.$this->dbname.'/download/'.$version.'"><strong>'.$version.'</strong></a></td>
                            <td style="width: 20%;" class="border_bottom_dotted">'.i18n('%(n)s file(s) released',
                                                                                        array('n' => '<strong>'.$this->project_downloads->countFiles($this->id, $version).'</strong>')).'</td>
                            </tr>';
                        }

                        $i ++;
                    }
                    $this->maincontent .= '</table>';
                }
            }
            else
                $this->maincontent .= '<em>'.i18n('This project has no version. You could not download it!').'</em>';
        }

        if ($this->ct_session->isLogged() && $this->page[4] != 'edit')
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
            {
                if (count($versions) >= 1)
                {
                    if (is_string($this->form_error))
                        $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';

                    if (is_string($this->form_info))
                        $this->maincontent .= '<div class="box info">'.$this->form_info.'</div>';
                    else
                    {
                        $this->maincontent .= '<div class="adminbox"><h3>'.i18n('Add a file to download').'</h3>';

                        $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post" enctype="multipart/form-data">
                        <p style="position: absolute;"><strong>'.i18n('Download name: ').'<span style="color: red;">&nbsp;*</span></strong><br />&nbsp;<input type="text" name="filename" style="margin-bottom: 5px;width: 200px;" /><br />
                        <strong>'.i18n('Small description of the download: ').'</strong><br />&nbsp;<input type="text" name="description" style="margin-bottom: 5px;width: 200px;" /><br />
                        <strong>'.i18n('Version: ').'<span style="color: red;">&nbsp;*</span></strong><br />&nbsp;<select name="version" style="margin-bottom: 8px;width: 205px;margin-right: 40px;">';

                        $i = 0;
                        while($i < count($versions))
                        {
                            $this->maincontent .= '<option value="'.$versions[$i]['version'].'">'.$versions[$i]['version'].' ('.$available_status[$versions[$i]['status']].')</option>';
                            $i ++;
                        }
                
                        $this->maincontent .= '</select></p>
                        <p style="position: relative;margin-left: 250px;">
                        <strong>'.i18n('File').'<span style="color: red;">&nbsp;*</span></strong>
                        <span style="display: block;padding: 5px;margin-left: 10px;" class="border_left_dotted">
                        <label><input type="radio" name="file" value="upload" checked="checked" /><strong>&nbsp;'.('By upload:').'</strong></label><br />
                        <input name="file_upload" type="file" style="margin-bottom: 5px;width: 200px;" /><br />
                        <label><input type="radio" name="file" value="url" /><strong>&nbsp;'.('By URL:').'</strong></label><br />
                        <input name="file_url" type="text" style="margin-bottom: 5px;width: 200px;" />
                        </span><br />
                        <input style="width: 200px;" class="submit" type="submit" value="'.i18n('Add this file').'" /></p></form></div>';
                    }
                }
            }

        return $this->maincontent;
    }
}
?>