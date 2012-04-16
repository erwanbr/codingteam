<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2012 Erwan Briand <erwan@codingteam.net>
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

        // Exit if not logged
        if (!$this->ct_session->isLogged())
            $this->error->displayError(i18n('You cannot create a team before '.
                                            'your registration.'), 0);

        $this->team = getClass('team.team', $this->ct_db);

        // Check if ADD or EDIT
        if (!empty($this->page[3]) && mb_ereg("^[0-9a-z_-]+$", $this->page[3]))
        {
            $this->team_name = '';
            $this->team_dbname = '';
            $this->team_rule = '';



            $this->action = 'edit';
        }
        else
            $this->action = 'add';

        if ($this->action == 'add')
            $this->title = i18n('Create a team');
        else
            $this->title = i18n('Edit %(team)s', array('team' => $this->team_name));

        // Meta tags
        $this->metatags = array('title'      => $this->title,
                                'javascript' => 'public/textview-func.js');
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;

        if (count($_POST) >= 4)
        {
            // Clean POST values
            foreach ($_POST as $key => $value)
                if (!is_scalar($value))
                    exit('Error.');

            if (isset($_POST['allow_nl2br']))
                $this->form_allow_nl2br = TRUE;
            else
                $this->form_allow_nl2br = FALSE;

            $this->form_name = $this->ct_db->cleanentry($_POST['name'], TRUE);
            if (empty($this->form_name))
                $this->form_error = i18n('You should write the name of your team.');

            if ($this->action == 'add')
            {
                $this->form_dbname = $this->ct_db->cleanentry($_POST['dbname'], TRUE);
                if (empty($this->form_dbname) && $this->action == 'add')
                    $this->form_error = i18n('You should write the URL name of your team.');
                if (!mb_ereg("^[0-9a-z-]+$", $this->form_dbname) && $this->action == 'add')
                    $this->form_error = i18n('No special characters in URL name '.
                                             '(Authorized characters are 0-9, a-z and -).');
                if ($this->action == 'add' && $this->team->teamExists($this->form_dbname, 'dbname'))
                    $this->form_error = i18n('This team already exists.');
            }

            $this->form_logo = $this->ct_db->cleanentry($_POST['logo'], TRUE);
            switch ($this->form_logo)
            {
            case 'no':
                $this->form_logo_ = '!none!';
                break;

            case 'url':
                $this->form_logo_ = $this->ct_db->cleanentry($_POST['logo-url'], TRUE);
                if (empty($this->form_logo_))
                    $this->form_error = i18n('You should choose the URL of '.
                                             'the logo for your team.');
                break;
            
            case 'upload':
                if (empty($this->form_dbname) && !empty($this->team_dbname))
                    $dbn = $this->team_dbname;
                else
                    $dbn = $this->form_dbname;
                $content_dir = CT_BASEDIR.'/public/upload/team/'.strtolower($dbn).'/';
                $tmp_file = $_FILES['logo-upload']['tmp_name'];

                if(!is_uploaded_file($tmp_file))
                    $this->form_error = i18n('File not found.');

                if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['logo-upload']['name']))
                    exit('Error: Unidentified error occurred.');
    
                $type_file = $_FILES['logo-upload']['type'];

                if(!strstr($type_file, 'jpg') && !strstr($type_file, 'jpeg') &&
                   !strstr($type_file, 'bmp') && !strstr($type_file, 'gif') &&
                   !strstr($type_file, 'png'))
                    $this->form_error = i18n('Filetype not acceptable.');

                $filename = strtolower($_FILES['logo-upload']['name']);

                if (!is_dir($content_dir))
                    mkdir($content_dir, 0755);

                if (is_file($content_dir.$filename))
                    unlink($content_dir.$filename);

                if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                    $this->form_error = i18n('Error when trying to upload file.');
                            
                $this->form_logo_ = $filename;
                break;

            case 'savesettings':
                $this->form_logo_ = 'savesettings';
                break;

            default:
                exit('Error.');
            }

            $this->form_rule = $this->ct_db->cleanentry($_POST['rule'], TRUE);
            if (!in_array($this->form_rule, array('public', 'moderated', 'private')))
                exit('Error.');

            $this->form_text = $this->ct_db->cleanentry($_POST['text'], FALSE);
            if (empty($this->form_text))
                $this->form_error = i18n('You should write the text of your team.');

            if ($this->action == 'add' && $this->form_logo_ == 'savesettings')
                exit('Error.');

            if (!$this->form_error)
            {
                if ($this->action == 'add')
                {
                    $this->team->addTeam(array('name' => $this->form_name,
                                               'dbname' => strtolower($this->form_dbname),
                                               'rule' => $this->form_rule,
                                               'logo' => $this->form_logo_,
                                               'text' => $this->form_text,
                                               'allow_nl2br' => $this->form_allow_nl2br,
                                               'date' => date('Y-m-d H:i:s'),
                                               'initiator_id' => $_SESSION['id'],
                                               'leader_id' => $_SESSION['id']));

                    Header('Location: '.CT_BASEURL.'team/show/'.$this->form_dbname);
                }
                else
                {


                }
            }
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'create.tpl';

        $construct['form_submit'] = $this->title;
        $construct['form_action'] = $this->action;
        $construct['form_error'] = $this->form_error;

        if (!empty($this->form_name))
            $construct['form_name'] = htmlspecialchars($this->form_name);
        elseif (isset($this->team_name))
            $construct['form_name'] = $this->team_name;
        else
            $construct['form_name'] = '';

        if (!empty($this->form_dbname))
            $construct['form_dbname'] = htmlspecialchars($this->form_dbname);
        elseif (isset($this->team_dbname))
            $construct['form_dbname'] = $this->team_dbname;
        else
            $construct['form_dbname'] = '';

        $construct['form_select'] = '';
        if (!empty($this->form_logo))
            if ($this->form_logo == 'url')
                $construct['form_select'] = 'url';
            elseif ($this->form_logo == 'upload')
                $construct['form_select'] = 'upload';

        // Logo (if edit)
        if ($this->action == 'edit')
        {
            $logo = $this->team_logo;
            $file = 'public/upload/projects/'.$this->team_dbname.'/'.$logo;
        
            if ($logo == '!none!')
                $logourl = 'public/images/icons/mimetypes/application-x-executable_big.png';
            elseif (file_exists(CT_BASEDIR.'/'.$file))
                $logourl = 'project/'.$this->team_dbname.'/upload/'.$logo;
            else
                $logourl = $logo;

            $construct['form_preview_logo'] = $logourl;
        }

        $textview = getClass('textview', $this->ct_db);

        if (isset($this->form_allow_nl2br))
            $check = $this->form_allow_nl2br;
        elseif (isset($this->project_allow_nl2br))
            $check = $this->project_allow_nl2br;
        else
            $check = TRUE;

        if (!empty($this->form_text))
            $construct['textview'] = $textview->loadView(htmlspecialchars($this->form_text), $check);
        elseif (!empty($this->project_text))
            $construct['textview'] = $textview->loadView($this->project_text, $check);
        else
            $construct['textview'] = $textview->loadView('', $check);

        return $construct;
    }
}
?>