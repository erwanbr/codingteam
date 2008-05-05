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
        $this->metatags = array('title'       => _('Modules - Admin - Administration'),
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

                Header('Location: '.$baseurl.'admin/admin/modules');
            }
            else
                $this->error->displayError(_("The configuration file for this module doesn't exists or is not writable."), 0);
        }
        elseif (isset($this->page[4]) && $this->page[4] == 'dismod' && !empty($this->page[5]))
        {
            if (in_array($this->page[5], array('users', 'index', 'projects', 'project')))
                $this->error->displayError(_('This module cannot be disabled.'), 0);

            $file = $basedir.'/inc/modules/'.$this->page[5].'/infos.xml';

            if (is_file($file) && is_writable($file))
            {
                // Change the active attribute
                $module_xml = simplexml_load_file($file);
                $module_xml['active'] = 'FALSE';

                file_put_contents($file, $module_xml->asXML());

                Header('Location: '.$baseurl.'admin/admin/modules');
            }
            else
                $this->error->displayError(_("The configuration file for this modules doesn't exists or is not writable."), 0);
        }

        // Enable or disable views
        if (isset($this->page[4]) && $this->page[4] == 'enview' && !empty($this->page[5]) && !empty($this->page[6]))
        {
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

                Header('Location: '.$baseurl.'admin/admin/modules/confmod/'.$this->page[5]);
            }
            else
                $this->error->displayError(_("The configuration file for this module doesn't exists or is not writable."), 0);
        }
        elseif (isset($this->page[4]) && $this->page[4] == 'disview' && !empty($this->page[5]) && !empty($this->page[6]))
        {
            if ($this->page[6] == 'default')
                $this->error->displayError(_('This view cannot be disabled.'), 0);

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

                Header('Location: '.$baseurl.'admin/admin/modules/confmod/'.$this->page[5]);
            }
            else
                $this->error->displayError(_("The configuration file for this modules doesn't exists or is not writable."), 0);
        }
    }

    function treatForms()
    {
        if (!empty($_FILES))
        {
            global $basedir;
            $modules_dir = $basedir.'/inc/modules/';
            $tmp_file = $_FILES['pluginfile']['tmp_name'];

            if(!is_uploaded_file($tmp_file))
                $this->form_error = _('File not found.');

            if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['modulefile']['name']))
                exit('Error: Unidentified error occurred.');

            if ($_FILES['modulefile']['type'] == 'application/x-zip')
                exit('Error: Unidentified error occurred.');

            $filename = strtolower($_FILES['modulefile']['name']);

            if(!move_uploaded_file($tmp_file, $modules_dir.$filename))
                $this->error->displayError(_('Error when trying to upload file.'), 0);

            if (mime_content_type($modules_dir.$filename) != 'application/x-zip')
            {
                unlink($modules_dir.$filename);
                exit('Error: Unidentified error occurred.');
            }

            $zip = new ZipArchive;
            if ($zip->open($modules_dir.$filename))
            {
                $zip->extractTo($modules_dir);
                $zip->close();
                unlink($modules_dir.$filename);

                global $baseurl;
                Header('Location: '.$baseurl.'admin/admin/modules');
            }
        }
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
                $author = $module_xml->author->attributes();

                $this->maincontent .= '<h1>'._('Modules').'</h1>
                <h2>'.htmlspecialchars($name['name']).' '.htmlspecialchars($name['version']).'</h2>
                <p style="border-bottom: 1px #ccc solid;margin-bottom: 10px;padding-bottom: 5px;">
                  <em>'.htmlspecialchars($module_xml->description).'</em><br />
                  <strong>'.htmlspecialchars($author['author']).'</strong> -
                  <a href="'.htmlspecialchars($author['url']).'">[url]</a> -
                  <a href="mailto:'.htmlspecialchars($author['mail']).'">[mail]</a>
                </p>
                <table style="margin-bottom: 20px;width: 100%;">
                 <thead>
                  <tr>
                   <th colspan="2">'._('Name').'</th>
                   <th style="width: 15%;">'._('Actions').'</th>
                  </tr>
                 </thead>
                 <tbody>';

                $i = -1;
                foreach ($module_xml->views->view as $view)
                {
                    if ($view['active'] == 'TRUE')
                    {
                        $color = '#C1FFC1';
                        $link = '<a href="admin/admin/modules/disview/'.htmlspecialchars($this->page[5]).'/'.htmlspecialchars($view['name']).'">'._('Disable').'</a>';
                    }
                    else
                    {
                        $color = '#EE9572';
                        $link = '<a href="admin/admin/modules/enview/'.htmlspecialchars($this->page[5]).'/'.htmlspecialchars($view['name']).'">'._('Enable').'</a>';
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
            $this->maincontent .= '<h1>'._('Modules').'</h1>
            <h2>'._('Modules').'</h2>
            <table style="margin-bottom: 20px;width: 100%;">
             <thead>
              <tr>
               <th style="width: 20%;" colspan="2">'._('Name').'</th>
               <th>'._('Informations').'</th>
               <th style="width: 15%;">'._('Actions').'</th>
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
                        $link = '<a href="admin/admin/modules/dismod/'.$module.'">'._('Disable').'</a>';
                    }
                    else
                    {
                        $color = '#EE9572';
                        $link = '<a href="admin/admin/modules/enmod/'.$module.'">'._('Enable').'</a>';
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



            $this->maincontent .= '<div style="border-top: 1px #8e8e8e solid;background: #f4f4f4;padding: 5px;">
            <strong>'._('Upload a module:').'</strong><br />
              <form action="'.getURLbyTags($this->page).'" method="post" enctype="multipart/form-data">
                <p>
                  <em>'._('Select the *.zip file of the module you want to install (the compressed file must content a directory).').'</em><br />
                    <input type="file" name="modulefile" style="margin-right: 30px;" />
                    <input type="submit" class="submit" value="'._('Install').'" />
                </p>
              </form>
            </div>';

        }

        return $this->maincontent;
    }
}
?>