<?php
/*
    This program is free software: you can redistribute it and/or modify
    it under the terms of the GNU General Public License as published by
    the Free Software Foundation, either version 3 of the License, or
    (at your option) any later version.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program.  If not, see <http://www.gnu.org/licenses/>
*/

/**
 * Class for manage access to a git repository
 */
class EasyGit
{
    var $path; /*<! Absolute path to the repository */
    var $head; /*<! path to the head file           */
    var $root; /*<! hash to the head commit         */

    public function __construct($path)
    {
        $this->setDirectory($path);
    }

    /**
     * @brief set the path of the repository
     * @param $path : absolute path to the repository
     */
    public function setDirectory($path)
    {
        $this->path = $path;

        /*
         * Retrieve the head path. It is store in the HEAD file and is
         * something like "ref: /refs/heads/master"
         */
        $head = file_get_contents(sprintf('%s/%s', $path, 'HEAD'));
        preg_match('/^ref *: *(.*)$/', $head, $matches);    
        $this->head = $matches[1];

        /*
         * Now, we're reading the specified file specified 
         * which contains the hash of the last commit
         */ 
        $filename = sprintf('%s/%s', $path, $this->head);
        if (is_file($filename))
        {
            $this->root = trim(file_get_contents($filename));
        }
        else
        {
            /*
             * If the file doesn't exist, then the reference may be in the
             * "packed-refs" file. So we have to check in it.
             * This file containt one entry per line, it entry is composed of
             * a hash and the corresponding file. Below is an example of
             * such entries.
             *
             * bdf32ad21b7e39a920e64c6758ec0a2aa29fdb93 refs/remotes/origin/master
             * 6ec14c99ce2f9a9d6e828b98de084d49899f90ec refs/remotes/origin/debug    
             */
            $packed = file_get_contents(sprintf('%s/packed-refs', $path));
            if (preg_match(sprintf('@^([0-9a-f]+) %s$@m', $this->head), $packed, $matches))
            {
                $this->root = $matches[1];
            }
        }    
    }

    /**
     * @brief retrieve the last commit object
     */
    public function getRootObject()
    {
        return $this->getCommit($this->root);    
    }

    /**
     * @brief retrieve a particular commit object
     * @param $hash : hash to the commit to retrieve
     */
    public function getCommit($hash)
    {
        return new EasyGit_Commit($this->path, $hash);
    }

    /**
     * @brief retrieve a particular tree object
     * @param $hash : hash to the tree object to retrieve
     */
    public function getTree($hash)
    {
        return new EasyGit_Tree($this->path, $hash);
    }

    /**
     * @brief retrieve a particular blob object
     * @param $hash : hash to the blob object to retrieve
     */
    public function getBlob($hash)
    {
        return new EasyGit_Blob($this->path, $hash);
    }

    /**
     * @brief Retrieve the hash corresponding to a given directory
     * @param $path : path to the directory
     * @param $commit : commit to consider
     * @return hash to a tree object if found, false otherwise
     *
     * Helper function to get the hash corresponding to the tree object which represents the directory.
     * If a commit hash is specified, then the returned hash will correspond to this particular commit.
     * Otherwise, it will correspond to the last commit.
     */
    public function getDirectoryHash($path, $sha = false)
    {
        if ($path == '/' || $path == '') return $this->getRootObject()->getTreeHash();

        $commit = $sha ? $sha : $this->getRootObject()->getTreeHash();
        $dirs = explode('/', $path);

        // Path are absolute from the root of the repository.
        // So, splitting using '/' as pattern leads to
        // a array with a null first item. So, we discard it.
        array_shift($dirs); 
        

        foreach($dirs as $dir)
        {
            $list = $this->getTree($commit)->getDirectories();
            if (!isset($list[$dir])) return false;
            $commit = $list[$dir]['hash'];
        }
        return $commit;
    }

    /**
     * @brief Retrieve the hash corresponding to a given file
     * @param $path : path to the file
     * @param $commit : commit to consider
     * @return hash to a blob object if found, false otherwise
     *
     * Helper function to get the hash corresponding to the blob object which represents the file.
     * If a commit hash is specified, then the returned hash will correspond to this particular commit.
     * Otherwise, it will correspond to the last commit.
     */
    public function getFileHash($path, $sha = false)
    {
        $hash = $sha ? $sha : $this->getRootObject()->getTreeHash();

        // First, we extract the name of the file
        $dirs = explode('/', $path);
        $file = array_pop($dirs);      
        $dirs = implode('/', $dirs);

        // Then, we retrieve the hash of the parent directory of $file
        $hash = $this->getDirectoryHash($dirs, $sha);
        if ($hash == false) return false;

        // Finally, we retrieve the hash of the file
        $list = $this->getTree($hash)->getFiles();
        if (!isset($list[$file])) return false;
        return $list[$file]['hash'];
    }
}

/**
 * @brief Base class for manipulating Git Object (blob, tree, commit)
 */
