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

class Module {
    private $mod_config;
    public $title, $meta, $menu;

    function __construct()
    {
        require('config.php');
        $this->mod_config = new Config();
    }

    function treatForms()
    {
        $ar_rep = $this->mod_config->getRepositories();

        if (count($_POST)!=0){
            //recuperation de l'action en cours & du dossier
            $folder = substr($_SERVER['REQUEST_URI'], stripos($_SERVER['REQUEST_URI'],'svn/')+4,strlen($_SERVER['REQUEST_URI']));
            $mode = substr($folder,0,stripos($folder,"/"));// ce qui est après le premier / c'est l'action


            //Rediriger suivant le mode ... et les données du post
            switch ($mode){
                case 'view':
                    $folder = substr($folder,stripos($folder,"/")); //on supprime l'action
                    $folder = substr($folder,stripos($folder,"/")+1); // on retire le premier /
                    // Si le premier parametre n'est pas un dépot, on le detruit (c'est probablement une ancienne indiquation de la revision)
                    if (!@array_key_exists(substr($folder,0,stripos($folder,"/")),$ar_rep))
                            $folder = substr($folder,stripos($folder,"/")+1); // on supprime tout jusq'au / suivant
                    header('location: /'.$this->mod_config->lang.'/svn/view/'.$_POST['rev'].'/'.$folder);
                    break;
                case 'diff':
                    $folder = substr($folder,stripos($folder,"/")); //on supprime l'action
                    $folder = substr($folder,stripos($folder,"/")+1); // on retire le premier /
                    while(!@array_key_exists(substr($folder,0,stripos($folder,"/")),$ar_rep))
                        $folder = substr($folder,stripos($folder,"/")+1); // on supprime tout jusq'au / suivant
                    $header = 'location: /'.$this->mod_config->lang.'/svn/diff/';
                    if (!($_POST['old'] == 0 || $_POST['old'] == 'PREV')) $header .= $_POST['old'].'/';
                    if (!($_POST['new'] == 0 || $_POST['new'] == 'PREV')) $header .= $_POST['new'].'/';
                    header($header.$folder);
                    break;
                default:
                   // echo $folder;
                    // Si le premier parametre n'est pas un dépot, on le detruit (c'est probablement une ancienne indiquation de la revision)
                    if (stripos($folder,"/") !== false)
                        if (!@array_key_exists(substr($folder,0,stripos($folder,"/")),$ar_rep))
                            $folder = substr($folder,stripos($folder,"/")+1); // on supprime tout jusq'au / suivant
                    header('location: /'.$this->mod_config->lang.'/svn/'.$_POST['rev'].'/'.$folder);
                    break;
            }
        }
        return TRUE;
    }

    function getPageData()
    {
        return TRUE;
    }

    function getPageMenu()
    {
        return TRUE;
    }

    function getPageContent()
    {
        // Extract variables
        $ar_rep = $this->mod_config->getRepositories();
        $tag = @$this->mod_config->tag[0];

        if (@array_key_exists($tag, $ar_rep))
        {
            // Default revision
            $rev = 0;
            $base = 1;

            // Call Main file for explore
            require('main/explore.php');
            // And the XHTML Code
            require($this->mod_config->getThemeFiles('explore'));
        }
        elseif ($tag == 'diff')
        {
            if (@array_key_exists($this->mod_config->tag[1], $ar_rep)){ //Without specified rev
                $tag = $this->mod_config->tag[1];
                $old = 'PREV'; //Old Rev.
                $new = 'HEAD'; //New Rev.
                $base = 2;
            }
            elseif (@array_key_exists($this->mod_config->tag[2], $ar_rep)){ //With oldest rev specified
                $tag = $this->mod_config->tag[2]; //TAG
                $old = $this->mod_config->tag[1]; //Old Rev.
                $new = 'HEAD'; //New Rev.
                $base = 3;
            }
            elseif (@array_key_exists($this->mod_config->tag[3], $ar_rep)){ //With specified rev
                $tag = $this->mod_config->tag[3]; //TAG
                $old = $this->mod_config->tag[1]; //Old Rev.
                $new = $this->mod_config->tag[2]; //New Rev.
                $base = 4;
            }
            // Call Main file for diff
            require('main/diff.php');
            // And the XHTML Code
            require($this->mod_config->getThemeFiles('diff'));
        }
        elseif($tag == 'view')
        {
            if (@array_key_exists($this->mod_config->tag[1], $ar_rep))
            {
                $tag = $this->mod_config->tag[1];
                $rev = 0;
                $base = 2;
            }
            elseif(@array_key_exists($this->mod_config->tag[2], $ar_rep))
            {
                $tag = $this->mod_config->tag[2];
                $rev = $this->mod_config->tag[1];
                $base = 3;
            }

            // Call Main file for view
            require('main/view.php');

            // And the XHTML Code
            require($this->mod_config->getThemeFiles('view'));
        }
        elseif (@array_key_exists($this->mod_config->tag[1], $ar_rep))
        {
            // Specific revision
            $rev = $tag;
            $tag = $this->mod_config->tag[1];
            $base = 2;

            // Call Main file for explore
            require('main/explore.php');
            // And the XHTML Code
            require($this->mod_config->getThemeFiles('explore'));
        }
        else {
            // Show that if no project spécified
            require('main/default.php');
            ///And the XHTML Code
            require($this->mod_config->getThemeFiles('default'));
        }
    }
}
?>
