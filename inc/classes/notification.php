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
 * This file contains the Notification class
 *
 * Send notifications to users via Jabber or mail.
 */


/**
 * Notification class
 */
class Notification {
    private $db;
    
    function __construct ($db)
    {
        $this->db = $db;
    }

    /**
     * Send
     *
     * Send the notification to an user
     * @param $userid
     *   The identifier of the user.
     * @param $text
     *   The text to notify.
     * @param $defaultlang
     *   The default lang to be restored.
     */
    function send ($userid, $text, $defaultlang)
    {
        // Get the user
        $user = getUser($userid, $this->db);
        $type = $user->getNotif();

        if (in_array($type, array('jabber', 'mail')))
        {
            // Change locale settings
            putenv('LANG='.$user->getLang().'.UTF-8');
            setlocale(LC_ALL, $user->getLang().'.UTF-8');

            // Send the notification via Jabber
            if ($type == 'jabber')
            {
                // FIXME: this _SUCKS_, it's not a good idea and it's not designed to stay here
                // A better way should be send a request to a bot, not via Jabber, who sends
                // notifications via Jabber

                $cfg = getClass('config', $this->db);

                global $basedir;
                require_once($basedir.'/inc/libs/class.jabber.php');

                $jab = new JabberPHP;
                $jab->server = $cfg->get('jabber', 'server');
                $jab->port = 5222;
                $jab->username = $cfg->get('jabber', 'username');
                $jab->password = $cfg->get('jabber', 'password');
                $jab->resource = 'NOTIFBOT-'.time();

                $jab->Connect();
                $jab->SendAuth();

                $jab->SendMessage($user->getJid(), 'chat', NULL, array('body' => $text));

                $jab->Disconnect();
            }
            // Send the notification via mail
            elseif ($type == 'mail')
            {
                if (sendmail(_('CodingTeam notification'), $text, $user->getEmail(), $this->db))
                    return TRUE;
            }

            // Restore local settings
            putenv('LANG='.$this->lang.'.UTF-8');
            setlocale(LC_ALL, $this->lang.'.UTF-8');
        }

        // Return FALSE if we go here
        return FALSE;
    }
}
?>