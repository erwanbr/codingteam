<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2014 Erwan Briand <erwan@codingteam.net>
//
//   This program is free software: you can redistribute it and/or modify it
//   under the terms of the GNU Affero General Public License as published by
//   the Free Software Foundation, version 3 only.
//
//   This program is distributed in the hope that it will be useful, but
//   WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY
//   or FITNESS FOR A PARTICULAR PURPOSE. See the GNU Affero General Public
//   License for more details.
//
//   You should have received a copy of the GNU Affero General Public License
//   along with this program. If not, see <http://www.gnu.org/licenses/>.

class View {
    private $ct_session, $ct_db, $page, $error, $langlist, $lang;
    public $metatags, $maincontent;
    
    function __construct($session, $db, $page, $error, $langlist, $lang)
    {
        // Variables
        $this->ct_session = $session;
        $this->ct_db = $db;
        $this->page = $page;
        $this->error = $error;
        $this->langlist = $langlist;
        $this->lang = $lang;

        // Meta tags
        $title = i18n('Modules - Admin - Administration');
        $this->metatags = array('title' => $title);

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator',
                          $this->ct_session, $this->error, $this->ct_db);

        // Enable or disable a module
        if (isset($this->page[4]) && $this->page[4] == 'enmod' &&
            !empty($this->page[5]))
        {
            if (!empty($_SERVER['HTTP_REFERER']) && CT_BASEURL.
                'admin/admin/modules' != $_SERVER['HTTP_REFERER'])
                exit('Error.');

            $file = CT_BASEDIR.'/inc/modules/'.$this->page[5].'/infos.xml';

            if (is_file($file) && is_writable($file))
            {
                // Change the active attribute
                $module_xml = simplexml_load_file($file);
                $module_xml['active'] = 'TRUE';

                file_put_contents($file, $module_xml->asXML());

                // Load SQL dependencies
                if (isset($module_xml->dependencies->sql['import']))
                {
                    $sql = file_get_contents(CT_BASEDIR.'/inc/modules/'.
                           $this->page[5].'/'.
                           $module_xml->dependencies->sql['import']);

                    // Execute them, one statement at a time: the database
                    // connection refuses several statements in one request.
                    foreach (preg_split('/;\s*$/m', $sql) as $statement)
                        if (trim(preg_replace('/^\s*--.*$/m', '', $statement)) != '')
                            $this->ct_db->dbclass->exec($statement);
                }

                deleteCacheVersion('-'.$this->page[5], TRUE);
                Header('Location: '.CT_BASEURL.'admin/admin/modules');
            }
            else
                $this->error->displayError(i18n("The configuration file for ".
                        "this module doesn't exists or is not writable."), 0);
        }
        elseif (isset($this->page[4]) && $this->page[4] == 'dismod' &&
                !empty($this->page[5]))
        {
            if (!empty($_SERVER['HTTP_REFERER']) && CT_BASEURL.
                'admin/admin/modules' != $_SERVER['HTTP_REFERER'])
                exit('Error.');

            if (in_array($this->page[5], array('users', 'index',
                                               'projects', 'project')))
                $this->error->displayError(i18n('This module cannot be disabled.'), 0);

            $file = CT_BASEDIR.'/inc/modules/'.$this->page[5].'/infos.xml';

            if (is_file($file) && is_writable($file))
            {
                // Change the active attribute
                $module_xml = simplexml_load_file($file);
                $module_xml['active'] = 'FALSE';

                file_put_contents($file, $module_xml->asXML());

                deleteCacheVersion('-'.$this->page[5], TRUE);
                Header('Location: '.CT_BASEURL.'admin/admin/modules');
            }
            else
                $this->error->displayError(i18n("The configuration file for ".
                        "this module doesn't exists or is not writable."), 0);
        }

