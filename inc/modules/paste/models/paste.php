<?php
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2009 CodingTeam (See AUTHORS and THANKS for details)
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

/**
 * @file
 * This file contains the Paste class
 *
 * This is used by the Notepad.
 */

class Paste {
    private $db;
    protected $id, $pid, $title, $unregistered_nick, $registered_id,
              $author_ip, $language, $source, $code, $time, $date;

    function __construct($db)
    {
        $this->db = $db;
        $this->loaded = FALSE;
    }


    /**
     * Get all paste
     *
     * Get all current things pasted on the forge.
     * @return
     *   An array.
     */
    function getAllPaste()
    {
        $req = $this->db->select('notepad', FALSE, 'id, time, date');
        $i = 0;
        while ($i < count($req))
        {
            $paste_list[$i] = array('id' => $req[$i]['id'],
                                    'time' => $req[$i]['time'],
                                    'date' => $req[$i]['date']
                                   );
            $i++;
        }
        if ($i == 0)
            return FALSE;
        else
            return $paste_list;
    }


    /**
     * Remove
     *
     * Remove a paste and children.
     * @param $id
     *   The paste id.
     */
    function removePaste($id)
    {
        $this->db->delete('notepad', array('id' => $id));
        $req = $this->db->select('notepad', array('pid' => $id), 'id');
        $i = 0;
        while ($i < count($req))
        {
            $this->db->delete('notepad', array('id' => $req[$i]['id']));
            $i++;
        }
    }


    /**
     * Get last paste
     *
     * Get latest things pasted on the forge.
     * @param $paste_number
     *   The limit of paste to return.
     * @return
     *   An array.
     */
    function getLastPaste($paste_number)
    {
        $req = $this->db->select('notepad', FALSE, 'title, id, registered_id,'.
                                 ' unregistered_nick, language, date, source',
                                 'ORDER BY id DESC LIMIT '.$paste_number);
        $i = 0;
        while ($i < count($req))
        {
            $paste_list[$i] = array('id' => $req[$i]['id'],
                          'title' => $req[$i]['title'],
                          'registered_id' => $req[$i]['registered_id'],
                          'unregistered_nick' => $req[$i]['unregistered_nick'],
                          'language' => $req[$i]['language'],
                          'date' => $req[$i]['date'],
                          'source' => $req[$i]['source']);
            $i++;
        }
        if ($i == 0)
            return FALSE;
        else
            return $paste_list;
    }


    /**
     * Add a paste
     *
     * Paste something to the forge.
     * @param $paste_array
     *   An array describing the paste.
     * @return
     *   The PDO output.
     */
    function addPaste($paste_array)
    {
        return $this->db->insert('notepad', array('pid' => $paste_array['pid'],
                      'title' => $paste_array['title'],
                      'registered_id' => $paste_array['registered_id'],
                      'unregistered_nick' => $paste_array['unregistered_nick'],
                      'author_ip' => $_SESSION['ip'],
                      'language' => $paste_array['language'],
                      'source' => $paste_array['source'],
                      'time' => $paste_array['time'],
                      'date' => date('Y-m-d H:i:s')));
    }


    /**
     * Unload
     *
     * Unload a precedently loaded paste.
     */
    function unload()
    {
        $this->loaded = FALSE;

        unset($this->id, $this->pid, $this->title, $this->unregistered_nick,
              $this->registered_id, $this->author_ip, $this->language,
              $this->source, $this->code, $this->time, $this->date);
    }


