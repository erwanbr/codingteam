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

        // Exit if not logged
        if (!$this->ct_session->isLogged())
            $this->error->displayError(i18n('You cannot add a project before your registration.'), 0);

        // Check if ADD or EDIT
        if (!empty($this->page[3]) && ereg("^[0-9a-z_-]+$", $this->page[3]))
        {
            // Load project informations
            $this->project = getClass('projects.projects', $this->ct_db);
            $projects = $this->project->load($this->page[3], 'dbname');
            
            if (!$projects)
                $this->error->displayError(i18n('Project not found.'), 0);

            // Verify if user can do this
            if (!is_level($_SESSION['id'], 'administrator', $this->ct_db) && !is_affiliation($_SESSION['id'], $this->project->getId(), $this->ct_db))
                $this->error->displayError(i18n('You cannot edit a project that are not yours.'), 0);

            // Verify that the project is ready to show
            if (!$this->project->getValidity() && !is_level($_SESSION['id'], 'administrator', $this->ct_db))
                $this->error->displayError(i18n('This project have to be validated.'), 0); 

            // Project information
            $this->project_name = htmlspecialchars($this->project->getName());
            $this->project_dbname = htmlspecialchars($this->project->getDbname());
            $this->project_website = htmlspecialchars($this->project->getWebsite());
            $this->project_paypalid = htmlspecialchars($this->project->getPaypal());
            $this->project_tags = htmlspecialchars($this->project->getTags());
            $this->project_text = htmlspecialchars($this->project->getText());
            $this->project_allow_nl2br = $this->project->getAllownl2br();
            $this->project_paypalcur = $this->project->getCurrency();
            $this->project_license = $this->project->getLicense();
            $this->project_category = $this->project->getCategory();
            $this->project_language = explode(' ', $this->project->getLanguages());
            $this->project_i18n = explode(' ', $this->project->getTranslations());
            $this->project_platform = $this->project->getPlatforms();
            $this->project_logo = $this->project->getLogo();
            $this->project_oneline = htmlspecialchars($this->project->getOneline());

            $this->action = 'edit';
        }
        else
            $this->action = 'add';

        if ($this->action == 'add')
            $this->title = i18n('Add a project');
        else
            $this->title = i18n('Edit %(project)s', array('project' => $this->project_name));

        // Meta tags
        $this->metatags = array('title'       => $this->title,
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Load global datas
        global $basedir;
        require($basedir.'/inc/data/language.php');
        require($basedir.'/inc/data/i18n.php');
        require($basedir.'/inc/data/categories.php');
        require($basedir.'/inc/data/licenses.php');
        $this->datas_language = $language;
        $this->datas_i18n = $i18n;
        $this->datas_category = $categories;
        $this->datas_license = $licenses;
        
        $this->config = getClass('config', $this->ct_db);

        if (!$this->config->get('projects', 'allow-adding'))
            $this->error->displayError(i18n('Adding project has been temporarily disabled.'), 0);

        $this->donation = $this->config->get('projects', 'allow-donation');
    }

    function showFeed()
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
                if ($key != 'translations' && $key != 'language' && $key != 'platform-desc' && !is_scalar($value))
                    exit('Error.');

            $projects = getClass('projects.projects', $this->ct_db);

            if (isset($_POST['allow_nl2br']))
                $this->form_allow_nl2br = TRUE;
            else
                $this->form_allow_nl2br = FALSE;

            $this->form_name = $this->ct_db->cleanentry($_POST['name'], TRUE);
            if (empty($this->form_name))
                $this->form_error = i18n('You should write the name of your project.');

            $this->form_dbname = $this->ct_db->cleanentry($_POST['dbname'], TRUE);
            if (empty($this->form_dbname) && $this->action == 'add')
                $this->form_error = i18n('You should write the URL name of your project.');
            if (!ereg("^[0-9a-z_-]+$", $this->form_dbname) && $this->action == 'add')
                $this->form_error = i18n('No special characters in URL name (Authorized characters are 0-9, a-z and _-).');
            if ($this->action == 'add' && $projects->ProjectExist($this->form_dbname, 'dbname'))
                $this->form_error = i18n('This project already exists.');
            if ($this->form_dbname == '_apache' || $this->form_dbname == '_authz')
                $this->form_error = i18n('Unauthorized.');

            $this->form_website = $this->ct_db->cleanentry($_POST['website'], TRUE);
            $this->form_tags = $this->ct_db->cleanentry($_POST['tags'], TRUE).' ';

            if ($this->donation)
            {
                $this->form_paypal = $this->ct_db->cleanentry($_POST['paypal'], TRUE);
                $this->form_currency = $this->ct_db->cleanentry($_POST['currency'], TRUE);
                if (!in_array($this->form_currency, array('USD', 'EUR')))
                    exit('Error.');
            }
            else
            {
                $this->form_paypal = '';
                $this->form_currency = 'USD';
            }

            $this->form_oneline = $this->ct_db->cleanentry($_POST['oneline'], TRUE);
            if (empty($this->form_oneline))
                $this->form_error = i18n('You should write the one line description.');

            $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);
            if (empty($this->form_text))
                $this->form_error = i18n('You should write the text of your project.');

            $this->form_license = $this->ct_db->cleanentry($_POST['license'], TRUE);
            if (!array_key_exists($this->form_license, $this->datas_license) && !empty($this->form_license))
                exit('Error.');

            $this->form_category = $this->ct_db->cleanentry($_POST['category'], TRUE);
            if (!array_key_exists($this->form_category, $this->datas_category) && !empty($this->form_license))
                exit('Error.');

            $this->form_i18n = $this->ct_db->cleanentry($_POST['translations'], TRUE);
            if (!empty($this->form_i18n))
            {
                $translations = '';
                foreach ($this->form_i18n as $key => $value)
                    if (!array_key_exists($value, $this->datas_i18n))
                        exit('Error.');
                    else
                        $translations .= $value.' '; 
            }
            else
                $this->form_error = i18n('You should choose the available translations for your project.');

            $this->form_code = $this->ct_db->cleanentry($_POST['language'], TRUE);
            if (!empty($this->form_code))
            {
                $languages = '';
                foreach ($this->form_code as $key => $value)
                    if (!array_key_exists($value, $this->datas_language))
                        exit('Error.');
                    else
                        $languages .= $value.' '; 
            }
            else
                $this->form_error = i18n('You should choose the available languages for your project.');

            $this->form_logo = $this->ct_db->cleanentry($_POST['logo'], TRUE);
            switch ($this->form_logo)
            {
            case 'no':
                $this->form_logo_ = '!none!';
                break;

            case 'url':
                $this->form_logo_ = $this->ct_db->cleanentry($_POST['logo-url'], TRUE);
                if (empty($this->form_logo_))
                    $this->form_error = i18n('You should choose the URL of the logo for your project.');
                break;
            
            case 'upload':
                global $basedir;
                if (empty($this->form_dbname) && !empty($this->project_dbname))
                    $dbn = $this->project_dbname;
                else
                    $dbn = $this->form_dbname;
                $content_dir = $basedir.'/public/upload/projects/'.strtolower($dbn).'/';
                $tmp_file = $_FILES['logo-upload']['tmp_name'];

                if(!is_uploaded_file($tmp_file))
                    $this->form_error = i18n('File not found.');

                if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['logo-upload']['name']))
                    exit('Error: Unidentified error occurred.');
    
                $type_file = $_FILES['logo-upload']['type'];

                if(!strstr($type_file, 'jpg') && !strstr($type_file, 'jpeg') && !strstr($type_file, 'bmp') && !strstr($type_file, 'gif') && !strstr($type_file, 'png'))
                    $this->form_error = i18n('Filetype not acceptable.');

                $filename = strtolower($_FILES['logo-upload']['name']);

                if (!is_dir($content_dir))
                    mkdir($content_dir, 0755);

                if (is_file($content_dir.$filename))
                    unlink($content_dir.$filename);

                if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                    $this->form_error = i18n('Error when trying to upload file.');
                            
                $this->form_logo_ = $filename;
                break;

            case 'savesettings':
                $this->form_logo_ = 'savesettings';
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
                    $this->form_error = i18n('You should choose the available platforms for your project.');

                $this->form_platform_ = $plat;
                break;
                
            default:
                exit('Error.');
            }

            if ($this->action == 'add' && $this->form_logo_ == 'savesettings')
                exit('Error.');

            if (!$this->form_error)
            {
                if ($this->action == 'add')
                {
                    $projectneedvalidate = $this->config->get('projects', 'need-validate');
                
                    if ($projectneedvalidate)
                    {
                        $this->form_info = i18n('Your project have been added to the queue and have to be validated!');
                        $project_validity = FALSE;
                    }
                    else
                    {
                        $user = getUser($_SESSION['id'], $this->ct_db);
                        $this->svnadmin = getClass('project.svnadmin', strtolower($this->form_dbname));
                        if ($this->svnadmin->createRepository())
                            $this->svnadmin->addUser($user->getNickname(), $user->getApache_password());
    
                        $this->form_info = i18n('Your project have been added to CodingTeam!');
                        $project_validity = TRUE;
                    }

                    $projects->addProject(array('name' => $this->form_name,
                                                'dbname' => strtolower($this->form_dbname),
                                                'website' => $this->form_website,
                                                'logo' => $this->form_logo_,
                                                'tags' => $this->form_tags,
                                                'platforms' => $this->form_platform_,
                                                'languages' => $languages,
                                                'translations' => $translations,
                                                'category' => $this->form_category,
                                                'license' => $this->form_license,
                                                'text' => $this->form_text,
                                                'allow_nl2br' => $this->form_allow_nl2br,
                                                'oneline' => $this->form_oneline,
                                                'date' => date('Y-m-d H:i:s'),
                                                'userid' => $_SESSION['id'],
                                                'is_valid' => $project_validity,
                                                'mail_paypal' => $this->form_paypal,
                                                'cur_paypal' => $this->form_currency
                                               ));

                    deleteCacheVersion('/index');
                    deleteCacheVersion('/projects/browse', TRUE);
                    deleteCacheVersion('/projects/tags');
                    deleteCacheVersion('/projects');
                    
                    $tagslist = explode(' ', $this->form_tags);
                    foreach ($tagslist as $tag)
                        deleteCacheVersion('/projects/tags/'.$tag);
                }
                else
                {
                    $this->project->setName($this->form_name);
                    $this->project->setWebsite($this->form_website);
                    if ($this->form_logo_ != 'savesettings')
                        $this->project->setLogo($this->form_logo_);
                    $this->project->setTags($this->form_tags);
                    $this->project->setPlatforms($this->form_platform_);
                    $this->project->setLanguages($languages);
                    $this->project->setTranslations($translations);
                    $this->project->setCategory($this->form_category);
                    $this->project->setLicense($this->form_license);
                    $this->project->setText($this->form_text);
                    $this->project->setAllownl2br($this->form_allow_nl2br);
                    $this->project->setOneline($this->form_oneline);
                    $this->project->setPaypal($this->form_paypal);
                    $this->project->setCurrency($this->form_currency);

                    deleteCacheVersion('/projects/browse', TRUE);
                    deleteCacheVersion('/projects/tags', TRUE);
                    deleteCacheVersion('/project/'.$this->form_dbname);

                    global $baseurl;
                    Header('Location: '.$baseurl.'project/'.$this->project->getDbname());
                }
            }
        }
    }

    function showPage()
    {
        if (is_string($this->form_error))
            $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';

        if (is_string($this->form_info))
            $this->maincontent .= '<div class="box info">'.$this->form_info.'</div>';
        else
        {
            global $baseurl;
            $this->maincontent .= '<h1>'.i18n('Add a project').'</h1>
            <form action="'.getURLbyTags($this->page).'" method="post" enctype="multipart/form-data" id="form">
            <h3>'.i18n('Basic informations').'</h3>
            <p style="margin: 15px;">
            <strong>'.i18n('Project name:').'<span style="color: red;">&nbsp;*</span></strong><br />
            <input type="text" name="name" style="width: 350px;margin-bottom: 15px;" value="';
            if (!empty($this->form_name))
                $this->maincontent .= htmlspecialchars($this->form_name);
            elseif (isset($this->project_name))
                $this->maincontent .= $this->project_name;
            $this->maincontent .= '" /><br />
            <strong>'.i18n('URL name (%(regex)s):', array('regex' => '<em>0-9a-z_-</em>')).'<span style="color: red;">&nbsp;*</span></strong><br />
                '.$baseurl.'project/&nbsp;&nbsp;<input type="text" name="dbname" maxlength="30" value="';
            if (!empty($this->form_dbname))
                $this->maincontent .= htmlspecialchars($this->form_dbname);
            elseif (isset($this->project_name))
                $this->maincontent .= $this->project_dbname;
            $this->maincontent .= '" '.( ($this->action != 'add') ? 'disabled="disabled"' : '' ).' /><br /><br />
            <strong>'.i18n('One line description:').'<span style="color: red;">&nbsp;*</span></strong><br />
                <input type="text" name="oneline" style="width: 350px;margin-bottom: 15px;" value="';
            if (!empty($this->form_oneline))
                $this->maincontent .= htmlspecialchars($this->form_oneline);
            elseif (isset($this->project_oneline))
                $this->maincontent .= $this->project_oneline;
            $this->maincontent .= '" /><br />
            <strong>'.i18n('Website:').'</strong><br />
                <input type="text" name="website" style="width: 350px;margin-bottom: 15px;" value="';
            if (!empty($this->form_website))
                $this->maincontent .= htmlspecialchars($this->form_website);
            elseif (isset($this->project_website))
                $this->maincontent .= $this->project_website;
            $this->maincontent .= '" /><br />';

            if ($this->donation)
            {
                $this->maincontent .= '<strong>'.i18n('Paypal ID for donation:').'</strong><br />
                <input type="text" name="paypal" style="width: 350px;margin-bottom: 15px;" value="';
                if (!empty($this->form_paypal))
                    $this->maincontent .= htmlspecialchars($this->form_paypal);
                elseif (isset($this->project_paypalid))
                    $this->maincontent .= $this->project_paypalid;
                $this->maincontent .= '" /><br />
            
                <strong>'.i18n('Paypal currency:').'</strong><br />
                <select name="currency" style="width: 355px;margin-bottom: 15px;">';
                $currency_list = array('EUR' => 'Euro (EUR)',
                                       'USD' => 'United States Dollar (USD)');

                foreach ($currency_list as $key => $value)
                {
                    if (!empty($this->form_currency))
                        $selected = $this->form_currency;
                    elseif (isset($this->project_paypalcur))
                        $this->maincontent .= $this->project_paypalcur;

                    $this->maincontent .= '<option value="'.$key.'" ';
                    if (!empty($selected) && $selected == $key)
                        $this->maincontent .= 'selected="selected"';
                    $this->maincontent .= '>'.$value.'</option>';
                }
                $this->maincontent .= '</select><br />';
            }

            $this->maincontent .= '<strong>'.i18n('Logo:').'<span style="color: red;">&nbsp;*</span></strong><br />';

            if ($this->action == 'edit')
                $this->maincontent .= '<label><input type="radio" name="logo" value="savesettings" checked="checked" /><em>'.i18n('Do not change the current logo').'</em></label><br />
                <label><input type="radio" name="logo" value="no" /><em>'.i18n('No logo').'</em></label><br />';
            else
                $this->maincontent .= '<label><input type="radio" name="logo" value="no" checked="checked" /><em>'.i18n('No logo').'</em></label><br />';

            $this->maincontent .= '</p>
                <div style="margin-left: 40px;padding-left: 10px;" class="border_left_dotted">
                <label><input type="radio" name="logo" value="url"';
                if ($selected == 'url')
                    $this->maincontent .= 'checked="checked"';                
                 $this->maincontent .= ' /><em>'.i18n('By URL:').'</em></label><br />
                    <input type="text" name="logo-url" style="width: 315px;margin-bottom: 15px;" /><br />
                <label><input type="radio" name="logo" value="upload"';
                if ($selected == 'upload')
                    $this->maincontent .= 'checked="checked"';
                $this->maincontent .= ' /><em>'.i18n('By upload:').'</em></label><br />
                    <input type="file" name="logo-upload" style="width: 350px;" /></div>

            <h3 style="margin-top: 20px;">'.i18n('Technical informations').'</h3>
            <p style="margin: 15px;">
            <strong>'.i18n('Tags (separated by a space):').'</strong><br />
                <input type="text" name="tags" style="width: 350px;margin-bottom: 15px;" value="';
            if (!empty($this->form_tags))
                $this->maincontent .= htmlspecialchars($this->form_tags);
            elseif (isset($this->project_tags))
                $this->maincontent .= $this->project_tags;
            $this->maincontent .= '" /><br />
            <strong>'.i18n('Platform(s):').'<span style="color: red;">&nbsp;*</span></strong><br />
                    <label><input type="radio" name="platform" value="all"';
                    if (!empty($this->form_platform))
                        if ($this->form_platform == '_')
                            $selected = explode(' ', $this->form_platform_);
                        else
                            $selected = $this->form_platform;
                    elseif (!empty($this->project_platform))
                        if ($this->project_platform != 'all')
                            $selected = explode(' ', $this->project_platform);
                        else
                            $selected = $this->project_platform;

                    if (!is_array($selected) && $selected != '_')
                        $this->maincontent .= 'checked="checked"';
                    $this->maincontent .= ' />&nbsp;'.i18n('Platform independant').'</label><br />
                    <label><input type="radio" name="platform" value="_"';
                    if ($selected == '_'|| is_array($selected))
                        $this->maincontent .= 'checked="checked"';
                    $this->maincontent .= '/>&nbsp;'.i18n('or:').'</label>
            </p>
                    <div style="margin-left: 40px;padding-left: 10px;margin-bottom: 15px;" class="border_left_dotted">
                    <label><input type="checkbox" name="platform-desc[]" value="posix"';
                    if (is_array($selected) && in_array('posix', $selected))
                        $this->maincontent .= 'checked="checked"';
                    $this->maincontent .= ' />&nbsp;'.'POSIX (GNU/Linux, BSD, UNIX)'.'</label><br />
                    <label><input type="checkbox" name="platform-desc[]" value="bsd"';
                    if (is_array($selected) && in_array('bsd', $selected))
                        $this->maincontent .= 'checked="checked"';
                    $this->maincontent .= ' />&nbsp;'.'BSD (*BSD, Mac OS)'.'</label><br />
                    <label><input type="checkbox" name="platform-desc[]" value="msdos"';
                    if (is_array($selected) && in_array('msdos', $selected))
                        $this->maincontent .= 'checked="checked"';
                    $this->maincontent .= ' />&nbsp;'.'MS-DOS - Microsoft Windows'.'</label><br />
                    <label><input type="checkbox" name="platform-desc[]" value="others"';
                    if (is_array($selected) && in_array('others', $selected))
                        $this->maincontent .= 'checked="checked"';
                    $this->maincontent .= ' />&nbsp;'.i18n('Others').'</label></div>
            <p style="margin: 15px;">
            <strong>'.i18n('Language(s):').'<span style="color: red;">&nbsp;*</span></strong><br />
                <select name="language[]" style="width: 350px;height: 100px;margin-bottom: 15px;" multiple="multiple">';

            foreach ($this->datas_language as $key => $value)
            {
                $this->maincontent .= '<option value="'.$key.'" ';
                if (is_array($this->form_code) && in_array($key, $this->form_code))
                    $this->maincontent .= 'selected="selected"';
                if (is_array($this->project_language) && in_array($key, $this->project_language))
                    $this->maincontent .= 'selected="selected"';

                $this->maincontent .= '>'.$value.'</option>';
            }
            
            $this->maincontent .= '</select><br />
            <strong>'.i18n('Translations:').'<span style="color: red;">&nbsp;*</span></strong><br />
                <select name="translations[]" style="width: 350px;height: 100px;" multiple="multiple">';

            asort($this->datas_i18n);
            foreach ($this->datas_i18n as $key => $value)
            {
                $this->maincontent .= '<option value="'.$key.'" ';
                if (is_array($this->form_i18n) && in_array($key, $this->form_i18n))
                    $this->maincontent .= 'selected="selected"';
                if (is_array($this->project_i18n) && in_array($key, $this->project_i18n))
                    $this->maincontent .= 'selected="selected"';

                $this->maincontent .= '>'.$value.'</option>';
            }
        
            $this->maincontent .= '</select><br />
            </p>

            <h3 style="margin-top: 20px;">'.i18n('Final informations').'</h3>
            <p style="margin: 15px;">
            <strong>'.i18n('Category:').'<span style="color: red;">&nbsp;*</span></strong><br />
            <select name="category" style="width: 350px;margin-bottom: 15px;">';

            foreach ($this->datas_category as $key => $value)
            {
                if (!empty($this->form_category))
                    $selected = $this->form_category;
                elseif (!empty($this->project_category))
                    $selected = $this->project_category;

                $this->maincontent .= '<option value="'.$key.'" ';
                if (!empty($selected) && $selected == $key)
                    $this->maincontent .= 'selected="selected"';
                $this->maincontent .= '>';

                $arr = explode('-', $key);
                if (!empty($arr[1]))                
                    $this->maincontent .= '&nbsp;&nbsp;&nbsp;&nbsp;';

                $this->maincontent .= $value.'</option>';
            }

            $this->maincontent .= '</select><br />
            <strong>'.i18n('License:').'<span style="color: red;">&nbsp;*</span></strong><br />
                <select name="license" style="width: 350px;margin-bottom: 10px;">';

            foreach ($this->datas_license as $key => $value)
            {
                if (!empty($this->form_license))
                    $selected = $this->form_license;
                elseif (!empty($this->project_license))
                    $selected = $this->project_license;

                $this->maincontent .= '<option value="'.$key.'" ';
                if (!empty($selected) && $selected == $key)
                    $this->maincontent .= 'selected="selected"';
                $this->maincontent .= '>'.$value.'</option>';
            }

            $this->maincontent .= '</select>
            </p>';

            $textview = getClass('textview', $this->ct_db);
            $this->maincontent .= '<h3>'.i18n('Describe your project').'<span style="color: red;">&nbsp;*</span></h3>
            <p style="margin: 15px;">';

            if (isset($this->form_allow_nl2br))
                $check = $this->form_allow_nl2br;
            elseif (isset($this->project_allow_nl2br))
                $check = $this->project_allow_nl2br;
            else
                $check = TRUE;

            if (!empty($this->form_text))
                $this->maincontent .= $textview->loadView(htmlspecialchars($this->form_text), $check);
            elseif (!empty($this->project_text))
                $this->maincontent .= $textview->loadView($this->project_text, $check);
            else
                $this->maincontent .= $textview->loadView('', $check);
 
            $this->maincontent .= '</p><p><input type="submit" class="submit" value="'.$this->title.'" /></p></form>';

        }

        return $this->maincontent;
    }
}
?>