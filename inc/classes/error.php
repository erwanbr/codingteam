<?php
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2009 CodingTeam (See AUTHORS and THANKS for details)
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

/**
 * @file
 * This file contains the ErrorHandler class
 *
 * Handle all PHP and CodingTeam errors, show them and exit.
 */


/**
 * ErrorHandler class
 */
class ErrorHandler
{
    public $lang, $show_debug, $log_errors, $show_notice;

    function __construct ($lang, $show_debug, $log_errors, $show_notice)
    {
        $this->lang = $lang;
        $this->show_debug = $show_debug;
        $this->log_errors = $log_errors;
        $this->show_notice = $show_notice;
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
        /* In this file, if an external server (for OpenForge extern search)
         * is not online, we get an ugly warning, just ignore it (that's not
         * so bad, that's just a work-around: WARNING shouldn't be blocking,
         * but our class make them so).
         */
        if (($error[0] == 2 || $error[0] == 8) && $error[2] == CT_BASEDIR.
            '/inc/modules/search/views/default.php')
            return FALSE;

        // Same work to prevent ugly errors when subversion isn't callable
        if ($error[0] == 2 && $error[2] == CT_BASEDIR.
            '/inc/classes/subversion.php' && mb_substr($error[1], 0, 125) ==
            "SimpleXMLElement::__construct() [<a href='http://www.php.net/".
            "simplexmlelement.--construct'>simplexmlelement.--construct</a>]:")
            return FALSE;

        // Same work to prevent ugly errors when documenters are bad boys
        if ($error[0] == 2 && $error[2] == CT_BASEDIR.
            '/inc/classes/textview.php')
            return FALSE;

        // Don't show E_STRICT and E_NOTICE for libs
        $libs = CT_BASEDIR.'/inc/libs';
        $nlibs = mb_strlen($libs);
        if (($error[0] == 2048 || $error[0] == 8)
            && mb_substr($error[2], 0, $nlibs) == $libs)
            return FALSE;

        /* I don't understand PDO. Sometimes it works, sometimes not. Without
         * any good reason. But I don't want to annoy end-users with that.
         * And I'm investigating this bug. But I just don't find another way
         * to "fix" that. It's ugly, yes. You can slap me for that.
         * Oh, slap me more! I like that!
         */
        if ($error[0] == 2 && $error[2] == CT_BASEDIR.'/inc/classes/db.php')
            return FALSE;

        /* Error logging.
         * If you enable error logging, don't forget to create a error.log file
         * in the CodingTeam root directory and allow Apache HTTPD to write in
         * this file.
         */

        if ($status == 3)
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

        // Log the error into a file
        if ($this->log_errors && $status == 3)
        {
            $file = CT_BASEDIR.'/error.log';
            $data = '['.date('Y-m-d H:i:s').'] ['.$errmsg.'] [client '.
                    $_SERVER['REMOTE_ADDR'].'] '.$error[1]. ' '.
                    "'".$_SERVER['REQUEST_URI']."'".' (file: '.$error[2].'@'.
                    $error[3].')'."\n";

            file_put_contents($file, $data, FILE_APPEND | LOCK_EX);
        }

        // If the configuration tell to ignore E_NOTICE
        if (!$this->show_notice)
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
        $temp['tpl:baseurl'] = CT_BASEURL;
        $temp['tpl:cssdir'] = 'inc/templates/';
        $temp['tpl:logosimages'] = 'public/images/logos/';
        $temp['erstat'] = $status;

        // Error
        if ($status == 3)
            $temp['error'] = i18n('An error occured.').'<br />'.$error[1].
                             ' ('.$error[0].' - '.$errmsg.')<br />'.
                             i18n('In: %(file)s at line %(line)d',
                                  array('file' => $error[2],
                                        'line' => $error[3]));
        else
            $temp['error'] = $error;

        if ($status == 0)
            $temp['text'] = '<a href="'.CT_BASEURL.'">'.i18n('Go to the index').
                            '</a>';
        else
        {
            if ($this->show_debug)
            {
                ob_start();
                print_r($error[4]);
                $datas = htmlspecialchars(ob_get_clean());

                if (empty($datas))
                    $datas = i18n('No context available for this error.');

                if (is_file($error[2]) && is_readable($error[2]))
                {
                    $output = '';
                    $lines = array();
                    $content = explode("\n", file_get_contents($error[2]));
                    $line = $error[3];

                    for ($i=($line-5); $i<($line+4); $i++)
                        if (array_key_exists($i, $content))
                        {
                            $output .= $content[$i]."\n";
                            array_push($lines, ($i+1));
                        }

                    require_once(CT_BASEDIR.'/inc/libs/geshi.php');
                    if (file_exists(CT_BASEDIR.'/inc/libs/geshi/php.php'))
                    {
                        $geshi = new GeSHi($output, 'php');
                        $geshi->enable_line_numbers(GESHI_NO_LINE_NUMBERS, 2);
                        $_code = $geshi->parse_code();
                    }

                    $code_ = explode("\n", $_code);
                    array_pop($code_);

                    $code_future = '';
                    $code = '<table class="code border_top border_left border_bottom '.
                            'border_right" style="width: 98%;margin-top: 10px;'.
                            'margin-bottom: 10px;"><tr><td style="padding: 0;'.
                            'width: 2.5em;vertical-align: top;"><table>';

                    $i = 0;
                    foreach ($code_ as $line)
                    {
                        if ($lines[$i] == $error[3])
                            $class = 'background_original';
                        elseif ($i & 1)
                            $class = 'background_code_second';
                        else
                            $class = 'background_code_first';

                        $code .= '<tr><td class="background_code_ln border_right" '.
                                 'style="padding-right: 5px;min-width: 1.5em;'.
                                 'width: 100%;text-align: right;">'.$lines[$i].'</td></tr>';

                        $code_future .= '<tr><td class="'.$class.'"><pre>'.
                                        $line.'</pre></td></tr>';

                        $i ++;
                    }
                    $code .= '</table></td><td style="padding: 0;width: 100%;">'.
                             '<div><table>'.$code_future.'</table></div></td>'.
                             '</tr></table>';
                }

                $debug_output = '
                <table style="width: 100%;">
                  <tr>
                    <td style="vertical-align:top;width: 70%;">
                      <h4>'.i18n('Code').'</h4>
                      <strong>'.$error[2].'</strong>
                      '.$code.'
                    </td>
                    <td style="vertical-align:top;width: 30%;">
                      <h4>'.i18n('Memory dump').'</h4>
                      <textarea cols="48" rows="13" readonly="readonly">'.$datas.'</textarea>
                    </td>
                  </tr>
                </table>
                <div style="background-image: url(\'public/images/icons/emblems/emblem-important.png\');background-repeat: no-repeat;padding-left: 20px;height: 18px;">
                  '.i18n('You can see a memory dump and the source code because <strong>show_debug</strong> is activated in the configuration.').'
                </div>';
            }

            $temp['text'] = '<h2>'.i18n('Report').'</h2>
            <table style="width: 100%;">
              <tr>
                <td class="background_table_first">'.i18n('Bug status:').'</td>
                <td class="background_table_first"><strong>'.$erstat.'</strong></td>
              </tr>
              <tr>
                <td class="background_table_second">'.i18n('Affects:').'</td>
                <td class="background_table_second"><strong><a href="http://'.$_SERVER['SERVER_NAME'].'">'.$_SERVER['SERVER_NAME'].'</a></strong></td>
              </tr>
              <tr>
                <td class="background_table_first">'.i18n('CodingTeam version:').'</td>
                <td class="background_table_first"><strong>'.file_get_contents(CT_BASEDIR.'/VERSION').'</strong></td>
              </tr>
              <tr>
                <td class="background_table_second" style="width: 150px;">'.i18n('Server identification:').'</td>
                <td class="background_table_second">'.str_replace('address', 'strong', $_SERVER['SERVER_SIGNATURE']).'</td>
              </tr>
              <tr>
                <td class="background_table_first">'.i18n('Date/time:').'</td>
                <td class="background_table_first">'.date('Y-m-d H:i:s').'</td>
              </tr>
            </table>'.
            (($this->show_debug) ? $debug_output : '<p>&nbsp;</p>').
            '<h2>'.i18n('What to do if you can reproduce this bug.').'</h2>
            <div class="error-">
              <ul>
                <li class="li"><strong>'.i18n('Contact your server admin').'</strong><br />
                '.i18n('It is the first thing to do when you see a bug on your forge.').'</li>
                <li class="li"><strong>'.i18n('Report this bug to upstream').'</strong><br />
                '.i18n('You can send all datas on this page to the CodingTeam bug tracker at this page: %(url)s.',
                       array('url' => '<a href="http://codingteam.net/project/codingteam/bugs">http://codingteam.net/project/codingteam/bugs</a>')).'<br />
                '.i18n('Be careful not to transmit private data! Also, be sure that this bug concerns only the CodingTeam development team.').'</li>
              </ul>
            </div>';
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