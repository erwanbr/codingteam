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

/**
 * @file
 * This file contains the Template class
 *
 * Parse request of the user.
 * Can output XHTML, RSS or XML (for the OpenForge API).
 */


/**
 * Template class
 */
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
            if (!empty($value) || $value == 0)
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


    /**
     * Parse API
     *
     * Print the XML outpult
     */
    function parseAPI ()
    {
        // Find the module who can generate the request
        if ($this->page[2] == 'user') 
            $mod = $this->basedir.'/inc/modules/users/views/show.php';
        elseif ($this->page[2] == 'project') 
            $mod = $this->basedir.'/inc/modules/project/views/default.php';
        elseif ($this->page[2] == 'search') 
            exit('Not implemented.');
        else
            exit('CodingTeam OpenForge API');

        // Open the module view in the CodingTeam way
        if (is_file($mod))
        {
            require($mod);
            $view_api = new View($this->ct_session, $this->ct_db, $this->page,
                                 $this->error, $this->langlist, $this->lang);
            $openforge_array = $view_api->showAPI();

            if (!is_array($openforge_array))
                exit('CodingTeam OpenForge API');
        }
        else
            exit('CodingTeam OpenForge API');

        // Create the OpenForge document
        Header("Content-Type: application/xml; charset=utf-8");
        $xml = new DOMDocument('1.0', 'utf-8');
        $openforge = $xml->createElement('openforge');
        $xml->appendChild($openforge);

        // Append the forge info
        $forge = $openforge->appendChild($xml->createElement('forge'));
        $forge->appendChild($xml->createElement('name', 'CodingTeam'));
        $forge->appendChild($xml->createElement('url', $this->baseurl));
        $forge->appendChild($xml->createElement('version', file_get_contents($this->basedir.'/VERSION')));
        $forge->appendChild($xml->createElement('apiversion', 0.1));

        // Append the results sended by the module
        $project = $xml->createElement('project');

        foreach ($openforge_array as $key => $value)
        {
            // If an array is returned, we generate attribute, childs and so many :)
            if (is_array($value))
            {
                $xml_tag = $project->appendChild($xml->createElement($key, $value['label']));

                if (array_key_exists('attribute', $value))
                    foreach ($value['attribute'] as $attrkey => $attrvalue)
                        $xml_tag->setAttribute($attrkey, $attrvalue);

                if (array_key_exists('parent', $value))
                    foreach ($value['parent'] as $childkey => $childvalue)
                        $xml_tag->appendChild($xml->createElement(mb_substr($key, 0, -1), $childvalue));
            }
            else
                $project->appendChild($xml->createElement($key, $value));
        }

        $openforge->appendChild($project);

        // Show the result
        $xml->formatOutput = true; 
        echo $xml->saveXML();
    }


    /**
     * Parse RSS
     *
     * Print the RSS output and save it in the cache for 7 days
     */
    function parseRSS ()
    {
        // Converting page tags
        $j = 1;
        for ($i=1; $i<=count($this->page); $i++)
            if ($this->page[$i] != 'rss')
            {
                $newpage[$j] = $this->page[$i];
                $j ++;
            }
        $this->page = $newpage;

        // Cache RSS feed for 7 days max.
        $cachenamefile = $this->basedir.'/public/cache/rss/'.sha1($this->lang.'/'.getURLbyTags($this->page));
        if ( (file_exists($cachenamefile) && filemtime($cachenamefile) < time() - ( 3600 * 24 * 7 )) || !file_exists($cachenamefile))
        {
            // Find the requested module view
            if ($this->page[1] == 'project')
                if (empty($this->page[3]))
                    $mod = $this->basedir.'/inc/modules/'.$this->page[1].'/views/default.php';
                else
                    $mod = $this->basedir.'/inc/modules/'.$this->page[1].'/views/'.$this->page[3].'.php';
            elseif ($this->page[1] == 'admin')
                $this->error->displayError(_('404 Document not found.'), 0, '404 Not Found');
            else
                if (empty($this->page[2]))
                    $mod = $this->basedir.'/inc/modules/'.$this->page[1].'/views/default.php';
                else
                    $mod = $this->basedir.'/inc/modules/'.$this->page[1].'/views/'.$this->page[2].'.php';

            // Load it the module
            if (is_file($mod))
            {
                require($mod);
                $view_rss = new View($this->ct_session, $this->ct_db, $this->page,
                                     $this->error, $this->langlist, $this->lang);

                $rss_array = $view_rss->showRSS();
            
                if (!is_array($rss_array))
                    $this->error->displayError(_('404 Document not found.'), 0, '404 Not Found');
            }
            else
                $this->error->displayError(_('404 Document not found.'), 0, '404 Not Found');

            // Create the RSS document
            Header("Content-Type: application/rss+xml; charset=utf-8");
            $xml = new DOMDocument('1.0', 'utf-8');

            $rss = $xml->createElement('rss');
            $rss->setAttribute('version', '2.0');
            $rss->setAttribute('xmlns:dc', 'http://purl.org/dc/elements/1.1/');
            $xml->appendChild($rss);
            
            $channel = $xml->createElement('channel');
            $rss->appendChild($channel);

            // Add informations on the feed
            $channel->appendChild($xml->createElement('title', $rss_array['title']));
            $channel->appendChild($xml->createElement('link', $rss_array['link']));
            $channel->appendChild($xml->createElement('description', $rss_array['description']));
            $channel->appendChild($xml->createElement('language', $this->lang));

            // Add latest items to the feed
            foreach ($rss_array['threads'] as $thread)
            {
                $item = $xml->createElement('item');

                $item->appendChild($xml->createElement('title', $thread['title']));
                $item->appendChild($xml->createElement('pubDate', $thread['pubDate']));
                $item->appendChild($xml->createElement('guid', $thread['guid']));
                $item->appendChild($xml->createElement('link', $thread['link']));
                $item->appendChild($xml->createElement('dc:creator', $thread['dc:creator']));
                $item->appendChild($xml->createElement('description', $thread['description']));

                $channel->appendChild($item);
            }

            // Prepare the output
            $xml->formatOutput = true; 
            $tpl_show = $xml->saveXML();

            // Write in the cache
            $filec = fopen($cachenamefile, 'w');
            fwrite($filec, $tpl_show);
            fclose($filec);
        }
        else
            $tpl_show = file_get_contents($cachenamefile);
        
        // Show the result
        echo $tpl_show;
    }


    /**
     * Parse XHTML
     *
     * Print the XHTML output and save it in the cache for 7 days if user is not logged
     */
    function parseXHTML ()
    {
        // Find all head modules
        $headmodules = array();
        $head = array();
        $dir = $this->basedir.'/inc/modules/';
        $headmodulesdir = opendir($dir);
        while ($mod = readdir($headmodulesdir))
            if (substr($mod, 0, 5) == 'head_')
                array_push($headmodules, $mod);

        // Load all head modules
        for($i=0; $i<count($headmodules); $i++)
        {
            require($this->basedir.'/inc/modules/'.$headmodules[$i].'/'.$headmodules[$i].'.php');
            $head[$headmodules[$i]] = new $headmodules[$i]($this->ct_session, $this->ct_db, $this->page, $this->baseurl);
            $head[$headmodules[$i]]->treatForms();
        }
            
        $temp['tpl:lang'] = $this->lang;

        // Find the view for the request
        if ($this->page[1] == 'project')
        {
            if (empty($this->page[3]))
            {
                $module = $this->page[1];
                $view = 'views/default';
            }
            else
            {
                $module = $this->page[1];
                $view = 'views/'.$this->page[3];
            }
        }
        elseif ($this->page[1] == 'admin')
        {
            if (empty($this->page[2]))
            {
                $module = $this->page[1];
                $view = 'views/default';
            }
            else
            {
                $module = $this->page[2];
                $view = '_admin/'.$this->page[3];
            }
        }
        elseif ($this->page[1] == 'search')
        {
            $module = $this->page[1];
            $view = 'views/default';
        }
        elseif (empty($this->page[1]))
        {
            $module = 'index';
            $view = 'views/default';
        }
        else
        {
            if (empty($this->page[2]))
            {
                $module = $this->page[1];
                $view = 'views/default';
            }
            else
            {
                $module = $this->page[1];
                $view = 'views/'.$this->page[2];
            }
        }

        // Load plugins
        $pluginsdir = opendir($this->basedir.'/inc/plugins/');
        while ($plugin = readdir($pluginsdir))
        {
            $xmlfile = $this->basedir.'/inc/plugins/'.$plugin.'/infos.xml';

            if (is_file($xmlfile))
            {
                $plugin_xml = simplexml_load_file($xmlfile);

                $is_active = $plugin_xml->attributes();

                if ($is_active == 'TRUE' && isset($plugin_xml->module))
                { 
                    $plugin_module = $plugin_xml->module['name'];

                    if ($plugin_module == $module)
                    {
                        foreach ($plugin_xml->module->view as $plugin_view)
                        {
                            if ($view == 'views/'.$plugin_view['name'])
                            {
                                $module = $plugin;
                                $view = 'src/'.$plugin_view['file'];
                            }
                        }

                        $menufile = $this->basedir.'/inc/plugins/'.$plugin.'/menu.php';
                        if (is_file($menufile))
                        {
                            include($menufile);
                 
                            $ptopmenu = ptoolbarMenu();                          
                            $pbasemenu = pleftMenu();
                        }
                    }
                }
            }
        }

        // Load the view from module or plugin
        if (mb_substr($view, 0, 3) == 'src')
            $mod = $this->basedir.'/inc/plugins/'.$module.'/'.$view.'.php';
        else
            $mod = $this->basedir.'/inc/modules/'.$module.'/'.$view.'.php';

        // Load the module
        if (is_file($mod))
        {
            require($mod);
            $view_loaded = new View($this->ct_session, $this->ct_db, $this->page,
                                    $this->error, $this->langlist, $this->lang);

            // Do treatment for POST datas
            $view_loaded->treatForms();

            $menu_ = $this->basedir.'/inc/modules/'.$this->page[1].'/menu.php';
            if (!is_file($menu_))
                $this->error->displayError(_('The menu of this module is not found.'), 0);
            else
            {
                require($menu_);
                $menu = new Menu($this->ct_db, $this->lang);
            }
        }
        else
            $this->error->displayError(_('404 Document not found.'), 0, '404 Not Found');
        
        // Import the .tpl file
        $this->tpl_file = file_get_contents($this->tpl);
        $temp['tpl:baseurl'] = $this->baseurl;
        $temp['tpl:cssdir'] = 'inc/templates/';
        $temp['tpl:images'] = 'public/images/';
        $temp['tpl:logosimages'] = 'public/images/logos/';
    
        // Set global values
        $temp['slogan'] = _('Create. Participate. Evolve. Free Software.');
        $temp['link_freesoftwareprojects'] = _('Projects');
        $temp['link_jabberserver'] = _('Jabber');
        $temp['link_notepad'] = _('Notepad');
        $temp['poweredby'] = sprintf(_('Powered by CodingTeam %s'), '<strong>'.file_get_contents($this->basedir.'/VERSION').'</strong>');
        $temp['link_about'] = _('About');
        $temp['link_tou'] = _('Terms of Use');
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
        
        // Set page Meta-Tags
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
        $topmenu = $menu->ToolbarMenu();

        // If a plugin has other elements to put in the menu: put them
        if ($ptopmenu)
            $temp['view:toolbarmenu'] = str_replace('{plugin:menu:top}', $ptopmenu, $topmenu);
        else
            $temp['view:toolbarmenu'] = str_replace('{plugin:menu:top}', '', $topmenu);

        // Set page left menu
        $basemenu = $menu->PageMenu();

        // If a plugin has other elements to put in the menu: put them
        if ($pbasemenu)
            $temp['view:pagemenu'] = str_replace('{plugin:menu:left}', $pbasemenu, $basemenu);
        else
            $temp['view:pagemenu'] = str_replace('{plugin:menu:left}', '', $basemenu);

        // Set the expiration time (default is one week)
        if (isset($view_loaded->time_expire))
            $time_expire = $view_loaded->time_expire;
        else
            $time_expire = ( 3600 * 24 * 7 );

        // Set page content and save in the cache
        if ($view_loaded->is_cachable && !$this->ct_session->isLogged($this->ct_db))
        {
            $cachenamefile = $this->basedir.'/public/cache/xhtml/'.sha1($this->lang.'/'.getURLbyTags($this->page));
            if ( (file_exists($cachenamefile) && filemtime($cachenamefile) < time() - $time_expire) || !file_exists($cachenamefile))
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