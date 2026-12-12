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

// Shared display helpers for the translation pages.

if (!function_exists('tr_text'))
{
    /**
     * A stored (escaped) PO string as HTML: line breaks, tabulations and
     * spaces at the ends are shown, and the placeholders are marked.
     */
    function tr_text($escaped)
    {
        $text = htmlspecialchars(Gettext::unescape($escaped), ENT_QUOTES);

        // Placeholders: %s, %1$d, %(name)s, {name}, {0}
        $text = preg_replace('/(%(?:\(\w+\))?(?:\d+\$)?[-+ 0#]*\d*(?:\.\d+)?[hlLqjzt]*[diouxXeEfFgGcspn%]|\{\w*\})/u',
                             '<span class="tr-ph">$1</span>', $text);

        // Spaces at the start and the end of the text or of a line
        $text = preg_replace_callback('/^( +)|( +)$/m', function ($m) {
            return str_repeat('<span class="tr-sp">·</span>', strlen($m[0]));
        }, $text);

        $text = str_replace("\t", '<span class="tr-ws">→</span>', $text);
        $text = str_replace("\n", '<span class="tr-ws">↵</span><br />', $text);

        return $text;
    }


    /**
     * The plain text of a stored string, for a text field
     */
    function tr_plain($escaped)
    {
        return htmlspecialchars(Gettext::unescape($escaped), ENT_QUOTES);
    }


    /**
     * A translation progress bar
     */
    function tr_progress($translated, $total)
    {
        $percent = ($total > 0) ? round($translated * 100 / $total, 1) : 0;

        return '<div class="tk-bar tr-bar" role="img" aria-label="'.
               i18n('%(done)d of %(total)d strings translated', array('done' => $translated, 'total' => $total)).'">'.
               (($percent > 0) ? '<span class="tk-bar-done" style="width: '.$percent.'%;"></span>' : '').
               '</div>';
    }


    /**
     * The label of a plural form
     */
    function tr_form_label($form, $nforms, $examples)
    {
        if ($nforms == 1)
            return i18n('Translation');

        return i18n('Form %(n)d', array('n' => $form + 1)).
               (isset($examples[$form]) ? ' <span class="tr-examples">n = '.$examples[$form].'</span>' : '');
    }


    /**
     * The badge of a proposal's kind
     */
    function tr_kind($type)
    {
        $kinds = array('translation'   => array(i18n('Translation'), 'fas fa-language'),
                       'correction'    => array(i18n('Correction'), 'fas fa-spell-check'),
                       'reformulation' => array(i18n('Reformulation'), 'fas fa-pen'));
        if (!isset($kinds[$type]))
            $type = 'translation';

        return '<span class="tr-kind tr-kind-'.$type.'"><i class="'.$kinds[$type][1].'"></i>'.$kinds[$type][0].'</span>';
    }
}
?>
