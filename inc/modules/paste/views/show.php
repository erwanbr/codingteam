<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2008 CodingTeam (See AUTHORS and THANKS for details)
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
    private $session, $db, $page, $error, $langlist, $lang;
    public $is_cachable, $metatags, $maincontent;
    
    function __construct($session, $db, $page, $error, $langlist, $lang)
    {
        // Variables
        $this->ct_session = $session;
        $this->ct_db = $db;
        $this->page = $page;
        $this->error = $error;
        $this->langlist = $langlist;
        $this->lang = $lang;
        
        $this->maincontent = '';
        
        // Cache activation
        $this->is_cachable = FALSE;

        // Security
        if (!array_key_exists(3, $this->page) || !is_numeric($this->page[3]))
            exit('Error.');

        // Paste class
        $this->paste = getClass('paste.paste', $this->ct_db);
        $id = $this->page[3];
        $this->object = $this->paste->load_by_id($id);

        if ($this->object)
            $title = sprintf(_('%s - Paste'), map_str(htmlspecialchars($this->paste->getTitle()), 50));
        else
            $title = _('Not found');

        // Meta tags
        $this->metatags = array('title'       => $title,
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showRSS()
    {
    }

    function treatForms()
    {
    }

    function showPage()
    {
        if ($this->object)
        {
            $id = $this->paste->getId();

            $this->maincontent .= '<div style="float: right;padding-left: 5px;margin-left: 5px;padding-right: 5px;
                              border-left: 1px #8e8e8e dashed;background: #FFFAFA;">
                    <a href="paste/download/'.$id.'">
                      <span style="background-image: url(\'public/images/icons/actions/document-save.png\');" class="button">
                        '._('Download').'</span></a>
                    <a href="paste/new/'.$id;
            if ($this->paste->getPid() != 0)
                $this->maincontent .= '/'.$this->paste->getPid();
            $this->maincontent .= '">
                      <span style="background-image: url(\'public/images/icons/actions/document-new.png\');" class="button">
                        '._('Edit').'</span></a></div>
    
            <h1>'.htmlspecialchars($this->paste->getTitle()).'</h1>';

            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_level($_SESSION['id'], 'moderator', $this->ct_db))
                {
                    $this->maincontent .= '<a href="paste/delete/'.$id.'"><img src="public/images/icons/actions/edit-delete.png" alt="delete" style="margin-right: 10px;" /></a>';
                }

            $nck = $this->paste->getUnregistered_nick();
            if (!empty($nck))
                $nickname = '<strong>'.htmlspecialchars($this->paste->getUnregistered_nick()).'</strong>';
            else
            {
                $user = getUser($this->paste->getRegistered_id(), $this->ct_db);
                $nick = htmlspecialchars($user->getNickname());
                $nickname = '<a href="users/show/'.$nick.'">'.$nick.'</a>';
            }
            $this->maincontent .= sprintf(_('Added by %1$s on %2$s.'), $nickname, '<em>'.i18nDate($this->paste->getDate(), $this->lang).'</em>').
                 '<br /><br />';
        
            $parent_req = $this->paste->getParent();
            if ($parent_req)
            {
                $this->maincontent .= '<div style="background-image: url(\'public/images/icons/places/user-home.png\');" class="button">
                      <strong>'.map_str(htmlspecialchars($parent_req['title']), 60).'</strong> - <a href="paste/show/'.$parent_req['id'].'">'._('Show').'</a> -
                      <a href="paste/new/'.$parent_req['id'].'">'._('Edit').'</a> -
                      <a href="paste/download/'.$parent_req['id'].'">'._('Download').'</a></div>';
            }
    
            $req = $this->paste->getChildsByPid();
            if ($req)
            {
                $i = 0;
                $precedent = $parent_req['id'];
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
                      <a href="paste/show/'.$req[$i]['id'].'">'._('Show').'</a> -
                      <a href="paste/new/'.$req[$i]['id'].'/'.$req[$i]['pid'].'">'._('Edit').'</a> -
                      <a href="paste/download/'.$req[$i]['id'].'">'._('Download').'</a>';

                    if (isset($precedent))
                        $this->maincontent .= ' - <a href="paste/diff/'.$precedent.':'.$req[$i]['id'].'">'._('Differences').'</a>';

                    $this->maincontent .='</div>';
        
                    $i ++;
                }
            }

            global $basedir;
            require($basedir.'/inc/data/language.php');
            $this->maincontent .= '
            <div class="code"><strong>'.$language[$this->paste->getLanguage()].'</strong>
            <br />'.$this->paste->getCode().'</div>';
        }
        else
            $this->maincontent .= _('Error: paste not found.');

        return $this->maincontent;
    }
}
?>