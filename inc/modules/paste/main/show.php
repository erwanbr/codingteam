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

if (!array_key_exists(4, $this->page) || !is_numeric($this->page[4]))
    exit('Error.');

$id = $this->page[4];

$paste = getClass('paste', $this->ct_db, FALSE);
$object = $paste->load_by_id($id);

if ($object)
{
    echo '<div style="float: right;padding-left: 5px;margin-left: 5px;padding-right: 5px;border-left: 1px #8e8e8e dashed;">
            <div style="background-image: url(\'public/images/icons/actions/document-save.png\');" class="button">
              <a href="'.$this->lang.'/paste/download/'.$id.'">'._('Download').'</a></div>
            <div style="background-image: url(\'public/images/icons/actions/document-new.png\');" class="button">
              <a href="'.$this->lang.'/paste/new/'.$id;
    if ($paste->getPid() != 0)
        echo '/'.$paste->getPid();
    echo '">'._('Edit').'</a></div></div>
    <h1>'.htmlspecialchars($paste->getTitle()).'</h1>';
    
    $nck = $paste->getUnregistered_nick();
    if (!empty($nck))
        $nickname = '<b>'.$paste->getUnregistered_nick().'</b>';
    else
    {
        $user = getUser($paste->getRegistered_id(), $this->ct_db);
        $nick = $user->getNickname();
        $nickname = '<a href="'.$this->lang.'/users/show/'.$nick.'">'.$nick.'</a>';
    }
    printf(_('Added by %1$s on %2$s.'), $nickname, '<i>'.i18nDate($paste->getDate(), $this->lang).'</i>');
    echo '<br /><br />';

    $req = $paste->getParent();
    if ($req)
    {
        echo '<div style="background-image: url(\'public/images/icons/places/user-home.png\');" class="button">
              <strong>'.map_str(htmlspecialchars($req['title']), 60).'</strong> - <a href="'.$this->lang.'/paste/show/'.$req['id'].'">'._('Show').'</a> -
              <a href="'.$this->lang.'/paste/new/'.$req['id'].'">'._('Edit').'</a> -
              <a href="'.$this->lang.'/paste/download/'.$req['id'].'">'._('Download').'</a></div>';
    }

    $req = $paste->getChildsByPid();
    if ($req)
    {
        $i = 0;
        while($i < count($req))
        {
            echo '<div style="background-image: url(\'';

            if ($req[$i]['id'] != $id)
                echo 'public/images/icons/actions/edit-paste.png';
            else
                echo 'public/images/icons/places/folder.png';

            echo '\');
                   margin-left: 20px;border-left: 1px #8e8e8e dashed;background-position: 5px top;" class="button">
                  <strong>'.map_str(htmlspecialchars($req[$i]['title']), 60).'</strong> -
                  <a href="'.$this->lang.'/paste/show/'.$req[$i]['id'].'">'._('Show').'</a> -
                  <a href="'.$this->lang.'/paste/new/'.$req[$i]['id'].'/'.$req[$i]['pid'].'">'._('Edit').'</a> -
                  <a href="'.$this->lang.'/paste/download/'.$req[$i]['id'].'">'._('Download').'</a></div>';
        
            $i ++;
        }
    }
    
    echo '<div class="code">'.$paste->getCode().'</div>';
}
else
    echo _('Error: paste not found.');
?>