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

if (!array_key_exists(4, $this->page))
    exit('Error.');

$id = $this->page[4];
$first_paste_id = $id;

function show_list($is_parent, $data, $lang, $current, $outoffamily=FALSE)
{
    if ($outoffamily)
        echo '<table style="margin-left:'.$data['width'].'px;border-left: 1px #8e8e8e dotted;"><tr><td><img src="';
    else
        echo '<table style="margin-left:'.$data['width'].'px;"><tr><td><img src="';

    if ($is_parent == TRUE)
        echo 'public/images/icons/places/user-home.png';
    elseif ($data['id'] == $current)
        echo 'public/images/icons/places/folder.png';
    else
        echo 'public/images/icons/actions/edit-paste.png';
    echo '" alt="'.$data['id'].'" /></td>
            <td';
    if ($data['id'] == $current)
        echo ' style="background: #f0f0f0;width: 100%;"';
    echo '>&nbsp;<strong>'.$data['title'].'</strong>&nbsp;&nbsp;';
    if ($data['id'] != $current)
        echo '<a href="'.$lang.'/paste/show/'.$data['id'].'">'._('Show').'</a> - ';
    echo '<a href="'.$lang.'/paste/new/'.$data['id'].'">'._('Edit').'</a> -
          <a href="'.$lang.'/paste/download/'.$data['id'].'">'._('Download').'</a></td></tr></table>';
}

$req = $this->ct_db->select('notepad', array('id' => $id), '*', 'LIMIT 1');
if (count($req))
{

    echo '<h1>'.htmlspecialchars($req[0]['title']).'</h1>';
    
    if (!empty($req[0]['unregistered_nick']))
        $nickname = '<b>'.$req[0]['unregistered_nick'].'</b>';
    else
    {
        $user = getUser($req[0]['registered_id'], $this->ct_db);
        $nick = $user->getNickname();
        $nickname = '<a href="'.$this->lang.'/users/show/'.$nick.'">'.$nick.'</a>';
    }
    printf(_('Added by %1$s on %2$s.'), $nickname, '<i>'.i18nDate($req[0]['date'], $this->lang).'</i>');

    echo '<br /><br />';

    $width = 0;

    $req2 = $this->ct_db->select('notepad', array('id' => $req[0]['pid']), 'title, id', 'LIMIT 1');
    if (count($req2) OR $req[0]['pid'] == 0)
    {
        $width = $width + 20;
        if (empty($req2[0]['id']))
            $parent = array('id' => $req[0]['id'],
                            'title' => $req[0]['title'],
                            'width' => $width);
        else
            $parent = array('id' => $req2[0]['id'],
                            'title' => $req2[0]['title'],
                            'width' => $width);
        show_list(TRUE, $parent, $this->lang, $id);
        $first_paste_id = $req2[0]['id'];
    }
    
    $req3 = $this->ct_db->select('notepad', array('pid' => $id), 'title, id, pid', 'OR id = '.$id.' OR pid = '.$req[0]['pid']);
    if (count($req3))
    {
        $i = 0;
        while($i < count($req3))
        {
            if ($req3[$i]['pid'] != 0)
            {
                $width = $width + 20;
                $data = array('id' => $req3[$i]['id'],
                              'title' => $req3[$i]['title'],
                              'width' => $width);

                if ($req3[$i]['pid'] == $req[0]['pid'])
                    show_list(FALSE, $data, $this->lang, $id, FALSE);
                else
                    show_list(FALSE, $data, $this->lang, $id, TRUE);

                $end_paste_id = $req3[$i]['id'];
            }
            $i++;
        }
    }

    $final_width = $width + 20;
    echo '<table style="margin-left:'.$final_width.'px;">
            <tr><td><img src="public/images/icons/actions/document-new.png" alt="Thread" /></td><td>';
    if (empty($end_paste_id))
        echo '&nbsp;<a href="'.$this->lang.'/paste/new/'.$req[0]['id'].'">';
    else
        echo '&nbsp;<a href="'.$this->lang.'/paste/new/'.$end_paste_id.'/'.$first_paste_id.'">';
    echo ''._('Edit on this thread').'</a></td></tr></table>';

    echo '<div class="code">'.$req[0]['code'].'</div>';
    
}
else
    echo _('Error: paste not found.');
?>