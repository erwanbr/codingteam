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

function generateCaptcha()
{
    $n1 = rand(0, 10);
    $n2 = rand(0, 10);
    $n = $n1 + $n2;
    $n3 = sha1($n + $_SESSION['alea']);
    
    return array($n1, $n2, $n3);
}

function generateUniqueID()
{
    $hash_str = " !\"#$%&'()*+,-./0123456789:;<=>?@ABCDEFGHIJKLMNOPQRSTUVWXYZ[\\]^_`abcdefghijklmnopqrstuvwxyz{|}~";
    $hash_nb = 42;
    $hash = '';
    for($i=1; $i<=$hash_nb; $i++)
    {
        $nb = strlen($hash_str);
        $nb = mt_rand(0, ($nb-1));
        $hash .= $hash_str[$nb];
    }

    return $hash;
}

function setdynamicvalues($type, $module, $page)
{
    // List files
    $mainviews = array();
    if ($handle = opendir(dirname(__FILE__).'/modules/'.$module.'/'.$type))
    {
        while (false !== ($file = readdir($handle)))
        {
            $file_ = dirname(__FILE__).'/modules/'.$module.'/'.$type.'/'.$file;
            if (is_file($file_))
                array_push($mainviews, $file_);
        }
        closedir($handle);
    }

    if (empty($page))
        $file = dirname(__FILE__).'/modules/'.$module.'/'.$type.'/default.php';
    else
        $file = dirname(__FILE__).'/modules/'.$module.'/'.$type.'/'.$page.'.php'; 

    // Set the returned file
    if (in_array($file, $mainviews))
        return $file;
    else
        return FALSE;
}

function getURLbyTags($tag)
{
    $ret = '';
    foreach ($tag as $key => $value)
        $ret .= $value.'/';

    return mb_substr($ret, 0, -1);
}

function getUser($id, $db, $loadby=FALSE)
{
    global $basedir;
    require_once($basedir.'/inc/classes/user.php');    
    $user = new User($db);

    if (!$loadby)
        $ldu = $user->load($id, 'id');
    else
        $ldu = $user->load($id, $loadby);
    
    if ($ldu)
        return $user;
    else
        return FALSE;
}

function getClass($class, $db, $base=TRUE)
{
    global $basedir;
    if ($base)
        $file = $basedir.'/inc/classes/'.$class.'.php';
    else
        $file = $basedir.'/inc/modules/'.$class.'/'.$class.'.class.php';

    if (!file_exists($file))
        exit('Error.');
    else
    {        
        require_once($file);
        $classname = ucfirst($class);
        $object = new $classname($db);
        
        return $object;
    }
}

function getStaticPage($basedir, $db, $page)
{
    require($basedir.'/inc/classes/texts.php');
    $texts = new Texts($db);
    $txtval = $texts->get($page);

    if ($txtval)
    {
        require($basedir.'/inc/classes/textview.php');    
        $textview = new TextView();

        $txt = $textview->verifyText($txtval['text']);
        if ($txt == $txtval['text'])
            return array( 'title' => htmlspecialchars($txtval['title']),
                          'text' => $textview->colorizeCode($txtval['text']),
                          'date' => $txtval['date'],
                          'author' => $txtval['author']
                        );
        else
            return FALSE;
    }
}

function i18nDate($date, $lang)
{
    if ($lang == 'fr')
    {
        $d = array();
        $d['day'] = mb_substr($date, 8, 2);
        $d['month'] = mb_substr($date, 5, 2);
        $d['year'] = mb_substr($date, 0, 4);
        $c = explode(' ', $date); 

        return $d['day'].'/'.$d['month'].'/'.$d['year'].' '.$c[1];
    }
    else
        return $date;
}

function map_str($str, $char)
{
    if (strlen($str) > $char)
        return mb_substr($str, 0, $char).'...';
    else
        return mb_substr($str, 0, $char);
}

function sendmail($subject, $text, $to)
{
    global $mailfrom;
    $text_ = wordwrap($text, 70);
    $headers = 'From: '.$mailfrom."\r\n".
    'Reply-To: '.$mailfrom."\r\n".
    'X-Mailer: PHP/'.phpversion()."\r\n".
    'MIME-Version: 1.0'."\r\n".
    'Content-type: text/plain; charset=utf-8'."\r\n";

    if (mail($to, $subject, $text_, $headers))
        return TRUE;
    else
        return FALSE;
}
?>