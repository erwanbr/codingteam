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
 * This file contains the abstract code browser class for CodingTeam.
 */


abstract class CodeBrowser {


    /**
     * Launch a command
     *
     * Launch any commands to use svn console client.
     * @param $cmd
     *   The command line.
     * @param $simplexml (optional)
     *   TRUE if you want to get a SimpleXML output.
     * @return
     *   A SimpleXML or the raw output of the command.
     */
    protected function cmdlaunch($cmd)
    {
        ob_start();
        passthru($cmd);
        $output = ob_get_clean();

        return $output;
    }


    /**
     * Get icons
     *
     * Retrieve an array extension => mimetype icon.
     * @return
     *   An array.
     */
    public function getIcons()
    {
        $icons = array('html'     => 'document.png',
                       'xhtml'    => 'document.png',
                       'htm'      => 'document.png',
                       'php'      => 'script.png',
                       'php3'     => 'script.png',
                       'php4'     => 'script.png',
                       'php5'     => 'script.png',
                       'php6'     => 'script.png',
                       'py'       => 'script.png',
                       'pl'       => 'script.png',
                       'rb'       => 'script.png',
                       'sh'       => 'script.png',
                       'c'        => 'script.png',
                       'cpp'      => 'script.png',
                       'h'        => 'script.png',
                       'sql'      => 'script.png',
                       'xml'      => 'script.png',
                       'xsd'      => 'script.png',
                       'cfg'      => 'script.png',
                       'htaccess' => 'script.png',
                       'htpasswd' => 'script.png',
                       'js'       => 'script.png',
                       'tpl'      => 'script.png',
                       'png'      => 'picture.png',
                       'gif'      => 'picture.png',
                       'jpg'      => 'picture.png',
                       'jpeg'     => 'picture.png',
                       'ico'      => 'picture.png',
                       'mp3'      => 'sound.png',
                       'ogg'      => 'sound.png',
                       'wav'      => 'sound.png',
                       'flac'     => 'sound.png',
                       'tar'      => 'compress.png',
                       'gz'       => 'compress.png',
                       'rar'      => 'compress.png',
                       'zip'      => 'compress.png',
                       'bz2'      => 'compress.png',
                       'crt'      => 'license.png',
                       'ssl'      => 'license.png',
                       'pub'      => 'license.png');

        return $icons;
    }
}
?>