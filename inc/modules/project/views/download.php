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
    public $is_cachable, $metatags, $maincontent;
    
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
        
        // Cache activation
        $this->is_cachable = FALSE;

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
            $this->error->displayError('Project not found.', 0);

        $this->isvalid = $this->project->getValidity();
        if (!$this->isvalid)
            $this->error->displayError('This project have to be validated.', 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->downloads = $this->project->getDownloads();

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_versions = getClass('project.versions', $this->ct_db);
        $this->project_downloads = getClass('project.downloads', $this->ct_db);

        // Meta tags
        $this->metatags = array('title'       => sprintf(_('Download - %s'), $this->name),
                                'rss'         => '',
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
            $file = $basedir.'/public/upload/projects/'.$this->dbname.'/'.urldecode($this->page[5]);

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
    }

    function showRSS()
    {
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;
        $this->form_info = 0;

        if (count($_POST) >= 4)
        {
            // Clean POST values
            foreach ($_POST as $key => $value)
                if (!is_scalar($value))
                    exit('Error.');

            $this->form_filename = $this->ct_db->cleanentry($_POST['filename'], TRUE);
            $this->form_description = $this->ct_db->cleanentry($_POST['description'], TRUE);
            $this->form_version = $this->ct_db->cleanentry($_POST['version'], TRUE);

            if (empty($this->form_filename))
                $this->form_error = _('You should write a download name!');

            if (!$this->project_versions->versionExist($this->id, $this->form_version))
                exit('Error.');

            $this->form_file = $this->ct_db->cleanentry($_POST['file'], TRUE);
            switch ($this->form_file)
            {
            case 'url':
                $this->form_file_ = $this->ct_db->cleanentry($_POST['file_url'], TRUE);
                if (empty($this->form_file_))
                    $this->form_error = _('You should choose the URL of the file.');
                break;
            
            case 'upload':
                global $basedir;
                $content_dir = $basedir.'/public/upload/projects/'.$this->dbname.'/';
                $tmp_file = $_FILES['file_upload']['tmp_name'];

                if(!is_uploaded_file($tmp_file))
                    $this->form_error = _('File not found.');

                if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['file_upload']['name']))
                    exit('Error: Unidentified error occurred.');

                $filename = strtolower($_FILES['file_upload']['name']);

                if (!is_dir($content_dir))
                    mkdir($content_dir, 0755);

                if (file_exists($content_dir.$filename))
                    $this->form_error = _('This file already exist! You should delete it before.');
                
                if (!$this->form_error)
                {
                    if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                        $this->form_error = _('Error when trying to upload file.');
                            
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
                $this->form_info = _('Your download have been added!');
            }
        }
    }

    function showPage()
    {
        if (!empty($this->page[4]) && $this->project_versions->versionExist($this->id, $this->page[4]))
        {
            $downloads = $this->project_downloads->getDownloadsByVersion($this->id, $this->page[4]);
                    
            $this->maincontent .= '<h1>'._('Download').'</h1>
            <a href="project/'.$this->dbname.'/download">'._('← Return to the downloads page.').'</a>
            <h2>'.$this->page[4].'</h2>
            <table>
            <thead><tr>
            <th style="width:510px;">'._('Name').'</th>
            <th style="width:205px;">'._('Downloads').'</th>
            </tr></thead>
            <tbody>';

            if(count($downloads) == 0)
                $this->maincontent .= '<tr><td>'._('No downloads found!').'</td></tr>';
            else
            {
                for ($j=0; $j<count($downloads); $j++)
                {
                    global $basedir;
                    $file = 'public/upload/projects/'.$this->dbname.'/'.$downloads[$j]['file'];
        
                    if (file_exists($basedir.'/'.$file))
                        $url = 'project/'.$this->dbname.'/download/file/'.urlencode(htmlspecialchars($downloads[$j]['file']));
                    else
                        $url = 'project/'.$this->dbname.'/download/file?extern='.urlencode(htmlspecialchars($downloads[$j]['file']));

                    if ($j & 1)
                        $color = '#fff';
                    else
                        $color = '#f0f0f0';
    
                    $this->maincontent .= '<tr>
                    <td style="background: '.$color.';"><a href="'.$url.'"><strong>'.htmlspecialchars($downloads[$j]['name']).'</strong></a><br />
                    <em>'.htmlspecialchars($downloads[$j]['text']).'</em></td>
                    <td class="center" style="background: '.$color.';">'.$downloads[$j]['downloads'].'</td>
                    </tr>';
                }
            }

            $this->maincontent .= '</tbody>
            </table>';
        }
        else
        {
            $versions = $this->project_versions->getVersions($this->id);
            $available_status = array('planned' => _('Planned'),
                                      'development' => _('Development'),
                                      'testing' => _('Testing'),
                                      'alpha' => _('Alpha'),
                                      'beta' => _('Beta'),
                                      'stable' => _('Stable'),
                                      'abandonned' => _('Abandonned')
                                     );

            $this->maincontent .= '<h1>'._('Download').'</h1>';
        
            if (count($versions) >= 1)
            {
                $laststable = $this->project_versions->getLastVersion($this->id, 'stable');
                if ($laststable)
                {
                    $downloads = $this->project_downloads->getDownloadsByVersion($this->id, $laststable[0]['version']);
                    if(count($downloads) >= 1)
                    {
                        $this->maincontent .= '<h2>'.sprintf(_('Last stable : %s'), $laststable[0]['version']).'</h2>
                        <table style="margin-bottom: 20px;">
                        <thead><tr>
                        <th style="width:510px;">'._('Name').'</th>
                        <th style="width:205px;">'._('Downloads').'</th>
                        </tr></thead>
                        <tbody>';

                        for ($j=0; $j<count($downloads); $j++)
                        {
                            global $basedir;
                            $file = 'public/upload/projects/'.$this->dbname.'/'.$downloads[$j]['file'];
        
                            if (file_exists($basedir.'/'.$file))
                                $url = 'project/'.$this->dbname.'/download/file/'.htmlspecialchars($downloads[$j]['file']);
                            else
                                $url = 'project/'.$this->dbname.'/download/file?extern='.urlencode(htmlspecialchars($downloads[$j]['file']));

                            if ($j & 1)
                                $color = '#fff';
                            else
                                $color = '#f0f0f0';
    
                            $this->maincontent .= '<tr>
                            <td style="background: '.$color.';"><a href="'.$url.'"><strong>'.htmlspecialchars($downloads[$j]['name']).'</strong></a><br />
                            <em>'.htmlspecialchars($downloads[$j]['text']).'</em></td>
                            <td class="center" style="background: '.$color.';">'.$downloads[$j]['downloads'].'</td>
                            </tr>';
                        }

                        $this->maincontent .= '</tbody>
                        </table>';
                    }
                }

                if ($this->project_downloads->countFiles($this->id) >= 1)
                {
                    $this->maincontent .= '<h2>'._('All downloadable versions:').'</h2>
                    <table style="padding-left: 10px;padding-top: 5px;margin-bottom: 30px;">';
    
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
                            <td style="width: 10px;border-bottom: 1px #8e8e8e dotted;background: #'.$bg.';">&nbsp;</td>
                            <td style="width: 490px;border-bottom: 1px #8e8e8e dotted;background: #fff;"><a href="project/'.$this->dbname.'/download/'.$version.'"><strong>'.$version.'</strong></a></td>
                            <td style="width: 210px;border-bottom: 1px #8e8e8e dotted;background: #fff;">'.sprintf(
                            _('%s file(s) released'), '<strong>'.$this->project_downloads->countFiles($this->id, $version).'</strong>').'</td>
                            </tr>';
                        }

                        $i ++;
                    }
                    $this->maincontent .= '</table>';
                }
            }
            else
                $this->maincontent .= '<em>'._('This project has no version. You could not download it!').'</em>';
        }

        if (count($versions) >= 1)
        {
            if (is_string($this->form_error))
                $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';

            if (is_string($this->form_info))
                $this->maincontent .= '<div class="box info">'.$this->form_info.'</div>';
            else
            {

                if ($this->ct_session->isLogged())
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    {
                        $this->maincontent .= '<div class="adminbox"><h3>'._('Add a file to download').'</h3>';

                        $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post" enctype="multipart/form-data">
                        <p style="position: absolute;"><strong>'._('Download name: ').'<span style="color: red;">&nbsp;*</span></strong><br />&nbsp;<input type="text" name="filename" style="margin-bottom: 5px;width: 200px;" /><br />
                        <strong>'._('Small description of the download: ').'</strong><br />&nbsp;<input type="text" name="description" style="margin-bottom: 5px;width: 200px;" /><br />
                        <strong>'._('Version: ').'<span style="color: red;">&nbsp;*</span></strong><br />&nbsp;<select name="version" style="margin-bottom: 8px;width: 205px;margin-right: 40px;">';

                        $i = 0;
                        while($i < count($versions))
                        {
                            $this->maincontent .= '<option value="'.$versions[$i]['version'].'">'.$versions[$i]['version'].' ('.$available_status[$versions[$i]['status']].')</option>';
                            $i ++;
                        }
                
                        $this->maincontent .= '</select></p>
                        <p style="position: relative;margin-left: 250px;">
                        <strong>'._('File').'<span style="color: red;">&nbsp;*</span></strong>
                        <span style="border-left: 1px #8e8e8e dotted;display: block;padding: 5px;margin-left: 10px;">
                        <label><input type="radio" name="file" value="upload" checked="checked" /><strong>&nbsp;'.('By upload:').'</strong></label><br />
                        <input name="file_upload" type="file" style="margin-bottom: 5px;width: 200px;" /><br />
                        <label><input type="radio" name="file" value="url" /><strong>&nbsp;'.('By URL:').'</strong></label><br />
                        <input name="file_url" type="text" style="margin-bottom: 5px;width: 200px;" />
                        </span><br />
                        <input style="width: 200px;" class="submit" type="submit" value="'._('Add this file').'" /></p></form></div>';
                    }
            }
        }

        return $this->maincontent;
    }
}
?>