abstract class EasyGit_Object
{
    var $path;    /*<! absolute path of the git repository  */    
    var $header;  /*<! header part of the hash file         */
    var $content; /*<! content part of the hash file        */
    var $type;    /*<! type of object (blob, tree, commit)  */
    var $size;    /*<! size of the content                  */
    var $hash;    /*<! hash of the object                   */

    /**
     * @brief Constructor
     * @param $path : absolute path of the git repository
     * @param $hash : hash of the object ot load
     */
    public function __construct($path, $hash)
    {
        $this->hash = $hash;
        $this->setPath($path);
        $this->load($hash);
    }

     /**
      * @brief return the hash of the object
      * @return hash
      */
    public function getHash()
    {
        return $this->hash;
    }

    /**
     * @brief retrieve the absolute path of the object
     * @return absolute path
     */
    public function getHashObjectPath()
    {
        return sprintf('%s/objects/%s/%s', $this->path, substr($this->hash, 0, 2), substr($this->hash, 2));
    }

    /**
     * @brief set the path of the repository
     * @param $path : absolute path to the repository
     */
    public function setPath($path)
    {
        $this->path = $path;
    }

    /**
     * @brief load an object by specifying a hash
     * @param $hash : hash of the object to load
     */
    public function load($hash)
    {   
        // Object a stored using a gzip compression. So, we have to 
        // decompress it. But before performing this decompression,
        // we have to skip the first two bytes. I don't know what
        // they are here, but this skiping step is required
        $object_name = sprintf('%s/objects/%s/%s', $this->path, substr($hash, 0, 2), substr($hash, 2));
        $object_compress = file_get_contents($object_name);
        $object_content  = gzinflate(substr($object_compress, 2));

        // We split the content of the object file in two :
        // the header part and the content part. The two part are
        // separated by a null character
        $pos = strpos($object_content, "\x00");
        $this->header   = substr($object_content, 0, $pos);
        $this->content  = substr($object_content, $pos + 1);

        // We retrieve the type and the size of the object.
        // These information are located in the first line of
        // the header under the format "type size"
        preg_match('/^([a-z]+) ([0-9]+)$/', $this->header, $matches);  
        $this->type = $matches[1];
        $this->size = (int)($matches[2]);
    }

    /**
     * @brief retrieve the content of the object
     * @return content
     */
    public function getContent()
    {
        return $this->content;
    }	
}

/**
 * @brief Represent a commit
 */
class EasyGit_Commit extends EasyGit_Object
{
    var $author;   /*<! author                                           */
    var $commiter; /*<! commiter                                         */
    var $parent;   /*<! parent commit. Null if it is the initial commit  */
    var $tree;     /*<! tree hash which represent the root of the commit */

    /**
     * @brief Constructor
     * @param $path : absolute path of the git repository
     * @param $hash : hash of the commit object ot load
     */
    public function __construct($path, $sha)
    {
        parent::__construct($path, $sha);
        $this->parent = null;

        // The content part of the object contains information
        // about the commit, like the root tree object hash,
        // the commiter, etc...
        //
        // There is one information per line and they are  in 
        // the format "key value"
        // A empty line is used to separate information about the
        // commit and comment
        $lines = explode("\n", $this->content);        
        $line = array_shift($lines);
        while($line != '')
        {
            preg_match('/^([a-z]+) +(.*)$/', $line, $matches);
            switch($matches[1])
            {
                case 'tree':
                    $this->tree = $matches[2];
                    break;
                case 'parent':
                    $this->parent = $matches[2];
                    break;
                case 'author':
                    $data = $matches[2];
                    preg_match('/^(.*) [0-9]+ \+[0-9]+$/', $data, $matches);
                    $this->author = $matches[1];
                    break;
                case 'committer':
                    $data = $matches[2];
                    preg_match('/^(.*) ([0-9]+) \+([0-9]+)$/', $data, $matches);
                    $this->commiter  = $matches[1];
                    $this->timestamp = $matches[2];
                    break;
            }      
            $line = array_shift($lines);
        }
        $this->comment = implode($lines, "\n");
    }

    /**
     * @brief Retrieve the author of the commiter
     * @return Author
     */
    public function getAuthor()
    {
        return $this->author;
    }

    /**
     * @brief Retrieve the parent commit
     * @return object on the parent commit if exists, null otherwise
     */
    public function getParent()
    {
        if ($this->parent)
        {
            return new EasyGit_Commit($this->path, $this->parent);
        }
        else
        {
            return null;
        }
    }

    /**
     * @brief Get the root tree object
     * @return Tree object of the root directory
     */
    public function getTree()
    {
        return new EasyGit_Tree($this->path, $this->tree);
    }

    /**
     * @brief Get the root tree object hash
     * @return hash of the root tree object
     */
    public function getTreeHash()
    {
        return $this->tree;
    }

    /**
     * @brief Get the commiter
     * @return commiter
     */
    public function getCommitter()
    {
        return $this->committer;
    }

