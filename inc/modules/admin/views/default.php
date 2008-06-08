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

        // Meta tags
        $this->metatags = array('title'       => i18n('Administration'),
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator', $this->ct_session, $this->error, $this->ct_db);
    }

    function treatForms()
    {
    }

    function showPage()
    {
        global $basedir, $baseurl;

        $this->maincontent = '<h1>'.i18n('Administration').'</h1>'.
        i18n('Welcome on the CodingTeam administration panel.').
        '<table style="width: 100%;margin-top: 20px;">
        <thead><tr>
        <th style="width: 30%;">'.i18n('Server informations').'</th>
        <th>'.i18n('Value').'</th>
        </tr></thead>
        <tbody>

        <tr>
        <td>'.i18n('CodingTeam version').'</td>
        <td><em>'.file_get_contents($basedir.'/VERSION').'</em></td>
        </tr>

        <tr>
        <td>'.i18n('Base directory').'</td>
        <td><em>'.$basedir.'</em></td>
        </tr>

        <tr>
        <td>'.i18n('Base URL').'</td>
        <td><em>'.$baseurl.'</em></td>
        </tr>

        <tr>
        <td>'.i18n('Server identification').'</td>
        <td>'.str_replace('address', 'em', $_SERVER['SERVER_SIGNATURE']).'</td>
        </tr>

        </tbody>
        </table>';
    
        return $this->maincontent;
    }
}
?>