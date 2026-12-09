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

/**
 * @file
 * This file contains the User class
 *
 * Get user datas, edit them and delete the user.
 */


/**
 * User class
 */
class User {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $dashboard_lastelement,
           $loaded;

    protected $id, $nickname, $surname, $name, $date, $email, $jid, $url,
              $avatar, $level, $lang, $unread_messages, $notifs;
    private $password, $apache_password, $keyid, $ct_db;

    function __construct($db)
    {
        $this->ct_db = $db;
    }


    /**
     * Get users list
     *
     * @return
     *   An array.
     */
    function getUsersList($where, $limit)
    {
        $req0 = $this->ct_db->select('users', $where, 'id');
        $req1 = $this->ct_db->select('users', $where, '*',
                                     'ORDER BY date DESC '.$limit);

        return array(count($req0), $req1);
    }


    /**
     * Get users number
     *
     * @return
     *   An int.
     */
    function getUsersNumber()
    {
        $sql = $this->ct_db->select('users', FALSE, 'COUNT(id)');
        return (int)$sql[0]['COUNT(id)'];
    }


    /**
     * Get administrators
     *
     * Get the list of all the forge global administrators.
     *
     * @return
     *   An array with user ids.
     */
    function getAdministrators()
    {
        return $this->ct_db->select('users',
                                    array('level' => 'administrator'), 'id');
    }


    /**
     * Add an user
     *
     * @param $nickname
     *   Nickname of the user.
     * @param $password
     *   Password of the user.
     * @param $apache_password
     *   Apache-style password for the user.
     * @param $surname
     *   Surname of the user.
     * @param $name
     *   Name of the user.
     * @param $mail
     *   Mail of the user.
     * @param $jabberid
     *   Jabber ID of the user.
     * @param $website
     *   Website URL of the user.
     * @param $avatar
     *   Avatar of the user.
     * @param $level
     *   Level of the user.
     * @param $hash
     *   Unique hash of the user.
     * @param $lang
     *   Speaking-language of the user.
     * @param $notifs
     *   Wanted type of notifications.
     * @return
     *   The identifier of the new member.
     */
    function addUser($nickname, $password, $apache_password, $surname,
                     $name, $mail, $jabberid, $website, $avatar, $level,
                     $hash, $lang, $notifs)
    {
        return $this->ct_db->insert('users',
                                  array('nickname' => $nickname,
                                        'password' => md5($password),
                                        'apache_password' => $apache_password,
                                        'surname' => $surname,
                                        'name' => $name,
                                        'date' => date('Y-m-d H:i:s'),
                                        'email' => $mail,
                                        'jid' => $jabberid,
                                        'url' => $website,
                                        'avatar' => $avatar,
                                        'level' => $level,
                                        'keyid' => $hash,
                                        'lang' => $lang,
                                        'notifs' => $notifs));
    }


    /**
     * Load an user
     *
     * @param $value
     *   One value that can identify the user (id, nickname or hash).
     * @param $where
     *   Database field that corresponds with value.
     * @return
     *   A boolean (TRUE if the user is loaded).
     */
    function load($id, $where)
    {
        if (isset($this->loaded))
            return TRUE;
        else
        {
            $req = $this->ct_db->select('users', array($where => $id),
                                     '*', 'LIMIT 1');
            if (count($req) == 1)
            {
                $user = $req[0];
                $this->id = $user['id'];
                $this->nickname = $user['nickname'];
                $this->surname = $user['surname'];
                $this->name = $user['name'];
                $this->date = $user['date'];
                $this->email = $user['email'];
                $this->jid = $user['jid'];
                $this->url = $user['url'];
                $this->avatar = $user['avatar'];
                $this->level = $user['level'];
                $this->lang = $user['lang'];
                $this->unread_messages = $user['unread_messages'];
                $this->notifs = $user['notifs'];
                $this->dashboard_lastelement = $user['dashboard_lastelement'];

                $this->password = $user['password'];
                $this->apache_password = $user['apache_password'];
                $this->keyid = $user['keyid'];

                $this->loaded = TRUE;
                return TRUE;
            }
            else
                return FALSE;
        }
    }

