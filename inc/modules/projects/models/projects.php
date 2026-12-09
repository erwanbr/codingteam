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

/**
 * @file
 * This file contains the Projects class
 *
 * Projects class is useful tu get a list of project (filtered by a lot of
 * fields), to add projects or to get a special project.
 */


class Projects {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $loaded;

    private $ct_db;
    protected $id, $name, $dbname, $website, $logo, $tags, $platforms,
              $languages, $translations, $category, $license, $text,
              $allow_nl2br, $oneline, $date, $userid, $validity, $is_private,
              $paypal, $currency, $downloads, $popularity, $scm, $features;

    function __construct($db)
    {
        $this->ct_db = $db;
        $this->loaded = FALSE;
    }


    /**
     * Get projects by "where"
     *
     * Return the list of project with a database/where filter.
     *
     * @param $where
     *   A where array().
     * @param $orderby
     *   A table field.
     * @param $limit
     *   A limit statement.
     * @param $rule
     *   An additional SQL rule.
     * @return
     *   An array with the number of projects and some projects (pagination).
     */
    function getProjectsByWhere($where, $orderby, $limit, $rule)
    {
        if (!in_array($orderby, array('popularity', 'downloads')))
            $order = 'LOWER('.$orderby.')';
        else
            $order = $orderby;

        $req0 = $this->ct_db->select('projects', $where, 'id');
        $req1 = $this->ct_db->select('projects', $where, '*', 'ORDER BY '.
                                   $order.' '.$rule.' '.$limit);
        
        return array(count($req0), $req1);
    }


    /**
     * Get projects by tag
     *
     * Return the list of project for a given tag.
     *
     * @param $tag
     *   A tag.
     * @param $orderby
     *   A table field.
     * @param $limit
     *   A limit statement.
     * @param $rule
     *   An additional SQL rule.
     * @return
     *   An array with the number of projects and some projects (pagination).
     */
    function getProjectsByTag($tag, $orderby, $limit, $rule)
    {
        if (!in_array($orderby, array('popularity', 'downloads')))
            $order = 'LOWER('.$orderby.')';
        else
            $order = $orderby;

        $req0 = $this->ct_db->select('projects',
                                   array('tags' => array($tag.' ', 'LIKE'),
                                         'is_valid' => TRUE,
                                         'is_private' => FALSE), 'id');

        $req1 = $this->ct_db->select('projects',
                                   array('tags' => array($tag.' ', 'LIKE'),
                                         'is_valid' => TRUE,
                                         'is_private' => FALSE), '*',
                                   'ORDER BY '.$order.' '.$rule.' '.$limit);

        return array(count($req0), $req1);
    }


    /**
     * Get tags array
     *
     * Return an array with all tags (usefull to construct the cloud, useless
     * in another circumstances).
     *
     * @return
     *   An array with all tags.
     */
    function getTagsArray()
    {
        $req = $this->ct_db->select('projects', array('is_valid' => TRUE,
                                                   'is_private' => FALSE),
                                                   'tags');

        $tags = array();
        foreach ($req as $key => $value)
        {
            $list = explode(' ', $req[$key]['tags']);

            foreach ($list as $key => $value)
                array_push($tags, $value);
        }

        $newtags = array();
        foreach ($tags as $key => $value)
            if (!empty($value))
                array_push($newtags, $value);

        sort($newtags);

        $tags_final = array();
        foreach ($newtags as $key => $value)
        {
            $number = $this->ct_db->select('projects', array('tags' =>
                      array($value.' ', 'LIKE'), 'is_valid' => TRUE,
                                                 'is_private' => FALSE),
                                                 'tags');

            $tags_final[$value] = count($number);
        }

        return $tags_final;
    }


    /**
     * Add project
     *
     * Register a new project on the forge.
     *
     * @return
     *   Database treatment output.
     */
    function addProject($project_array)
    {    
        $content_dir = CT_BASEDIR.'/public/upload/projects/'.
                       strtolower($project_array['dbname']).'/';

        if (!is_dir($content_dir))
            mkdir($content_dir, 0755);

        return $this->ct_db->insert('projects',
                      array('name'         => $project_array['name'],
                            'dbname'       => $project_array['dbname'],
                            'website'      => $project_array['website'],
                            'logo'         => $project_array['logo'],
                            'tags'         => $project_array['tags'],
                            'platforms'    => $project_array['platforms'],
                            'languages'    => $project_array['languages'],
                            'translations' => $project_array['translations'],
                            'category'     => $project_array['category'],
                            'license'      => $project_array['license'],
                            'text'         => $project_array['text'],
                            'allow_nl2br'  => $project_array['allow_nl2br'],
                            'oneline'      => $project_array['oneline'],
                            'date'         => date('Y-m-d H:i:s'),
                            'userid'       => $project_array['userid'],
                            'is_valid'     => $project_array['is_valid'],
                            'is_private'   => $project_array['is_private'],
                            'mail_paypal'  => $project_array['mail_paypal'],
                            'cur_paypal'   => $project_array['cur_paypal'],
                            'scm'          => $project_array['scm']));
    }


