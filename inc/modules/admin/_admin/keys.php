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
    public $config;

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

        // Meta tags
        $title = i18n('Keys editor - Admin - Administration');
        $this->metatags = array('title' => $title);

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator',
                          $this->ct_session, $this->error, $this->ct_db);

        $this->config = getClass('config', $this->ct_db);
    }

    function treatForms()
    {
        if (count($_POST) >= 8)
        {
            foreach ($_POST as $key => $value)
                if (!is_scalar($value))
                    exit('Error.');

            foreach ($_POST as $key_ => $value)
            {
                $key = explode('_', $key_);

                $group = $key[1];
                $field = $key[2];
                $value = $this->ct_db->cleanentry($value, TRUE);
            
                $listkeys = $this->config->update($group, $field, $value);
            }

            deleteCacheVersion('-', TRUE);
            Header('Location: '.CT_BASEURL.'admin/admin/keys');
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'admin-keys.tpl';

        $construct['keys'] = array();

        global $ct_dbconfig;
        ksort($ct_dbconfig);

        foreach ($ct_dbconfig as $group)
        {
            $keys = array();
            ksort($group);

            foreach ($group as $key)
            {
                $inputname = $key['group'].'_'.$key['field'];
                $field = $key['field'];
                $text = $key['text'];
                $value = htmlspecialchars($key['value']);

                if (!empty($text))
                {
                    array_push($keys, array('inputname' => $inputname,
                                            'field' => $field,
                                            'text' => $text,
                                            'value' => $value));
                }
            }

            array_push($construct['keys'], array('name' => $key['group'],
                                                 'keys' => $keys));
        }

        return $construct;
    }
}
?>