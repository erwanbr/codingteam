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
        $this->metatags = array('title'       => i18n('File manager - Admin - Administration'),
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator', $this->ct_session, $this->error, $this->ct_db);

        // Delete a file
        if ($this->page[4] == 'delete')
        {
            $request_ = '/';
            $request = '/';
            $i = 0;
            foreach ($this->page as $arg)
            {
                if ($i > 4 && !empty($arg) && $i != (count($this->page) -1))
                    $request_ .= $arg.( ((count($this->page) - 1) > $i) ? '/' : '');

                if ($i > 4 && !empty($arg))
                    $request .= $arg.( ((count($this->page) - 1) > $i) ? '/' : '');

                $i ++;
            }

            global $basedir;
            $file = $basedir.'/public'.$request;

            if (is_file($file) && is_writable($file))
                unlink($file);

            global $baseurl;
            Header('Location: '.$baseurl.'admin/admin/filemanager'.$request_);
            exit();
        }
    }

    function treatForms()
    {
    }

    function showPage()
    {
        $this->maincontent .= '<h1>'.i18n('File manager').'</h1>
        <p style="margin-bottom: 20px;">'.i18n('This feature allows you to manage files uploaded and stored in cache.').'</p>
        <div class="fstree"><ul>';

        $place_ = array('public');
        $a = 1;
        for($i=4; $i<count($this->page); $i++)
        {
            $place_[$a] = $this->page[$i];
            $a ++;
        }

        $place = array();
        foreach ($place_ as $pl)
            if (!empty($pl))
                array_push($place, $pl);

        $i = 0;
        foreach ($place as $arg)
        {
            if (!empty($arg))
            {
                $argstr = '/';
                $a = 0;
                foreach ($place as $argst)
                {
                    if (!empty($argst) && $a < ($i + 1) && $argst != 'public')
                        $argstr .= $argst.( ($i > $a) ? '/' : '');

                    $a ++;
                }
                if ($argstr == '/public')
                    $argstr = '';

                $this->maincontent .= '<li class="dir'.( ((count($place) - 1) == $i) ? ' current' : '').'"><a href="admin/admin/filemanager'.$argstr.'"><strong>'.htmlspecialchars($arg).'</strong></a></li>';
            }
            $i ++;
        }

        $this->maincontent .= '</ul></div>
        <table style="width: 100%;">
        <thead><tr>
        <th colspan="2">'.i18n('File name').'</th>
        <th style="width: 10%;">'.i18n('Size').'</th>
        <th style="width: 10%;" class="current-th">'.i18n('Options').'</th>
        </tr></thead>
        <tbody>';

        global $basedir;
        if (!isset($this->page[4]))
        {
            $dir = $basedir.'/public';
            $request = '/';
        }
        else
        {
            $request = '/';
            $i = 0;
            foreach ($this->page as $arg)
            {
                if ($i > 3 && !empty($arg))
                    $request .= $arg.'/';

                $i ++;
            }

            $dir = $basedir.'/public'.$request;
        }

        if (!is_dir($dir))
        {
            Header('Content-Type: application/force-download');
            Header('Content-type: text/plain');
			Header('Content-Disposition: attachment; filename="'.htmlspecialchars($dir).'"');
    
            echo file_get_contents($dir);
            exit();
        }

        $handle = opendir($dir);

        $i = 0;
        while ($file = readdir($handle))
        {
            if (!in_array($file, array('.', '..', '.svn', 'svn', 'images', 'www-website', 'muclogs', 'functions.js', 'csshover.htc')))
            {

                if ($i & 1)
                    $color = '#f0f0f0';
                else
                    $color = '#fff';

                if (is_dir($basedir.'/public'.$request.$file))
                {
                    $this->maincontent .= '<tr>
                    <td style="background:'.$color.';width: 16px;"><img src="public/images/icons/places/folder.png" alt="dir" /></td>
                    <td style="background:'.$color.';"><a href="admin/admin/filemanager'.$request.htmlspecialchars($file).'">'.htmlspecialchars($file).'</a></td>
                    <td style="background:'.$color.';" class="center">-</td>
                    <td style="background:'.$color.';" class="current-td center">-</td>
                    </tr>';
                }
                else
                {
                    $this->maincontent .= '<tr>
                    <td style="background:'.$color.';width: 16px;"><img src="public/images/icons/places/file.png" alt="dir" /></td>
                    <td style="background:'.$color.';"><a href="admin/admin/filemanager'.$request.htmlspecialchars($file).'">'.htmlspecialchars($file).'</a></td>
                    <td style="background:'.$color.';" class="center">'.format_size(filesize($basedir.'/public'.$request.$file)).'</td>
                    <td style="background:'.$color.';" class="current-td center"><a href="admin/admin/filemanager/delete'.$request.htmlspecialchars($file).'">'.i18n('Delete').'</a></td>
                    </tr>';
                }

                $i ++;
            }
        }

        closedir($handle);

        $this->maincontent .= '</tbody>
        </table>';

        return $this->maincontent;
    }
}
?>
