#!/usr/bin/php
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

// Handle args
if (empty($argv[1]) || empty($argv[2]))
    exit('Error.'); 

// Find were we are
$base = dirname(__FILE__);
$whereis = '/scripts/miscellaneous';
$length = -mb_strlen($whereis);

if (mb_substr($base, $length, mb_strlen($base)) == $whereis)
{
    // Set the CodingTeam basedir
    $basedir = mb_substr($base, 0, $length);
    require($basedir.'/inc/globalFunctions.php');

    // Treatment for args
    $var = explode('/', $argv[1]);
    $project = $var[ count($var) - 1 ];
    $rev = $argv[2];
    $prev_rev = $rev - 1;

    // Check if the configuration file exist
    if (!file_exists($basedir.'/inc/codingteam.cfg'))
        die ('There are no configuration file. CodingTeam cannot start.');

    // Check if the configuration file is well formed
    $xml = new DomDocument();
    $xml->load($basedir.'/inc/codingteam.cfg');
    if (!$xml->schemaValidate($basedir.'/inc/codingteam-conf.xsd'))
        die ('The configuration file is not well formed. CodingTeam cannot start.');

    // Import configuration
    $xml = simplexml_load_file($basedir.'/inc/codingteam.cfg');
    $db_type = $xml->db->type;
    $db_hostname = $xml->db->hostname;
    $db_database = $xml->db->database;
    $db_username = $xml->db->username;
    $db_password = $xml->db->password;

    // Database connection
    require($basedir.'/inc/classes/db.php');
    $ct_db = new Database($db_type, $db_hostname, $db_database,
                          $db_username, $db_password);

    // Project identifier
    $prj_class = getClass('projects.projects', $ct_db);
    $prj_obj = $prj_class->load($project, 'dbname');
    if ($prj_obj)
        $prj_id = $prj_class->getId();
    else
        exit('POST-COMMIT HOOK FAILED');

    // Get commits information
    $author = exec(escapeshellcmd('svnlook author '.$argv[1].' -r'.$rev));
    $date = exec(escapeshellcmd('svnlook date '.$argv[1].' -r'.$rev));
    $datetime = mb_substr($date, 0, 19);

    $cmd = escapeshellcmd('svnlook log '.$argv[1].' -r'.$rev);
    ob_start();
    passthru($cmd);
    $log = ob_get_clean();

    $cmt_class = getClass('projects.commits', $ct_db);
    $cmt_class->push($prj_id, $rev, $prev_rev, $log, $author, $datetime);

    // Delete cache for subversion browser
    deleteCacheVersion('/project/'.$project.'/browse', TRUE);
    deleteCacheVersion('/project/'.$project.'/timeline', TRUE);
    deleteCacheVersion('/index');
}
?>