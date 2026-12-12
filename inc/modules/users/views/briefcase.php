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
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $content,
           $files,
           $folder,
           $form_error,
           $nickname,
           $quota,
           $size;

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

        // Security
        if (!$this->ct_session->isLogged())
            $this->error->displayError(i18n('Please log-in…'), 0);

        // Create user directory
        $user = getUser($_SESSION['id'], $this->ct_db);
        $this->nickname = htmlspecialchars($user->getNickname());
        $this->folder = CT_BASEDIR.'/public/upload/briefcase/'.$this->nickname;

        if (!file_exists($this->folder))
            mkdir($this->folder, 0755, TRUE);

        // Preferences
        $cfg = getClass('config', $this->ct_db);
        $this->quota = (int)$cfg->get('global', 'briefcase-max');

        $this->walk();

        // Meta tags
        $this->metatags = array('title' => i18n('Briefcase'),
                                'javascript' => 'public/briefcase.js');
    }


    /**
     * Read the files of the briefcase, the latest first
     */
    private function walk()
    {
        $this->content = array();
        $this->size = 0;
        $this->files = 0;

        foreach (scandir($this->folder) as $file)
        {
            $f = $this->folder.'/'.$file;
            if (in_array($file, array('.', '..')) || !is_file($f))
                continue;

            $s = filesize($f);
            $this->size += $s;
            $this->files ++;
            $this->content[] = array('name'  => $file,
                                     'size'  => $s,
                                     'mtime' => filemtime($f),
                                     'link'  => 'users/briefcase/'.$this->nickname.'/'.rawurlencode($file));
        }

        usort($this->content, function ($a, $b) {
            return ($b['mtime'] <=> $a['mtime']) ?: strnatcasecmp($a['name'], $b['name']);
        });
    }


    /**
     * The largest file PHP accepts, in bytes
     */
    static function maxUpload()
    {
        $max = PHP_INT_MAX;
        foreach (array('upload_max_filesize', 'post_max_size') as $key)
        {
            $v = trim((string)ini_get($key));
            if ($v === '' || $v === '0')
                continue;
            $n = (float)$v;
            switch (strtolower(substr($v, -1)))
            {
                case 'g': $n *= 1024;
                case 'm': $n *= 1024;
                case 'k': $n *= 1024;
            }
            $max = min($max, (int)$n);
        }

        return $max;
    }

    function showFeed()
    {
    }


    /**
     * Answer the page's script, which sends the files one by one
     */
    private function answer($ok, $extra=array())
    {
        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') != 'XMLHttpRequest')
            return;

        Header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array_merge(array('ok' => $ok, 'error' => ($ok) ? '' : strip_tags((string)$this->form_error)), $extra));
        exit();
    }

    function treatForms()
    {
        $this->form_error = 0;
        $form_quota = $this->quota * 1000000;

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        // A file too large for PHP comes without any field
        if (($_SERVER['REQUEST_METHOD'] ?? '') == 'POST' && count($_POST) == 0 && count($_FILES) == 0 &&
            (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0)
        {
            $this->form_error = i18n('This file is too large: the limit is %(max)s.',
                                     array('max' => format_size(self::maxUpload())));
            $this->answer(FALSE);
            return;
        }

        if (isset($_POST['delete-file']))
        {
            $file = $this->ct_db->cleanentry($_POST['delete-file'], TRUE);

            // Only a file of this briefcase (no "../", no sub-directory)
            if ($file !== '' && $file === basename($file) &&
                $file != '.' && $file != '..' &&
                is_file($this->folder.'/'.$file))
                unlink($this->folder.'/'.$file);

            $this->walk();
            $this->answer(TRUE, array('size' => $this->size, 'files' => $this->files));
            Header('Location: '.CT_BASEURL.'users/briefcase');
            exit();
        }
        elseif (isset($_FILES['file_upload']) && is_array($_FILES['file_upload']['name']))
            exit('Error.');
        elseif (isset($_FILES['file_upload']))
        {
            $upload = $_FILES['file_upload'];
            $tmp_file = $upload['tmp_name'];
            $filename = mb_strtolower((string)$upload['name']);
            $content_dir = $this->folder.'/';

            if (in_array($upload['error'], array(UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE)))
                $this->form_error = i18n('This file is too large: the limit is %(max)s.',
                                         array('max' => format_size(self::maxUpload())));
            elseif ($upload['error'] == UPLOAD_ERR_NO_FILE || !is_uploaded_file($tmp_file))
                $this->form_error = i18n('File not found.');
            elseif (!is_safe_upload_name($upload['name']))
                $this->form_error = i18n('This kind of file can not be shared here.');
            elseif ($this->size + filesize($tmp_file) > $form_quota)
                $this->form_error = i18n('Your quota is exceeded.');
            elseif (file_exists($content_dir.$filename))
                $this->form_error = i18n('This file already exists!');
            elseif (!move_uploaded_file($tmp_file, $content_dir.$filename))
                $this->form_error = i18n('Error when trying to upload file.');

            if ($this->form_error)
            {
                $this->answer(FALSE);
                return;
            }

            $this->walk();
            $this->answer(TRUE, array('name'  => $filename,
                                      'link'  => CT_BASEURL.'users/briefcase/'.$this->nickname.'/'.rawurlencode($filename),
                                      'size'  => $this->size,
                                      'files' => $this->files));
            Header('Location: '.CT_BASEURL.'users/briefcase');
            exit();
        }
    }


    /**
     * The kind of a file, from its extension: an icon and a colour
     */
    private static function kind($name)
    {
        $ext = mb_strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $kinds = array('image'   => array('png', 'jpg', 'jpeg', 'gif', 'webp', 'bmp', 'ico', 'tif', 'tiff', 'avif'),
                       'archive' => array('zip', 'gz', 'tgz', 'bz2', 'xz', 'zst', '7z', 'rar', 'tar', 'deb', 'rpm'),
                       'pdf'     => array('pdf'),
                       'audio'   => array('mp3', 'ogg', 'oga', 'flac', 'wav', 'opus', 'm4a'),
                       'video'   => array('mp4', 'webm', 'mkv', 'ogv', 'avi', 'mov'),
                       'code'    => array('c', 'h', 'cpp', 'py', 'js', 'rb', 'rs', 'go', 'java', 'sh', 'pl', 'css', 'json', 'patch', 'diff', 'sql'),
                       'text'    => array('txt', 'md', 'rst', 'log', 'csv', 'odt', 'doc', 'docx', 'rtf'));
        $icons = array('image' => 'far fa-file-image', 'archive' => 'far fa-file-archive', 'pdf' => 'far fa-file-pdf',
                       'audio' => 'far fa-file-audio', 'video' => 'far fa-file-video', 'code' => 'far fa-file-code',
                       'text' => 'far fa-file-alt', 'other' => 'far fa-file');

        foreach ($kinds as $kind => $exts)
            if (in_array($ext, $exts))
                return array($kind, $icons[$kind], $ext);

        return array('other', $icons['other'], $ext);
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'briefcase.tpl';

        $quota = $this->quota * 1000000;
        $construct['form_error'] = $this->form_error;
        $construct['quota_bytes'] = $quota;
        $construct['size_bytes'] = $this->size;
        $construct['quota'] = $this->quota.' MB';
        $construct['used'] = format_size($this->size);
        $construct['free'] = format_size(max(0, $quota - $this->size));
        $construct['percent'] = ($quota > 0) ? min(100, round($this->size * 100 / $quota, 1)) : 0;
        $construct['max_upload'] = self::maxUpload();
        $construct['max_upload_h'] = format_size(self::maxUpload());
        $construct['nb'] = $this->files;
        $construct['base'] = CT_BASEURL;
        $construct['files'] = array();
        foreach ($this->content as $f)
        {
            list($kind, $icon, $ext) = self::kind($f['name']);
            $construct['files'][] = array('name'  => htmlspecialchars($f['name']),
                                          'link'  => $f['link'],
                                          'url'   => CT_BASEURL.$f['link'],
                                          'size'  => format_size($f['size']),
                                          'kind'  => $kind,
                                          'icon'  => $icon,
                                          'ext'   => htmlspecialchars(mb_strtoupper($ext)),
                                          'date'  => i18nDate(date('Y-m-d H:i:s', $f['mtime']), $this->lang, TRUE),
                                          'full'  => i18nDate(date('Y-m-d H:i:s', $f['mtime']), $this->lang),
                                          'image' => ($kind == 'image'));
        }

        return $construct;
    }
}
?>
