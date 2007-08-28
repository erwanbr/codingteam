<?php
    foreach($this->mod_config->getRepositories() as $cle=>$valeur){
        echo '<a href="'.$_SERVER['REQUEST_URI'].'/'.$cle.'">'.$cle.'</a>';
    }
?>
