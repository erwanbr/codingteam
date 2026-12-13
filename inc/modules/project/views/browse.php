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
           $features,
           $id,
           $is_git,
           $isprivate,
           $isvalid,
           $linkr,
           $links,
           $logo,
           $mode,
           $name,
           $next_rev,
           $path,
           $prev_rev,
           $project,
           $rev,
           $scm,
           $tags,
           $text,
           $userid;

    public $metatags, $maincontent;
    private $ct_session, $ct_db, $page, $error, $langlist, $lang, $URI, $svnsurf;
    private $git_browser = NULL;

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

        $this->project = getClass('projects.projects', $this->ct_db, FALSE);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError('Project not found.', 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->logo = htmlspecialchars($this->project->getLogo());
        $this->text = $this->project->getText();
        $this->userid = $this->project->getUserid();
        $this->features = $this->project->getFeatures();

        $this->scm = $this->project->getSCM();

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'browse');

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        $this->metatags = array('title'      => i18n('Code browser - %(prj)s',
                                                     array('prj' => $this->name)),
                                'javascript' => 'public/code-browser.js?v='.@filemtime(CT_BASEDIR.'/public/code-browser.js'));

        // Die if no repository
        if (!is_dir(CT_BASEDIR.'/public/svn/'.$this->dbname) &&
            !is_dir(CT_BASEDIR.'/public/hg/'.$this->dbname) &&
            !is_dir(CT_BASEDIR.'/public/git/'.$this->dbname))
            $this->error->displayError(i18n('Repository not available.'), 0);

        // The code browser picks Subversion, then Mercurial, then Git
        $this->is_git = !is_dir(CT_BASEDIR.'/public/svn/'.$this->dbname) &&
                        !is_dir(CT_BASEDIR.'/public/hg/'.$this->dbname);

        $tg = array();
        foreach ($this->page as $item)
            array_push($tg, urldecode($item));
        $this->page = $tg;

        // Repository browse
        if (isset($this->page[4]) && ($this->page[4] == 'diff' || $this->page[4] == 'downloaddiff'))
        {
            if ($this->page[4] == 'diff')
                $this->mode = 'diff';
            else
                $this->mode = 'downloaddiff';

            $this->prev_rev = $this->parseRevision($this->page[5] ?? FALSE);
            $this->next_rev = $this->parseRevision($this->page[6] ?? FALSE);
            if ($this->prev_rev === FALSE || $this->next_rev === FALSE)
                exit('Error.');

                $tags = $this->page;
                for($i=0; $i<7; $i++)
                    array_shift($tags);

                $this->path = '/'.getURLbyTags($tags);
                $this->tags = $tags;
        }
        elseif (isset($this->page[4]) && $this->page[4] == 'log')
        {
            $this->mode = 'log';
            $this->rev = FALSE;
            $this->linkr = '';

            // The history of a Git branch or tag
            if ($this->is_git && $this->parseRevision($_GET['rev'] ?? FALSE) !== FALSE)
            {
                $this->rev = $this->parseRevision($_GET['rev']);
                $this->linkr = '/?rev='.rawurlencode(self::revisionName($this->rev));
            }

            if (!isset($this->page[5]))
            {
                $this->path = '/';
                $this->tags = array();
            }
            else
            {
                $tags = $this->page;
                for($i=0; $i<5; $i++)
                    array_shift($tags);

                $this->path = '/'.getURLbyTags($tags);
                $this->tags = $tags;
            }

            // Feed
            $this->metatags['feed'] = 'project/'.htmlspecialchars($this->dbname).'/browse';
        }
        elseif (isset($this->page[4]) && $this->page[4] == 'download')
        {
            $this->mode = 'download';

            $this->rev = $this->parseRevision($_GET['rev'] ?? FALSE);

            if (!isset($this->page[5]))
            {
                $this->path = '/';
                $this->tags = array();
            }
            else
            {
                $tags = $this->page;
                for($i=0; $i<5; $i++)
                    array_shift($tags);

                $this->path = '/'.getURLbyTags($tags);
                $this->tags = $tags;
            }
        }
        elseif (!isset($this->page[4]) && !isset($_GET['rev']))
        {
            // Root, no rev specified
            $this->path = '/';
            $this->rev = FALSE;
            $this->mode = 'explore';

            $this->links = '';
            $this->linkr = '';
            $this->tags = array();

            // Feed
            $this->metatags['feed'] = 'project/'.htmlspecialchars($this->dbname).'/browse';
        }
        else
        {
            $this->mode = 'explore';

            if (isset($_GET['rev']) && $this->parseRevision($_GET['rev']) !== FALSE)
            {
                $this->rev = $this->parseRevision($_GET['rev']);
                $this->linkr = '/?rev='.rawurlencode(self::revisionName($this->rev));

                if (isset($this->page[4]))
                {
                    $tags = $this->page;
                    for($i=0; $i<4; $i++)
                        array_shift($tags);

                    $this->path = '/'.getURLbyTags($tags);
                    $this->links = getURLbyTags($tags).'/';
                    $this->tags = $tags;
                }
                else
                {
                    $this->path = '/';
                    $this->links = '';
                    $this->tags = array();
                }
            }
            else
            {
                $this->rev = FALSE;

                $tags = $this->page;
                for($i=0; $i<4; $i++)
                    array_shift($tags);

                $this->path = '/'.getURLbyTags($tags);
                $this->links = getURLbyTags($tags).'/';
                $this->linkr = '';
                $this->tags = $tags;
            }
        }
    }

    /**
     * Parse revision
     *
     * @param $value
     *   A revision from the URL.
     * @return
     *   A commit hash (Git) or a number, or FALSE if it is not one.
     */
    private function parseRevision($value)
    {
        if (!is_string($value) && !is_int($value))
            return FALSE;

        $value = (string)$value;

        if ($this->is_git)
        {
            if (preg_match('/^[0-9a-f]{4,64}$/D', $value))
                return $value;

            // A branch or a tag: its full reference
            if ($value === '' || strlen($value) > 200)
                return FALSE;

            $browse = $this->gitBrowser();
            if (Gitbrowser::isRef($value))
                $value = preg_replace('#^refs/(heads|tags)/#', '', $value);

            return $browse->resolveRef($value);
        }

        return preg_match('/^-?[0-9]+$/D', $value) ? (int)$value : FALSE;
    }


    /**
     * Git browser
     *
     * @return
     *   The Git code browser, created once.
     */
    private function gitBrowser()
    {
        if ($this->git_browser === NULL)
        {
            require_once(CT_BASEDIR.'/inc/modules/project/models/browser.git.php');
            $this->git_browser = new Gitbrowser(array($this->dbname, $this->error));
        }

        return $this->git_browser;
    }


    /**
     * Revision name
     *
     * @return
     *   A revision as the user writes it: a branch or tag name rather than
     *   its full Git reference.
     */
    private static function revisionName($rev)
    {
        return preg_replace('#^refs/(heads|tags)/#', '', (string)$rev);
    }


    function showFeed()
    {
        $feed_array['title'] = i18n('%(name)s Commits', array('name' => $this->name));
        $feed_array['link'] = CT_BASEURL.'project/'.$this->dbname.'/browse/log';
        $feed_array['description'] = i18n('Latest commits for %(name)s.', array('name' => $this->name));

        $commits = getClass('projects.commits', $this->ct_db);
        $list = $commits->getLatests($this->id, 10);

        if (!empty($list))
        {
            for ($i=0; $i<count($list); $i++)
            {
                $feed_array['threads'][$i]['title'] = 'r'.$list[$i]['new_rev'];
                $feed_array['threads'][$i]['pubDate'] = $list[$i]['datetime'];
                $feed_array['threads'][$i]['guid'] = CT_BASEURL.'project/'.$this->dbname.'/browse/diff/'.$list[$i]['prev_rev'].'/'.$list[$i]['new_rev'];
                $feed_array['threads'][$i]['link'] = CT_BASEURL.'project/'.$this->dbname.'/browse/diff/'.$list[$i]['prev_rev'].'/'.$list[$i]['new_rev'];
                $feed_array['threads'][$i]['dc:creator'] = htmlspecialchars($list[$i]['author']);
                $feed_array['threads'][$i]['description'] = svn_decode($list[$i]['log']);
            }
        }

        return $feed_array;
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct = array();

        // Get the (D)VCS code browser
        if (file_exists(CT_BASEDIR.'/public/svn/'.$this->dbname))
        {
            require_once(CT_BASEDIR.'/inc/modules/project/models/browser.svn.php');
            $browse = new Svnbrowser(array($this->dbname, $this->error));
            $scm_type = 'Subversion';
            $scm_url = CT_SVN_SUBDOMAIN.CT_SVN_LOCATION.htmlspecialchars($this->dbname);
            $scm_clone = 'svn checkout '.$scm_url;
        }
        elseif (file_exists(CT_BASEDIR.'/public/hg/'.$this->dbname))
        {
            require_once(CT_BASEDIR.'/inc/modules/project/models/browser.hg.php');
            $browse = new Hgbrowser(array($this->dbname, $this->error));
            $scm_type = 'Mercurial';
            $scm_url = CT_HG_SUBDOMAIN.CT_HG_LOCATION.htmlspecialchars($this->dbname);
            $scm_clone = 'hg clone '.$scm_url;
        }
        elseif (file_exists(CT_BASEDIR.'/public/git/'.$this->dbname))
        {
            $browse = $this->gitBrowser();
            $scm_type = 'Git';
            $scm_url = CT_GIT_SUBDOMAIN.CT_GIT_LOCATION.htmlspecialchars($this->dbname);
            $scm_clone = 'git clone '.$scm_url;
        }
        else
            exit('Error.');

        $base = 'project/'.$this->dbname.'/browse';

        $construct['_scm_type'] = $scm_type;
        $construct['_scm_url'] = $scm_url;
        $construct['_scm_clone'] = $scm_clone;
        $construct['dbname'] = $this->dbname;
        $construct['base'] = $base;
        $construct['mode'] = $this->mode;
        $construct['path'] = htmlspecialchars($this->path);
        $construct['url_path'] = self::urlPath($this->path);
        $construct['rev'] = $this->rev;
        $construct['rev_short'] = self::shortRevision($this->rev);
        $construct['linkr'] = htmlspecialchars((string)$this->linkr);
        $construct['crumbs'] = self::crumbs($this->path);
        $construct['branch_menu'] = $this->branchMenu($browse, $base);

        if ($this->mode == 'explore')
        {
            $infos = $browse->getInfos($this->path, $this->rev);
            if (count($infos) == 0 || !in_array($infos['type'], array('dir', 'file')))
                $this->error->displayError(i18n('There is nothing here.'), 0);

            $type = $infos['type'];
            $construct['commit'] = $this->commitCard($browse, $infos);

            /* Browse - Explore - Dir
             * List a directory.
             */
            if ($type == 'dir')
            {
                $construct['__tpl__'] = 'browse-folder.tpl';

                $construct['ls'] = array();
                $dir = rtrim($construct['url_path'], '/');

                foreach ($browse->listDirectory($this->path, $this->rev) as $item)
                {
                    $date = convertDate($item['date'], 'svn', 'datetime');
                    $name = htmlspecialchars($item['name']);

                    array_push($construct['ls'],
                               array('name'     => $name,
                                     'type'     => $item['type'],
                                     'icon'     => self::fileIcon($item['name'], $item['type']),
                                     'url'      => $base.$dir.'/'.rawurlencode($item['name']).$construct['linkr'],
                                     'log'      => $base.'/log'.$dir.'/'.rawurlencode($item['name']),
                                     'rev'      => htmlspecialchars((string)$item['revision']),
                                     'rev_short'=> self::shortRevision($item['revision']),
                                     'author'   => htmlspecialchars($this->authorName($item['author'])),
                                     'date'     => ($date) ? i18nDate($date, $this->lang) : '',
                                     'date_rel' => ($date) ? i18nDate($date, $this->lang, TRUE) : ''));
                }

                $construct['content'] = (count($construct['ls']) > 0);
                $construct['parent'] = ($this->path != '/' && $this->path != '') ?
                    $base.self::urlPath(dirname(rtrim($this->path, '/'))).$construct['linkr'] : FALSE;

                // The README of the root, as on the project page
                $construct['readme'] = FALSE;
                if (($this->path == '/' || $this->path == '') && !$this->rev)
                    $construct['readme'] = self::renderReadme($browse, $base);
            }
            /* Browse - Explore - File
             * Show a file.
             */
            else
            {
                $construct['__tpl__'] = 'browse-file.tpl';

                $name = basename($this->path);
                $construct['name'] = htmlspecialchars($name);
                $construct['download'] = $base.'/download'.$construct['url_path'].$construct['linkr'];
                $construct['log'] = $base.'/log'.$construct['url_path'];
                $construct['is_binary'] = FALSE;
                $construct['preview'] = FALSE;

                $content = ($browse->isBinary($this->path, $this->rev)) ?
                           FALSE : $browse->getFile($this->path, $this->rev);

                $tbl = explode('.', $name);
                $ext = strtolower($tbl[count($tbl) - 1]);

                if ($content !== FALSE && strpos(substr($content, 0, 8000), "\0") === FALSE)
                {
                    $construct['size'] = format_size(strlen($content));
                    $construct['lines'] = ($content === '') ? 0 :
                        substr_count($content, "\n") + ((substr($content, -1) == "\n") ? 0 : 1);

                    require_once(CT_BASEDIR.'/inc/libs/geshi/geshi.php');
                    $geshi = new GeSHi();
                    $lang = $geshi->get_language_name_from_extension($ext);
                    $link = array(getURLByTags($this->page).htmlspecialchars((string)$this->linkr), '');
                    // A last line break does not make an empty line
                    $construct['code'] = HTMLSourceView(preg_replace('/\r?\n$/', '', $content),
                                                        $lang, FALSE, $link, TRUE, 1);

                    // Markdown files are shown rendered, as on the project page
                    if (in_array($ext, array('md', 'markdown')))
                    {
                        $dir = trim(dirname($this->path), '/');
                        $textview = getClass('textview');
                        $construct['preview'] = $textview->prepare(
                            self::utf8($content), Textview::FORMAT_MARKDOWN, FALSE,
                            array('breaks' => FALSE,
                                  'base'   => array('dir'  => ($dir === '') ? '' : $dir.'/',
                                                    'link' => $base.'/',
                                                    'file' => $base.'/download/')));
                    }
                }
                else
                {
                    $construct['is_binary'] = TRUE;
                    $construct['size'] = ($content !== FALSE) ? format_size(strlen($content)) : '';
                    $construct['image'] = in_array($ext, array('png', 'jpg', 'jpeg', 'gif', 'ico', 'webp', 'svg')) ?
                                          $construct['download'] : FALSE;
                }
            }
        }
        /* Browse - Download
         * Download a file.
         */
        elseif ($this->mode == 'download')
        {
            $infos = $browse->getInfos($this->path, $this->rev);
            if (count($infos) == 0)
                $this->error->displayError(i18n('There is nothing here.'), 0);

            $type = $infos['type'];

            if ($type == 'file')
            {
                $name_e = explode('/', $this->path);
                $name = $name_e[count($name_e) - 1];

                Header('Content-Type: application/force-download');
                Header('Content-Disposition: attachment; filename="'.urldecode($name).'"');

                echo $browse->getFile($this->path, $this->rev);
                exit();
            }

            exit('Error.');
        }
        /* Browse - Log
         * List the history of all commits on a path.
         */
        elseif ($this->mode == 'log')
        {
            $construct['__tpl__'] = 'browse-log.tpl';

            // Feed
            $construct['feed'] = i18n('Feed subscription: %(rss)s or %(atom)s.',
             array('rss' => '<a href="rss/project/'.$this->dbname.'/browse">'.
                            i18n('RSS').'</a>',
                   'atom' => '<a href="atom/project/'.$this->dbname.'/browse">'.
                             i18n('Atom').'</a>'));
            $construct['root'] = ($this->path == '/');

            $log = $browse->getLog($this->path, $this->rev);

            $construct['days'] = array();
            $nb = count($log);
            for ($i=0; $i<$nb; $i++)
            {
                $item = $log[$i];
                $rev = $item['revision'];

                // The previous commit of this history (Git), else rev - 1
                if ($this->is_git)
                    $prev = ($i + 1 < $nb) ? $log[$i + 1]['revision'] :
                                             $browse->getParent($rev);
                else
                    $prev = (int)$rev - 1;

                list($title, $body) = self::splitMessage(nl2br($item['msg']));
                $day = mb_substr($item['date'], 0, 10);

                if (!isset($construct['days'][$day]))
                    $construct['days'][$day] = array(i18nDay($day, $this->lang), array());

                $construct['days'][$day][1][] = array(
                    'rev'       => htmlspecialchars((string)$rev),
                    'rev_short' => self::shortRevision($rev),
                    'title'     => $title,
                    'body'      => $body,
                    'author'    => htmlspecialchars($this->authorName($item['author'])),
                    'ai'        => commitAIBadge($item['msg']),
                    'date'      => i18nDate($item['date'], $this->lang),
                    'date_rel'  => i18nDate($item['date'], $this->lang, TRUE),
                    'diff'      => ($prev !== FALSE && $prev !== '') ?
                                   $base.'/diff/'.$prev.'/'.$rev.$construct['url_path'] : FALSE,
                    'browse'    => $base.$construct['url_path'].'/?rev='.$rev);
            }
        }
        /* Browse - Download diff
         * Download a patch.
         */
        elseif ($this->mode == 'downloaddiff')
        {
            $name_e = explode('/', $this->path);
            $name = $name_e[count($name_e) - 1];

            if ($name == '')
                $name = 'diff';

            Header('Content-Type: application/force-download');
            Header('Content-Disposition: attachment; filename="'.urldecode($name).'.patch"');

            echo $browse->getRawDiff($this->path, $this->prev_rev, $this->next_rev);
            exit();
        }
        /* Browse - Diff
         * Show differences between two revisions of a path.
         */
        else
        {
            $construct['__tpl__'] = 'browse-diff.tpl';

            $construct['prev_rev'] = htmlspecialchars((string)$this->prev_rev);
            $construct['next_rev'] = htmlspecialchars((string)$this->next_rev);
            $construct['prev_short'] = self::shortRevision($this->prev_rev);
            $construct['next_short'] = self::shortRevision($this->next_rev);
            $construct['patch'] = $base.'/downloaddiff/'.$this->prev_rev.'/'.$this->next_rev.$construct['url_path'];

            $sum = $browse->getDifferencesSummary($this->path, $this->prev_rev, $this->next_rev);

            $added = array();
            $deleted = array();
            $modified = array();

            if (is_array($sum) && isset($sum['modified']))
            {
                $added = $sum['added'];
                $deleted = $sum['deleted'];
                $modified = $sum['modified'];
            }
            elseif (is_array($sum))
                $modified = $sum;
            elseif (is_object($sum))
            {
                foreach ($sum as $item)
                {
                    $attr = $item->attributes();

                    $kind = (string)$attr['kind'];
                    $action = (string)$attr['item'];

                    $len = mb_strlen($browse->svn);
                    $name = mb_substr($item, $len, mb_strlen($item));

                    if ($kind == 'file')
                    {
                        if ($action == 'deleted')
                            array_push($deleted, $name);
                        elseif ($action == 'added')
                            array_push($added, $name);
                        elseif ($action == 'modified')
                            array_push($modified, $name);
                    }
                }
            }

            // Is it one commit?
            if ($this->is_git)
            {
                $parent = $browse->getParent($this->next_rev);
                $is_commit = ($parent !== FALSE &&
                              (strpos($parent, (string)$this->prev_rev) === 0 ||
                               strpos((string)$this->prev_rev, $parent) === 0));
            }
            else
                $is_commit = (($this->prev_rev + 1) == $this->next_rev);

            $construct['commit'] = FALSE;
            if ($is_commit)
                $construct['commit'] = $this->commitCard($browse,
                    $browse->getInfos($this->is_git ? '/' : $this->path, $this->next_rev));

            // Files and their differences
            $files = array();
            foreach (array('added' => $added, 'deleted' => $deleted,
                           'modified' => $modified) as $status => $list)
                foreach ($list as $item)
                    $files[$item] = $status;
            ksort($files, SORT_NATURAL | SORT_FLAG_CASE);

            $construct['files'] = array();
            $construct['additions'] = 0;
            $construct['deletions'] = 0;
            $n = 0;

            foreach ($files as $item => $status)
            {
                $n ++;

                // Subversion and Mercurial cannot show the differences of an
                // added or deleted file: show its content instead
                if ($status == 'modified' || $this->is_git)
                    $diff = $browse->getDifferences($item, $this->prev_rev, $this->next_rev);
                else
                    $diff = self::wholeFileDiff(
                        $browse->getFile($item, ($status == 'added') ? $this->next_rev : $this->prev_rev),
                        ($status == 'added') ? '+' : '-');

                list($rows, $add, $del) = self::diffRows($diff, $item);
                $construct['additions'] += $add;
                $construct['deletions'] += $del;

                $rev = ($status == 'deleted') ? $this->prev_rev : $this->next_rev;
                $construct['files'][] = array(
                    'id'     => 'file'.$n,
                    'path'   => htmlspecialchars($item),
                    'status' => $status,
                    'url'    => $base.self::urlPath($item).'/?rev='.$rev,
                    'add'    => $add,
                    'del'    => $del,
                    'rows'   => $rows);
            }
        }

        return $construct;
    }


    /**
     * Commit card
     *
     * @param $browse
     *   The code browser.
     * @param $infos
     *   What getInfos() returned.
     * @return
     *   FALSE, or the last commit of a path, ready for the templates.
     */
    private function commitCard($browse, $infos)
    {
        if (empty($infos['more']) || $infos['more']['a'] == '-' || $infos['revision'] === '')
            return FALSE;

        $rev = $infos['revision'];

        $user = getDVCSUser($infos['more']['a'], $this->ct_db);
        if ($user)
            $author = show_user_infos($user->getId(), $this->ct_db, $this->lang, 'simple');
        else
        {
            $name = getDVCSUserName($infos['more']['a']);
            $u = getDVCSUser($name, $this->ct_db);
            $author = show_user_infos(($u) ? $u : self::withoutEmail($name), $this->ct_db, $this->lang, 'simple');
        }

        if ($this->is_git)
            $prev = $browse->getParent($rev);
        else
            $prev = ((int)$rev > 0) ? (int)$rev - 1 : FALSE;

        list($title, $body) = self::splitMessage($infos['more']['m']);
        $date = $infos['more']['d'];

        return array('rev'       => htmlspecialchars((string)$rev),
                     'rev_short' => self::shortRevision($rev),
                     'author'    => $author,
                     'ai'        => commitAIBadge($infos['more']['m']),
                     'title'     => $title,
                     'body'      => $body,
                     'date'      => ($date) ? i18nDate($date, $this->lang) : '',
                     'date_rel'  => ($date) ? i18nDate($date, $this->lang, TRUE) : '',
                     'diff'      => ($prev !== FALSE) ?
                                    'project/'.$this->dbname.'/browse/diff/'.$prev.'/'.$rev : FALSE);
    }


    /**
     * Author name
     *
     * @param $author
     *   The author as the repository knows it.
     * @return
     *   The nickname on the forge, or the name (not escaped).
     */
    private function authorName($author)
    {
        $user = getDVCSUser($author, $this->ct_db);
        if ($user)
            return $user->getNickname();

        $name = getDVCSUserName($author);
        $user = getDVCSUser($name, $this->ct_db);

        // "Name <e-mail>": the name only
        return ($user) ? $user->getNickname() : self::withoutEmail($name);
    }


    /**
     * Without e-mail
     *
     * @return
     *   An author ("Name <e-mail>") without the e-mail address.
     */
    private static function withoutEmail($author)
    {
        $name = trim(preg_replace('/\s*<[^>]*>\s*$/', '', (string)$author));
        return ($name === '') ? (string)$author : $name;
    }


    /**
     * Split message
     *
     * @param $html
     *   A commit message, escaped, with <br /> for the line breaks.
     * @return
     *   The first line and the rest.
     */
    private static function splitMessage($html)
    {
        $lines = preg_split('#<br\s*/?>\s*#i', trim((string)$html), 2);
        $title = trim($lines[0]);
        $body = trim($lines[1] ?? '');
        $body = preg_replace('#^(<br\s*/?>\s*)+#i', '', $body);

        return array(($title === '' || $title == '-') ? '' : $title, $body);
    }


    /**
     * Short revision
     *
     * @return
     *   A revision as shown: the seven first characters of a commit hash.
     */
    private static function shortRevision($rev)
    {
        if ($rev === FALSE || $rev === NULL)
            return '';

        $rev = self::revisionName($rev);
        if (preg_match('/^[0-9a-f]{8,}$/D', $rev))
            $rev = mb_substr($rev, 0, 7);

        return htmlspecialchars($rev);
    }


    /**
     * URL path
     *
     * @param $path
     *   A path inside the repository.
     * @return
     *   The path for an URL ("" for the root, else "/a/b").
     */
    private static function urlPath($path)
    {
        $parts = array();
        foreach (explode('/', (string)$path) as $part)
            if ($part !== '' && $part !== '.')
                $parts[] = rawurlencode($part);

        return (count($parts) > 0) ? '/'.implode('/', $parts) : '';
    }


    /**
     * Crumbs
     *
     * @param $path
     *   A path inside the repository.
     * @return
     *   The name and the URL path of each directory of the path.
     */
    private static function crumbs($path)
    {
        $crumbs = array();
        $url = '';
        foreach (explode('/', (string)$path) as $part)
        {
            if ($part === '' || $part === '.')
                continue;

            $url .= '/'.rawurlencode($part);
            $crumbs[] = array(htmlspecialchars($part), $url);
        }

        return $crumbs;
    }


    /**
     * File icon
     *
     * @return
     *   The Font Awesome icon of a file or a directory.
     */
    private static function fileIcon($name, $type)
    {
        if ($type == 'dir')
            return 'fa-folder';

        $tbl = explode('.', strtolower($name));
        $ext = (count($tbl) > 1) ? end($tbl) : '';

        $kinds = array('fa-file-image'   => array('png', 'jpg', 'jpeg', 'gif', 'svg', 'ico', 'webp', 'bmp', 'xcf'),
                       'fa-file-archive' => array('zip', 'gz', 'tgz', 'bz2', 'xz', 'tar', '7z', 'rar'),
                       'fa-file-pdf'     => array('pdf'),
                       'fa-file-alt'     => array('md', 'markdown', 'txt', 'rst', 'po', 'pot'),
                       'fa-file-code'    => array('php', 'py', 'js', 'ts', 'c', 'h', 'cpp', 'hpp', 'cc',
                                                  'java', 'rb', 'rs', 'go', 'sh', 'pl', 'cs', 'vala',
                                                  'html', 'htm', 'css', 'xml', 'json', 'yml', 'yaml',
                                                  'tpl', 'sql', 'ini', 'cfg', 'conf', 'toml', 'lua',
                                                  'kt', 'swift', 'm', 'mk', 'cmake', 'in', 'am'));

        foreach ($kinds as $icon => $exts)
            if (in_array($ext, $exts))
                return $icon;

        $lname = strtolower($name);
        if (in_array($lname, array('makefile', 'dockerfile', 'configure', 'meson.build')))
            return 'fa-file-code';
        if (preg_match('/^(readme|license|copying|authors|changelog|news|install|todo)/', $lname))
            return 'fa-file-alt';

        return 'fa-file';
    }


    /**
     * UTF-8
     *
     * @return
     *   The text in UTF-8, without byte order mark.
     */
    private static function utf8($content)
    {
        if (strncmp($content, "\xEF\xBB\xBF", 3) == 0)
            $content = substr($content, 3);
        if (!mb_check_encoding($content, 'UTF-8'))
            $content = mb_convert_encoding($content, 'UTF-8', 'ISO-8859-1');

        return $content;
    }


    /**
     * Render README
     *
     * @return
     *   FALSE, or the README of the root: 'name', 'url' and 'html'.
     */
    private function renderReadme($browse, $base)
    {
        $readme = $browse->getReadme();
        if (!$readme)
            return FALSE;

        $content = self::utf8($readme['content']);
        $dir = (strpos($readme['path'], '/') !== FALSE) ?
               mb_substr($readme['path'], 0, strrpos($readme['path'], '/') + 1) : '';

        if (preg_match('/\.(md|markdown)$/iD', $readme['name']))
        {
            $textview = getClass('textview');
            $html = $textview->prepare($content, Textview::FORMAT_MARKDOWN, FALSE,
                                       array('breaks' => FALSE,
                                             'base'   => array('dir'  => $dir,
                                                               'link' => $base.'/',
                                                               'file' => $base.'/download/')));
        }
        else
            $html = '<pre class="readme_text">'.htmlspecialchars($content, ENT_QUOTES, 'UTF-8').'</pre>';

        return array('name' => htmlspecialchars($readme['name'], ENT_QUOTES, 'UTF-8'),
                     'url'  => $base.self::urlPath($readme['path']),
                     'html' => $html);
    }


    /**
     * Branch menu
     *
     * @param $browse
     *   The code browser.
     * @param $base
     *   The URL of the code browser.
     * @return
     *   FALSE when there is nothing to choose, else an array: 'current'
     *   (what is shown), 'icon', and 'groups' (title, icon and items, each
     *   with name, url, current and default).
     */
    private function branchMenu($browse, $base)
    {
        // Mercurial and Subversion have no history of a branch here
        if ($this->mode == 'diff' || ($this->mode == 'log' && $this->is_hg()))
            return FALSE;

        $list = $browse->getBranches();
        if (empty($list['branches']) && empty($list['tags']))
            return FALSE;

        $is_svn = file_exists(CT_BASEDIR.'/public/svn/'.$this->dbname);
        $prefix = ($this->mode == 'log') ? $base.'/log' : $base;
        $current = FALSE;
        $groups = array();

        foreach (array('branches' => array(i18n('Branches'), 'fa-code-branch'),
                       'tags'     => array(i18n('Tags'), 'fa-tag')) as $kind => $about)
        {
            $items = array();
            foreach ($list[$kind] as $name => $target)
            {
                $name = (string)$name;

                if ($is_svn)
                {
                    $is_current = ($this->path == $target || strpos($this->path, $target.'/') === 0);
                    $url = $prefix.self::urlPath($target).htmlspecialchars((string)$this->linkr);
                }
                else
                {
                    if ($this->rev === FALSE || $this->rev === '')
                        $is_current = ($kind == 'branches' && $name === $list['default']);
                    else
                        $is_current = ($this->rev === $target);

                    $url = $prefix.'/?rev='.rawurlencode($this->is_git ? $name : (string)$target);
                }

                if ($is_current && $current === FALSE)
                    $current = array(htmlspecialchars($name), $about[1]);

                $items[] = array('name'    => htmlspecialchars($name),
                                 'url'     => htmlspecialchars($url),
                                 'current' => $is_current,
                                 'default' => ($kind == 'branches' && $name === $list['default']));
            }

            if (!empty($items))
                $groups[] = array('title' => $about[0], 'icon' => $about[1], 'items' => $items);
        }

        // A commit outside any branch, or a path outside the branches
        if ($current === FALSE)
            $current = ($this->rev !== FALSE && !$is_svn) ?
                       array(self::shortRevision($this->rev), 'fa-dot-circle') :
                       array(i18n('Branches'), 'fa-code-branch');

        return array('current' => $current[0], 'icon' => $current[1], 'groups' => $groups,
                     'filter' => (count($list['branches']) + count($list['tags']) > 8));
    }


    /**
     * Is Mercurial
     *
     * @return
     *   TRUE if the repository is a Mercurial one.
     */
    private function is_hg()
    {
        return !$this->is_git && !file_exists(CT_BASEDIR.'/public/svn/'.$this->dbname);
    }


    /**
     * Whole file diff
     *
     * @param $content
     *   The content of an added or deleted file.
     * @param $sign
     *   "+" for an added file, "-" for a deleted one.
     * @return
     *   Its differences, as getDifferences() returns them.
     */
    private static function wholeFileDiff($content, $sign)
    {
        if (!is_string($content) || $content === '' || strpos(substr($content, 0, 8000), "\0") !== FALSE)
            return array();

        $code = array();
        foreach (explode("\n", preg_replace('/\r?\n$/', '', $content)) as $line)
            $code[] = $sign.$line;

        return array(array('start-' => ($sign == '-') ? 1 : 0,
                           'start+' => ($sign == '+') ? 1 : 0,
                           'code'   => $code));
    }


    /**
     * Diff rows
     *
     * @param $diff
     *   The differences of a file, as getDifferences() returns them.
     * @param $item
     *   The path of the file.
     * @return
     *   The rows of the table (HTML), the number of added lines and the
     *   number of deleted lines.
     */
    private static function diffRows($diff, $item)
    {
        $rows = '';
        $add = 0;
        $del = 0;

        foreach ($diff as $part)
        {
            if (!isset($part['code']))
                continue;

            $old = (int)$part['start-'];
            $new = (int)$part['start+'];
            $show = TRUE;
            $latest_del = '';

            $rows .= '<tr class="d-hunk"><td class="ln"></td><td class="ln"></td><td class="code">'.
                     '@@ -'.$old.' +'.$new.' @@</td></tr>';

            foreach ($part['code'] as $line)
            {
                $first = mb_substr($line, 0, 1);

                if ($first == '\\')
                    continue;

                if (!$show)
                    continue;

                $code = htmlspecialchars(mb_substr($line, 1));

                if ($first == '-')
                {
                    $rows .= '<tr class="d-del"><td class="ln">'.$old.'</td><td class="ln"></td>'.
                             '<td class="code"><span class="d-sign">-</span>'.$code.'</td></tr>';
                    $old ++;
                    $del ++;
                    $latest_del = $code;
                }
                elseif ($first == '+')
                {
                    // Show what changed in a line
                    if ($latest_del !== '' && $code !== '')
                    {
                        $start = 0;
                        $max = min(strlen($latest_del), strlen($code));
                        while ($start < $max && $latest_del[$start] == $code[$start])
                            $start ++;

                        $end = 0;
                        while ($end < $max - $start &&
                               $latest_del[strlen($latest_del) - 1 - $end] == $code[strlen($code) - 1 - $end])
                            $end ++;

                        // Do not cut an entity or a multibyte character
                        $changed = substr($code, $start, strlen($code) - $end - $start);
                        if ($changed !== '' && $changed !== $code &&
                            mb_check_encoding($changed, 'UTF-8') &&
                            !preg_match('/&[a-z#0-9]*$|^[a-z#0-9]*;/', $changed) &&
                            !preg_match('/&[a-z#0-9]*$/', substr($code, 0, $start)))
                            $code = substr($code, 0, $start).'<span class="diffnew">'.$changed.'</span>'.
                                    substr($code, strlen($code) - $end);

                        $latest_del = '';
                    }

                    $rows .= '<tr class="d-add"><td class="ln"></td><td class="ln">'.$new.'</td>'.
                             '<td class="code"><span class="d-sign">+</span>'.$code.'</td></tr>';
                    $new ++;
                    $add ++;
                }
                else
                {
                    // Do not show the property changes (Subversion)
                    if ($line == 'Property changes on: '.mb_substr($item, 1))
                    {
                        $show = FALSE;
                        continue;
                    }

                    if ($line === '' )
                        continue;

                    $rows .= '<tr class="d-ctx"><td class="ln">'.$old.'</td><td class="ln">'.$new.'</td>'.
                             '<td class="code"><span class="d-sign"> </span>'.$code.'</td></tr>';
                    $old ++;
                    $new ++;
                    $latest_del = '';
                }
            }
        }

        return array($rows, $add, $del);
    }
}
?>