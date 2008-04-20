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
    public $is_cachable, $metatags, $maincontent;
    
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
        
        // Cache activation
        $this->is_cachable = FALSE;

        // Meta tags
        $this->metatags = array('title'       => _('Plugins - Admin - Administration'),
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator', $this->ct_session, $this->error, $this->ct_db);

        // Enable or disable a plugin
        global $basedir;
        global $baseurl;

        if (isset($this->page[4]) && $this->page[4] == 'enable' && !empty($this->page[5]))
        {
            $file = $basedir.'/inc/plugins/'.$this->page[5].'/infos.xml';

            if (is_file($file) && is_writable($file))
            {
                // Change the active attribute
                $plugin_xml = simplexml_load_file($file);
                $plugin_xml['active'] = 'TRUE';

                file_put_contents($file, $plugin_xml->asXML());

                // Load SQL dependencies
                if (isset($plugin_xml->dependencies->sql['import']))
                    $sql = file_get_contents($basedir.'/inc/plugins/'.$this->page[5].'/'.$plugin_xml->dependencies->sql['import']);

                // Execute them
                $rs = $this->ct_db->dbclass->prepare($sql);
                $rs->execute();

                Header('Location: '.$baseurl.'admin/admin/plugins');
            }
            else
                $this->error->displayError(_("The configuration file for this plugin doesn't exists or is not writable."), 0);
        }
        elseif (isset($this->page[4]) && $this->page[4] == 'disable' && !empty($this->page[5]))
        {
            $file = $basedir.'/inc/plugins/'.$this->page[5].'/infos.xml';

            if (is_file($file) && is_writable($file))
            {
                // Change the active attribute
                $plugin_xml = simplexml_load_file($file);
                $plugin_xml['active'] = 'FALSE';

                file_put_contents($file, $plugin_xml->asXML());

                Header('Location: '.$baseurl.'admin/admin/plugins');
            }
            else
                $this->error->displayError(_("The configuration file for this plugin doesn't exists or is not writable."), 0);
        }
    }

    function treatForms()
    {
    }

    function showPage()
    {
        $this->maincontent .= '<h1>'._('Plugins').'</h1>
        <h2>'._('Available plugins').'</h2>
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
        $pluginsdir = opendir($basedir.'/inc/plugins/');
        while ($plugin = readdir($pluginsdir))
        {
            $xmlfile = $basedir.'/inc/plugins/'.$plugin.'/infos.xml';

            if (is_file($xmlfile))
            {
                $plugin_xml = simplexml_load_file($xmlfile);

                $is_active = $plugin_xml->attributes();
                $name = $plugin_xml->name->attributes();
                $author = $plugin_xml->author->attributes();

                if ($is_active == 'TRUE')
                {
                    $color = '#C1FFC1';
                    $link = '<a href="admin/admin/plugins/disable/'.$plugin.'">'._('Disable').'</a>';
                }
                else
                {
                    $color = '#EE9572';
                    $link = '<a href="admin/admin/plugins/enable/'.$plugin.'">'._('Enable').'</a>';
                }

                if ($i & 1)
                    $bg = '#fff';
                else
                    $bg = '#f0f0f0';

                $this->maincontent .= '<tr>
                <td style="width: 5px;background: '.$color.';">&nbsp;</td>
                <td style="background: '.$bg.';"><strong>'.htmlspecialchars($name['name']).'</strong> '.htmlspecialchars($name['version']).'</td>
                <td style="background: '.$bg.';"><em>'.htmlspecialchars($plugin_xml->description).'</em></td>
                <td style="background: '.$bg.';" class="center">'.$link.'</td>
                </tr>';

                $i ++;
            }
        }

        $this->maincontent .= '</tbody>
        </table>';


        return $this->maincontent;
    }
}
?>