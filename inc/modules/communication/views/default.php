<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2011 Erwan Briand <erwan@codingteam.net>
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

        // Meta tags
        $this->metatags = array('title'      => i18n('Communication'),
                                'javascript' => 'public/notepad.js');

        // Objects
        $this->project_forum = getClass('project.forum', $this->ct_db);
        $this->jabber = getClass('communication.jabber', $this->ct_db);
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
        $construct['__tpl__'] = 'default.tpl';

        // Forum topics
        $construct['topics'] = array();

        $start = 0;
        $max = 50;
        $topics = $this->project_forum->getAllTopics('LIMIT '.$start.','.$max);

        foreach ($topics as $topic)
        {
            $dbname = $topic['dbname'];

            if (!empty($topic['unregistered_nick']))
                $nick = htmlspecialchars($topic['unregistered_nick']);
            else
            {
                $user = getUser($topic['registered_id'], $this->ct_db);
                $nickname = htmlspecialchars($user->getNickname());
                $nick = '<a href="users/show/'.$nickname.'">'.$nickname.'</a>';
            }

            $is_open = (bool)$topic['is_open'];
            if (!$is_open)
                $title = map_str(htmlspecialchars($topic['title']), 50);
            else
                $title = map_str(htmlspecialchars($topic['title']), 60);

            $max = 10;
            $total = $topic['answers'];
            $pages = (int)(ceil($total / $max));
            $strpages = '';

            if ($pages > 1)
            {
                $return = '';
                for ($a=1; $a<=$pages; $a++)
                    if ($a != 1)
                        $return .= ' <a href="project/'.$dbname.'/forum/show/'.$topic['id'].'/'.$a.'">'.$a.'</a>';
                    else
                        $return .= ' <a href="project/'.$dbname.'/forum/show/'.$topic['id'].'">'.$a.'</a>';

                $strpages .= ' - '.i18n('Pages:%(list)s.', array('list' => $return));
            }

            if ($topic['last_answer_id'] == 0)
            {
                $l_link = 'project/'.$dbname.'/forum/show/'.$topic['id'];
                $l_datetime = i18nDate($topic['datetime'], $this->lang);
                $l_nick = $nick;
            }
            else
            {
                if (isset($a))
                    $l_link = 'project/'.$dbname.'/forum/show/'.$topic['id'].'/'.($a - 1).'#answer'.$topic['last_answer_id'];
                else
                    $l_link = 'project/'.$dbname.'/forum/show/'.$topic['id'].'#answer'.$topic['last_answer_id'];

                $answer = $this->project_forum->loadAnswer($topic['last_answer_id']);
                $l_datetime = i18nDate($answer['datetime'], $this->lang);

                if (!empty($answer['unregistered_nick']))
                    $l_nick = htmlspecialchars($answer['unregistered_nick']);
                else
                {
                    $l_user = getUser($answer['registered_id'], $this->ct_db);
                    $l_nickname = htmlspecialchars($l_user->getNickname());
                    $l_nick = '<a href="users/show/'.$l_nickname.'">'.$l_nickname.'</a>';
                }
            }
            $latest = array($l_link, $l_datetime, $l_nick);

            $file = 'public/upload/projects/'.$dbname.'/'.$topic['logo'];

            if ($topic['logo'] == '!none!')
                $logourl = 'public/images/icons/mimetypes/application-x-executable_big.png';
            elseif (file_exists(CT_BASEDIR.'/'.$file))
                $logourl = 'project/'.$dbname.'/upload/'.$topic['logo'];
            else
                $logourl = $topic['logo'];

            array_push($construct['topics'],
                       array('id'      => $topic['id'],
                             'is_open' => $is_open,
                             'title'   => $title,
                             'date'    => i18nDate($topic['datetime'], $this->lang),
                             'pages'   => $strpages,
                             'nick'    => $nick,
                             'answers' => $topic['answers'],
                             'latest'  => $latest,
                             'dbname'  => htmlspecialchars($dbname),
                             'name'    => htmlspecialchars($topic['name']),
                             'logourl' => $logourl));
        }

        // Chatrooms
        $start = 0;
        $max = 50;
 
        $rooms_list = $this->jabber->getRooms();
        $nb_rooms = count($rooms_list);
        $sql = 'ORDER BY nbuser DESC, jid ASC LIMIT '.$start.','.$max;
 
        $disco = $this->jabber->updateDisco($rooms_list, $sql);
        $cfg = getClass('config', $this->ct_db);
        $mucserver = $cfg->get('jabber', 'muc');

        // Table content
        $prj = getClass('projects.projects', $this->ct_db);

        $i = 0;
        $rooms_list = array();
        foreach ($disco as $room)
        {
            $prj->load($room['projectid']);
            $projectdbname = htmlspecialchars($prj->getDbname());

            $logo = htmlspecialchars($prj->getLogo());
            $file = 'public/upload/projects/'.$projectdbname.'/'.$logo;

            if ($logo == '!none!')
                $logourl = 'public/images/icons/mimetypes/application-x-executable_big.png';
            elseif (file_exists(CT_BASEDIR.'/'.$file))
                $logourl = 'project/'.$projectdbname.'/upload/'.$logo;
            else
                $logourl = $logo;
 
            $rooms_list[$i] = array('jid_link'  => 'xmpp:'.htmlspecialchars($room['jid']).'@'.$mucserver.'?join',
                                    'jid'       => htmlspecialchars($room['jid']),
                                    'desc'      => htmlspecialchars($room['desc']),
                                    'nbuser'    => $room['nbuser'],
                                    'http_link' => 'project/'.$projectdbname.'/jabber/join/'.$room['jid'],
                                    'logourl'   => $logourl,
                                    'name'      => htmlspecialchars($prj->getName()),
                                    'dbname'    => $projectdbname);
 
            $bd = 'public/muclogs';
            if (is_dir(CT_BASEDIR.'/'.$bd.'/'.$room['jid'].'@'.$mucserver))
                $rooms_list[$i]['logs'] = $bd.'/'.$room['jid'].'@'.$mucserver;
            else
                $rooms_list[$i]['logs'] = FALSE;
 
            $prj->unload();
 
            $i ++;
        }
        $construct['rooms'] = $rooms_list;

        return $construct;
    }
}
?>