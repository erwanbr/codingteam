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
        $this->project_screenshots = getClass('project.screenshots', $this->ct_db);

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        $this->metatags = array('title'       => i18n('Screenshots - %(name)s', array('name' => $this->name)),
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showFeed()
    {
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

                if (isset($_POST['delete-screenshot']))
                {
                    $screenshot = $this->ct_db->cleanentry($_POST['delete-screenshot'], TRUE);

                    if ($this->ct_session->isLogged())
                        if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                        {
                            $this->project_screenshots->deleteScreenshot($this->id, $screenshot, $this->dbname);
                            deleteCacheVersion('/project/'.$this->dbname.'/screenshots');
                        }
                }
                elseif (count($_POST) >= 3)
                {
                    $this->form_name = $this->ct_db->cleanentry($_POST['name'], TRUE);
                    $this->form_version = $this->ct_db->cleanentry($_POST['version'], TRUE);

                    if (empty($this->form_name))
                        $this->form_error = i18n('You should write a name!');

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
                        $content_dir = $basedir.'/public/upload/projects/'.$this->dbname.'/screenshots/';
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
                        $this->project_screenshots->addScreenshot($this->id, array('name' => $this->form_name,
                                                                                   'version' => $this->form_version,
                                                                                   'file' => $this->form_file_
                                                                                  ));
                        $this->form_info = i18n('Your screenshot have been added!');
                        deleteCacheVersion('/project/'.$this->dbname.'/screenshots');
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

        $this->maincontent .= '<h1>'.i18n('Screenshots').'</h1>';

        if (count($versions) >= 1)
        {
            $i = count($versions);
            while($i >= 0)
            {
                $screenshots = $this->project_screenshots->getScreenshotsByVersion($this->id, $versions[$i]['version']);
            
                if (count($screenshots) >= 1)
                {
                    $this->maincontent .= '<p style="clear: left;height: 5px;">&nbsp;</p>
                    <h2>'.htmlspecialchars($versions[$i]['version']).'</h2>';
            
                    for ($j=0; $j<count($screenshots); $j++)
                    {
                        $name = htmlspecialchars($screenshots[$j]['name']);
                        $image = htmlspecialchars($screenshots[$j]['image']);

                        global $basedir, $baseurl;
                        $file = 'public/upload/projects/'.$this->dbname.'/screenshots/'.$image;
        
                        if (file_exists($basedir.'/'.$file))
                            $url = 'project/'.$this->dbname.'/upload/screenshots/'.$image;
                        else
                            $url = $image;

                        $this->maincontent .= '<div style="float: left;margin: 5px;padding: 5px;width: 180px;" class="border_left border_right border_top border_bottom border_bottom_big">
                        <a href="'.$url.'"><img src="'.$url.'" alt="'.$name.'" style="width: 160px;height: 120px;display: block;margin: auto;" /></a><br />
                        <strong>'.$name.'</strong>';

                        if ($this->ct_session->isLogged())
                            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                                $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post">
                      <p style="padding:0;margin:0;">
                        <input type="hidden" name="delete-screenshot" value="'.$screenshots[$j]['id'].'" />
                        <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin:0;"
                         onclick="javascript: return confirm(\''.i18n('Do you really want to delete this screenshot?').'\');" />
                      </p>
                    </form>';

                        $this->maincontent .= '</div>';
                    }
                }
                 $i --;
            }

        }
        else
            $this->maincontent .= '<em>'.i18n('This project has no version. You could not browse screenshots!').'</em>';

        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
            {
                if (count($versions) >= 1)
                {
                    if (is_string($this->form_error))
                        $this->maincontent .= '<div style="clear: left;" class="box error">'.$this->form_error.'</div>';

                    if (is_string($this->form_info))
                        $this->maincontent .= '<div style="clear: left;" class="box info">'.$this->form_info.'</div>';
                    else
                    {
                        $this->maincontent .= '<div style="clear: left;" class="adminbox"><h3>'.i18n('Add a screenshot').'</h3>';

                        $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post" enctype="multipart/form-data">
                        <p style="position: absolute;"><strong>'.i18n('Name: ').'<span style="color: red;">&nbsp;*</span></strong><br />&nbsp;<input type="text" name="name" style="margin-bottom: 5px;width: 200px;" /><br />
                        <strong>'.i18n('Version: ').'<span style="color: red;">&nbsp;*</span></strong><br />&nbsp;<select name="version" style="margin-bottom: 8px;width: 205px;margin-right: 40px;">';

                        $i = 0;
                        while($i < count($versions))
                        {
                            $this->maincontent .= '<option value="'.$versions[$i]['version'].'">'.$versions[$i]['version'].' ('.$available_status[$versions[$i]['status']].')</option>';
                            $i ++;
                        }
                
                        $this->maincontent .= '</select><br />
                        <input style="width: 200px;margin-top: 10px;" class="submit" type="submit" value="'.i18n('Add this picture').'" /></p>
                        <p style="position: relative;margin-left: 250px;">
                        <strong>'.i18n('File').'<span style="color: red;">&nbsp;*</span></strong>
                        <span style="display: block;padding: 5px;margin-left: 10px;" class="border_left_dotted">
                        <label><input type="radio" name="file" value="upload" checked="checked" /><strong>&nbsp;'.('By upload:').'</strong></label><br />
                        <input name="file_upload" type="file" style="margin-bottom: 5px;width: 200px;" /><br />
                        <label><input type="radio" name="file" value="url" /><strong>&nbsp;'.('By URL:').'</strong></label><br />
                        <input name="file_url" type="text" style="margin-bottom: 5px;width: 200px;" />
                        </span></p></form></div>';
                    }
                }
            }

        return $this->maincontent;
    }
}
?>