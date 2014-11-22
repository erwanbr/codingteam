#!/usr/bin/env php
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

// Retrieve STDIN data
$stdin_arr = array();
$stdin = fopen('php://stdin', 'r');
while ($buffer = fgets($stdin))
    array_push($stdin_arr, $buffer);

// Find were we are
$base = dirname(__FILE__);
$whereis = '/scripts/miscellaneous';
$length = -mb_strlen($whereis);

if (mb_substr($base, $length, mb_strlen($base)) == $whereis)
{
    // Set the CodingTeam basedir
    $basedir = mb_substr($base, 0, $length);
    define('CT_BASEDIR', $basedir);
    require($basedir.'/inc/globalFunctions.php');

    // Check if the configuration file exist
    if (!file_exists($basedir.'/inc/codingteam.cfg'))
        die ('There are no configuration file. CodingTeam cannot start.');

    // Check if the configuration file is well formed
    $xml = new DomDocument();
    $xml->load($basedir.'/inc/codingteam.cfg');
    if (!$xml->schemaValidate($basedir.'/inc/codingteam-conf.xsd'))
        exit('POST-COMMIT HOOK FAILED');

    // Import configuration
    $xml = simplexml_load_file($basedir.'/inc/codingteam.cfg');
    $db_type = $xml->db->type;
    $db_hostname = $xml->db->hostname;
    $db_database = $xml->db->database;
    $db_username = $xml->db->username;
    $db_password = $xml->db->password;
    date_default_timezone_set($xml->config->timezone);
    $ml_domain = $xml->config->mldomain;

    // Database connection
    require($basedir.'/inc/classes/db.php');
    $ct_db = new Database($db_type, $db_hostname, $db_database,
                          $db_username, $db_password);

    // Fetch Email headers
    $email_headers = array();
    $email_content = '';
    $delimiter = FALSE;

    foreach ($stdin_arr as $line)
    {
        if (!$delimiter)
        {
            $arrs = explode(': ', $line);

            if (count($arrs) == 2)
                $email_headers[$arrs[0]] = mb_substr($arrs[1], 0, mb_strlen($arrs[1]) - 1);

            if (trim($line) == '')
                $delimiter = TRUE;
        }
        else
            $email_content .= $line."\n";
    }

    // Die if insufficient informations
    $mandatory = array('From', 'To', 'Subject', 'Message-Id');
    foreach ($mandatory as $value)
        if (!array_key_exists($value, $email_headers))
            exit('Error.');

    $email_from = NULL;
    $email_to = NULL;

    // Retrieve important data
    $re = '/([\\w-+]+(?:\\.[\\w-+]+)*@(?:[\\w-]+\\.)+[a-zA-Z]{2,7})/is';

    if ($c = preg_match_all($re, $email_headers['From'], $matches))
       $email_from = $matches[1][0];

    if ($c = preg_match_all($re, $email_headers['To'], $matches))
       $email_to = $matches[1][0];

    if (is_null($email_from) || is_null($email_to))
        exit('Error.');

    // Mailing-list
    $exp = explode('@', $email_to);
    if (count($exp) == 2 && $exp[1] == $ml_domain)
    {
        $teams_cl = getClass('teams.teams', $ct_db);
        $loaded = $teams_cl->load($exp[0], 'dbname');
        if (!$loaded || !$teams_cl->getActivatemailinglist())
            exit('Error');

        // Retrieve list data
        $list_name = $teams_cl->getName();
        $list_dbna = $teams_cl->getDbname();

        // Fear of the infinite loop!
        $list_id = $list_name.' <'.$list_dbna.'.'.$ml_domain.'>';
        if (array_key_exists('List-Id') && $email_headers['List-Id'] == $list_id)
            exit('Error.');

        // Set list headers
        $returnpath = $list_dbna.'@'.$ml_domain;
        $email_headers['Return-Path'] = $returnpath;
        $email_headers['Reply-To'] = $returnpath;
        $email_headers['List-Id'] = $list_id;

        if (array_key_exists('X-Mailer', $email_headers))
            unset($email_headers['X-Mailer']);

        if (array_key_exists('MIME-Version', $email_headers))
            unset($email_headers['MIME-Version']);

        // Gather all e-mail addresses
        $user_has_ml_activated = FALSE;
        $teams_us = $teams_cl->getMembers();
        $teams_ml = array();
        foreach ($teams_us as $k => $v)
            if ($teams_cl->getMailingListSettingMember($v))
            {
                $user = getUser($v, $ct_db);
                $eml = $user->getEmail();
                array_push($teams_ml, $eml);

                if ($eml == $email_from)
                    $user_has_ml_activated = TRUE;
            }

        // Die if the user is not in the list of the team members that have
        // activated mailing-list support.
        if (!$user_has_ml_activated)
            exit('Error.');

        // Change subject
        $initial_subject = $email_headers['Subject'];
        $prepend_subject = '['.$list_name.'] ';
        $prepend_answer = 'Re: '.$prepend_subject;
        if (mb_substr($initial_subject, 0, mb_strlen($prepend_subject)) != $prepend_subject)
            $email_headers['Subject'] = $prepend_subject.$initial_subject;
        elseif (mb_substr($initial_subject, 0, mb_strlen($prepend_answer)) != $prepend_answer)
            $email_headers['Subject'] = $prepend_answer.$initial_subject;

        foreach ($teams_ml as $recipient)
        {
            // Create the email
            $email_text = wordwrap($email_content, 70);
            $headers = 'X-Mailer: PHP/'.phpversion()."\n".
                       'MIME-Version: 1.0'."\n";

            foreach ($email_headers as $key => $value)
                $headers .= $key.': '.$value."\n";

            // Send it!
            mail($recipient, $email_headers['Subject'], $email_text, $headers);
        }
    }
}
?>