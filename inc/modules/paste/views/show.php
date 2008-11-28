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
        // Delete if rights
        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db))
            {
                // Clean POST values
                foreach ($_POST as $key => $value)
                    if (!is_scalar($value))
                        exit('Error.');

                if (isset($_POST['delete-paste']) && is_numeric($_POST['delete-paste']))
                {
                    $this->paste->removePaste($_POST['delete-paste']);
                    deleteCacheVersion('/paste/show/'.$_POST['delete-paste']);

                    global $baseurl;
                    Header ('Location: '.$baseurl.'paste');
                    exit();
                }
            }
    }

    function showPage()
    {
        if ($this->object)
        {
            $id = $this->paste->getId();

            $this->maincontent .= '<div style="float: right;padding-left: 5px;margin-left: 5px;padding-right: 5px;"
                    class="background_minor border_left">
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
                    $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post">
                      <p style="padding:0;margin:0;">
                        <input type="hidden" name="delete-paste" value="'.$id.'" />
                        <input type="submit" value="'.i18n('Delete this paste').'" />
                      </p>
                    </form>';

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
                    $this->maincontent .= '<div style="background-image: url(\'public/images/icons/actions/edit-paste.png\');
                      margin-left: 20px;background-position: 5px top;" class="button border_left_dashed">
                      <strong '.( ($req[$i]['id'] == $id) ? 'class="background_important"' : '' ).'>'.map_str(htmlspecialchars($req[$i]['title']), 60).'</strong> -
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

            $code_ = explode("\n", $_code);
            $code_future = '';
            $code = '<table class="code border_top border_left border_bottom" style="width: 99%;margin-top: 10px;margin-bottom: 10px;"><tr><td style="padding: 0;width: 1%;"><table>';
            $i = 1;
            foreach ($code_ as $line)
            {
                if ($i & 1)
                    $class = 'background_code_second';
                else
                    $class = 'background_code_first';

                $code .= '<tr id="line-'.$i.'"><td class="background_code_ln border_right" style="padding-right: 5px;min-width: 1.5em;width: 100%;text-align: right;"><a href="'.getURLByTags($this->page).'#line-'.$i.'">'.$i.'</a></td></tr>';
                $code_future .= '<tr><td class="'.$class.'"><pre>'.$line.'</pre></td></tr>';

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