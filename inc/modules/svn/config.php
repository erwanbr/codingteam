<?php

class Config {
    private $name;
    public $title, $meta, $tag;

    function __construct()
    {
        // Module name
        $this->name = 'SVN';
        
        // Get all args
        $this->tag = array();
        $pagetag = explode('/', $_SERVER['REQUEST_URI']);
        $i = 0;
        foreach ($pagetag as $tag_ => $value)
        {
            if ($i >= 3)
                array_push($this->tag, $value);   

            $i ++;
        }
    }
    
    function getRepositories(){
        return array('source'=>'/var/www/codingteam/');
    }

}
?>
