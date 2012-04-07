<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2011 Erwan Briand <erwan@codingteam.net>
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
        $title = i18n('File manager - Admin - Administration');
        $this->metatags = array('title' => $title);

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator',
                          $this->ct_session, $this->error, $this->ct_db);

        // Delete a file
        if (isset($this->page[4]) && $this->page[4] == 'delete')
        {
            $request_ = '/';
            $request = '/';
            $i = 0;
            foreach ($this->page as $arg)
            {
                if ($i > 4 && !empty($arg) && $i != (count($this->page) -1))
                    $request_ .= $arg.( ((count($this->page) - 1) > $i) ? '/'
                                        : '');

                if ($i > 4 && !empty($arg))
                    $request .= $arg.( ((count($this->page) - 1) > $i) ? '/'
                                       : '');

                $i ++;
            }

            $file = CT_BASEDIR.'/public'.urldecode($request);

            if (is_file($file) && is_writable($file))
                unlink($file);

            Header('Location: '.CT_BASEURL.'admin/admin/filemanager'.$request_);
            exit();
        }
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'admin-filemanager.tpl';

        $construct['locationbar'] = array();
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

                $ar = array('is_current' => (((count($place) - 1) == $i) ?
                                            TRUE : FALSE),
                            'place' => $argstr,
                            'name' => htmlspecialchars($arg));
                array_push($construct['locationbar'], $ar);
            }
            $i ++;
        }



        if (!isset($this->page[4]))
        {
            $dir = CT_BASEDIR.'/public';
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

            $dir = CT_BASEDIR.'/public'.$request;
        }

        if (!is_dir($dir))
        {
            $file = mb_substr($dir, 0, (mb_strlen($dir) - 1));
            Header('Content-Type: application/force-download');
            Header('Content-type: text/plain');
            Header('Content-Disposition: attachment; filename="'.
                                                  htmlspecialchars($file).'"');

            echo file_get_contents($file);
            exit();
        }

        $handle = opendir($dir);
        $dircontent = array();

        $folders_sort = array();
        $files_sort = array();

        while ($file = readdir($handle))
        {
            if (!in_array($file, array('.', '..', '.svn', 'svn', 'hg', 'git',
                                       'images', 'muclogs',
                                       'textview-func.js', 'textview-buttons.js',
                                       'fortunes-vote.js', 'timeline-hideshow.js',
                                       'projectadmins.js', 'notepad.js')))
            {
                if (is_dir(CT_BASEDIR.'/public'.$request.$file))
                {
                    array_push($folders_sort, $file);
                    $dircontent[$file] = array(
                               'type'   => 'dir',
                               'name'   => htmlspecialchars($file),
                               'place'  => $request.htmlspecialchars($file),
                               'size'   => '-',
                               'delete' => '-');
                }
                else
                {
                    array_push($files_sort, $file);
                    $dircontent[$file] = array(
                               'type'   => 'file',
                               'name'   => htmlspecialchars($file),
                               'place'  => $request.htmlspecialchars($file),
                               'size'   => format_size(filesize(CT_BASEDIR.
                                           '/public'.$request.$file)),
                               'delete' => '<a href="admin/admin/filemanager/'.
                                           'delete'.$request.
                                           htmlspecialchars($file).'">'.
                                           i18n('Delete').'</a>');
                }
            }
        }
        closedir($handle);

        natcasesort($folders_sort);
        natcasesort($files_sort);

        $construct['filelist'] = array();

        foreach ($folders_sort as $item)
            array_push($construct['filelist'], $dircontent[$item]);

        foreach ($files_sort as $item)
            array_push($construct['filelist'], $dircontent[$item]);

        return $construct;
    }
}
?>