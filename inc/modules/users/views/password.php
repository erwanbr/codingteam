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

class View {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $form_error,
           $form_info;

    private $ct_session, $ct_db, $page, $error, $langlist, $lang;
    public $metatags, $maincontent;
    
    function __construct($session, $db, $page, $error, $langlist, $lang)
    {
        // Variables
        $this->ct_session = $session;
        $this->ct_db = $db;
        $this->page = $page;
        $this->error = $error;
        $this->langlist = $langlist;
        $this->lang = $lang;

        // Meta tags
        $this->metatags = array('title' => i18n('Password recovering'),
                                'javascript' => 'public/forms.js');

        // Exit if logged
        if ($this->ct_session->isLogged())
            $this->error->displayError(i18n('You cannot recover your password '.
                                            'when you are logged.'), 0);
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        $this->form_error = 0;
        $this->form_info = 0;

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if (count($_POST) == 1)
        {
            $email = $this->ct_db->cleanentry($_POST['mail'], TRUE);

            $user = getUser($email, $this->ct_db, 'email');
            if ($user)
            {
                $key = self::resetKey($user, time() + 24 * 3600);
                $text = i18n('This is your personal key, valid for 24 hours, '.
                             'for the second step of password recovering:'.
                             "\n".'%(key)s', array('key' => $key));
                $mail = sendmail(i18n('Recovering password: your key'),
                                 $text, $user->getEmail(), $this->ct_db);
                if (!$mail)
                    $this->form_error = i18n('Email cannot be sended!');
                else
                    $this->form_info = i18n('Please check your inbox.');
            }
            else
                $this->form_error = i18n('No user found with this email.');
        }
        elseif (count($_POST) == 3)
        {
            $key = trim($this->ct_db->cleanentry($_POST['key'], TRUE));
            $password0 = $this->ct_db->cleanentry($_POST['password0'], TRUE);
            $password1 = $this->ct_db->cleanentry($_POST['password1'], TRUE);
        
            $user = self::checkResetKey($key, $this->ct_db);
            if (!$user)
                $this->form_error = i18n('This key is wrong or expired.');

            if ($password0 != $password1)
                $this->form_error = i18n('Please confirm your password!');

            if (!$this->form_error)
            {
                $classadm = getClass('project.admins', $this->ct_db);
                $classprj = getClass('projects.projects', $this->ct_db);

                if ($user)
                {
                    $escn = escapeshellarg($user->getNickname());
                    $escp = escapeshellarg($password0);
                    exec(escapeshellcmd('htpasswd -nbm '.$escn.' '.$escp),
                                                                   $output);
                    $line = explode(':', $output[0]);

                    $user->setApache_password($line[1]);

                    foreach (array('projects', 'projects_admins') as $type)
                    {
                        $projects = $classadm->getAdmins($user->getId(),
                                                         'user', $type);

                        foreach ($projects as $project)
                        {
                            if (isset($project['projectid']))
                                $id = $project['projectid'];
                            else
                                $id = $project['id'];

                            $classprj->load($id);
                            $dbname = $classprj->getDbname();
                            $scm = $classprj->getSCM();

                            $classsvnadm = getClass('project.scmadmin', array($scm, $dbname));
                            $classsvnadm->deleteUser($user->getNickname());
                            $classsvnadm->addUser($user->getNickname(), $line[1]);

                            $classprj->unload();
                        }
                    }

                    $user->setPassword(md5($password0));

                    // A new keyid closes the other sessions, the automatic
                    // login cookies and makes this reset key unusable.
                    $keyid = generateUniqueID();
                    while (getUser($keyid, $this->ct_db, 'keyid'))
                        $keyid = generateUniqueID();
                    $user->setKeyid($keyid);
                    
                    $this->ct_session->login($user->getNickname(),
                                             $password0, 0);
                    Header('Location: '.CT_BASEURL.'index');
                }
                else
                    $this->form_error = i18n('No user found with this key.');
            }
        }
    }

    /**
     * Reset key
     *
     * Build a password reset key: it expires, and it can be used only once
     * because it is signed with the current password hash and keyid.
     * @param $user
     *   The instance of User class.
     * @param $expires
     *   The expiry timestamp.
     * @return
     *   The key, "id-expires-signature".
     */
    private static function resetKey($user, $expires)
    {
        $data = $user->getId().'-'.$expires;
        $sig = hash_hmac('sha256', $data.'-'.$user->getPassword(),
                         $user->getKeyid());

        return $data.'-'.$sig;
    }


    /**
     * Check reset key
     *
     * @param $key
     *   The key written by the user.
     * @param $db
     *   The instance of the database class.
     * @return
     *   The instance of User class, or FALSE.
     */
    private static function checkResetKey($key, $db)
    {
        if (!preg_match('/^([0-9]+)-([0-9]+)-([0-9a-f]{64})$/D', $key, $m))
            return FALSE;

        if ((int)$m[2] < time())
            return FALSE;

        $user = getUser((int)$m[1], $db);
        if (!$user)
            return FALSE;

        if (!hash_equals(self::resetKey($user, $m[2]), $key))
            return FALSE;

        return $user;
    }


    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'password.tpl';

        $construct['form_error'] = $this->form_error;
        $construct['form_info'] = $this->form_info;

        // The second step once the key is sent, asked for or being used
        $construct['form_step'] = (is_string($this->form_info) || isset($_POST['key']) ||
                                   (isset($this->page[3]) && $this->page[3] == 'key')) ? 2 : 1;
        $construct['form_mail'] = (isset($_POST['mail']) && is_scalar($_POST['mail'])) ?
                                  htmlspecialchars($_POST['mail']) : '';
        $construct['form_key'] = (isset($_POST['key']) && is_scalar($_POST['key'])) ?
                                 htmlspecialchars(trim($_POST['key'])) : '';

        return $construct;
    }
}
?>