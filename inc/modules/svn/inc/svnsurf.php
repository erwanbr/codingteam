<?php
require_once('function.php');

class svnsurf  {
    public $nom = "Salut";
    
    function viewfile($path,$rev=0){
        $return = "";
        
        if ($rev != 0) $cmd = "svn cat -r $rev ".$path; // if a revision as set
        else $cmd ="svn cat ".$path;
        
        $return = lunchcmd($cmd); // execute commande
        
        return $return;
    }
    
    function listfiles($rep,$rev = 0){
        $return = array();
        
        if ($rev != 0) $cmd = "svn ls -r $rev --xml ".$rep; // if a revision as set
        else $cmd ="svn ls --xml ".$rep; 
        
        $xml= lunchcmd($cmd); // execute commande
        
        if ($xml === false) return false; // if he as an error during the command

        $xml_rep = new SimpleXMLElement($xml);
        
        $test = array();
        foreach($xml_rep->list->attributes() as $a => $b){ //extarct attribis (local path)
            eval("\$return['$a']=\"$b\";");
        }
        
        $i=0; // initializing
        foreach($xml_rep->list->entry as $entry){
            //// initializing ////
            $params = "";
            $i++;
            /////////////////////
            
            /// exctact all atributes
            foreach($entry->attributes() as $a => $b)
                eval("\$$a=\"$b\";");
            foreach($entry->commit->attributes() as $a => $b)
                eval("\$$a=\"$b\";");
            /////////////////////////

            // export all information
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
