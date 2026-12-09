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
 * This file contains the Downloads class for projects.
 */


class Downloads {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $date,
           $downloads,
           $file,
           $id,
           $loaded,
           $name,
           $projectid,
           $text,
           $version;

    private $ct_db;

    function __construct($db)
    {
        $this->ct_db = $db;
        $this->loaded = FALSE;
    }


    /**
     * Add download
     *
     * Add a download to a project.
     * @param $projectid
     *   The project's identifier.
     * @param $array
     *   An array describing the download.
     * @return
     *   The PDO output.
     */
    function addDownload($projectid, $array)
    {
        return $this->ct_db->insert('projects_downloads',
                   array('projectid' => $projectid,
                         'name' => $array['filename'],
                         'text' => $array['description'],
                         'version' => $array['version'],
                         'file' => $array['file'],
                         'date' => date('Y-m-d H:i:s', time())));
    }


    /**
     * Get downloads by interval
     *
     * Get all downloads added in a given date interval.
     * @param $projectid
     *   The project's identifier.
     * @param $date
     *   The date to start from.
     * @param $days
     *   The number of days to go back.
     * @return
     *   An array of downloads.
     */
    function getDownloadsByInterval($projectid, $date, $days)
    {
        $date_up = strtotime($date);
        $date_down = ($date_up - (86400 * $days));

        $l = date('Y-m-d H:i:s', $date_up);
        $f = date('Y-m-d H:i:s', $date_down);

        return $this->ct_db->select('projects_downloads',
                                    array('projectid' => $projectid,
                                          'date' => array($f, $l, 'BETWEEN')),
                                    '*', 'ORDER BY id DESC');
    }


    /**
     * Get latest downloads
     *
     * Get the 5 latest downloads for a project.
     * @param $projectid
     *   The project's identifier.
     * @return
     *   An array.
     */
    function getLatestDownloads($projectid)
    {
        return $this->ct_db->select('projects_downloads',
                                    array('projectid' => $projectid),
                                    'name, version, text, date',
                                    'ORDER BY id DESC LIMIT 5');
    }


    /**
     * Get downloads by version
     *
     * Get a list of all downloads available for a given version of a project.
     * @param $projectid
     *   The project's identifier.
     * @param $version
     *   The version.
     * @return
     *   An array.
     */
    function getDownloadsByVersion($projectid, $version)
    {
        return $this->ct_db->select('projects_downloads',
                                    array('projectid' => $projectid,
                                          'version' => $version), '*');
    }


    /**
     * Download a file
     *
     * Update the download counter.
     * @param $projectid
     *   The project's identifier.
     * @param $file
     *   The file that's downloaded.
     * @return
     *   A boolean.
     */
    function downloadFile($projectid, $file)
    {
        $req = $this->ct_db->select('projects_downloads',
                                    array('projectid' => $projectid,
                                          'file' => $file), 'downloads');

        if (count($req) == 1)
        {
            $new = $req[0]['downloads'] + 1;
            $this->ct_db->update('projects_downloads',
                                 array('downloads' => $new),
                                 array('projectid' => $projectid,
                                       'file' => $file));
            
            return TRUE;
        }
        else
            return FALSE;
    }


    /**
     * Count files
     *
     * Return the number of files for a given project and a version.
     * @param $projectid
     *   The project's identifier.
     * @param $version (optional)
     *   If not empty, just count files for this version.
     * @return
     *   The number of files.
     */
    function countFiles($projectid, $version=FALSE)
    {
        if ($version)
            $where = array('projectid' => $projectid, 'version' => $version);
        else
            $where = array('projectid' => $projectid);

        $req = $this->ct_db->select('projects_downloads', $where);

        return count($req);
    }


    /**
     * Load
     *
     * Load a download.
     * @param $download_id
     *   The download's identifier.
     * @param $loadby (optional)
     *   Default lod by identifier.
     * @return
     *   TRUE if this download exists.
     */
    function load($download_id, $loadby='id')
    {
        if ($this->loaded)
            return TRUE;
        else
        {
            $req = $this->ct_db->select('projects_downloads',
                                        array($loadby => $download_id),
                                        '*', 'LIMIT 1');

            if (count($req) == 1)
            {
                $this->id = $req[0]['id'];
                $this->projectid = $req[0]['projectid'];
                $this->name = $req[0]['name'];
                $this->text = $req[0]['text'];
                $this->version = $req[0]['version'];
                $this->file = $req[0]['file'];
                $this->downloads = $req[0]['downloads'];
                $this->date = $req[0]['date'];

                $this->loaded = TRUE;
                return TRUE;
            }
            else
                return FALSE;
        }
    }

    function deleteDownload()
    {
        if (isset($this->id))
            $this->ct_db->delete('projects_downloads',
                                 array('id' => $this->id));
    }

    function updateField($field, $value)
    {
        if (isset($this->id))
            $this->ct_db->update('projects_downloads', array($field => $value),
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

    function getProjectid()
    {
        if ($this->loaded)
            return $this->projectid;
    }

    function setProjectid($projectid)
    {
        $this->updateField('projectid', $projectid);
        $this->projectid = $projectid;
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

    function getVersion()
    {
        if ($this->loaded)
            return $this->version;
    }

    function setVersion($version)
    {
        $this->updateField('version', $version);
        $this->version = $version;
    }

    function getFile()
    {
        if ($this->loaded)
            return $this->file;
    }

    function setFile($file)
    {
        $this->updateField('file', $file);
        $this->file = $file;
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

}
?>