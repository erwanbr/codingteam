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

    function select($table, $where, $what='*', $optional='')
    {
        // Trying to select data
        try
        {
            $sql1 = 'SELECT '.$what.' FROM `'.$table.'` ';
            $sql2 = array();
            $paramArray = array();
            if(is_array($where))
            {
                $sql1 .= 'WHERE ';
                foreach($where as $key => $value)
                {
                    $sql2[] = '`'.$key.'`= '.$this->dbclass->quote($value);
                    $paramArray[] = $value;
                }
            }
    
            $rs = $this->dbclass->prepare($sql1.(count($paramArray) ? ' '.join(' AND ',$sql2) : '').' '.$optional);
            if($rs->execute($paramArray))
                return $rs->fetchAll();
            $err = $rs->errorInfo();
            echo '<strong>An error occured : '.$err[2].'</strong>';
        }
        catch (PDOException $e)
        {
            die ('The request could not be finalized.<br />'.$e->getMessage());
        }
    }   

    function insert($table, $data)
    {
        if (!is_array($data)) new exception('$data must be an array.');
        // Trying to insert data
        try
        {
            $query = 'INSERT INTO `'.$table.'` (`'.join('`, `',array_keys($data)).'`) VALUES (';
            for ($i=0; $i < count($data); $i++) {
                $query .= '?';
                if ($i != count($data)-1)
                    $query .= ', ';
            }
            $query .=')';
            $rs = $this->dbclass->prepare($query);
    
            if($rs->execute(array_values($data)))
                return $this->dbclass->lastInsertId();
            else {
                $err = $rs->errorInfo();
                echo '<strong>An error occured : '.$err[2].'</strong>';
                return FALSE;
            }

        }
        catch (PDOException $e)
        {
            die ('The request could not be finalized.<br />'.$e->getMessage());
        }
    }

    function update($table, $data, $where)
    {
        // Trying to update data
        try
        {
            $sql1 = 'UPDATE `'.$table.'` SET ';
            $sql2 = array();
            $paramArray = array();
            if(is_array($data))
            {
                foreach($data as $key => $value)
                {
                    $sql2[] = '`'.$key.'`=?';
                    $paramArray[] = $this->dbclass->quote($value);
                }
            }
            $sql1 .= join('=?, ', $sql2).' WHERE ';
            $sql2 = array();
            if(is_array($where))
            {
                foreach($where as $key => $value)
                {
                    $sql2[] = '`'.$key.'`=?';
                    $paramArray[] = $value;
                }
            }
    
            $sql1 .= ' '.join(' AND ',$sql2);
            print $sql1;
            $rs = $this->dbclass->prepare($sql1);
    
            if($rs->execute($paramArray))
                return $rs->fetchAll();

        }
        catch (PDOException $e)
        {
            die ('The request could not be finalized.<br />'.$e->getMessage());
        }
    }

    function delete($table, $where)
    {
        // Trying to delete data
        try
        {
            $sql1 = 'DELETE FROM `'.$table.'` WHERE ';
            $sql2 = array();
            $paramArray = array();
            if(is_array($where))
            {
                foreach($where as $key => $value)
                {
                    $sql2[] = '`'.$key.'`= '.$this->dbclass->quote($value);
                    $paramArray[] = $value;
                }
            }

            $rs = $this->dbclass->prepare($sql1.(count($paramArray) ? ' '.join(' AND ',$sql2) : ''));
            if($rs->execute($paramArray))
                return TRUE;
            
            $err = $rs->errorInfo();
            echo '<strong>An error occured : '.$err[2].'</strong>';
        }
        catch (PDOException $e)
        {
            die ('The request could not be finalized.<br />'.$e->getMessage());
        }
    }

    function cleanentry($postval, $line)
    {
        
        if ($line)
            $postval = preg_replace('[\x00-\x1f]', '', $postval);
        else
        {
            $postval = preg_replace('[\x00-\x09\x0b\x0c\x0e\x1f]', '', $postval);
            $postval = preg_replace('(\x0d\x0a)', "\x0a", $postval);
            $postval = preg_replace('(\x0d)', "\x0a", $postval);
        }
        return $postval;
    }
}
?>
