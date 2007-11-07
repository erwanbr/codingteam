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

require('function.php');

class svnsurf {

    function viewfile($path, $rev=0)
    {
        $return = "";

        if ($rev != 0)
            $cmd = "svn cat -r $rev ".$path;
        else
            $cmd ="svn cat ".$path;

        return cmdlaunch($cmd);
    }

    function listfiles($rep, $rev=0)
    {
        $return = array();

        if ($rev != 0)
            $cmd = "svn ls -r $rev --xml ".$rep;
        else
            $cmd = "svn ls --xml ".$rep;

        $xml= cmdlaunch($cmd);

        if ($xml === false)
            return false;

        $xml_rep = new SimpleXMLElement($xml);

        $test = array();
        foreach($xml_rep->list->attributes() as $a => $b)
            eval("\$return['$a']=\"$b\";");

        $i=0;
        foreach($xml_rep->list->entry as $entry){
            $params = "";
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
            $return['files'][$i]['date'] = preg_replace("/(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2}):(\d{2}).(.*)Z/", "$3-$2-$1 $4:$5:$6",(string)$entry->commit->date);
        }
        return $return;
    }
    function difffile($file,$old='PREV',$new='HEAD')
    {
        $return = array();
        $i = 0;
        $part = 0;
        $j = 0;

        $cmd = cmdlaunch("svn di -r $old:$new ".$file);
        $file = explode("\n",$cmd);

        foreach($file as $line){
            switch (substr($line,0,3)){
                case 'Ind':
                    $j ++;
                    $return[$j]['File'] = substr($line,stripos($line,': ')+2,strlen($line));
                    break;
                case '===': // on ignore cette ligne
                    break;
                case '---':
                    $return[$j]['old'] = substr($line,strrpos($line,' '),strrpos($line,')')-strrpos($line,' ')); //on extrait la rev de départ
                    break;
                case '+++':
                    $return[$j]['new'] = substr($line,strrpos($line,' '),strrpos($line,')')-strrpos($line,' ')); //on extrait la révision final
                    break;
                case '@@ ':
                    $part ++;
                    list($return[$j]['Part'][$part]['Start-'], //1ère variable le numéro de ligne de l'acienne révision
                        $return[$j]['Part'][$part]['Nb-'], //2ème variable le nombre de ligne dans l'ancienne révision
                        $return[$j]['Part'][$part]['Start+'], //3ème variable le numéro de la ligne de la nouvelle révision
                        $return[$j]['Part'][$part]['Nb+'], // 4ème le nombre de ligne dans la nouvelle révision
                        ) = sscanf($line, "@@ -%d,%d +%d,%d @@"); // extrait les 4 variables de la ligne
                        // Si il y a un problème et que Start+ n'est pas un nombre .. il prend la valeur de 1
                        if (!is_int($return[$j]['Part'][$part]['Start+']))  $return[$j]['Part'][$part]['Start+']=1;
                    break;
                default:
                    $return[$j]['Part'][$part]['code'][] = $line."<br/>";
                    break;
            }
            $i++;
        }
        return $return;
    }
    function info($file,$rev=0)
    {
        $return = array();

        if ($rev != 0)
            $cmd= cmdlaunch("svn info --xml -r $rev ".$file);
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
        $return['LastModDate'] = (string)$xml_rep->entry->commit->author;

        return $return;
    }
    function is_binary($path,$rev)
    {
        if ($rev != 0)
            $cmd = "svn pg svn:mime-type -r $rev ".$path;
        else
            $cmd = "svn pg svn:mime-type ".$path;

        $cmd = cmdlaunch($cmd);

        if ($cmd == "application/octet-stream\n") return true;
        else return false;
    }
    function log($rep,$rev='HEAD')
    {
        $return = array();

        if ($rev != 0)
            $cmd = "svn log -r $rev --xml ".$rep;
        else
            $cmd = "svn log -r HEAD --xml ".$rep;

        $xml = cmdlaunch($cmd);

        if ($xml === false)
            return false;

        $xml_rep = new SimpleXMLElement($xml);
        if (!@isset($xml_rep->logentry))
            return false;

        foreach($xml_rep->logentry->attributes() as $a => $b)
            eval("\$return['$a']=\"$b\";");

        $return['author'] = (string)$xml_rep->logentry->author;
        $return['Date'] = preg_replace("/(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2}):(\d{2}).(.*)Z/", "$3-$2-$1 $4:$5:$6",(string)$xml_rep->logentry->date);
        $return['msg'] = (string)$xml_rep->logentry->msg;

        return $return;
    }
}
?>