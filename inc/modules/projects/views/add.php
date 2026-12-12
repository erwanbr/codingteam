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
    public $action,
           $aprivate,
           $config,
           $datas_category,
           $datas_i18n,
           $datas_language,
           $datas_license,
           $donation,
           $form_allow_nl2br,
           $form_category,
           $form_code,
           $form_currency,
           $form_dbname,
           $form_error,
           $form_i18n,
           $form_info,
           $form_license,
           $form_logo,
           $form_logo_,
           $form_name,
           $form_oneline,
           $form_paypal,
           $form_platform,
           $form_platform_,
           $form_private,
           $form_scm,
           $form_tags,
           $form_text,
           $form_website,
           $project,
           $project_allow_nl2br,
           $project_category,
           $project_dbname,
           $project_i18n,
           $project_language,
           $project_license,
           $project_logo,
           $project_name,
           $project_oneline,
           $project_paypalcur,
           $project_paypalid,
           $project_platform,
           $project_private,
           $project_scm,
           $project_tags,
           $project_text,
           $project_website,
           $title;

    private $ct_session, $ct_db, $page, $error, $langlist, $lang;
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

        // Exit if not logged
        if (!$this->ct_session->isLogged())
            $this->error->displayError(i18n('You cannot add a project before '.
                                            'your registration.'), 0);

        // Check if ADD or EDIT
        if (!empty($this->page[3]) && preg_match('/^[0-9a-z_-]+$/D', $this->page[3]))
        {
            // Load project informations
            $this->project = getClass('projects.projects', $this->ct_db);
            $projects = $this->project->load($this->page[3], 'dbname');
            
            if (!$projects)
                $this->error->displayError(i18n('Project not found.'), 0, '404 Not Found');

            // Verify if user can do this
            if (!is_level($_SESSION['id'], 'administrator', $this->ct_db) &&
                !is_affiliation($_SESSION['id'], $this->project->getId(),
                                                 $this->ct_db, 'project'))
                $this->error->displayError(i18n('You cannot edit a project '.
                                                'that are not yours.'), 0);

            // Verify that the project is ready to show
            if (!$this->project->getValidity() && !is_level($_SESSION['id'],
                'administrator', $this->ct_db))
                $this->error->displayError(i18n('This project have to be '.
                                                'validated.'), 0); 

            // Project information
            $this->project_name = htmlspecialchars($this->project->getName());
            $this->project_dbname = htmlspecialchars($this->project->getDbname());
            $this->project_website = htmlspecialchars($this->project->getWebsite());
            $this->project_paypalid = htmlspecialchars($this->project->getPaypal());
            $this->project_tags = htmlspecialchars($this->project->getTags());
            require_once(CT_BASEDIR.'/inc/classes/textview.php');
            $this->project_text = htmlspecialchars(Textview::forEdition($this->project->getText(),
                                                                        $this->project->getAllownl2br()));
            $this->project_allow_nl2br = $this->project->getAllownl2br();
            $this->project_paypalcur = $this->project->getCurrency();
            $this->project_license = $this->project->getLicense();
            $this->project_category = $this->project->getCategory();
            $this->project_language = explode(' ', $this->project->getLanguages());
            $this->project_i18n = explode(' ', $this->project->getTranslations());
            $this->project_platform = $this->project->getPlatforms();
            $this->project_logo = $this->project->getLogo();
            $this->project_oneline = htmlspecialchars($this->project->getOneline());
            $this->project_private = $this->project->getPrivacy();
            $this->project_scm = $this->project->getSCM();

            $this->action = 'edit';
        }
        else
            $this->action = 'add';

        if ($this->action == 'add')
            $this->title = i18n('Add a project');
        else
            $this->title = i18n('Edit %(project)s', array('project' => $this->project_name));

        // Meta tags
        $this->metatags = array('title'      => $this->title,
                                'javascript' => array('public/textview-func.js', 'public/forms.js'));

        // Load global datas
        require(CT_BASEDIR.'/inc/data/language.php');
        require(CT_BASEDIR.'/inc/data/i18n.php');
        require(CT_BASEDIR.'/inc/data/categories.php');
        require(CT_BASEDIR.'/inc/data/licenses.php');
        $this->datas_language = $language;
        $this->datas_i18n = $i18n;
        $this->datas_category = $categories;
        $this->datas_license = $licenses;

        $this->config = getClass('config', $this->ct_db);

        if (!$this->config->get('projects', 'allow-adding') && $this->action == 'add')
            $this->error->displayError(i18n('Adding project has been '.
                                            'temporarily disabled.'), 0);

        $this->donation = $this->config->get('projects', 'allow-donation');
        $this->aprivate = $this->config->get('projects', 'allow-private');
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
                if ($key != 'translations' && $key != 'language' &&
                    $key != 'platform-desc' && !is_scalar($value))
                    exit('Error.');

            $projects = getClass('projects.projects', $this->ct_db);

            // Texts are now written in Markdown
            require_once(CT_BASEDIR.'/inc/classes/textview.php');
            $this->form_allow_nl2br = Textview::FORMAT_MARKDOWN;

            $this->form_name = $this->ct_db->cleanentry($_POST['name'], TRUE);
            if (empty($this->form_name))
                $this->form_error = i18n('You should write the name of your project.');

            if ($this->action == 'add')
            {
                $this->form_dbname = $this->ct_db->cleanentry($_POST['dbname'], TRUE);
                if (empty($this->form_dbname) && $this->action == 'add')
                    $this->form_error = i18n('You should write the URL name of your project.');
                if (!preg_match('/^[0-9a-z_-]+$/D', $this->form_dbname) && $this->action == 'add')
                    $this->form_error = i18n('No special characters in URL name '.
                                             '(Authorized characters are 0-9, a-z and _-).');
                if ($this->action == 'add' && $projects->ProjectExist($this->form_dbname, 'dbname'))
                    $this->form_error = i18n('This project already exists.');
                if ($this->form_dbname == '_apache' || $this->form_dbname == '_authz')
                    $this->form_error = i18n('Unauthorized.');
            }

            $this->form_website = $this->ct_db->cleanentry($_POST['website'], TRUE);
            if (!empty($this->form_website) &&
                !preg_match('#^https?://#i', $this->form_website))
                $this->form_error = i18n('Website address should start with http:// or https://.');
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

            if ($this->action == 'add')
            {
                $this->form_scm = $this->ct_db->cleanentry($_POST['scm'], TRUE);
                if (!in_array($this->form_scm, array('subversion', 'mercurial', 'git')))
                    exit('Error.');
            }

            if (!isset($_POST['translations']))
                $this->form_error = i18n('You should choose the available '.
                                         'translations for your project.');
            else
            {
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
                    $this->form_error = i18n('You should choose the available '.
                                             'translations for your project.');
            }

            if (!isset($_POST['language']))
                $this->form_error = i18n('You should choose the '.
                                         'languages of your project.');
            else
            {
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
                    $this->form_error = i18n('You should choose the '.
                                             'languages of your project.');
            }

            if ($this->aprivate)
            {
                if (isset($_POST['is_private']))
                    $this->form_private = TRUE;
                else
                    $this->form_private = FALSE;
            }
            else
                $this->form_private = NULL;

            $this->form_logo = $this->ct_db->cleanentry($_POST['logo'], TRUE);
            switch ($this->form_logo)
            {
            case 'no':
                $this->form_logo_ = '!none!';
                break;

            case 'url':
                $this->form_logo_ = $this->ct_db->cleanentry($_POST['logo-url'], TRUE);
                if (empty($this->form_logo_))
                    $this->form_error = i18n('You should choose the URL of '.
                                             'the logo for your project.');
                break;
            
            case 'upload':
                if (empty($this->form_dbname) && !empty($this->project_dbname))
                    $dbn = $this->project_dbname;
                else
                    $dbn = $this->form_dbname;
                $content_dir = CT_BASEDIR.'/public/upload/projects/'.strtolower($dbn).'/';
                $tmp_file = $_FILES['logo-upload']['tmp_name'];

                if(!is_uploaded_file($tmp_file))
                    $this->form_error = i18n('File not found.');

                if(!is_safe_upload_name($_FILES['logo-upload']['name']))
                    exit('Error: Unidentified error occurred.');
    
                $type_file = $_FILES['logo-upload']['type'];

                if(!strstr($type_file, 'jpg') && !strstr($type_file, 'jpeg') &&
                   !strstr($type_file, 'bmp') && !strstr($type_file, 'gif') &&
                   !strstr($type_file, 'png'))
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
                $plat = '';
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
                    $this->form_error = i18n('You should choose the available '.
                                             'platforms for your project.');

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

                    if ($this->ct_session->isLogged())
                        if (is_level($_SESSION['id'], 'administrator', $this->ct_db))
                            $projectneedvalidate = FALSE;

                    if ($projectneedvalidate)
                    {
                        $this->form_info = i18n('Your project have been added '.
                                                'to the queue and have to be validated!');
                        $project_validity = FALSE;

                        // Global administrators notification
                        $notif = getClass('notifications', $this->ct_db);
                        $usercl = getClass('users.user', $this->ct_db);
                        $admins = $usercl->getAdministrators();

                        $subject = array('A new project has been added', array());
                        $message = array('A new project has been added and is waiting for its validation. '.
                                         'Click here: %(link)s', array('link' => CT_BASEURL.'admin/projects/validate'));

                        foreach ($admins as $admin)
                        {
                            $admin_id = $admin['id'];
                            $admin_us = getUser($admin_id, $this->ct_db);
                            $notif->send($admin_id, $subject, $message, $this->lang);
                        }
                    }
                    else
                    {
                        $user = getUser($_SESSION['id'], $this->ct_db);

                        $scmadmin = getClass('project.scmadmin', array($this->form_scm, strtolower($this->form_dbname)));
                        if ($scmadmin->createRepository())
                        {
                            $scmadmin->addUser($user->getNickname(), $user->getApache_password());

                            if (!is_null($this->form_private))
                                $scmadmin->togglePrivate($this->form_private);
                        }
    
                        $this->form_info = i18n('Your project has been added to CodingTeam!');
                        $project_validity = TRUE;
                    }

                    if (is_null($this->form_private))
                        $this->form_private = FALSE;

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
                                                'is_private' => $this->form_private,
                                                'mail_paypal' => $this->form_paypal,
                                                'cur_paypal' => $this->form_currency,
                                                'scm' => $this->form_scm));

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

                    if (!is_null($this->form_private))
                    {
                        $scmadmin = getClass('project.scmadmin',
                                             array($this->project_scm,
                                                   $this->project_dbname));

                        $scmadmin->togglePrivate($this->form_private);

                        $this->project->setPrivacy($this->form_private);
                    }

                    deleteCacheVersion('/projects/browse', TRUE);
                    deleteCacheVersion('/projects/tags', TRUE);
                    deleteCacheVersion('/project/'.$this->project_dbname);

                    if ($this->project->getValidity())
                        Header('Location: '.CT_BASEURL.'project/'.
                                            $this->project->getDbname());
                    else
                        Header('Location: '.CT_BASEURL.'admin/projects/validate');
                }
            }
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'add.tpl';

        $construct['form_error'] = $this->form_error;
        $construct['form_info'] = $this->form_info;
        $construct['form_action'] = $this->action;
        $construct['form_submit'] = $this->title;

        $construct['can_donate'] = $this->donation;

        // Basic
        $construct['allow_private_projects'] = $this->aprivate;
        if (!empty($this->form_private))
            $construct['form_private'] = $this->form_private;
        elseif (isset($this->project_private))
            $construct['form_private'] = $this->project_private;
        else
            $construct['form_private'] = FALSE;

        if (!empty($this->form_name))
            $construct['form_name'] = htmlspecialchars($this->form_name);
        elseif (isset($this->project_name))
            $construct['form_name'] = $this->project_name;
        else
            $construct['form_name'] = '';

        if (!empty($this->form_dbname))
            $construct['form_dbname'] = htmlspecialchars($this->form_dbname);
        elseif (isset($this->project_dbname))
            $construct['form_dbname'] = $this->project_dbname;
        else
            $construct['form_dbname'] = '';

        if (!empty($this->form_oneline))
            $construct['form_oneline'] = htmlspecialchars($this->form_oneline);
        elseif (isset($this->project_oneline))
            $construct['form_oneline'] = $this->project_oneline;
        else
            $construct['form_oneline'] = '';

        if (!empty($this->form_website))
            $construct['form_website'] = htmlspecialchars($this->form_website);
        elseif (isset($this->project_website))
            $construct['form_website'] = $this->project_website;
        else
            $construct['form_website'] = '';

        $construct['categories'] = $this->datas_category;
        if (!empty($this->form_category))
            $construct['form_c'] = $this->form_category;
        elseif (!empty($this->project_category))
            $construct['form_c'] = $this->project_category;
        else
            $construct['form_c'] = '';

        $construct['licenses'] = $this->datas_license;
        if (!empty($this->form_license))
            $construct['form_lic'] = $this->form_license;
        elseif (!empty($this->project_license))
            $construct['form_lic'] = $this->project_license;
        else
            $construct['form_lic'] = '';

        if (!empty($this->form_scm))
            $construct['form_scm'] = $this->form_scm;
        else
            $construct['form_scm'] = 'subversion';

        $construct['form_select'] = '';
        if (!empty($this->form_logo))
            if ($this->form_logo == 'url')
                $construct['form_select'] = 'url';
            elseif ($this->form_logo == 'upload')
                $construct['form_select'] = 'upload';

        // Logo (if edit)
        if ($this->action == 'edit')
        {
            $logo = $this->project_logo;
            $file = 'public/upload/projects/'.$this->project_dbname.'/'.$logo;
        
            if ($logo == '!none!')
                $logourl = 'public/images/icons/project-logo_128.png';
            elseif (file_exists(CT_BASEDIR.'/'.$file))
                $logourl = 'project/'.$this->project_dbname.'/upload/'.$logo;
            else
                $logourl = $logo;

            $construct['form_preview_logo'] = $logourl;
        }

        $construct['logo_none'] = 'public/images/icons/project-logo_128.png';
        $construct['form_logo_url'] = ($construct['form_select'] == 'url') ? htmlspecialchars((string)$this->form_logo_) : '';
        $construct['base'] = CT_BASEURL;

        // Categories, by group
        $construct['category_groups'] = array();
        foreach ($this->datas_category as $key => $value)
        {
            $group = explode('-', $key)[0];
            if (!isset($construct['category_groups'][$group]))
                $construct['category_groups'][$group] = array('name' => $this->datas_category[$group] ?? $value, 'items' => array());
            $construct['category_groups'][$group]['items'][$key] = ($key == $group) ? i18n('%(category)s (in general)', array('category' => $value)) : $value;
        }

        // Donation
        if (!empty($this->form_paypal))
            $construct['form_paypal'] = htmlspecialchars($this->form_paypal);
        elseif (isset($this->project_paypalid))
            $construct['form_paypal'] = $this->project_paypalid;
        else
            $construct['form_paypal'] = '';

        $construct['currency_list'] = array('EUR' => 'Euro (EUR)',
                                            'USD' => 'United States Dollar (USD)');

        if (!empty($this->form_currency))
            $construct['form_currency'] = htmlspecialchars($this->form_currency);
        elseif (isset($this->project_paypalcur))
            $construct['form_currency'] = $this->project_paypalcur;
        else
            $construct['form_currency'] = 'USD';

        // Technical
        if (!empty($this->form_tags))
            $construct['form_tags'] = htmlspecialchars($this->form_tags);
        elseif (isset($this->project_tags))
            $construct['form_tags'] = $this->project_tags;
        else
            $construct['form_tags'] = '';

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

        if (isset($selected))
        {
            if (!is_array($selected) && $selected != '_')
                $construct['form_system'] = 'all';
            elseif ($selected == '_'|| is_array($selected))
                $construct['form_system'] = '_';

            $construct['form_p'] = (array)$selected;
        }
        else
        {
            $construct['form_system'] = 'all';
            $construct['form_p'] = array();
        }

        uasort($this->datas_language, 'strnatcasecmp');
        $construct['languages'] = $this->datas_language;
        $construct['form_l'] = array();
        if (isset($this->form_code) && is_array($this->form_code))
            $construct['form_l'] = $this->form_code;
        elseif (isset($this->project_language) && is_array($this->project_language))
            $construct['form_l'] = $this->project_language;

        asort($this->datas_i18n);
        $construct['i18n'] = $this->datas_i18n;
        $construct['form_i'] = array();
        if (isset($this->form_i18n) && is_array($this->form_i18n))
            $construct['form_i'] = $this->form_i18n;
        elseif (isset($this->project_i18n) && is_array($this->project_i18n))
            $construct['form_i'] = $this->project_i18n;

        $textview = getClass('textview', $this->ct_db);

        if (isset($this->form_allow_nl2br))
            $check = $this->form_allow_nl2br;
        elseif (isset($this->project_allow_nl2br))
            $check = $this->project_allow_nl2br;
        else
            $check = TRUE;

        if (!empty($this->form_text))
            $construct['textview'] = $textview->loadView(htmlspecialchars($this->form_text), $check);
        elseif (!empty($this->project_text))
            $construct['textview'] = $textview->loadView($this->project_text, $check);
        else
            $construct['textview'] = $textview->loadView('', $check);

        return $construct;
    }
}
?>