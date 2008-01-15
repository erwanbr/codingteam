<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 CodingTeam (See AUTHORS and THANKS for details)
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
    private $session, $db, $page, $error;
    public $is_cachable, $metatags, $maincontent;
    
    function __construct($session, $db, $page, $error)
    {
        // Variables
        $this->ct_session = $session;
        $this->ct_db = $db;
        $this->page = $page;
        $this->error = $error;
        $this->lang = $this->page[1];
        
        $this->maincontent = '';
        
        // Cache activation
        $this->is_cachable = FALSE;

        // Meta tags
        $this->metatags = array('title'       => _('Add a project'),
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Exit if not logged
        if (!$this->ct_session->isLogged())
            $this->error->displayError(_('You cannot add a project before your registration.'), 0);
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;
        $this->form_info = 0;

        if (count($_POST))
        {
            // Clean POST values
            foreach ($_POST as $key => $value)
                if ($key != 'translations' && $key != 'language' && $key != 'platform-desc' && !is_scalar($value))
                    exit('Error.');

            global $basedir;
            require($basedir.'/inc/data/language.php');
            require($basedir.'/inc/data/i18n.php');
            require($basedir.'/inc/data/categories.php');
            require($basedir.'/inc/data/licenses.php');
            
            $projects = getClass('projects.projects', $this->ct_db, FALSE);

            $this->form_name = $this->ct_db->cleanentry($_POST['name'], TRUE);
            if (empty($this->form_name))
                $this->form_error = _('You should write the name of your project.');

            $this->form_dbname = $this->ct_db->cleanentry($_POST['dbname'], TRUE);
            if (empty($this->form_dbname))
                $this->form_error = _('You should write the URL name of your project.');
            if (!ereg("^[0-9a-z]+$", $this->form_dbname))
                $this->form_error = _('No special characters in URL name (Authorized characters are 0-9 and a-z).');
            if ($projects->load($this->form_dbname, 'dbname'))
                $this->form_error = _('This project already exists.');

            $this->form_website = $this->ct_db->cleanentry($_POST['website'], TRUE);
            $this->form_tags = $this->ct_db->cleanentry($_POST['tags'], TRUE);

            $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);
            if (empty($this->form_text))
                $this->form_error = _('You should write the text of your project.');

            $this->form_license = $this->ct_db->cleanentry($_POST['license'], TRUE);
            if (!array_key_exists($this->form_license, $licenses) && !empty($this->form_license))
                exit('Error.');
            elseif (empty($this->form_license))
                $this->form_error = _('You should choose a license for your project.');

            $this->form_category = $this->ct_db->cleanentry($_POST['category'], TRUE);
            if (!array_key_exists($this->form_category, $categories) && !empty($this->form_license))
                exit('Error.');
            elseif (empty($this->form_license))
                $this->form_error = _('You should choose a license for your project.');

            $this->form_i18n = $this->ct_db->cleanentry($_POST['translations'], TRUE);
            if (!empty($this->form_i18n))
            {
                $translations = '';
                foreach ($this->form_i18n as $key => $value)
                    if (!array_key_exists($value, $i18n))
                        exit('Error.');
                    else
                        $translations .= $value.' '; 
            }
            else
                $this->form_error = _('You should choose the available translations for your project.');

            $this->form_code = $this->ct_db->cleanentry($_POST['language'], TRUE);
            if (!empty($this->form_code))
            {
                $languages = '';
                foreach ($this->form_code as $key => $value)
                    if (!array_key_exists($value, $language))
                        exit('Error.');
                    else
                        $languages .= $value.' '; 
            }
            else
                $this->form_error = _('You should choose the available languages for your project.');

            $this->form_logo = $this->ct_db->cleanentry($_POST['logo'], TRUE);
            switch ($this->form_logo)
            {
            case 'url':
                $this->form_logo_ = $this->ct_db->cleanentry($_POST['logo-url'], TRUE);
                if (empty($this->form_logo_))
                    $this->form_error = _('You should choose the URL to the logo of for your project.');
                break;
            
            case 'upload':
                $content_dir = $basedir.'/public/upload/users/'.$_SESSION['id'].'/';
                $tmp_file = $_FILES['logo-upload']['tmp_name'];

                if(!is_uploaded_file($tmp_file))
                    $this->form_error = _('File not found.');

                if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['logo-upload']['name']))
                    exit('Error: Unidentified error occurred.');
    
                $type_file = $_FILES['logo-upload']['type'];

                if(!strstr($type_file, 'jpg') && !strstr($type_file, 'jpeg') && !strstr($type_file, 'bmp') && !strstr($type_file, 'gif') && !strstr($type_file, 'png'))
                    $this->form_error = _('Filetype not acceptable.');

                $filename = $this->form_dbname;

                if (file_exists($content_dir.$filename))
                    unlink($content_dir.$filename);

                if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                    $this->form_error = _('Error when trying to upload file.');
                            
                $this->form_logo_ = $filename;
                break;

            default:
                exit('Error.');
            }

            $this->form_platform = $this->ct_db->cleanentry($_POST['platform'], TRUE);
            switch ($this->form_platform)
            {
            case 'all':
                $this->form_platform_ = '0';
                break;
            
            case '_':
                $platforms = array('posix', 'bsd', 'msdos', 'others');
                $p = $this->ct_db->cleanentry($_POST['platform-desc'], TRUE);
                if (!empty($p))
                {
                    $plat = '';
                    foreach ($p as $key => $value)
                        if (!in_array($value, $platforms))
                            exit('Error.');
                        else
                            $plat .= $value.' '; 
                }
                else
                    $this->form_error = _('You should choose the available platforms for your project.');

                $this->form_platform_ = $plat;
                break;

            default:
                exit('Error.');
            }
            
            if (!$this->form_error)
            {
                $projects->addProject(array('name' => $this->form_name,
                                            'dbname' => $this->form_dbname,
                                            'website' => $this->form_website,
                                            'logo' => $this->form_logo_,
                                            'tags' => $this->form_tags,
                                            'platforms' => $this->form_platform_,
                                            'languages' => $languages,
                                            'translations' => $translations,
                                            'category' => $this->form_category,
                                            'license' => $this->form_license,
                                            'text' => $this->form_text,
                                            'date' => date('Y-m-d H:i:s'),
                                            'userid' => $_SESSION['id']
                                           ));
                $this->form_info = _('Your project have been added to CodingTeam!');

            }
        }
    }

    function showPage()
    {
        global $basedir;
        
        if (is_string($this->form_error))
            $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';

        if (is_string($this->form_info))
            $this->maincontent .= '<div class="box info">'.$this->form_info.'</div>';

        $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post" enctype="multipart/form-data" id="form">
        <h3>Basic informations</h3>
        <p style="margin: 15px;">
        <strong>'._('Name:').'</strong><br />
            <input type="text" name="name" style="width: 350px;margin-bottom: 15px;" /><br />
        <strong>'.sprintf(_('URL name (%s):'), '<i>a-z0-9</i>').'</strong><br />
            <input type="text" name="dbname" style="width: 350px;margin-bottom: 15px;" maxlength="30" /><br />
        <strong>'._('Website:').'</strong><br />
            <input type="text" name="website" style="width: 350px;margin-bottom: 15px;" /><br />
        <strong>'._('Logo:').'</strong><br />
        </p>
            <div style="margin-left: 40px;border-left: 1px #8e8e8e dotted;padding-left: 10px;"><label>
                <input type="radio" name="logo" value="url" checked="checked" /><i>'._('By URL:').'</i></label><br />
                <input type="text" name="logo-url" style="width: 315px;margin-bottom: 15px;" /><br />
            <label><input type="radio" name="logo" value="upload" /><i>'._('By upload:').'</i></label><br />
                <input type="file" name="logo-upload" style="width: 350px;" /></div>

        <h3 style="margin-top: 20px;">Technical informations</h3>
        <p style="margin: 15px;">
        <strong>'._('Tags (separated by a space):').'</strong><br />
            <input type="text" name="tags" style="width: 350px;margin-bottom: 15px;" maxlength="50" /><br />
        <strong>'._('Platform(s):').'</strong><br />
                <label><input type="radio" name="platform" value="all" checked="checked" />&nbsp;'._('Platform independant').'</label><br />
                <label><input type="radio" name="platform" value="_" />&nbsp;'._('or:').'</label>
        </p>
                <div style="margin-left: 40px;border-left: 1px #8e8e8e dotted;padding-left: 10px;margin-bottom: 15px;">
                <label><input type="checkbox" name="platform-desc[]" value="posix" />&nbsp;'.'POSIX (GNU/Linux, BSD, UNIX)'.'</label><br />
                <label><input type="checkbox" name="platform-desc[]" value="bsd" />&nbsp;'.'BSD (*BSD, Mac OS)'.'</label><br />
                <label><input type="checkbox" name="platform-desc[]" value="msdos" />&nbsp;'.'MS-DOS - Microsoft Windows'.'</label><br />
                <label><input type="checkbox" name="platform-desc[]" value="others" />&nbsp;'._('Others').'</label></div>
        <p style="margin: 15px;">
        <strong>'._('Language(s):').'</strong><br />
            <select name="language[]" style="width: 350px;height: 100px;margin-bottom: 15px;" multiple="multiple">';
            
        require($basedir.'/inc/data/language.php');
        foreach ($language as $key => $value)
            $this->maincontent .= '<option value="'.$key.'">'.$value.'</option>';
        
        $this->maincontent .= '</select><br />
        <strong>'._('Translations:').'</strong><br />
            <select name="translations[]" style="width: 350px;height: 100px;" multiple="multiple">';

        require($basedir.'/inc/data/i18n.php');
        foreach ($i18n as $key => $value)
            $this->maincontent .= '<option value="'.$key.'">'.$value.'</option>';
        
        $this->maincontent .= '</select><br />
        </p>

        <h3 style="margin-top: 20px;">Final informations</h3>
        <p style="margin: 15px;">
        <strong>'._('Category:').'</strong><br />
            <select name="category" style="width: 350px;margin-bottom: 15px;">';
            
        require($basedir.'/inc/data/categories.php');
        foreach ($categories as $key => $value)
        {
            $arr = explode('-', $key);
            if (!empty($arr[1]))
                $this->maincontent .= '<option value="'.$key.'">&nbsp;&nbsp;&nbsp;&nbsp;'.$value.'</option>';
            else
                $this->maincontent .= '<option value="'.$key.'">'.$value.'</option>';
        }
        
        $this->maincontent .= '</select><br />
        <strong>'._('License:').'</strong><br />
            <select name="license" style="width: 350px;">';
            
        require($basedir.'/inc/data/licenses.php');
        foreach ($licenses as $key => $value)
        {
            $arr = explode('-', $key);
            if (!empty($arr[1]))
                $this->maincontent .= '<option value="'.$key.'">&nbsp;&nbsp;&nbsp;&nbsp;'.$value.'</option>';
            else
                $this->maincontent .= '<option value="'.$key.'">'.$value.'</option>';
        }
        
        $this->maincontent .= '</select><br />
        </p>';

        $textview = getClass('textview', $this->ct_db);
        $this->maincontent .= '<h3 style="margin-top: 20px;">Describe your project</h3>
        <p style="margin: 15px;">'.
        $textview->loadView('').
        '</p>';

        $this->maincontent .= '<p><input type="submit" class="submit" value="'._('Add your project').'" /></p></form>';

        return $this->maincontent;
    }
}
?>