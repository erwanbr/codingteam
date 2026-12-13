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
    /** The tree of an empty repository: the parent of the first commit */
    const EMPTY_TREE = '4b825dc642cb6eb9a060e54bf8d69288fbee4904';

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

        $out = self::cmdlaunch('GIT_DIR='.escapeshellarg($this->git).' git -c core.quotePath=false ls-tree '.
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
        $tree = self::isRevision($rev) ? $rev : 'HEAD';
        $file = trim(mb_substr($path, 1), '/');

        $cmd = 'GIT_DIR='.escapeshellarg($this->git).' git log -n 1 '.
               '--format=%h%n%an%x20%x3c%ae%x3e%n%ai%n%B '.escapeshellarg($tree).
               (($file !== '') ? ' -- '.escapeshellarg($file) : '').' 2>/dev/null';
        $lines = explode("\n", rtrim(self::cmdlaunch($cmd), "\n"));

        if (count($lines) < 3)
            return array('type'     => ($file === '') ? 'dir' : self::getObjectType($path, $rev),
                         'revision' => self::isRevision($rev) ? $rev : '',
                         'more'     => array('a' => '-', 'm' => '-', 'd' => ''));

        $commit = array_shift($lines);
        $author = array_shift($lines);
        $datetime = convertDate(array_shift($lines), 'git', 'datetime');

        return array('type'     => ($file === '') ? 'dir' : self::getObjectType($path, $rev),
                     'revision' => $commit,
                     'more'     => array('a' => $author,
                                         'm' => nl2br(htmlspecialchars(trim(implode("\n", $lines)))),
                                         'd' => $datetime));
    }


    /**
     * Get parent
     *
     * @param $rev
     *   A commit.
     * @return
     *   The (short) hash of its first parent, or the hash of the empty tree
     *   for the first commit.
     */
    public function getParent($rev)
    {
        if (!self::isRevision($rev))
            return FALSE;

        $out = trim(self::cmdlaunch('GIT_DIR='.escapeshellarg($this->git).
                                    ' git rev-parse --short '.escapeshellarg($rev.'^').' 2>/dev/null'));

        return self::isRevision($out) ? $out : self::EMPTY_TREE;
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
        $tree = self::isRevision($rev) ? $rev : 'HEAD';

        // Fields separated by 0x1F, commits by 0x1E: messages may hold
        // anything, blank lines included
        $cmd = 'GIT_DIR='.escapeshellarg($this->git).' git log '.
               '--format=%h%x1f%at%x1f%aN%x20%x3c%aE%x3e%x1f%B%x1e '.
               escapeshellarg($tree).self::shellPath($path).' 2>/dev/null';
        $output = self::cmdlaunch($cmd);

        $log_object = array();
        foreach (explode("\x1e", $output) as $item)
        {
            $data = explode("\x1f", ltrim($item, "\n"), 4);
            if (count($data) < 4)
                continue;

            array_push($log_object, array('revision' => $data[0],
                                          'author'   => $data[2],
                                          'msg'      => htmlspecialchars(trim($data[3])),
                                          'date'     => date('Y-m-d H:i:s', (int)$data[1])));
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
        $tree = self::isRevision($rev) ? $rev : 'HEAD';
        $file = trim(mb_substr($path, 1), '/');

        if ($file === '')
            return '';

        // "<tree>:<path>" starts with a hash or HEAD: it cannot be an option
        $cmd = 'GIT_DIR='.escapeshellarg($this->git).' git cat-file blob '.
               escapeshellarg($tree.':'.$file).' 2>/dev/null';

        return self::cmdlaunch($cmd);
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
        $sum = array('added' => array(), 'deleted' => array(), 'modified' => array());

        if (!self::isRevision($prev_rev) || !self::isRevision($next_rev))
            return $sum;

        $cmd = 'GIT_DIR='.escapeshellarg($this->git).' git -c core.quotePath=false diff --name-status --no-renames '.
               escapeshellarg($prev_rev).' '.escapeshellarg($next_rev).self::shellPath($path).
               ' 2>/dev/null';

        foreach (explode("\n", self::cmdlaunch($cmd)) as $line)
        {
            $data = explode("\t", $line, 2);
            if (count($data) < 2)
                continue;

            if ($data[0] == 'A')
                $sum['added'][] = '/'.$data[1];
            elseif ($data[0] == 'D')
                $sum['deleted'][] = '/'.$data[1];
            else
                $sum['modified'][] = '/'.$data[1];
        }

        return $sum;
    }


    /**
     * Shell path
     *
     * @param $path
     *   A path of the code browser, starting with a slash.
     * @return
     *   An empty string for the root, or " -- 'path'".
     */
    private static function shellPath($path)
    {
        $path = trim(mb_substr($path, 1), '/');
        return ($path === '') ? '' : ' -- '.escapeshellarg($path);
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

        $cmd = 'GIT_DIR='.escapeshellarg($this->git).' git -c core.quotePath=false diff -p --no-renames '.escapeshellarg($prev_rev).' '.
               escapeshellarg($next_rev).self::shellPath($path).' 2>/dev/null';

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
        return is_string($rev) &&
               (preg_match('/^[0-9a-f]{4,64}$/D', $rev) === 1 || self::isRef($rev));
    }


    /**
     * Is a reference
     *
     * @return
     *   TRUE if it is a full branch or tag name (refs/heads/x, refs/tags/x).
     */
    public static function isRef($ref)
    {
        return is_string($ref) &&
               preg_match('#^refs/(heads|tags)/[A-Za-z0-9._+/-]+$#D', $ref) === 1 &&
               strpos($ref, '..') === FALSE && strpos($ref, '//') === FALSE &&
               substr($ref, -1) != '/' && substr($ref, -5) != '.lock';
    }


    /**
     * Resolve a name
     *
     * @param $name
     *   A branch or tag name, as the user gives it.
     * @return
     *   Its full reference (a branch first), or FALSE if there is none.
     */
    public function resolveRef($name)
    {
        foreach (array('refs/heads/', 'refs/tags/') as $prefix)
        {
            $ref = $prefix.$name;
            if (!self::isRef($ref))
                return FALSE;

            $out = trim(self::cmdlaunch('GIT_DIR='.escapeshellarg($this->git).
                                        ' git show-ref --verify '.escapeshellarg($ref).' 2>/dev/null'));
            if ($out !== '')
                return $ref;
        }

        return FALSE;
    }


    /**
     * Get branches
     *
     * See CodeBrowser::getBranches().
     */
    public function getBranches()
    {
        $list = array('branches' => array(), 'tags' => array(), 'default' => FALSE);

        $out = self::cmdlaunch('GIT_DIR='.escapeshellarg($this->git).
                               ' git for-each-ref '.escapeshellarg('--format=%(refname)').' refs/heads refs/tags 2>/dev/null');
        foreach (explode("\n", $out) as $ref)
        {
            if (!self::isRef($ref))
                continue;

            if (strpos($ref, 'refs/heads/') === 0)
                $list['branches'][substr($ref, 11)] = $ref;
            else
                $list['tags'][substr($ref, 10)] = $ref;
        }

        $head = trim(self::cmdlaunch('GIT_DIR='.escapeshellarg($this->git).
                                     ' git symbolic-ref --short HEAD 2>/dev/null'));
        if (isset($list['branches'][$head]))
            $list['default'] = $head;

        return $list;
    }


    private function getObjectType($path, $rev=FALSE)
    {
        $tree = self::isRevision($rev) ? $rev : 'HEAD';
        $file = trim(mb_substr($path, 1), '/');

        if ($file === '')
            return 'dir';

        $type = trim(self::cmdlaunch('GIT_DIR='.escapeshellarg($this->git).' git cat-file -t '.
                                     escapeshellarg($tree.':'.$file).' 2>/dev/null'));

        if ($type == 'tree')
            return 'dir';
        if ($type == 'blob')
            return 'file';

        return '';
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