    function removeUser()
    {
        if (isset($this->id))
            $this->ct_db->delete('users', array('id' => $this->id));
    }

    function updateField($field, $value)
    {
        if (isset($this->id))
            $this->ct_db->update('users', array($field => $value),
                                       array('id' => $this->id));
    }

    function getId()
    {
        if ($this->loaded)
            return $this->id;
    }

    function setId($id)
    {
        $this->updateField('id', $id);
        $this->id = $id;
    }

    function getNickname()
    {
        if ($this->loaded)
            return $this->nickname;
    }

    function setNickname($nickname)
    {
        $this->updateField('nickname', $nickname);
        $this->nickname = $nickname;
    }

    function getSurname()
    {
        if ($this->loaded)
            return $this->surname;
    }

    function setSurname($surname)
    {
        $this->updateField('surname', $surname);
        $this->surname = $surname;
    }

    function getName()
    {
        if ($this->loaded)
            return $this->name;
    }

    function setName($name)
    {
        $this->updateField('name', $name);
        $this->name = $name;
    }

    function getDate()
    {
        if ($this->loaded)
            return $this->date;
    }

    function setDate($date)
    {
        $this->updateField('date', $date);
        $this->date = $date;
    }

    function getEmail()
    {
        if ($this->loaded)
            return $this->email;
    }

    function setEmail($email)
    {
        $this->updateField('email', $email);
        $this->email = $email;
    }

    function getJid()
    {
        if ($this->loaded)
            return $this->jid;
    }

    function setJid($jid)
    {
        $this->updateField('jid', $jid);
        $this->jid = $jid;
    }

    function getUrl()
    {
        if ($this->loaded)
            return $this->url;
    }

    function setUrl($url)
    {
        $this->updateField('url', $url);
        $this->url = $url;
    }

    function getAvatar()
    {
        if ($this->loaded)
            return $this->avatar;
    }

    function setAvatar($avatar)
    {
        $this->updateField('avatar', $avatar);
        $this->avatar = $avatar;
    }

    function getLevel()
    {
        if ($this->loaded)
            return $this->level;
    }

    function setLevel($level)
    {
        $this->updateField('level', $level);
        $this->level = $level;
    }

    function getLang()
    {
        if ($this->loaded)
            return $this->lang;
    }

    function setLang($lang)
    {
        $this->updateField('lang', $lang);
        $this->lang = $lang;
    }

    function getUnread_messages()
    {
        if ($this->loaded)
            return $this->unread_messages;
    }

    function setUnread_messages($unread_messages)
    {
        $this->updateField('unread_messages', $unread_messages);
        $this->unread_messages = $unread_messages;
    }

    function getNotifs()
    {
        if ($this->loaded)
            return $this->notifs;
    }

    function setNotifs($notifs)
    {
        $this->updateField('notifs', $notifs);
        $this->notifs = $notifs;
    }

    function getPassword()
    {
        if ($this->loaded)
            return $this->password;
    }

    function setPassword($password)
    {
        $this->updateField('password', $password);
        $this->password = $password;
    }

    function getApache_password()
    {
        if ($this->loaded)
            return $this->apache_password;
    }

    function setApache_password($apache_password)
    {
        $this->updateField('apache_password', $apache_password);
        $this->apache_password = $apache_password;
    }

    function getKeyid()
    {
        if ($this->loaded)
            return $this->keyid;
    }

    function setKeyid($keyid)
    {
        $this->updateField('keyid', $keyid);
        $this->keyid = $keyid;
    }

    function getDashboard_lastelement()
    {
        if ($this->loaded)
            return $this->dashboard_lastelement;
    }

    function setDashboard_lastelement($dashboard_lastelement)
    {
        $this->updateField('dashboard_lastelement', $dashboard_lastelement);
        $this->dashboard_lastelement = $dashboard_lastelement;
    }
}
?>