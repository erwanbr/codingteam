<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2008 CodingTeam (See AUTHORS and THANKS for details)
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
    private $tpl, $page, $ct_session, $ct_db, $basedir, $baseurl, $langlist, $lang, $error;

    function __construct ($tpl, $page, $ct_session, $ct_db, $basedir, $baseurl, $langlist, $lang, $error)
    {
        $this->tpl = $tpl;
        $this->ct_session = $ct_session;
        $this->ct_db = $ct_db;
        $this->basedir = $basedir;
        $this->baseurl = $baseurl;
        $this->langlist = $langlist;
        $this->lang = $lang;
        $this->error = $error;

        // Remove empty data
        $page = explode('/', $page);
        foreach ($page as $key => $value)
            if (!empty($value))
                $this->page[$key] = $value;

        // Prepare
        switch ($this->page[1])
        {
        case 'api':
            $this->parseAPI();
            break;
        
        case 'rss':
            $this->parseRSS();
            break;

        default:
            $this->parseXHTML();
            break;
        }
    }

    function parseAPI ()
    {
        require(dirname(__FILE__).'/api.php');
        new API($this->page, $this->ct_db);
    }
    
    function parseRSS ()
    {
        Header("Content-Type: application/rss+xml; charset=UTF-8");
        $this->tpl = $this->basedir.'/inc/templates/main.rss';       

        // Converting page tags
        $j = 1;
        for ($i=1; $i<=count($this->page); $i++)
            if ($this->page[$i] != 'rss')
            {
                $newpage[$j] = $this->page[$i];
                $j ++;
            }
        $this->page = $newpage;

        // Cache RSS feed for 7 days MAX
        $cachenamefile = $this->basedir.'/public/cache/rss/'.sha1(getURLbyTags($this->page));
        if ( (file_exists($cachenamefile) && filemtime($cachenamefile) < time() - ( 3600 * 24 * 7 )) || !file_exists($cachenamefile))
        {
            // Load
            if ($this->page[1] == 'project')
                if (empty($this->page[3]))
                    $mod = $this->basedir.'/inc/modules/'.$this->page[1].'/views/default.php';
                else
                    $mod = $this->basedir.'/inc/modules/'.$this->page[1].'/views/'.$this->page[3].'.php';
            elseif ($this->page[1] == 'admin')
                $this->error->displayError('404 Document not found.', 0, '404 Not Found');
            else
                if (empty($this->page[2]))
                    $mod = $this->basedir.'/inc/modules/'.$this->page[1].'/views/default.php';
                else
                    $mod = $this->basedir.'/inc/modules/'.$this->page[1].'/views/'.$this->page[2].'.php';

            if (file_exists($mod))
            {
                require($mod);
                $view_rss = new View($this->ct_session, $this->ct_db, $this->page,
                                     $this->error, $this->langlist, $this->lang);

                $rss = $view_rss->showRSS();
            
                if (!is_array($rss))
                    $this->error->displayError('404 Document not found.', 0, '404 Not Found');
            }
            else
                $this->error->displayError('404 Document not found.', 0, '404 Not Found');

            // Insert vars in tpl
            $this->tpl_file = file_get_contents($this->tpl);

            $temp['rss:title'] = $rss['title'];
            $temp['rss:link'] = $rss['link'];
            $temp['rss:description'] = $rss['description'];
            $temp['rss:lang'] = $this->lang;

            $temp['rss:content'] = $rss['content'];

            foreach ($temp as $key => $value)
            {
                $search[] = '{'.$key.'}';
                $replace[] = $value;
            }
            $tpl_show = str_replace($search, $replace, $this->tpl_file);

            $filec = fopen($cachenamefile, 'w');
            fwrite($filec, $tpl_show);
            fclose($filec);
        }
        else
            $tpl_show = file_get_contents($cachenamefile);
        
        // Show the result
        echo $tpl_show;
    }
    
    function parseXHTML ()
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
            
        $temp['tpl:lang'] = $this->lang;

        if ($this->page[1] == 'project')
            if (empty($this->page[3]))
                $mod = $this->basedir.'/inc/modules/'.$this->page[1].'/views/default.php';
            else
                $mod = $this->basedir.'/inc/modules/'.$this->page[1].'/views/'.$this->page[3].'.php';
        elseif ($this->page[1] == 'admin')
            if (empty($this->page[2]))
                $mod = $this->basedir.'/inc/modules/'.$this->page[1].'/views/default.php';
            else
                $mod = $this->basedir.'/inc/modules/'.$this->page[2].'/_admin/'.$this->page[3].'.php';
        elseif (empty($this->page[1]))
            $mod = $this->basedir.'/inc/modules/index/views/default.php';
        else
            if (empty($this->page[2]))
                $mod = $this->basedir.'/inc/modules/'.$this->page[1].'/views/default.php';
            else
                $mod = $this->basedir.'/inc/modules/'.$this->page[1].'/views/'.$this->page[2].'.php';

        if (is_file($mod))
        {
            require($mod);
            $view_loaded = new View($this->ct_session, $this->ct_db, $this->page,
                                    $this->error, $this->langlist, $this->lang);

            $view_loaded->treatForms();
            
            require($this->basedir.'/inc/modules/'.$this->page[1].'/menu.php');
            $menu = new Menu($this->ct_db, $this->lang);
        }
        else
            $this->error->displayError('404 Document not found.', 0, '404 Not Found');
        
        // Import the .tpl file
        $this->tpl_file = file_get_contents($this->tpl);
        $temp['tpl:baseurl'] = $this->baseurl;
        $temp['tpl:cssdir'] = 'inc/templates/';
        $temp['tpl:images'] = 'public/images/';
        $temp['tpl:logosimages'] = 'public/images/logos/';
    
        // Set global values
        $temp['slogan'] = _('Create. Participate. Evolve. Free Software.');
        $temp['link_freesoftwareprojects'] = _('Projects');
        $temp['link_forum'] = _('Forum');
        $temp['link_jabberserver'] = _('Jabber');
        $temp['link_notepad'] = _('Notepad');
        $temp['poweredby'] = sprintf(_('Powered by CodingTeam %s'), '<strong>'.file_get_contents($this->basedir.'/VERSION').'</strong>');
        $temp['link_about'] = _('About');
        $temp['link_admin'] = _('Administration');

        // Highlight current module in the head menu
        $modules = array('index', 'projects', 'forum', 'jabber', 'paste');
        foreach ($modules as $mod)
        {
            $temp['tpl:'.$mod] = '';
        
            if ($this->page[1] == $mod)
                $temp['tpl:'.$mod] = 'id="current"';
            elseif ($this->page[1] == 'project')
                $temp['tpl:projects'] = 'id="current"';
            elseif (!in_array($this->page[1], $modules) && $this->page[1] != 'project')
                $temp['tpl:index'] = 'id="current"';
        }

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
        $meta = '';
        foreach ($view_loaded->metatags as $key => $value)
        {
            switch ($key)
            {
            case 'title':
                $temp['title'] = $value;
                break;

            case 'rss':
                if (!empty($value))
                    $meta .= '<link rel="alternate" type="application/rss+xml" title="RSS 2.0" href="rss/'.$value.'" />'."\n";
                break;

            default:
                if (!empty($value))
                    $meta .= '<meta name="'.$key.'" content="'.$value.'" />'."\n";
                break;
            }
        }
        $temp['htmlmeta'] = $meta;

        // Set page toolbar menu
        $temp['view:toolbarmenu'] = $menu->ToolbarMenu(); 
        
        // Set page left menu
        $temp['view:pagemenu'] = $menu->PageMenu(); 

        // Set page content
        if ($view_loaded->is_cachable && !$this->ct_session->isLogged($this->ct_db))
        {
            $cachenamefile = $this->basedir.'/public/cache/xhtml/'.sha1(getURLbyTags($this->page));
            if ( (file_exists($cachenamefile) && filemtime($cachenamefile) < time() - ( 3600 * 24 * 7 )) || !file_exists($cachenamefile))
            {
                $content = $view_loaded->showPage();
                $filec = fopen($cachenamefile, 'w');
                fwrite($filec, $content);
                fclose($filec);
                $temp['view:pagecontent'] = $content;
            }
            else
                $temp['view:pagecontent'] = file_get_contents($cachenamefile);
        }
        else
            $temp['view:pagecontent'] = $view_loaded->showPage();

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
