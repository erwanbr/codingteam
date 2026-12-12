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

// What the tickets pages (roadmap, board, tickets) show of a ticket: its
// status, priority, type and tags, the same way everywhere.

if (!function_exists('tk_status'))
{
    /**
     * Is a status closed?
     */
    function tk_is_closed($status)
    {
        return in_array($status, array('resolved', 'rejected'));
    }


    /**
     * The column of a status on the board: todo, workinprogress or done.
     */
    function tk_column($status)
    {
        if (in_array($status, array('unconfirmed', 'confirmed')))
            return 'todo';
        elseif (tk_is_closed($status))
            return 'done';

        return 'workinprogress';
    }


    /**
     * The label and icon of a status.
     */
    function tk_status_info($status)
    {
        $info = array('unconfirmed'      => array(i18n('Unconfirmed'), 'far fa-circle'),
                      'confirmed'        => array(i18n('Confirmed'), 'far fa-dot-circle'),
                      'working'          => array(i18n('Working'), 'fas fa-play-circle'),
                      'needinformations' => array(i18n('Need informations'), 'fas fa-question-circle'),
                      'needcontributors' => array(i18n('Need contributors'), 'fas fa-hands-helping'),
                      'needtests'        => array(i18n('Need tests'), 'fas fa-flask'),
                      'resolved'         => array(i18n('Resolved'), 'fas fa-check-circle'),
                      'rejected'         => array(i18n('Rejected'), 'fas fa-times-circle'));

        return $info[$status] ?? array(htmlspecialchars($status), 'far fa-circle');
    }


    /**
     * The status icon alone, coloured.
     */
    function tk_status_icon($status)
    {
        list($label, $icon) = tk_status_info($status);
        return '<i class="'.$icon.' tk-icon tk-st-'.$status.'" title="'.$label.'"></i>';
    }


    /**
     * A status badge.
     */
    function tk_status($status, $big=FALSE)
    {
        list($label, $icon) = tk_status_info($status);
        return '<span class="tk-status tk-st-'.$status.(($big) ? ' tk-status-big' : '').'">'.
               '<i class="'.$icon.'"></i>'.$label.'</span>';
    }


    /**
     * A priority label.
     */
    function tk_priority($priority, $hide_normal=FALSE)
    {
        if ($hide_normal && $priority == 'normal')
            return '';

        $labels = array('blocker'  => i18n('Blocker'),
                        'critical' => i18n('Critical'),
                        'major'    => i18n('Major'),
                        'normal'   => i18n('Normal'),
                        'minor'    => i18n('Minor'),
                        'trivial'  => i18n('Trivial'));

        if (!isset($labels[$priority]))
            return '';

        return '<span class="tk-prio tk-pr-'.$priority.'" title="'.i18n('Priority').'">'.
               (in_array($priority, array('blocker', 'critical')) ? '<i class="fas fa-exclamation-triangle"></i>' : '<i class="tk-dot"></i>').
               $labels[$priority].'</span>';
    }


    /**
     * A type label: the icon, and the name when $label.
     */
    function tk_type($type, $label=TRUE)
    {
        if ($type == 'featurerequest')
            $info = array(i18n('Feature request'), 'far fa-lightbulb');
        else
            $info = array(i18n('Bug report'), 'fas fa-bug');

        return '<span class="tk-type tk-ty-'.$type.'" title="'.$info[0].'"><i class="'.$info[1].'"></i>'.
               (($label) ? $info[0] : '').'</span>';
    }


    /**
     * Tags, as chips linking to the tickets that have them.
     */
    function tk_tags($tags, $dbname)
    {
        if (!is_array($tags))
            $tags = explode(',', (string)$tags);

        $out = '';
        foreach ($tags as $tag)
        {
            $tag = trim($tag);
            if ($tag === '')
                continue;

            $out .= '<a class="tk-tag" href="project/'.$dbname.'/bugs/?nbbugs=30&amp;tag='.rawurlencode(html_entity_decode($tag)).'">'.
                    htmlspecialchars(html_entity_decode($tag)).'</a>';
        }

        return $out;
    }


    /**
     * A milestone (or version) chip.
     */
    function tk_milestone($version, $dbname, $field='milestone')
    {
        if ($version === '' || $version === NULL)
            return '';

        $icon = ($field == 'milestone') ? 'fas fa-flag' : 'fas fa-code-branch';
        $title = ($field == 'milestone') ? i18n('Milestone') : i18n('Version');

        return '<a class="tk-mile" title="'.$title.'" href="project/'.$dbname.'/bugs/?nbbugs=30&amp;with'.$field.'=1&amp;'.$field.'='.rawurlencode(html_entity_decode($version)).'">'.
               '<i class="'.$icon.'"></i>'.$version.'</a>';
    }


    /**
     * The status of a version.
     */
    function tk_version_status($status)
    {
        $labels = array('planned'     => i18n('Planned'),
                        'development' => i18n('Development'),
                        'testing'     => i18n('Testing'),
                        'alpha'       => i18n('Alpha'),
                        'beta'        => i18n('Beta'),
                        'stable'      => i18n('Stable'),
                        'abandonned'  => i18n('Abandonned'));

        return '<span class="tk-vstatus tk-vs-'.$status.'">'.($labels[$status] ?? '').'</span>';
    }


    /**
     * A progress bar of done, in progress and to do tickets.
     */
    function tk_progress($done, $progress, $todo)
    {
        $total = $done + $progress + $todo;
        if ($total == 0)
            return '<div class="tk-bar tk-bar-empty"></div>';

        $out = '<div class="tk-bar" role="img" aria-label="'.
               i18n('%(done)d done, %(progress)d in progress, %(todo)d to do',
                    array('done' => $done, 'progress' => $progress, 'todo' => $todo)).'">';
        foreach (array('done' => $done, 'progress' => $progress, 'todo' => $todo) as $key => $value)
            if ($value > 0)
                $out .= '<span class="tk-bar-'.$key.'" style="width: '.round($value * 100 / $total, 2).'%;"></span>';

        return $out.'</div>';
    }
}
?>
