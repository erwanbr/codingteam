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

/**
 * @file
 * This file contains the ErrorHandler class
 *
 * Handle all PHP and CodingTeam errors, show and exit.
 */


/**
 * ErrorHandler class
 */
class ErrorHandler
{
    public $lang, $baseurl, $basedir;

    function __construct ($lang, $baseurl, $basedir)
    {
        $this->lang = $lang;
        $this->baseurl = $baseurl;
        $this->basedir = $basedir;
    }


    /**
     * Load the view
     *
     * Generate a pretty textarea with optional Javascript content.
     * @param $error
     *   The error message.
     * @param $status
     *   The error status.
     * @param $http (optional)
     *   HTTP Headers to send.
     */
    function displayError ($error, $status, $http='')
    {
        // In this file, if an external server (for OpenForge extern search) is not
        // online, we get an ugly warning, just ignore it (that's not so bad, that's
        // just a work-around: WARNING shouldn't be blocking, but our class make them so).
        if ($error[0] == 2 && $error[2] == $this->basedir.'/inc/modules/search/views/default.php')
            return FALSE;

        // Same work to prevent ugly errors when subversion isn't callable
        if ($error[0] == 2 && $error[2] == $this->basedir.'/inc/classes/subversion.php' &&
            mb_substr($error[1], 0, 125) == "SimpleXMLElement::__construct() [<a href='http://www.php.net/simplexmlelement.--construct'>simplexmlelement.--construct</a>]:")
            return FALSE;

        // Always, same work to prevent ugly errors when documenters are bad guys
        if ($error[0] == 2 && $error[2] == $this->basedir.'/inc/classes/textview.php')
            return FALSE;

        // I don't understand PDO. Sometimes it works, sometimes not. Without any good reason.
        // But I don't want to annoy end-users with that. And I'm investigating this bug. But I
        // just don't find another way to "fix" that. It's ugly, yes. You can slap me for that.
        // Oh, slap me more! I like that!
        if ($error[0] == 2 && $error[2] == $this->basedir.'/inc/classes/db.php')
            return FALSE;

        if (!empty($http))
            Header('HTTP/1.0 '.$http);

        // Error status
        if ($status == 0)
            $erstat = i18n('Banal');
        elseif ($status == 1)
            $erstat = i18n('Important');
        elseif ($status == 2)
            $erstat = i18n('Critical');
        elseif ($status == 3)
            $erstat = i18n('Internal error');
        else
            exit('Error.');

        $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
                <html xmlns="http://www.w3.org/1999/xhtml" lang="{tpl:lang}" xml:lang="{tpl:lang}">
                <head>
                    <base href="{tpl:baseurl}" />
                    <title>'.i18n('An error has occured').' - CodingTeam</title>
                    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                    <link href="{tpl:cssdir}default.css" rel="stylesheet" type="text/css" />
                    <link href="{tpl:logosimages}ct_cube.ico" rel="shortcut icon" />
                </head>
                <body>
                    <div id="container">
                        <div id="content">
                            <h1>'.i18n('An error has occured.').'</h1>
                            <p>&nbsp;</p>
                            <div class="error-{erstat}">{error}</div>
                            <p>&nbsp;</p>
                            {text}
                        </div>
                    </div>
                </body>
                </html>';

        // Globals
        $temp['tpl:lang'] = $this->lang;
        $temp['tpl:baseurl'] = $this->baseurl;
        $temp['tpl:cssdir'] = 'inc/templates/';
        $temp['tpl:logosimages'] = 'public/images/logos/';
        $temp['erstat'] = $status;

        // Error
        if ($status == 3)
        {
            switch ($error[0])
            {
                case 1:
                    $errmsg = 'E_ERROR';
                    break;
                case 2:
                    $errmsg = 'E_WARNING';
                    break;
                case 4:
                    $errmsg = 'E_PARSE';
                    break;
                case 8:
                    $errmsg = 'E_NOTICE';
                    break;
                case 2048:
                    $errmsg = 'E_STRICT';
                    break;
                default:
                    $errmsg = 'E_UNKNOWN';
            }
        
            $temp['error'] = i18n('An error occured.').'<br />'.$error[1].' ('.$error[0].' - '.$errmsg.')<br />'.i18n('In: %(file)s at line %(line)d', array('file' => $error[2],
                                                                                                                                                             'line' => $error[3]
                                                                                                                                                            ));
        }
        else
            $temp['error'] = $error;

        if ($status == 0)
            $temp['text'] = '<a href="'.$baseurl.'">'.i18n('Go to the index').'</a>';
        else
        {
            ob_start();
                print_r($error[4]);
            $datas = ob_get_clean();

            $temp['text'] = '<table style="width: 100%;">
                             <tr><td class="background_table_first">'.i18n('Bug status:').'</td>
                                 <td class="background_table_first"><strong>'.$erstat.'</strong></td></tr>
                             <tr><td class="background_table_second">'.i18n('Affects:').'</td>
                                 <td class="background_table_second"><strong><a href="http://'.$_SERVER['SERVER_NAME'].'">'.$_SERVER['SERVER_NAME'].'</a></strong></td></tr>
                             <tr><td class="background_table_first">'.i18n('CodingTeam version:').'</td>
                                 <td class="background_table_first"><strong>'.file_get_contents($this->basedir.'/VERSION').'</strong></td></tr>
                             <tr><td class="background_table_second" style="width: 150px;">'.i18n('Server identification:').'</td>
                                 <td class="background_table_second">'.str_replace('address', 'strong', $_SERVER['SERVER_SIGNATURE']).'</td></tr>
                             <tr><td class="background_table_first">'.i18n('Date/time:').'</td>
                                 <td class="background_table_first">'.date('Y-m-d H:i:s').'</td></tr>
                          </table>
                          <p>&nbsp;</p>
                          <p>'.i18n('What to do if you can reproduce this bug.').'</p>
                          <div class="error-"><ul>
                              <li class="li"><strong>'.i18n('Contact your server admin').'</strong><br />
                              '.i18n('It is the first thing to do when you see a bug on your forge.').'</li>
                              <li class="li"><strong>'.i18n('Report this bug to upstream').'</strong><br />
                              '.i18n('You can send all datas on this page to the CodingTeam bug tracker at this page: %(url)s.',
                                     array('url' => '<a href="http://www.codingteam.net/project/codingteam/bugs">http://www.codingteam.net/project/codingteam/bugs</a>')).'<br />
                              '.i18n('Be careful not to transmit private data! Also, be sure that this bug concerns only the CodingTeam development team.').'</li>
                          </ul></div>';
        }

        // Parse the template
        foreach ($temp as $key => $value)
        {
            $search[] = '{'.$key.'}';
            $replace[] = $value;
        }
        $output = str_replace($search, $replace, $html);
        
        echo $output;
        exit();
    }
}
?>