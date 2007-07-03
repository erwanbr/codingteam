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

class mysql
{
    private $hostname;
    private $database;
    private $username;
    private $password;

    function __construct($hostname, $database, $username, $password)
    {
        // Trying to connect to the database
        try
        {
            $pdoconf = array( PDO::ATTR_PERSISTENT => true );
            $this->dbclass = new PDO('mysql:host='.$hostname.';dbname='.$database, $username, $password, $pdoconf);
        }
        catch (PDOException $e)
        {
            die ('The link to the database could not be etablished.<br />'.$e->getMessage());
        }
    }

    function select($table, $where, $what='*')
    {
        // Trying to select data
        try
        {
            $sql1 = "SELECT ".mysql_real_escape_string($what)." FROM ".mysql_real_escape_string($table)." WHERE ";
            $sql2 = array();
            $paramArray = array();
            if(is_array($where))
            {
                foreach($where as $key => $value)
                {
                    $sql2[] = $key."=?";
                    $paramArray[] = $value;
                }
            }
    
            $rs = $this->dbclass->prepare($sql1.(count($paramArray) ? ' WHERE '.join(' AND ',$sql2) : ''));
    
            if($rs->execute($paramArray))
                return $rs->fetchAll();
        }
        catch (PDOException $e)
        {
            die ('The request could not be finalized.<br />'.$e->getMessage());
        }
    }   

    function insert()
    {
        // Trying to insert data
        try
        {

        }
        catch (PDOException $e)
        {
            die ('The request could not be finalized.<br />'.$e->getMessage());
        }
    }

    function update()
    {
        // Trying to update data
        try
        {

        }
        catch (PDOException $e)
        {
            die ('The request could not be finalized.<br />'.$e->getMessage());
        }
    }

    function delete()
    {
        // Trying to delete data
        try
        {

        }
        catch (PDOException $e)
        {
            die ('The request could not be finalized.<br />'.$e->getMessage());
        }
    }
}
?>