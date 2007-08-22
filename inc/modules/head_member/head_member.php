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

    function __construct()
    {
        return TRUE;
    }

    function treatForms($ct_db)
    {
        if(isset($_POST['nickname']) AND isset($_POST['password']))
        {
            echo '<p>
            Voilà un membre à authentifier : <br />
            <b>'.$_POST['nickname'].'</b><br />
            <b>'.$_POST['password'].'</b><br />
            </p>';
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

    function getPageContent($ct_session, $ct_db)
    {

        if ($ct_session->isLogged($ct_db) == FALSE)
        {
?>

<form action="" method="post">
    <p>
        <?php echo _('You are not logged in.'); ?><br />
        <a href=""><?php echo _('Sign in'); ?></a> - <a href=""><?php echo _('Password remember'); ?></a><br />
        <input type="text" size="15" maxlength="255" name="nickname" value="" />
        <label><input type="checkbox" name="q" checked="checked" />
            <?php echo _('Automatic'); ?></label><br />
        <input type="password" size="15" maxlength="255" name="password" value="" />
        <input class="submit" type="submit" value="<?php echo _('Connection'); ?>" />
    </p>
</form>

<?php
        }
        else
        {
?>

logged in

<?php
        }
    }
}
?> 