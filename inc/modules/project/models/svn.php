<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 CodingTeam Team (See AUTHORS and THANKS for details)
#
#    This program is free software: you can redistribute it and/or modify
#    it under the terms of the GNU General Public License as published by
#    the Free Software Foundation, either version 3 of the License, or
#    (at your option) any later version.
#
#    This program is distributed in the hope that it will be useful,
#    but WITHOUT ANY WARRANTY; without even the implied warranty of
#    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
#    GNU General Public License for more details.
#
#    You should have received a copy of the GNU General Public License
#    along with this program.  If not, see <http://www.gnu.org/licenses/>.
#
# ***** END LICENSE BLOCK *****

/**
 * @file
 * This file contains the Subversion wrapper for CodingTeam.
 */



/**
 * cmdlaunch
 *
 * Launch any commands to use svn console client. 
 * @param $cmd
 *   The command line.
 * @return
 *   The result of the command.
 */
function cmdlaunch($cmd)
{
    $output = array();
    $err = false;

    $descriptorspec = array(0 => array('pipe', 'r'),
                            1 => array('pipe', 'w'),
                            2 => array('pipe', 'w'));

    $resource = proc_open($cmd, $descriptorspec, $pipes);
    $error = '';

    if (stream_get_contents($pipes[2]) != '')
    {
        proc_close($resource);
        return false;
    }
    if (!is_resource($resource))
    {
        proc_close($resource);
        return false;
    }
    else
    {
        $temp = stream_get_contents($pipes[1]);
        proc_close($resource);
        return $temp;
    }
}



/**
 * Svn class
 */
class Svn {


    /**
     * viewfile
     *
     * Get the content of a file at a given revision.
     * @param $path
     *   The path to the file.
     * @param $rev (optional)
     *   The wanted revision.
     * @return
     *   File content.
     */
    function viewfile($path, $rev='')
    {
        $return = '';

        if ($rev != '')
            $cmd = 'svn cat -r '.$rev.' '.$path.'@'.$rev;
        else
            $cmd = 'svn cat '.$path;

        return cmdlaunch($cmd);
    }


    /**
     * listfiles
     *
     * Get the content of a directory at a given revision.
     * @param $path
     *   The path to the directory.
     * @param $rev (optional)
     *   The wanted revision.
     * @return
     *   Directory content.
     */
    function listfiles($rep, $rev='')
    {
        $return = array();

        if ($rev != '')
            $cmd = 'svn ls -r '.$rev.' --xml '.$rep.'@'.$rev;
        else
            $cmd = 'svn ls --xml '.$rep;

        $xml = cmdlaunch($cmd);

        if ($xml === false)
            return false;

        $xml_rep = new SimpleXMLElement($xml);

        $test = array();
        foreach($xml_rep->list->attributes() as $a => $b)
            eval("\$return['$a']=\"$b\";");

        $i=0;
        foreach($xml_rep->list->entry as $entry)
        {
            $params = '';
            $i++;

            // Exctact all atributes
            foreach($entry->attributes() as $a => $b)
                eval("\$$a=\"$b\";");
            foreach($entry->commit->attributes() as $a => $b)
                eval("\$$a=\"$b\";");

            // Export all informations
            $return['files'][$i]['type'] = $kind;
            $return['files'][$i]['name'] = (string)$entry->name;
            $return['files'][$i]['size'] = (int)$entry->size;
            $return['files'][$i]['revision'] = $revision;
            $return['files'][$i]['author'] = (string)$entry->commit->author;
            $return['files'][$i]['date'] = preg_replace("/(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2}):(\d{2}).(.*)Z/",
                                                        "$1-$2-$3 $4:$5:$6", (string)$entry->commit->date);
        }
        return $return;
    }


    /**
     * difffile
     *
     * Get the diff between two revisions of the same file.
     * @param $file
     *   The path to the file.
     * @param $old (optional)
     *   The previous revision (PREV).
     * @param $new (optional)
     *   The next revision (HEAD).
     * @return
     *   An array with the diff.
     */
    function difffile($file, $old='PREV', $new='HEAD')
    {
        $return = array();
        $i = 0;
        $part = 0;
        $j = 0;

        $cmd = cmdlaunch('svn di -r '.$old.':'.$new.' '.$file);
        $file = explode("\n",$cmd);

        foreach($file as $line)
        {
            switch (mb_substr($line, 0, 3))
            {
                case 'Ind':
                    $j ++;
                    $return[$j]['File'] = mb_substr($line, stripos($line, ': ') + 2, strlen($line));
                    break;

                case '===':
                    break;

                case '---':
                    $return[$j]['old'] = mb_substr($line, strrpos($line, ' '), strrpos($line, ')') - strrpos($line, ' '));
                    break;

                case '+++':
                    $return[$j]['new'] = mb_substr($line, strrpos($line, ' '), strrpos($line, ')') - strrpos($line, ' '));
                    break;

                case '@@ ':
                    $part ++;
                    list($return[$j]['Part'][$part]['Start-'],
                         $return[$j]['Part'][$part]['Nb-'],
                         $return[$j]['Part'][$part]['Start+'],
                         $return[$j]['Part'][$part]['Nb+'],
                        ) = sscanf($line, "@@ -%d,%d +%d,%d @@");

                        if (!is_int($return[$j]['Part'][$part]['Start+']))
                            $return[$j]['Part'][$part]['Start+'] = 1;
                    break;

                default:
                    $return[$j]['Part'][$part]['code'][] = $line;
                    break;
            }
            $i++;
        }
        return $return;
    }


