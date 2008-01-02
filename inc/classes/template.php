<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 CodingTeam (See AUTHORS and THANKS for details)
#
#    This program is free software: you can redistribute it and/or modify
#    it under the terms of the GNU Affero General Public License as
#    published by the Free Software Foundation, version 3 only.
#
#    This program is distributed in the hope that it will be useful,
#    but WITHOUT ANY WARRANTY; without even the implied warranty of
#    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
#    GNU Affero General Public License for more details.
#
#    You should have received a copy of the GNU Affero General Public License
#    along with this program.  If not, see <http://www.gnu.org/licenses/>.
#
# ***** END LICENSE BLOCK *****

class Template {
    private $tpl, $page, $ct_session, $ct_db, $basedir, $baseurl, $langlist, $error;

    function __construct ($tpl, $page, $ct_session, $ct_db, $basedir, $baseurl, $langlist, $error)
    {
        $this->tpl = $tpl;
        $this->ct_session = $ct_session;
        $this->ct_db = $ct_db;
        $this->basedir = $basedir;
        $this->baseurl = $baseurl;
        $this->langlist = $langlist;
        $this->error = $error;

        // Remove empty data
        $page = explode('/', $page);
        foreach ($page as $key => $value)
            if (!empty($value))
                $this->page[$key] = $value;

        /* if ($this->ct_session->isLogged($this->ct_db)) // WARNING: add a '!' before test for the true return
        {
            $cachename = ereg_replace('/', '-', $page);
            $cachenamefile = $this->basedir.'/public/cache/'.md5($cachename).'.ctcache';
            if (@filemtime($cachenamefile) < time() - ( 3600 * 24 * 360 ))
            {
                ob_start();
                
                $this->parse();
    
                $cachecontent = ob_get_contents();
                ob_end_flush();
                $filec = fopen($cachenamefile, 'w');
                fwrite($filec, $cachecontent);
                fclose($filec);
            }
            else
                include ($cachenamefile);
        }
        else
        {
            $this->parse();
        }*/
        $this->parse();
    }
    
    function parse ()
    {
        // Load all head modules
        $headmodules = array();
        $head = array();
        $dir = $this->basedir.'/inc/modules/';
        $headmodulesdir = opendir($dir);
        while ($mod = readdir($headmodulesdir))
            if (substr($mod, 0, 5) == 'head_')
                array_push($headmodules, $mod);

        for($i=0; $i<count($headmodules); $i++)
        {
            require($this->basedir.'/inc/modules/'.$headmodules[$i].'/'.$headmodules[$i].'.php');
            $head[$headmodules[$i]] = new $headmodules[$i]($this->ct_session, $this->ct_db, $this->page, $this->baseurl);
            $head[$headmodules[$i]]->treatForms();
        }
            
        $temp['tpl:lang'] = $this->page[1];
        $temp['tpl:requesturi'] = mb_substr($this->page, 4);

        $mod = $this->basedir.'/inc/modules/'.$this->page[2].'/'.$this->page[2].'.php';
        if (file_exists($mod))
        {
            require($mod);
            $view_loaded = new Module($this->ct_session, $this->ct_db, $this->page, $this->error);
            $view_loaded->treatForms();       
        }
        else
        {
            exit('No module found.');
        }
        
        // Import the .tpl file
        $this->tpl_file = file_get_contents($this->tpl);
        $temp['tpl:baseurl'] = $this->baseurl;
        $temp['tpl:cssdir'] = 'inc/templates/';
        $temp['tpl:images'] = 'public/images/';
        $temp['tpl:logosimages'] = 'public/images/logos/';
    
        // Set global values
        $temp['slogan'] = _('Create. Participate. Evolve. Free Software.');
        $temp['link_freesoftwareprojects'] = _('Free software projects');
        $temp['link_forum'] = _('Forum');
        $temp['link_jabberserver'] = _('Jabber server');
        $temp['link_notepad'] = _('Notepad');
        $temp['poweredby'] = sprintf(_('Powered by CodingTeam %s'), '<strong>'.file_get_contents($this->basedir.'/VERSION').'</strong>');
        $temp['link_about'] = _('About');
        $temp['link_admin'] = _('Administration');
        
        // Set flag for translation
        ob_start(); 
        foreach ($this->langlist as $tag => $value)
            echo '<a href="'.$value.'/'.mb_substr(getURLbyTags($this->page), 3).'"><img src="public/images/i18n/flag_'.$value.'.png" alt="'.$value.'" /></a> ';
        $temp['tpl:langlinks'] = ob_get_clean();

        // Highlight current module in the head menu
        if ($this->page[2] == 'index')
            $temp['tpl:index'] = 'id="current"';
        else
            $temp['tpl:index'] = '';

        if ($this->page[2] == 'projects')
            $temp['tpl:projects'] = 'id="current"';
        else
            $temp['tpl:projects'] = '';
            
        if ($this->page[2] == 'forum')
            $temp['tpl:forum'] = 'id="current"';
        else
            $temp['tpl:forum'] = '';
            
        if ($this->page[2] == 'jabber')
            $temp['tpl:jabber'] = 'id="current"';
        else
            $temp['tpl:jabber'] = '';
        
        if ($this->page[2] == 'paste')
            $temp['tpl:paste'] = 'id="current"';
        else
            $temp['tpl:paste'] = '';        

        // Set global views
        if (array_key_exists('head_member', $head))
        {
            ob_start();
            $head['head_member']->getPageContent();
            $temp['view:head_member'] = ob_get_clean();
        }
        
        if (array_key_exists('head_search', $head))
        {
            ob_start();
            $head['head_search']->getPageContent();
            $temp['view:head_search'] = ob_get_clean();
        }
        
        // Set page data
        $view_loaded->getPageData();
        $temp['title'] = $view_loaded->title;
        $temp['htmlmeta'] = $view_loaded->meta;

        // Set page menu
        ob_start();
        $view_loaded->getPageMenu();
        $temp['view:pagemenu'] = ob_get_clean(); 

        // Set page content
        ob_start();
        $view_loaded->getPageContent();
        $temp['view:pagecontent'] = ob_get_clean();

        // Edit the template
        foreach ($temp as $key => $value)
        {
            $search[] = '{'.$key.'}';
            $replace[] = $value;
        }
        $this->tpl_show = str_replace($search, $replace, $this->tpl_file);
        
        // Show the result
        echo $this->tpl_show;
    }

}
?>
