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

class Svnbrowser {
    public $name, $title, $meta, $tag, $lang, $uri, $UrlPastSvn;
    private $icons;

    function LoadIconsTypes()
    {
        $this->icons = array('html' => 'mimetypes/text-html.png',
                             'xhtml' => 'mimetypes/text-html.png',
                             'htm' => 'mimetypes/text-html.png',
                             'php' => 'mimetypes/text-html.png',
                             'php3' => 'mimetypes/text-html.png',
                             'php4' => 'mimetypes/text-html.png',
                             'php5' => 'mimetypes/text-html.png',
                             'php6' => 'mimetypes/text-html.png',
                             'py' => 'mimetypes/text-x-script.png',
                             'pl' => 'mimetypes/text-x-script.png',
                             'rb' => 'mimetypes/text-x-script.png',
                             'sh' => 'mimetypes/text-x-script.png',
                             'c' => 'mimetypes/text-x-script.png',
                             'cpp' => 'mimetypes/text-x-script.png',
                             'png' => 'mimetypes/image-x-generic.png',
                             'gif' => 'mimetypes/image-x-generic.png',
                             'jpg' => 'mimetypes/image-x-generic.png',
                             'jpeg' => 'mimetypes/image-x-generic.png',
                             'ico' => 'mimetypes/image-x-generic.png',
                             'sql' => 'mimetypes/text-x-generic-template.png',
                             'xml' => 'mimetypes/text-x-generic-template.png',
                             'xsd' => 'mimetypes/text-x-generic-template.png',
                             'cfg' => 'mimetypes/text-x-generic-template.png',
                             'htaccess' => 'mimetypes/text-x-generic-template.png',
                             'htpasswd' => 'mimetypes/text-x-generic-template.png',
                             'js' => 'mimetypes/text-x-generic-template.png',
                             'mp3' => 'mimetypes/audio-x-generic.png',
                             'ogg' => 'mimetypes/audio-x-generic.png',
                             'wav' => 'mimetypes/audio-x-generic.png',
                             'flac' => 'mimetypes/audio-x-generic.png',
                             'tar' => 'mimetypes/package-x-generic.png',
                             'gz' => 'mimetypes/package-x-generic.png',
                             'rar' => 'mimetypes/package-x-generic.png',
                             'zip' => 'mimetypes/package-x-generic.png',
                             'bz2' => 'mimetypes/package-x-generic.png',
                             'crt' => 'mimetypes/application-certificate.png',
                             'ssl' => 'mimetypes/application-certificate.png',
                             'pub' => 'mimetypes/application-certificate.png'
                            );

    }

    function getURL($type, $name, $uri)
    {
            return $uri.'/'.$name;
    }

    function getLocalDir($i, $tree)
    {
        while (isset($tree[$i]))
        {
            $dir .= $tree[$i].'/';
            $i++;
        }
        return $dir;
    }

    function GetFolders($base, $complete)
    {
        $i = $base;
        while (isset($complete[$i]))
        {
            $return .= '/'.$complete[$i];
            $i++;
        }
        return $return;
    }

    function getRepositories()
    {
        global $basedir;
        global $svn_subdomain;
        global $svn_location;

        $svnlist = array();
        $dir = $basedir.'/public/svn/';
        $svndir = opendir($dir);

        while ($repository = readdir($svndir))
            if ($repository != '.' && $repository != '..' && $repository != '.htaccess' && $repository != '.svn')
                $svnlist[$repository] = $svn_subdomain.$svn_location.$repository;

        return $svnlist;
    }

