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

        if (!empty($this->page[3]) && !empty($this->page[4]) && $this->page[3] == 'show')
            $this->view = 'show';
        elseif (!empty($this->page[3]) && $this->page[3] == 'new')
            $this->view = 'new';
        else
            $this->view = 'default';

        // Meta tags
        $this->metatags = array('title' => i18n('Messages'),
                                'javascript' => 'public/textview-func.js');
    }

    function showAPI()
    {
        // Retrieve data
        $user = getUser($_SESSION['id'], $this->ct_db);

        // Get unread messages number
        $unread = $user->getUnread_messages();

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

        if (!empty($this->page[3]) && !empty($this->page[4]) && $this->page[3] == 'show' && count($_POST) > 0)
        {
            if (is_numeric($this->page[4]))
                $pid = (int)$this->page[4];
            else
                exit('Error.');

            $infos = $this->messages->getThreadInfos($pid);
            if ((!$infos) || (!in_array($_SESSION['id'], $infos)))
                exit('Error.');

            if ($infos[0] == $_SESSION['id'])
                $recipient = $infos[1];
            else
                $recipient = $infos[0];

            $text = $this->ct_db->cleanentry($_POST['text'], FALSE);

            // Texts are now written in Markdown
            require_once(CT_BASEDIR.'/inc/classes/textview.php');
            $allow_nl2br = Textview::FORMAT_MARKDOWN;

            if (!empty($text))
                $this->messages->answer(array(
                                            'pid'       => $pid,
                                            'sender'    => $_SESSION['id'],
                                            'recipient' => $recipient,
                                            'datetime'  => date('Y-m-d H:i:s'),
                                            'message'   => $text,
                                            'nl2br'     => $allow_nl2br
                                           ));

            Header('Location: '.CT_BASEURL.'users/messages/show/'.$pid);
        }
        elseif (isset($this->page[3]) && $this->page[3] == 'new' && count($_POST) > 0)
        {
            $usernick = $this->ct_db->cleanentry($_POST['nickname'], TRUE);
            $this->form_nickname = $usernick;

            $sendto = getUser($usernick, $this->ct_db, 'nickname');
            if (!$sendto)
                $this->form_error = i18n('This member was not found!');
            else
            {
                $recipient = $sendto->getId();

                if ($recipient == $_SESSION['id'])
                    $this->form_error = i18n('So you want to talk with… you?');
            }

            if (empty($_POST['subject']))
                $this->form_error = i18n('Please write a subject!');
            else
            {
                $subject = $this->ct_db->cleanentry($_POST['subject'], TRUE);
                $this->form_subject = $subject;
            }

            if (empty($_POST['text']))
                $this->form_error = i18n('Please write a text!');
            else
            {
                $text = $this->ct_db->cleanentry($_POST['text'], FALSE);
                $this->form_message = $text;
            }

            // Texts are now written in Markdown
            require_once(CT_BASEDIR.'/inc/classes/textview.php');
            $allow_nl2br = Textview::FORMAT_MARKDOWN;

            if (!$this->form_error)
            {
                $this->messages->send(array('sender'    => $_SESSION['id'],
                                            'recipient' => $recipient,
                                            'datetime'  => date('Y-m-d H:i:s'),
                                            'subject'   => $subject,
                                            'message'   => $text,
                                            'nl2br'     => $allow_nl2br));

                Header('Location: '.CT_BASEURL.'users/messages');
            }
        }
    }

    function constructView()
    {
        $textview = getClass('textview');

        $construct = array();
        $construct['__tpl__'] = 'messages-'.$this->view.'.tpl';

        /*if ($this->view == 'default')
        {*/
            if (isset($this->page[3]))
                $page = (int)$this->page[3];
            else
                $page = FALSE;

            $max = 10;
            if(!$page)
            {
                $start = 0;
                $page = 0;
            }
            else
                $start = ($page-1) * $max;
            $__mess__ = $this->messages->getMessages($_SESSION['id'],
                                                     'LIMIT '.$start.','.$max);

            list($messages, $totalmessages) = $__mess__;

            $pagination = generate_pagination($totalmessages, $max, $page, 'users/messages/');
            $write = $pagination[1]['write'];
            $total = $pagination[1]['total'];
            $construct['pagination']['links'] = $pagination[0];
            $construct['pagination']['infos'] = i18n('%(start)d → %(max)d of %(total)d',
                                                     array('start' => $write,
                                                           'max'   => $total,
                                                           'total' => $totalmessages));

            $mess = array();
            foreach ($messages as $m)
            {
                if (empty($m['last_answer_datetime']))
                    $date = i18nDate($m['datetime'], $this->lang);
                else
                {
                    $dt = date("Y-m-d H:i:s", $m['last_answer_datetime']);
                    $date = i18nDate($m['datetime'], $this->lang);
                }

                $subject = htmlspecialchars($m['subject']);
                if (empty($subject))
                    $subject = i18n('[no subject]');

                $message = map_str(strip_tags($m['message']), 70);

                if (isset($m['last_answer_sender']))
                    $sender = $m['last_answer_sender'];
                else
                    $sender = $m['sender_id'];

                if ($sender == $_SESSION['id'])
                {
                    if (isset($m['last_answer_reads']))
                        $read = $m['last_answer_reads'];
                    else
                        $read = $m['read_sender'];
                }
                else
                {
                    if (isset($m['last_answer_readr']))
                        $read = $m['last_answer_readr'];
                    else
                        $read = $m['read_recipient'];
                }

                if ($m['sender_id'] == $_SESSION['id'])
                    $id = $m['recipient_id'];
                else
                    $id = $m['sender_id'];

                $sender = show_user_infos($id, $this->ct_db, $this->lang);

                array_push($mess, array('postid'  => $m['id'],
                                        'date'    => $date,
                                        'subject' => $subject,
                                        'message' => $message,
                                        'sender'  => $sender,
                                        'read'    => $read));
            }

            $construct['messages'] = $mess;
        /*}
        else*/if ($this->view == 'show')
        {
            if (is_numeric($this->page[4]))
                $pid = (int)$this->page[4];
            else
                exit('Error.');

            // Only involved users can see the conversation
            $infos = $this->messages->getThreadInfos($pid);
            if (!is_array($infos) || !in_array($_SESSION['id'], $infos))
                exit('Error.');

            $thread = $this->messages->getThread($pid, $_SESSION['id']);

            $mess = array();
            $s = '';
            foreach ($thread as $m)
            {
                $date = i18nDate($m['datetime'], $this->lang);

                if (array_key_exists('subject', $m))
                    $subject = htmlspecialchars($m['subject']);
                else
                    $subject = '';

                $message = $textview->prepare($m['message'], $m['allow_nl2br']);

                $sender = show_user_infos($m['sender_id'], $this->ct_db,
                                          $this->lang, 'mini');

                if ($m['sender_id'] == $_SESSION['id'])
                    $current = TRUE;
                else
                    $current = FALSE;

                array_push($mess, array('date'    => $date,
                                        'subject' => $subject,
                                        'message' => $message,
                                        'sender'  => $sender,
                                        'read'    => $m['read'],
                                        'isme'    => $current));

                $s = $subject;
            }

            foreach ($infos as $id)
                if ($id != $_SESSION['id'])
                    $other = $id;

            $construct['contact'] = show_user_infos($other, $this->ct_db,
                                                    $this->lang, 'nickname');

            $construct['messages'] = $mess;
            $construct['thread'] = $s;
            $construct['pid'] = $pid;

            $construct['textview'] = $textview->loadView('', TRUE, FALSE, TRUE);
        }
        else
        {
            $construct['form_error'] = $this->form_error;

            $construct['_ctuserslist'] = array();
            $userclass = getClass('users.user', $this->ct_db);
            $userslist = $userclass->getUsersList(FALSE, '');
            foreach ($userslist[1] as $user)
                array_push($construct['_ctuserslist'], htmlspecialchars($user['nickname']));
            natsort($construct['_ctuserslist']);

            if (isset($this->form_message))
                $form_message = htmlspecialchars($this->form_message);
            else
                $form_message = '';

            if (isset($this->form_subject))
                $construct['form_subject'] = htmlspecialchars($this->form_subject);
            else
                $construct['form_subject'] = '';

            if (isset($this->form_nickname))
                $construct['form_nickname'] = htmlspecialchars($this->form_nickname);
            elseif (isset($this->page[4]))
                $construct['form_nickname'] = htmlspecialchars($this->page[4]);
            else
                $construct['form_nickname'] = '';

            $construct['textview'] = $textview->loadView($form_message, TRUE, FALSE);
        }

        return $construct;
    }
}
?>