        // Enable or disable views
        if (isset($this->page[4]) && $this->page[4] == 'enview' &&
            !empty($this->page[5]) && !empty($this->page[6]))
        {
            if (!empty($_SERVER['HTTP_REFERER']) && CT_BASEURL.
                'admin/admin/modules/confmod/'.
                $this->page[5] != $_SERVER['HTTP_REFERER'])
                exit('Error.');

            $file = CT_BASEDIR.'/inc/modules/'.$this->page[5].'/infos.xml';

            if (is_file($file) && is_writable($file))
            {
                $view_xml = simplexml_load_file($file);
                foreach ($view_xml->views->view as $view)
                {
                    if ($view['name'] == $this->page[6])
                    {
                        $view['active'] = 'TRUE';
                    }
                }
                file_put_contents($file, $view_xml->asXML());

                deleteCacheVersion('-'.$this->page[5], TRUE);
                Header('Location: '.CT_BASEURL.'admin/admin/modules/confmod/'.
                                  $this->page[5]);
            }
            else
                $this->error->displayError(i18n("The configuration file for ".
                        "this module doesn't exists or is not writable."), 0);
        }
        elseif (isset($this->page[4]) && $this->page[4] == 'disview' &&
                !empty($this->page[5]) && !empty($this->page[6]))
        {
            if (!empty($_SERVER['HTTP_REFERER']) && CT_BASEURL.
                'admin/admin/modules/confmod/'.
                $this->page[5] != $_SERVER['HTTP_REFERER'])
                exit('Error.');

            if ($this->page[6] == 'default')
                $this->error->displayError(i18n('This view cannot be disabled.'), 0);

            $file = CT_BASEDIR.'/inc/modules/'.$this->page[5].'/infos.xml';

            if (is_file($file) && is_writable($file))
            {
                $view_xml = simplexml_load_file($file);
                foreach ($view_xml->views->view as $view)
                {
                    if ($view['name'] == $this->page[6])
                    {
                        $view['active'] = 'FALSE';
                    }
                }
                file_put_contents($file, $view_xml->asXML());

                deleteCacheVersion('-'.$this->page[5], TRUE);
                Header('Location: '.CT_BASEURL.'admin/admin/modules/confmod/'.
                                  $this->page[5]);
            }
            else
                $this->error->displayError(i18n("The configuration file for ".
                        "this module doesn't exists or is not writable."), 0);
        }
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct = array();

        if (isset($this->page[4]) && $this->page[4] == 'confmod' &&
            !empty($this->page[5]))
        {
            $xmlfile = CT_BASEDIR.'/inc/modules/'.$this->page[5].'/infos.xml';

            if (is_file($xmlfile))
            {
                $construct['__tpl__'] = 'admin-modules-show.tpl';

                $module_xml = simplexml_load_file($xmlfile);
                $name = $module_xml->name->attributes();

                $construct['module_name'] = htmlspecialchars($name['name']);
                $construct['module_desc'] = htmlspecialchars($module_xml->description);
                $construct['module_dir'] = htmlspecialchars($this->page[5]);
                $construct['module_active'] = ($module_xml['active'] == 'TRUE');

                $construct['module_views'] = array();
                foreach ($module_xml->views->view as $view)
                {
                    if ($view['active'] == 'TRUE')
                    {
                        $bool = TRUE;
                        $link = '<a href="admin/admin/modules/disview/'.
                                htmlspecialchars($this->page[5]).'/'.
                                htmlspecialchars($view['name']).'">'.
                                i18n('Disable').'</a>';
                    }
                    else
                    {
                        $bool = FALSE;
                        $link = '<a href="admin/admin/modules/enview/'.
                                htmlspecialchars($this->page[5]).'/'.
                                htmlspecialchars($view['name']).'">'.
                                i18n('Enable').'</a>';
                    }

                    array_push($construct['module_views'],
                               array('name' => htmlspecialchars($view['name']),
                                     'is_active' => $bool,
                                     'link' => $link));
                }

                sort($construct['module_views']);
            }
            else
                exit('Error.');
        }
        else
        {
            $construct['__tpl__'] = 'admin-modules-list.tpl';
            $construct['modules'] = array();

            $modulesdir = opendir(CT_BASEDIR.'/inc/modules/');
            while ($module = readdir($modulesdir))
            {
                $xmlfile = CT_BASEDIR.'/inc/modules/'.$module.'/infos.xml';

                if (is_file($xmlfile))
                {
                    $module_xml = simplexml_load_file($xmlfile);

                    $is_active = $module_xml->attributes();
                    $name = htmlspecialchars($module_xml->name->attributes());
                    $desc = htmlspecialchars($module_xml->description);

                    if ($is_active == 'TRUE')
                        $bl = TRUE;
                    else
                        $bl = FALSE;

                    if (!in_array($module, array('users', 'index',
                                                 'projects', 'project')))
                        if ($bl)
                            $link = '<a href="admin/admin/modules/dismod/'.
                                    $module.'">'.i18n('Disable').'</a>';
                        else
                            $link = '<a href="admin/admin/modules/enmod/'.
                                    $module.'">'.i18n('Enable').'</a>';
                    else
                        $link = '-';

                    $views = 0;
                    $views_on = 0;
                    if (isset($module_xml->views->view))
                        foreach ($module_xml->views->view as $view)
                        {
                            $views ++;
                            if ($view['active'] == 'TRUE')
                                $views_on ++;
                        }

                    array_push($construct['modules'], array('is_active' => $bl,
                                                            'name' => $name,
                                                            'desc' => $desc,
                                                            'mod' => $module,
                                                            'link' => $link,
                                                            'locked' => in_array($module, array('users', 'index', 'projects', 'project')),
                                                            'views' => $views,
                                                            'views_on' => $views_on));
                }
            }

            sort($construct['modules']);
        }

        return $construct;
    }
}
?>