    function GetTitle($UrlPastSvn, $UrlToSvn, $ProjName, $rev, $is_file=FALSE)
    {
        $local = '';
        $ArrayPastSvn = explode('/',$UrlPastSvn);
        $nb = count($ArrayPastSvn);

        if (strstr($ArrayPastSvn[$nb - 1], '.'))
            $is_file = TRUE;

        $temp = '<div class="fstree"><ul>
        <li class="dir"><a href="'.$UrlToSvn;
        if ($rev != 0)
            $temp .= '/r'.$rev;        
        $temp .= '"><strong>/</strong></a></li>';

        for($i=1;$i<$nb;$i++)
        {
            $local .= '/'.$ArrayPastSvn[$i];
            if ($i!=1||!is_numeric(substr($ArrayPastSvn[1],1,strlen($ArrayPastSvn[1]))))
                $temp .= '<li class="'.( ($i == ($nb - 1) && $is_file) ? 'file' : 'dir' ).' '.( (($nb - 1) == $i) ? ' current' : '').'"><a href="'.$UrlToSvn.$local.'"><strong>'.$ArrayPastSvn[$i].'</strong></a></li>';
        }

        return $temp.'</ul></div>';
    }

    function getCommitInformations($UrlToSvn, $path, $info, $log, $rev, $revisions)
    {
        // Current commit informations
        $return = '<table style="width: 55%;margin-left: 10px;margin-bottom: 15px;" class="border_left border_right border_top border_bottom">
        <thead>
          <tr>
            <th colspan="2"><span style="float: right;"><a href="'.$UrlToSvn.'/log'.$path.'">'.i18n('Revision log').'</a></span>
            '.i18n('Information on the revision').'</th>
          </tr>
        </thead>
        <tbody>
          <tr class="background_table_first">
            <td style="width: 23%;">'.i18n('Revision:').'</td>
            <td>'.( ($rev == 0 && $rev != 'HEAD') ? 0 : $log['revision'].' <a href="'.$UrlToSvn.'/diff/'.($log['revision'] - 1).'/'.$info['revision'].$path.'">'.i18n('(differences)').'</a>').'</td>
          </tr>
          <tr class="background_table_second">
            <td style="width: 23%;">'.i18n('Author:').'</td>
            <td>'.( ($rev == 0 && $rev != 'HEAD') ? '-' : '<a href="users/show/'.htmlspecialchars($log['author']).'">'.htmlspecialchars($log['author']).'</a>' ).'</td>
          </tr>
          <tr class="background_table_first">
            <td style="width: 23%;">'.i18n('Log message:').'</td>
            <td>'.( ($rev == 0 && $rev != 'HEAD') ? '-' : nl2br(htmlspecialchars($log['msg'])) ).'</td>
          </tr>
          <tr class="background_table_second">
            <td style="width: 23%;">'.i18n('Change revision:').'</td>
            <td>';

        $i = 0;
        $return .= '<form action="" method="post"><div>';
        foreach ($revisions as $name => $rev)
        {
            if ($i == 1)
                $return .= i18n(' to ');
            $return .= ' <input type="text" style="width: 5.0em;" name="'.$name.'" value="'.$rev.'"';
            $return .= ' /> ';
            $i++;
        }
        $return .= '&nbsp;<input type="submit" class="submit" value="'.i18n('Submit').'" /></div></form>

            </td>
          </tr>
        </tbody>
        </table>';
    
        return $return;
    }

    function getDiffInformations($revisions)
    {
        // Current diff informations
        $return = '<table style="width: 30%;margin-left: 10px;margin-top: 10px;margin-bottom: 15px;" class="border_left border_right border_top border_bottom">
        <thead>
          <tr>
            <th colspan="2">'.i18n('Information on the differences').'</th>
          </tr>
        </thead>
        <tbody>
          <tr class="background_important">
            <td>';

        $i = 0;
        $return .= '<form action="" method="post"><div>';
        foreach ($revisions as $name => $rev)
        {
            if ($i == 1)
                $return .= i18n(' to ');
            $return .= ' <input type="text" style="width: 5.0em;" name="'.$name.'" value="'.$rev.'"';
            $return .= ' /> ';
            $i++;
        }
        $return .= '&nbsp;<input type="submit" class="submit" value="'.i18n('Submit').'" /></div></form>

            </td>
          </tr>
        </tbody>
        </table>';

        return $return;
    }

