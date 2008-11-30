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

        if ($this->page[1] == 'api' && !empty($this->page[2]))
            $project_to_show = $this->page[3];
        else
            $project_to_show = $this->page[2];

        if (!ereg("^[0-9a-z_-]+$", $project_to_show))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($project_to_show, 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0);

        $this->isvalid = $this->project->getValidity();
        if (!$this->isvalid)
            $this->error->displayError(i18n('This project have to be validated.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->logo = htmlspecialchars($this->project->getLogo());
        $this->tags = htmlspecialchars($this->project->getTags());
        $this->text = $this->project->getText();
        $this->allow_nl2br = $this->project->getAllownl2br();
        $this->userid = $this->project->getUserid();
        $this->date = $this->project->getDate();
        $this->category = $this->project->getCategory();
        $this->license = $this->project->getLicense();
        $this->translations = $this->project->getTranslations();
        $this->languages = $this->project->getLanguages();
        $this->targetsystem = $this->project->getPlatforms();
        $this->paypal = htmlspecialchars($this->project->getPaypal());
        $this->currency = $this->project->getCurrency();
        $this->downloads = $this->project->getDownloads();

        $user = getUser($this->userid, $this->ct_db);
        $this->username = htmlspecialchars($user->getNickname());
        $this->userid = $user->getId();

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_versions = getClass('project.versions', $this->ct_db);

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

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        $this->metatags = array('title'       => $this->name,
                                'feed'        => 'project/'.$this->dbname.'/timeline',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showAPI()
    {
        global $basedir;
        global $baseurl;

        $available_status = array('planned' => i18n('Planned'),
                                  'development' => i18n('Development'),
                                  'testing' => i18n('Testing'),
                                  'alpha' => i18n('Alpha'),
                                  'beta' => i18n('Beta'),
                                  'stable' => i18n('Stable'),
                                  'abandonned' => i18n('Abandonned')
                                 );

        $version_stable = $this->project_versions->getLastVersion($this->id, 'stable');
        $version_overall = $this->project_versions->getLastVersion($this->id);

        $administrators_list = array(0 => $this->username);
        $developers_list = array(0 => $this->username);
        $admins = $this->project_admins->getAdmins($this->id, 'project');

        for ($i=1; $i<=sizeof($admins); $i++)
        {
            $onenewadmin = getUser($admins[$i - 1]['userid'], $this->ct_db);
            $nick = htmlspecialchars($onenewadmin->getNickname());
            
            array_push($administrators_list, $nick);

            if ($admins[$i - 1]['role'] == 'projectleader' OR $admins[$i - 1]['role'] == 'developer')
                array_push($developers_list, $nick);
        }

        $languages_list = explode(' ', $this->languages);
        for ($i=0; $i<count($languages_list); $i++)
            if (empty($languages_list[$i]))
                unset($languages_list[$i]);

        // Create the OpenForge document
        Header("Content-Type: application/xml; charset=utf-8");
        $xml = new DOMDocument('1.0', 'utf-8');
        $openforge = $xml->createElement('openforge');
        $xml->appendChild($openforge);

        // Append the forge info
        $forge = $openforge->appendChild($xml->createElement('forge'));
        $forge->appendChild($xml->createElement('name', 'CodingTeam'));
        $forge->appendChild($xml->createElement('url', $baseurl));
        $forge->appendChild($xml->createElement('version', file_get_contents($basedir.'/VERSION')));
        $forge->appendChild($xml->createElement('apiversion', '0.1'));

        // Append the results sended by the module
        $project = $xml->createElement('project');

        $project->appendChild($xml->createElement('name', $this->dbname));
        $project->appendChild($xml->createElement('title', $this->name));

        if ($version_stable)
        {
            $state = $xml->createElement('state', $available_status[$version_stable[0]['status']]);
            $state->setAttribute('common', $version_stable[0]['status']);
            $project->appendChild($state);
        }
        elseif ($version_overall)
        {
            $state = $xml->createElement('state', $available_status[$version_overall[0]['status']]);
            $state->setAttribute('common', $version_overall[0]['status']);
            $project->appendChild($state);
        }

        $project->appendChild($xml->createElement('downloads', $this->downloads));

        $administrators = $xml->createElement('administrators');
        foreach ($administrators_list as $admin)
            $administrators->appendChild($xml->createElement('administrator', $admin));
        $project->appendChild($administrators);

        $developers = $xml->createElement('developers');
        foreach ($developers_list as $admin)
            $developers->appendChild($xml->createElement('developer', $admin));
        $project->appendChild($developers);

        $project->appendChild($xml->createElement('date', convertDate($this->date, 'datetime', 'rfc')));

        $project->appendChild($xml->createElement('description', nl2br($this->text)));


        $infos = $xml->createElement('info');

        $licenses = $xml->createElement('licenses');
        $license = $xml->createElement('license', $this->datas_license[$this->license]);
        $license->setAttribute('common', $this->license);
        $licenses->appendChild($license);
        $infos->appendChild($licenses);

        $languages = $xml->createElement('languages');
        foreach ($languages_list as $lang)
        {
            $language = $xml->createElement('language', $this->datas_language[$lang]);
            $language->setAttribute('common', $lang);
            $languages->appendChild($language);
        }
        $infos->appendChild($languages);

        $project->appendChild($infos);


        $urls = $xml->createElement('url');
        $urls->appendChild($xml->createElement('home', $baseurl.'project/'.$this->dbname));
        $urls->appendChild($xml->createElement('download', $baseurl.'project/'.$this->dbname.'/download'));
        $urls->appendChild($xml->createElement('screenshot', $baseurl.'project/'.$this->dbname.'/screenshots'));
        $project->appendChild($urls);


        $openforge->appendChild($project);

        // Show the result
        $xml->formatOutput = TRUE;
        echo $xml->saveXML();
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
            {
                if (isset($_POST['delete-admin']))
                {
                    $admin = $this->ct_db->cleanentry($_POST['delete-admin'], TRUE);

                    // Get exadmin
                    if (!ereg("^[0-9A-Za-z_-]+$", $admin))
                        exit('Error.');

                    $exadmin = getUser($admin, $this->ct_db, 'nickname');
                    $userid = $exadmin->getId();

                    $project_admins = getClass('project.admins', $this->ct_db);

                    // Remove administrator rights
                    $project_admins->removeAdmin($this->id, $userid);
                
                    $svnadmin = getClass('project.svnadmin', $this->dbname);
                    if ($svnadmin)
                        $svnadmin->deleteUser($exadmin->getNickname());

                }
                if (isset($_POST['nickname']) && isset($_POST['role']))
                {
                    $projectid = $this->id;
                    $usernick = $this->ct_db->cleanentry($_POST['nickname'], TRUE);
                    $role = $this->ct_db->cleanentry($_POST['role'], TRUE);
            
                    if (!in_array($role, array('projectleader', 'graphicdesigner', 'developer', 'translater', 'packager', 'contributer')))
                        exit('Error.');

                    $newadmin = getUser($usernick, $this->ct_db, 'nickname');
                    if (!$newadmin)
                        $this->form_error = i18n('This member was not found!');
                    else
                    {
                        $userid = $newadmin->getId();
                        if ($userid == $this->userid)
                            $this->form_error = i18n('You cannot add the project initiator as administrator!');
                    }

                    if (!$this->form_error)
                    {
                        $apache_password = $newadmin->getApache_password();

                        // As inc/classes/session.php:190, will be deleted
                        if (empty($apache_password))
                            exit('Error: user-need-login.');

                        $this->project_admins->addAdmin($projectid, $newadmin->getId(), $role);

                        $svnadmin = getClass('project.svnadmin', $this->dbname);
                        if ($svnadmin)
                        {
                            $svnadmin->deleteUser($newadmin->getNickname());
                            $svnadmin->addUser($newadmin->getNickname(), $apache_password);
                        }
                    }
                }
                elseif (isset($_POST['version-currentname']))
                {
                    $version = $this->ct_db->cleanentry($_POST['version-currentname'], TRUE);
                    $status = $this->ct_db->cleanentry($_POST['status'], TRUE);

                    if (!in_array($status, array('planned', 'development', 'testing', 'alpha', 'beta', 'stable', 'abandonned')))
                        exit('Error.');

                    if (!$this->form_error && $this->project_versions->versionExist($this->id, $version))
                    {
                        if (isset($_POST['delete']))
                            $this->project_versions->deleteVersion($this->id, $version);
                        else
                            $this->project_versions->editVersion($this->id, $version, $status);
                    }
                }
                elseif (isset($_POST['version']) && isset($_POST['status']))
                {
                    $projectid = $this->id;
                    $version = $this->ct_db->cleanentry($_POST['version'], TRUE);
                    $status = $this->ct_db->cleanentry($_POST['status'], TRUE);
            
                    if (!in_array($status, array('planned', 'development', 'testing', 'alpha', 'beta', 'stable', 'abandonned')))
                        exit('Error.');

                    if (!ereg("^[0-9A-Za-z._-]+$", $version))
                        $this->form_error = i18n('No special characters in version number!');

                    if (!$this->form_error)
                        $this->project_versions->addVersion($projectid, $version, $status);
                }
            }

        deleteCacheVersion('/project/'.$this->dbname);
    }

    function showPage()
    {
        global $basedir;
        $file = 'public/upload/projects/'.$this->dbname.'/'.$this->logo;

        if ($this->logo == '!none!')
            $logourl = 'public/images/icons/mimetypes/application-x-executable_big.png';
        elseif (file_exists($basedir.'/'.$file))
            $logourl = 'project/'.$this->dbname.'/upload/'.$this->logo;
        else
            $logourl = $this->logo;

        $this->maincontent .= '<div style="float: right;padding-left: 5px;margin-left: 5px;padding-right: 5px;width: 40%;" class="background_minor border_bottom border_left">
        <a href="api/project/'.$this->dbname.'">
        <span style="background-image: url(\'public/images/icons/mimetypes/text-html.png\');" class="button">'.i18n('OpenForge API').'</span></a>';

        $donation = $this->config->get('projects', 'allow-donation');

        if (!empty($this->paypal) && $donation)
            $this->maincontent .= '<a href="https://www.paypal.com/cgi-bin/webscr?cmd=_donations&amp;business='.urlencode($this->paypal).'&amp;item_name='.$this->name.'%20Donation&amp;no_shipping=1&amp;no_note=1&amp;tax=0&amp;currency_code='.$this->currency.'&amp;bn=PP%2dDonationsBF&amp;charset=UTF%2d8">
            <span style="background-image: url(\'public/images/icons/mimetypes/application-certificate.png\');" class="button">'.i18n('Make a donation').'</span></a>';

        $admins = $this->project_admins->getAdmins($this->id, 'project');
        $css = ( (sizeof($admins) > 0) ? 'border_bottom_dotted' : '' );

        $this->maincontent .= '<hr />
        <strong>'.i18n('Project administrators').'</strong>

        <table style="padding-left: 10px;width: 100%;">
        <tr><td style="width: 65%;" class="background_minor '.$css.'"><a href="users/show/'.$this->username.'">'.$this->username.'</a></td>';

        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                $this->maincontent .= '<td style="width: 25%;" class="background_minor '.$css.'">'.i18n('Project leader').'</td>
                <td style="width: 10%;" class="background_minor '.$css.'">&nbsp;</td>';
            else
                $this->maincontent .= '<td class="background_minor '.$css.'">'.i18n('Project leader').'</td>';
        else
            $this->maincontent .= '<td class="background_minor '.$css.'">'.i18n('Project leader').'</td>';

        $this->maincontent .= '</tr>';

        $working = array('projectleader' => i18n('Project leader'),
                         'graphicdesigner' => i18n('Graphic designer'),
                         'developer' => i18n('Developer'),
                         'translater' => i18n('Translater'),
                         'packager' => i18n('Packager'),
                         'contributer' => i18n('Contributer'));

        for ($i=1; $i<=sizeof($admins); $i++)
        {
            $onenewadmin = getUser($admins[$i - 1]['userid'], $this->ct_db);
            $nick = htmlspecialchars($onenewadmin->getNickname());

            $css = ( (sizeof($admins) > $i) ? 'border_bottom_dotted' : '' );

            $this->maincontent .= '<tr><td class="background_minor '.$css.'"><a href="users/show/'.$nick.'">'.$nick.'</a></td>
            <td class="background_minor '.$css.'">'.$working[$admins[$i - 1]['role']].'</td>';

            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $this->maincontent .= '<td class="background_minor '.$css.'">
                    <form action="'.getURLbyTags($this->page).'" method="post">
                      <p style="padding:0;margin:0;">
                        <input type="hidden" name="delete-admin" value="'.$nick.'" />
                        <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin:0;" />
                      </p>
                    </form></td>';

            $this->maincontent .= '</tr>';

        }
        $this->maincontent .= '</table>

        </div>
        <h1>'.$this->name.'</h1>
        <a href="'.$logourl.'">
        <img src="'.$logourl.'" alt="'.$this->dbname.'" style="float: left;width: 80px;height: 80px;margin: 10px;padding-right: 20px;" /></a>
        <ul>
        <li>'.i18n('Project initiator: ').'<a href="users/show/'.$this->username.'"><strong>'.$this->username.'</strong></a></li>
        <li>'.i18n('Added: ').'<strong>'.i18nDate($this->date, $this->lang).'</strong></li>
        <li>'.i18n('Category: ');

        $catarray = explode('-', $this->category);
        for ($j=0; $j<count($catarray); $j++)
        {
            if ($j == 0)
                $cat = $catarray[$j];
            else
                $cat = $catarray[0].'-'.$catarray[$j];

            $this->maincontent .= '<a href="projects/browse/category/'.$cat.'"><strong>'.$this->datas_category[$cat].'</strong></a>';
            if ($this->category == $catarray[0].'-'.$catarray[$j + 1])
                $this->maincontent .= ' » ';
        }
        
        $this->maincontent .= '</li>
        <li>'.i18n('License: ').'<a href="projects/browse/license/'.$this->license.'"><strong>'.$this->datas_license[$this->license].'</strong></a></li>
        <li>'.i18n('Overall downloads number: ').'<strong>'.$this->downloads.'</strong></li>
        </ul>
        <h2>'.i18n('Technical specifications').'</h2>
        <div class="toolbuttons">
          <a href="project/'.$this->dbname.'/bugs/add" class="tbugs">'.i18n('Report a bug').'</a>
          <a href="project/'.$this->dbname.'/forum/add" class="tforum">'.i18n('Post a new topic').'</a>
        </div>
        <ul>
        <li>'.i18n('Language(s): ');
        $language_list = explode(' ', $this->languages);
        for($i=0; $i<sizeof($language_list); $i++)
            if (!empty($language_list[$i]))
            $this->maincontent .= '<a href="projects/browse/language/'.$language_list[$i].'"><strong>'.$this->datas_language[$language_list[$i]].'</strong></a> ';
        $this->maincontent .= '</li>
        
        <li>'.i18n('Available translation(s): ');
        $i18n_list = explode(' ', $this->translations);
        for($i=0; $i<sizeof($i18n_list); $i++)
            if (!empty($i18n_list[$i]))
            $this->maincontent .= '<a href="projects/browse/translation/'.$i18n_list[$i].'"><strong>'.$this->datas_i18n[$i18n_list[$i]].'</strong></a> ';
        $this->maincontent .= '</li>
        
        <li>'.i18n('Targeted system(s): ');
        if (!strstr($this->targetsystem, ' '))
            $this->maincontent .= '<a href="projects/browse/system/all"><strong>'.i18n('Platform independant').'</strong></a>';
        else
        {
            $system_list = explode(' ', $this->targetsystem);

            for($i=0; $i<sizeof($system_list); $i++)
                if (!empty($system_list[$i]))
                {
                    switch($system_list[$i])
                    {
                    case 'posix':
                        $platform = 'POSIX (GNU/Linux, BSD, UNIX)';
                        break;

                    case 'bsd':
                        $platform = 'BSD (*BSD, Mac OS)';
                        break;

                    case 'msdos':
                        $platform = 'MS-DOS - Microsoft Windows';
                        break;

                    case 'others':
                        $platform = i18n('Others');
                        break;
                    }

                    $this->maincontent .= '<a href="projects/browse/system/'.$system_list[$i].'"><strong>'.$platform.'</strong></a> ';
                }
        }
        $this->maincontent .= '</li>

        <li>'.i18n('Tag(s): ');
        $tags_list = explode(' ', $this->tags);
        for($i=0; $i<sizeof($tags_list); $i++)
            if (!empty($tags_list[$i]))
            $this->maincontent .= '<a href="projects/tags/'.$tags_list[$i].'"><strong>'.$tags_list[$i].'</strong></a> ';
        $this->maincontent .= '</li>';

        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
            {
                $this->maincontent .= '<li><strong>'.i18n('Project administration:').'</strong>
                <a href="projects/add/'.$this->dbname.'">'.i18n('Edit').'</a> -
                <a href="projects/delete/'.$this->dbname.'">'.i18n('Delete').'</a></li>';
            }
        
        $available_status = array('planned' => i18n('Planned'),
                                  'development' => i18n('Development'),
                                  'testing' => i18n('Testing'),
                                  'alpha' => i18n('Alpha'),
                                  'beta' => i18n('Beta'),
                                  'stable' => i18n('Stable'),
                                  'abandonned' => i18n('Abandonned')
                                 );

        $colors = array('planned' => 'AFEEEE',
                        'development' => 'E0FFFF',
                        'testing' => 'FAEBD7',
                        'alpha' => 'EEE9BF',
                        'beta' => 'FFFACD',
                        'stable' => 'C1FFC1',
                        'abandonned' => 'EEE8AA'
                       );

        
        $this->maincontent .= '</ul>
        <div class="center">';

        $laststable = $this->project_versions->getLastVersion($this->id, 'stable');
        $lastdev = $this->project_versions->getLastVersion($this->id, 'development');
        if ($laststable)
            $this->maincontent .= i18n('Latest stable version: %(version)s', array('version' =>
            '<a href="project/'.$this->dbname.'/bugs/version/'.$laststable[0]['version'].'/forceclosed"><strong>'.$laststable[0]['version'].'</strong></a>'));

        if ($laststable && $lastdev)
            $this->maincontent .= ' - ';
        elseif (!$laststable && !$lastdev)
            $this->maincontent .= i18n('No versions found!');

        if ($lastdev)
            $this->maincontent .= i18n('Latest development version: %(version)s', array('version' =>
            '<a href="project/'.$this->dbname.'/bugs/version/'.$lastdev[0]['version'].'/forceclosed"><strong>'.$lastdev[0]['version'].'</strong></a>'));

        $this->maincontent .= '</div>';


        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
            {
                $this->maincontent .= '<div class="adminbox">';

                if (is_string($this->form_error))
                    $this->maincontent .= '<em>'.$this->form_error.'</em>';

                if ($this->project_versions->getLastVersion($this->id))
                {
                    $this->maincontent .= '<h3>'.i18n('Versions').'</h3>';

                    $versions = $this->project_versions->getVersions($this->id);

                    for ($i=1; $i<=sizeof($versions); $i++)
                    {
                        $bg = $colors[$versions[$i - 1]['status']];
            
                        $this->maincontent .= '
                        <form action="'.getURLbyTags($this->page).'" method="post">
                          <p style="width: 150px;float: left;padding-top: 8px;font-weight: bold;">'.($versions[$i - 1]['version']).'</p>
                          <p>
                          <input type="hidden" name="version-currentname" value="'.$versions[$i - 1]['version'].'" />
                          &nbsp;&nbsp;&nbsp;
                          <select name="status" style="width: 150px;">';

                        foreach ($available_status as $key => $value)
                            $this->maincontent .= '<option value="'.$key.'"'.(
                            ($key == $versions[$i - 1]['status']) ? ' selected="selected"' : ''
                            ).'>'.$value.'</option>';

                        $this->maincontent .= '</select>
                          &nbsp;&nbsp;&nbsp;
                          <input type="submit" value="'.i18n('Edit').'" style="font-weight: bold;" class="submit"/>
                          <input type="submit" value="'.i18n('Delete').'" name="delete" class="submit"
                          onclick="javascript: return confirm(\''.i18n('Do you really want to delete this version?\n'.
                          'In CodingTeam, a lot of content depends on a version, so, if you delete a linked version, '.
                          'some of your content will be broken.').'\');"/>
                        </p></form>';
                    }
                }

                $this->maincontent .= '<h3>'.i18n('Add a version').'</h3>

                <form action="'.getURLbyTags($this->page).'" method="post">
                <p style="position: absolute;"><strong>'.i18n('Version: ').'</strong><br />&nbsp;<input type="text" name="version" maxlength="15" style="margin-bottom: 5px;width: 200px;" /></p>
                <p style="position: relative;margin-left: 250px;"><strong>'.i18n('Status: ').'</strong><br />&nbsp;<select name="status" style="margin-bottom: 5px;width: 205px;margin-right: 40px;">';

                foreach ($available_status as $key => $value)
                    $this->maincontent .= '<option value="'.$key.'">'.$value.'</option>';

                $this->maincontent .= '</select>
                <input style="position: absolute;width: 200px;" class="submit" type="submit" value="'.i18n('Add this version').'" /></p></form>';

                $this->maincontent .= '<h3>'.i18n('Add an administrator').'</h3>';

                $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post">
                <p style="position: absolute;"><strong>'.i18n('Nickname: ').'</strong><br />&nbsp;<input type="text" name="nickname" style="margin-bottom: 5px;width: 200px;" /></p>
                <p style="position: relative;margin-left: 250px;"><strong>'.i18n('Role: ').'</strong><br />&nbsp;<select name="role" style="margin-bottom: 5px;width: 205px;margin-right: 40px;">';

                foreach ($working as $key => $value)
                    $this->maincontent .= '<option value="'.$key.'">'.$value.'</option>';

                $this->maincontent .= '</select>
                <input style="position: absolute;width: 200px;" class="submit" type="submit" value="'.i18n('Add this admin').'" /></p></form></div>';
            }

        $textview = getClass('textview');
        $this->maincontent .= '<h2>'.i18n('Description of the project').'</h2>'.$textview->prepare($this->text, $this->allow_nl2br);

        return $this->maincontent;
    }
}
?>