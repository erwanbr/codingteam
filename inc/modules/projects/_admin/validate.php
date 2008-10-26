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
        $this->metatags = array('title'       => i18n('Validation - Projects - Administration'),
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Only admins
        verify_user_level($_SESSION['id'], 'administrator', $this->ct_session, $this->error, $this->ct_db);

        $this->projects = getClass('projects.projects', $this->ct_db);

        if (!empty($this->page[4]) && !empty($this->page[5]) && in_array($this->page[4], array('delete', 'approval')) && is_numeric($this->page[5]))
        {
            $project = $this->projects->load($this->page[5]);
            if (!$project)
                $this->error->displayError(i18n('Project not found.'), 0);

            $userid = $this->projects->getUserid();
            $dbname = $this->projects->getDbname();
            $user = getUser($userid, $this->ct_db);

            if ($this->page[4] == 'approval')
            {
                global $baseurl;
                if (!empty($_SERVER['HTTP_REFERER']) && $baseurl.'admin/projects/validate' != $_SERVER['HTTP_REFERER'])
                    exit('Error.');

                $this->projects->updateField('is_valid', TRUE);

                $this->svnadmin = getClass('project.svnadmin', strtolower($dbname));
                if ($this->svnadmin->createRepository())
                    $this->svnadmin->addUser($user->getNickname(), $user->getApache_password());
            }
            
            global $baseurl;
            Header('Location: '.$baseurl.'admin/projects/validate');
        }
    }

    function treatForms()
    {
        return TRUE;
    }

    function showPage()
    {
        $list = $this->projects->listProjects(array('is_valid' => FALSE), 'id DESC');

        if (!$list)
            $this->maincontent .= '<em>'.i18n('No projects found.').'</em>';
        else
        {
            $this->maincontent .= '<table>
            <thead><tr>
            <th style="width:250px;">'.i18n('Name').'</th>
            <th style="width:150px;">'.i18n('Website').'</th>
            <th style="width:150px;">'.i18n('Initiator').'</th>
            <th style="width:150px;">'.i18n('Date').'</th>
            </tr></thead>
            <tbody>';
            
            $i = 0;
            while ($i < count($list))
            {
                $name = htmlspecialchars($list[$i]['name']);
                $dbname = htmlspecialchars($list[$i]['dbname']);
                $website = htmlspecialchars($list[$i]['website']);
                $user = getUser($list[$i]['userid'], $this->ct_db);
                $nick = $user->getNickname();
                
                $this->maincontent .= '<tr>
                <td style="background: #f0f0f0;">'.$name.' ('.$dbname.')</td>
                <td style="background: #f0f0f0;"><a href="'.$website.'">'.i18n('Go to the website').'</a></td>
                <td style="background: #f0f0f0;"><a href="users/show/'.$nick.'">'.$nick.'</a></td>
                <td style="background: #f0f0f0;" class="center">'.i18nDate($list[$i]['date'], $this->lang).'</td>
                </tr>
                <tr>
                <td style="border-bottom:4px #8e8e8e solid;text-align: right"" colspan="4">
                    <a href="projects/delete/'.$list[$i]['dbname'].'">'.i18n('Delete').'</a> -
                    <a href="projects/add/'.$list[$i]['dbname'].'">'.i18n('View and edit').'</a> -
                    <a href="admin/projects/validate/approval/'.$list[$i]['id'].'"><strong>'.i18n('Validate').'</strong></a>
                </td>
                </tr>';
                $i ++;
            }

            $this->maincontent .= '</tbody>
            </table>';
        }

        return $this->maincontent;
    }
}
?>