    function explore($base, $rev, $svnUrl, $parents)
    {
        $list = $parents->svnsurf->listfiles($svnUrl.$this->GetFolders($base,$parents->page), $rev);
        $info = $parents->svnsurf->info($svnUrl.$this->GetFolders($base,$parents->page), $rev);
        $log = $parents->svnsurf->log($svnUrl, $rev);

        $this->LoadIconsTypes();
        $subdir = $path = $return = '';
        $subdir = $this->getLocalDir($base, $parents->page);
        $dir = $svnUrl.'/'.$subdir;
        $return .= '';

        // Path to current directory
        $return .= $this->GetTitle($parents->UrlPastSvn, $parents->UrlToSvn, $parents->name, $rev);

        $return .= $this->getCommitInformations($parents->UrlToSvn, $this->GetFolders($base,$parents->page), $info, $log, $rev, array('rev' => $rev));

        // Explore a directory and it's content
        $i = 0;
        $return .= '<table style="width:100%">
        <thead>
          <tr>
            <th colspan="2">'.i18n('File name').'</th>
            <th style="width: 10%;">'.i18n('Size').'</th>
            <th style="width: 10%;">'.i18n('Revision').'</th>
            <th style="width: 15%;">'.i18n('Date').'</th>
            <th style="width: 15%;">'.i18n('Author').'</th>
          </tr>
        </thead>';

        if (!isset($list['files']))
            $return .= '<tr><td colspan="6">'.i18n('This directory is empty or not exist at this revision.').'</td></tr>';
        else
        {
            function order($a, $b)
            {
                return strcmp($a['type'], 'dir');
            }

            // Sort by type and name
            usort($list['files'], 'order');
            sort($list['files']);

            // List all files
            foreach ($list['files'] as $file)
            {
                $i ++;
                $ext = '';

                // Search file extention
                $ext = mb_substr($file['name'], strrpos($file['name'], '.') + 1, strlen($file['name']));

                if ($i % 2 == 0)
                    $return .= '<tr class="background_table_second">';
                else
                    $return .= '<tr class="background_table_first">';

                // Icon
                if ($file['type'] == 'dir')
                    $type = 'folder';
                else
                    $type = $file['type'];

                if (!array_key_exists($ext, $this->icons))
                    $return .= '<td style="width: 16px;"><img src="public/images/icons/places/'.$type.'.png" alt="'.$type.'"/></td>';
                else
                    $return .= '<td style="width: 16px;"><img src="public/images/icons/'.$this->icons[$ext].'" alt="'.$file['type'].'"/></td>';

                // File name
                $return .= '<td><a href="'.$this->getUrl($file['type'], $file['name'], $parents->URI).'">'.htmlspecialchars($file['name']).'</a></td>';

                // Size
                if ($file['type'] != 'dir')
                    $return .= '<td class="center">'.format_size($file['size']).'</td>';
                else
                    $return .= '<td class="center">-</td>';

                $return .= '<td class="center">'.$file['revision'].'</td>
                  <td class="center">'.i18nDate($file['date'], $parents->lang).'</td>
                  <td class="center"><a href="users/show/'.htmlspecialchars($file['author']).'">'.htmlspecialchars($file['author']).'</a></td>
                </tr>';
            }
        }
        $return .= '</table>';

        return $return;
    }

