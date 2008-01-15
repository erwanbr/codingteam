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

class View {
    private $session, $db, $page, $error;
    public $is_cachable, $metatags, $maincontent;
    
    function __construct($session, $db, $page, $error)
    {
        // Variables
        $this->ct_session = $session;
        $this->ct_db = $db;
        $this->page = $page;
        $this->error = $error;
        $this->lang = $this->page[1];
        
        $this->maincontent = '';
        
        // Cache activation
        $this->is_cachable = FALSE;

        // Security
        if (!array_key_exists(4, $this->page) || !is_numeric($this->page[4]))
            exit('Error.');

        // Meta tags
        $this->metatags = array('title'       => sprintf(_('Paste %s'), $page[4]),
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Paste class
        $this->paste = getClass('paste.paste', $this->ct_db, FALSE);
    }

    function treatForms()
    {
        return TRUE;
    }

    function showPage()
    {
        $id = $this->page[4];

        $object = $this->paste->load_by_id($id);

        if ($object)
        {
            $this->maincontent .= '<div style="float: right;padding-left: 5px;margin-left: 5px;padding-right: 5px;
                              border-left: 1px #8e8e8e dashed;background: #FFFAFA;">
                    <a href="'.$this->lang.'/paste/download/'.$id.'">
                      <div style="background-image: url(\'public/images/icons/actions/document-save.png\');" class="button">
                        '._('Download').'</div></a>
                    <a href="'.$this->lang.'/paste/new/'.$id;
            if ($this->paste->getPid() != 0)
                $this->maincontent .= '/'.$this->paste->getPid();
            $this->maincontent .= '">
                      <div style="background-image: url(\'public/images/icons/actions/document-new.png\');" class="button">
                        '._('Edit').'</div></a></div>
    
            <h1>'.htmlspecialchars($this->paste->getTitle()).'</h1>';
            
            $nck = $this->paste->getUnregistered_nick();
            if (!empty($nck))
                $nickname = '<b>'.$this->paste->getUnregistered_nick().'</b>';
            else
            {
                $user = getUser($this->paste->getRegistered_id(), $this->ct_db);
                $nick = $user->getNickname();
                $nickname = '<a href="'.$this->lang.'/users/show/'.$nick.'">'.$nick.'</a>';
            }
            $this->maincontent .= sprintf(_('Added by %1$s on %2$s.'), $nickname, '<i>'.i18nDate($this->paste->getDate(), $this->lang).'</i>').
                 '<br /><br />';
        
            $req = $this->paste->getParent();
            if ($req)
            {
                $this->maincontent .= '<div style="background-image: url(\'public/images/icons/places/user-home.png\');" class="button">
                      <strong>'.map_str(htmlspecialchars($req['title']), 60).'</strong> - <a href="'.$this->lang.'/paste/show/'.$req['id'].'">'._('Show').'</a> -
                      <a href="'.$this->lang.'/paste/new/'.$req['id'].'">'._('Edit').'</a> -
                      <a href="'.$this->lang.'/paste/download/'.$req['id'].'">'._('Download').'</a></div>';
            }
    
            $req = $this->paste->getChildsByPid();
            if ($req)
            {
                $i = 0;
                while($i < count($req))
                {
                    $this->maincontent .= '<div style="background-image: url(\'';

                    if ($req[$i]['id'] != $id)
                        $this->maincontent .= 'public/images/icons/actions/edit-paste.png';
                    else
                        $this->maincontent .= 'public/images/icons/places/folder.png';
        
                    $this->maincontent .= '\');
                      margin-left: 20px;border-left: 1px #8e8e8e dashed;background-position: 5px top;" class="button">
                      <strong>'.map_str(htmlspecialchars($req[$i]['title']), 60).'</strong> -
                      <a href="'.$this->lang.'/paste/show/'.$req[$i]['id'].'">'._('Show').'</a> -
                      <a href="'.$this->lang.'/paste/new/'.$req[$i]['id'].'/'.$req[$i]['pid'].'">'._('Edit').'</a> -
                      <a href="'.$this->lang.'/paste/download/'.$req[$i]['id'].'">'._('Download').'</a></div>';
        
                    $i ++;
                }
            }
            
            global $basedir;
            require($basedir.'/inc/data/language.php');
            $this->maincontent .= '<div class="code"><strong>'.$language[$this->paste->getLanguage()].'</strong>
                                   <br />'.$this->paste->getCode().'</div>';
        }
        else
            $this->maincontent .= _('Error: paste not found.');

        return $this->maincontent;
    }
}
?>