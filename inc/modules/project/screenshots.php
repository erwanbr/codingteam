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

class Screenshots {
    private $ct_db;

    function __construct($db)
    {
        $this->ct_db = $db;
    }

    function addScreenshot($projectid, $array)
    {
        return $this->ct_db->insert('projects_screenshots', array('projectid' => $projectid,
                                                                  'name' => $array['name'],
                                                                  'version' => $array['version'],
                                                                  'image' => $array['file']
                                                                 ));
    }

    function deleteScreenshot($projectid, $id, $dbname)
    {
        $req = $this->ct_db->select('projects_screenshots', array('projectid' => $projectid, 'id' => $id), 'image');
        if (count($req) == 1)
        {
            global $basedir;
            $file = $basedir.'/public/upload/projects/'.$dbname.'/'.$req[0]['image'];
            if (file_exists($file) && is_file($file))
                unlink($file);

            return $this->ct_db->delete('projects_screenshots', array('projectid' => $projectid, 'id' => $id));
        }
        else
            return FALSE;
    }

    function getScreenshotsByVersion($projectid, $version)
    {
        return $this->ct_db->select('projects_screenshots', array('projectid' => $projectid, 'version' => $version), '*');
    }
}
?>