    function view($base, $rev, $svnUrl, $parents)
    {
        global $basedir;
        require($basedir.'/inc/libs/geshi.php');

        $file = Subversion::viewfile($svnUrl.$this->GetFolders($base, $parents->page), $rev);
        $info = Subversion::info($svnUrl.$this->GetFolders($base, $parents->page), $rev);
        $log = Subversion::log($svnUrl, $rev);

        $bin = Subversion::is_binary($svnUrl.$this->GetFolders($base, $parents->page), $rev);
        $lang = GeSHI::get_language_name_from_extension(mb_substr(mb_strrchr($this->GetFolders($base,$parents->page), '.'), 1));
        $geshi = new GeSHi($file, $lang);

        // Show the page
        $return .= $this->GetTitle($parents->UrlPastSvn, $parents->UrlToSvn, $parents->name, $rev, TRUE);

        $return .= $this->getCommitInformations($parents->UrlToSvn, $this->GetFolders($base,$parents->page), $info, $log, $rev, array('rev' => $rev));

        $geshi->enable_line_numbers(GESHI_NO_LINE_NUMBERS, 2);

        if ($file===false)
            $return .=  '<strong>'.i18n('Revision not found.').'</strong>';
        else
        {
            if ($bin)
                $return .=  i18n('This is a binary file: %(link)s', array('link' => '<a href="'.$info['URL'].'">'.i18n('click here to download it.').'</a>'));
            else
            {
                $_code = $geshi->parse_code();

                $code_ = explode("\n", $_code);
                $code_future = '';
                $return .= '<table class="code border_left border_top border_bottom" style="width: 99%;margin-top: 10px;margin-bottom: 10px;"><tr><td style="padding: 0;width: 1%;"><table>';
                $i = 1;
                foreach ($code_ as $line)
                {
                    if ($i & 1)
                        $class = 'background_code_second';
                    else
                        $class = 'background_code_first';

                    $return .= '<tr id="line-'.$i.'"><td class="background_code_ln border_right" style="padding-right: 5px;min-width: 1.5em;width: 100%;text-align: right;"><a href="'.$parents->UrlToSvn.$parents->UrlPastSvn.'#line-'.$i.'">'.$i.'</a></td></tr>';
                    $code_future .= '<tr><td class="'.$class.'"><pre>'.$line.'</pre></td></tr>';

                    $i ++;
                }
                $return .= '</table></td><td style="padding: 0;width: 99%;"><table style="width: 100%;overflow: auto;">'.$code_future.'</table></td></tr></table>';
            }
        }

        return $return;
    }

    function diff($base, $old, $new, $svnUrl, $parents)
    {
        $folder = $this->GetFolders($base, $parents->page);
        $diff = Subversion::difffile($svnUrl.$folder, $old, $new);

        // Show the page
        $return .= $this->getDiffInformations(array('old' => $old,'new' => $new));

        foreach ($diff as $file)
        {
            $url = $parents->UrlToSvn.'/r'.$new;
            $return .= '<div class="fstree" style="margin-top: 20px;"><ul>';

            $tree = explode('/', $folder.'/'.$file['File']);
            unset($tree[0]);
            if ($tree[count($tree)] == $tree[count($tree) - 1])
                unset($tree[count($tree)]);

            $count = count($tree);

            $i = 1;

            $return .=  '<li class="dir"><a href="'.$url.'"><strong>/</strong></a></li>';
            foreach ($tree as $level)
            {
                $link .= '/'.$tree[$i];

                $return .= '<li class="'.( ($level == $tree[$count]) ? 'file current' : 'dir' ).'">
                <a href="'.$url.$link.'"><strong>'.$level.'</strong></a></li>';
                $i++;
            }

            $return .= '</ul></div>';

            if (count($file['Part']) > 0)
                foreach ($file['Part'] as $part)
                {
                    $return .=  '<table style="width: 100%;overflow: auto;display: block;">
                    <thead>
                      <tr>
                        <th style="width: 3%;">'.i18n('Old').'</th>
                        <th style="width: 3%;">'.i18n('New').'</th>
                        <th>'.i18n('Code').'</th>
                      </tr>
                    </thead>';

                    $LNum_old = $part['Start-'];
                    $LNum_new = $part['Start+'];
                    foreach($part['code'] as $line)
                    {
                        switch (mb_substr($line, 0, 1))
                        {
                            case '-':
                                $line_ = htmlspecialchars($line);
                                $line = mb_substr($line_, 1, strlen($line_));
                                $return .=  '<tr>
                                <td>'.$LNum_old.'</td>
                                <td>&nbsp;</td>
                                <td class="background_diff_del">
                                  <pre>'.$line.'</pre>
                                </td>';
                                $LNum_old++;
                                $return .=  '</tr>';

                                $latest_del = $line;
                                break;

                            case '+':
                                $line_ = htmlspecialchars($line);
                                $line = mb_substr($line_, 1, strlen($line_));

                                if (!empty($latest_del) && !empty($line))
                                {
                                    for ($i=0; $i<strlen($latest_del); $i++)
                                        if ($latest_del[$i] != $line[$i])
                                        {
                                            $start = $i;
                                            break;
                                        }

                                    $p_len = mb_strlen($latest_del) - 1;
                                    $n_len = mb_strlen($line) - 1;
                                    $i = max($p_len, $n_len);
                                    while ($i >= 0)
                                    {
                                        if ($latest_del[$p_len] != $line[$n_len])
                                        {
                                            $end = $i + 1;
                                            break;
                                        }

                                        $p_len --;
                                        $n_len --;
                                        $i --;
                                    }

                                    $new = mb_substr($line, $start, $end - $start);
                                    $line = str_replace($new, '<span class="diffnew">'.$new.'</span>', $line);
                                    $latest_del = '';
                                }
                                $return .=  '<tr>
                                <td>&nbsp;</td>
                                <td>'.$LNum_new.'</td>
                                <td class="background_diff_add">
                                  <pre>'.$line.'</pre>
                                </td>';
                                $LNum_new++;
                                $return .=  '</tr>';
                                break;

                            case '\\':
                                break;

                            default:
                                $line = htmlspecialchars($line);
                                $return .=  '<tr>
                                <td>'.$LNum_old.'</td>
                                <td>'.$LNum_new.'</td>
                                <td>
                                  <pre>'.mb_substr($line, 1, strlen($line)).'</pre>
                                </td>';
                                $LNum_old++;
                                $LNum_new++;
                                $return .=  '</tr>';
                                break;
                        }
                    }
                     $return .= '</table>';
                }
        }

        return $return;
    }

