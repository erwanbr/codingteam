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
            $dbclass = new PDO('mysql:host='.$hostname.';dbname='.$database, $username, $password, $pdoconf);
        }
        catch (PDOException $e)
        {
            die ('The link to the database could not be etablished.<br />'.$e->getMessage());
        }
    }

    function select()
    {
        // Trying to select data
        try
        {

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