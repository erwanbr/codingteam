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

class View {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $config,
           $nickname;

    private $ct_session, $ct_db, $page, $error, $langlist, $lang;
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

        // Security
        $this->nickname = $this->ct_db->cleanentry($this->page[3], TRUE);

        // Meta tags
        $this->metatags = array('title' => htmlspecialchars($this->nickname));
    }

    function showAPI()
    {
        $classadm = getClass('project.admins', $this->ct_db);
        $classprj = getClass('projects.projects', $this->ct_db);
        $user_obj = getUser($this->nickname, $this->ct_db, 'nickname');

        // Create the OpenForge document
        Header("Content-Type: application/xml; charset=utf-8");
        $xml = new DOMDocument('1.0', 'utf-8');
        $openforge = $xml->createElement('openforge');
        $xml->appendChild($openforge);

        // Append the forge info
        $version = file_get_contents(CT_BASEDIR.'/VERSION');
        $forge = $openforge->appendChild($xml->createElement('forge'));
        $forge->appendChild($xml->createElement('name', 'CodingTeam'));
        $forge->appendChild($xml->createElement('url', CT_BASEURL));
        $forge->appendChild($xml->createElement('version', $version));
        $forge->appendChild($xml->createElement('apiversion', '0.1'));

        // Append the results sended by the module
        $user = $xml->createElement('user');

        $user->appendChild($xml->createElement('nickname',
                                               $user_obj->getNickname()));
        $user->appendChild($xml->createElement('firstname',
                                               $user_obj->getName()));
        $user->appendChild($xml->createElement('lastname',
                                               $user_obj->getSurname()));

        $user->appendChild($xml->createElement('date',
                                               convertDate($user_obj->getDate(),
                                               'datetime', 'rfc')));

        $projects = $xml->createElement('projects');
        foreach (array('projects', 'projects_admins') as $type)
        {
            $projects_ = $classadm->getAdmins($user_obj->getId(), 'user', $type);

            foreach ($projects_ as $prj)
                if (isset($prj['dbname']) &&
                          $prj['is_valid'] &&
                         !$prj['is_private'])
                    $projects->appendChild($xml->createElement('project',
                                                               $prj['dbname']));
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

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'show.tpl';

        require_once(CT_BASEDIR.'/inc/data/categories.php');
        $user = getUser($this->nickname, $this->ct_db, 'nickname');
        if ($user)
        {
            $construct['nick'] = htmlspecialchars($user->getNickname());
            $construct['level'] = $user->getLevel();
            $construct['infos'] = show_user_infos($user->getId(),
                                                  $this->ct_db, $this->lang,
                                                  'increase');

            $classadm = getClass('project.admins', $this->ct_db);
            $classprj = getClass('projects.projects', $this->ct_db);

            $this->config = getClass('config', $this->ct_db);
            $overall = $this->config->get('projects', 'overall-popularity');

            $working = array('projectleader'   => i18n('Project leader'),
                             'graphicdesigner' => i18n('Graphic designer'),
                             'developer'       => i18n('Developer'),
                             'translater'      => i18n('Translater'),
                             'packager'        => i18n('Packager'),
                             'contributer'     => i18n('Contributer'));

            $construct['projects'] = array();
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
                        $prj = array();

                        $role = $classadm->getRole($id, $user->getId());
                        if (!$role)
                            $role = 'projectleader';

                        if ($classprj->getPrivacy())
                            if ($_SESSION['id'] == $user->getId())
                                $can_see_private = TRUE;
                            else
                                $can_see_private = FALSE;
                        else
                            // This project is not private
                            $can_see_private = TRUE;

                        if ($classprj->getValidity() && $can_see_private)
                        {
                            $prj['role'] = $working[$role];
                            $prj['name'] = htmlspecialchars($classprj->getName());
                            $prj['dbname'] = htmlspecialchars($classprj->getDbname());
                            $logo = htmlspecialchars($classprj->getLogo());
                            $prj['text'] = htmlspecialchars($classprj->getOneline());
                            $prj['website'] = htmlspecialchars($classprj->getWebsite());
                            $prj['downloads'] = $classprj->getDownloads();
                            $category = $classprj->getCategory();

                            $date = explode(' ', $classprj->getDate());
                            $prj['date'] = i18nDate($date[0], $this->lang);

                            $pop = $classprj->getPopularity();
                            $prj['popularity'] = (($overall > 0) ?
                              number_format(($pop / $overall * 100), 2) : 0 );

                            $file = 'public/upload/projects/'.$prj['dbname'].
                                    '/'.$logo;

                            if ($logo == '!none!')
                                $prj['logourl'] = 'public/images/icons'.
                                '/project-logo_128.png';
                            elseif (file_exists(CT_BASEDIR.'/'.$file))
                                $prj['logourl'] = 'project/'.$prj['dbname'].
                                                  '/upload/'.$logo;
                            else
                                $prj['logourl'] = $logo;

                            $prj['category'] = '';
                            $catarray = explode('-', $category);
                            for ($j=0; $j<count($catarray); $j++)
                            {
                                if ($j == 0)
                                    $cat = $catarray[$j];
                                else
                                    $cat = $catarray[0].'-'.$catarray[$j];

                                $prj['category'] .= '<a href="projects/'.
                                'browse/category/'.$cat.'">'.$categories[$cat].
                                '</a>';

                                if (count($catarray) > 1 && $j == 0)
                                    $prj['category'] .= ' » ';
                            }

                            array_push($construct['projects'], $prj);
                        }
                        $classprj->unload();
                    }
            }

            function cmp($a, $b)
            {
                if (strtoupper($a['name']) == strtoupper($b['name'])) {
                    return 0;
                }
                return (strtoupper($a['name']) < strtoupper($b['name'])) ? -1 : 1;
            }
            usort($construct['projects'], 'cmp');
        }
        else
            $this->error->displayError(i18n('User not found.'), 0, '404 Not Found');

        return $construct;
    }
}
?>