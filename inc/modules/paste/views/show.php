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
    public $metatags, $maincontent;
    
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

        // Security
        if (!array_key_exists(3, $this->page) || !is_numeric($this->page[3]))
            exit('Error.');

        // Paste class
        $this->paste = getClass('paste.paste', $this->ct_db);
        $id = $this->page[3];
        $this->object = $this->paste->load_by_id($id);

        if ($this->object)
            $title = i18n('%(title)s - Paste', array('title' => map_str(htmlspecialchars($this->paste->getTitle()), 50)));
        else
            $title = i18n('Not found');

        // Meta tags
        $this->metatags = array('title'       => $title,
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showFeed()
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
                        '.i18n('Download').'</span></a>
                    <a href="paste/new/'.$id;
            if ($this->paste->getPid() != 0)
                $this->maincontent .= '/'.$this->paste->getPid();
            $this->maincontent .= '">
                      <span style="background-image: url(\'public/images/icons/actions/document-new.png\');" class="button">
                        '.i18n('Edit').'</span></a></div>
    
            <h1>'.htmlspecialchars($this->paste->getTitle()).'</h1>';

            $this->maincontent .= '<table style="width: 100%;"><tr><td style="width: 20%;">
            '.show_user_infos($this->paste->getUnregistered_nick(), $this->paste->getRegistered_id(), $this->ct_db, $this->lang, FALSE).'</td>
            <td style="vertical-align: top;"><em>'.i18n('Added on %(date)s', array('date' => i18nDate($this->paste->getDate(), $this->lang))).'</em>';

            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db))
                    $this->maincontent .= '<br /><a href="paste/delete/'.$id.'">'.i18n('Delete this paste').'</a>';

            $this->maincontent .= '</td></tr></table>';

            $parent_req = $this->paste->getParent();
            if ($parent_req)
            {
                $this->maincontent .= '<div style="background-image: url(\'public/images/icons/places/user-home.png\');" class="button">
                      <strong>'.map_str(htmlspecialchars($parent_req['title']), 60).'</strong> - <a href="paste/show/'.$parent_req['id'].'">'.i18n('Show').'</a> -
                      <a href="paste/new/'.$parent_req['id'].'">'.i18n('Edit').'</a> -
                      <a href="paste/download/'.$parent_req['id'].'">'.i18n('Download').'</a></div>';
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
                      <a href="paste/show/'.$req[$i]['id'].'">'.i18n('Show').'</a> -
                      <a href="paste/new/'.$req[$i]['id'].'/'.$req[$i]['pid'].'">'.i18n('Edit').'</a> -
                      <a href="paste/download/'.$req[$i]['id'].'">'.i18n('Download').'</a>';

                    if (isset($precedent))
                        $this->maincontent .= ' - <a href="paste/diff/'.$precedent.':'.$req[$i]['id'].'">'.i18n('Differences').'</a>';

                    $this->maincontent .='</div>';
        
                    $i ++;
                }
            }

            $_code = $this->paste->getCode();
/*            
            $code_ = explode("\n", $_code);
            $code = '<table style="width: 99%;border-top: 1px #ccc solid;border-left: 1px #ccc solid;margin-top: 20px;">';
            $i = 1;
            foreach ($code_ as $line)
            {
                if ($i & 1)
                    $color = '#F0FFFF';
                else
                    $color = '#FFF0F5';

                $code .= '<tr id="line-'.$i.'">
                <td style="width: 2.0em;background: #FAF0E6;border-right: 1px #ccc solid;text-align: right;">
                        <a href="'.getURLByTags($this->page).'#line-'.$i.'">'.$i.'</a></td>
                <td style="padding-left: 10px;background: '.$color.';overflow: auto;"><pre>'.$line.'</pre></td>
                </tr>';

                $i ++;
            }
            $code .= '</table>';
*/


            $code_ = explode("\n", $_code);
            $code_future = '';
            $code = '<table style="width: 99%;border-top: 1px #ccc solid;border-left: 1px #ccc solid;margin-top: 10px;margin-bottom: 10px;"><tr><td style="padding: 0;width: 1%;"><table>';
            $i = 1;
            foreach ($code_ as $line)
            {
                if ($i & 1)
                    $color = '#F0FFFF';
                else
                    $color = '#FFF0F5';

                $code .= '<tr id="line-'.$i.'"><td style="width: 2.0em;background: #FAF0E6;border-right: 1px #ccc solid;text-align: right;"><a href="'.getURLByTags($this->page).'#line-'.$i.'">'.$i.'</a></td></tr>';
                $code_future .= '<tr><td style="padding-left: 10px;background: '.$color.';overflow: auto;"><pre>'.$line.'</pre></td></tr>';

                $i ++;
            }
            $code .= '</table></td><td style="padding: 0;width: 99%;"><table style="width: 100%;overflow: auto;">'.$code_future.'</table></td></tr></table>';





            global $basedir;
            require($basedir.'/inc/data/language.php');
            $this->maincontent .= $code;
        }
        else
            $this->maincontent .= i18n('Error: paste not found.');

        return $this->maincontent;
    }
}
?>