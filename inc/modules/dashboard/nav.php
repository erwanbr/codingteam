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
 * Project management navigation
 *
 * The side column shared by the pages that manage a project.
 * @param $dbname
 *   The address of the project.
 * @param $prjname
 *   The name of the project.
 * @param $current
 *   The current page: edit, versions, accessrights, features, briefcase,
 *   downloads, i18n, news or screenshots.
 * @return
 *   The HTML of the navigation card.
 */
function pm_side_nav($dbname, $prjname, $current)
{
    $groups = array(
        array(i18n('Project'), array(
            'edit' => array('dashboard/edit/'.$dbname, 'fas fa-home', i18n('Overview')),
            'settings' => array('projects/add/'.$dbname, 'fas fa-cog', i18n('Edit the project')),
            'features' => array('dashboard/features/'.$dbname, 'fas fa-sliders-h', i18n('Features')),
            'accessrights' => array('dashboard/accessrights/'.$dbname, 'fas fa-user-shield', i18n('Access rights')))),
        array(i18n('Releases'), array(
            'versions' => array('dashboard/versions/'.$dbname, 'fas fa-flag', i18n('Versions, milestones')),
            'downloads' => array('dashboard/downloads/'.$dbname, 'fas fa-download', i18n('Downloads')),
            'screenshots' => array('dashboard/screenshots/'.$dbname, 'fas fa-image', i18n('Screenshots')),
            'news' => array('dashboard/news/'.$dbname, 'fas fa-newspaper', i18n('News')))),
        array(i18n('Team'), array(
            'i18n' => array('dashboard/i18n/'.$dbname, 'fas fa-language', i18n('Internationalization')),
            'briefcase' => array('dashboard/briefcase/'.$dbname, 'fas fa-briefcase', i18n('Briefcase')))));

    $html = '<nav class="pm-nav" aria-label="'.i18n('Manage the project').'">'.
            '<a href="project/'.$dbname.'" class="pm-nav-project"><i class="fas fa-external-link-alt"></i><span>'.
            $prjname.'</span><small>'.i18n('See the project').'</small></a>';

    foreach ($groups as $group)
    {
        $html .= '<div class="pm-nav-group"><h2>'.$group[0].'</h2>';
        foreach ($group[1] as $key => $item)
            $html .= '<a href="'.$item[0].'"'.(($key == $current) ? ' class="tk-current" aria-current="page"' : '').
                     '><i class="'.$item[1].' fa-fw"></i><span>'.$item[2].'</span></a>';
        $html .= '</div>';
    }

    $html .= '<div class="pm-nav-group pm-nav-danger"><a href="projects/delete/'.$dbname.'"><i class="far fa-trash-alt fa-fw"></i><span>'.
             i18n('Delete the project').'</span></a></div>';

    return $html.'</nav>';
}


/**
 * Project management crumbs
 *
 * @param $dbname
 *   The address of the project.
 * @param $prjname
 *   The name of the project.
 * @param $label
 *   The name of the current page, or NULL on the overview.
 * @return
 *   The HTML of the crumbs.
 */
function pm_crumbs($dbname, $prjname, $label=NULL)
{
    $html = '<nav class="tk-crumbs"><a href="dashboard">'.i18n('Dashboard').'</a>'.
            '<span class="tk-crumbs-sep">/</span>';

    if ($label)
        $html .= '<a href="dashboard/edit/'.$dbname.'">'.$prjname.'</a>'.
                 '<span class="tk-crumbs-sep">/</span><span>'.$label.'</span>';
    else
        $html .= '<span>'.$prjname.'</span>';

    return $html.'</nav>';
}

/**
 * Icons of the powers of a project administrator
 */
function pm_power_icons()
{
    return array('project' => 'fas fa-cog', 'commit' => 'fas fa-code-branch',
                 'version' => 'fas fa-flag', 'download' => 'fas fa-download',
                 'bug' => 'fas fa-bug', 'translate' => 'fas fa-language',
                 'translate-reset' => 'fas fa-eraser', 'news' => 'fas fa-newspaper',
                 'forum' => 'fas fa-comments', 'screenshot' => 'fas fa-image',
                 'accessright' => 'fas fa-user-shield', 'feature' => 'fas fa-sliders-h',
                 'briefcase' => 'fas fa-briefcase');
}


