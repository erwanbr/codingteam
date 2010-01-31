<?php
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

        // Meta tags
        $title = i18n('Edit data - Admin - Administration');
        $this->metatags = array('title' => $title);

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator',
                          $this->ct_session, $this->error, $this->ct_db);
    }

    function treatForms()
    {
        if ((!isset($this->page[4]) || !in_array($this->page[4],
            array('categories', 'i18n', 'languages', 'licenses'))) &&
            count($_POST) >= 2)
            exit('Error.');

        if (count($_POST) >= 2)
        {
            foreach ($_POST as $key => $value)
                if (!is_scalar($value))
                    exit('Error.');

            $array = array();

            foreach ($_POST as $key => $value)
            {
                if (mb_substr($key, 0, 3) == 'key')
                {
                    $id = mb_substr($key, 4);

                    if (!array_key_exists($value, $array) && !empty($value))
                        $array[$value] = $id;
                }
                elseif (mb_substr($key, 0, 5) == 'value')
                {
                    $id = mb_substr($key, 6);

                    if (in_array($id, $array) && !empty($value))
                    {
                        $iter = array_search($id, $array);
                        $array[$iter] = $value;
                    }
                }
                elseif (mb_substr($key, 0, 6) == 'delete')
                {
                    $id = mb_substr($key, 7);
                    $iter = 'key_'.$id;

                    if (array_key_exists($iter, $_POST))
                    {
                        $niter = $_POST[$iter];
                        unset($array[$niter]);
                    }
                }
            }

            switch ($this->page[4])
            {
            case 'categories':
            case 'i18n':
                $var = $this->page[4];
                break;

            case 'languages':
                $var = 'language';
                break;

            case 'licenses':
                $var = 'licenses';
            }

            $content = '$'.$var.' = ';

            ob_start();
            var_export($array);
            $content .= ob_get_clean();

            if (in_array($this->page[4], array('categories', 'i18n')))
            {
                $content = str_replace(" => '", " => i18n('", $content);
                $content = str_replace("',", "'),", $content);
            }

            $file = CT_BASEDIR.'/inc/data/'.$var.'.php';
            file_put_contents($file, '<?php '.$content.'; ?>');
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'admin-data.tpl';

        if (!isset($this->page[4]))
        {
            $construct['home'] = TRUE;
        }
        elseif (in_array($this->page[4], array('categories', 'i18n',
                                               'languages', 'licenses')))
        {
            $construct['home'] = FALSE;

            switch ($this->page[4])
            {
            case 'categories':
            case 'i18n':
                $what = $this->page[4];
                break;

            case 'languages':
                $what = 'language';
                break;

            case 'licenses':
                $what = 'licenses';
            }

            global $shutdown_i18n;
            $shutdown_i18n = TRUE;

            $file = CT_BASEDIR.'/inc/data/'.$what.'.php';
            include($file);

            $shutdown_i18n = FALSE;

            if ($what == 'categories')
            {
                $array = $categories;
                $construct['what_name'] = i18n('Categories');
                $construct['what_text'] = i18n('This file contains the list'.
                ' of all authorized categories on the forge.<br />'.
                'Feel free to edit this list.');
            }
            elseif ($what == 'i18n')
            {
                $array = $i18n;
                $construct['what_name'] = i18n('Translations');
                $construct['what_text'] = i18n('This file contains the list'.
                ' of all authorized human languages on the forge.<br />'.
                'This list is conform to the ISO 639 (two-letter)'.
                ' specification.');
            }
            elseif ($what == 'language')
            {
                $array = $language;
                $construct['what_name'] = i18n('Languages');
                $construct['what_text'] = i18n('This file contains the list'.
                ' of all authorized languages on the forge.<br />'.
                'Please consider before editing this list that a language'.
                ' listed here is assumed to be highlightable with GeSHi.');
            }
            else
            {
                $array = $licenses;
                $construct['what_name'] = i18n('Licenses');

                $link = '<a href="http://en.wikipedia.org/wiki/Comparison_of_free_software_licences">'.
                        i18n('this page').'</a>';
                $construct['what_text'] = i18n('This is the list of all '.
                'authorized license on the forge.<br />'.
                'You can add, delete or edit all these licenses. Feel fre to'.
                ' edit this list if you want to edit the license\'s panel on'.
                ' your forge. If you are searching for free (as in freedom)'.
                ' licenses, you can take a look at %(link)s.',
                array('link' => $link));
            }

            $construct['array'] = $array;
        }

        return $construct;
    }
}
?>