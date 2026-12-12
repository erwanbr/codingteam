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
 * This file contains the Mercurial wrapper for CodingTeam.
 */


// Require the CodeBrowser abstract class.
require(CT_BASEDIR.'/inc/modules/project/models/browser.php');


class Hgbrowser extends CodeBrowser {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $manifest;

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
     * Launch any commands to use mercurial console client.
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


    /**
     * Shell path
     *
     * Turn a path of the code browser (it comes from the URL) into a safe
     * argument for the hg command line.
     * @param $path
     *   The path, starting with a slash.
     * @return
     *   An empty string for the root, or " -- 'path'".
     */
    private static function shellPath($path)
    {
        $path = mb_substr($path, 1);

        if ($path === '')
            return '';

        return ' -- '.escapeshellarg($path);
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
        $path = self::shellPath($path);

        if (is_numeric($rev))
            $cmd = 'hg --cwd '.escapeshellarg($this->hg).' getinfo -r '.(int)$rev.$path;
        else
            $cmd = 'hg --cwd '.escapeshellarg($this->hg).' getinfo -r tip '.$path;

        $output = json_decode(self::cmdlaunch($cmd));

        if (!is_object($output))
            return array('type' => 'dir', 'revision' => 0, 'more' => array('a' => '-', 'm' => '-', 'd' => ''));

        $kind = $output->{'type'};
        $revision = $output->{'revision'};
        $author = $output->{'author'};
        $message = nl2br(htmlspecialchars($output->{'message'}));
        $date = $output->{'date'};

        $infos = array('type'     => $kind,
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
        $path = self::shellPath($path);
        $template = '--template \'{rev}\n{author}\n{date|isodate}\n{desc}'.
                    '\n.\n\'';

        if (is_numeric($rev))
            $out = self::cmdlaunch('hg --cwd '.escapeshellarg($this->hg).' log -r '.(int)$rev.
                                   ' '.$template.$path);
        else
            $out = self::cmdlaunch('hg --cwd '.escapeshellarg($this->hg).' log '.
                                   $template.$path);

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
        $path = self::shellPath($path);

        if (is_numeric($rev))
            $cmd = 'hg --cwd '.escapeshellarg($this->hg).' listdir -r '.(int)$rev.$path;
        else
            $cmd = 'hg --cwd '.escapeshellarg($this->hg).' listdir -r tip '.$path;

        $output = json_decode(self::cmdlaunch($cmd));

        $folders_sort = array();
        $files_sort = array();
        $content = array();

        if (!is_object($output))
            return array();

        $files = $output->{'files'};
        foreach ($files as $file)
        {
            $type = $file->{'type'};
            $name = $file->{'name'};
            $revision = $file->{'revision'};
            $author = $file->{'author'};
            $date = $file->{'date'};

            if ($type == 'file')
                $size = $file->{'size'};
            else
                $size = 0;

            $content[$name] = array('type'     => $type,
                                    'name'     => $name,
                                    'size'     => $size,
                                    'revision' => $revision,
                                    'author'   => $author,
                                    'date'     => $date);

            if ($type == 'file')
                array_push($files_sort, $name);
            else
                array_push($folders_sort, $name);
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
        $path = self::shellPath($path);

        if (is_numeric($rev))
            $cmd = 'hg --cwd '.escapeshellarg($this->hg).' cat -r '.(int)$rev.$path;
        else
            $cmd = 'hg --cwd '.escapeshellarg($this->hg).' cat -r tip '.$path;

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
        $path = self::shellPath($path);
        $modified = array();

        $cmd = 'hg --cwd '.escapeshellarg($this->hg).' diffsummary -r '.(int)$prev_rev.':'.
               (int)$next_rev.$path;

        $output = json_decode(self::cmdlaunch($cmd));

        foreach ($output as $item)
            array_push($modified, '/'.$item);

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
        $path = self::shellPath($path);

        $prev_rev = ($prev_rev == -1) ? '000000' : (int)$prev_rev;

        $cmd = 'hg diff --cwd '.escapeshellarg($this->hg).' -r '.$prev_rev.':'.(int)$next_rev.
                                                               $path;

        $output = self::cmdlaunch($cmd, FALSE);
        return $output;
    }


    /**
     * Get branches
     *
     * See CodeBrowser::getBranches(). A branch is shown at its head.
     */
    public function getBranches()
    {
        $list = array('branches' => array(), 'tags' => array(), 'default' => FALSE);

        foreach (array('branches', 'tags') as $kind)
        {
            $out = self::cmdlaunch('hg --cwd '.escapeshellarg($this->hg).' '.$kind.
                                   ' --template '.escapeshellarg('{'.(($kind == 'branches') ? 'branch' : 'tag').'}\x1f{rev}\n').
                                   ' 2>/dev/null');
            foreach (explode("\n", $out) as $line)
            {
                $data = explode("\x1f", $line);
                if (count($data) != 2 || !ctype_digit($data[1]) || $data[0] === 'tip')
                    continue;

                $list[$kind][$data[0]] = (int)$data[1];
            }
        }

        $tip = trim(self::cmdlaunch('hg --cwd '.escapeshellarg($this->hg).
                                    ' log -r tip --template {branch} 2>/dev/null'));
        if (isset($list['branches'][$tip]))
            $list['default'] = $tip;

        return $list;
    }


    /**
     * Get README
     *
     * See CodeBrowser::getReadme().
     */
    public function getReadme()
    {
        $hg = 'hg --cwd '.escapeshellarg($this->hg).' ';

        // Files at the root only
        $names = array();
        foreach (explode("\n", self::cmdlaunchRaw($hg.'manifest -r tip 2>/dev/null')) as $file)
            if ($file !== '' && strpos($file, '/') === FALSE)
                $names[] = $file;

        $name = self::pickReadme($names);
        if ($name === FALSE)
            return FALSE;

        $content = $this->readLimited($hg.'cat -r tip -- '.escapeshellarg($name));
        if ($content === FALSE)
            return FALSE;

        return array('name' => $name, 'path' => $name, 'content' => $content);
    }
}
?>
