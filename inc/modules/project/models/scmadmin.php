<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2014 Erwan Briand <erwan@codingteam.net>
//
//   This program is free software: you can redistribute it and/or modify it
//   under the terms of the GNU Affero General Public License as published by
//   the Free Software Foundation, version 3 only.
//
//   This program is distributed in the hope that it will be useful, but
//   WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY
//   or FITNESS FOR A PARTICULAR PURPOSE. See the GNU Affero General Public
//   License for more details.
//
//   You should have received a copy of the GNU Affero General Public License
//   along with this program. If not, see <http://www.gnu.org/licenses/>.

class Scmadmin {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $apache_conf_specific,
           $scm;

    private $project, $basedir, $command_svn, $apache_conf;

    function __construct($infos)
    {
        $this->scm = $infos[0];
        $this->project = $infos[1];

        $this->basedir = CT_BASEDIR;

        $this->apache_conf_specific = array(
            'public'  => array(
                'subversion' => "<Location ".CT_SVN_LOCATION.$this->project.">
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
                'mercurial'  => "<Location ".CT_HG_LOCATION.$this->project.">
  AuthType Basic
  AuthName '[CodingTeam] ".$this->project."'
  AuthUserFile ".CT_BASEDIR."/public/hg/_authz/".$this->project.".passwd
  <LimitExcept GET PROPFIND OPTIONS REPORT>
    Require valid-user
  </LimitExcept>
</Location>",
                'git'        => "<Location ".CT_GIT_LOCATION.$this->project.">
  Require all granted
</Location>

<Location ".CT_GIT_LOCATION.$this->project."/git-receive-pack>
  AuthType Basic
  AuthName '[CodingTeam] ".$this->project."'
  AuthUserFile ".CT_BASEDIR."/public/git/_authz/".$this->project.".passwd
  Require valid-user
</Location>"
            ),
            'private' => array(
                'subversion' => "<Location ".CT_SVN_LOCATION.$this->project.">
  DAV svn
  DavDepthInfinity on
  SVNPath ".CT_BASEDIR."/public/svn/".$this->project."
  AuthType Basic
  AuthName '[CodingTeam] ".$this->project."'
  AuthUserFile ".CT_BASEDIR."/public/svn/_authz/".$this->project.".passwd
  Require valid-user
</Location>",
                'mercurial'  => "<Location ".CT_HG_LOCATION.$this->project.">
  AuthType Basic
  AuthName '[CodingTeam] ".$this->project."'
  AuthUserFile ".CT_BASEDIR."/public/hg/_authz/".$this->project.".passwd
  Require valid-user
</Location>",
                'git'        => "<Location ".CT_GIT_LOCATION.$this->project."/git-receive-pack>
  AuthType Basic
  AuthName '[CodingTeam] ".$this->project."'
  AuthUserFile ".CT_BASEDIR."/public/git/_authz/".$this->project.".passwd
  Require valid-user
</Location>"
            )
        );
    }

    public function deleteRepository()
    {
        if ($this->scm == 'subversion')
            $p = 'svn';
        elseif ($this->scm == 'mercurial')
            $p = 'hg';
        elseif ($this->scm == 'git')
            $p = 'git';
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
            exec('svnadmin create '.$this->basedir.'/public/svn/'.$this->project);
            exec('cd '.$this->basedir.'/public/svn/'.$this->project.'/hooks && ln -s ../../../../scripts/miscellaneous/post-commit.php ./post-commit');
            file_put_contents($this->basedir.'/public/svn/_apache/'.$this->project.'.conf', $this->apache_conf_specific['public'][$this->scm]);
            
            return TRUE;
        }
        elseif ($this->scm == 'mercurial' && !is_dir($this->basedir.'/public/hg/'.$this->project))
        {
            mkdir($this->basedir.'/public/hg/'.$this->project, 0755);
            exec('hg init '.$this->basedir.'/public/hg/'.$this->project);
            file_put_contents($this->basedir.'/public/hg/_apache/'.$this->project.'.conf', $this->apache_conf_specific['public'][$this->scm]);
            file_put_contents($this->basedir.'/public/hg/'.$this->project.'/.hg/hgrc', "[web]
allow_push = *
push_ssl = false
hidden = true

[hooks]
incoming = ".CT_BASEDIR."/scripts/miscellaneous/post-commit.php ".$this->project."

[extensions]
cturial = ".CT_BASEDIR."/scripts/hg/cturial.py");

            return TRUE;
        }
        elseif ($this->scm == 'git' && !is_dir($this->basedir.'/public/git/'.$this->project))
        {
            mkdir($this->basedir.'/public/git/'.$this->project, 0755);
            exec('cd '.$this->basedir.'/public/git/'.$this->project.' && git --bare init && git update-server-info');
            file_put_contents($this->basedir.'/public/git/_apache/'.$this->project.'.conf', $this->apache_conf_specific['public'][$this->scm]);
            file_put_contents($this->basedir.'/public/git/'.$this->project.'/config', "\n[http]\n\treceivepack = true", FILE_APPEND);
            file_put_contents($this->basedir.'/public/git/'.$this->project.'/hooks/post-receive', "#!/bin/sh

prev_rev=`git log --all -n 1 --skip=1 --pretty=format:%H`
new_rev=` git log --all -n 1 --pretty=format:%H`

cd ".CT_BASEDIR."/scripts/miscellaneous
./post-commit.php --git ".$this->project." ".'$'."prev_rev ".'$'."new_rev");
            exec('chmod +x '.$this->basedir.'/public/git/'.$this->project.'/hooks/post-receive');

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
        elseif ($this->scm == 'git')
            $p = 'git';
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
        elseif ($this->scm == 'git')
            $p = 'git';
        else
            exit('Error.');

        // No password file yet: nobody to remove
        if (!is_file($this->basedir.'/public/'.$p.'/_authz/'.$this->project.'.passwd'))
            return TRUE;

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
        elseif ($this->scm == 'git')
            $p = 'git';
        else
            exit('Error.');

        if ($private)
            $type = 'private';
        else
            $type = 'public';

        $content = $this->apache_conf_specific[$type][$this->scm];
        file_put_contents($this->basedir.'/public/'.$p.'/_apache/'.$this->project.'.conf', $content);
    }
}
?>