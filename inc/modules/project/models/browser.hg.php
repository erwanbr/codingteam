<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2010 Erwan Briand <erwan@codingteam.net>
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
 * This file contains the Mercurial wrapper for CodingTeam.
 */


// Require the CodeBrowser abstract class.
require(CT_BASEDIR.'/inc/modules/project/models/browser.php');


class Hgbrowser extends CodeBrowser {
    public $hg, $error;

    function __construct($arg)
    {
        $repository = $arg[0];
        $this->error = $arg[1];

        $this->hg = CT_BASEDIR.'/public/hg/'.$repository;
        $this->manifest = FALSE;

        if (!file_exists($this->hg))
            exit('Error.');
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
    protected function cmdlaunch($cmd)
    {
        $output = parent::cmdlaunch($cmd);

        return $output;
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
        $path = str_replace(' ', '\ ', $path);
        $path = mb_substr($path, 1);

        if (is_numeric($rev))
            $cmd = 'hg --cwd '.$this->hg.' getinfo -r '.$rev.' '.$path;
        else
            $cmd = 'hg --cwd '.$this->hg.' getinfo -r tip '.$path;

        $output = json_decode(self::cmdlaunch($cmd));

        $kind = $output->{'type'};
        $revision = $output->{'revision'};
        $author = $output->{'author'};
        $message = nl2br(htmlspecialchars($output->{'message'}));
        $date = $output->{'date'};

        $infos = array('type'     => (($kind == 'directory') ? 'dir' : 'file'),
                       'revision' => $revision,
                       'more'     => array('a' => $author,
                                           'm' => $message,
                                           'd' => $date));

        return $infos;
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
        $path = str_replace(' ', '\ ', $path);

        $path = mb_substr($path, 1);
        $template = '--template \'{rev}\n{author}\n{date|isodate}\n{desc}'.
                    '\n.\n\'';

        if (is_numeric($rev))
            $out = self::cmdlaunch('hg --cwd '.$this->hg.' log -r '.$rev.' '.
                                                          $path.' '.$template);
        else
            $out = self::cmdlaunch('hg --cwd '.$this->hg.' log '.$path.' '.
                                                                    $template);

        $log = array();
        $gexp = explode("\n.\n", $out, -1);

        foreach ($gexp as $commit)
        {
            $exp = explode("\n", $commit, 4);

            $commit_author = (string)$exp[1];
            $commit_msg = htmlspecialchars((string)$exp[3]);
            $commit_date = convertDate((string)$exp[2], 'svn', 'datetime');

            $infos = array('revision' => (int)$exp[0],
                           'author'   => $commit_author,
                           'msg'      => $commit_msg,
                           'date'     => $commit_date);

            array_push($log, $infos);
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
        $path = str_replace(' ', '\ ', $path);
        $path = mb_substr($path, 1);

        if (is_numeric($rev))
            $cmd = 'hg --cwd '.$this->hg.' listdir -r '.$rev.' '.$path;
        else
            $cmd = 'hg --cwd '.$this->hg.' listdir -r tip '.$path;

        $output = json_decode(self::cmdlaunch($cmd));

        $folders_sort = array();
        $files_sort = array();
        $content = array();

        $files = $output->{'files'};
        foreach ($files as $file)
        {
            $name = $file->{'filename'};
            $size = $file->{'size'};
            $revision = $file->{'revision'};
            $author = $file->{'author'};
            $date = $file->{'date'};

            $content[$name] = array('type'     => 'file',
                                    'name'     => $name,
                                    'size'     => $size,
                                    'revision' => $revision,
                                    'author'   => $author,
                                    'date'     => $date);

            array_push($files_sort, $name);
        }

        $dirs = $output->{'directories'};
        foreach ($dirs as $pathname => $dir)
        {
            $size = $dir->{'size'};
            $revision = $dir->{'revision'};
            $author = $dir->{'author'};
            $date = $dir->{'date'};

            $content[$pathname] = array('type'     => 'dir',
                                        'name'     => $pathname,
                                        'size'     => $size,
                                        'revision' => $revision,
                                        'author'   => $author,
                                        'date'     => $date);

            array_push($folders_sort, $pathname);
        }

        natcasesort($folders_sort);
        natcasesort($files_sort);

        $return = array();

        foreach ($folders_sort as $item)
            $return[$item] = $content[$item];

        foreach ($files_sort as $item)
            $return[$item] = $content[$item];

        return $return;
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
        $path = str_replace(' ', '\ ', $path);

        $path = mb_substr($path, 1);

        if (is_numeric($rev))
            $cmd = 'hg --cwd '.$this->hg.' cat -r '.$rev.' '.$path;
        else
            $cmd = 'hg --cwd '.$this->hg.' cat -r tip '.$path;

        return self::cmdlaunch($cmd, FALSE);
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
        $path = str_replace(' ', '\ ', $path);

        $path = mb_substr($path, 1);
        $modified = array();

        $cmd = 'hg --cwd '.$this->hg.' diff -r '.$prev_rev.':'.$next_rev.
               ' '.$path.' --stat | head -n 1 | cut -f1 -d \'|\'';
        $output = self::cmdlaunch($cmd, FALSE);

        $exp = explode("\n", $output, -1);

        foreach ($exp as $item)
            array_push($modified, '/'.mb_substr($item, 1, -1));

        return $modified;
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
        $output = self::getRawDiff($path, $prev_rev, $next_rev);

        $return = array();
        $diff = explode("\n", $output);
        $part = 0;

        foreach($diff as $line)
        {
            switch (mb_substr($line, 0, 3))
            {
                case '@@ ':
                    $part ++;
                    list($return[$part]['start-'],
                         $return[$part]['nb-'],
                         $return[$part]['start+'],
                         $return[$part]['nb+'],
                        ) = sscanf($line, "@@ -%d,%d +%d,%d @@");

                        if (!is_int($return[$part]['start+']))
                            $return[$part]['start+'] = 1;
                    break;

                default:
                    $return[$part]['code'][] = $line;
            }
        }

        array_shift($return);
        return $return;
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
        $path = str_replace(' ', '\ ', $path);
        $path = mb_substr($path, 1);

        $cmd = 'hg diff --cwd '.$this->hg.' -r '.$prev_rev.':'.$next_rev.
                                                               ' '.$path;

        $output = self::cmdlaunch($cmd, FALSE);
        return $output;
    }
}
?>