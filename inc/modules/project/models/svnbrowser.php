<?php
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2009 CodingTeam (See AUTHORS and THANKS for details)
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
 * This file contains the Subversion wrapper for CodingTeam.
 */


class Svnbrowser {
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
    private function cmdlaunch($cmd, $simplexml=TRUE)
    {
        ob_start();
        passthru(escapeshellcmd($cmd));
        $output = ob_get_clean();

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
        $p = $this->svn.$path;

        if ($rev)
            $xml = self::cmdlaunch('svn info --xml -r '.$rev.' '.$p.'@'.$rev);
        else
            $xml = self::cmdlaunch('svn info --xml '.$p);

        return $xml;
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
        $p = $this->svn.$path;

        if ($rev)
            $xml = self::cmdlaunch('svn log --xml -r '.$rev.' '.$p.'@'.$rev);
        else
            $xml = self::cmdlaunch('svn log --xml '.$p);

        return $xml;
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
        $p = $this->svn.$path;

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
        $p = $this->svn.$path;

        if ($rev)
            $cmd = 'svn pg svn:mime-type -r '.$rev.' '.$p.'@'.$rev;
        else
            $cmd = 'svn pg svn:mime-type '.$p;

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
        $p = $this->svn.$path;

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
        $p = $this->svn.$path;

        $cmd = 'svn diff -r '.$prev_rev.':'.$next_rev.' '.$p.'@'.$prev_rev.
               ' --summarize --xml';
        $sum = self::cmdlaunch($cmd);

        return $sum;
    }


    /**
     * Get differences
     *
     * Retrieve of differences between two revisions of a path.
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
        $p = $this->svn.$path;

        $cmd = 'svn diff -r '.$prev_rev.':'.$next_rev.' '.$p.'@'.$prev_rev;
        $output = self::cmdlaunch($cmd, FALSE);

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