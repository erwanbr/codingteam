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
    private $session, $db, $page, $error, $langlist, $lang;
    public $is_cachable, $metatags, $maincontent;
    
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

        if (!ereg("^[0-9a-z]+$", $this->page[2]))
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

        // Meta tags
        $this->metatags = array('title'       => $this->name,
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function treatForms()
    {
        return TRUE;
    }

    function showPage()
    {
        $this->maincontent .= '<h1>'.$this->name.'</h1>';

        $file = '/public/upload/users/'.$this->userid.'/'.$this->dbname;
        if (file_exists($file))
            $logourl .= $file;
        else
            $logourl .= $this->logo;

        $this->maincontent .= '<a href="'.$logourl.'">
        <img src="'.$logourl.'" alt="'.$this->dbname.'" style="float: left;width: 50px;height: 50px;border-right: 1px #8e8e8e dotted;padding: 5px;" /></a>
        /* project header */';

        $this->maincontent .= '<h3>'._('Technical informations').'</h3>';


        $textview = getClass('textview', $this->ct_db);
        $this->maincontent .= '<h3>'._('Description of the project').'</h3>'.$textview->prepare($this->text);

        return $this->maincontent;
    }
}
?>