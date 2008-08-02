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
 * This file contains the Database class
 *
 * Connect to MySQL or PostgreSQL.
 * Functions for insert, update, delete, select and select with LIKE rather than `=`.
 */


/**
 * Database class
 */
class Database
{
    private $type, $hostname, $database, $username, $password, $error;

    function __construct($type, $hostname, $database, $username, $password, $error)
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

                default:
                    exit('Error: database type not supported, aborting.');
            }
        }
        catch (PDOException $e)
        {
            $this->error->displayError('The link to the database could not be etablished.<br />'.$e->getMessage(), 2);
        }
    }


    /**
     * Select
     *
     * Treatment for a SELECT request.
     * @param $table
     *   The table in the database.
     * @param $where
     *   An array like 'field' => 'value'.
     * @param $what (optional)
     *   The list of wished field's value.
     * @param $optional (optional)
     *   SQL syntax.
     * @return
     *   The fetched results.
     */
    function select($_table, $where, $what='*', $optional='')
    {
        // Trying to select data
        try
        {

            // Handle requests in more than one table
            if (strstr($_table, ', '))
            {
                $table_ =explode(', ', $_table);
                $table = '';    

                for($i=0; $i<count($table_); $i++)
                    $table .= '`'.$table_[$i].'`'.(((count($table_) - 1) > $i) ? ', ' : '');
            }
            else
                $table = '`'.$_table.'`';

            $sql1 = 'SELECT '.$what.' FROM '.$table.' ';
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
                return $rs->fetchAll(PDO::FETCH_ASSOC);
            $err = $rs->errorInfo();
            $this->error->displayError('An error occured.<br />'.$err[2], 1);
        }
        catch (PDOException $e)
        {
            $this->error->displayError('The request could not be finalized.<br />'.$e->getMessage(), 1);
        }
    }


    /**
     * Like
     *
     * Treatment for a SELECT request with LIKE rather than `=`.
     * @param $table
     *   The table in the database.
     * @param $where
     *   An array like 'field' => 'value'.
     * @param $what (optional)
     *   The list of wished field's value.
     * @param $optional (optional)
     *   SQL syntax.
     * @param $operator (optional)
     *   `AND` or `OR`.
     * @return
     *   The fetched results.
     */
    function like($table, $where, $what='*', $optional='', $operator='AND')
    {
        // Trying to select data
        try
        {
            $sql1 = 'SELECT '.$what.' FROM '.$table.' ';
            $sql2 = array();
            $paramArray = array();
            if(is_array($where))
            {
                $sql1 .= 'WHERE ';
                foreach($where as $key => $value)
                {
                    $sql2[] = ''.$key.' LIKE "%'.$value.'%"';
                    $paramArray[] = $value;
                }
            }

            print_r($sql1.(count($paramArray) ? ' '.join(' '.$operator.' ',$sql2) : '').' '.$optional);

            $rs = $this->dbclass->prepare($sql1.(count($paramArray) ? ' '.join(' '.$operator.' ',$sql2) : '').' '.$optional);
            if($rs->execute($paramArray))
                return $rs->fetchAll(PDO::FETCH_ASSOC);
            $err = $rs->errorInfo();
            $this->error->displayError('An error occured.<br />'.$err[2], 1);
        }
        catch (PDOException $e)
        {
            $this->error->displayError('The request could not be finalized.<br />'.$e->getMessage(), 1);
        }
    }


    /**
     * Insert
     *
     * Treatment for a INSERT database.
     * @param $table
     *   The table in the database.
     * @param $data
     *   The datas in an array like 'field' => 'value'.
     * @return
     *   The database id of this record.
     */
    function insert($table, $data)
    {
        if (!is_array($data)) new exception($data.' must be an array.');
        // Trying to insert data
        try
        {
            $query = 'INSERT INTO `'.$table.'` (`'.join('`, `',array_keys($data)).'`) VALUES (';
            for ($i=0; $i < count($data); $i++)
            {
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
                $this->error->displayError('An error occured.<br />'.$err[2], 1);
                return FALSE;
            }

        }
        catch (PDOException $e)
        {
            $this->error->displayError('The request could not be finalized.<br />'.$e->getMessage(), 1);
        }
    }


    /**
     * Update
     *
     * Treatment for an UPDATE request.
     * @param $table
     *   The table in the database.
     * @param $data
     *   The new datas in an array like 'field' => 'value'.
     * @param $where
     *   An array like 'field' => 'value'.
     */
    function update($table, $data, $where)
    {
        // Trying to update data
        try
        {
            $sql_query = "UPDATE `".$table."` SET ";

            $new_values = array();
            $i = 0;
            foreach ($data as $key => $value)
            {
                $sql_query .= '`'.$key.'` = ?';
                if ($i != count($data)-1)
                    $sql_query .= ', ';
                $i ++;
            }
            $sql_query .= implode(',', $new_values);

            $sql = array();
            $paramArray = array();
            if(is_array($where))
            {
                $sql_query .= ' WHERE ';
                foreach($where as $key => $value)
                {
                    $sql[] = '`'.$key.'`= '.$this->dbclass->quote($value);
                    $paramArray[] = $value;
                }
            }

            $sql_query .= (count($paramArray) ? ' '.join(' AND ', $sql) : '');
            $rs = $this->dbclass->prepare($sql_query);

            if($rs->execute(array_values($data)))
                return TRUE;
        }
        catch (PDOException $e)
        {
            $this->error->displayError('The request could not be finalized.<br />'.$e->getMessage(), 1);
        }
    }


    /**
     * Delete
     *
     * Treatment for a DELETE request.
     * @param $table
     *   The table in the database.
     * @param $where
     *   An array like 'field' => 'value'.
     */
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


    /**
     * Clean entry
     *
     * Remove dangerous characters from the string.
     * @param $postval
     *   The user's data.
     * @param $line
     *   TRUE if $postval contains only 1 line.
     * @return
     *   The safe entry.
     */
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
