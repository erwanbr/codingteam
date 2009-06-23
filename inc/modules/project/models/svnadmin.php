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

class Svnadmin {
    private $project, $basedir, $command_svn, $apache_conf;

    function __construct($project)
    {
        $this->project = $project;
        $this->basedir = CT_BASEDIR;

        $this->command_svn = 'svnadmin create';

        $this->apache_conf = "<Location ".CT_SVN_LOCATION.$this->project.">
  DAV svn
  DavDepthInfinity on
  SVNPath ".CT_BASEDIR."/public/svn/".$this->project."
  AuthType Basic
  AuthName 'Subversion'
  AuthUserFile ".CT_BASEDIR."/public/svn/_authz/".$this->project.".passwd
  <LimitExcept GET PROPFIND OPTIONS REPORT>
    Require valid-user
  </LimitExcept>
</Location>";
    }

    function deleteRepository()
    {
        if (!empty($this->project))
        {
            if (is_dir($this->basedir.'/public/svn/'.$this->project))
                exec('rm -rf '.$this->basedir.'/public/svn/'.$this->project);

            if (is_file($this->basedir.'/public/svn/_authz/'.$this->project.'.passwd'))
                unlink($this->basedir.'/public/svn/_authz/'.$this->project.'.passwd');

            if (is_file($this->basedir.'/public/svn/_apache/'.$this->project.'.conf'))
                unlink($this->basedir.'/public/svn/_apache/'.$this->project.'.conf');
        }
    }

    function createRepository()
    {
        if (!is_dir($this->basedir.'/public/svn/'.$this->project))
        {
            mkdir($this->basedir.'/public/svn/'.$this->project, 0755);
            exec($this->command_svn.' '.$this->basedir.'/public/svn/'.$this->project);
            exec('cd '.$this->basedir.'/public/svn/'.$this->project.'/hooks && ln -s ../../../../scripts/miscellaneous/post-commit.php ./post-commit');
            file_put_contents($this->basedir.'/public/svn/_apache/'.$this->project.'.conf', $this->apache_conf);
            
            return TRUE;
        }
        else
        {
            $result = FALSE;

            if (!is_file($this->basedir.'/public/svn/'.$this->project.'/hooks/post-commit'))
            {
                exec('cd '.$this->basedir.'/public/svn/'.$this->project.'/hooks && ln -s ../../../../scripts/miscellaneous/post-commit.php ./post-commit');
                $result = TRUE;
            }

            if (!is_file($this->basedir.'/public/svn/_apache/'.$this->project.'.conf'))
            {
                file_put_contents($this->basedir.'/public/svn/_apache/'.$this->project.'.conf', $this->apache_conf);
                $result = TRUE;
            }

            return $result;
        }
    }

    function addUser($svnuser, $svnpass, $sha=TRUE)
    {
        if (is_dir($this->basedir.'/public/svn/'.$this->project))
        {
            $file = fopen($this->basedir.'/public/svn/_authz/'.$this->project.'.passwd', 'a');
            fwrite($file, $svnuser.':'.$svnpass."\n");
            fclose($file);
        
            return TRUE;
        }
    }

    function deleteUser($svnuser)
    {
        if (is_dir($this->basedir.'/public/svn/'.$this->project))
        {
            $file = fopen($this->basedir.'/public/svn/_authz/'.$this->project.'.passwd', 'r');
            $access = array();

            while (!feof($file))
            {
                $line = fgets($file, 1024);
                $auth = explode(':', $line);
                if (isset($auth[0]) && isset($auth[1]))
                    array_push($access, $auth);
            }
            fclose($file);

            unlink($this->basedir.'/public/svn/_authz/'.$this->project.'.passwd');
            foreach ($access as $key => $value)
            {
                $user = $value[0];
                $pass = $value[1];

                if ($user != $svnuser)
                    $this->addUser($user, $pass, FALSE);
            }

            return TRUE;
        }
    }
}
?>