/**
 * Fields of the powers of a project administrator
 *
 * Keeps the names and identifiers the server and projectadmins.js expect.
 * @param $checked
 *   The current powers (project, bug-full, bug-basic…), or NULL to grant
 *   every power.
 * @return
 *   The HTML of the fields.
 */
function pm_power_fields($checked=NULL)
{
    $on = function ($key) use ($checked) {
        if ($checked === NULL)
            return (mb_substr($key, -6) != '-basic');
        return !empty($checked[$key]);
    };
    $attr = function ($key) use ($on) {
        return ($on($key) ? ' checked="checked"' : '');
    };

    $simple = array(
        'project' => array('adm_chk_project', i18n('Edit/delete the project')),
        'commit' => array('adm_chk_commit', i18n('Code commits')),
        'version' => array('adm_chk_version', i18n('Add/edit/delete a version')),
        'download' => array('adm_chk_download', i18n('Add/edit/delete a download')),
        'translate' => array('adm_chk_translate', i18n('Import/export translation files')),
        'translate-reset' => array('adm_chk_translatereset', i18n('Delete all translated files')),
        'screenshot' => array('adm_chk_screenshot', i18n('Add/delete a screenshot')),
        'accessright' => array('adm_chk_accessright', i18n('Add/edit/delete access rights')),
        'feature' => array('adm_chk_feature', i18n('Enable/disable features')),
        'briefcase' => array('adm_chk_briefcase', i18n('Add/delete a file (briefcase)')));
    $double = array(
        'bug' => array(i18n('Bug reports'), 'adm_chk_bug', i18n('Edit and delete'), i18n('Edit only')),
        'news' => array(i18n('News'), 'adm_chk_news', i18n('Add, edit and delete'), i18n('Add and edit only')),
        'forum' => array(i18n('Forum topics'), 'adm_chk_forum', i18n('Edit, close and delete'), i18n('Edit only')));
    $icons = pm_power_icons();

    $html = '<div class="pm-powers">';
    foreach ($simple as $key => $field)
        $html .= '<label class="pm-power"><i class="'.$icons[$key].' fa-fw"></i><span>'.$field[1].'</span>'.
                 '<input type="checkbox" id="'.$field[0].'" name="'.$key.'"'.$attr($key).' /><i class="pm-switch"></i></label>';
    $html .= '</div><div class="pm-powers pm-powers-double">';
    foreach ($double as $key => $field)
        $html .= '<fieldset class="pm-power pm-power-double"><legend><i class="'.$icons[$key].' fa-fw"></i>'.$field[0].'</legend>'.
                 '<span class="pm-seg">'.
                 '<label><input type="radio" id="'.$field[1].'_f" name="'.$key.'" value="full"'.$attr($key.'-full').' /><span>'.$field[2].'</span></label>'.
                 '<label><input type="radio" id="'.$field[1].'_b" name="'.$key.'" value="basic"'.$attr($key.'-basic').' /><span>'.$field[3].'</span></label>'.
                 '<label><input type="radio" id="'.$field[1].'_n" name="'.$key.'" value="none"'.
                 (($on($key.'-full') || $on($key.'-basic')) ? '' : ' checked="checked"').' /><span>'.i18n('No').'</span></label>'.
                 '</span></fieldset>';

    return $html.'</div>';
}


/**
 * Summary of the powers of a project administrator, as icons
 *
 * @param $powers
 *   The powers (project, bug-full, bug-basic…) as keys, TRUE or FALSE as
 *   values; NULL grants every power.
 * @param $labels
 *   The labels of the powers.
 */
function pm_power_summary($powers, $labels)
{
    $html = '<span class="pm-power-icons">';
    $count = 0;
    foreach (pm_power_icons() as $key => $icon)
    {
        $state = 'off';
        $label = (isset($labels[$key]) ? $labels[$key] : $labels[$key.'-full']);
        if ($powers === NULL || !empty($powers[$key]) || !empty($powers[$key.'-full']))
            $state = 'on';
        elseif (!empty($powers[$key.'-basic']))
        {
            $state = 'part';
            $label = $labels[$key.'-basic'];
        }
        if ($state != 'off')
            $count++;
        $html .= '<i class="'.$icon.' fa-fw pm-pw-'.$state.'" title="'.
                 (($state == 'off') ? i18n('Not granted:').' ' : '').$label.'"></i>';
    }

    return array($html.'</span>', $count, count(pm_power_icons()));
}
?>
