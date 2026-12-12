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


/**
 * The data of a text page: About or Terms of use
 *
 * @param $page
 *   The name of the text: about or tou.
 * @return
 *   The variables of the simple.tpl template.
 */
function staticPageConstruct($page, $ct_db, $ct_session, $lang)
{
    $construct = array('__tpl__' => 'simple.tpl', 'kind' => $page);
    $config = getClass('config', $ct_db);
    $construct['forge_title'] = htmlspecialchars($config->get('global', 'title'));

    $text = getStaticPage($ct_db, $page);
    if ($text && trim(strip_tags($text['text'])) !== '')
    {
        $construct['static'] = array('title' => $text['title'],
                                     'content' => $text['text']);
        $construct['updated'] = i18nDate(mb_substr($text['date'], 0, 10), $lang);
        $construct['author'] = htmlspecialchars($text['author']);
        $construct['author_link'] = (getUser($text['author'], $ct_db, 'nickname') ? 'users/show/'.$construct['author'] : FALSE);
    }
    else
        $construct['static'] = FALSE;

    // The administrators can write the page from here
    $construct['edit_link'] = FALSE;
    if ($ct_session->isLogged() && is_level($_SESSION['id'], 'administrator', $ct_db))
        $construct['edit_link'] = (($page == 'about') ? 'admin/index/about' : 'admin/users/tou');

    // The forge in a few figures and its administrators, on the About page
    if ($page == 'about')
    {
        $projects = getClass('projects.projects', $ct_db);
        $users = getClass('users.user', $ct_db);
        $commits = getClass('projects.commits', $ct_db);
        $construct['figures'] = array(
            array('icon' => 'fa-folder-open', 'value' => i18nNumber((int)$projects->countProjects(), $lang), 'label' => i18n('Projects')),
            array('icon' => 'fa-users', 'value' => i18nNumber((int)$users->getUsersNumber(), $lang), 'label' => i18n('Members')),
            array('icon' => 'fa-code-branch', 'value' => i18nNumber((int)$commits->count(), $lang), 'label' => i18n('Commits')));

        $construct['admins'] = array();
        foreach ($ct_db->select('users', array('level' => 'administrator'), 'id, nickname, name, surname', 'ORDER BY nickname') as $row)
        {
            $user = getUser((int)$row['id'], $ct_db);
            array_push($construct['admins'], array(
                'nick' => htmlspecialchars($row['nickname']),
                'name' => trim(htmlspecialchars($row['name']).' '.htmlspecialchars($row['surname'])),
                'avatar' => user_avatar_url($user, $ct_db)));
        }

        $construct['version'] = htmlspecialchars(trim((string)@file_get_contents(CT_BASEDIR.'/VERSION')));
    }

    return $construct;
}
?>