    /**
     * Count projects
     *
     * Get the number of registered projects.
     *
     * @return
     *   Projects number.
     */
    function countProjects()
    {
        $sql = $this->ct_db->select('projects', FALSE, 'COUNT(id)');
        return (int)$sql[0]['COUNT(id)'];
    }


    /**
     * List projects
     *
     * Return a projects list.
     *
     * @param $where
     *   A database/where array.
     * @param $rule
     *   A SQL rule.
     * @param $limit
     *   A limit.
     * @return
     *   An array with projects.
     */
    function listProjects($where, $rule, $limit=FALSE)
    {
        if ($limit)
            $limit_ = ' LIMIT '.$limit;
        else
            $limit_ = '';

        $req = $this->ct_db->select('projects', $where, '*',
                                 'ORDER BY '.$rule.$limit_);

        return $req;
    }


    /**
     * Project exist?
     *
     * Return TRUE if a project exists, FALSE if not.
     *
     * @param $keyword
     *   A value.
     * @param $field
     *   A key in the DB table.
     * @return
     *   A boolean.
     */
    function ProjectExist($keyword, $field)
    {
        $req = $this->ct_db->select('projects', array($field => $keyword), '*');
        if (count($req))
            return TRUE;
        else
            return FALSE;
    }

    function unload()
    {
        $this->loaded = FALSE;
        
        unset($this->id, $this->name, $this->dbname, $this->website,
              $this->logo, $this->tags, $platforms, $this->languages,
              $this->translations, $this->category, $this->license,
              $this->text, $this->allow_nl2br, $this->oneline, $this->date,
              $this->userid, $this->validity, $this->is_private,
              $this->paypal, $this->currency, $this->downloads,
              $this->popularity, $this->scm, $this->features);
    }

