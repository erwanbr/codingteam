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

require(dirname(__FILE__).'/../globalFunctions.php');

class CodingTeam
{
    protected $jabber_server, $jabber_username, $jabber_password, $jabber_nickname, $jabber_resource,
    $mysql_hostname, $mysql_database, $mysql_username, $mysql_password, $server_local, $server_domain,
    $omnipresence_url, $omnipresence_jid;
    public $basedir, $ct_get_uri, $baseurl, $mailfrom;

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
        $this->omnipresence_jid = $xml->jabber->omnipresencejid;
        $this->omnipresence_url = $xml->jabber->omnipresenceurl;
        $this->mysql_hostname = $xml->mysql->hostname;
        $this->mysql_database = $xml->mysql->database;
        $this->mysql_username = $xml->mysql->username;
        $this->mysql_password = $xml->mysql->password;
        $this->server_local = $xml->server->local;
        $this->server_domain = $xml->server->domain;
        $this->server_mailfrom = $xml->server->mailfrom;

        // `From` headers for mail
        global $mailfrom;
        $mailfrom = $this->server_mailfrom;

        // Automatically select the base url
        global $baseurl;
        if (strrpos($this->server_local, $_SERVER['SERVER_NAME']))
            $baseurl = $this->server_local;
        elseif (strrpos($this->server_domain, $_SERVER['SERVER_NAME']))
            $baseurl = $this->server_domain;
        else
            die ('The server address doesn\'t match. CodingTeam cannot start.');

        // Request GET data
        $this->ct_get_uri = $_SERVER['REQUEST_URI'];
        $pagetag = explode('/', $this->ct_get_uri);
        
        // Remove empty data
        foreach ($pagetag as $key => $value)
            if (empty($value))
                unset($pagetag[$key]);

        // List all available language        
        $langar1 = array();
        $langar2 = array();
        $langdir = opendir($basedir.'/i18n/');
        while ($cdl = readdir($langdir))
            if (mb_substr($cdl, 0, 1) != '.')
            {
                array_push($langar1, $cdl);
                array_push($langar2, mb_substr($cdl, 0, 2));
            }

        // Sort langs alphabetically
        sort($langar1);
        sort($langar2);

        // Define the language
        if (in_array($pagetag[1], $langar2))
        {
            $key = array_search($pagetag[1], $langar2);
            $lang = $langar1[$key];
            
            if (empty($pagetag[2]))
            {
                Header ('Status: 301 Moved Permanently', false, 301);
                Header ('Location: '.$baseurl.$pagetag[1].'/index');
            }
        }
        elseif ($pagetag[1] == 'api' OR $pagetag[1] == 'rss')
            $lang = 'en';
        else
        {
            // Organize data
            $context = '';
            $context_ = $pagetag;
            
            foreach ($context_ as $key => $value)
                $context .= '/'.$value;
            
            if (empty($context))
                $context = '/index';

            // Send pretty headers
            Header ('Status: 301 Moved Permanently', false, 301);

            // Get the navigator language
            if (mb_substr($_SERVER["HTTP_ACCEPT_LANGUAGE"], 0, 2))
                $lgu = mb_substr($_SERVER["HTTP_ACCEPT_LANGUAGE"], 0, 2);

            // Proceed the redirection
            if (in_array($lgu, $langar2))
                Header ('Location: '.$baseurl.$lgu.$context);
            else
                Header ('Location: '.$baseurl.'en'.$context);

            // Even if the redirection bug, the program exit
            exit();
        }

        // Error class
        require ($basedir.'/inc/classes/error.php');
        global $error;
        $error = new ErrorHandler($lang, $baseurl, $basedir);

        // Handler function
        function ecatch ($errno, $errstr, $errfile, $errline, $errcontext)
        {
            global $error;
        
            if ($errno != 8 && $errno != 1024)
                $error->displayError(array($errno, $errstr, $errfile, $errline, $errcontext), 3);

            return $errno;
        }

        // Start errors catcher
        set_error_handler('ecatch', E_ALL);

        // Start Gettext support
        setlocale(LC_ALL, $lang);
        bindtextdomain('codingteam', $basedir.'/i18n');
        textdomain('codingteam');

        // Class: mysql
        require($basedir.'/inc/db/mysql.php');
        $ct_db = new mysql($this->mysql_hostname, $this->mysql_database, $this->mysql_username, $this->mysql_password, $error);

        // Class: Session
        require($basedir.'/inc/classes/session.php');
        $ct_session = new Session($ct_db, $error);
        $ct_session->init($_SERVER['REMOTE_ADDR']);

        // Load module
        require($basedir.'/inc/classes/template.php');
        $ct_view = new Template($basedir.'/inc/templates/main.tpl', $this->ct_get_uri, $ct_session, $ct_db, $basedir,
                                $baseurl, $langar2, $error);
    }
}
?>
