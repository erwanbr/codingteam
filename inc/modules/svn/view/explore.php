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

require_once (dirname(__FILE__).'/view-function.php');
/////////////////////////////////////////
// Input for change revision
form_rev(array('rev'=>$rev));
//////////////////////////////////////////

echo '<br />';

// Show the page
$path = show_title($this->mod_config,$base,$rev);

//print_r($ar_rep);

///Showbloc
if ($info['path'] == $ar_rep[$tag].$tag){
echo '<table style="border-style : solid; border-width : thin">';
    echo '<tr><th colspan="2">'._('Information on the revision').'</th></tr>';
    echo '<tr style="background-color : #EBf0f0">';
        echo '<td style="padding-right: 10px;">'._('Revision:').'</td>';
        echo '<td>'.$log['revision'].'</td>';
    echo '</tr>';
    echo '<tr>';
        echo '<td>'._('Author:').'</td>';
        echo '<td>'.$log['author'].'</td>';
    echo '</tr>';
    echo '<tr style="background-color : #EBf0f0">';
        echo '<td valign="top">'._('Log:').'</td>';
        echo '<td>'.nl2br($log['msg']).'</td>';
    echo '</tr>';
echo '</table> <br/>';
}

/// Lien revision
show_rev_link($rev, $info, $path, $this->mod_config->lang);

if (!isset($list['files']))
    echo _('This directory is empty or not exist at this revision');
else
{
    $i = 0;
    echo '<table style="width:100%">';
    echo '<tr><th style="width:10px">&nbsp;</th><th>'._('File Name').'</th><th>'._('Size').'</th><th>'._('Rev').'</th><th>'._('Date').'</th><th>'._('Author').'</th></tr>';
    //sort Dir and file
    usort($list['files'],"order"); //va trier le tableau $list['files'] selon le retour de la function 'order'
    
    // List all files
    foreach ($list['files'] as $file)
    {
        $i++;

        if ($i%2==0)echo '<tr style=\'background-color : #EBf0f0\'>';
        else echo '<tr>';
        //Icon
        echo '<td><img src="public/images/icons/places/'.$file['type'].'.png" alt="'.$file['type'].'"/></td>';
        //File name
        echo '<td><a href="'.get_url($file['type'],$file['name']).'">'.$file['name'].'</a></td>';
        //Size
        if ($file['type'] != 'dir')
            echo '<td>'.round((int)$file['size']/1000,2)._('Kb').'</td>';
        else 
            echo '<td>&nbsp;</td>';
        //Rev
        echo '<td>'.$file['revision'].'</td>';
        //Date ...     2007-09-30T22:50:00.957925Z
        echo '<td style="text-align : center">'.$file['date'].'</td>';
        //Author
        echo '<td>'.$file['author'].'</td>';

        echo '</tr>';
    }
    echo '</table>';
    
}
?>
