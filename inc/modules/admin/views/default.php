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
        $this->metatags = array('title' => i18n('Administration'));

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator',
                          $this->ct_session, $this->error, $this->ct_db);
    }

    function treatForms()
    {
        if (isset($_POST['action']))
        {
            if (!is_scalar($_POST['action']))
                exit('Error.');

            switch ($_POST['action'])
            {
                case 'clean-xhtml':
                    // Clear XHTML cache
                    clear_cache('xhtml');
                break;

                case 'clean-rss':
                    // Clear RSS cache
                    clear_cache('rss');
                break;

                case 'clean-atom':
                    // Clear ATOM cache
                    clear_cache('atom');
                break;

                default:
                    exit('Error.');
            }
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'default.tpl';

        $construct['version'] = trim(file_get_contents(CT_BASEDIR.'/VERSION'));
        $construct['server'] = str_replace('address', 'em',
                                           $_SERVER['SERVER_SIGNATURE']);

        $files_xhtml = count(glob(CT_BASEDIR.'/public/cache/xhtml/*'));
        $files_rss = count(glob(CT_BASEDIR.'/public/cache/rss/*'));
        $files_atom = count(glob(CT_BASEDIR.'/public/cache/atom/*'));

        $construct['nb_xhtml'] = i18n('<strong>%(f)d</strong> files',
                                      array('f' => $files_xhtml));

        $construct['nb_rss'] = i18n('<strong>%(f)d</strong> files',
                                    array('f' => $files_rss));

        $construct['nb_atom'] = i18n('<strong>%(f)d</strong> files',
                                     array('f' => $files_atom));

        $construct['caches'] = array(
            array('clean-xhtml', i18n('Pages'), i18n('The pages generated for the visitors.'), $files_xhtml, 'far fa-file-code'),
            array('clean-rss', i18n('RSS feeds'), i18n('The RSS feeds of the projects and members.'), $files_rss, 'fas fa-rss'),
            array('clean-atom', i18n('Atom feeds'), i18n('The Atom feeds of the projects and members.'), $files_atom, 'fas fa-rss-square'));

        // The forge at a glance
        $count = function ($table, $where) {
            $req = $this->ct_db->select($table, $where, 'COUNT(*)');
            return (int)$req[0]['COUNT(*)'];
        };
        $construct['nb_members'] = $count('users', array('level' => array('deleted', '!')));
        $construct['nb_projects'] = $count('projects', array('is_valid' => 1));
        $construct['nb_waiting'] = $count('projects', array('is_valid' => 0));
        $construct['nb_teams'] = $count('teams', FALSE);
        $construct['php_version'] = PHP_VERSION;
        $construct['cleared'] = (isset($_POST['action']) && is_scalar($_POST['action'])) ?
                                htmlspecialchars($_POST['action']) : '';

        return $construct;
    }
}
?>