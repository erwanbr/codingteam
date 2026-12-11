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
 * This file contains the Git wrapper for CodingTeam.
 */


// Require the CodeBrowser abstract class.
require(CT_BASEDIR.'/inc/modules/project/models/browser.php');


class Gitbrowser extends CodeBrowser {
    public $git, $error, $manifest;

    function __construct($arg)
    {
        $repository = $arg[0];
        $this->error = $arg[1];
        $this->manifest = NULL;

        $this->git = CT_BASEDIR.'/public/git/'.$repository;

        if (!file_exists($this->git))
            exit('Error.');
    }


    /**
     * Launch a command
     *
     * Launch any commands to use svn console client.
     * @param $cmd
     *   The command line.
     * @return
     *   A SimpleXML or the raw output of the command.
     */
    protected function cmdlaunch($cmd)
    {
        $output = parent::cmdlaunch($cmd);

        return $output;
    }


    /*
     * Get manifest
     *
     * Get the list of version controlled files in the tree.
     * @param $tree (optional)
     *   The tree.
     * @return
     *   An array.
     */
     private function getManifest($tree=FALSE)
     {
        if (!$tree || !self::isRevision($tree))
            $tree = 'HEAD';

        if (is_array($this->manifest))
            return $this->manifest;

        $out = self::cmdlaunch('GIT_DIR='.escapeshellarg($this->git).' git ls-tree '.
                               '-rl --full-tree '.escapeshellarg($tree));

        $exp = explode("\n", $out, -1);
        $content = array('/' => array());

        foreach ($exp as $item)
        {
            $data = preg_split('/ |\t/', $item, 5, PREG_SPLIT_NO_EMPTY);

            if (!strstr($data[4], '/'))
                $content['/'][$data[2]] = $data[4];
            else
            {
                $nexp = explode('/', $data[4].'/', -1);
 
                for ($i=0; $i<count($nexp); $i++)
                {
                    $nitem = $nexp[$i];

                    if ($i == 0)
                    {
                        $content['/'][$nitem] = array();
                        $base =& $content['/'][$nitem];
                    }
                    else
                    {
                        if (($i + 1) == count($nexp))
                            $base[$data[2]] = $nitem;
                        else
                        {
                            $base[$nitem] = array();
                            $base =& $base[$nitem];
                        }
                    }
                }
            }
        }

        $this->manifest = $content;
        return $content;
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
            return array('type'     => 'dir',
                         'revision' => $rev,
                          'more'     => array(
                            'a' => '-',
                            'm' => '-',
                            'd' => '-'));

        $cmd = 'GIT_DIR='.escapeshellarg($this->git).' git log -n 1 -- '.escapeshellarg(mb_substr($path, 1));

        $output = self::cmdlaunch($cmd);

        $lines = explode("\n", $output);

        $commit = str_replace('commit ', '', $lines[0]);
        $author = str_replace('Author: ', '', $lines[1]);
        $datetime = convertDate(str_replace('Date:   ', '', $lines[2]), 'git', 'datetime');

        array_pop($lines);
        for($i=0; $i<4; $i++)
            array_shift($lines);

        $log = '';
        foreach ($lines as $line)
            $log .= mb_substr($line, 4)."\n";

        $log_object = array('type'     => self::getObjectType($path),
                            'revision' => mb_substr($commit, 0, 7),
                            'more'     => array(
                              'a' => $author,
                              'm' => $log,
                              'd' => $datetime));

        return $log_object;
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
        $path = mb_substr($path, 1);
        $path = ((empty($path)) ? '' : '-- '.escapeshellarg($path));

        $cmd = 'GIT_DIR='.escapeshellarg($this->git).' git log --format="%n%h %at %aN <%aE>%n%B" '.$path;
        $output = self::cmdlaunch($cmd);

        $blocks = explode("\n\n", $output);
        $log_object = array();

        foreach ($blocks as $item)
        {
            $lines = explode("\n", $item);
            array_shift($lines);

            if (count($lines) == 0)
                break;

            $commit = mb_substr($lines[0], 0, 7);

            $str = str_split(mb_substr($lines[0], 8));
            $datetime = '';
            $pos = 8;

            foreach ($str as $char)
                if (is_numeric($char))
                {
                    $datetime .= $char;
                    $pos ++;
                }
            $datetime = date("Y-m-d H:i:s", $datetime);

            $author = mb_substr($lines[0], ($pos + 1));

            array_shift($lines);

            $log = '';
            foreach ($lines as $line)
                $log .= $line."\n";

            array_push($log_object, array('revision' => $commit,
                                          'author'   => $author,
                                          'msg'      => mb_substr($log, 0, -1),
                                          'date'     => $datetime));
        }

        return $log_object;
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
        $folders_sort = array();
        $files_sort = array();
        $content = array();

        $manifest = self::getManifest($rev);

        $exp = explode('/', $path);
        array_shift($exp);
        $base =& $manifest['/'];
 
        if ($path != '/')
            for ($i=0; $i<count($exp); $i++)
            {
                $item = $exp[$i];
 
                if ($i == 0)
                    $base =& $manifest['/'][$item];
                else
                    $base =& $base[$item];
            }

        foreach ($base as $key => $value)
        {
            if (!is_array($value))
            {
                $kind = 'file';
                $item = $value;
            }
            else
            {
                $kind = 'dir';
                $item = $key;
            }
 
            if ($path == '/')
                $path = '';

            $infos = self::getInfos($path.'/'.$item, $rev);
 
            $revision = $infos['revision'];
            $name = $item;
 
            if ($infos['more'])
                $date = $infos['more']['d'];
            else
                $date = '';
 
            if ($kind == 'dir')
                array_push($folders_sort, $name);
            else
                array_push($files_sort, $name);

            $content[$name] = array('type'     => $kind,
                                    'name'     => $name,
                                    'size'     => 0,
                                    'revision' => mb_substr($revision, 0, 10),
                                    'author'   => $infos['more']['a'],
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
        $exp = explode('/', mb_substr($path, 1));
        $latest = end($exp);

        $t = $this->manifest['/'];

        if (count($exp) == 1)
        {
            foreach ($t as $key => $value)
                if ($value == $exp[0])
                    $path = $key;
        }
        else
        {
            foreach ($exp as $pname)
                if ($pname != $latest)
                    $t = $t[$pname];

            $key = array_keys($t);
            $path = $key[0];
        }

        // $path must now be a blob hash taken from the manifest: never give
        // a path coming from the URL to the shell.
        if (!self::isRevision($path))
            return '';

        $cmd = 'GIT_DIR='.escapeshellarg($this->git).' git show '.escapeshellarg($path);
        $output = self::cmdlaunch($cmd);

        return $output;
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
        if (!self::isRevision($prev_rev) || !self::isRevision($next_rev))
            return array();

        $cmd = 'GIT_DIR='.escapeshellarg($this->git).' git diff --summary '.escapeshellarg($prev_rev).' '.escapeshellarg($next_rev);
        $output = self::cmdlaunch($cmd, FALSE);

        $lines = explode("\n", $output);
        $modified = array();

        foreach ($lines as $line)
        {
            $data = explode(' ', $line);
            array_shift($data);
            if (count($data) > 0)
                array_push($modified, '/'.$data[3]);
        }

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
        if (!self::isRevision($prev_rev) || !self::isRevision($next_rev))
            return '';

        $cmd = 'GIT_DIR='.escapeshellarg($this->git).' git diff -p '.escapeshellarg($prev_rev).' '.escapeshellarg($next_rev);

        $output = self::cmdlaunch($cmd, FALSE);
        return $output;

    }


    /**
     * Is revision
     *
     * Check that a string is a commit, tree or blob hash (abbreviated or not).
     * Only such strings may be given to git as a revision.
     * @param $rev
     *   The string to check.
     * @return
     *   TRUE if it is a hash.
     */
    public static function isRevision($rev)
    {
        return is_string($rev) && preg_match('/^[0-9a-f]{4,64}$/D', $rev) === 1;
    }


    private function getObjectType($path)
    {
        $kind = 'file';

        $manifest = self::getManifest();
        $exp = explode('/', mb_substr($path, 1));
        $latest = end($exp);

        if ($path == '')
        {

        }
        elseif (count($exp) <= 1)
        {
            foreach ($manifest['/'] as $key => $value)
                if ($key == mb_substr($path, 1) && is_array($value))
                    $kind = 'dir';
        }
        else
        {
            $t = $manifest['/'];

            foreach ($exp as $pname)
                if (isset($t[$pname]))
                    $t = $t[$pname];

            $lastname = array_values($t);

            if (is_array($t))
                $kind = 'dir';
            if ($lastname[0] == $latest)
                $kind = 'file';
        }

        return $kind;
    }


    /**
     * Get README
     *
     * See CodeBrowser::getReadme().
     */
    public function getReadme()
    {
        $git = 'GIT_DIR='.escapeshellarg($this->git).' git ';

        $names = explode("\n", self::cmdlaunchRaw($git.'ls-tree --name-only HEAD 2>/dev/null'));
        $name = self::pickReadme($names);
        if ($name === FALSE)
            return FALSE;

        $object = escapeshellarg('HEAD:'.$name);
        if (trim(self::cmdlaunchRaw($git.'cat-file -t '.$object.' 2>/dev/null')) !== 'blob')
            return FALSE;

        $content = $this->readLimited($git.'cat-file blob '.$object);
        if ($content === FALSE)
            return FALSE;

        return array('name' => $name, 'path' => $name, 'content' => $content);
    }
}
?>
