<?
global $basedir;
//// initializing
$subdir = "";
$i=$base;
$path = "";

include_once($basedir.'/inc/libs/geshi.php');

//// calculate the local dir
while (isset($this->mod_config->tag[$i]))
{
    if ($i != $base) $subdir .= "/";
    $subdir .= $this->mod_config->tag[$i];
    $i++;
}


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
    	echo $this->mod_config->tag[$i];
    $i++;
}
if ($rev != 0)  echo "(Rev .$rev)";
echo '</h1>';


require_once('inc/svnsurf.php');
$file = svnsurf::viewfile($ar_rep[$tag].$subdir,$rev); //search the list of file

$lang = GeSHI::get_language_name_from_extension(substr(strrchr($subdir, "."), 1));

$geshi = new GeSHi($file,$lang);

echo $geshi->parse_code();

?>
