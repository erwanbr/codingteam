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

class View {
    private $session, $db, $page, $error, $langlist, $lang;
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
        
        $this->maincontent = '';

        // Meta tags
        $this->metatags = array('title'       => i18n('Modules - Admin - Administration'),
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator', $this->ct_session, $this->error, $this->ct_db);

        global $basedir;
        global $baseurl;

        // Enable or disable a module
        if (isset($this->page[4]) && $this->page[4] == 'enmod' && !empty($this->page[5]))
        {
            if (!empty($_SERVER['HTTP_REFERER']) && $baseurl.'admin/admin/modules' != $_SERVER['HTTP_REFERER'])
                exit('Error.');

            $file = $basedir.'/inc/modules/'.$this->page[5].'/infos.xml';

            if (is_file($file) && is_writable($file))
            {
                // Change the active attribute
                $module_xml = simplexml_load_file($file);
                $module_xml['active'] = 'TRUE';

                file_put_contents($file, $module_xml->asXML());

                // Load SQL dependencies
                if (isset($module_xml->dependencies->sql['import']))
                {
                    $sql = file_get_contents($basedir.'/inc/modules/'.$this->page[5].'/'.$module_xml->dependencies->sql['import']);

                    // Execute them
                    $rs = $this->ct_db->dbclass->prepare($sql);
                    $rs->execute();
                }

                deleteCacheVersion('-'.$this->page[5], TRUE);
                Header('Location: '.$baseurl.'admin/admin/modules');
            }
            else
                $this->error->displayError(i18n("The configuration file for this module doesn't exists or is not writable."), 0);
        }
        elseif (isset($this->page[4]) && $this->page[4] == 'dismod' && !empty($this->page[5]))
        {
            if (!empty($_SERVER['HTTP_REFERER']) && $baseurl.'admin/admin/modules' != $_SERVER['HTTP_REFERER'])
                exit('Error.');

            if (in_array($this->page[5], array('users', 'index', 'projects', 'project')))
                $this->error->displayError(i18n('This module cannot be disabled.'), 0);

            $file = $basedir.'/inc/modules/'.$this->page[5].'/infos.xml';

            if (is_file($file) && is_writable($file))
            {
                // Change the active attribute
                $module_xml = simplexml_load_file($file);
                $module_xml['active'] = 'FALSE';

                file_put_contents($file, $module_xml->asXML());

                deleteCacheVersion('-'.$this->page[5], TRUE);
                Header('Location: '.$baseurl.'admin/admin/modules');
            }
            else
                $this->error->displayError(i18n("The configuration file for this module doesn't exists or is not writable."), 0);
        }

        // Enable or disable views
        if (isset($this->page[4]) && $this->page[4] == 'enview' && !empty($this->page[5]) && !empty($this->page[6]))
        {
            if (!empty($_SERVER['HTTP_REFERER']) && $baseurl.'admin/admin/modules/confmod/'.$this->page[5] != $_SERVER['HTTP_REFERER'])
                exit('Error.');

            $file = $basedir.'/inc/modules/'.$this->page[5].'/infos.xml';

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
                Header('Location: '.$baseurl.'admin/admin/modules/confmod/'.$this->page[5]);
            }
            else
                $this->error->displayError(i18n("The configuration file for this module doesn't exists or is not writable."), 0);
        }
        elseif (isset($this->page[4]) && $this->page[4] == 'disview' && !empty($this->page[5]) && !empty($this->page[6]))
        {
            if (!empty($_SERVER['HTTP_REFERER']) && $baseurl.'admin/admin/modules/confmod/'.$this->page[5] != $_SERVER['HTTP_REFERER'])
                exit('Error.');

            if ($this->page[6] == 'default')
                $this->error->displayError(i18n('This view cannot be disabled.'), 0);

            $file = $basedir.'/inc/modules/'.$this->page[5].'/infos.xml';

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
                Header('Location: '.$baseurl.'admin/admin/modules/confmod/'.$this->page[5]);
            }
            else
                $this->error->displayError(i18n("The configuration file for this module doesn't exists or is not writable."), 0);
        }
    }

    function treatForms()
    {
    }

    function showPage()
    {

        if (isset($this->page[4]) && $this->page[4] == 'confmod' && !empty($this->page[5]))
        {
            global $basedir;
            $xmlfile = $basedir.'/inc/modules/'.$this->page[5].'/infos.xml';

            if (is_file($xmlfile))
            {
                $module_xml = simplexml_load_file($xmlfile);

                $name = $module_xml->name->attributes();

                $this->maincontent .= '<h1>'.i18n('Modules').'</h1>
                <h2>'.htmlspecialchars($name['name']).'</h2>
                <p style="border-bottom: 1px #ccc solid;margin-bottom: 10px;padding-bottom: 5px;">
                  <em>'.htmlspecialchars($module_xml->description).'</em>
                </p>
                <table style="margin-bottom: 20px;width: 100%;">
                 <thead>
                  <tr>
                   <th colspan="2">'.i18n('Name').'</th>
                   <th style="width: 15%;">'.i18n('Actions').'</th>
                  </tr>
                 </thead>
                 <tbody>';

                $i = -1;
                foreach ($module_xml->views->view as $view)
                {
                    if ($view['active'] == 'TRUE')
                    {
                        $color = '#C1FFC1';
                        $link = '<a href="admin/admin/modules/disview/'.htmlspecialchars($this->page[5]).'/'.htmlspecialchars($view['name']).'">'.i18n('Disable').'</a>';
                    }
                    else
                    {
                        $color = '#EE9572';
                        $link = '<a href="admin/admin/modules/enview/'.htmlspecialchars($this->page[5]).'/'.htmlspecialchars($view['name']).'">'.i18n('Enable').'</a>';
                    }

                    if ($i & 1)
                        $bg = '#fff';
                    else
                        $bg = '#f0f0f0';

                    $this->maincontent .= '<tr>
                    <td style="width: 15px;background: '.$color.';">&nbsp;</td>
                    <td style="background: '.$bg.';"><strong>'.htmlspecialchars($view['name']).'</strong></td>
                    <td style="background: '.$bg.';" class="center">'.( ($view['name'] == 'default') ? '-' : $link ).'</td>
                    </tr>';

                    $i ++;
                }

                $this->maincontent .= '</tbody>
                </table>';

            }
            else
                exit('Error.');
        }
        else
        {
            $this->maincontent .= '<h1>'.i18n('Modules').'</h1>
            <h2>'.i18n('Modules').'</h2>
            <table style="margin-bottom: 20px;width: 100%;">
             <thead>
              <tr>
               <th style="width: 20%;" colspan="2">'.i18n('Name').'</th>
               <th>'.i18n('Informations').'</th>
               <th style="width: 15%;">'.i18n('Actions').'</th>
              </tr>
             </thead>
             <tbody>';

            $i = -1;
            global $basedir;
            $modulesdir = opendir($basedir.'/inc/modules/');
            while ($module = readdir($modulesdir))
            {
                $xmlfile = $basedir.'/inc/modules/'.$module.'/infos.xml';

                if (is_file($xmlfile))
                {
                    $module_xml = simplexml_load_file($xmlfile);

                    $is_active = $module_xml->attributes();
                    $name = $module_xml->name->attributes();
                    $author = $module_xml->author->attributes();

                    if ($is_active == 'TRUE')
                    {
                        $color = '#C1FFC1';
                        $link = '<a href="admin/admin/modules/dismod/'.$module.'">'.i18n('Disable').'</a>';
                    }
                    else
                    {
                        $color = '#EE9572';
                        $link = '<a href="admin/admin/modules/enmod/'.$module.'">'.i18n('Enable').'</a>';
                    }

                    if ($i & 1)
                        $bg = '#fff';
                    else
                        $bg = '#f0f0f0';

                    $this->maincontent .= '<tr>
                    <td style="width: 5px;background: '.$color.';">&nbsp;</td>
                    <td style="background: '.$bg.';"><a href="admin/admin/modules/confmod/'.$module.'"><strong>'.htmlspecialchars($name['name']).'</strong></a></td>
                    <td style="background: '.$bg.';"><em>'.htmlspecialchars($module_xml->description).'</em></td>
                    <td style="background: '.$bg.';" class="center">'.( (in_array($module, array('users', 'index', 'projects', 'project'))) ? '-' : $link ).'</td>
                    </tr>';

                    $i ++;
                }
            }

            $this->maincontent .= '</tbody>
            </table>';
        }

        return $this->maincontent;
    }
}
?>