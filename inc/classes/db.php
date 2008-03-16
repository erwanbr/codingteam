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

class Database
{
    private $type, $path, $hostname, $database, $username, $password, $error;

    function __construct($type, $path, $hostname, $database, $username, $password, $error)
    {
        $this->error = $error;
        
        // Trying to connect to the database
        try
        {
            $pdoconf = array( PDO::ATTR_PERSISTENT => true );

            switch ($type)
            {
                case 'mysql':
                    $this->dbclass = new PDO('mysql:host='.$hostname.';dbname='.$database, $username, $password, $pdoconf);
                break;

                case 'pgsql':
                    $this->dbclass = new PDO('pgsql:host='.$hostname.';dbname='.$database, $username, $password, $pdoconf);
                break;

                case 'sqlite':
                    $this->dbclass = new PDO('sqlite:'.$path, $username, $password, $pdoconf);
                break;

                default:
                    exit('Error: database type not supported, aborting.');
            }
        }
        catch (PDOException $e)
        {
            $this->error->displayError('The link to the database could not be etablished.<br />'.$e->getMessage(), 2);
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
            $this->error->displayError('An error occured.<br />'.$err[2], 1);
        }
        catch (PDOException $e)
        {
            $this->error->displayError('The request could not be finalized.<br />'.$e->getMessage(), 1);
        }
    }

    function like($table, $where, $what='*', $optional='')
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
                    $sql2[] = '`'.$key.'` LIKE "%'.$value.'%"';
                    $paramArray[] = $value;
                }
            }

            $rs = $this->dbclass->prepare($sql1.(count($paramArray) ? ' '.join(' AND ',$sql2) : '').' '.$optional);
            if($rs->execute($paramArray))
                return $rs->fetchAll();
            $err = $rs->errorInfo();
            $this->error->displayError('An error occured.<br />'.$err[2], 1);
        }
        catch (PDOException $e)
        {
            $this->error->displayError('The request could not be finalized.<br />'.$e->getMessage(), 1);
        }
    }

    function insert($table, $data)
    {
        if (!is_array($data)) new exception($data.' must be an array.');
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

            foreach (array_values($data) as $key => $value)
                $key = $this->dbclass->quote($value);

            if($rs->execute(array_values($data)))
                return $this->dbclass->lastInsertId();
            else {
                $err = $rs->errorInfo();
                $this->error->displayError('An error occured.<br />'.$err[2], 1);
                return FALSE;
            }

        }
        catch (PDOException $e)
        {
            $this->error->displayError('The request could not be finalized.<br />'.$e->getMessage(), 1);
        }
    }

    function update($table, $data, $where)
    {
        // Trying to update data
        try
        {
            $sql_query = "UPDATE `".$table."` SET ";
            $i = 0;
            $new_values = array();
            foreach ($data as $key => $value)
            {
                $new_values[] = " `".$key."` = :".$key." ";
                $i++;
            }
            $new_values = implode(',', $new_values);
            $sql_query = $sql_query.$new_values;

            $sql = array();
            $paramArray = array();
            if(is_array($where))
            {
                $sql_query .= 'WHERE ';
                foreach($where as $key => $value)
                {
                    $sql[] = '`'.$key.'`= '.$this->dbclass->quote($value);
                    $paramArray[] = $value;
                }
            }

            $sql_query = $sql_query.(count($paramArray) ? ' '.join(' AND ', $sql) : '');
            $rs = $this->dbclass->prepare($sql_query);

            foreach ($data as $key => $value)
            {
                $rs->bindParam(':'.$key, $value);
            }

            if($rs->execute())
                return $rs->fetchAll();
        }
        catch (PDOException $e)
        {
            $this->error->displayError('The request could not be finalized.<br />'.$e->getMessage(), 1);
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
            $this->error->displayError('An error occured.<br />'.$err[2], 1);
        }
        catch (PDOException $e)
        {
            $this->error->displayError('The request could not be finalized.<br />'.$e->getMessage(), 1);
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
