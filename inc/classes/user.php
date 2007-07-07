<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 Erwan Briand <xbright2005@gmail.com> (JID: xbright@codingteam.net)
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

class User {
    protected $nick, $id, $jid, $avatar, $email, $email_conf, $name, $surname, $url,
        $date_ins, $signature, $description, $sex, $city, $country, $level, $loaded;
    private $pass;

    static function newUserById($id) {
        $u = new User;
        $u->id = $id;
        return $u;
    }

    static function newUserByNick($nick) {
        $u = new User;
        $u->nick = $nick;
        return $u;
    }

    function removeUser() {
        $db = getDB();
        if (isset($this->id))
            $db->delete('member', array('id' => $this->id));
        elseif (isset($this->nick))
            $db->delete('member', array('nick' => $this->nick));

    }

    function load() {
        if (isset($this->loaded)) return true;
        $db = getDB();
        if (isset($this->id)) {
          $req = $db->select('member', array('id' => $this->id), '*');
          if (count($req) == 0) {
              return false;
          }
        }
        elseif(isset($this->nick)) {
          $req = $db->select('member', array('nick' => $this->nick), '*');
          if (count($req) == 0) {
              return false;
          }
        }
        else {
            return false;
        }
        $user = $req[0];
        $this->id = $user['id'];
        $this->nick = $user['nick'];
        $this->pass = $user['pass'];
        $this->surname = $user['surname'];
        $this->name = $user['name'];
        $this->date_ins = $user['date_ins'];
        $this->email = $user['email'];
        $this->jid = $user['jid'];
        $this->url = $user['url'];
        $this->avatar = $user['avatar'];
        $this->signature = $user['signature'];
        $this->description = $user['description'];
        $this->sex = $user['sex'];
        $this->city = $user['city'];
        $this->country = $user['country'];
        $this->level = $user['level'];

        $this->loaded = true;
    }

    function checkHashedPass($pass) {
        $this->load();
        print '<br/>';
        print '<br/>';
        print 'entred ';
        print $pass;
        print '<br/>';
        print 'real ';
        print $this->pass;
        print '<br/>';
        print '<br/>';
        return ($pass == $this->pass);
    }

    function checkPass($pass) {
        return $this->checkHashedPass(md5($pass));
    }

    static function createUser($nick, $pass, $surname='', $name='', $email='', $jid='', $url='', $avatar='', $signature='', $description='', $sex='', $city='', $country='', $level = 'member') {
        $db = getDB();
        return $db->insert('member', array('nick' => $nick,
                                           'pass' => md5($pass),
                                           'date_ins' => date('Y-m-d H:i:s'),
                                           'surname' => $surname,
                                           'name' => $name,
                                           'email' => $email,
                                           'jid' => $jid,
                                           'url' => $url,
                                           'avatar' => $avatar,
                                           'signature' => $signature,
                                           'description' => $description,
                                           'sex' => $sex,
                                           'city' => $city,
                                           'country' => $country,
                                           'level' => $level));
    }


    function _updateField($field, $value) {
        $db = getDB();
        if (isset($this->id))
            return $db->update('member', array($field => $value), array('id' => $this->id));
        elseif (isset($this->nick))
            return $db->update('member', array($field => $value), array('nick' => $this->nick));
        
    }

    function getEmail() {
        $this->load();
        return $this->email;
    }

    function setEmail($email) {
        $this->_updateField('email', $email);
        $this->email = $email;
    }

    function getJid() {
        $this->load();
        return $this->jid;
    }

    function setJid($jid) {
        $this->_updateField('jid', $jid);
        $this->jid = $jid;
    }

    function getNick() {
        $this->load();
        return $this->nick;
    }

    function getId() {
        $this->load();
        return $this->id;
    }

    function getSurname() {
        $this->load();
        return $this->surname;
    }

    function setSurname($surname) {
        $this->_updateField('surname', $surname);
        $this->surname = $surname;
    }

    function getName() {
        $this->load();
        return $this->name;
    }

    function setName($name) {
        $this->_updateField('name', $name);
        $this->name = $name;
    }

    function getDateIns() {
        $this->load();
        return $this->date_ins;
    }

    function getUrl() {
        $this->load();
        return $this->url;
    }

    function setUrl($url) {
        $this->_updateField('url', $url);
        $this->url = $url;
    }

    function getAvatar() {
        $this->load();
        return $this->url;
    }

    function setAvatar($avatar) {
        $this->_updateField('avatar', $avatar);
        $this->avatar = $avatar;
    }

    function getSignature() {
        $this->load();
        return $this->signature;
    }

    function setSignature($signature) {
        $this->_updateField('signature', $signature);
        $this->signature = $signature;
    }

    function getDescription() {
        $this->load();
        return $this->url;
    }

    function setDescription($description) {
        $this->_updateField('description', $description);
        $this->description = $description;
    }

    function getSex() {
        $this->load();
        return $this->sex;
    }

    function setSex($sex) {
        $this->_updateField('sex', $sex);
        $this->sex = $sex;
    }

    function getCity() {
        $this->load();
        return $this->city;
    }

    function setCity($city) {
        $this->_updateField('city', $city);
        $this->city = $city;
    }

    function getCountry() {
        $this->load();
        return $this->country;
    }

    function setCountry($country) {
        $this->_updateField('country', $country);
        $this->country = $country;
    }


    function setLevel($level) {
        $this->_updateField('level', $level);
        $this->level = $level;
    }

    function isLevel($level) {
        $this->load();
        return $this->level == $level;
    }

}



?>
