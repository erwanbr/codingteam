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


    /** Names of a README, by order of preference (case is ignored) */
    const README_NAMES = array('readme.md', 'readme.markdown', 'readme',
                               'readme.txt');

    /** Largest README shown on the project page, in bytes */
    const README_MAX_SIZE = 262144;


    /**
     * Pick README
     *
     * Choose the README among the names of a directory.
     * @param $names
     *   The names of the files of the directory.
     * @return
     *   The name of the README as it is written in the repository, or FALSE.
     */
    protected static function pickReadme($names)
    {
        $found = array();
        foreach ($names as $name)
        {
            $name = trim($name);
            $key = array_search(strtolower($name), self::README_NAMES, TRUE);
            if ($name !== '' && $key !== FALSE && !isset($found[$key]))
                $found[$key] = $name;
        }

        if (count($found) == 0)
            return FALSE;

        ksort($found);
        return reset($found);
    }


    /**
     * Read limited
     *
     * Run a command that prints a file, but read at most one byte more than
     * README_MAX_SIZE.
     * @param $cmd
     *   The command line.
     * @return
     *   The content, or FALSE if it is empty or too large.
     */
    protected function readLimited($cmd)
    {
        $content = self::cmdlaunchRaw($cmd.' 2>/dev/null | head -c '.
                                      (self::README_MAX_SIZE + 1));

        if ($content === '' || strlen($content) > self::README_MAX_SIZE)
            return FALSE;

        return $content;
    }


    /**
     * Launch a command (raw output)
     *
     * @param $cmd
     *   The command line.
     * @return
     *   The output of the command.
     */
    protected static function cmdlaunchRaw($cmd)
    {
        ob_start();
        passthru($cmd);
        return ob_get_clean();
    }


    /**
     * Get README
     *
     * Find the README at the root of the repository (for Subversion, at
     * the root or in /trunk) and read it.
     * @return
     *   FALSE, or an array: 'name' (the file name), 'path' (its path in the
     *   code browser, from the root, without a leading slash) and
     *   'content'.
     */
    abstract public function getReadme();


    /**
     * Get branches
     *
     * @return
     *   An array: 'branches' and 'tags' (each name => what to browse: a
     *   Git reference, a Mercurial revision or a Subversion path) and
     *   'default' (the name of the branch shown by default, or FALSE).
     */
    public function getBranches()
    {
        return array('branches' => array(), 'tags' => array(), 'default' => FALSE);
    }
}
?>