    /**
     * @brief Get the commit message
     * @return commit message
     */
    public function getComment()
    {
        return $this->comment;
    }

    /**
     * @brief Get the timestamp of the commit
     * @return timestamp
     */
    public function getTimestamp()
    {
        return $this->timestamp;
    }
}

/**
 * @brief Represent a tree object
 */
class EasyGit_Tree extends EasyGit_Object
{
    var $files; /*<! List of files       */
    var $dirs;  /*<! List of directories */

    /**
     * @brief Constructor
     * @param $path : absolute path of the git repository
     * @param $hash : hash of the tree object ot load
     */
    public function __construct($path, $sha)
    {
        parent::__construct($path, $sha);
        $size = strlen($this->content);
        $buffer = '';
        $state  = 0;
        $data = array();
        $this->files = array();
        $this->dirs  = array();

        // A tree object represents the content of a directory. So,
        // it contains a list of files and subdirectories.
        // It is a binary representation. Each entry following one 
        // another without any separator (like a newline).
        //
        // Each entry is composed of :
        // - a mode (which define also the kind of the entry 
        //   (directory or file))
        // - a name (a null terminated string)
        // - a hash (20 bytes long)
        //
        // A new entry begin directly after the hash of the previous 
        // one
        for ($i = 0; $i < $size; $i++)
        {
            $char = $this->content[$i];
            switch($state)
            {
                case 0:
                    // Reading mode
                    if ($char >= '0' && $char <= '9')
                    {
                        $buffer .= $char;
                    }
                    else
                    {
                        $data['mode'] = $buffer;
                        $buffer = $char;
                        $state = 1;
                    }
                    break;
                case 1:
                    // Reading filename
                    if ($char != "\x00")
                    {
                        $buffer .= $char;
                    }
                    else
                    {
                        $data['name'] = trim($buffer);
                        $buffer = '';
                        $state = 2;
                    }
                    break;
                case 2:
                    $data['hash'] = bin2hex(substr($this->content, $i, 20));
                    $i += 19;
                    if ($data['mode'][0] == '1')
                    {
                        $data['type'] = 'file';
                        $filepath = sprintf('%s/objects/%s/%s', $this->path, substr($data['hash'], 0, 2), substr($data['hash'], 2));
                        $data['size'] = filesize($filepath);     
                        $this->files[$data['name']] = $data;         
                    }
                    else
                    {
                        $data['type'] = 'dir';
                        $data['size'] = 0;
                        $this->dirs[$data['name']] = $data;
                    }
                    $data = array();
                    $state = 0;
                    break;
            }
        }
    }

    /**
     * @brief Get the file list
     * @return array of files, indexed by filename
     *
     * Each item of the array is an array with the 
     * following keys :
     * - mode
     * - name
     * - size = size of the file
     * - type = 'file'
     * - hash
     */
    public function getFiles()
    {
        return $this->files;
    } 

    /**
     * @brief Get the directory list
     * @return array of directories, indexed by name
     *
     * Each item of the array is an array with the 
     * following keys :
     * - mode
     * - name
     * - size = 0
     * - type = 'dir'
     * - hash
     */
    public function getDirectories()
    {
        return $this->dirs;
    }

    /**
     * @brief Check if a file exists in the directory
     * @param $file : file to check existance
     * @return true if $file exists, false otherwise
     */
    public function isFile($file)
    {
        return isset($this->files[$file]);
    }

    /**
     * @brief Check if a directory exists in the directory
     * @param $dir : directory to check existance
     * @return true if $dir exists, false otherwise
     */
    public function isDirectory($dir)
    {
        return isset($this->dirs[$dir]);
    }

    /**
     * @brief Check if an item exists in the directory
     * @param $item : item to check-in
     * @return true if exists, false otherwise
     *
     * The $item can be either a file or a directory
     */
    public function exists($item)
    {
        return isFile($item) || isDirectory($item);
    }

    /**
     * @brief Retrieve information about a given file
     * @param $file 
     * @return information about $file, if it exists, false otherwise
     */
    public function getFile($file)
    {
        if (isset($this->files[$file]))
        {
            return $this->files[$file];
        }
        else
        {
            return false;
        }
    }

    /**
     * @brief Retrieve information about a given directory
     * @param $dir
     * @return information about file, if it exists, false otherwise
     */
    public function getDirectory($dir)
    {
        if (isset($this->dirs[$dir]))
        {
            return $this->dirs[$dir];
        }
        else
        {
            return false;
        }
    }

    /**
     * @brief Retrieve information about a given entry
     * @param $entry : file or directory
     * @return information about entry, if it exists, false otherwise
     */
    public function getEntry($entry)
    {
        $e = $this->getFile($entry);
        if ($e == false) $e = $this->getDirectory($entry);
        return $e;
    }
}


/**
 * @brief Represent a blob object
 */
class EasyGit_Blob extends EasyGit_Object
{
    // Nothing to add here, since the base class EasyGit_Object
    // already implements all the needed functions
}
?>
