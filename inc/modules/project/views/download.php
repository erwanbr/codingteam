<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2010 Erwan Briand <erwan@codingteam.net>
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

        if (!mb_ereg("^[0-9a-z_-]+$", $this->page[2]))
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

        if (!empty($this->page[4]) && $this->project_versions->versionExist($this->id, $this->page[4]))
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

        return $construct;
    }
}
?>