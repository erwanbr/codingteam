<?php
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2010 CodingTeam (See AUTHORS and THANKS for details)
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
        $icons = array('html'     => 'mimetypes/text-html.png',
                       'xhtml'    => 'mimetypes/text-html.png',
                       'htm'      => 'mimetypes/text-html.png',
                       'php'      => 'mimetypes/text-html.png',
                       'php3'     => 'mimetypes/text-html.png',
                       'php4'     => 'mimetypes/text-html.png',
                       'php5'     => 'mimetypes/text-html.png',
                       'php6'     => 'mimetypes/text-html.png',
                       'py'       => 'mimetypes/text-x-script.png',
                       'pl'       => 'mimetypes/text-x-script.png',
                       'rb'       => 'mimetypes/text-x-script.png',
                       'sh'       => 'mimetypes/text-x-script.png',
                       'c'        => 'mimetypes/text-x-script.png',
                       'cpp'      => 'mimetypes/text-x-script.png',
                       'h'        => 'mimetypes/text-x-script.png',
                       'png'      => 'mimetypes/image-x-generic.png',
                       'gif'      => 'mimetypes/image-x-generic.png',
                       'jpg'      => 'mimetypes/image-x-generic.png',
                       'jpeg'     => 'mimetypes/image-x-generic.png',
                       'ico'      => 'mimetypes/image-x-generic.png',
                       'sql'      => 'mimetypes/text-x-generic-template.png',
                       'xml'      => 'mimetypes/text-x-generic-template.png',
                       'xsd'      => 'mimetypes/text-x-generic-template.png',
                       'cfg'      => 'mimetypes/text-x-generic-template.png',
                       'htaccess' => 'mimetypes/text-x-generic-template.png',
                       'htpasswd' => 'mimetypes/text-x-generic-template.png',
                       'js'       => 'mimetypes/text-x-generic-template.png',
                       'tpl'      => 'mimetypes/text-x-generic-template.png',
                       'mp3'      => 'mimetypes/audio-x-generic.png',
                       'ogg'      => 'mimetypes/audio-x-generic.png',
                       'wav'      => 'mimetypes/audio-x-generic.png',
                       'flac'     => 'mimetypes/audio-x-generic.png',
                       'tar'      => 'mimetypes/package-x-generic.png',
                       'gz'       => 'mimetypes/package-x-generic.png',
                       'rar'      => 'mimetypes/package-x-generic.png',
                       'zip'      => 'mimetypes/package-x-generic.png',
                       'bz2'      => 'mimetypes/package-x-generic.png',
                       'crt'      => 'mimetypes/application-certificate.png',
                       'ssl'      => 'mimetypes/application-certificate.png',
                       'pub'      => 'mimetypes/application-certificate.png');

        return $icons;
    }
}
?>