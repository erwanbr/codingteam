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
        $nb = mt_rand(0,($nb-1));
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
    global $baseurl;
    $ret = $baseurl;
    foreach ($tag as $key => $value)
        $ret .= $value.'/';

    return $ret;
}
?>