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

// DRAFT

class API
{
    private $page, $db;

    function __construct($page, $db)
    {
        $this->page = $page;
        $this->db = $db;

        global $baseurl, $basedir;
        $this->tpl = $basedir.'/inc/templates/main.xml';

        // API Header
        $this->forgename = 'CodingTeam';
        $this->forgeurl = $baseurl;
        $this->forgeversion = file_get_contents($basedir.'/VERSION');
        $this->apiversion = 0.1;        

        // Insert vars in tpl
        $this->tpl_file = file_get_contents($this->tpl);
        $temp['api:forgename'] = $this->forgename;
        $temp['api:forgeurl'] = $this->forgeurl;
        $temp['api:forgeversion'] = $this->forgeversion;
        $temp['api:apiversion'] = $this->apiversion;

        ob_start();
        switch ($this->page[2])
        {
        case 'user':
            $this->showUser();
            break;

        case 'project':
            $this->showProject();
            break;

        case 'search':
            $this->searchForge();
            break;

        default:
            echo '  <error>BAD REQUEST</error>';
            break;
        }
        $temp['api:content'] = ob_get_clean();

        foreach ($temp as $key => $value)
        {
            $search[] = '{'.$key.'}';
            $replace[] = $value;
        }
        $tpl_show = str_replace($search, $replace, $this->tpl_file);
        
        // Show the result
        Header('Content-Type: application/xml');
        echo $tpl_show;
    }

    function showUser()
    {
        echo '  <user>'."\n";

        $APIresults = new OpenForge('user', $this->db, $this->page[3]);

        echo "\n".'  </user>';
    }

    function showProject()
    {
        echo '  <project>'."\n";

        $APIresults = new OpenForge('project', $this->db, $this->page[3]);

        echo "\n".'  </project>';    
    }

    function searchForge()
    {
        echo '  <search>'."\n";

        $APIresults = new OpenForge('search', $this->db, $this->page[3]);

        echo "\n".'  </search>';    
    }
}

class OpenForge {
    private $type, $db, $element;

    function __construct($type, $db, $element)
    {
        $this->type = $type;
        $this->db = $db;
        $this->element = $element;

        switch ($this->type)
        {
        case 'user':
        
            break;

        case 'project':
            if (empty($this->element))
            {
                echo '  <error>BAD REQUEST</error>';
            }
            else
            {
                if (!ereg("^[0-9a-z_-]+$", $this->element))
                    exit('Error.');

                $this->project = getClass('projects.projects', $this->db, FALSE);
                $projects = $this->project->load($this->element, 'dbname');
                if (!$projects)
                    echo '  <error>PROJECT NOT FOUND</error>';
                else
                {
                    $this->dbname = htmlspecialchars($this->project->getDbname());
                    $this->name = htmlspecialchars($this->project->getName());
                    $this->status = $this->project->getStatus();
                    $this->languages = $this->project->getLanguages();
                    $this->text = htmlspecialchars($this->project->getText());
                    $this->date = $this->project->getDate();
                    $this->license = $this->project->getLicense();

                    list($date, $hours) = split(' ', $this->date);
                    list($year, $month, $day) = split('-',$date);
                    list($hour, $min, $sec) = split(':',$hours);
                    $this->rfcdate = date(r, mktime($hour, $min, $sec, $month, $day, $year)); 

                   $val = explode(' ', $this->date);
                   $date = explode('-', $val[0]);
                   $time = explode(':', $val[1]);
                   $this->epochdate = mktime($time[0], $time[1], $time[2], $date[1], $date[2], $date[0]);

                    global $baseurl;
                    global $basedir;

                    require($basedir.'/inc/data/language.php');
                    require($basedir.'/inc/data/licenses.php');

                    $available_status = array('planned' => 'Planned',
                                              'development' => 'Development',
                                              'testing' => 'Testing',
                                              'alpha' => 'Alpha',
                                              'beta' => 'Beta',
                                              'stable' => 'Stable',
                                              'abandonned' => 'Abandonned'
                                             );

                    echo '    <unixname>'.$this->dbname.'</unixname>
    <title>'.$this->name.'</title>
    <state common="'.$this->status.'">'.$available_status[$this->status].'</state>
    <download>...soon...</download>
    
    <administrators>
      <administrator>'.$this->username.'</administrator>
    </administrators>
    
    <developers>
      <developer>'.$this->username.'</developer>
    </developers>
    
    <date-rfc>'.$this->rfcdate.'</date-rfc>
    <date>'.$this->date.'</date>
    <date-epoch>'.$this->epochdate.'</date-epoch>
    
    <description>'.$this->text.'</description>
    
    <info>
      <licenses>
        <license common="'.$this->license.'">'.$licenses[$this->license].'</license>
      </licenses>
        
      <languages>'."\n";
                    $list = explode(' ', $this->languages);
                    for($i=0; $i<sizeof($list); $i++)
                        if (!empty($list[$i]))
                            echo '        <language common="'.$list[$i].'">'.$language[$list[$i]].'</language>'."\n";
                    echo '      </languages>';

                    if (!empty($this->website))
                        echo '      <sites>
        <site>'.$this->website.'</site>
      </sites>';

                    echo '
    </info>

    <url>
      <home>'.$baseurl.'project/'.$this->dbname.'</home>
      <download>'.$baseurl.'project/'.$this->dbname.'/download</download>
      <description>'.$baseurl.'project/'.$this->dbname.'</description>
      <wiki>'.$baseurl.'project/'.$this->dbname.'/wiki</wiki>
      <news>'.$baseurl.'project/'.$this->dbname.'/news</news>
      <screenshot>'.$baseurl.'project/'.$this->dbname.'/screenshots</screenshot>
      <svn>'.$baseurl.'project/'.$this->dbname.'/svn</svn>
      <bug>'.$baseurl.'project/'.$this->dbname.'/bugs</bug>
      <todo>'.$baseurl.'project/'.$this->dbname.'/todo</todo>
      <i18n>'.$baseurl.'project/'.$this->dbname.'/i18n</i18n>
      <forum>'.$baseurl.'project/'.$this->dbname.'/comments</forum>
      <jabber>'.$baseurl.'project/'.$this->dbname.'/jabber</jabber>
    </url>';
                }
            }
            break;

        case 'search':
        
            break;
        }
    }
}
?>