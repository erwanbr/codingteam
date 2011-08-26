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
//require(CT_BASEDIR.'/inc/libs/EasyGit.php');


class Gitbrowser extends CodeBrowser {
    public $git, $error, $manifest;

    function __construct($arg)
    {
        $repository = $arg[0];
        $this->error = $arg[1];
        $this->manifest = NULL;

//        $this->git = new EasyGit(CT_BASEDIR.'/public/git/'.$repository);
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


    /**
     * Get tree info
     *
     * Get the tree object related to a path for a revision.
     * @param $path
     *   The path.
     * @param $rev (optional)
     *   The revision.
     * @return
     *   The Git object.
     */
    private function getTreeInfo($path, $rev=FALSE)
    {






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
        if (!$tree)
            $tree = 'HEAD';

        if (is_array($this->manifest))
            return $this->manifest;

        $out = self::cmdlaunch('GIT_DIR='.$this->git.' git ls-tree '.
                               '-rl --full-tree '.$tree);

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
print_r($content);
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

        $cmd = 'GIT_DIR='.$this->git.' git log -n 1 -- '.mb_substr($path, 1);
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
                            'revision' => $commit,
                            'more'     => array(
                              'a' => $author,
                              'm' => $log,
                              'd' => $datetime));

        return $log_object;

/*self::listDirectory($path, $rev);exit();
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

        return FALSE;*/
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
        $cmd = 'GIT_DIR='.$this->git.' git log -- '.$path;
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

        $log_object = array('revision' => $commit,
                            'author'   => $author,
                            'msg'      => $log,
                            'date'     => $datetime);

        return $log_object;
    }


private function getObjectType($path)
{
echo $path;
$kind = 'file';
///


    $manifest = self::getManifest();
    $exp = explode('/', mb_substr($path, 1));
    $latest = end($exp);

echo count($exp);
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
        print_r($exp);
        foreach ($exp as $pname)
            if (isset($t[$pname]))
                $t = $t[$pname];

        $lastname = array_values($t);
echo '['.$lastname[0].'-'.$latest.']';

        if (is_array($t))
            $kind = 'dir';
        if ($lastname[0] == $latest)
            $kind = 'file';
//        print_r($lastname);
        
echo $kind;


/*
            if ($pname == $latest)
                if (isset($t[$pname]))
                {
                    $kind = 'dir';
                    $t = $t[$pname];
                }

        if (is_array($t))
            $kind = 'dir';
*/

//            if (is_array($t))
//                $kind = 'dir';
/*
            $t = $t[$pname];

        if (is_array($t))
            $kind = 'dir';*/
    }




    return $kind;
/*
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
*/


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
                                    'revision' => $revision,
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
 

print_r($return); 

        return $return;
/*

exit();






$t = self::getManifest($rev);

print_r($t);


foreach ($t['/'] as $key => $value)
{
    if (!is_array($value))
    {
echo $key.' → '.$value."\n"."\n";

print_r(self::getLog($value));

echo 'attempt to get logs…'."\n";
        $cmd = 'GIT_DIR='.$this->git.' git log -n 1 -- '.$value;
        $output = self::cmdlaunch($cmd);
echo $cmd."\n";
echo $output."\n"."\n";

echo 'attempt to get content…'."\n";
        $cmd = 'GIT_DIR='.$this->git.' git show '.$key;
        $output = self::cmdlaunch($cmd);
echo $cmd."\n";
echo $output."\n"."\n";


    }

}*/

/*
exit();

$path = '/prout/sdfs';


        if (!$rev)
            $rev = 'HEAD';

        if ($path != '/')
        {
            $dirs = explode('/', $path);
            array_shift($dirs); 
            $c = $rev;
print_r($dirs);
            foreach($dirs as $dir)
            {
                $list = self::getDirectories($rev);
                print_r($list);
                if (!array_key_exists($dir, $list))
                    return FALSE;

                $c = $key;
            }

        }

echo $path;
print_r($dirs);

exit();
        $cmd = 'GIT_DIR='.$this->git.' git ls-tree -l '.$rev;
        $output = self::cmdlaunch($cmd);

        $content = array();
        $lines = explode("\n", $output);
        foreach ($lines as $line)
        {
            if (empty($line))
                continue;

            $data = preg_split('/ |\t/', $line, 5, PREG_SPLIT_NO_EMPTY);

            $type = (($data[1] == 'tree') ? 'dir' : 'file');
            $size = (($data[1] == 'tree') ? '-' : $data[3]);
            $content[$data[4]] = array('type'     => $type,
                                       'name'     => $data['4'],
                                       'size'     => $size,
                                       'revision' => $rev,
                                       'author'   => '---',
                                       'date'     => '---');
        }
print_r($content);exit();
        return $content;
*/

/*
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
*/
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
        print_r($exp);
        foreach ($exp as $pname)
            if ($pname != $latest)
                $t = $t[$pname];

        $key = array_keys($t);
        $path = $key[0];

        $cmd = 'GIT_DIR='.$this->git.' git show '.$path;
        echo $cmd;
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