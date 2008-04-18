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
    public $is_cachable, $metatags, $maincontent;
    public $session, $db, $page, $error, $langlist, $lang, $URI,$svnsurf;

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

        // Cache activation
        $this->is_cachable = FALSE;

        if (empty($this->page[2]))
        {
            global $baseurl;
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.$baseurl.$this->lang.'/projects');
            exit();
        }

        if (!ereg("^[0-9a-z_-]+$", $this->page[2]))
            exit('Error.');

        $this->project = getClass('projects.projects', $this->ct_db, FALSE);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError('Project not found.', 0);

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
        $this->metatags = array('title'       => $this->name.' SVN',
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );
        //print_r ($this->page);
        foreach($this->page as $folder)
            if (mb_strlen($folder)!=0) $this->URI .= '/'.$folder;
        $this->UrlToSvn = substr($this->URI,0,stripos($this->URI,'/svn')+4);
        $this->UrlPastSvn = substr($this->URI,stripos($this->URI,'/svn')+4,strlen($this->URI));

        $this->view = getClass('project.svn', '', FALSE);
        $this->svnsurf = getClass('project.svnsurf', '', FALSE);
    }

    function treatForms()
    {
        if (count($_POST)!=0){
            $temp = substr($this->UrlPastSvn,1);
            $mode = substr($this->UrlPastSvn,1,stripos($temp,"/"));

            global $baseurl;
            //redirect following mods for view the page
            switch ($mode){
                case 'view':
                    $folder = substr($folder,stripos($folder,"/")); //on supprime l'action
                    $folder = substr($folder,stripos($folder,"/")+1); // on retire le premier /
                    // Si le premier parametre n'est pas un dépot, on le detruit (c'est probablement une ancienne indiquation de la revision)
                    if (!@array_key_exists(substr($folder,0,stripos($folder,"/")),$ar_rep))
                            $folder = substr($folder,stripos($folder,"/")+1); // on supprime tout jusq'au / suivant
                    header('location: /'.$this->mod_config->lang.'/svn/view/'.$_POST['rev'].'/'.$folder);
                    break;
                case 'diff':
                    // If the first parameters is a number is probably a old revision
                    $temp = explode('/',$this->UrlPastSvn);
                    unset($temp[1],$temp[0]); //delete action
                    if (is_numeric($temp[2])) unset($temp[2]); //delete rev if is specified
                    if (is_numeric($temp[3])) unset($temp[3]); //delete rev if is specified
                    $path = implode('/',$temp);

                    $header = 'Location: '.$baseurl.substr($this->UrlToSvn,1,strlen($this->UrlToSvn)).'/diff/';
                    if (!($_POST['old'] == '' || $_POST['old'] == 'PREV')) $header .= $_POST['old'].'/';
                    if (!($_POST['new'] == '' || $_POST['new'] == 'HEAD')) $header .= $_POST['new'].'/';
                    if ($path != '') header($header.$path); // if he don't have path ... delete the last /
                    else header(substr($header,0,strlen($header)-1));
                    break;
                default:
                    // If the first parameters is a number is probably a old revision
                    $temp = explode('/',$this->UrlPastSvn);
                    if (is_numeric(substr($temp[1],1,strlen($temp[1])))) unset($temp[1]);
                    $path = implode('/',$temp);

                    //redirect to the URL, with all parameters
                    if ($_POST['rev'] != '' && $_POST['rev'] != 'HEAD')
                        header('location: '.$this->UrlToSvn.'/r'.$_POST['rev'].$path);
                    elseif ($path == '')
                        header('location: '.$this->UrlToSvn);
                    else
                        header('location: '.$this->UrlToSvn.$path);

                    break;
            }
        }
        return TRUE;
    }

    function showPage()
    {
        $this->maincontent ='';
        $ar_rep = $this->view->getRepositories();
        $base = 4;
        switch (@$this->page[$base])
        {
            case 'diff':
                $this->metatags['title'] = _('Diff').' '.$this->metatags['title'];
                $base ++;
                if (is_numeric(@$this->page[$base]))
                {
                    $old = $this->page[$base];
                    $base ++;
                }
                else $old = 'PREV';
                if (is_numeric(@$this->page[$base]))
                {
                    $new = $this->page[$base];
                    $base ++;
                }
                else $new = 'HEAD';
                $this->maincontent .= $this->view->diff($base, $old, $new, $ar_rep[$this->dbname], $this);
                break;
            case 'log':
                $this->metatags['log'] = _('Log').' '.$this->metatags['title'];
                $base ++;
                $this->maincontent .= $this->view->log($base,$this,$ar_rep[$this->dbname]);
                break;
            default:
                $this->metatags['title'] = _('Explore').' '.$this->metatags['title'];

                if (is_numeric(substr(@$this->page[$base],1,strlen(@$this->page[$base]))))
                {
                    $rev = substr(@$this->page[$base],1,strlen(@$this->page[$base]));
                    $base ++;
                }
                else $rev = 'HEAD';
                $info = svnsurf::info($ar_rep[$this->dbname].$this->view->GetFolders($base,$this->page),$rev);

                if ($info['kind'] == 'dir') //if is a file view it, if is a folder explore it
                    $this->maincontent .= $this->view->explore($base, $rev,$ar_rep[$this->dbname], $this);
                else
                    $this->maincontent .= $this->view->view($base, $rev,$ar_rep[$this->dbname], $this);
                break;
        }
        return $this->maincontent;
    }
}
?>
