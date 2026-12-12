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
    public $allow_nl2br,
           $category,
           $config,
           $currency,
           $datas_category,
           $datas_i18n,
           $datas_language,
           $datas_license,
           $date,
           $dbname,
           $downloads,
           $feat_act,
           $features,
           $id,
           $isprivate,
           $isvalid,
           $languages,
           $license,
           $logo,
           $name,
           $paypal,
           $popularity,
           $position,
           $project,
           $project_admins,
           $project_screenshots,
           $project_versions,
           $scm,
           $tags,
           $targetsystem,
           $text,
           $translations,
           $userid,
           $username,
           $website;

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

        if (empty($this->page[2]))
        {
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.CT_BASEURL.'projects');
            exit(); 
        }

        if ($this->page[1] == 'api' && !empty($this->page[2]))
            $project_to_show = $this->page[3];
        else
            $project_to_show = $this->page[2];

        if (!preg_match('/^[0-9a-z_-]+$/D', $project_to_show))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($project_to_show, 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0, '404 Not Found');

        $this->id = $this->project->getId();
        $this->userid = $this->project->getUserid();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->logo = htmlspecialchars($this->project->getLogo());
        $this->tags = htmlspecialchars($this->project->getTags());
        $this->text = $this->project->getText();
        $this->allow_nl2br = $this->project->getAllownl2br();
        $this->date = $this->project->getDate();
        $this->category = $this->project->getCategory();
        $this->license = $this->project->getLicense();
        $this->translations = $this->project->getTranslations();
        $this->languages = $this->project->getLanguages();
        $this->targetsystem = $this->project->getPlatforms();
        $this->paypal = htmlspecialchars($this->project->getPaypal());
        $this->currency = $this->project->getCurrency();
        $this->downloads = $this->project->getDownloads();
        $this->popularity = $this->project->getPopularity();
        $this->position = $this->project->getPopularityPosition();
        $this->scm = $this->project->getSCM();
        $this->features = $this->project->getFeatures();
        $this->website = htmlspecialchars($this->project->getWebsite());

        $this->feat_act = array();
        $feats = array('download', 'bugs', 'forum', 'i18n', 'browse');
        if (!empty($this->features))
        {
            $exp = explode('_', $this->features);

            foreach ($feats as $feat)
                if (in_array($feat, $exp))
                    $this->feat_act[$feat] = TRUE;
                else
                    $this->feat_act[$feat] = FALSE;
        }
        else
            foreach ($feats as $feat)
                $this->feat_act[$feat] = TRUE;

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'default');

        $user = getUser($this->userid, $this->ct_db);
        $this->username = htmlspecialchars($user->getNickname());
        $this->userid = $user->getId();

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_versions = getClass('project.versions', $this->ct_db);
        $this->project_screenshots = getClass('project.screenshots', $this->ct_db);

        // Load global datas
        require(CT_BASEDIR.'/inc/data/language.php');
        require(CT_BASEDIR.'/inc/data/i18n.php');
        require(CT_BASEDIR.'/inc/data/categories.php');
        require(CT_BASEDIR.'/inc/data/licenses.php');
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
        $this->metatags = array('title'      => $this->name,
                                'feed'       => 'project/'.$this->dbname.'/timeline');
    }

    function showAPI()
    {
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
        $forge->appendChild($xml->createElement('url', CT_BASEURL));
        $forge->appendChild($xml->createElement('version', file_get_contents(CT_BASEDIR.'/VERSION')));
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
        $urls->appendChild($xml->createElement('home', CT_BASEURL.'project/'.$this->dbname));
        $urls->appendChild($xml->createElement('download', CT_BASEURL.'project/'.$this->dbname.'/download'));
        $urls->appendChild($xml->createElement('screenshot', CT_BASEURL.'project/'.$this->dbname.'/screenshots'));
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
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'default.tpl';

        $construct['_dbname'] = $this->dbname;
        $construct['_name'] = $this->name;
        $construct['_feat_act'] = $this->feat_act;
        $construct['_username'] = $this->username;
        $construct['_website'] = $this->website;
        $construct['_userprofile'] = show_user_infos($this->userid, $this->ct_db, $this->lang, 'simple');
        $construct['_date'] = i18nDate($this->date, $this->lang);
        $construct['_downloads'] = i18nNumber($this->downloads, $this->lang);

        $construct['_user_infos'] = show_user_infos($this->userid,
                                                    $this->ct_db, $this->lang);

        $overall = $this->config->get('projects', 'overall-popularity');
        if ($overall > 0)
            $pop = number_format(($this->popularity / $overall * 100), 2);
        else
            $pop = 0;
        $construct['_popcon_pop'] = $pop;
        $construct['_popcon_pos'] = $this->position;

        $construct['_license'] = $this->license;
        $construct['_license_name'] = $this->datas_license[$this->license];

        $construct['_is_projectadmin'] = FALSE;
        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                $construct['_is_projectadmin'] = TRUE;

        $file = 'public/upload/projects/'.$this->dbname.'/'.$this->logo;

        if ($this->logo == '!none!' || $this->logo === '')
            $construct['logourl'] = 'public/images/icons/project-logo_128.png';
        elseif (is_file(CT_BASEDIR.'/'.$file))
            $construct['logourl'] = 'project/'.$this->dbname.'/upload/'.$this->logo;
        else
            $construct['logourl'] = $this->logo;

        $donation = $this->config->get('projects', 'allow-donation');

        if (!empty($this->paypal) && $donation)
            $construct['donation'] = array('id' => urlencode($this->paypal),
                                           'cur' => $this->currency);
        else
            $construct['donation'] = FALSE;

        $admins = $this->project_admins->getAdmins($this->id, 'project');

        $working = array('projectleader'   => i18n('Project leader'),
                         'graphicdesigner' => i18n('Graphic designer'),
                         'developer'       => i18n('Developer'),
                         'translater'      => i18n('Translater'),
                         'packager'        => i18n('Packager'),
                         'contributer'     => i18n('Contributer'));

        $construct['working'] = $working;
        $construct['admins'] = array();
        $i = 1;
        $seen = array($this->userid => TRUE);
        foreach ($admins as $admin)
        {
            // The leader is shown apart, and a member once
            if (isset($seen[$admin['userid']]))
                continue;
            $seen[$admin['userid']] = TRUE;

            array_push($construct['admins'],
                        array('nick' => show_user_infos($admin['userid'], $this->ct_db, $this->lang, 'nickname'),
                              'user' => show_user_infos($admin['userid'], $this->ct_db, $this->lang, 'simple'),
                              'role' => $working[$admin['role']]));
            $i++;
        }

        function adminssort($a, $b)
        {
            if (strtoupper($a['nick']) == strtoupper($b['nick']))
                return 0;

            return (strtoupper($a['nick']) < strtoupper($b['nick'])) ? -1 : 1;
        }
        usort($construct['admins'], 'adminssort');

        // Related teams
        $_adm = array($this->userid);
        foreach ($admins as $admin)
            array_push($_adm, $admin['userid']);

        $construct['teams'] = array();

        foreach ($_adm as $ad)
        {
            $teams_cl = getClass('teams.teams', $this->ct_db);
            $teams = $teams_cl->getInvolvedTeam($ad);

            foreach ($teams as $te)
            {
                $prj = explode(',', $te['related_projects']);
                $prjs = array();

                // Logo
                $file = 'public/upload/teams/'.$te['dbname'].'/'.$te['logo'];
                if ($te['logo'] == '!none!' || $te['logo'] === '')
                    $logourl = 'public/images/icons/teams_128.png';
                elseif (is_file(CT_BASEDIR.'/'.$file))
                    $logourl = $file;
                else
                    $logourl = $te['logo'];

                foreach ($prj as $k => $value)
                    if ($value == $this->id && $te['rule'] != 'private' &&
                        !in_array(htmlspecialchars($te['dbname']), array_column($construct['teams'], 'dbname')))
                        array_push($construct['teams'], array(
                            'name' => htmlspecialchars($te['name']),
                            'dbname' => htmlspecialchars($te['dbname']),
                            'logo' => htmlspecialchars($logourl)
                        ));
            }
        }

        function teamssort($a, $b)
        {
            if (strtoupper($a['name']) == strtoupper($b['name']))
                return 0;

            return (strtoupper($a['name']) < strtoupper($b['name'])) ? -1 : 1;
        }
        usort($construct['teams'], 'teamssort');

        $catarray = explode('-', $this->category);
        $construct['_categories'] = '';
        for ($j=0; $j<count($catarray); $j++)
        {
            if ($j == 0)
                $cat = $catarray[$j];
            else
                $cat = $catarray[0].'-'.$catarray[$j];

            $construct['_categories'] .= '<a href="index/default/category/'.$cat.'">'.$this->datas_category[$cat].'</a>';
            if (count($catarray) > 1 && $j == 0)
                $construct['_categories'] .= ' » ';
        }

        $construct['_languages'] = array();
        $language_list = explode(' ', $this->languages);
        for($i=0; $i<sizeof($language_list); $i++)
            if (!empty($language_list[$i]))
                array_push($construct['_languages'],
                           array($language_list[$i],
                                 $this->datas_language[$language_list[$i]]));

        $construct['_translations'] = array();
        $i18n_list = explode(' ', $this->translations);
        for($i=0; $i<sizeof($i18n_list); $i++)
            if (!empty($i18n_list[$i]))
                array_push($construct['_translations'],
                           array($i18n_list[$i],
                                 $this->datas_i18n[$i18n_list[$i]]));

        if (!strstr($this->targetsystem, ' '))
            $construct['_systems'] = i18n('Platform independant');
        else
        {
            $construct['_systems'] = array();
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

                    array_push($construct['_systems'],
                               array($system_list[$i],
                                     $platform));
                }
        }

        $construct['_tags'] = array();
        // Tags are separated by spaces (or commas, for some old projects)
        $tags_list = preg_split('/[\s,]+/', $this->tags);
        for($i=0; $i<sizeof($tags_list); $i++)
            if (!empty($tags_list[$i]))
                array_push($construct['_tags'],
                           array(urlencode($tags_list[$i]),
                                 $tags_list[$i]));

        // Key figures of the header
        $construct['oneline'] = htmlspecialchars((string)$this->project->getOneline());
        $construct['members'] = 1 + count($construct['admins']);
        $construct['created'] = i18nDay($this->date, $this->lang);

        $status_names = array('planned'     => i18n('Planned'),
                              'development' => i18n('Development'),
                              'testing'     => i18n('Testing'),
                              'alpha'       => i18n('Alpha'),
                              'beta'        => i18n('Beta'),
                              'stable'      => i18n('Stable'),
                              'abandonned'  => i18n('Abandonned'));
        $last = $this->project_versions->getLastVersion($this->id);
        $construct['version'] = ($last && isset($last[0]['version'])) ?
            array('name'   => htmlspecialchars($last[0]['version']),
                  'status' => preg_replace('/[^a-z]/', '', (string)$last[0]['status']),
                  'label'  => $status_names[$last[0]['status']] ?? htmlspecialchars((string)$last[0]['status'])) :
            FALSE;

        $construct['open_tasks'] = FALSE;
        if ($this->feat_act['bugs'])
        {
            $bugs = getClass('project.bugs', $this->ct_db);
            $construct['open_tasks'] = $bugs->count(array('projectid' => $this->id)) -
                                       $bugs->count(array('projectid' => $this->id, 'status' => 'resolved')) -
                                       $bugs->count(array('projectid' => $this->id, 'status' => 'rejected'));
        }

        $construct['laststable'] = $this->project_versions->getLastVersion($this->id, 'stable');
        $construct['lastdev'] = $this->project_versions->getLastVersion($this->id, 'development');

        $textview = getClass('textview');
        $construct['_text'] = $textview->prepare($this->text, $this->allow_nl2br);

        $construct['readme'] = FALSE;
        if ($this->feat_act['browse'])
            $construct['readme'] = $this->getReadme($textview);

        $construct['feed'] = i18n('This page feed: %(rss)s or %(atom)s.',
                              array('rss' => '<a href="rss/project/'.$this->dbname.'/timeline">'.
                                             i18n('RSS').'</a>',
                                    'atom' => '<a href="atom/project/'.$this->dbname.'/timeline">'.
                                              i18n('Atom').'</a>'));

        // Screenshots
        $versions = $this->project_versions->getVersions($this->id);
        $available_status = array('planned'     => i18n('Planned'),
                                  'development' => i18n('Development'),
                                  'testing'     => i18n('Testing'),
                                  'alpha'       => i18n('Alpha'),
                                  'beta'        => i18n('Beta'),
                                  'stable'      => i18n('Stable'),
                                  'abandonned'  => i18n('Abandonned'));

        $construct['screenshots'] = array();
        $construct['has_screenshots'] = FALSE;

        if (count($versions) >= 1)
        {
            $classed = $versions;
            usort($classed, 'invertedvsort');

            foreach ($classed as $version)
            {
                $screenshots = $this->project_screenshots->getScreenshotsByVersion($this->id, $version['version']);

                if (count($screenshots) == 0)
                    continue;

                $construct['has_screenshots'] = TRUE;

                if (!array_key_exists($version['version'], $construct['screenshots']))
                    $construct['screenshots'][$version['version']] =
                        array(htmlspecialchars($version['version']), array());

                foreach ($screenshots as $screenshot)
                {
                    $image = htmlspecialchars($screenshot['image']);

                    $file = 'public/upload/projects/'.$this->dbname.'/screenshots/'.$image;
       
                    if (file_exists(CT_BASEDIR.'/'.$file))
                        $url = 'project/'.$this->dbname.'/upload/screenshots/'.$image;
                    else
                        $url = $image;

                    array_push($construct['screenshots'][$version['version']][1],
                          array('name'  => htmlspecialchars($screenshot['name']).' ('.htmlspecialchars($version['version']).')',
                                'image' => $url,
                                'id'    => $screenshot['id']));
                }
            }
        }

        return $construct;
    }


    /**
     * Get README
     *
     * Render the README found at the root of the project's repository.
     * @param $textview
     *   The Textview object.
     * @return
     *   FALSE, or an array: 'name', 'url' (the file in the code browser)
     *   and 'html' (the safe HTML).
     */
    private function getReadme($textview)
    {
        $scms = array('svn' => array('browser.svn.php', 'Svnbrowser'),
                      'hg'  => array('browser.hg.php', 'Hgbrowser'),
                      'git' => array('browser.git.php', 'Gitbrowser'));

        // The same order as the code browser
        $browse = NULL;
        foreach ($scms as $dir => $class)
            if (is_dir(CT_BASEDIR.'/public/'.$dir.'/'.$this->dbname))
            {
                require_once(CT_BASEDIR.'/inc/modules/project/models/'.$class[0]);
                $browse = new $class[1](array($this->dbname, $this->error));
                break;
            }

        if (!$browse)
            return FALSE;

        $readme = $browse->getReadme();
        if (!$readme)
            return FALSE;

        // Repositories may hold any encoding: show UTF-8 only
        $content = $readme['content'];
        if (strncmp($content, "\xEF\xBB\xBF", 3) == 0)
            $content = substr($content, 3);
        if (!mb_check_encoding($content, 'UTF-8'))
            $content = mb_convert_encoding($content, 'UTF-8', 'ISO-8859-1');

        $browse_url = 'project/'.$this->dbname.'/browse/';
        $path_url = implode('/', array_map('rawurlencode', explode('/', $readme['path'])));
        $dir = (strpos($readme['path'], '/') !== FALSE) ?
               mb_substr($readme['path'], 0, strrpos($readme['path'], '/') + 1) : '';

        if (preg_match('/\.(md|markdown)$/iD', $readme['name']))
            $html = $textview->prepare($content, Textview::FORMAT_MARKDOWN,
                                       FALSE,
                                       array('breaks' => FALSE,
                                             'base' => array('dir'  => $dir,
                                                             'link' => $browse_url,
                                                             'file' => $browse_url.'download/')));
        else
            $html = '<pre class="readme_text">'.htmlspecialchars($content, ENT_QUOTES, 'UTF-8').'</pre>';

        return array('name' => htmlspecialchars($readme['name'], ENT_QUOTES, 'UTF-8'),
                     'url'  => $browse_url.$path_url,
                     'html' => $html);
    }
}
?>