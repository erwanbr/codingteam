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
 * This file contains the Subversion wrapper for CodingTeam.
 */


// Require the CodeBrowser abstract class.
require(CT_BASEDIR.'/inc/modules/project/models/browser.php');


class Svnbrowser extends CodeBrowser {
    public $svn, $error;

    function __construct($arg)
    {
        $repository = $arg[0];
        $this->error = $arg[1];

        $this->svn = 'file://'.CT_BASEDIR.'/public/svn/'.$repository;

        if (!file_exists($this->svn))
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
    protected function cmdlaunch($cmd, $simplexml=TRUE)
    {
        $output = parent::cmdlaunch($cmd);

        if ($simplexml)
        {
            // Empty results: revision/path does not exists
            if (($output != "<?xml version=\"1.0\"?>\n<info>\n") &&
                ($output != "<?xml version=\"1.0\"?>\n<log>\n") &&
                ($output != "<?xml version=\"1.0\"?>\n<diff>\n<paths>\n"))
            {
                $xml = simplexml_load_string($output);
                return $xml;
            }
            else
                $this->error->displayError(i18n('There is nothing here:'.
                     ' the revision or path does not exists! Maybe you should'.
                     ' realize that you cannot travel accross the time.'), 0);
        }
        else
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
        $p = escapeshellarg($this->svn.$path);

        if ($rev)
            $xml = self::cmdlaunch('svn info --xml -r '.$rev.' '.$p.'@'.$rev);
        else
            $xml = self::cmdlaunch('svn info --xml '.$p);

        $attr = $xml->entry->attributes();
        $type = (string)$attr['kind'];
        $rev = (int)$attr['revision'];

        if (isset($xml->entry->commit->author))
        {
            $author = (string)$xml->entry->commit->author;
            $commit_author = $author;

            $log = self::getLog('/', $rev);
            // getLog() already escaped the message
            $msg = $log[0]['msg'];
            $commit_msg = nl2br($msg);

            $date = (string)$xml->entry->commit->date;
            $commit_date = convertDate($date, 'svn', 'datetime');

            $more = array('a' => $commit_author,
                          'm' => $commit_msg,
                          'd' => $commit_date);
        }
        else
            $more = array('a' => '-', 'm' => '-', 'd' => '');

        $infos = array('type'     => $type,
                       'revision' => $rev,
                       'more'     => $more);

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
        $p = escapeshellarg($this->svn.$path);

        if ($rev)
            $xml = self::cmdlaunch('svn log --xml -r '.$rev.' '.$p.'@'.$rev);
        else
            $xml = self::cmdlaunch('svn log --xml '.$p);

        $log = array();

        foreach ($xml as $item)
        {
            $attr = $item->attributes();
            $rev = (int)$attr['revision'];
            $author = (string)$item->author;
            $msg = htmlspecialchars((string)$item->msg);
            $date = convertDate((string)$item->date, 'svn', 'datetime');

            array_push($log, array('revision' => $rev,
                                   'author'   => $author,
                                   'msg'      => $msg,
                                   'date'     => $date));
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
        $p = escapeshellarg($this->svn.$path);

        if ($rev)
            $xml = self::cmdlaunch('svn ls --xml -r '.$rev.' '.$p.'@'.$rev);
        else
            $xml = self::cmdlaunch('svn ls --xml '.$p);

        $folders_sort = array();
        $files_sort = array();
        $content = array();
        foreach($xml->list->entry as $entry)
        {
            $attr = $entry->attributes();
            $kind = (string)$attr['kind'];

            $attr = $entry->commit->attributes();
            $revision = (int)$attr['revision'];

            $date = (string)$entry->commit->date;
            $name = (string)$entry->name;

            if ($kind == 'dir')
                array_push($folders_sort, $name);
            else
                array_push($files_sort, $name);

            $content[$name] = array('type'     => $kind,
                                    'name'     => $name,
                                    'size'     => (int)$entry->size,
                                    'revision' => $revision,
                                    'author'   => (string)$entry->commit->author,
                                    'date'     => $date);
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
        $p = escapeshellarg($this->svn.$path);

        if ($rev)
            $cmd = 'svn pg svn:mime-type -r '.$rev.' '.$p.'@'.$rev;
        else
            $cmd = 'svn pg svn:mime-type '.$p;

        // Since Subversion 1.9 a missing property is an error: keep it out
        // of the server log
        $cmd .= ' 2>/dev/null';

        $output = self::cmdlaunch($cmd, FALSE);

        if ($output == "application/octet-stream\n")
            return TRUE;
        else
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
        $p = escapeshellarg($this->svn.$path);

        if ($rev)
            $cmd = 'svn cat -r '.$rev.' '.$p.'@'.$rev;
        else
            $cmd = 'svn cat '.$p;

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
        $p = escapeshellarg($this->svn.$path);

        $cmd = 'svn diff -r '.$prev_rev.':'.$next_rev.' '.$p.'@'.$prev_rev.
               ' --summarize --xml';
        $sum = self::cmdlaunch($cmd);

        return $sum->paths->path;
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
        $p = escapeshellarg($this->svn.$path);

        $cmd = 'svn diff -r '.$prev_rev.':'.$next_rev.' '.$p.'@'.$prev_rev;

        $output = self::cmdlaunch($cmd, FALSE);
        return $output;
    }


    /**
     * Get branches
     *
     * See CodeBrowser::getBranches(). With the usual layout, the branches
     * are /trunk and the folders of /branches, the tags those of /tags.
     */
    public function getBranches()
    {
        $list = array('branches' => array(), 'tags' => array(), 'default' => FALSE);

        $dirs = function ($dir) {
            $names = array();
            $out = self::cmdlaunchRaw('svn ls '.escapeshellarg($this->svn.'/'.$dir).' 2>/dev/null');
            foreach (explode("\n", $out) as $entry)
                if (substr($entry, -1) == '/' && $entry !== '/')
                    $names[] = substr($entry, 0, -1);
            return $names;
        };

        $root = $dirs('');
        if (!in_array('branches', $root) && !in_array('tags', $root))
            return $list;

        if (in_array('trunk', $root))
        {
            $list['branches']['trunk'] = '/trunk';
            $list['default'] = 'trunk';
        }

        foreach (array('branches', 'tags') as $kind)
            if (in_array($kind, $root))
                foreach ($dirs($kind) as $name)
                    $list[$kind][$name] = '/'.$kind.'/'.$name;

        return $list;
    }


    /**
     * Get README
     *
     * See CodeBrowser::getReadme(). A Subversion repository often keeps its
     * files in /trunk: look there when there is no README at the root.
     */
    public function getReadme()
    {
        foreach (array('', 'trunk/') as $dir)
        {
            $names = array();
            $out = self::cmdlaunchRaw('svn ls '.escapeshellarg($this->svn.'/'.$dir).' 2>/dev/null');
            foreach (explode("\n", $out) as $entry)
                if ($entry !== '' && substr($entry, -1) != '/')
                    $names[] = $entry;

            $name = self::pickReadme($names);
            if ($name === FALSE)
                continue;

            $content = $this->readLimited('svn cat '.escapeshellarg($this->svn.'/'.$dir.$name));
            if ($content === FALSE)
                return FALSE;

            return array('name' => $name, 'path' => $dir.$name, 'content' => $content);
        }

        return FALSE;
    }
}
?>
