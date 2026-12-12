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
 * Administration navigation
 *
 * The sections of the administration, grouped: the tools of the admin
 * module, the pages that the other modules add with their _admin/menu.php
 * and the data files.
 * @param $page
 *   The page tags.
 * @param $db
 *   The instance of the database class.
 * @return
 *   An array of groups: array('title' => …, 'items' => array(array('url',
 *   'label', 'icon', 'current', 'count'), …)).
 */
function admin_nav_groups($page, $db)
{
    $module = (isset($page[2]) ? $page[2] : 'admin');
    $view = (isset($page[3]) ? $page[3] : NULL);
    $opt = (isset($page[4]) ? $page[4] : NULL);

    $item = function ($url, $label, $icon, $current, $count=0) {
        return array('url' => $url, 'label' => $label, 'icon' => $icon,
                     'current' => $current, 'count' => $count);
    };

    $groups = array();
    $groups[] = array('title' => i18n('Forge'), 'items' => array(
        $item('admin', i18n('Overview'), 'fas fa-tachometer-alt', ($module == 'admin' && is_null($view))),
        $item('admin/admin/keys', i18n('Configuration'), 'fas fa-sliders-h', ($module == 'admin' && $view == 'keys')),
        $item('admin/admin/modules', i18n('Modules'), 'fas fa-puzzle-piece', ($module == 'admin' && $view == 'modules')),
        $item('admin/admin/filemanager', i18n('File manager'), 'far fa-folder-open', ($module == 'admin' && $view == 'filemanager'))));

    // Pages of the other modules, read from their menu
    $icons = array('admin/index/default' => 'fas fa-home',
                   'admin/index/about' => 'fas fa-info-circle',
                   'admin/projects/validate' => 'fas fa-check-double',
                   'admin/users/manage' => 'fas fa-users-cog',
                   'admin/users/tou' => 'fas fa-file-contract');
    $labels = array('admin/index/default' => i18n('Home page'),
                    'admin/index/about' => i18n('About page'),
                    'admin/projects/validate' => i18n('Projects to validate'),
                    'admin/users/manage' => i18n('Members'),
                    'admin/users/tou' => i18n('Terms of use'));

    $content = array();
    $dir = CT_BASEDIR.'/inc/modules/';
    $menus = glob($dir.'*/_admin/menu.php');
    sort($menus);
    foreach ($menus as $file)
    {
        $name = basename(dirname(dirname($file)));
        $class = ucfirst($name.'AdminMenu');
        require_once($file);
        if (!class_exists($class))
            continue;

        $menu = new $class($db, NULL, array($module, $view, $opt));
        preg_match_all('#<option value="(admin/[^"]+)"[^>]*>([^<]+)</option>#',
                       $menu->showMenu(), $options, PREG_SET_ORDER);
        foreach ($options as $option)
        {
            $url = $option[1];
            $parts = explode('/', $url);
            $count = 0;
            if ($url == 'admin/projects/validate')
            {
                $req = $db->select('projects', array('is_valid' => 0), 'COUNT(*)');
                $count = (int)$req[0]['COUNT(*)'];
            }

            $content[] = $item($url,
                               (isset($labels[$url]) ? $labels[$url] : trim($option[2])),
                               (isset($icons[$url]) ? $icons[$url] : 'fas fa-cog'),
                               ($module == $parts[1] && isset($parts[2]) && $view == $parts[2]),
                               $count);
        }
    }
    // The members first, then the projects, then the texts
    $order = array('admin/users/manage', 'admin/projects/validate',
                   'admin/index/default', 'admin/index/about', 'admin/users/tou');
    usort($content, function ($a, $b) use ($order) {
        $ia = array_search($a['url'], $order);
        $ib = array_search($b['url'], $order);
        return (($ia === FALSE) ? 99 : $ia) <=> (($ib === FALSE) ? 99 : $ib);
    });

    if ($content)
        $groups[] = array('title' => i18n('Content and members'), 'items' => $content);

    $data = array();
    foreach (array('categories' => array(i18n('Categories'), 'fas fa-tags'),
                   'i18n' => array(i18n('Translations'), 'fas fa-language'),
                   'languages' => array(i18n('Languages'), 'fas fa-code'),
                   'licenses' => array(i18n('Licenses'), 'fas fa-balance-scale')) as $key => $value)
        $data[] = $item('admin/admin/data/'.$key, $value[0], $value[1],
                        ($module == 'admin' && $view == 'data' && $opt == $key));
    $groups[] = array('title' => i18n('Data'), 'items' => $data);

    return $groups;
}


/**
 * Administration side column
 *
 * @param $page
 *   The page tags.
 * @param $db
 *   The instance of the database class.
 * @return
 *   The HTML of the navigation card.
 */
function admin_side_nav($page, $db)
{
    $html = '<nav class="adm-nav" aria-label="'.i18n('Administration').'">';
    foreach (admin_nav_groups($page, $db) as $group)
    {
        $html .= '<div class="adm-nav-group"><h2>'.$group['title'].'</h2>';
        foreach ($group['items'] as $item)
            $html .= '<a href="'.$item['url'].'"'.
                     (($item['current']) ? ' class="tk-current" aria-current="page"' : '').
                     '><i class="'.$item['icon'].' fa-fw"></i><span>'.$item['label'].'</span>'.
                     (($item['count'] > 0) ? '<em>'.$item['count'].'</em>' : '').'</a>';
        $html .= '</div>';
    }

    return $html.'</nav>';
}


/**
 * Administration crumbs
 *
 * @param $label
 *   The name of the current page, or NULL on the overview.
 * @param $parent
 *   Optional array(url, label) between the administration and the page.
 * @return
 *   The HTML of the crumbs.
 */
function admin_crumbs($label=NULL, $parent=NULL)
{
    $html = '<nav class="tk-crumbs"><a href="admin"><i class="fas fa-shield-alt"></i> '.
            i18n('Administration').'</a>';
    if ($parent)
        $html .= '<span class="tk-crumbs-sep">/</span><a href="'.$parent[0].'">'.$parent[1].'</a>';
    if ($label)
        $html .= '<span class="tk-crumbs-sep">/</span><span>'.$label.'</span>';

    return $html.'</nav>';
}
?>
