<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2011 Erwan Briand <erwan@codingteam.net>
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
 * This file contains the Git wrapper for CodingTeam.
 */


// Require the CodeBrowser abstract class.
require(CT_BASEDIR.'/inc/modules/project/models/browser.php');
require(CT_BASEDIR.'/inc/libs/EasyGit.php');


class Gitbrowser extends CodeBrowser {
    public $git, $error;

    function __construct($arg)
    {
        $repository = $arg[0];
        $this->error = $arg[1];

        $this->git = new EasyGit(CT_BASEDIR.'/public/git/'.$repository);
    }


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
    protected function cmdlaunch($cmd, $simplexml=TRUE)
    {
        // Hu?
        return FALSE;
    }


    /**
     * Get infos
     *
     * Retrieve informations about a given path.
     * @param $path
     *   The path inside the repository.
     * @param $rev (optional)
     *   The revision.
     * @return
     *   A SimpleXML result of the command.
     */
    public function getInfos($path, $rev=FALSE)
    {
        if ($path == '/')
        {
            $root = $this->git->getRootObject();
            $parentDir = $root->getTreeHash();
            $info = array('type'     => 'dir',
                          'revision' => $root->getHash(),
                          'more'     => array(
                            'a' => $root->getAuthor(),
                            'm' => $root->getComment(),
                            'd' => date('Y-m-d H:i:s', $root->getTimestamp())
                          ));

            return $info;
        }
        else
        {
            $dirs = explode('/', $path);
            $item = array_pop($dirs);
            $dirs = implode('/', $dirs);
            $parentDir = $this->git->getDirectoryHash($dirs, $rev);
           
            $dir = $this->git->getTree($parentDir);

            if ($dir)
            {
                $entry = $dir->getEntry($item);

                $info = array('type'     => $entry['type'],
                              'revision' => $rev,
                              'more'     => array('a' => '---',
                                                  'm' => '---',
                                                  'd' => '---'));
                return $info;
            }     
        }

        return FALSE;
    }


    /**
     * Get log
     *
     * Retrieve the log of a given path.
     * @param $path
     *   The path inside the repository.
     * @param $rev (optional)
     *   The revision.
     * @return
     *   A SimpleXML result of the command.
     */
    public function getLog($path, $rev=FALSE)
    {
        $log = array();
        $hash = $rev ? $rev : $this->git->getRootObject()->getHash();         

        $object = $this->git->getCommit($hash);
        while($object != null)
        {
            $log[] = array('revision' => $object->getHash(),
                           'author'   => $object->getAuthor(),
                           'msg'      => $object->getComment(),
                           'date'     => date('Y-m-d H:i:s', $object->getTimestamp()));
            $object = $object->getParent();
        }

        return $log;
    }


    /**
     * List directory
     *
     * Retrieve the content of a directory.
     * @param $path
     *   The path inside the repository.
     * @param $rev (optional)
     *   The revision.
     * @return
     *   An array.
     */
    public function listDirectory($path, $rev=FALSE)
    {
        $dir = $this->git->getDirectoryHash($path, $rev);
        $content = array();

        if ($dir)
        {
            $object = $this->git->getTree($dir);
            $files = $object->getFiles();
            $dirs  = $object->getDirectories();

            foreach($dirs as $dir)
            {
                $content[$dir['name']] = array('type'     => 'dir',
                                               'name'     => $dir['name'],
                                               'size'     => 0,
                                               'revision' => $rev,
                                               'author'   => '---',
                                               'date'     => '---');
            }
            foreach($files as $file)
            {
                $content[$file['name']] = array('type'     => 'file',
                                                'name'     => $file['name'],
                                                'size'     => $file['size'],
                                                'revision' => $rev,
                                                'author'   => '---',
                                                'date'     => '---');
            }

        }

        return $content;
    }


    /**
     * Is binary?
     *
     * Return TRUE if the file is binary.
     * @param $path
     *   The path inside the repository.
     * @param $rev (optional)
     *   The revision.
     * @return
     *   A string.
     */
    public function isBinary($path, $rev=FALSE)
    {
        // Hu?
        return FALSE;
    }


    /**
     * Get a file
     *
     * Retrieve the content of a file.
     * @param $path
     *   The path inside the repository.
     * @param $rev (optional)
     *   The revision.
     * @return
     *   A string.
     */
    public function getFile($path, $rev=FALSE)
    {
        $file = $this->git->getFileHash($path, $rev);
        if ($file)
        {
            $blob = $this->git->getBlob($file);
            return $blob->getContent();
        }

        return FALSE;
    }


    /**
     * Get differences summary
     *
     * Retrieve a summary of differences between two revisions of a path.
     * @param $path
     *   The path inside the repository.
     * @param $prev_rev
     *   The previous revision.
     * @param $next_rev
     *   The newer revision.
     * @return
     *   The XML summary.
     */
    public function getDifferencesSummary($path, $prev_rev, $next_rev)
    {
        return FALSE; // Not yet implemented…
    }


    /**
     * Get differences
     *
     * Retrieve differences between two revisions of a path.
     * @param $path
     *   The path inside the repository.
     * @param $prev_rev
     *   The previous revision.
     * @param $next_rev
     *   The newer revision.
     * @return
     *   The diff.
     */
    public function getDifferences($path, $prev_rev, $next_rev)
    {
        return FALSE; // Not yet implemented…
    }


    /**
     * Get differences raw
     *
     * Get the diff.
     * @param $path
     *   The path inside the repository.
     * @param $prev_rev
     *   The previous revision.
     * @param $next_rev
     *   The newer revision.
     * @return
     *   The diff (raw text).
     */
    public function getRawDiff($path, $prev_rev, $next_rev)
    {
        return FALSE; // Not yet implemented…
    }
}
?>