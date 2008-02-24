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
    public $is_cachable, $metatags, $maincontent;
    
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
        
        // Cache activation
        $this->is_cachable = FALSE;

        // Meta tags
        $this->metatags = array('title'       => _('Keys editor - Admin - Administration'),
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator', $this->ct_session, $this->error, $this->ct_db);

        $this->config = getClass('config', $this->ct_db);
    }

    function treatForms()
    {
        if (count($_POST) >= 8)
        {
            foreach ($_POST as $key => $value)
                if (!is_scalar($value))
                    exit('Error.');

            foreach ($_POST as $key_ => $value)
            {
                $key = explode('_', $key_);

                $group = $key[1];
                $field = $key[2];
                $value = $this->ct_db->cleanentry($value, TRUE);
            
                $listkeys = $this->config->update($group, $field, $value);
            }
        }
    }

    function showPage()
    {
        $listkeys = $this->config->listkeys();
        $this->maincontent .= '<h1>'._('Keys editor').'</h1>
        <form action="'.getURLByTags($this->page).'" method="post">';
        
        for ($i=0; $i<count($listkeys); $i++)
        {
            $this->maincontent .= '<h2>'.$listkeys[$i]['group'].'</h2>
            <table style="margin-bottom: 20px;">
            <thead><tr>
            <th style="width:150px;" class="current-th">'._('Key name').'</th>
            <th style="width:250px;">'._('Key value').'</th>
            <th style="width:300px;">'._('Key description (english only)').'</th>
            </tr></thead>
            <tbody>';

            for ($j=0; $j<count($listkeys[$i]['keys']); $j++)
            {
                $inputname = $listkeys[$i]['group'].'_'.$listkeys[$i]['keys'][$j]['field'];
                $this->maincontent .= '<tr>
                <td class="current-td">'.$listkeys[$i]['keys'][$j]['field'].'</td>
                <td>&nbsp;<input type="text" name="key_'.$inputname.'" value="'.htmlspecialchars($listkeys[$i]['keys'][$j]['value']).'" style="margin: 0px;width: 245px;" /></td>
                <td><em>'.$listkeys[$i]['keys'][$j]['text'].'</em></td>
                </tr>';
            }

            $this->maincontent .= '</tbody>
            </table>';
        }

        $this->maincontent .= '<p><input type="submit" class="submit" style="float: right;" value="'._('Change configuration settings').'" /></p>
        </form>';

        return $this->maincontent;
    }
}
?>