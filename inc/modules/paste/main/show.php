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
        echo '<table><tr><td><img src="public/images/icons/user-home.png" alt="Base post" /></td>
                <td>&nbsp;<strong>'.htmlspecialchars($req2[0]['title']).'</strong>&nbsp;&nbsp;
                    <a href="'.$this->lang.'/paste/show/'.$req2[0]['id'].'">'._('Show').'</a> -
                        <a href="paste/download/'.$req2[0]['id'].'">'._('Download').'</a> -
                            <a href="'.$this->lang.'/paste/new/'.$req2[0]['id'].'">'._('Edit').'</a></td></tr></table>';
    }

    echo '<table';
    if (count($req2))
        echo ' style="margin-left:20px;"';
    echo '><tr><td><img src="public/images/icons/folder.png" alt="Post" /></td>
            <td style="background: #f0f0f0;width: 100%;">&nbsp;
                <strong>'.htmlspecialchars($req[0]['title']).'</strong>&nbsp;&nbsp;
                    <a href="paste/download/'.$req[0]['id'].'">'._('Download').'</a> -
                        <a href="'.$this->lang.'/paste/new/'.$req[0]['id'].'">'._('Edit').'</a></td></tr></table>';

    $req3 = $this->ct_db->select('notepad', array('pid' => $id), 'title, id');
    if (count($req2))
        $width = 20;
    else
        $width = 0;
    $i = 0;
    while ($i < count($req3))
    {
        $width = $width + 20;
        echo '<table style="margin-left:';
        echo $width;
        echo 'px;"><tr><td><img src="public/images/icons/edit-paste.png" alt="Edit" /></td>
                <td>&nbsp;<strong>'.htmlspecialchars($req3[$i]['title']).'</strong>&nbsp;&nbsp;
                    <a href="'.$this->lang.'/paste/show/'.$req3[$i]['id'].'">'._('Show').'</a> -
                        <a href="paste/download/'.$req3[$i]['id'].'">'._('Download').'</a> -
                            <a href="'.$this->lang.'/paste/new/'.$req3[$i]['id'].'">'._('Edit').'</a></td></tr></table>';
        $i++;
    }
    
    echo '<div class="code">'.$req[0]['code'].'</div>';
    
}
else
    echo _('Error: paste not found.');
?>