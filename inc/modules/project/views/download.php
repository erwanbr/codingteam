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
    public $config,
           $dbname,
           $downloads,
           $features,
           $id,
           $isprivate,
           $isvalid,
           $name,
           $project,
           $project_admins,
           $project_downloads,
           $project_versions,
           $userid;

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

        if (!preg_match('/^[0-9a-z_-]+$/D', $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0, '404 Not Found');

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->downloads = $this->project->getDownloads();
        $this->userid = $this->project->getUserid();
        $this->features = $this->project->getFeatures();

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'download');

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
                                'keywords'    => '',
                                'javascript'  => array('public/code-browser.js', 'public/download.js')
                               );

        // Download the file
        if (!empty($_GET['extern']))
        {
            // Only redirect to an external download of this project, never
            // to any URL given in the link (open redirect)
            // (links are built with urlencode(htmlspecialchars($file)))
            if (!is_string($_GET['extern']))
                exit('Error.');

            $extern = htmlspecialchars_decode($_GET['extern'], ENT_QUOTES);

            if (!preg_match('#^(https?|ftp)://#i', $extern) ||
                (!$this->project_downloads->downloadFile($this->id, $extern) &&
                 !$this->project_downloads->downloadFile($this->id, urldecode($_GET['extern']))))
                $this->error->displayError(i18n('Download not found.'), 0, '404 Not Found');

            $new = $this->downloads + 1;
            $this->project->setDownloads($new);

            Header('Location: '.$extern);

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
                Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/upload/releases/'.urldecode($this->page[5]));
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
        $feed_array['title'] = i18n('%(name)s Download', array('name' => $this->name));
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

    function treatForms()
    {
    }

    function constructView()
    {
        $construct['__tpl__'] = 'download.tpl';
        $construct['_dbname'] = $this->dbname;
        $construct['_project_name'] = $this->name;
        $construct['lang'] = $this->lang;

        $versions = $this->project_versions->getVersions($this->id);
        usort($versions, 'invertedvsort');

        // A version given in the address (the feeds link to it)
        $focus = (isset($this->page[4]) && $this->page[4] !== '' && $this->page[4] != 'file') ? urldecode($this->page[4]) : FALSE;

        $construct['releases'] = array();
        $construct['total_downloads'] = 0;
        $construct['total_files'] = 0;
        $latest_date = FALSE;

        foreach ($versions as $ver)
        {
            $downloads = $this->project_downloads->getDownloadsByVersion($this->id, $ver['version']);
            if (count($downloads) == 0)
                continue;

            $files = array();
            $count = 0;
            $date = FALSE;
            foreach ($downloads as $down)
            {
                $file = 'public/upload/projects/'.$this->dbname.'/releases/'.$down['file'];
                $is_local = ($down['file'] !== '' && strpos($down['file'], '/') === FALSE && is_file(CT_BASEDIR.'/'.$file));

                if ($is_local)
                {
                    $url = 'project/'.$this->dbname.'/download/file/'.rawurlencode($down['file']);
                    $size = format_size(filesize(CT_BASEDIR.'/'.$file));
                    $hash = md5_file(CT_BASEDIR.'/'.$file);
                }
                else
                {
                    $url = 'project/'.$this->dbname.'/download/file?extern='.urlencode(htmlspecialchars($down['file']));
                    $size = FALSE;
                    $hash = FALSE;
                }

                $count += $down['downloads'];
                if ($date === FALSE || $down['date'] > $date)
                    $date = $down['date'];

                $files[] = array('url'       => $url,
                                 'title'     => htmlspecialchars($down['name']),
                                 'file'      => htmlspecialchars($is_local ? $down['file'] : parse_url($down['file'], PHP_URL_HOST)),
                                 'is_local'  => $is_local,
                                 'kind'      => self::fileKind($down['file'], $is_local),
                                 'text'      => htmlspecialchars($down['text']),
                                 'date'      => i18nDate($down['date'], $this->lang, TRUE),
                                 'downloads' => i18nNumber($down['downloads'], $this->lang),
                                 'hash'      => $hash,
                                 'size'      => $size);
            }

            $construct['total_downloads'] += $count;
            $construct['total_files'] += count($files);
            if ($latest_date === FALSE || $date > $latest_date)
                $latest_date = $date;

            $construct['releases'][] = array('version'   => htmlspecialchars($ver['version']),
                                             'anchor'    => 'v'.preg_replace('/[^0-9A-Za-z_.-]/', '-', $ver['version']),
                                             'status'    => $ver['status'],
                                             'date'      => i18nDate($date, $this->lang, TRUE),
                                             'date_abs'  => i18nDate($date, $this->lang),
                                             'downloads' => i18nNumber($count, $this->lang),
                                             'files'     => $files,
                                             'focus'     => ($focus !== FALSE && $focus === $ver['version']));
        }

        // The recommended release: the latest stable one, else the latest
        $construct['recommended'] = FALSE;
        foreach ($construct['releases'] as $key => $release)
            if ($release['status'] == 'stable')
            {
                $construct['recommended'] = $key;
                break;
            }
        if ($construct['recommended'] === FALSE && count($construct['releases']) > 0)
            foreach ($construct['releases'] as $key => $release)
                if ($release['status'] != 'abandonned')
                {
                    $construct['recommended'] = $key;
                    break;
                }

        $construct['has_version'] = (count($versions) >= 1);
        $construct['latest_date'] = ($latest_date !== FALSE) ? i18nDate($latest_date, $this->lang, TRUE) : FALSE;
        $construct['total_downloads'] = i18nNumber($construct['total_downloads'], $this->lang);
        $construct['has_browse'] = (empty($this->features) || in_array('browse', explode('_', $this->features)));

        $construct['is_admin'] = $this->ct_session->isLogged() &&
                                 (is_affiliation($_SESSION['id'], $this->id, $this->ct_db) ||
                                  is_level($_SESSION['id'], 'administrator', $this->ct_db));

        return $construct;
    }


    /**
     * File kind
     *
     * @return
     *   What a file is for: windows, mac, linux, android, source,
     *   document, link or file; it gives its icon.
     */
    private static function fileKind($file, $is_local)
    {
        if (!$is_local)
            return 'link';

        $name = mb_strtolower($file);
        if (preg_match('/\.(exe|msi|msix)$/', $name))
            return 'windows';
        if (preg_match('/\.(dmg|pkg)$/', $name))
            return 'mac';
        if (preg_match('/\.(deb|rpm|appimage|flatpak|snap)$/', $name))
            return 'linux';
        if (preg_match('/\.apk$/', $name))
            return 'android';
        if (preg_match('/\.(tar\.gz|tgz|tar\.bz2|tbz2|tar\.xz|txz|tar\.zst|zip|7z|tar)$/', $name))
            return 'source';
        if (preg_match('/\.(pdf|txt|md|html)$/', $name))
            return 'document';

        return 'file';
    }
}
?>
