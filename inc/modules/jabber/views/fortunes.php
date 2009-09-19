<?php
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2009 CodingTeam (See AUTHORS and THANKS for details)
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

        // Meta tags
        $this->metatags = array('title'       => i18n('Fortunes - Jabber'),
                                'javascript'  => 'public/fortunes-vote.js');

        // Add feed
        if (empty($this->page[3]) || (!in_array($this->page[3],
            array('show', 'add')) && is_numeric($this->page[3])))
            $this->metatags['feed'] = 'jabber/fortunes';

        // Fortunes class
        $this->fortunes = getClass('jabber.fortunes', $this->ct_db);

        // Vote for a fortune
        if (isset($this->page[3]) && $this->page[3] == 'vote' && is_numeric($this->page[4]) &&
            in_array($this->page[5], array('good', 'bad')))
        {
            if ($this->fortunes->load($this->page[4]) &&
                !isset($_COOKIE['ct-fortune-vote'.$this->page[4]]))
            {
                setcookie('ct-fortune-vote'.$this->page[4], $this->page[5],
                          time() + 24 * 60 * 60, '/');  
                $votes = $this->fortunes->getVote();

                if ($this->page[5] == 'good')
                    $this->fortunes->setVote($votes + 1);
                elseif ($this->page[5] == 'bad')
                    $this->fortunes->setVote($votes - 1);
            }
            else
                $this->error->displayError(i18n('Fortune not found or vote '.
                                                'already counted for today.'),
                                                0);

            deleteCacheVersion('/jabber/fortunes', TRUE);

            Header('Location: '.CT_BASEURL.'jabber/fortunes/show/'.
                                $this->page[4]);
        }
    }

    function showFeed()
    {
        $feed_array['title'] = i18n('Fortunes');
        $feed_array['link'] = CT_BASEURL.'jabber/fortunes';
        $feed_array['description'] = i18n('Latest fortunes.');

        $list = $this->fortunes->getLatestFortunes(0, 5);

        if ($list[1])
        {
            for ($i=0; $i<count($list[1]); $i++)
            {
                if (!empty($list[1][$i]['unregistered_nick']))
                    $nick = htmlspecialchars($list[1][$i]['unregistered_nick']);
                else
                {
                    $user = getUser($list[1][$i]['registered_id'], $this->ct_db);

                    $nick = htmlspecialchars($user->getNickname());
                }

                $feed_array['threads'][$i]['title'] = $list[1][$i]['id'];
                $feed_array['threads'][$i]['pubDate'] = $list[1][$i]['datetime'];
                $feed_array['threads'][$i]['guid'] = CT_BASEURL.'jabber/'.
                                                     'fortunes/show/'.
                                                     $list[1][$i]['id'];
                $feed_array['threads'][$i]['link'] = CT_BASEURL.'jabber/'.
                                                     'fortunes/show/'.
                                                     $list[1][$i]['id'];
                $feed_array['threads'][$i]['dc:creator'] = $nick;

                $pfort = $this->fortunes->pretty_fortune($list[1][$i]['text']);
                $feed_array['threads'][$i]['description'] = $pfort;
            }
        }

        return $feed_array;
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;
        $this->form_nickname = '';
        $this->form_text = '';

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db))
            {
                if (isset($_POST['delete-fortune']))
                {
                    $fid = $this->ct_db->cleanentry($_POST['delete-fortune'],
                                                    FALSE);

                    $this->fortunes->remove($fid);

                    deleteCacheVersion('/jabber/fortunes', TRUE);

                    Header('Location: '.CT_BASEURL.'jabber/fortunes');
                }
            }

        if ((count($_POST) == 1 || count($_POST) == 4) && !empty($_POST['text']))
        {
            $text = $this->ct_db->cleanentry($_POST['text'], FALSE);

            if ($this->ct_session->isLogged())
            {
                $unregistered_nick = '';
                $registered_id = $_SESSION['id'];
            }
            else
            {
                $nc = $_POST['nickname'];
                $unregistered_nick = $this->ct_db->cleanentry($nc, TRUE);
                unset($nc);

                // No special chars in the nickname
                if (!ereg("^[0-9A-Za-z_-]+$", $unregistered_nick))
                    $this->form_error = i18n('No special characters in '.
                                             'nickname (Authorized characters'.
                                             ' are 0-9, A-Z and a-z).');

                // Captcha
                $sess = $_SESSION['captcha'];
                $captcha = $this->ct_db->cleanentry($_POST[$sess], TRUE);
                unset($sess);
                $captcha_ = $this->ct_db->cleanentry($_POST['captcha_'], TRUE);

                // Check captcha
                if (!ereg("^([0-9a-z]{40})$" , $captcha_))
                    exit('Error.');
                if (sha1($captcha + $_SESSION['alea']) != $captcha_)
                    $this->form_error = i18n('Please verify the captcha.');

                // Filter
                if (spamfilter($text))
                    $this->form_error = i18n('<strong>Post refused!</strong>'.
                                        ' You are an anonymous user. If you '.
                                        'want to post content without any '.
                                        'restrictions, please register and '.
                                        'login.');

                $registered_id = '';
            }

            if (!$this->form_error)
            {
                $fortune_id = $this->fortunes->add(array('text' => $text,
                                     'unregistered_nick' => $unregistered_nick,
                                     'registered_id' => $registered_id));

                deleteCacheVersion('/jabber/fortunes', TRUE);

                Header('Location: '.CT_BASEURL.'jabber/fortunes/show/'.
                                  $fortune_id);
            }
            else
            {
                $this->form_text = $text;
                $this->form_nickname = $unregistered_nick;
            }
        }
    }

    function constructView()
    {
        $construct = array();

        // Get a list of fortunes (latest or greatest)
        if ((empty($this->page[3]) || $this->page[3] == 'top') ||
            (!in_array($this->page[3], array('show', 'add')) &&
            is_numeric($this->page[3])))
        {
            $construct['__tpl__'] = 'fortunes-list.tpl';

            if (isset($this->page[3]) && $this->page[3] != 'top')
            {
                $page = $this->page[3];
                $page --;
            }
            elseif (isset($this->page[4]) && $this->page[3] == 'top')
            {
                $page = $this->page[4];
                $page --;
            }

            $max = 10;
            if(!isset($page))
            {
                $start = 0;
                $page = 0;
            }
            else
                $start = $page * $max;

            if (isset($this->page[3]) && $this->page[3] == 'top')
            {
                $fortunes_list = $this->fortunes->getTopFortunes($start, $max);
                $construct['feed'] = FALSE;
            }
            else
            {
                $fortunes_list = $this->fortunes->getLatestFortunes($start, $max);
                $construct['feed'] = i18n('Feed subscription: %(rss)s or %(atom)s.',
                           array('rss' => '<a href="rss/jabber/fortunes">'.
                                          i18n('RSS').'</a>',
                                 'atom' => '<a href="atom/jabber/fortunes">'.
                                           i18n('Atom').'</a>'));
            }

            $construct['nbfortunes'] = $fortunes_list[0];

            // Fortunes
            $fortunes = array();
            foreach ($fortunes_list[1] as $fortune)
            {
                $fort = array('id' => $fortune['id'],
                              'score' => $fortune['vote'],
                              'text' => $this->fortunes->pretty_fortune($fortune['text']));

                $construct['admin_logged'] = FALSE;
                if ($this->ct_session->isLogged())
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                        is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                        $construct['admin_logged'] = TRUE;

                array_push($fortunes, $fort);
            }
            $construct['fortunes'] = $fortunes;

            // Pagination
            $i = 0;
            $plist = '';
            if($fortunes_list[0] > $max)
            {
                while($i < ($fortunes_list[0] / $max))
                {
                    if($i != $page)
                        $plist .= '&nbsp;<a href="jabber/fortunes/'.(
                        (isset($this->page[3]) && $this->page[3] == 'top') ? 'top/' : '' ).($i + 1).'">'.
                        ($i + 1).'</a>';
                    else
                        $plist .= '&nbsp;<strong>'.($i + 1).'</strong>';

                    $i++;
                }
            }
            $construct['pagination']['list'] = $plist;

            if ($i > ($page + 1))
                $total = $max * ($page + 1);
            else
                $total = $fortunes_list[0];

            if ($fortunes_list[0] == 0)
                $write = $start;
            else
                $write = ($start + 1);

            $construct['pagination']['infos'] = i18n('%(start)d → %(max)d of %(total)d',
                                                     array('start' => $write,
                                                     'max' => $total,
                                                     'total' => $fortunes_list[0]));
        }
        // Show a fortune
        elseif ($this->page[3] == 'show')
        {
            $construct['__tpl__'] = 'fortunes-show.tpl';

            if (is_numeric($this->page[4]) && $this->fortunes->load($this->page[4]))
            {
                $fort = $this->fortunes->pretty_fortune($this->fortunes->getText());

                $construct['fortune'] = array('id' => $this->fortunes->getId(),
                                        'score' => $this->fortunes->getVote(),
                                        'text' => $fort);

                $construct['admin_logged'] = FALSE;
                if ($this->ct_session->isLogged())
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                        is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                        $construct['admin_logged'] = TRUE;
            }
            else
                exit('Error.');
        }
        // Add a fortune
        elseif ($this->page[3] == 'add')
        {
            $construct['__tpl__'] = 'fortunes-add.tpl';

            $construct['form_error'] = $this->form_error;
            $construct['form_nickname'] = $this->form_nickname;
            $construct['form_text'] = $this->form_text;
            $construct['user_logged'] = $this->ct_session->isLogged();

            if (!$construct['user_logged'])
                $construct['captcha'] = generateCaptcha();
        }
        else
            exit('Error.');

        return $construct;
    }
}
?>