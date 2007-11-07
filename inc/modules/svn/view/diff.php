<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 CodingTeam Team (See AUTHORS and THANKS for details)
#
#    This program is free software: you can redistribute it and/or modify
#    it under the terms of the GNU General Public License as published by
#    the Free Software Foundation, either version 3 of the License, or
#    (at your option) any later version.
#
#    This program is distributed in the hope that it will be useful,
#    but WITHOUT ANY WARRANTY; without even the implied warranty of
#    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
#    GNU General Public License for more details.
#
#    You should have received a copy of the GNU General Public License
#    along with this program.  If not, see <http://www.gnu.org/licenses/>.
#
# ***** END LICENSE BLOCK *****
require_once (dirname(__FILE__).'/view-function.php');
/////////////////////////////////////////
// Input for change revision
form_rev(array('old'=>$old,'new'=>$new));
//////////////////////////////////////////


foreach ($diff as $file){ /// pour chaque fichier
    $url = '/'.$this->mod_config->lang.'/svn'; //lien de base

    echo '<h3 style="text-align:center">';
    $tree = explode('/',substr($file['File'],strlen($ar_rep[$tag]), strlen($file['File'])));
    $i=1;
    foreach ($tree as $level){
        $url.= '/'.$level;
        if (isset($tree[$i])) echo '<a href="'.$url.'">'.$level.'/</a>';
        else{
            $view = substr_replace($url.'/'.$name, 'svn/view/', stripos($url.'/'.$name,'svn/'),4);
            echo '<a href="'.substr($view,0,strlen($view)-1).'">'.$level.'</a>';
        }
        $i++;
    }
    echo '</h3>';

    echo '<br />'._('Rev :').$file['old']._(' to ').$file['new'];

    foreach ($file['Part'] as $part){ //pour chaque extrait de fichier
        echo '<table style="width:100%">';
        echo '<tr><th style="background:#999999 none repeat scroll 0%;width:10px">'._('Old').'</th>
            <th style="background:#999999 none repeat scroll 0%;width:10px">'._('New').'</th>
            <th style="background:#999999 none repeat scroll 0%;">'._('Code').'</th></tr>';
        $LNum_old = $part['Start-'];
        $LNum_new = $part['Start+'];
        foreach($part['code'] as $line){
            switch (substr($line,0,1)){
                case '-' :
                    $line = htmlspecialchars($line);
                    echo '<tr>';
                    echo '<td>'.$LNum_old.
                        '</td><td>&nbsp;</td><td style="background:#FFBBBB none repeat scroll 0%;"><pre>'.
                        substr($line,1,strlen($line)-12).'</pre></td>';
                    $LNum_old++;
                    echo '</tr>';
                    break;
                case '+':
                    $line = htmlspecialchars($line);
                    echo '<tr>';
                    echo '<td>&nbsp;</td><td>'.$LNum_new.'</td><td style="background:#BBFFBB none repeat scroll 0%;"><pre>'.substr($line,1,strlen($line)-12).'</pre></td>';
                    $LNum_new++;
                    echo '</tr>';
                    break;
                case '\\':
                    break; //ingore SVN comms
                default:
                    $line = htmlspecialchars($line);
                    echo '<tr>';
                    echo '<td>'.$LNum_old.'</td><td>'.$LNum_new.'</td><td><pre>'.substr($line,0,strlen($line)-11).'</pre></td>';
                    $LNum_old++;
                    $LNum_new++;
                    echo '</tr>';
                    break;
            }
        }
         echo '</table>';
    }
}
?>