    function load($project_id, $loadby='id')
    {
        if ($this->loaded)
            return TRUE;
        else
        {
            $req = $this->ct_db->select('projects', array($loadby => $project_id),
                                                               '*', 'LIMIT 1');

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
                $this->allow_nl2br = $req[0]['allow_nl2br'];
                $this->oneline = $req[0]['oneline'];
                $this->date = $req[0]['date'];
                $this->userid = $req[0]['userid'];
                $this->validity = $req[0]['is_valid'];
                $this->is_private = $req[0]['is_private'];
                $this->paypal = $req[0]['mail_paypal'];
                $this->currency = $req[0]['cur_paypal'];
                $this->downloads = $req[0]['downloads'];
                $this->popularity = $req[0]['popularity'];
                $this->scm = $req[0]['scm'];
                $this->features = $req[0]['features'];

                $this->loaded = TRUE;
                return TRUE;
            }
            else
                return FALSE;
        }
    }

    function deleteProject()
    {
        if (isset($this->id))
        {
            $this->ct_db->delete('projects', array('id' => $this->id));
            $this->unload();
        }
    }

    function updateField($field, $value)
    {
        if (isset($this->id))
            $this->ct_db->update('projects', array($field => $value),
                                          array('id' => $this->id));
    }

    function getId()
    {
        if ($this->loaded)
            return $this->id;
    }

    function setId($id)
    {
        $this->updateField('id', $id);
        $this->id = $id;
    }

    function getName()
    {
        if ($this->loaded)
            return $this->name;
    }

    function setName($name)
    {
        $this->updateField('name', $name);
        $this->name = $name;
    }

    function getDbname()
    {
        if ($this->loaded)
            return $this->dbname;
    }

    function setDbname($dbname)
    {
        $this->updateField('dbname', $dbname);
        $this->dbname = $dbname;
    }

    function getWebsite()
    {
        if ($this->loaded)
            return $this->website;
    }

    function setWebsite($website)
    {
        $this->updateField('website', $website);
        $this->website = $website;
    }

    function getLogo()
    {
        if ($this->loaded)
            return $this->logo;
    }

    function setLogo($logo)
    {
        $this->updateField('logo', $logo);
        $this->logo = $logo;
    }

    function getTags()
    {
        if ($this->loaded)
            return $this->tags;
    }

    function setTags($tags)
    {
        if (mb_substr($tags, -1, 1) != ' ')
            $newtags = $tags.' ';
        else
            $newtags = $tags;

        $this->updateField('tags', $newtags);
        $this->tags = $newtags;
    }
    
    function getPlatforms()
    {
        if ($this->loaded)
            return $this->platforms;
    }

    function setPlatforms($platforms)
    {
        $this->updateField('platforms', $platforms);
        $this->platforms = $platforms;
    }

    function getLanguages()
    {
        if ($this->loaded)
            return $this->languages;
    }

    function setLanguages($languages)
    {
        $this->updateField('languages', $languages);
        $this->languages = $languages;
    }

    function getTranslations()
    {
        if ($this->loaded)
            return $this->translations;
    }                    

    function setTranslations($translations)
    {
        $this->updateField('translations', $translations);
        $this->translations = $translations;
    }

    function getCategory()
    {
        if ($this->loaded)
            return $this->category;
    }

    function setCategory($category)
    {
        $this->updateField('category', $category);
        $this->category = $category;
    }

    function getLicense()
    {
        if ($this->loaded)
            return $this->license;
    }

    function setLicense($license)
    {
        $this->updateField('license', $license);
        $this->license = $license;
    }

    function getText()
    {
        if ($this->loaded)
            return $this->text;
    }

    function setText($text)
    {
        $this->updateField('text', $text);
        $this->text = $text;
    }

    function getAllownl2br()
    {
        if ($this->loaded)
            return $this->allow_nl2br;
    }

    function setAllownl2br($allow_nl2br)
    {
        $this->updateField('allow_nl2br', $allow_nl2br);
        $this->allow_nl2br = $allow_nl2br;
    }

    function getOneline()
    {
        if ($this->loaded)
            return $this->oneline;
    }

    function setOneline($oneline)
    {
        $this->updateField('oneline', $oneline);
        $this->oneline = $oneline;
    }

    function getDate()
    {
        if ($this->loaded)
            return $this->date;
    }

    function setDate($date)
    {
        $this->updateField('date', $date);
        $this->date = $date;
    }

    function getUserid()
    {
        if ($this->loaded)
            return $this->userid;
    }

    function setUserid($userid)
    {
        $this->updateField('userid', $userid);
        $this->userid = $userid;
    }

    function getValidity()
    {
        if ($this->loaded)
            return $this->validity;
    }

    function setValidity($validity)
    {
        $this->updateField('is_valid', $validity);
        $this->validity = $validity;
    }

    function getPrivacy()
    {
        if ($this->loaded)
            return $this->is_private;
    }

    function setPrivacy($is_private)
    {
        $this->updateField('is_private', $is_private);
        $this->is_private = $is_private;
    }

    function getPaypal()
    {
        if ($this->loaded)
            return $this->paypal;
    }

    function setPaypal($paypal)
    {
        $this->updateField('mail_paypal', $paypal);
        $this->paypal = $paypal;
    }

    function getCurrency()
    {
        if ($this->loaded)
            return $this->currency;
    }

    function setCurrency($currency)
    {
        $this->updateField('cur_paypal', $currency);
        $this->currency = $currency;
    }

    function getDownloads()
    {
        if ($this->loaded)
            return $this->downloads;
    }

    function setDownloads($downloads)
    {
        $this->updateField('downloads', $downloads);
        $this->downloads = $downloads;
    }

    function getPopularity()
    {
        if ($this->loaded)
            return $this->popularity;
    }

    function setPopularity($popularity)
    {
        $this->updateField('popularity', $popularity);
        $this->popularity = $popularity;
    }

    function getPopularityPosition()
    {
        if ($this->loaded)
        {
            $id = (int)$this->id;
            if ($id == 0)
                exit('Error.');

            $req = $this->ct_db->select('projects',
              'AS a WHERE a.id='.$id.' ORDER BY position ASC',
              'a.id, (SELECT COUNT(DISTINCT b.popularity) FROM projects '.
              'as b WHERE b.popularity >= a.popularity) AS `position`',
              'LIMIT 1');

            return $req[0]['position'];
         }   
    }

    function getSCM()
    {
        if ($this->loaded)
            if (!empty($this->scm))
                return $this->scm;
            else
                return 'subversion';
    }

    function setSCM($scm)
    {
        $this->updateField('scm', $scm);
        $this->scm = $scm;
    }

    function getFeatures()
    {
        if ($this->loaded)
            return $this->features;
    }

    function setFeatures($features)
    {
        $this->updateField('features', $features);
        $this->features = $features;
    }
}
?>