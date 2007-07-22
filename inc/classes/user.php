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

class User {
    protected $nick, $id, $jid, $avatar, $email, $email_conf, $name, $surname, $url,
        $date_ins, $signature, $description, $sex, $city, $country, $level, $loaded;
    private $pass;
    private $db;
    
    
    function __construct($db)
    {
        $this->db = $db;
    }
    
    function removeUser() {
        if (isset($this->id))
            $this->db->delete('member', array('id' => $this->id));
        elseif (isset($this->nick))
            $this->db->delete('member', array('nick' => $this->nick));

    }

    function load() {
        if (isset($this->loaded)) return true;
        if (isset($this->id)) {
          $req = $this->db->select('member', array('id' => $this->id), '*');
          if (count($req) == 0) {
              return false;
          }
        }
        elseif(isset($this->nick)) {
          $req = $this->db->select('member', array('nick' => $this->nick), '*');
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

    static function createUser($db, $nick, $pass, $surname='', $name='', $email='', $jid='', $url='', $avatar='', $signature='', $description='', $sex='', $city='', $country='', $level = 'member') {
        return $this->db->insert('member', array('nick' => $nick,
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
        if (isset($this->id))
            return $this->db->update('member', array($field => $value), array('id' => $this->id));
        elseif (isset($this->nick))
            return $this->db->update('member', array($field => $value), array('nick' => $this->nick));
    }

    function getParam($Name) {        
        // if parameter is wrong 
        if (!$this->load()) return false; //error
        
        return $this->$$Name;
    }

    function setParam($Name,$Value) {
        //Read only parameter
        $ReadOnly = array('nick','id','date_ins');
        
        // if parameter is wrong 
        if (!isset($this->$name) || (in_array($Name,$ReadOnly))) return false; //error
        
        //Update
        $this->_updateField($Name, $Value);
        $this->$Name = $Value;
    }
}

function newUserById($id) {
    $u = new User;
    $u->id = $id;
    return $u;
}

function newUserByNick($nick) {
    $u = new User;
    $u->nick = $nick;
    return $u;
}

?>
