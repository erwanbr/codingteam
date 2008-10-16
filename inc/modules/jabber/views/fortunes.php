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
        $this->metatags = array('title'       => i18n('Fortunes - Jabber'),
                                'description' => '',
                                'keywords'    => ''
                               );

        // Add feed
        if (empty($this->page[3])|| (!in_array($this->page[3], array('show', 'add')) && is_numeric($this->page[3])))
            $this->metatags['feed'] = 'jabber/fortunes';

        // Fortunes class
        $this->fortunes = getClass('jabber.fortunes', $this->ct_db);

        // Vote for a fortune
        if ($this->page[3] == 'vote' && is_numeric($this->page[4]) && in_array($this->page[5], array('good', 'bad')))
        {
            if ($this->fortunes->load($this->page[4]) && !isset($_COOKIE['ct-fortune-vote'.$this->page[4]]))
            {
                setcookie('ct-fortune-vote'.$this->page[4], $this->page[5], time() + 24 * 60 * 60, '/');  
                $votes = $this->fortunes->getVote();

                if ($this->page[5] == 'good')
                    $this->fortunes->setVote($votes + 1);
                elseif ($this->page[5] == 'bad')
                    $this->fortunes->setVote($votes - 1);
            }
            else
                $this->error->displayError(i18n('Fortune not found or vote already counted for today.'), 0);

            deleteCacheVersion('/jabber/fortunes', TRUE);

            global $baseurl;
            Header('Location: '.$baseurl.'jabber/fortunes/show/'.$this->page[4]);
        }
    }

    function showFeed()
    {
        global $baseurl;
        $feed_array['title'] = i18n('Fortunes');
        $feed_array['link'] = $baseurl.'jabber/fortunes';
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
                $feed_array['threads'][$i]['guid'] = $baseurl.'jabber/fortunes/show/'.$list[1][$i]['id'];
                $feed_array['threads'][$i]['link'] = $baseurl.'jabber/fortunes/show/'.$list[1][$i]['id'];
                $feed_array['threads'][$i]['dc:creator'] = $nick;
                $feed_array['threads'][$i]['description'] = $this->fortunes->pretty_fortune($list[1][$i]['text']);
            }
        }

        return $feed_array;
    }

    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if ($this->ct_session->isLogged())
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
            {
                if (isset($_POST['delete-fortune']))
                {
                    $fid = $this->ct_db->cleanentry($_POST['delete-fortune'], FALSE);

                    $this->fortunes->remove($fid);

                    deleteCacheVersion('/jabber/fortunes', TRUE);

                    global $baseurl;
                    Header('Location: '.$baseurl.'jabber/fortunes');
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
                $unregistered_nick = $this->ct_db->cleanentry($_POST['nickname'], TRUE);

                // No special chars in the nickname
                if (!ereg("^[0-9A-Za-z_-]+$", $unregistered_nick))
                    $this->form_error = i18n('No special characters in nickname (Authorized characters are 0-9, A-Z and a-z).');

                // Captcha
                $captcha = $this->ct_db->cleanentry($_POST[$_SESSION['captcha']], TRUE);
                $captcha_ = $this->ct_db->cleanentry($_POST['captcha_'], TRUE);

                // Check captcha
                if (!ereg("^([0-9a-z]{40})$" , $captcha_))
                    exit('Error.');
                if (sha1($captcha + $_SESSION['alea']) != $captcha_)
                    $this->form_error = i18n('Please verify the captcha.');

                $registered_id = '';
            }

            if (!$this->form_error)
            {
                $fortune_id = $this->fortunes->add(array('text' => $text,
                                                         'unregistered_nick' => $unregistered_nick,
                                                         'registered_id' => $registered_id
                                                        ));

                deleteCacheVersion('/jabber/fortunes', TRUE);

                global $baseurl;
                Header('Location: '.$baseurl.'jabber/fortunes/show/'.$fortune_id);
            }
        }
    }

    function showPage()
    {
        $this->maincontent .= '<h1>'.i18n('Fortunes').'</h1>
        <a href="jabber/fortunes/add">'.i18n('Add a new fortune').'</a>';

        if ((empty($this->page[3]) || $this->page[3] == 'top') || (!in_array($this->page[3], array('show', 'add')) && is_numeric($this->page[3])))
        {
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
            if(!$page)
            {
                $start = 0;
                $page = 0;
            }
            else
                $start = $page * $max;

            if ($this->page[3] == 'top')
                $fortunes_list = $this->fortunes->getTopFortunes($start, $max);
            else
            {
                $fortunes_list = $this->fortunes->getLatestFortunes($start, $max);

                $this->maincontent .= '<div class="feed" style="background-image: url(\'public/images/feed.png\');">
                '.i18n('Feed subscription: %(rss)s or %(atom)s.', array('rss' => '<a href="rss/jabber/fortunes">'.i18n('RSS').'</a>',
                                                                        'atom' => '<a href="atom/jabber/fortunes">'.i18n('Atom').'</a>')).'</div>';
            }

            $this->maincontent .= '<h2>'.i18n('Browsing %(n)d fortunes', array('n' => $fortunes_list[0])).'</h2>';

            foreach ($fortunes_list[1] as $fortune)
            {
                $this->maincontent .= '<div class="fortune">
                <div class="vote">
                  <a href="jabber/fortunes/vote/'.$fortune['id'].'/bad" rel="nofollow"><img src="public/images/icons/actions/list-remove.png" alt="-" style="width: 8px;" /></a>
                  '.$fortune['vote'].'
                  <a href="jabber/fortunes/vote/'.$fortune['id'].'/good" rel="nofollow"><img src="public/images/icons/actions/list-add.png" alt="+" style="width: 8px;" /></a>
                </div>

                <h1><a href="jabber/fortunes/show/'.$fortune['id'].'">'.i18n('Show this fortune').'</a></h1>

                <p>
                '.$this->fortunes->pretty_fortune($fortune['text']).'
                </p>';

                if ($this->ct_session->isLogged())
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                        $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post">
                      <p style="padding:0;margin:0;">
                        <input type="hidden" name="delete-fortune" value="'.$fortune['id'].'" />
                        <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin:0;"
                         onclick="javascript: return confirm(\''.i18n('Do you really want to delete this fortune?').'\');" />
                      </p>
                    </form>';

                $this->maincontent .= '</div>'; 

            }

            $this->maincontent .= '<table style="width: 100%;"><tfoot>
            <tr>
            <td style="width: 80%;">';
            $i = 0;

            if($fortunes_list[0] > $max)
            {
                while($i < ($fortunes_list[0] / $max))
                {
                    if($i != $page)
                        $this->maincontent .= '&nbsp;<a href="jabber/fortunes/'.( ($this->page[3] == 'top') ? 'top/' : '' ).($i + 1).'">'.($i + 1).'</a>';
                    else
                        $this->maincontent .= '&nbsp;<b>'.($i + 1).'</b>';

                    $i++;
                }
            }

            if ($i > ($page + 1))
                $total = $max * ($page + 1);
            else
                $total = $fortunes_list[0];

            if ($fortunes_list[0] == 0)
                $write = $start;
            else
                $write = ($start + 1);
            
            $this->maincontent .= '</td>
            <td style="text-align: right;">'.i18n('%(start)d → %(max)d of %(total)d',
                                                  array('start' => $write,
                                                        'max' => $total,
                                                        'total' => $fortunes_list[0]
                                                 )).'</td>
            </tr>
            </tfoot>
            </table>';
        }
        elseif ($this->page[3] == 'show')
        {
            if (is_numeric($this->page[4]) && $this->fortunes->load($this->page[4]))
            {
                $this->maincontent .= '<h2>'.i18n('Showing fortune #%(id)d', array('id' => $this->page[4])).'</h2>';

                $this->maincontent .= '<div class="fortune">
                <div class="vote">
                  <a href="jabber/fortunes/vote/'.$this->fortunes->getId().'/bad" rel="nofollow"><img src="public/images/icons/actions/list-remove.png" alt="-" style="width: 8px;" /></a>
                  '.$this->fortunes->getVote().'
                  <a href="jabber/fortunes/vote/'.$this->fortunes->getId().'/good" rel="nofollow"><img src="public/images/icons/actions/list-add.png" alt="+" style="width: 8px;" /></a>
                </div>

                <h1><a href="jabber/fortunes/show/'.$this->fortunes->getId().'">'.i18n('Permanent link').'</a></h1>

                <p>
                '.$this->fortunes->pretty_fortune($this->fortunes->getText()).'
                </p>';

                if ($this->ct_session->isLogged())
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) || is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                        $this->maincontent .= '<form action="'.getURLbyTags($this->page).'" method="post">
                      <p style="padding:0;margin:0;">
                        <input type="hidden" name="delete-fortune" value="'.$this->fortunes->getId().'" />
                        <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin:0;"
                         onclick="javascript: return confirm(\''.i18n('Do you really want to delete this fortune?').'\');" />
                      </p>
                    </form>';

                $this->maincontent .= '</div>'; 

            }
            else
                exit('Error.');
        }
        elseif ($this->page[3] == 'add')
        {
            $this->maincontent .= '<h2>'.i18n('Add a fortune').'</h2>';

            if (is_string($this->form_error))
                $this->maincontent .= '<div class="box error">'.$this->form_error.'</div>';

            $this->maincontent .= '<form action="'.getURLByTags($this->page).'" method="post">
            <p>
            <strong>'.i18n('Fortune:').'</strong><br />
            <textarea name="text" cols="100" rows="10" style="width: 98%;"></textarea>';

            if (!$this->ct_session->isLogged())
            {
                $captcha = generateCaptcha();

                $this->maincontent .= '<div style="margin: 20px;width: 280px;border-left: 1px #ccc solid;padding-left: 15px;">
                <strong>'.i18n('Captcha security:').'</strong><br />
                '.i18n('In order to check you are not a robot, please answer to that simple question:').'<br />
                <div class="justify">'.$captcha[0].' + '.$captcha[1].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="text" style="width:40px;" maxlength="255" name="'.$_SESSION['captcha'].'" value="" />
                    <input type="text" name="captcha_" value="'.$captcha[2].'" class="captcha" /></div><br />
                <strong>'.i18n('Nickname:').'</strong><br />
                <input type="text" style="width: 98%;" maxlength="255" name="nickname" value="';
                if (!empty($this->form_nickname))
                    echo htmlspecialchars($this->form_nickname);
                $this->maincontent .= '" /></div>';
            }
            else
                $this->maincontent .= '<br /><br />';

            $this->maincontent .= '<input type="submit" class="submit" value="'.i18n('Quote it!').'" />
            </p>
            </form>';
        }
        else
            exit('Error.');

        return $this->maincontent;
    }
}
?>