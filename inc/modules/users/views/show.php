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

        // Security
        $this->nickname = $this->ct_db->cleanentry($this->page[3], TRUE);
        if (!ereg("^[0-9A-Za-z_-]+$", $this->nickname))
            exit('Error.');

        // Meta tags
        $this->metatags = array('title'       => htmlspecialchars($this->nickname),
                                'feed'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function showAPI()
    {
        $classadm = getClass('project.admins', $this->ct_db);
        $classprj = getClass('projects.projects', $this->ct_db);
        $user_obj = getUser($this->nickname, $this->ct_db, 'nickname');

        global $basedir;
        global $baseurl;

        // Create the OpenForge document
        Header("Content-Type: application/xml; charset=utf-8");
        $xml = new DOMDocument('1.0', 'utf-8');
        $openforge = $xml->createElement('openforge');
        $xml->appendChild($openforge);

        // Append the forge info
        $forge = $openforge->appendChild($xml->createElement('forge'));
        $forge->appendChild($xml->createElement('name', 'CodingTeam'));
        $forge->appendChild($xml->createElement('url', $baseurl));
        $forge->appendChild($xml->createElement('version', file_get_contents($basedir.'/VERSION')));
        $forge->appendChild($xml->createElement('apiversion', '0.1'));

        // Append the results sended by the module
        $user = $xml->createElement('user');

        $user->appendChild($xml->createElement('nickname', $user_obj->getNickname()));
        $user->appendChild($xml->createElement('firstname', $user_obj->getName()));
        $user->appendChild($xml->createElement('lastname', $user_obj->getSurname()));

        $user->appendChild($xml->createElement('date', convertDate($user_obj->getDate(), 'datetime', 'rfc')));

        $projects = $xml->createElement('projects');
        foreach (array('projects', 'projects_admins') as $type)
        {
            $projects_ = $classadm->getAdmins($user_obj->getId(), 'user', $type);
            foreach ($projects_ as $prj)
                $projects->appendChild($xml->createElement('project', $prj['dbname'])); 
        }
        $user->appendChild($projects);

        $openforge->appendChild($user);

        // Show the result
        $xml->formatOutput = TRUE;
        echo $xml->saveXML();
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function showPage()
    {
        global $basedir;
        require_once($basedir.'/inc/data/categories.php');
        $user = getUser($this->nickname, $this->ct_db, 'nickname');
        if ($user)
        {
            $nick = htmlspecialchars($user->getNickname());

            $this->maincontent .= '<h1 style="margin-bottom: 10px;">'.$nick.'</h1>';

            if ($user->getLevel() == 'deleted')
                $this->maincontent .= i18n('This user has been deleted.'); 
            else
            {
                $this->maincontent .= '<div style="width: 40%;float: left;padding-bottom: 20px;padding-right: 30px;">'.show_user_infos('', $user->getId(), $this->ct_db, $this->lang, TRUE, TRUE).'</div>
                <ul>
                  <li><a href="search/?keyword='.$nick.'&amp;as=author&amp;in=projects-bugs">'.i18n('Show bugs reports from this user').'</a></li>
                  <li><a href="search/?keyword='.$nick.'&amp;as=author&amp;in=projects-doc">'.i18n('Show documentation from this user').'</a></li>
                  <li><a href="search/?keyword='.$nick.'&amp;as=author&amp;in=projects-forum">'.i18n('Show messages from this user').'</a></li>
                  <li><a href="search/?keyword='.$nick.'&amp;as=author&amp;in=projects-news">'.i18n('Show news from this user').'</a></li>
                  <li><a href="search/?keyword='.$nick.'&amp;as=author&amp;in=notepad">'.i18n('Show notepad entries from this user').'</a></li>
                </ul>
                <h2 style="clear: left;">'.i18n('Projects').'</h2>
                <table style="width: 100%;">
                <thead><tr>
                  <th colspan="2">'.i18n('Project name').'</th>
                  <th style="width: 15%;" class="center">'.i18n('Registered').'</th>
                  <th style="width: 10%;" class="center">'.i18n('Popularity').'</th>
                  <th style="width: 15%;" class="center">'.i18n('Downloads').'</th>
                </tr></thead>
                <tbody>';

                $classadm = getClass('project.admins', $this->ct_db);
                $classprj = getClass('projects.projects', $this->ct_db);

                $this->config = getClass('config', $this->ct_db);
                $overall = $this->config->get('projects', 'overall-popularity');

                foreach (array('projects', 'projects_admins') as $type)
                {
                    $projects = $classadm->getAdmins($user->getId(), 'user', $type);

                    if (count($projects) > 0)
                        foreach ($projects as $project)
                        {
                            if (isset($project['projectid']))
                                $id = $project['projectid'];
                            else
                                $id = $project['id'];

                            $classprj->load($id);

                            if ($classprj->getValidity())
                            {
                                $name = htmlspecialchars($classprj->getName());
                                $dbname = htmlspecialchars($classprj->getDbname());
                                $logo = htmlspecialchars($classprj->getLogo());
                                $text = htmlspecialchars($classprj->getOneline());
                                $website = htmlspecialchars($classprj->getWebsite());
                                $date = explode(' ', $classprj->getDate());
                                $popularity = $classprj->getPopularity();
                                $downloads = $classprj->getDownloads();
                                $category = $classprj->getCategory();

                                $file = 'public/upload/projects/'.$dbname.'/'.$logo;
        
                                if ($logo == '!none!')
                                    $logourl = 'public/images/icons/mimetypes/application-x-executable_big.png';
                                elseif (file_exists($basedir.'/'.$file))
                                    $logourl = 'project/'.$dbname.'/upload/'.$logo;
                                else
                                    $logourl = $logo;

                                $this->maincontent .= '<tr>
                                <td class="center" rowspan="2" style="width: 45px;"><img src="'.$logourl.'" alt="'.$dbname.'" style="width: 42px;height: 42px;" /></td>

                                <td style="background: #f0f0f0;"><a href="project/'.$dbname.'"><strong>'.$name.'</strong></a></td>
                                <td style="background: #f0f0f0;" class="center">'.i18nDate($date[0], $this->lang).'</td>
                                <td style="background: #f0f0f0;" class="center"><strong>'.(($overall > 0) ? number_format(($popularity / $overall * 100), 2) : 0 ).'%</strong></td>
                                <td style="background: #f0f0f0;" class="center"><strong>'.$downloads.'</strong></td>
                                </tr>
                                <tr>
                                <td colspan="3">
                                 '.$text.'&nbsp;
                                </td>
                                <td class="center"><a href="project/'.$dbname.'/download"><strong>'.i18n('Download').'</strong></a></td>';
                                $this->maincontent .= '</tr>
                                <tr>
                                <td colspan="4">
                                <ul><li>'.i18n('Filed in: ');
                                $catarray = explode('-', $category);
                                for ($j=0; $j<count($catarray); $j++)
                                {
                                    if ($j == 0)
                                        $cat = $catarray[$j];
                                    else
                                        $cat = $catarray[0].'-'.$catarray[$j];

                                    $this->maincontent .= '<a href="projects/browse/category/'.$cat.'">'.$categories[$cat].'</a>';
                                    if ($category == $catarray[0].'-'.$catarray[$j + 1])
                                        $this->maincontent .= ' » ';
                                }
                                $this->maincontent .= '</li></ul></td>';

                                if (!empty($website))
                                    $this->maincontent .= '<td class="center"><a href="'.$website.'"><strong>'.i18n('Website').'</strong></a></td>';
                                else
                                    $this->maincontent .= '<td>&nbsp;</td>';

                                $this->maincontent .= '</tr>
                                <tr><td style="height: 15px;">&nbsp;</td></tr>';
                            }

                            $classprj->unload();
                        }
                }

                $this->maincontent .= '
                </tbody>
                </table>';
            }
        }
        else
            $this->error->displayError(i18n('User not found.'), 0);

        return $this->maincontent;
    }
}
?>