    /**
     * info
     *
     * Get informations for a file.
     * @param $file
     *   The path to the file.
     * @param $rev (optional)
     *   The wanted revision.
     * @return
     *   An array with all informations.
     */
    function info($file, $rev='')
    {
        $return = array();

        if ($rev != '')
            $cmd= cmdlaunch("svn info --xml -r $rev ".$file."@$rev");
        else
            $cmd= cmdlaunch("svn info --xml ".$file);

        if ($cmd === false)
            return false;

        $xml_rep = new SimpleXMLElement($cmd);

        if (!@isset($xml_rep->entry))
            return false;

        foreach($xml_rep->entry->attributes() as $a => $b)
            eval("\$return['$a']=\"$b\";");

        $return['URL'] = (string)$xml_rep->entry->url;
        $return['Root'] = (string)$xml_rep->entry->repository->root;
        $return['UUID'] = (string)$xml_rep->entry->repository->uuid;
        $return['Author'] =  (string)$xml_rep->entry->commit->author;

        foreach($xml_rep->entry->commit->attributes() as $a => $b)
            eval("\$temp['$a']=\"$b\";");

        $return['LastModRev'] = $temp['revision'];
        $return['LastModDate'] = preg_replace("/(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2}):(\d{2}).(.*)Z/",
                                              "$1-$2-$3 $4:$5:$6", (string)$xml_rep->entry->commit->date);

        return $return;
    }


    /**
     * is_binary
     *
     * Test if the given file is a binary file or not.
     * @param $path
     *   The path to the file.
     * @param $rev
     *   The wanted revision.
     * @return
     *   TRUE if the file is binary, FALSE if not.
     */
    function is_binary($path, $rev)
    {
        if ($rev != 0)
            $cmd = 'svn pg svn:mime-type -r '.$rev.' '.$path.'@'.$rev;
        else
            $cmd = 'svn pg svn:mime-type '.$path;

        $cmd = cmdlaunch($cmd);

        if ($cmd == "application/octet-stream\n")
            return TRUE;
        else
            return FALSE;
    }


    /**
     * log
     *
     * Get a commit informations for a directory at a given revision.
     * @param $rep
     *   The path to the directory.
     * @param $rev (optional)
     *   The wanted revision.
     * @return
     *   An array with the log.
     */
    function log($rep, $rev='HEAD')
    {
        $return = array();

        if ($rev != 0)
            $cmd = 'svn log -r '.$rev.' --xml '.$rep.'@'.$rev;
        else
            $cmd = 'svn log -r HEAD --xml '.$rep;

        $xml = cmdlaunch($cmd);

        if ($xml === false)
            return false;

        $xml_rep = new SimpleXMLElement($xml);
        if (!@isset($xml_rep->logentry))
            return false;

        foreach($xml_rep->logentry->attributes() as $a => $b)
            eval("\$return['$a']=\"$b\";");

        $return['author'] = (string)$xml_rep->logentry->author;
        $return['Date'] = preg_replace("/(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2}):(\d{2}).(.*)Z/",
                                       "$1-$2-$3 $4:$5:$6",
                                       (string)$xml_rep->logentry->date);
        $return['msg'] = (string)$xml_rep->logentry->msg;

        return $return;
    }


    /**
     * history
     *
     * Get all commits message for a directory.
     * @param $rep
     *   The path to the directory.
     * @return
     *   An array with all the log.
     */
    function history($rep)
    {
        $i = 0;
        $return = array();
        $cmd = 'svn log --xml '.$rep;
        $xml = cmdlaunch($cmd);

        if ($xml === false)
            return false;

        $xml_hist = new SimpleXMLElement($xml);

        if (!@isset($xml_hist->logentry))
            return false;

        foreach ($xml_hist as $xml_rep)
        {
            foreach($xml_rep->attributes() as $a => $b)
                eval("\$return[\$i]['$a']=\"$b\";");

            $return[$i]['author'] = (string)$xml_rep->author;
            $return[$i]['date'] = preg_replace("/(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2}):(\d{2}).(.*)Z/", 
                                               "$1-$2-$3 $4:$5:$6", (string)$xml_rep->date);
            $return[$i]['msg'] = (string)$xml_rep->msg;
            $i++;
        }

        return $return;
    }
}
?>