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
    
    function viewfile($path, $rev=0){
        $return = "";
        
        if ($rev != 0)
            $cmd = "svn cat -r $rev ".$path;
        else
            $cmd ="svn cat ".$path;
        
        return cmdlaunch($cmd);
    }
    
    function listfiles($rep, $rev=0){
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
        foreach($xml_rep->list->entry as $entry)
        {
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
            $return['files'][$i]['date'] = (string)$entry->commit->date;
        }
        return $return;
    }
    function difffile($file,$old='PREV',$new='HEAD'){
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
}
?>
