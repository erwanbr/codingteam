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

function generateUniqueID($ascii=TRUE)
{
    if ($ascii)
        $hash_str = " !\"#$%&'()*+,-./0123456789:;<=>?@ABCDEFGHIJKLMNOPQRSTUVWXYZ[\\]^_`abcdefghijklmnopqrstuvwxyz{|}~";
    else
        $hash_str = 'abcdefghijkmnopqrstuvwxyz023456789';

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

function getClass($class, $arg=FALSE)
{
    if (mb_strstr($class, '.'))
        $base = FALSE;
    else
        $base = TRUE;

    global $basedir;
    if ($base)
        $file = $basedir.'/inc/classes/'.$class.'.php';
    else
    {
        $grep = explode('.', $class);
        $module = $grep[0];
        $class = $grep[1];
        $file = $basedir.'/inc/modules/'.$module.'/'.$class.'.php';
    }

    if (!file_exists($file))
        exit('Error.');
    else
    {
        require_once($file);
        $classname = ucfirst($class);
        if ($arg)
            $object = new $classname($arg);
        else
            $object = new $classname();
        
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
        $textview = getClass('textview');

        return array( 'title' => htmlspecialchars($txtval['title']),
                      'text' => $textview->prepare($txtval['text'], $txtval['allow_nl2br']),
                      'date' => $txtval['date'],
                      'author' => $txtval['author']
                    );
    }
    else
        return FALSE;
}

function i18nDate($date, $lang)
{
    if ($lang == 'fr_FR')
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

function convertDate($date, $in, $out)
{
    if ($in == 'datetime')
    {
        if ($out == 'rfc')
        {
            list($date, $hours) = split(' ', $date);
            list($year, $month, $day) = split('-',$date);
            list($hour, $min, $sec) = split(':',$hours);
            return date(r, mktime($hour, $min, $sec, $month, $day, $year));
        }
        elseif ($out == 'timestamp')
        {
            $_val = explode(' ', $date);
            $_date = explode('-', $_val[0]);
            $_time = explode(':', $_val[1]);
            return mktime($_time[0], $_time[1], $_time[2], $_date[1], $_date[2], $_date[0]);
        }
    }
}

function map_str($str, $char)
{
    if (strlen($str) > $char)
        return mb_substr($str, 0, $char).'...';
    else
        return mb_substr($str, 0, $char);
}

function sendmail($subject, $text, $to, $db)
{
    $config = getClass('config', $db);
    $mailfrom = $config->get('global', 'mailfrom');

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

function verify_user_level($user_id, $wished_level, $session, $error, $db)
{
    if ($session->isLogged())
    {
        $user = getUser($user_id, $db);
        $level = $user->getLevel();

        if ($level != $wished_level)
            $error->displayError('401 Unauthorized.', 0, '401 Unauthorized');
    }
    else
        $error->displayError('401 Unauthorized.', 0, '401 Unauthorized');
}

function is_level($user_id, $wished_level, $db)
{
    if ($user_id)
    {
        $user = getUser($user_id, $db);
        $level = $user->getLevel();

        if ($level == $wished_level)
            return TRUE;
        else
            return FALSE;
    }
    else
        return FALSE;
}

function is_affiliation($user_id, $project_id, $db)
{
    $project = getClass('projects.projects', $db);
    $iffound = $project->load($project_id);

    $result = FALSE;
    if ($iffound)
    {
        // Initiator
        if ($user_id == $project->getUserid())
            $result = TRUE;
        else
        {
            // Administrator
            $admins = getClass('project.admins', $db);
            $admins_list = $admins->getAdmins($project_id, 'project');

            for ($i=0; $i<=sizeof($admins_list); $i++)
                if ($admins_list[$i]['userid'] == $user_id)
                    $result = TRUE;
        }
    }
    return $result;
}

function deleteCacheVersion($pagetag, $type='xhtml')
{
    if (!in_array($type, array('xhtml', 'rss')))
        exit('Error.');

    global $basedir;

    $langdir = opendir($basedir.'/i18n/');
    while ($cdl = readdir($langdir))
        if (mb_substr($cdl, 0, 1) != '.')
        {
            $file = $basedir.'/public/cache/'.$type.'/'.sha1($cdl.'/'.$pagetag);

            if (is_file($file))
                unlink($file);
        }
}
?>