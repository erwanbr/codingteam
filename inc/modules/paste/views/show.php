<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2014 Erwan Briand <erwan@codingteam.net>
//
//   This program is free software: you can redistribute it and/or modify it
//   under the terms of the GNU Affero General Public License as published by
//   the Free Software Foundation, version 3 only.
//
//   This program is distributed in the hope that it will be useful, but
//   WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY
//   or FITNESS FOR A PARTICULAR PURPOSE. See the GNU Affero General Public
//   License for more details.
//
//   You should have received a copy of the GNU Affero General Public License
//   along with this program. If not, see <http://www.gnu.org/licenses/>.

class View {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $object,
           $paste;

    private $ct_session, $ct_db, $page, $error, $langlist, $lang;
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

        // Security
        if (!array_key_exists(3, $this->page) || !is_numeric($this->page[3]))
            exit('Error.');

        // Paste class
        $this->paste = getClass('paste.paste', $this->ct_db);
        $id = $this->page[3];
        $this->object = $this->paste->load_by_id($id);

        if ($this->object)
        {
            $title = map_str(htmlspecialchars($this->paste->getTitle()), 50);
            $title = i18n('%(title)s - Paste', array('title' => $title));
        }
        else
            $title = i18n('Not found');

        // Meta tags
        $this->metatags = array('title' => $title);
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

                if (isset($_POST['delete-paste']) &&
                    is_numeric($_POST['delete-paste']))
                {
                    $this->paste->removePaste($_POST['delete-paste']);
                    deleteCacheVersion('/paste/show/'.$_POST['delete-paste']);

                    Header ('Location: '.CT_BASEURL.'paste');
                    exit();
                }
            }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'show.tpl';

        if ($this->object)
        {
            $construct['paste_exists'] = TRUE;
            $id = $this->paste->getId();

            $construct['id'] = $id;
            $construct['pid'] = $this->paste->getPid();
            $construct['title'] = htmlspecialchars($this->paste->getTitle());

            if (!empty($this->paste->getUnregistered_nick()))
                $construct['user_infos'] = show_user_infos($this->paste->getUnregistered_nick(),
                                                           $this->ct_db, $this->lang);
            else
                $construct['user_infos'] = show_user_infos($this->paste->getRegistered_id(),
                                                           $this->ct_db, $this->lang);

            $construct['date'] = i18n('Added on %(date)s',
                              array('date' => i18nDate($this->paste->getDate(),
                                                       $this->lang)));

            $construct['is_admin'] = FALSE;
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db))
                    $construct['is_admin'] = TRUE;

            $parent_req = $this->paste->getParent();
            if ($parent_req)
            {
                $construct['has_parent'] = TRUE;

                $construct['parent_title'] = map_str(htmlspecialchars($parent_req['title']), 60);
                $construct['parent_link'] = 'paste/show/'.$parent_req['id'];
                $construct['parent_new'] = 'paste/new/'.$parent_req['id'];
                $construct['parent_down'] = 'paste/download/'.$parent_req['id'];
            }
            else
                $construct['has_parent'] = FALSE;

            $construct['children'] = array();
            $req = $this->paste->getChildsByPid();
            if ($req)
            {
                $i = 0;
                $precedent = $parent_req['id'];
                while($i < count($req))
                {
                    $child = array('title' => map_str(htmlspecialchars($req[$i]['title']), 60),
                                   'id' => $req[$i]['id'],
                                   'pid' => $req[$i]['pid']);

                    if (isset($precedent))
                        $construct['precedent'] = $precedent.':'.$req[$i]['id'];
                    else
                        $construct['precedent'] = FALSE;

                    array_push($construct['children'], $child);
                    $i ++;
                }
            }

            $_code = $this->paste->getCode();
            $_lang = $this->paste->getLanguage();
            $link = array(getURLByTags($this->page), '');
            $code = HTMLSourceView($_code, $_lang, FALSE, $link);

            $construct['code'] = $code;
        }
        else
            $construct['paste_exists'] = FALSE;


        return $construct;
    }
}
?>