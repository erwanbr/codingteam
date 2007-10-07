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
    protected $jabber_server, $jabber_username, $jabber_password, $jabber_nickname, $jabber_resource,
    $mysql_hostname, $mysql_database, $mysql_username, $mysql_password, $ldap_server, $server_local,
    $server_domain, $auth_method;
    public $basedir, $ct_get_uri, $baseurl;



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
        $this->server_local = $xml->server->local;
        $this->server_domain = $xml->server->domain;

        // Automatically select authentification method
        if (empty($this->mysql_hostname))
            $this->auth_method = 'ldap'; 
        else
            $this->auth_method = 'mysql';

        // Automatically select the base url
        global $baseurl;
        if (strrpos($this->server_local, $_SERVER['SERVER_NAME']))
            $baseurl = $this->server_local;
        else
            $baseurl = $this->server_domain;

        // Class: mysql
        require($basedir.'/inc/db/mysql.php');
        $ct_db = new mysql($this->mysql_hostname, $this->mysql_database, $this->mysql_username, $this->mysql_password);

        // Class: Session
        require($basedir.'/inc/classes/session.php');
        $ct_session = new Session($ct_db);
        $ct_session->init($_SERVER['REMOTE_ADDR'], $this->auth_method, date('d/m/Y'), date('H:i:s'));

        // Get request, data and show the page !
        $this->ct_get_uri = $ct_db->cleanentry($_SERVER['REQUEST_URI'], TRUE);
        
        $pagetag = explode('/', $this->ct_get_uri);
        $i = 0;
        foreach ($pagetag as $tag_ => $value)
            $tag[$i++] = $value;
        
        if ($tag[1] == 'fr')
            $lang = 'fr_FR.UTF8';
        elseif ($tag[1] == 'en')
            $lang = 'en_EN.UTF8';
        else
        {
            Header ('Status: 301 Moved Permanently', false, 301);
            $lg = mb_substr($_SERVER["HTTP_ACCEPT_LANGUAGE"], 0, 2);
            if ($this->ct_get_uri == '/')
                $request = '/index';
            else
                $request = $this->ct_get_uri;
            switch($lg)
            {
                case 'fr':
                    Header ('Location: '.$baseurl.'fr'.$request);
                break;

                case 'en':
                    Header ('Location: '.$baseurl.'en'.$request);
                break;
                
                default:
                    Header ('Location: '.$baseurl.'en'.$request);
                break;
            }
        }

        // Start Gettext support
        setlocale(LC_ALL, $lang);
        bindtextdomain('codingteam', 'i18n');
        textdomain('codingteam');

        // Attempting to log in
        $ct_session->autologin();

        // Load module
        if(is_dir($basedir.'/inc/modules/'.$tag[2]) AND !empty($tag[2]))
        {
            require($basedir.'/inc/classes/template.php');
            $ct_view = new Template($basedir.'/inc/templates/main.tpl', $this->ct_get_uri, $ct_session, $ct_db, $basedir,
                                                                                                                    $baseurl);
        }
        else
            die(_('Fatal error: requested module doesn\'t exist.'));
    }

}
?>
