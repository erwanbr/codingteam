<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2010 CodingTeam (See AUTHORS and THANKS for details)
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

class Scmadmin {
    private $project, $basedir, $command_svn, $apache_conf;

    function __construct($infos)
    {
        $this->scm = $infos[0];
        $this->project = $infos[1];

        $this->basedir = CT_BASEDIR;

        $this->command = array('subversion' => 'svnadmin create',
                               'mercurial'  => 'hg init');

        $this->apache_conf = array('subversion' => "<Location ".CT_SVN_LOCATION.$this->project.">
  DAV svn
  DavDepthInfinity on
  SVNPath ".CT_BASEDIR."/public/svn/".$this->project."
  AuthType Basic
  AuthName '[CodingTeam] ".$this->project."'
  AuthUserFile ".CT_BASEDIR."/public/svn/_authz/".$this->project.".passwd
  <LimitExcept GET PROPFIND OPTIONS REPORT>
    Require valid-user
  </LimitExcept>
</Location>",
                                   'mercurial' => "<Location ".CT_HG_LOCATION.$this->project.">
  AuthType Basic
  AuthName '[CodingTeam] ".$this->project."'
  AuthUserFile ".CT_BASEDIR."/public/hg/_authz/".$this->project.".passwd
  <LimitExcept GET PROPFIND OPTIONS REPORT>
    Require valid-user
  </LimitExcept>
</Location>");
    }

    public function deleteRepository()
    {
        if ($this->scm == 'subversion')
            $p = 'svn';
        elseif ($this->scm == 'mercurial')
            $p = 'hg';
        else
            exit('Error.');

        if (!empty($this->project))
        {
            if (is_dir($this->basedir.'/public/'.$p.'/'.$this->project))
                exec('rm -rf '.$this->basedir.'/public/'.$p.'/'.$this->project);

            if (is_file($this->basedir.'/public/'.$p.'/_authz/'.$this->project.'.passwd'))
                unlink($this->basedir.'/public/'.$p.'/_authz/'.$this->project.'.passwd');

            if (is_file($this->basedir.'/public/'.$p.'/_apache/'.$this->project.'.conf'))
                unlink($this->basedir.'/public/'.$p.'/_apache/'.$this->project.'.conf');
        }
    }

    public function createRepository()
    {
        if ($this->scm == 'subversion' && !is_dir($this->basedir.'/public/svn/'.$this->project))
        {
            mkdir($this->basedir.'/public/svn/'.$this->project, 0755);
            exec($this->command['subversion'].' '.$this->basedir.'/public/svn/'.$this->project);
            exec('cd '.$this->basedir.'/public/svn/'.$this->project.'/hooks && ln -s ../../../../scripts/miscellaneous/post-commit.php ./post-commit');
            file_put_contents($this->basedir.'/public/svn/_apache/'.$this->project.'.conf', $this->apache_conf['subversion']);
            
            return TRUE;
        }
        elseif ($this->scm == 'mercurial' && !is_dir($this->basedir.'/public/hg/'.$this->project))
        {
            mkdir($this->basedir.'/public/hg/'.$this->project, 0755);
            exec($this->command['mercurial'].' '.$this->basedir.'/public/hg/'.$this->project);
            file_put_contents($this->basedir.'/public/hg/_apache/'.$this->project.'.conf', $this->apache_conf['mercurial']);
            file_put_contents($this->basedir.'/public/hg/'.$this->project.'/.hg/hgrc', "[web]
allow_push = *
push_ssl = false
hidden = true

[hooks]
incoming = ".CT_BASEDIR."/scripts/miscellaneous/post-commit.php ".$this->project);

            return TRUE;
        }
        else
            exit('Error.');
    }

    public function addUser($svnuser, $svnpass, $sha=TRUE)
    {
        if ($this->scm == 'subversion')
            $p = 'svn';
        elseif ($this->scm == 'mercurial')
            $p = 'hg';
        else
            exit('Error.');

        if (is_dir($this->basedir.'/public/'.$p.'/'.$this->project))
        {
            $file = fopen($this->basedir.'/public/'.$p.'/_authz/'.$this->project.'.passwd', 'a');
            fwrite($file, $svnuser.':'.$svnpass."\n");
            fclose($file);
        
            return TRUE;
        }
    }

    public function deleteUser($svnuser)
    {
        if ($this->scm == 'subversion')
            $p = 'svn';
        elseif ($this->scm == 'mercurial')
            $p = 'hg';
        else
            exit('Error.');

        if (is_dir($this->basedir.'/public/'.$p.'/'.$this->project))
        {
            $file = fopen($this->basedir.'/public/'.$p.'/_authz/'.$this->project.'.passwd', 'r');
            $access = array();

            while (!feof($file))
            {
                $line = fgets($file, 1024);
                $auth = explode(':', $line);
                if (isset($auth[0]) && isset($auth[1]))
                    array_push($access, $auth);
            }
            fclose($file);

            unlink($this->basedir.'/public/'.$p.'/_authz/'.$this->project.'.passwd');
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

    public function togglePrivate($private=TRUE)
    {
        if ($this->scm == 'subversion')
            $p = 'svn';
        elseif ($this->scm == 'mercurial')
            $p = 'hg';
        else
            exit('Error.');

        $conf = array(FALSE => '<LimitExcept GET PROPFIND OPTIONS REPORT>
    Require valid-user
  </LimitExcept>',
                      TRUE => 'Require valid-user');

        $old = file_get_contents($this->basedir.'/public/'.$p.'/_apache/'.$this->project.'.conf');

        $current = mb_strstr($old, 'LimitExcept GET PROPFIND OPTIONS REPORT');

        if (is_string($current) && !$private)
            $content = $old;
        elseif ($private)
            $content = str_replace($conf[FALSE], $conf[$private], $old);
        else
            $content = str_replace($conf[TRUE], $conf[$private], $old);

        file_put_contents($this->basedir.'/public/'.$p.'/_apache/'.$this->project.'.conf', $content);
    }
}
?>