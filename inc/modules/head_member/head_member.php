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

class head_member {
    private $ct_session, $ct_db, $page;

    function __construct($ct_session, $ct_db, $page)
    {
        $this->ct_session = $ct_session;
        $this->ct_db = $ct_db;
        $this->page = $page;
    }

    function treatForms()
    {
        if (isset($_POST['nickname']) AND isset($_POST['password']))
        {
            if (!is_scalar($_POST['nickname']) AND !is_scalar($_POST['password']))
                exit('Error.');
        
            if (!$this->ct_session->isLogged())
            {
                if(!empty($_POST['auto']))
                    $auto = 0;
                else
                    $auto = 1;
                
                $nick = $this->ct_db->cleanentry($_POST['nickname'], TRUE);
                $pass = $this->ct_db->cleanentry($_POST['password'], TRUE);

                $this->ct_session->login($nick, $pass, $auto);
                
            }
        }
        else
            return TRUE;
    }

    function getPageData()
    {
        exit(_('Not implemented.'));
    }

    function getPageMenu()
    {
        exit(_('Not implemented.'));
    }

    function getPageContent()
    {

        if ($this->ct_session->isLogged($this->ct_db) == FALSE)
        {
            echo '<form action="'.$this->page.'" method="post">';
            echo '<p>';
            echo ''._('You are not logged in.').'<br />';
            echo '<a href="">'._('Sign in').'</a> - <a href="">'._('Password remember').'</a><br />';
            echo '<input type="text" size="15" maxlength="255" name="nickname" value="" />';
            echo '&nbsp;&nbsp;<label><input type="checkbox" name="auto" checked="checked" />'._('Automatic').'</label><br />';
            echo '<input type="password" size="15" maxlength="255" name="password" value="" />';
            echo '&nbsp;&nbsp;<input class="submit" type="submit" value="'._('Connection').'" />';
            echo '</p>';
            echo '</form>';
        }
        else
        {
            echo 'logged in';
        }
    }
}
?>