    function log($base, $parents, $svnUrl)
    {
        $return = '';
        $i = 0;
        $folders = $this->GetFolders($base, $parents->page);
        $list = Subversion::history($svnUrl.$folders);

        $temp = explode ('/', $parents->UrlPastSvn);
        unset ($temp[1]);
        $parents->UrlPastSvn = implode('/', $temp);

        $return .= $this->GetTitle($parents->UrlPastSvn, $parents->UrlToSvn, $parents->name, $rev);

        if (!$list)
            $return .= '<strong>'.i18n('This file or directory does not exist.').'</strong>';
        else {
            $return .= '
            <div class="feed" style="background-image: url(\'public/images/feed.png\');">
            '.i18n('Feed subscription: %(rss)s or %(atom)s.',
                   array('rss' => '<a href="rss'.htmlspecialchars($parents->UrlToSvn).'">'.i18n('RSS').'</a>',
                         'atom' => '<a href="atom'.htmlspecialchars($parents->UrlToSvn).'">'.i18n('Atom').'</a>'
                  )).'</div>

            <table style="width: 100%;">
            <thead>
              <tr>
                <th style="width: 7%;">'.i18n('Revision').'</th>
                <th style="width: 10%;">'.i18n('Author').'</th>
                <th style="width: 15%;">'.i18n('Date').'</th>
                <th>'.i18n('Message').'</th>
              </tr>
            </thead>
            <tbody>';

            foreach ($list as $element)
            {
                if ($i % 2 == 1)
                    $return .= '<tr class="background_table_second">';
                else
                    $return .= '<tr class="background_table_first">';

                if (($element['revision'] - 1) != 0 )
                    $return .= '<td>
                      <a href="'.$parents->UrlToSvn.'/diff/'.($element['revision']-1).'/'.$element['revision'].$folders.'" title="'.i18n('Differences').'">
                      <img src="public/images/icons/status/media-playlist-shuffle.png" alt="differences" style="float: left;padding-right: 10px;" /></a>
                    ';
                else
                    $return .= '<td>';

                $return .= '<a href="'.$parents->UrlToSvn.'/r'.$element['revision'].$folders.'">'.$element['revision'].'</a></td>
                  <td class="center"><a href="users/show/'.htmlspecialchars($element['author']).'">'.htmlspecialchars($element['author']).'</a></td>
                  <td class="center">'.i18nDate($element['date'],$parents->lang).'</td>
                  <td>'.nl2br(htmlspecialchars($element['msg'])).'</td>
                </tr>';
                $i++;
            }

            $return .= '</tbody>
            </table>';
        }
        return $return;
    }
}
?>