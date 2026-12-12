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
    public $form_error,
           $form_message,
           $form_nickname,
           $form_subject,
           $messages,
           $pid,
           $view;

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
        if (!$this->ct_session->isLogged())
            $this->error->displayError(i18n('Please log-in…'), 0);

        $this->messages = getClass('users.messages', $this->ct_db);

        if (!empty($this->page[3]) && $this->page[3] == 'show')
        {
            // Only the two members of a conversation can see it
            if (empty($this->page[4]) || !ctype_digit((string)$this->page[4]))
                $this->error->displayError(i18n('This conversation does not exist.'), 0, '404 Not Found');
            $this->pid = (int)$this->page[4];
            $infos = $this->messages->getThreadInfos($this->pid);
            if (!is_array($infos) || !in_array($_SESSION['id'], $infos))
                $this->error->displayError(i18n('This conversation does not exist.'), 0, '404 Not Found');
            $this->view = 'show';
        }
        elseif (!empty($this->page[3]) && $this->page[3] == 'new')
            $this->view = 'new';
        else
            $this->view = 'default';

        // Meta tags
        $this->metatags = array('title' => i18n('Messages'),
                                'javascript' => 'public/messages.js');
    }

    function showAPI()
    {
        // Retrieve data
        $user = getUser($_SESSION['id'], $this->ct_db);

        // Get unread messages number
        $unread = $this->messages->syncUnread($_SESSION['id']);

        // Get number of unread elements in the dashboard
        $act = count_new_dashboard_elements($this->ct_db, $user->getId(),
                                            $user->getNickname(),
                                            $user->getDashboard_lastelement());

        // Create the XML document
        Header("Content-Type: application/xml; charset=utf-8");
        $xml = new DOMDocument('1.0', 'utf-8');
        $userinformations = $xml->createElement('userinformations');
        $xml->appendChild($userinformations);

        $unread_mess = $xml->createElement('unreadmessages', $unread);
        $userinformations->appendChild($unread_mess);

        $unread_dash = $xml->createElement('unreaddashboard', $act);
        $userinformations->appendChild($unread_dash);

        // Show the result
        $xml->formatOutput = TRUE;
        echo $xml->saveXML();
    }

    function showFeed()
    {
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if (count($_POST) == 0)
            return;

        require_once(CT_BASEDIR.'/inc/classes/textview.php');

        if (isset($_POST['readall']))
        {
            $this->messages->markAllRead($_SESSION['id']);
            Header('Location: '.CT_BASEURL.'users/messages');
            exit();
        }

        if ($this->view == 'show')
        {
            $infos = $this->messages->getThreadInfos($this->pid);
            $recipient = ($infos[0] == $_SESSION['id']) ? $infos[1] : $infos[0];

            $text = trim($this->ct_db->cleanentry($_POST['text'] ?? '', FALSE));
            if ($text === '')
            {
                $this->form_error = i18n('Please write a text!');
                return;
            }

            // A member who left can not be written to
            $other = getUser($recipient, $this->ct_db);
            if (!$other || in_array($other->getLevel(), array('banned', 'deleted')))
            {
                $this->form_error = i18n('This member can not receive messages anymore.');
                return;
            }

            $id = $this->messages->answer(array('pid'       => $this->pid,
                                                'sender'    => $_SESSION['id'],
                                                'recipient' => $recipient,
                                                'datetime'  => date('Y-m-d H:i:s'),
                                                'message'   => $text,
                                                'nl2br'     => Textview::FORMAT_MARKDOWN));

            Header('Location: '.CT_BASEURL.'users/messages/show/'.$this->pid.'#m-a'.$id);
            exit();
        }
        elseif ($this->view == 'new')
        {
            $this->form_nickname = trim($this->ct_db->cleanentry($_POST['nickname'] ?? '', TRUE));
            $this->form_subject = trim($this->ct_db->cleanentry($_POST['subject'] ?? '', TRUE));
            $this->form_message = trim($this->ct_db->cleanentry($_POST['text'] ?? '', FALSE));

            $sendto = ($this->form_nickname !== '') ? getUser($this->form_nickname, $this->ct_db, 'nickname') : FALSE;

            if ($this->form_nickname === '')
                $this->form_error = i18n('Choose who to write to.');
            elseif (!$sendto || in_array($sendto->getLevel(), array('banned', 'deleted')))
                $this->form_error = i18n('This member was not found!');
            elseif ($sendto->getId() == $_SESSION['id'])
                $this->form_error = i18n('So you want to talk with… you?');
            elseif ($this->form_subject === '')
                $this->form_error = i18n('Please write a subject!');
            elseif ($this->form_message === '')
                $this->form_error = i18n('Please write a text!');

            if ($this->form_error)
                return;

            $pid = $this->messages->send(array('sender'    => $_SESSION['id'],
                                               'recipient' => $sendto->getId(),
                                               'datetime'  => date('Y-m-d H:i:s'),
                                               'subject'   => mb_substr($this->form_subject, 0, 200),
                                               'message'   => $this->form_message,
                                               'nl2br'     => Textview::FORMAT_MARKDOWN));

            Header('Location: '.CT_BASEURL.'users/messages/show/'.$pid);
            exit();
        }
    }


    /**
     * A member: nickname, avatar and whether they can still be written to
     */
    private function member($userid)
    {
        static $cache = array();

        if (!isset($cache[$userid]))
        {
            $user = getUser($userid, $this->ct_db);
            $cache[$userid] = array('id'     => (int)$userid,
                                    'nick'   => ($user) ? htmlspecialchars($user->getNickname()) : i18n('Deleted user'),
                                    'name'   => ($user) ? trim(htmlspecialchars($user->getName()).' '.htmlspecialchars($user->getSurname())) : '',
                                    'avatar' => user_avatar_url($user, $this->ct_db),
                                    'active' => ($user && !in_array($user->getLevel(), array('banned', 'deleted'))));
        }

        return $cache[$userid];
    }


    /**
     * A short date for the list: the time today, the day this year, or the
     * full date
     */
    private function shortDate($datetime)
    {
        $time = strtotime($datetime);
        if (date('Y-m-d', $time) == date('Y-m-d'))
            return date('H:i', $time);
        if (date('Y-m-d', $time) == date('Y-m-d', strtotime('-1 day')))
            return i18n('Yesterday');

        $month = i18n(date('F', $time));
        if (mb_substr($this->lang, 0, 2) == 'fr')
            $month = mb_strtolower($month);
        $month = mb_substr($month, 0, 3).((mb_strlen($month) > 4) ? '.' : mb_substr($month, 3));

        if (date('Y', $time) == date('Y'))
            return i18n('%(month)s %(day)d', array('month' => $month, 'day' => date('j', $time)));

        return date((mb_substr($this->lang, 0, 2) == 'fr') ? 'd/m/Y' : 'm/d/Y', $time);
    }


    /**
     * The text of a message on one line
     */
    private static function snippet($markdown)
    {
        $text = preg_replace('/```.*?```/s', ' … ', (string)$markdown);
        $text = preg_replace('/[*_`>#~\[\]]+|\(https?:[^)]*\)/', '', $text);
        $text = trim(preg_replace('/\s+/u', ' ', $text));

        return htmlspecialchars((mb_strlen($text) > 90) ? rtrim(mb_substr($text, 0, 90)).'…' : $text);
    }


    function constructView()
    {
        $textview = getClass('textview');
        $me = (int)$_SESSION['id'];

        $construct = array();
        $construct['__tpl__'] = 'messages.tpl';
        $construct['view'] = $this->view;
        $construct['me'] = $this->member($me);
        $construct['form_error'] = $this->form_error;

        // Opening a conversation reads it: before the list and its counts
        if ($this->view == 'show')
            $thread = $this->messages->getThread($this->pid, $me);
        else
            $this->messages->syncUnread($me);

        // The conversations, with a search
        $q = (isset($_GET['q']) && is_string($_GET['q'])) ? trim(mb_substr($_GET['q'], 0, 100)) : '';
        $construct['q'] = htmlspecialchars($q);
        $construct['conversations'] = array();
        $construct['unread_total'] = 0;
        $contacts = array();
        foreach ($this->messages->getConversations($me) as $c)
        {
            $other = $this->member($c['other']);
            $contacts[$other['nick']] = TRUE;
            $construct['unread_total'] += $c['unread'];

            $subject = ($c['subject'] !== '') ? htmlspecialchars($c['subject']) : i18n('[no subject]');
            $snippet = self::snippet($c['last']['message']);

            if ($q !== '' && mb_stripos(html_entity_decode($subject.' '.$other['nick'].' '.$other['name'].' '.$snippet, ENT_QUOTES, 'UTF-8'), $q) === FALSE)
                continue;

            $construct['conversations'][] = array('id'      => $c['id'],
                                                  'url'     => 'users/messages/show/'.$c['id'],
                                                  'subject' => $subject,
                                                  'other'   => $other,
                                                  'snippet' => $snippet,
                                                  'mine'    => ($c['last']['sender_id'] == $me),
                                                  'date'    => $this->shortDate($c['last']['datetime']),
                                                  'title'   => i18nDate($c['last']['datetime'], $this->lang),
                                                  'unread'  => $c['unread'],
                                                  'nb'      => $c['nb'],
                                                  'current' => ($this->view == 'show' && $c['id'] == $this->pid));
        }
        $construct['has_conversations'] = (count($contacts) > 0);

        if ($this->view == 'show')
        {
            $infos = $this->messages->getThreadInfos($this->pid);
            $other = $this->member(($infos[0] == $me) ? $infos[1] : $infos[0]);
            $construct['pid'] = $this->pid;
            $construct['other'] = $other;
            $construct['subject'] = ($thread[0]['subject'] !== '') ? htmlspecialchars($thread[0]['subject']) : i18n('[no subject]');
            $construct['started'] = i18nDay($thread[0]['datetime'], $this->lang);

            // Messages grouped by day, then by sender
            $construct['days'] = array();
            $previous = NULL;
            $last_mine = NULL;
            foreach ($thread as $n => $m)
            {
                $day = i18nDay($m['datetime'], $this->lang);
                $mine = ($m['sender_id'] == $me);
                $item = array('anchor' => (($n == 0) ? 'm-' : 'm-a').$m['id'],
                              'mine'   => $mine,
                              'html'   => $textview->prepare($m['message'], $m['allow_nl2br']),
                              'time'   => date('H:i', strtotime($m['datetime'])),
                              'date'   => i18nDate($m['datetime'], $this->lang),
                              'seen'   => (bool)$m['seen'],
                              'new'    => (!$mine && !$m['read_recipient']),
                              'first'  => ($previous === NULL || $previous['sender_id'] != $m['sender_id'] ||
                                           strtotime($m['datetime']) - strtotime($previous['datetime']) > 1800 ||
                                           $day != i18nDay($previous['datetime'], $this->lang)));
                $construct['days'][$day][] = $item;
                if ($mine)
                    $last_mine = array($day, count($construct['days'][$day]) - 1);
                $previous = $m;
            }

            // "Seen" under the latest message the member sent, when it is
            // the last of the conversation
            $construct['seen_at'] = ($last_mine && $previous['sender_id'] == $me) ? $last_mine : FALSE;
            $construct['draft'] = (is_string($this->form_error) && isset($_POST['text'])) ? htmlspecialchars($_POST['text']) : '';
        }
        elseif ($this->view == 'new')
        {
            // Members who can be written to: the contacts first
            $construct['members'] = array_keys($contacts);
            $userclass = getClass('users.user', $this->ct_db);
            $list = $userclass->getUsersList(FALSE, 'LIMIT 1000');
            $others = array();
            foreach ($list[1] as $user)
                if ($user['id'] != $me && !in_array($user['level'], array('banned', 'deleted')) &&
                    !isset($contacts[htmlspecialchars($user['nickname'])]))
                    $others[] = htmlspecialchars($user['nickname']);
            natcasesort($others);
            $construct['members'] = array_merge($construct['members'], $others);

            $construct['form_subject'] = htmlspecialchars($this->form_subject ?? '');
            $construct['form_message'] = htmlspecialchars($this->form_message ?? '');
            if (isset($this->form_nickname))
                $construct['form_nickname'] = htmlspecialchars($this->form_nickname);
            elseif (isset($this->page[4]) && preg_match('/^[0-9A-Za-z_.-]+$/D', $this->page[4]))
                $construct['form_nickname'] = htmlspecialchars($this->page[4]);
            else
                $construct['form_nickname'] = '';

            $construct['recipient'] = FALSE;
            if ($construct['form_nickname'] !== '')
            {
                $user = getUser(htmlspecialchars_decode($construct['form_nickname']), $this->ct_db, 'nickname');
                if ($user && $user->getId() != $me)
                    $construct['recipient'] = $this->member($user->getId());
            }
        }

        return $construct;
    }
}
?>
