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

if (!array_key_exists(1, $this->tag))
    exit('Error.');

$id = $this->tag[1];
$first_paste_id = $id;

function show_entry($col_width, $col_hl, $col_id, $col_title, $col_lang)
{
    echo '<table style="margin-left:'.$col_width.'px;"><tr><td><img src="';
    if ($col_hl)
        echo 'public/images/icons/folder.png';
    else
        echo 'public/images/icons/edit-paste.png';
    echo '" alt="'.$col_id.'" /></td>
            <td';
    if ($col_hl)
        echo ' style="background: #f0f0f0;width: 100%;"';
    echo '>&nbsp;<strong>'.$col_title.'</strong>&nbsp;&nbsp;';
    if (!$col_hl)
        echo '<a href="'.$col_lang.'/paste/show/'.$col_id.'">'._('Show').'</a> - ';
    echo '<a href="'.$col_lang.'/paste/new/'.$col_id.'">'._('Edit').'</a> -
          <a href="paste/download/'.$col_id.'">'._('Download').'</a></td></tr></table>';
}

$req = $this->ct_db->select('notepad', array('id' => $id), '*', 'LIMIT 1');
if (count($req))
{

    echo '<h1>'.htmlspecialchars($req[0]['title']).'</h1>';
    printf(_('Added by %1$s on %2$s.'), 
        '<a href="/'.$this->lang.'/users/'.htmlspecialchars($req[0]['nickname']).'">
            '.htmlspecialchars($req[0]['nickname']).'</a>', 
                '<i>'.$req[0]['date'].'</i>');

    echo '<br /><br />';

    $req2 = $this->ct_db->select('notepad', array('id' => $req[0]['pid']), 'title, id', 'LIMIT 1');
    if (count($req2))
    {
        $first_paste_id = $req2[0]['id'];
        echo '<table><tr><td><img src="public/images/icons/user-home.png" alt="'.$first_paste_id.'" /></td>
                <td>&nbsp;<strong>'.htmlspecialchars($req2[0]['title']).'</strong>&nbsp;&nbsp;
                    <a href="'.$this->lang.'/paste/show/'.$first_paste_id.'">'._('Show').'</a> -
                    <a href="'.$this->lang.'/paste/new/'.$req2[0]['id'].'">'._('Edit').'</a> - 
                        <a href="'.$this->lang.'/paste/download/'.$req2[0]['id'].'">'._('Download').'</a></td></tr></table>';
    }

    $req7 = $this->ct_db->select('notepad', array('pid' => $req[0]['pid']), 'title, id', 'OR pid = '.$req[0]['id']);
    $i = 0;
    $width = 0;
    while ($i < count($req7))
    {
        $width = $width + 20;
          
        if ($id == $req7[$i]['id'])
            show_entry($width, TRUE, $req7[$i]['id'], htmlspecialchars($req7[$i]['title']), $this->lang);
        else
            show_entry($width, FALSE, $req7[$i]['id'], htmlspecialchars($req7[$i]['title']), $this->lang);
        
        $end_paste_id = $req7[$i]['id'];
        $i++;
    }

        $final_width = $width + 20;
        echo '<table style="margin-left:'.$final_width.'px;">
                <tr><td><img src="public/images/icons/document-new.png" alt="Thread" /></td><td>
                    &nbsp;<a href="'.$this->lang.'/paste/new/'.$end_paste_id.'/'.$first_paste_id.'">'._('Edit on this thread').'</a>
                        </td></tr></table>';
    
    echo '<div class="code">'.$req[0]['code'].'</div>';
    
}
else
    echo _('Error: paste not found.');
?>