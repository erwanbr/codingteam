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

    // Treatment for args
    $var = explode('/', $argv[1]);
    $project = $var[ count($var) - 1 ];

    $number = $argv[2];

    // The line to write in the commits log
    $global_line = $project.'/'.$number."\n";

    // Commits log
    $svnlog = $basedir.'/public/svn/commits.log';
    if (is_file($svnlog))
    {
        $file = fopen($svnlog, 'r');
        $i = 0;        
        while (!feof($file))
        {
            $line = fgets($file, 1024);

            if (!empty($line) && $i < 4)
            {
                $global_line .= $line."\n";
            }

            $i ++;
        }
        fclose($file);
    }

    // Write this commit to the log
    file_put_contents($svnlog, $global_line);

    // Delete cache for subversion browser
    require($basedir.'/inc/globalFunctions.php');
    deleteCacheVersion('/project/'.$project.'/svn', TRUE);
}
?>