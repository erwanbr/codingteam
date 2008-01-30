<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 CodingTeam (See AUTHORS and THANKS for details)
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
        $this->metatags = array('title'       => _('Validation - Projects - Administration'),
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );

        // Only admins
        if ($session->isLogged())
        {
            $user = getUser($_SESSION['id'], $db);
            $level = $user->getLevel();

            if ($level == 'administrator')
                $this->authorized = $level;
            else
                $error->displayError('401 Unauthorized.', 0);
        }
        else
            $error->displayError('401 Unauthorized.', 0);


        $this->projects = getClass('projects.projects', $this->ct_db, FALSE);

        if (!empty($this->page[4]) && !empty($this->page[5]) && in_array($this->page[4], array('delete', 'approval')) && is_numeric($this->page[5]))
        {
            $project = $this->projects->load($this->page[5]);
            if (!$project)
                $this->error->displayError('Project not found.', 0);

            $userid = $this->projects->getUserid();
            $dbname = $this->projects->getDbname();
            $user = getUser($userid, $this->ct_db);

            if ($this->page[4] == 'delete')
            {
                $this->projects->deleteProject();
            }
            elseif ($this->page[4] == 'approval')
            {
                $this->projects->updateField('is_valid', TRUE);

                $this->svnadmin = getClass('project.svnadmin', strtolower($dbname), FALSE);
                if ($this->svnadmin->createRepository())
                    $this->svnadmin->addUser($user->getNickname(), $user->getPassword());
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
        $list = $this->projects->listProjects(array('is_valid' => FALSE), '5');

        if (!$list)
            $this->maincontent .= '<em>'._('No projects found.').'</em>';
        else
        {
            $this->maincontent .= '<table>
            <thead><tr>
            <th style="width:250px;">'._('Name').'</th>
            <th style="width:150px;">'._('Website').'</th>
            <th style="width:150px;">'._('Initiator').'</th>
            <th style="width:150px;">'._('Date').'</th>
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
                $textview = getClass('textview', $this->ct_db);
                $text = $textview->prepare(map_str($list[$i]['text'], 250));
                
                $this->maincontent .= '<tr>
                <td style="background: #f0f0f0;">'.$name.' ('.$dbname.')</td>
                <td style="background: #f0f0f0;"><a href="'.$website.'">'._('Go to the website').'</a></td>
                <td style="background: #f0f0f0;">'.$nick.'</td>
                <td style="background: #f0f0f0;">'.$list[$i]['date'].'</td>
                </tr>
                <tr>
                <td style="border-bottom:4px #8e8e8e solid;" colspan="4">'.$text.'
                <div style="text-align: right">
                    <a href="admin/projects/validate/delete/'.$list[$i]['id'].'">'._('Delete').'</a> -
                    <a href="admin/projects/validate/approval/'.$list[$i]['id'].'"><strong>'._('Validate').'</strong></a>
                </div></td>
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