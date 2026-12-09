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

/**
 * @file
 * This file contains the Messages class.
 */


class Messages {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $loaded;

    private $ct_db;
    public $id, $pid, $sender_id, $recipient_id, $datetime, $subject, $message,
           $attachement, $read;

    function __construct($db)
    {
        $this->ct_db = $db;
        $this->loaded = FALSE;
    }


    /**
     * Get messages
     *
     * Get all messages for an user.
     * @param $userid
     *   The user's identifier.
     * @param $sql (optional)
     *   SQL rules.
     * @return
     *   An array of messages.
     */
    public function getMessages($userid, $sql='')
    {
        $count = $this->ct_db->select('messages',
                                      array('recipient_id' => $userid,
                                            'sender_id'    => $userid),
                                      'COUNT(*) as total', '', 'OR');

        $req = $this->ct_db->select('messages',
        'AS a WHERE a.recipient_id='.$userid.' OR a.sender_id="'.$userid.'"'.
        ' ORDER BY IFNULL(last_answer_datetime, UNIX_TIMESTAMP(a.datetime)) '.
        'DESC '.$sql,
        '*, (SELECT MAX(id) FROM `messages_answers` WHERE pid=a.id) as maxid,'.
        ' (SELECT UNIX_TIMESTAMP(datetime) FROM `messages_answers` AS b WHERE'.
        ' b.id=maxid) AS last_answer_datetime, (SELECT read_recipient FROM'.'
         `messages_answers` AS c WHERE c.id=maxid) AS last_answer_readr, '.
         '(SELECT read_sender FROM `messages_answers` AS d WHERE d.id=maxid) '.
         'AS last_answer_reads, (SELECT sender_id FROM `messages_answers` AS '.
         'e WHERE e.id=maxid) AS last_answer_sender');

        return array($req, $count[0]['total']);
    }


    /**
     * Get thread
     *
     * Get all messages on a thread.
     * @param $postid
     *   The thread's identifier.
     * @param $userid
     *   The user's identifier.
     * @return
     *   An array of messages.
     */
    public function getThread($postid, $userid)
    {
        $return = array();

        $sql_f = $this->ct_db->select('messages', array('id'  => $postid));
        $sql_s = $this->ct_db->select('messages_answers',
                                      array('pid' => $postid),
                                      '*', 'ORDER BY id DESC');

        $result = array_merge($sql_s, $sql_f);

        $i = 1;
        $total = count($result);

        foreach ($result as $item)
        {
            $do_it = TRUE;

            if ($item['sender_id'] == $userid)
            {
                $item['read'] = $item['read_sender'];
                $u = array('read_sender' => 1);

                if ($item['read_sender'])
                    $do_it = FALSE;
            }
            else
            {
                $item['read'] = $item['read_recipient'];
                $u = array('read_recipient' => 1);

                if ($item['read_recipient'])
                    $do_it = FALSE;
            }

            if ($i == $total)
                $t = 'messages';
            else
                $t = 'messages_answers';

            if ($do_it)
            {
                $this->ct_db->update($t, $u, array('id' => $item['id']));

                $user = getUser($userid, $this->ct_db);
                $unreads = (int)($user->getUnread_messages() - 1);
                $user->setUnread_messages((($unreads < 0) ? 0 : $unreads));
            }
            $i++;

            array_push($return, $item);
        }

        return $return;
    }


    /**
     * Get thread infos
     *
     * Get two userids involved in a thread.
     * @param $postid
     *   The initial message identifier.
     * @return
     *   An array, FALSE if the message doesn't exists.
     */
    public function getThreadInfos($postid)
    {
        $infos = $this->ct_db->select('messages', array('id' => $postid));

        if (count($infos) == 1)
            return array($infos[0]['sender_id'], $infos[0]['recipient_id']);
        else
            return FALSE;
    }


    /**
     * Answer
     *
     * Answer to a message.
     * @param $array
     *   An array of the answer.
     */
    public function answer($array)
    {
        $this->ct_db->insert('messages_answers',
                             array('pid'          => $array['pid'],
                                   'sender_id'    => $array['sender'],
                                   'recipient_id' => $array['recipient'],
                                   'datetime'     => $array['datetime'],
                                   'message'      => $array['message'],
                                   'allow_nl2br'  => $array['nl2br']));

        $user = getUser($array['recipient'], $this->ct_db);
        $unreads = (int)($user->getUnread_messages() + 1);
        $user->setUnread_messages($unreads);

        self::notification($user, $array['pid'], $array['recipient']);
    }


    /**
     * Send
     *
     * Send a new message.
     * @param $array
     *   An array of the answer.
     */
    public function send($array)
    {
        $a = $this->ct_db->insert('messages',
                                  array('sender_id'    => $array['sender'],
                                        'recipient_id' => $array['recipient'],
                                        'datetime'     => $array['datetime'],
                                        'subject'      => $array['subject'],
                                        'message'      => $array['message'],
                                        'allow_nl2br'  => $array['nl2br'],
                                        'read_sender'  => 1));

        $user = getUser($array['recipient'], $this->ct_db);
        $unreads = (int)($user->getUnread_messages() + 1);
        $user->setUnread_messages($unreads);

        self::notification($user, $a, $array['recipient']);
    }


    private function notification($user, $pid, $recipient)
    {
        $notif = getClass('notifications', $this->ct_db);

        $subject = array('You received a new message', array());
        $message = array('You just received a new message. Click here: %(l)s',
                         array('l' => CT_BASEURL.'users/messages/show/'.$pid));

        $notif->send($recipient, $subject, $message);
    }
}
?>