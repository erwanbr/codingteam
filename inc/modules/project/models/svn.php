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
function order($a,$b){
    return strcmp($a['type'],'dir');
}
class svn{
    public $name, $title, $meta, $tag, $lang, $uri, $UrlPastSvn;
    private $icons;

    function LoadIconsTypes(){
        $this->icons = array(
                'php'=>'mimetypes/text-html.png',
                'htaccess'=>'mimetypes/application-certificate.png');

    }
    function getURL($type,$name,$uri){
            return $uri.'/'.$name;
    }
    function getLocalDir($i,$tree){
        while (isset($tree[$i])){
            $dir .= $tree[$i].'/';
            $i++;
        }
        return $dir;
    }
    function GetFolders($base,$complete){
        $i = $base;
        while (isset($complete[$i])){
            $return .= '/'.$complete[$i];
            $i++;
        }
        return $return;
    }
    function getRepositories(){
        global $basedir;
        $svnlist = array();
        $dir = $basedir.'/public/svn/';
        $svndir = opendir($dir);
        while ($depot = readdir($svndir))
            if ($depot != '.' && $depot != '..' && $depot != '.htaccess' && $depot != '.svn')
                $svnlist[$depot] ='http://localhost/svn/'.$depot;

        return $svnlist;
    }
    function GetTitle($UrlPastSvn,$UrlToSvn,$ProjName,$rev){
        $local = ''; //init
        $ArrayPastSvn = explode('/',$UrlPastSvn);
        $nb = count($ArrayPastSvn);

        $temp = '<div style="text-align: center;">';
        //////// Link project root
        $temp .= '<a href="'.$UrlToSvn;
        if ($rev != 0) $temp .= '/r'.$rev;
        $temp .= '">'.$ProjName.'</a>';
        ////// link all folders
        for($i=1;$i<$nb;$i++){
            $local .= '/'.$ArrayPastSvn[$i];
            if ($i!=1||!is_numeric(substr($ArrayPastSvn[1],1,strlen($ArrayPastSvn[1]))))
                $temp .= '<a href="'.$UrlToSvn.$local.'">/'.$ArrayPastSvn[$i].'</a>';
        }
        $temp .= '</div>';
        return $temp;
    }
    function GetRevForm($form){
        $i = 0; $return='';
        $return .= '<form action="" method="post"><div>'._('Show revision:');
        foreach ($form as $name => $rev){
            if ($i == 1) $return .= _(' to ');
            $return .= ' <input type="text" name="'.$name.'" value="'.$rev.'"';
            $return .= ' /> ';
            $i++;
        }
        $return .= '&nbsp;<input type="submit" class="submit" value="'._('Submit').'" /></div></form>';
        return $return;
    }
    function GetRevLink($rev, $info,$path,$UrlToSvn){
        $return = '';

        if ($rev != 'HEAD')
            $return .= '<div><a href="'.$UrlToSvn.'/diff/'.($info['LastModRev']-1).'/'.$info['revision'].''.$path.'">'._('Last change').'</a></div>';
        else
            $return .= '<div><a href="'.$UrlToSvn.'/diff/'.($info['LastModRev']-1).$path.'">'._('Last change').'</a></div>';

        $return .= '<div style="text-align:right"><a href="'.$UrlToSvn.'/log'.$path.'">'._('Log modifications').'</a></div>';

        return $return;
    }
    function explore($base, $rev, $svnUrl, $parents){
        /////////////////////////// Call SVN fonction
        $list = $parents->svnsurf->listfiles($svnUrl.$this->GetFolders($base,$parents->page),$rev);
        $info = $parents->svnsurf->info($svnUrl.$this->GetFolders($base,$parents->page),$rev);
        $log = $parents->svnsurf->log($svnUrl.$this->GetFolders($base,$parents->page),$rev);
        ///////////////////////////////////////////////////
        $this->LoadIconsTypes();
        $subdir = $path = $return = '';
        $subdir = $this->getLocalDir($base, $parents->page);
        $dir = $svnUrl.'/'.$subdir;
        $return .= '<br />';

        ///////////// Show Rev Form
        $return .= $this->GetRevForm(array('rev'=>$rev));
        ///////////// Show title
        $return .= $this->GetTitle($parents->UrlPastSvn,$parents->UrlToSvn,$parents->name,$rev);

        ///Show info bloc
        if ($parents->UrlPastSvn == '' || $parents->UrlPastSvn == '/r'.$rev ){
        $return .= '<table style="border-style : solid; border-width : thin">';
            $return .= '<tr><th colspan="2">'._('Information on the revision').'</th></tr>';
            $return .= '<tr style="background-color : #EBf0f0">';
                $return .= '<td style="padding-right: 10px;">'._('Revision:').'</td>';
                $return .= '<td>'.$log['revision'].'</td>';
            $return .= '</tr>';
            $return .= '<tr>';
                $return .= '<td>'._('Author:').'</td>';
                $return .= '<td>'.$log['author'].'</td>';
            $return .= '</tr>';
            $return .= '<tr style="background-color : #EBf0f0">';
                $return .= '<td valign="top">'._('Log:').'</td>';
                $return .= '<td>'.nl2br(htmlspecialchars($log['msg'])).'</td>';
            $return .= '</tr>';
        $return .= '</table> <br/>';
        }

        /// revision link
        $return .= $this->GetRevLink($rev, $info, $this->GetFolders($base,$parents->page), $parents->UrlToSvn);

        //show table for files
        if (!isset($list['files']))
            $return .= _('This directory is empty or not exist at this revision');
        else
        {
            $i = 0;
            $return .= '<table style="width:100%">';
            $return .= '<tr><th style="width:10px">&nbsp;</th><th>'._('File Name').'</th><th>'._('Size').'</th><th>'._('Rev').'</th><th>'._('Date').'</th><th>'._('Author').'</th></tr>';
            //sort Dir and file
            usort($list['files'],"order"); //sort array $list['files'] depending the order function

            // List all files
            foreach ($list['files'] as $file)
            {
                $i++;
                $ext = '';

                //found extention
                $ext = substr($file['name'],strrpos($file['name'],'.')+1,strlen($file['name']));

                if ($i%2==0)$return .= '<tr style=\'background-color : #EBf0f0\'>';
                else $return .= '<tr>';
                //Icons

                if ($file['type']=='dir') $type = 'folder'; //transforme dir to folder for name files
                else $type = $file['type'];
                if (!array_key_exists($ext,$this->icons)) $return .= '<td><img src="public/images/icons/places/'.$type.'.png" alt="'.$type.'"/></td>';
                else $return .= '<td><img src="public/images/icons/'.$this->icons[$ext].'" alt="'.$file['type'].'"/></td>';
                //File name
                $return .= '<td><a href="'.$this->getUrl($file['type'],$file['name'],$parents->URI).'">'.$file['name'].'</a></td>';
                //Size
                if ($file['type'] != 'dir')
                    $return .= '<td>'.round((int)$file['size']/1000,2)._('Kb').'</td>';
                else
                    $return .= '<td>&nbsp;</td>';
                //Rev
                $return .= '<td>'.$file['revision'].'</td>';
                //Date ...
                $return .= '<td style="text-align : center">'.i18nDate($file['date'],$parents->lang).'</td>';
                //Author
                $return .= '<td>'.$file['author'].'</td>';

                $return .= '</tr>';
            }
            $return .= '</table>';
        }
        return $return;
    }
    function view($base, $rev, $svnUrl,$parents){
        /////// prepare info
        global $basedir;
        require($basedir.'/inc/libs/geshi.php');

        $file = svnsurf::viewfile($svnUrl.$this->GetFolders($base,$parents->page),$rev);
        $info = svnsurf::info($svnUrl.$this->GetFolders($base,$parents->page),$rev);
       /* echo $info['LastModRev'].$rev;
        if ($rev != 'HEAD' && $rev >= $info['LastModRev']) // if isn't last rev
            $info_rev = svnsurf::info($svnUrl.$this->GetFolders($base,$parents->page),$rev);*/
        $bin = svnsurf::is_binary($svnUrl.$this->GetFolders($base,$parents->page),$rev);
        $lang = GeSHI::get_language_name_from_extension(mb_substr(mb_strrchr($this->GetFolders($base,$parents->page), '.'), 1));
        $geshi = new GeSHi($file, $lang);

        // Input for change revision
        $return .= $this->GetRevForm(array('rev'=>$rev));
        //////////////////////////////////////////
        $return .= '<br />';

        // Show the page
        $return .= $this->GetTitle($parents->UrlPastSvn,$parents->UrlToSvn,$parents->name,$rev);

        /// Lien revision
        if (!$bin){
            $return .= $this->GetRevLink($rev, $info, $this->GetFolders($base,$parents->page), $parents->UrlToSvn);
        }

        $return .=  '<div class="code">';

        $geshi->enable_line_numbers(GESHI_FANCY_LINE_NUMBERS, 2);
        $geshi->set_line_style('background: #fcfcfc;', 'background: #f0f0f0;');
        $geshi->set_tab_width(4);

        if ($file===false)
            $return .=  '<strong>'._('Error: The SVN module cannot found this revision.').'</strong>';
        else{
            if ($bin)
                $return .=  _('This is a binnary file:').' <a href="'.$info['URL'].'">'._('click here to download it.').'</a>';
            else
                $return .=  $geshi->parse_code();
        }

        $return .=  '</div>';
        return $return;
    }
    function diff($base, $old, $new, $svnUrl, $parents){
        $folder = $this->GetFolders($base,$parents->page);
        $diff = svnsurf::difffile($svnUrl.$folder,$old,$new);

        /////////////////////////////////////////
        // Input for change revision
        $return .= $this->GetRevForm(array('old'=>$old,'new'=>$new));
        //////////////////////////////////////////

        foreach ($diff as $file){
            $url = $parents->UrlToSvn; //base link

            $return .=  '<h3 style="text-align:center">';

            $tree = explode('/',$folder.'/'.$file['File']);
            unset($tree[0]);
            $count = count($tree);
            if ($file['File'] == $tree[$count-1]) unset ($tree[$count],$count);
            $i=1;

            $return .=  '<a href="'.$url.'">/'.$parents->name.'</a>';
            foreach ($tree as $level){
                $url.= '/'.$level;
                $return .=  '<a href="'.$url.'">/'.$level.'</a>';
                $i++;
            }
            $return .=  '</h3>';

            $return .=  '<br />'._('Rev :').$file['old']._(' to ').$file['new'];

            foreach ($file['Part'] as $part){ //for each files
                $return .=  '<table style="width:100%">';
                $return .=  '<tr><th style="background:#999999 none repeat scroll 0%;width:10px">'._('Old').'</th>
                    <th style="background:#999999 none repeat scroll 0%;width:10px">'._('New').'</th>
                    <th style="background:#999999 none repeat scroll 0%;">'._('Code').'</th></tr>';
                $LNum_old = $part['Start-'];
                $LNum_new = $part['Start+'];
                foreach($part['code'] as $line){
                    switch (substr($line,0,1)){
                        case '-' :
                            $line = htmlspecialchars($line);
                            $return .=  '<tr>';
                            $return .=  '<td>'.$LNum_old.
                                '</td><td>&nbsp;</td><td style="background:#FFBBBB none repeat scroll 0%;"><pre>'.
                                substr($line,1,strlen($line)-12).'</pre></td>';
                            $LNum_old++;
                            $return .=  '</tr>';
                            break;
                        case '+':
                            $line = htmlspecialchars($line);
                            $return .=  '<tr>';
                            $return .=  '<td>&nbsp;</td><td>'.$LNum_new.'</td><td style="background:#BBFFBB none repeat scroll 0%;"><pre>'.substr($line,1,strlen($line)-12).'</pre></td>';
                            $LNum_new++;
                            $return .=  '</tr>';
                            break;
                        case '\\':
                            break; //ingore SVN comms
                        default:
                            $line = htmlspecialchars($line);
                            $return .=  '<tr>';
                            $return .=  '<td>'.$LNum_old.'</td><td>'.$LNum_new.'</td><td><pre>'.substr($line,0,strlen($line)-11).'</pre></td>';
                            $LNum_old++;
                            $LNum_new++;
                            $return .=  '</tr>';
                            break;
                    }
                }
                 $return .=  '</table>';
            }
        }
        return $return;
    }
    function log($base,$parents,$svnUrl){
        $return='';$i=0;
        $folders = $this->GetFolders($base,$parents->page);
        $list = svnsurf::history($svnUrl.$folders);

        $temp = explode ('/',$parents->UrlPastSvn);
        unset ($temp[1]);
        $parents->UrlPastSvn = implode('/',$temp);

        $return .= $this->GetTitle($parents->UrlPastSvn,$parents->UrlToSvn,$parents->name,$rev);

        if ($list==false)
            $return .=  '<div class="code"><strong>'._('Error: The SVN module cannot found this file.').'</strong></div>';
        else {
            $return .= '<table style="width:100%"><tr><th style="width:10px">'._('View diff').'</th><th style="width:10px">'._('Revision').'</th><th>'._('Author').'</th><th>'._('Date').'</th><th>'._('Message').'</th></tr>';

            foreach ($list as $element){

                if ($i%2==1) $return .= '<tr style=\'background-color : #EBf0f0\'>';
                else $return .= '<tr>';

                //// Show info
                if(($element['revision']-1) != 0 ) $return .= '<td><a href="'.$parents->UrlToSvn.'/diff/'.($element['revision']-1).'/'.$element['revision'].$folders.'"><img src="public/images/icons/status/media-playlist-shuffle.png" alt="diff" /></a></td>';
                else $return .= '<td>&nbsp;</td>';
                $return .= '<td><a href="'.$parents->UrlToSvn.'/r'.$element['revision'].$folders.'">'.$element['revision'].'</a></td>';
                $return .= '<td>'.$element['author'].'</td>';
                $return .= '<td>'.i18nDate($element['date'],$parents->lang).'</td>';
                $return .= '<td>'.nl2br(htmlspecialchars($element['msg'])).'</td>';

                $return .= '</tr>';
                $i++;
            }
            $return .= '</table>';
        }
        return $return;
    }
}
?>
