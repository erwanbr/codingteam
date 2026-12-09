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
        $this->metatags = array('title' => i18n('Code browser - %(prj)s',
                                                array('prj' => $this->name)));

        // Die if no repository
        if (!is_dir(CT_BASEDIR.'/public/svn/'.$this->dbname) &&
            !is_dir(CT_BASEDIR.'/public/hg/'.$this->dbname) &&
            !is_dir(CT_BASEDIR.'/public/git/'.$this->dbname))
            $this->error->displayError(i18n('Repository not available.'), 0);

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

            if (isset($this->page[5]) && is_numeric($this->page[5]))
                $this->prev_rev = (int)$this->page[5];
            elseif (isset($this->page[5]) && $this->scm == 'git' &&
                    preg_match('/^[0-9a-f]{4,64}$/D', $this->page[5]))
                $this->prev_rev = $this->page[5];
            else
                exit('Error.');

            if (isset($this->page[6]) && is_numeric($this->page[6]))
                $this->next_rev = (int)$this->page[6];
            elseif (isset($this->page[6]) && $this->scm == 'git' &&
                    preg_match('/^[0-9a-f]{4,64}$/D', $this->page[6]))
                $this->next_rev = $this->page[6];
            else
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

            if (isset($_GET['rev']))
                $this->rev = (int)$_GET['rev'];
            else
                $this->rev = FALSE;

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

            if (isset($_GET['rev']))
            {
                $this->rev = (int)$_GET['rev'];
                $this->linkr = '/?rev='.$this->rev;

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
        }
        elseif (file_exists(CT_BASEDIR.'/public/hg/'.$this->dbname))
        {
            require_once(CT_BASEDIR.'/inc/modules/project/models/browser.hg.php');
            $browse = new Hgbrowser(array($this->dbname, $this->error));
            $scm_type = 'Mercurial';
            $scm_url = CT_HG_SUBDOMAIN.CT_HG_LOCATION.htmlspecialchars($this->dbname);
        }
        elseif (file_exists(CT_BASEDIR.'/public/git/'.$this->dbname))
        {
            require_once(CT_BASEDIR.'/inc/modules/project/models/browser.git.php');
            $browse = new Gitbrowser(array($this->dbname, $this->error));
            $scm_type = 'Git';
            $scm_url = CT_GIT_SUBDOMAIN.CT_GIT_LOCATION.htmlspecialchars($this->dbname);
        }
        else
            exit('Error.');

        $construct['_scm_type'] = $scm_type;
        $construct['_scm_url'] = $scm_url;

        $icons = $browse->getIcons();

        if ($this->mode == 'explore')
        {
            $infos = $browse->getInfos($this->path, $this->rev);
            if (count($infos) == 0)
                $this->error->displayError(i18n('There is nothing here.'), 0);

            $type = $infos['type'];

            /* Browse - Explore - Dir
             * List a directory.
             */
            if ($type == 'dir')
            {
                $construct['__tpl__'] = 'browse-folder.tpl';
                $construct['links'] = $this->links;
                $construct['linkr'] = $this->linkr;

                $construct['rev'] = $infos['revision'];

                if ($infos['more'])
                {
                    $user = getDVCSUser($infos['more']['a'], $this->ct_db);
                    if ($user)
                    {
                        $u = $user->getId();
                        $construct['l_author'] = show_user_infos($u, $this->ct_db, $this->lang, 'simple');
                    }
                    else
                    {
                        $name = getDVCSUserName($infos['more']['a']);
                        $u = getDVCSUser($name, $this->ct_db);

                        if ($u)
                            $_u = $u;
                        else
                            $_u = $name;

                        $construct['l_author'] = show_user_infos($_u, $this->ct_db, $this->lang, 'simple');
                    }

                    $construct['l_msg'] = $infos['more']['m'];
                }

                $construct['dbname'] = $this->dbname;

                $_t = array();
                foreach ($this->tags as $key)
                {
                    $max = (int)(array_search($key, $this->tags) + 1);
                    $str = '';
                    for ($i=0; $i<$max; $i++)
                        $str .= '/'.$this->tags[$i];

                    $_t[$key] = $str;
                }
                $construct['tags'] = $_t;

                $ls = $browse->listDirectory($this->path, $this->rev);

                if (count($ls) > 0)
                {
                    $construct['content'] = TRUE;

                    $construct['ls'] = array();
                    foreach ($ls as $item)
                    {
                        $date_ = convertDate($item['date'], 'svn', 'datetime');
                        $date = i18nDate($date_, $this->lang);
                        $name = htmlspecialchars($item['name']);

                        $user = getDVCSUser($item['author'], $this->ct_db);
                        if ($user)
                            $u = $user->getNickname();
                        else
                        {
                            $_n = getDVCSUserName($item['author']);
                            $_u = getDVCSUser($_n, $this->ct_db);

                            if ($_u)
                            {
                                $u = $_u->getNickname();
                            }
                            else
                                $u = $_n;
                        }
                        $author = htmlspecialchars($u);

                        $tbl = explode('.', $name);
                        $ext = $tbl[count($tbl) - 1];
                        if (array_key_exists($ext, $icons) && count($tbl) > 1)
                            $img = 'public/images/icons/'.$icons[$ext];
                        elseif ($item['type'] == 'dir')
                            $img = 'public/images/icons/folder.png';
                        else
                            $img = 'public/images/icons/document.png';

                        $size = format_size($item['size']);

                        array_push($construct['ls'],
                                   array('name'        => $name,
                                         'size'        => $size,
                                         'type'        => $item['type'],
                                         'last_author' => $author,
                                         'last_rev'    => $item['revision'],
                                         'last_date'   => $date,
                                         'img'         => $img));
                    }

                }
                else
                    $construct['content'] = FALSE;
            }
            /* Browse - Explore - File
             * Show a file.
             */
            elseif ($type == 'file')
            {
                $construct['__tpl__'] = 'browse-file.tpl';

                $_t = array();
                foreach ($this->tags as $key)
                {
                    $max = (int)(array_search($key, $this->tags) + 1);
                    $str = '';
                    for ($i=0; $i<$max; $i++)
                        $str .= '/'.$this->tags[$i];

                    $_t[$key] = $str;
                }
                $construct['tags'] = $_t;
                $construct['linkr'] = $this->linkr;
                $construct['dbname'] = $this->dbname;

                $construct['links'] = $this->links;
                $construct['rev'] = $infos['revision'];

                if ($infos['more'])
                {
                    $user = getDVCSUser($infos['more']['a'], $this->ct_db);
                    if ($user)
                    {
                        $u = $user->getId();
                        $construct['l_author'] = show_user_infos($u, $this->ct_db, $this->lang, 'simple');
                    }
                    else
                    {
                        $u = getDVCSUserName($infos['more']['a']);
                        $construct['l_author'] = show_user_infos($u, $this->ct_db, $this->lang, 'simple');
                    }

                    $construct['l_msg'] = $infos['more']['m'];
                }

                if (!$browse->isBinary($this->path, $this->rev))
                {
                    $construct['is_binary'] = FALSE;
                    $content = $browse->getFile($this->path, $this->rev);

                    $tbl = explode('.', $this->path);
                    $ext = $tbl[count($tbl) - 1];

                    require(CT_BASEDIR.'/inc/libs/geshi/geshi.php');
                    $geshi = new GeSHi();
                    $lang = $geshi->get_language_name_from_extension($ext);
                    $link = array(getURLByTags($this->page).(($this->rev) ? '/?rev='.$this->rev : ''), '');
                    $code = HTMLSourceView($content, $lang, FALSE, $link);

                    $construct['code'] = $code;
                }
                else
                {
                    $construct['is_binary'] = TRUE;

                    if ($this->scm == 'mercurial')
                        $binary_urlbase = CT_HG_SUBDOMAIN.CT_HG_LOCATION;
                    elseif ($this->scm == 'git')
                        $binary_urlbase = CT_GIT_SUBDOMAIN.CT_GIT_LOCATION;
                    else
                        $binary_urlbase = CT_SVN_SUBDOMAIN.CT_SVN_LOCATION;

                    $tbl = explode('.', $this->path);
                    $ext = $tbl[count($tbl) - 1];
                    if (!in_array($ext, array('png', 'jpg', 'jpeg', 'gif', 'ico')))
                        $construct['message'] = i18n('This is a binary file: %(link)s',
                         array('link' => '<a href="'.$binary_urlbase.$this->dbname.$this->path.'">'.i18n('click here to download it.').'</a>'));
                    else
                    {
                        $rev = (($this->rev) ? '/!svn/bc/'.$this->rev : '');
                        $construct['img'] = $binary_urlbase.$this->dbname.$rev.$this->path;
                    }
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

            if ($this->path == '/')
                $construct['root'] = TRUE;
            else
                $construct['root'] = FALSE;

            $_t = array();
            foreach ($this->tags as $key)
            {
                $max = (int)(array_search($key, $this->tags) + 1);
                $str = '';
                for ($i=0; $i<$max; $i++)
                    $str .= '/'.$this->tags[$i];

                $_t[$key] = $str;
            }
            $construct['tags'] = $_t;
            $construct['dbname'] = $this->dbname;

            $tbl_ = explode('/', $this->path);
            $tbl = strstr($tbl_[count($tbl_) - 1], '.');
            if ($tbl)
                $construct['type'] = 'file';
            else
                $construct['type'] = 'dir';

            $log = $browse->getLog($this->path, $this->rev);

            $construct['log'] = array();
            foreach ($log as $item)
            {
                $rev = $item['revision'];
                $msg = nl2br($item['msg']);
                $date = i18nDate($item['date'], $this->lang);

                $user = getDVCSUser($item['author'], $this->ct_db);
                if ($user)
                    $u = $user->getNickname();
                else
                    $u = getDVCSUserName($item['author']);

                $author = htmlspecialchars($u);

                array_push($construct['log'], array('rev'    => $rev,
                                                    'author' => $author,
                                                    'date'   => $date,
                                                    'msg'    => $msg));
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

            $construct['dbname'] = $this->dbname;

            $construct['prev_rev'] = $this->prev_rev;
            $construct['next_rev'] = $this->next_rev;
            $construct['path'] = $this->path;

            $tbl_ = explode('/', $this->path);
            $tbl = strstr($tbl_[count($tbl_) - 1], '.');
            if ($tbl)
                $construct['type'] = 'file';
            else
                $construct['type'] = 'dir';

            $sum = $browse->getDifferencesSummary($this->path, $this->prev_rev, $this->next_rev);

            if (is_array($sum))
            {
                $added = array();
                $deleted = array();
                $modified = $sum;
            }
            else
            {
                $added = array();
                $deleted = array();
                $modified = array();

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

                sort($added);
                sort($deleted);
                sort($modified);
            }

            $construct['sum'] = array($added, $deleted, $modified);
            $construct['nb'] = count($deleted) + count($added) + count($modified);

            if (($this->prev_rev + 1) == $this->next_rev)
            {
                $construct['is_commit'] = TRUE;

                $infos = $browse->getInfos($this->path, $this->next_rev);

                $user = getDVCSUser($infos['more']['a'], $this->ct_db);
                if ($user)
                {
                    $u = $user->getId();
                    $construct['c_author'] = show_user_infos($u, $this->ct_db, $this->lang, 'simple');
                }
                else
                {
                    $u = getDVCSUserName($infos['more']['a']);
                    $construct['c_author'] = show_user_infos($u, $this->ct_db, $this->lang, 'simple');
                }

                $construct['rev'] = $infos['revision'];
                $construct['c_date'] = i18nDate($infos['more']['d'], $this->lang, TRUE);
                $construct['c_msg'] = $infos['more']['m'];
            }
            else
                $construct['is_commit'] = FALSE;

            $construct['diff'] = array();
            $construct['tags'] = array();
            foreach ($modified as $item)
            {
                $diff = $browse->getDifferences($item, $this->prev_rev, $this->next_rev);

                $_t = array();
                $_r = explode('/', $item);
                array_shift($_r);
                foreach ($_r as $key)
                {
                    $max = (int)(array_search($key, $_r) + 1);
                    $str = '';

                    for ($i=0; $i<$max; $i++)
                        $str .= '/'.$_r[$i];

                    $_t[$key] = $str;
                }
                $construct['tags'][$item] = $_t;

                $show_other_lines = TRUE;

                $return = '';
                if (count($diff) > 0)
                    foreach ($diff as $part)
                    {
                        $LNum_old = $part['start-'];
                        $LNum_new = $part['start+'];
                        foreach($part['code'] as $line)
                        {
                            switch (mb_substr($line, 0, 1))
                            {
                                case '-':
                                    $line_ = htmlspecialchars($line);
                                    $line = mb_substr($line_, 1, strlen($line_));
                                    $return .=  '<tr>
                                    <td style="text-align: center;"><pre>'.$LNum_old.'</pre></td>
                                    <td>&nbsp;</td>
                                    <td class="background_diff_del">
                                      <pre>'.$line.'</pre>
                                    </td>';
                                    $LNum_old++;
                                    $return .=  '</tr>';
    
                                    $latest_del = $line;
                                    break;

                                case '+':
                                    $line_ = htmlspecialchars($line);
                                    $line = mb_substr($line_, 1, strlen($line_));
    
                                    if (!empty($latest_del) && !empty($line))
                                    {
                                        $start = 0;
                                        $end = 0;

                                        for ($i=0; $i<strlen($latest_del); $i++)
                                            if (isset($line[$i]) && ($latest_del[$i] != $line[$i]))
                                            {
                                                $start = $i;
                                                break;
                                            }
    
                                        $p_len = mb_strlen($latest_del) - 1;
                                        $n_len = mb_strlen($line) - 1;
                                        $i = max($p_len, $n_len);
                                        while ($i >= 0)
                                        {
                                            if ((isset($line[$n_len]) && isset($latest_del[$p_len])) && ($latest_del[$p_len] != $line[$n_len]))
                                            {
                                                $end = $i + 1;
                                                break;
                                            }
    
                                            $p_len --;
                                            $n_len --;
                                            $i --;
                                        }
    
                                        $new = mb_substr($line, $start, $end - $start);
                                        $line = str_replace($new, '<span class="diffnew">'.$new.'</span>', $line);
                                        $latest_del = '';
                                    }
                                    $return .=  '<tr>
                                    <td>&nbsp;</td>
                                    <td style="text-align: center;"><pre>'.$LNum_new.'</pre></td>
                                    <td class="background_diff_add">
                                      <pre>'.$line.'</pre>
                                    </td>';
                                    $LNum_new++;
                                    $return .=  '</tr>';
                                    break;
    
                                case '\\':
                                    break;
    
                                default:
                                    // Don't show property changes
                                    $file = mb_substr($item, 1);
                                    $str = 'Property changes on: '.$file;
                                    if ($line == $str)
                                        $show_other_lines = FALSE;

                                    if ($show_other_lines)
                                    {
                                        $line = htmlspecialchars($line);
                                        $return .=  '<tr>
                                        <td style="text-align: center;"><pre>'.$LNum_old.'</pre></td>
                                        <td style="text-align: center;"><pre>'.$LNum_new.'</pre></td>
                                        <td>
                                          <pre>'.mb_substr($line, 1, strlen($line)).'</pre>
                                        </td>';
                                        $LNum_old++;
                                        $LNum_new++;
                                        $return .=  '</tr>';
                                   }
                            }
                        }

                        $construct['diff'][$item] = $return;
                    }
            }
        }

        return $construct;
    }
}
?>