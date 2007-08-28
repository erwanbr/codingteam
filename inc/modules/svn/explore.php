<?php
//// initializing
$subdir = "";
$i=$base;
$path = "";

//// calculate the local dir
while (isset($this->mod_config->tag[$i]))
{
    $subdir .= $this->mod_config->tag[$i]."/";
    $i++;
}
require_once('inc/svnsurf.php');
$list = svnsurf::listfiles($ar_rep[$tag].$subdir,$rev); //search the list of file

/// generating show page ////////////////////////////////////////////////////
echo '<h1 style="text-align: center;">';
$i=$base-1; ///prépare the treee (with the root)
while (isset($this->mod_config->tag[$i]))
{
    $path .= "/".$this->mod_config->tag[$i]; /// make the link tree
    
    if (isset($this->mod_config->tag[$i+1])){
    echo '<a href="';
    if ($_SERVER['SERVER_PORT']==80)echo "http://"; else echo "https://"; // if she is in https ... stay in https
    echo $_SERVER['HTTP_HOST'].'/svn'; /// link project
    if ($rev != 0) echo '/'.$rev; // continious whith the same revision
    echo $path.'">'.$this->mod_config->tag[$i];
        echo "/";
    echo '</a>';
    }
    else 
    	echo $this->mod_config->tag[$i]."/";
    $i++;
}
if ($rev != 0) echo "(Rev .$rev)";
echo '</h1>';


if (!isset($list['files'])) echo _('This directory is empty'); // if directory is empty
else {
    foreach ($list['files'] as $file){ //list all files
        echo '<div class="'.$file['type'].'">';
        if ($file['type'] == 'dir') // if directory make a link
            echo '<a href="'.$_SERVER['REQUEST_URI'].'/'.$file['name'].'">'.$file['name'].'/</a>'; 
        else { // else make an other link 
            echo '<a href="'.str_replace( "svn/","svn/view/", $_SERVER['REQUEST_URI']).'/'.$file['name'].'">'.$file['name'].'</a>';
        }
            echo '(Rev. '.$file['revision'].')'; //show the last modification
        echo '</div>';
    }
}
?>
