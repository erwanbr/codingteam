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

require(dirname(__FILE__).'/../globalFunctions.php');

class CodingTeam
{
    protected $db_type, $db_path, $db_hostname, $db_database, $db_username, $db_password;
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
        $this->db_type = $xml->db->type;
        $this->db_path = $xml->db->path;
        $this->db_hostname = $xml->db->hostname;
        $this->db_database = $xml->db->database;
        $this->db_username = $xml->db->username;
        $this->db_password = $xml->db->password;

        // Automatically select the base url
        global $baseurl;

        if ($_SERVER['HTTPS'] == 'on')
            $url_prefix = 'https';
        else
            $url_prefix = 'http';

        $baseurl = $url_prefix.'://'.$_SERVER['SERVER_NAME'].'/';

        // Request GET data
        $this->ct_get_uri = $_SERVER['REQUEST_URI'];
        $pagetag = explode('/', $this->ct_get_uri);

        // Remove empty data
        foreach ($pagetag as $key => $value)
            if (empty($value) || $value != 0)
                unset($pagetag[$key]);

        // Redirect if no request
        if (count($pagetag) == 0)
        {
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.$baseurl.'index');
        }

        // List all available language
        $langlist = array();
        $langdir = opendir($basedir.'/i18n/');
        while ($cdl = readdir($langdir))
            if (mb_substr($cdl, 0, 1) != '.')
            {
                $langlist[mb_substr($cdl, 0, 2)] = $cdl;
            }

        // Get the language of the client and select it
        // This choice can be changed by user configuration
        $accept_language = explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE']);

        foreach ($accept_language as $value) 
        {
            // Get the language code
            $choice = mb_substr($value, 0, 2); 

            // Check if the language is in the list 
            if (array_key_exists($choice, $langlist))
            {
                $lang = $langlist[$choice];
                break;
            }

        }
        // No language found, use english (default)
        if (empty($lang))
            $lang = 'en_GB';

        // Start Gettext support
        putenv('LANG='.$lang.'.UTF-8');
        setlocale(LC_ALL, $lang.'.UTF-8');
        bindtextdomain('codingteam', $basedir.'/i18n');
        textdomain('codingteam');
        bind_textdomain_codeset('codingteam', 'UTF-8');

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

        // Class: Database layer
        require($basedir.'/inc/classes/db.php');
        $ct_db = new Database($this->db_type, $this->db_path, $this->db_hostname, $this->db_database, 
                              $this->db_username, $this->db_password, $error);

        // Class: Session
        require($basedir.'/inc/classes/session.php');
        $ct_session = new Session($ct_db, $error);
        $ct_session->init($_SERVER['REMOTE_ADDR']);

        if (!empty($_SESSION['lang']))
            if (array_key_exists($_SESSION['lang'], $langlist))
                $lang = $langlist[$_SESSION['lang']];
            else
                $lang = 'en_GB';

        // Change lang
        putenv('LANG='.$lang.'.UTF-8');
        setlocale(LC_ALL, $lang.'.UTF-8');

        // Send headers
        Header('Content-Language: '.$lang);
        Header('Content-Type: text/html; charset=UTF-8');

        // Load module
        require($basedir.'/inc/classes/template.php');
        $ct_view = new Template($basedir.'/inc/templates/main.tpl', $this->ct_get_uri, $ct_session, $ct_db, $basedir,
                                $baseurl, $langlist, $lang, $error);
    }
}
?>