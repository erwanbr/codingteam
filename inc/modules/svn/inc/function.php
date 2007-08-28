<?php
    function lunchcmd($cmd){
       $output = array ();/// initializing
       $err = false;

       $descriptorspec = array (
          0 => array('pipe', 'r'),
          1 => array('pipe', 'w'),
         2 => array('pipe', 'w')
       );

       $resource = proc_open($cmd, $descriptorspec, $pipes); //exectute cmd
       $error = "";
		
       if (stream_get_contents($pipes[2])!="") return false;// if she have an error
       if (!is_resource($resource)) //if she can't creat an object
        return false;
       else
           return stream_get_contents($pipes[1]); // if all it's good
    }
?>
