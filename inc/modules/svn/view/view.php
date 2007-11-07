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
require_once (dirname(__FILE__).'/view-function.php');
/////////////////////////////////////////
// Input for change revision
form_rev(array('rev'=>$rev));
//////////////////////////////////////////

echo '<br />';

// Show the page
$path = show_title($this->mod_config,$base,$rev);

/// Lien revision
if (!$bin){
    if (isset($info_rev)) // Si c'est pas la dernière revision
        show_rev_link($rev, $info_rev, $path, $this->mod_config->lang);
    else 
        show_rev_link($rev, $info, $path, $this->mod_config->lang);
}

echo '<div class="code">';

$geshi->enable_line_numbers(GESHI_FANCY_LINE_NUMBERS, 2);
$geshi->set_line_style('background: #fcfcfc;', 'background: #f0f0f0;');
$geshi->set_tab_width(4);

if ($file==false)
    echo '<strong>'._('Error: The SVN module cannot found this revision.').'</strong>';
else{
    if ($bin)
        echo _('This is a binnary file:').' <a href="'.$info['URL'].'">'._('click here to download it.').'</a>';
    else
        echo $geshi->parse_code();
}

echo '</div>';

?>
