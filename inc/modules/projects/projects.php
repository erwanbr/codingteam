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

class Projects {
    private $db;
    protected $id, $name, $dbname, $website, $logo, $tags, $platforms, $languages, $translations,
    $category, $license, $text, $date, $userid;

    function __construct($db)
    {
        $this->db = $db;
    }

    function addProject($project_array)
    {    
        return $this->db->insert('projects', array('name' => $project_array['name'],
                                                   'dbname' => $project_array['dbname'],
                                                   'website' => $project_array['website'],
                                                   'logo' => $project_array['logo'],
                                                   'tags' => $project_array['tags'],
                                                   'platforms' => $project_array['platforms'],
                                                   'languages' => $project_array['languages'],
                                                   'translations' => $project_array['translations'],
                                                   'category' => $project_array['category'],
                                                   'license' => $project_array['license'],
                                                   'text' => $project_array['text'],
                                                   'date' => date('Y-m-d H:i:s'),
                                                   'userid' => $project_array['userid']
                                                  ));
    }

    function load($project_id, $loadby='id')
    {
        if ($this->loaded)
            return TRUE;
        else
        {
            $req = $this->db->select('projects', array($loadby => $project_id), '*', 'LIMIT 1');

            if (count($req) == 1)
            {
                $this->id = $req[0]['id'];
                $this->name = $req[0]['name'];
                $this->dbname = $req[0]['dbname'];
                $this->website = $req[0]['website'];
                $this->logo = $req[0]['logo'];
                $this->tags = $req[0]['tags'];
                $this->platforms = $req[0]['platforms'];
                $this->languages = $req[0]['languages'];
                $this->translations = $req[0]['translations'];
                $this->category = $req[0]['category'];
                $this->license = $req[0]['license'];
                $this->text = $req[0]['text'];
                $this->date = $req[0]['date'];
                $this->userid = $req[0]['userid'];
                
                $this->loaded = TRUE;
                return TRUE;
            }
            else
                return FALSE;
        }
    }

    function getId()
    {
        if ($this->loaded)
            return $this->id;
    }

    function getName()
    {
        if ($this->loaded)
            return $this->name;
    }

    function getDbname()
    {
        if ($this->loaded)
            return $this->dbname;
    }

    function getWebsite()
    {
        if ($this->loaded)
            return $this->website;
    }

    function getLogo()
    {
        if ($this->loaded)
            return $this->logo;
    }

    function getTags()
    {
        if ($this->loaded)
            return $this->tags;
    }
    
    function getPlatforms()
    {
        if ($this->loaded)
            return $this->platforms;
    }
    
    function getLanguages()
    {
        if ($this->loaded)
            return $this->languages;
    }
    
    function getTranslations()
    {
        if ($this->loaded)
            return $this->translations;
    }                    

    function getCategory()
    {
        if ($this->loaded)
            return $this->category;
    }

    function getLicense()
    {
        if ($this->loaded)
            return $this->license;
    }

    function getText()
    {
        if ($this->loaded)
            return $this->text;
    }

    function getDate()
    {
        if ($this->loaded)
            return $this->date;
    }

    function getUserid()
    {
        if ($this->loaded)
            return $this->userid;
    }
}
?>