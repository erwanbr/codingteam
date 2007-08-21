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

require(dirname(__FILE__).'/../globalFunctions.php');

class CodingTeam
{
    protected $jabber_server;
    protected $jabber_username;
    protected $jabber_password;
    protected $jabber_nickname;
    protected $jabber_resource;
    protected $mysql_hostname;
    protected $mysql_database;
    protected $mysql_username;
    protected $mysql_password;
    protected $ldap_server;
    protected $server_local;
    protected $server_domain;
    protected $auth_method;
    public $basedir;

    function __construct($basedir)
    {
        // Check if the configuration file exist
        if (!file_exists($basedir.'/inc/codingteam.cfg'))
            die ('There are no configuration file. CodingTeam cannot start.');
    
        // Check if the configuration file is well formed
        $xml = new DomDocument();
        $xml->load($basedir.'/inc/codingteam.cfg');
        if (!$xml->schemaValidate($basedir.'/inc/codingteam-conf.xsd'))
            die ('The configuration file is not well formed. CodingTeam cannot start.');

        // Import configuration
        $xml = simplexml_load_file($basedir.'/inc/codingteam.cfg');        
        $this->jabber_server = $xml->jabber->server;
        $this->jabber_username = $xml->jabber->username;
        $this->jabber_password = $xml->jabber->password;
        $this->jabber_nickname = $xml->jabber->nickname;
        $this->jabber_resource = $xml->jabber->resource;
        $this->mysql_hostname = $xml->mysql->hostname;
        $this->mysql_database = $xml->mysql->database;
        $this->mysql_username = $xml->mysql->username;
        $this->mysql_password = $xml->mysql->password;
        $this->ldap_server = $xml->ldap->server;
        $this->server_local = $xml->mysql->local;
        $this->server_domain = $xml->mysql->domain;

        // Automatically select authentification method
        if (empty($this->mysql_hostname))
            $this->auth_method = 'ldap'; 
        else
            $this->auth_method = 'mysql';

        // Class: mysql
        require($basedir.'/inc/db/mysql.php');
        $ct_db = new mysql($this->mysql_hostname, $this->mysql_database, $this->mysql_username, $this->mysql_password);

        // Class: Session
        require($basedir.'/inc/classes/session.php');
        $ct_session = new Session();
        $ct_session->init($_SERVER['REMOTE_ADDR'], $this->auth_method, date('d/m/Y'), date('H:i:s'), $ct_db);

        // Get request, data and show the page !
        if (!ereg('^[a-z0-9/]+$', $_SERVER['REQUEST_URI']))
            die(_('Fatal error: argument not receivable.'));
        
        $pagetag = explode('/', $_SERVER['REQUEST_URI']);
        foreach ($pagetag as $tag_ => $value)
            $tag[$i++] = $value;
        
        if ($tag[1] == 'fr')
            $lang = 'fr_FR.UTF8';
        elseif ($tag[1] == 'en')
            $lang = 'en_EN.UTF8';
        elseif (empty($tag[1]) OR $tag[1] != 'fr' OR $tag[1] != 'en')
        {
            Header ('Status: 301 Moved Permanently', false, 301);
            $lg = substr($_SERVER["HTTP_ACCEPT_LANGUAGE"], 0, 2);
            if ($_SERVER['REQUEST_URI'] == '/')
                $request = '/index';
            else
                $request = $_SERVER['REQUEST_URI'];
            switch($lg)
            {
                case 'fr':
                    Header ('Location: /fr'.$request);
                break;

                case 'en':
                    Header ('Location: /en'.$request);
                break;
                
                default:
                    Header ('Location: /en'.$request);
                break;
            }
        }
        else
            exit('<h1>This language doesn\'t exist ... yet !</h1><p>If you speak this language
                correctly, you can get involved in the CodingTeam project by translating the software
                into your language.</p>
                <p>For more information: contact us at <b>info</b>@<b>codingteam.net</b> or join us 
                on Jabber
                (MUC: codingteam@conference.codingteam.net) !</p>');

        // Start Gettext support
        setlocale(LC_ALL, $lang);
        bindtextdomain('codingteam', 'i18n');
        textdomain('codingteam');

        if(is_dir($basedir.'/inc/modules/'.$tag[2]) AND $tag[2] != '')
        {
            require($basedir.'/inc/classes/template.php');
            $ct_view = new Template($basedir.'/inc/templates/main.tpl', $_SERVER['REQUEST_URI'], $ct_session, $ct_db, $basedir);
        }
        else
            die(_('Fatal error: requested module doesn\'t exist.'));
    }

}
?>