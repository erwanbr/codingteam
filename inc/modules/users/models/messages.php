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
     * The tables store 3-byte UTF-8 only: characters outside of it (emoji)
     * are kept as numeric entities, and given back as they were.
     */
    private static function encode($text)
    {
        return preg_replace_callback('/[\x{10000}-\x{10FFFF}]/u', function ($m) {
            return '&#x'.strtoupper(dechex(mb_ord($m[0], 'UTF-8'))).';';
        }, (string)$text);
    }

    private static function decodeRow($row)
    {
        foreach (array('subject', 'message') as $key)
            if (isset($row[$key]))
                $row[$key] = preg_replace_callback('/&#x(1[0-9A-F]{4}|10[0-9A-F]{4});/', function ($m) {
                    return mb_chr(hexdec($m[1]), 'UTF-8');
                }, $row[$key]);

        return $row;
    }


    /**
     * Get conversations
     *
     * The conversations of a user, the latest active first. A conversation is
     * a message and its answers.
     * @param $userid
     *   The user's identifier.
     * @return
     *   An array of conversations: the first message, the latest one, the
     *   other member, the number of messages and the number of unread ones.
     */
    public function getConversations($userid)
    {
        $userid = (int)$userid;

        $threads = array_map(fn ($row) => self::decodeRow($row),
                             $this->ct_db->select('messages',
                                                  array('recipient_id' => $userid,
                                                        'sender_id'    => $userid),
                                                  '*', 'ORDER BY id DESC', 'OR'));
        if (count($threads) == 0)
            return array();

        $ids = array();
        foreach ($threads as $t)
            $ids[] = (int)$t['id'];
        $in = implode(',', $ids);

        // The latest answer, the number of answers and the unread ones
        $latest = array();
        foreach ($this->ct_db->select('', '',
                     'a.* FROM messages_answers AS a JOIN (SELECT pid, MAX(id) AS m FROM messages_answers WHERE pid IN ('.$in.') GROUP BY pid) AS b ON a.id = b.m') as $row)
            $latest[$row['pid']] = self::decodeRow($row);

        $counts = array();
        foreach ($this->ct_db->select('', '',
                     'pid, COUNT(*) AS nb, SUM(recipient_id = '.$userid.' AND read_recipient = 0) AS unread FROM messages_answers WHERE pid IN ('.$in.') GROUP BY pid') as $row)
            $counts[$row['pid']] = $row;

        $list = array();
        foreach ($threads as $t)
        {
            $last = $latest[$t['id']] ?? $t;
            $list[] = array('id'       => (int)$t['id'],
                            'subject'  => $t['subject'],
                            'other'    => (int)(($t['sender_id'] == $userid) ? $t['recipient_id'] : $t['sender_id']),
                            'started'  => $t['datetime'],
                            'last'     => $last,
                            'nb'       => 1 + (int)($counts[$t['id']]['nb'] ?? 0),
                            'unread'   => (int)($counts[$t['id']]['unread'] ?? 0) +
                                          (($t['recipient_id'] == $userid && !$t['read_recipient']) ? 1 : 0));
        }

        usort($list, function ($a, $b) {
            return strcmp($b['last']['datetime'], $a['last']['datetime']) ?: ($b['id'] - $a['id']);
        });

        return $list;
    }


    /**
     * Get messages
     *
     * Kept for compatibility: the conversations of a user, and their number.
     */
    public function getMessages($userid, $sql='')
    {
        $list = $this->getConversations($userid);
        return array($list, count($list));
    }


    /**
     * Get thread
     *
     * Get all messages on a thread, the oldest first, and mark the ones the
     * user received as read.
     * @param $postid
     *   The thread's identifier.
     * @param $userid
     *   The user's identifier.
     * @return
     *   An array of messages.
     */
    public function getThread($postid, $userid)
    {
        $first = $this->ct_db->select('messages', array('id' => $postid));
        if (count($first) != 1)
            return array();

        $answers = $this->ct_db->select('messages_answers', array('pid' => $postid),
                                        '*', 'ORDER BY datetime, id');

        $return = array();
        foreach (array_merge($first, $answers) as $item)
        {
            $item = self::decodeRow($item);
            // A message the user sent is read
            $item['read'] = ($item['sender_id'] == $userid) ? 1 : (int)$item['read_recipient'];
            $item['seen'] = (int)$item['read_recipient'];
            $return[] = $item;
        }

        // Read now
        if ($first[0]['recipient_id'] == $userid && !$first[0]['read_recipient'])
            $this->ct_db->update('messages', array('read_recipient' => 1), array('id' => $postid));
        $this->ct_db->update('messages_answers', array('read_recipient' => 1),
                             array('pid' => $postid, 'recipient_id' => $userid, 'read_recipient' => 0));
        $this->syncUnread($userid);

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
     * Count unread
     *
     * @param $userid
     *   The user's identifier.
     * @return
     *   The number of messages the user received and has not read.
     */
    public function countUnread($userid)
    {
        $first = $this->ct_db->select('messages', array('recipient_id' => (int)$userid, 'read_recipient' => 0), 'COUNT(*) AS nb');
        $answers = $this->ct_db->select('messages_answers', array('recipient_id' => (int)$userid, 'read_recipient' => 0), 'COUNT(*) AS nb');

        return (int)$first[0]['nb'] + (int)$answers[0]['nb'];
    }


    /**
     * Sync unread
     *
     * Store the number of unread messages of a user, shown in the header.
     */
    public function syncUnread($userid)
    {
        $user = getUser($userid, $this->ct_db);
        if (!$user)
            return 0;

        $unread = $this->countUnread($userid);
        if ((int)$user->getUnread_messages() != $unread)
            $user->setUnread_messages($unread);

        return $unread;
    }


    /**
     * Mark all read
     *
     * @param $userid
     *   The user's identifier.
     */
    public function markAllRead($userid)
    {
        $this->ct_db->update('messages', array('read_recipient' => 1), array('recipient_id' => (int)$userid, 'read_recipient' => 0));
        $this->ct_db->update('messages_answers', array('read_recipient' => 1), array('recipient_id' => (int)$userid, 'read_recipient' => 0));
        $this->syncUnread($userid);
    }


    /**
     * Answer
     *
     * Answer to a message.
     * @param $array
     *   An array of the answer.
     * @return
     *   The identifier of the answer.
     */
    public function answer($array)
    {
        $id = $this->ct_db->insert('messages_answers',
                                   array('pid'            => $array['pid'],
                                         'sender_id'      => $array['sender'],
                                         'recipient_id'   => $array['recipient'],
                                         'datetime'       => $array['datetime'],
                                         'message'        => self::encode($array['message']),
                                         'allow_nl2br'    => $array['nl2br'],
                                         'read_sender'    => 1,
                                         'read_recipient' => 0));

        $this->syncUnread($array['recipient']);
        $this->notification($array['pid'], $array['recipient']);

        return $id;
    }


    /**
     * Send
     *
     * Send a new message.
     * @param $array
     *   An array of the message.
     * @return
     *   The identifier of the conversation.
     */
    public function send($array)
    {
        $id = $this->ct_db->insert('messages',
                                   array('sender_id'      => $array['sender'],
                                         'recipient_id'   => $array['recipient'],
                                         'datetime'       => $array['datetime'],
                                         'subject'        => self::encode($array['subject']),
                                         'message'        => self::encode($array['message']),
                                         'allow_nl2br'    => $array['nl2br'],
                                         'read_sender'    => 1,
                                         'read_recipient' => 0));

        $this->syncUnread($array['recipient']);
        $this->notification($id, $array['recipient']);

        return $id;
    }


    private function notification($pid, $recipient)
    {
        $notif = getClass('notifications', $this->ct_db);

        $subject = array('You received a new message', array());
        $message = array('You just received a new message. Click here: %(l)s',
                         array('l' => CT_BASEURL.'users/messages/show/'.$pid));

        $notif->send($recipient, $subject, $message);
    }
}
?>
