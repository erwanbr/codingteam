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
    public $metatags, $maincontent;
    public $session, $db, $page, $error, $langlist, $lang, $URI, $svnsurf;

    function __construct($session, $db, $page, $error, $langlist, $lang)
    {
         // Variables
        $this->ct_session = $session;
        $this->ct_db = $db;
        $this->page = $page;
        $this->error = $error;
        $this->langlist = $langlist;
        $this->lang = $lang;

        if (!ereg("^[0-9a-z_-]+$", $this->page[2]))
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

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        $this->metatags = array();

        // Die if no repository
        global $basedir;
        if (!is_dir($basedir.'/public/svn/'.$this->dbname))
            exit('repository-not-available');

        foreach($this->page as $folder)
            if (mb_strlen($folder) != 0)
                $this->URI .= '/'.$folder;

        $this->UrlToSvn = mb_substr($this->URI, 0, stripos($this->URI, '/browse') + 7);
        $this->UrlPastSvn = mb_substr($this->URI, stripos($this->URI, '/browse') + 7, strlen($this->URI));

        $this->view = getClass('project.svnbrowser');
        $this->svnsurf = getClass('subversion');
    }

    function showFeed()
    {
        global $baseurl;
        $feed_array['title'] = i18n('%(name)s commits', array('name' => $this->name));
        $feed_array['link'] = $baseurl.'project/'.$this->dbname.'/browse/log';
        $feed_array['description'] = i18n('Latest commits for %(name)s.', array('name' => $this->name));

        $commits = getClass('projects.commits', $this->ct_db);
        $list = $commits->getLatests($this->id, 10);

        if (!empty($list))
        {
            for ($i=0; $i<count($list); $i++)
            {
                $feed_array['threads'][$i]['title'] = 'r'.$list[$i]['new_rev'];
                $feed_array['threads'][$i]['pubDate'] = $list[$i]['datetime'];
                $feed_array['threads'][$i]['guid'] = $baseurl.'project/'.$this->dbname.'/browse/diff/'.$list[$i]['prev_rev'].'/'.$list[$i]['new_rev'];
                $feed_array['threads'][$i]['link'] = $baseurl.'project/'.$this->dbname.'/browse/diff/'.$list[$i]['prev_rev'].'/'.$list[$i]['new_rev'];
                $feed_array['threads'][$i]['dc:creator'] = htmlspecialchars($list[$i]['author']);
                $feed_array['threads'][$i]['description'] = htmlspecialchars($list[$i]['log']);
            }
        }

        return $feed_array;
    }

    function treatForms()
    {
        if (count($_POST) == 1 || count($_POST) == 2)
        {
            $temp = mb_substr($this->UrlPastSvn, 1);
            $mode = mb_substr($this->UrlPastSvn, 1, stripos($temp, '/'));

            global $baseurl;
            switch ($mode)
            {
                case 'diff':
                    $temp = explode('/', $this->UrlPastSvn);
                    unset($temp[1], $temp[0]);

                    if (is_numeric($temp[2]))
                        unset($temp[2]);
                    if (is_numeric($temp[3]))
                        unset($temp[3]);

                    $path = implode('/',$temp);

                    $header = 'Location: '.$baseurl.mb_substr($this->UrlToSvn, 1, strlen($this->UrlToSvn)).'/diff/';

                    if (!($_POST['old'] == '' || $_POST['old'] == 'PREV'))
                        $header .= $_POST['old'].'/';

                    if (!($_POST['new'] == '' || $_POST['new'] == 'HEAD'))
                        $header .= $_POST['new'].'/';

                    if ($path != '')
                        Header($header.$path);
                    else
                        Header(mb_substr($header, 0, strlen($header) - 1));
                    break;

                default:
                    $temp = explode('/', $this->UrlPastSvn);
                    if (is_numeric(mb_substr($temp[1], 1, strlen($temp[1]))))
                        unset($temp[1]);

                    $path = implode('/', $temp);

                    if ($_POST['rev'] != '' && $_POST['rev'] != 'HEAD' && is_numeric($_POST['rev']))
                        Header('Location: '.$this->UrlToSvn.'/r'.$_POST['rev'].$path);
                    elseif ($path == '')
                        Header('Location: '.$this->UrlToSvn);
                    else
                        Header('Location: '.$this->UrlToSvn.$path);

                    break;
            }
        }
    }

    function showPage()
    {
        $this->maincontent = '<h1>'.i18n('Browse the code').'</h1>';
        $ar_rep = $this->view->getRepositories();
        $base = 4;

        switch (@$this->page[$base])
        {
            case 'diff':
                $this->metatags['title'] = i18n('Differences - Browse the code - %(name)s', array('name' => $this->name));
                $base ++;
                if (is_numeric(@$this->page[$base]))
                {
                    $old = $this->page[$base];
                    $base ++;
                }
                else
                    $old = 'PREV';

                if (is_numeric(@$this->page[$base]))
                {
                    $new = $this->page[$base];
                    $base ++;
                }
                else
                    $new = 'HEAD';

                $this->maincontent .= $this->view->diff($base, $old, $new, $ar_rep[$this->dbname], $this);
                break;

            case 'log':
                $this->metatags['title'] = i18n('Log - Browse the code - %(name)s', array('name' => $this->name));
                $this->metatags['feed'] = 'project/'.$this->dbname.'/browse';
                $base ++;
                $this->maincontent .= $this->view->log($base, $this, $ar_rep[$this->dbname]);
                break;

            default:
                $this->metatags['title'] = i18n('Explore - Browse the code - %(name)s', array('name' => $this->name));

                if (is_numeric(mb_substr(@$this->page[$base], 1, strlen(@$this->page[$base]))))
                {
                    $rev = mb_substr(@$this->page[$base], 1, strlen(@$this->page[$base]));
                    $base ++;
                }
                else
                    $rev = 'HEAD';
                $info = Subversion::info($ar_rep[$this->dbname].$this->view->GetFolders($base, $this->page), $rev);

                if ($info['kind'] == 'dir')
                    $this->maincontent .= $this->view->explore($base, $rev,$ar_rep[$this->dbname], $this);
                else
                    $this->maincontent .= $this->view->view($base, $rev,$ar_rep[$this->dbname], $this);
                break;
        }
        return $this->maincontent;
    }
}
?>