    /**
     * Load by id
     *
     * Load a paste by its identifier.
     * @param $paste_id
     *   The paste id.
     * @return
     *   TRUE if the paste is loaded.
     */
    function load_by_id($paste_id)
    {
        if ($this->loaded)
            return TRUE;
        else
        {
            $req = $this->db->select('notepad', array('id' => $paste_id), '*',
                                     'LIMIT 1');

            if (count($req) == 1)
            {
                $this->id = $req[0]['id']; 
                $this->pid = $req[0]['pid'];
                $this->title = $req[0]['title'];
                $this->unregistered_nick = $req[0]['unregistered_nick'];
                $this->registered_id = $req[0]['registered_id'];
                $this->author_ip = $req[0]['author_ip'];
                $this->language = $req[0]['language'];
                $this->source = $req[0]['source'];
                $this->time = $req[0]['time'];
                $this->date = $req[0]['date'];
                
                $this->loaded = TRUE;
                return TRUE;
            }
            else
                return FALSE;
        }
    }

    function getId()
    {
        if ($this->loaded)
            return $this->id;
    }

    function getPid()
    {
        if ($this->loaded)
            return $this->pid;
    }

    function getTitle()
    {
        if ($this->loaded)
            return $this->title;
    }
    
    function getUnregistered_nick()
    {
        if ($this->loaded)
            return $this->unregistered_nick;
    }

    function getRegistered_id()
    {
        if ($this->loaded)
            return $this->registered_id;
    }

    function getAuthor_ip()
    {
        if ($this->loaded)
            return $this->author_ip;
    }

    function getLanguage()
    {
        if ($this->loaded)
            return $this->language;
    }
    
    function getSource()
    {
        if ($this->loaded)
            return $this->source;
    }
    
    function getCode()
    {
        if ($this->loaded)
        {
            // Colorize the code
            require(CT_BASEDIR.'/inc/data/language.php');
            if(array_key_exists($this->language, $language))
            {
                require(CT_BASEDIR.'/inc/libs/geshi.php');
                if (file_exists(CT_BASEDIR.'/inc/libs/geshi/'.$this->language.
                                '.php'))
                {
                    $geshi = new GeSHi($this->source, $this->language);
                    $geshi->enable_line_numbers(GESHI_NO_LINE_NUMBERS, 0);
                    $geshi->set_header_type(GESHI_HEADER_NONE);
                    $geshi->enable_multiline_span(FALSE);
                    $geshi->enable_keyword_links(FALSE);
                    $code = $geshi->parse_code();
                }
                else
                    exit('Error.');
            }
            else
                exit('Error.');

            return $code;
        }
    }
    
    function getTime()
    {
        if ($this->loaded)
            return $this->time;
    }

    function setTime($time)
    {
        $this->db->update('notepad', array('time' => $time),
                                     array('id' => $this->id));
        $this->time = $time;
    }

    function getDate()
    {
        if ($this->loaded)
            return $this->date;
    }


    /**
     * Get Parent
     *
     * Get the parent paste for the current loaded one.
     * @return
     *   An array with the paste id and title.
     */
    function getParent()
    {
        if($this->loaded)
        {
            if ($this->pid != 0)
            {
                $req = $this->db->select('notepad', array('id' => $this->pid),
                                         'id, title', 'LIMIT 1');
                if (count($req))
                    return array('id' => $req[0]['id'],
                                 'title' => $req[0]['title']
                                );
                else
                    return FALSE;
            }
            else
                return array('id' => $this->id,
                             'title' => $this->title
                            );
        }
    }


    /**
     * Get Childs by PID
     *
     * Get children pastes for the current loaded one.
     * @return
     *   An array.
     */
    function getChildsByPid()
    {
        if($this->loaded)
        {
            if ($this->pid != 0)
                $req = $this->db->select('notepad', array('pid' => $this->pid),
                                  'id, pid, title', 'OR `pid` = '.$this->id);
            else
                $req = $this->db->select('notepad', array('pid' => $this->id),
                                         'id, pid, title');

            if (count($req))
            {
                $i = 0;

                while($i < count($req))
                {
                    $array[$i] = array('id' => $req[$i]['id'],
                                       'pid' => $req[$i]['pid'],
                                       'title' => $req[$i]['title']
                                      );
                    $i ++;
                }
                    
                return $array;
            }
            else
                return FALSE;
        }
    }
}
?>