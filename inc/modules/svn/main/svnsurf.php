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
        
        $return = cmdlaunch($cmd);
        
        return $return;
    }
    
    function listfiles($rep, $rev=0)
    {
        $return = array();
        
        if ($rev != 0)
            $cmd = "svn ls -r $rev --xml ".$rep;
        else
            $cmd ="svn ls --xml ".$rep; 
        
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
}
?>