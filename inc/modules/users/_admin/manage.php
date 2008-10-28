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

class View {
    private $session, $db, $page, $error, $langlist, $lang;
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
        
        $this->maincontent = '';

        // Meta tags
        $this->metatags = array('title'       => i18n('Manage - Users - Administration'),
                                'feed'        => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator', $this->ct_session, $this->error, $this->ct_db);
    }

    function treatForms()
    {
        if (count($_POST))
        {

            // Clean POST values
            foreach ($_POST as $key => $value)
                if (!is_scalar($value))
                    exit('Error.');

            // Retrieve data
            $this->form_new_level = $this->ct_db->cleanentry($_POST['level'], TRUE);
            $this->form_user_id = $this->ct_db->cleanentry($_POST['user-id'], TRUE);

            if (in_array($this->form_new_level, array('administrator', 'member', 'banned', 'deleted')))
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
    }

    function showPage()
    {
        if (!empty($this->page[4]) && ereg("^[0-9]+$", $this->page[4]))
            $page = ($this->page[4] - 1);

        $max = 50;
        if(!$page)
        {
            $start = 0;
            $page = 0;
        }
        else
            $start = $page * $max;

        $user = getClass('user', $this->ct_db);
        $users_list = $user->getUsersList(FALSE, 'LIMIT '.$start.','.$max);

        $this->maincontent .= '<table style="width: 100%;">
        <thead>
          <tr>
            <th>Nickname</th>
            <th style="width: 15%;">Registered</th>
            <th style="width: 20%;">&nbsp;</th>
          </tr>
        </thead>
        <tfoot>
          <tr>
            <td colspan="2">';

        $i = 0;

        if($users_list[0] > $max)
        {
            while($i < ($users_list[0] / $max))
            {
                if($i != $page)
                {
                    $this->maincontent .= '&nbsp;<a href="admin/users/manage/'.($i + 1);
                    $this->maincontent .= '">'.($i + 1).'</a>';
                }
                else
                {
                    $this->maincontent .= '&nbsp;<b>'.($i + 1).'</b>';
                }

                $i++;
            }
        }

        if ($i > ($page + 1))
            $total = $max * ($page + 1);
        else
            $total = $users_list[0];

        if ($users_list[0] == 0)
            $write = $start;
        else
            $write = ($start + 1);
            
        $this->maincontent .= '</td>
        <td style="text-align: right;">'.i18n('%(start)d → %(max)d of %(total)d',
                                              array('start' => $write,
                                                    'max' => $total,
                                                    'total' => $users_list[0]
                                             )).'</td>
          </tr>
        </tfoot>
        <tbody>';

        $i = 0;
        foreach ($users_list[1] as $user)
        {
            if ($i & 1)
                $color = '#f4f4f4';
            else
                $color = '#fff';

            $this->maincontent .= '<tr>
              <td style="background-color: '.$color.';">
                <a href="users/edit/'.htmlspecialchars($user['nickname']).'">
                  <img src="public/images/icons/actions/gtk-edit.png" alt="'.i18n('edit account').'" style="float: left;padding-right: 5px;" />
                </a>
                <a href="users/show/'.htmlspecialchars($user['nickname']).'">
                  <strong>'.htmlspecialchars($user['nickname']).'</strong>
                </a>
              </td>
              <td style="background-color: '.$color.';" class="center">'.i18nDate($user['date'], $this->lang).'</td>
              ';

            if ($user['level'] == 'deleted')
                $this->maincontent .= '<td style="background-color: '.$color.';" class="center">
                <strong>'.i18n('dead account').'</strong>';
            else
                $this->maincontent .= '<td style="background-color: '.$color.';">
                <form action="'.getURLbyTags($this->page).'" method="post">
                  <p style="padding: 0px;margin: 0px;">
                    <input type="hidden" name="user-id" value="'.$user['id'].'" />

                    <select name="level" style="width: 150px;">
                      <option value="administrator" '.( ($user['level'] == 'administrator') ? 'selected="selected"' : '').'  onclick="javascript:alert(\''.i18n('An administrator can do everything. Do not forget that.').'\');">'.i18n('Administrator').'</option>
                      <option value="member" '.( ($user['level'] == 'member') ? 'selected="selected"' : '').'>'.i18n('Member').'</option>
                      <option value="banned" '.( ($user['level'] == 'banned') ? 'selected="selected"' : '').'>'.i18n('Banned').'</option>
                      <option value="deleted" '.( ($user['level'] == 'deleted') ? 'selected="selected"' : '').' onclick="javascript:alert(\''.i18n('You are about to delete an user. This action is unrecoverable and the profile will be deleted.').'\');">'.i18n('Deleted').'</option>
                    </select>

                    <input type="submit" value="'.i18n('Change').'" />
                  </p>
                </form>';
                
            $this->maincontent .= '</td>
            </tr>';

            $i ++;
        }

        $this->maincontent .= '</tbody>
        </table>';

        return $this->maincontent;
    }
}
?>