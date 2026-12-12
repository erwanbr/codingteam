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
    public $form_new_level,
           $form_nick,
           $form_user_id;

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
        $title = i18n('Manage - Users - Administration');
        $this->metatags = array('title' => $title);

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator',
                          $this->ct_session, $this->error, $this->ct_db);
    }

    function treatForms()
    {
        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if (count($_POST) && isset($_POST['level']) && isset($_POST['user-id']))
        {
            // Retrieve data
            $this->form_new_level = $this->ct_db->cleanentry($_POST['level'], TRUE);
            $this->form_user_id = $this->ct_db->cleanentry($_POST['user-id'], TRUE);

            if (in_array($this->form_new_level, array('administrator', 'member',
                                                      'banned', 'deleted')))
            {
                $user = getUser($this->form_user_id, $this->ct_db);
                if ($user)
                {
                    if ($this->form_new_level == 'deleted')
                    {
                        $user->setSurname('');
                        $user->setName('');
                        $user->setDate('');
                        $user->setEmail('');
                        $user->setJid('');
                        $user->setUrl('');
                        $user->setAvatar('!deleted!');
                        $user->setKeyid(0);
                        $user->setLang('en');
                    }

                    $user->setLevel($this->form_new_level);
                }
            }
            else
                exit('Error.');
        }
        elseif (count($_POST) && isset($_POST['nickfilter']))
        {
            // Retrieve data
            $this->form_nick = $this->ct_db->cleanentry($_POST['nickfilter'], TRUE);

            if (!empty($this->form_nick))
                // Redirect
                Header('Location: '.CT_BASEURL.'admin/users/manage/filter:'.
                                    $this->form_nick);
        }
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'admin-manage.tpl';

        // Test if the URL contains nickname filter and/or pagination
        if (!empty($this->page[4]) && is_numeric($this->page[4]))
        {
            $pagination = $this->page[4];
            $construct['form_nick'] = '';
        }
        elseif (!empty($this->page[4]) && mb_substr($this->page[4], 0, 7) == 'filter:')
        {
            $filter = mb_substr($this->page[4], 7, mb_strlen($this->page[4]));

            // Pagination
            if (!empty($this->page[5]) && is_numeric($this->page[5]))
                $pagination = $this->page[5];

            // Nick filter
            $construct['form_nick'] = htmlspecialchars($filter);
        }
        else
            $construct['form_nick'] = '';

        // Select
        if (!empty($pagination) && preg_match('/^[0-9]+$/D', $pagination))
            $page = $pagination;

        $max = 50;
        if(!isset($page))
        {
            $start = 0;
            $page = 0;
        }
        else
            $start = ($page-1) * $max;

        $user = getClass('users.user', $this->ct_db);
        if (!empty($filter))
        {
            // Filter nickname
            $where = array('nickname' => array($filter, 'LIKE'));
            $users_list = $user->getUsersList($where, 'LIMIT '.$start.','.$max);
        }
        else
            $users_list = $user->getUsersList(FALSE, 'LIMIT '.$start.','.$max);

        $pagination = generate_pagination($users_list[0], $max, $page, 'admin/users/manage/', '', TRUE);
        $write = $pagination[1]['write'];
        $total = $pagination[1]['total'];
        $construct['pagination_list'] = $pagination[0];
        $construct['users_total'] = $users_list[0];
        $construct['users_changed'] = (isset($this->form_user_id) && $this->form_user_id) ? TRUE : FALSE;
        $construct['pagination_infos'] = i18n('%(start)d → %(max)d of %(total)d',
                                              array('start' => $write,
                                                    'max'   => $total,
                                                    'total' => $users_list[0]));

        // Select
        $construct['users'] = array();

        foreach ($users_list[1] as $user)
        {
            // The avatar, as user_avatar_url() finds it, without loading
            // each member again
            $nick = htmlspecialchars($user['nickname']);
            if ($user['avatar'] == '!deleted!' || $user['level'] == 'deleted')
                $avatar = 'public/images/icons/user-deleted_128.png';
            elseif ($user['avatar'] != '!no!' && $user['avatar'] != '!jabber!' &&
                    is_file(CT_BASEDIR.'/public/upload/avatars/'.$nick))
                $avatar = 'users/avatar/'.$nick;
            else
                $avatar = 'public/images/icons/user-avatar_128.png';

            $_user = array('nickname' => htmlspecialchars($user['nickname']),
                           'fullname' => htmlspecialchars(trim($user['name'].' '.$user['surname'])),
                           'email' => htmlspecialchars($user['email']),
                           'avatar' => $avatar,
                           'date' => rtrim(i18nDate($user['date'], $this->lang, TRUE), '.'),
                           'date_full' => i18nDate($user['date'], $this->lang),
                           'level' => $user['level'],
                           'id' => $user['id'],
                           'keyid' => htmlspecialchars($user['keyid']));

            array_push($construct['users'], $_user);
        }

        $construct['_ctuserslist'] = array();
        $userclass = getClass('users.user', $this->ct_db);
        $userslist = $userclass->getUsersList(FALSE, '');
        foreach ($userslist[1] as $user)
            array_push($construct['_ctuserslist'], htmlspecialchars($user['nickname']));
        natsort($construct['_ctuserslist']);

        return $construct;
    }
}
?>