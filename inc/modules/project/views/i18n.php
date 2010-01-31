<?php
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007-2010 CodingTeam (See AUTHORS and THANKS for details)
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

        if (empty($this->page[2]))
        {
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.CT_BASEURL.'projects');
            exit(); 
        }

        if (!mb_ereg("^[0-9a-z_-]+$", $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0);

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->downloads = $this->project->getDownloads();
        $this->userid = $this->project->getUserid();
        $this->translations = $this->project->getTranslations();

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error);

        $this->project_i18n = getClass('project.i18n', $this->ct_db);
        $this->baselang = $this->project_i18n->getBaseLang($this->id);

        require_once(CT_BASEDIR.'/inc/data/i18n.php');
        $this->i18n = $i18n;

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        $this->metatags = array('title' => i18n('Internationalization - %(name)s', array('name' => $this->name)));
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

        if ($this->ct_session->isLogged())
        {
            if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'translate'))
            {
                if (isset($_POST['type']) && ($_POST['type'] == 'import-pot' ||
                    $_POST['type'] == 'import-po'))
                {
                    $lang = $this->ct_db->cleanentry($_POST['lang'], TRUE);
                    if (!array_key_exists($lang, $this->i18n))
                        exit('Error.');

                    if ($_POST['type'] == 'import-pot')
                    {
                        $type = 'pot';

                        if ($this->baselang && $lang != $this->baselang)
                            $this->error->displayError(i18n('This lang is not your current base language.'), 0);
                    }
                    else
                    {
                        $type = 'po';

                        if ($this->baselang && $lang == $this->baselang)
                            $this->error->displayError(i18n('This lang is your current base language.'), 0);
                    }

                    $content_dir = CT_BASEDIR.'/public/upload/projects/'.$this->dbname.'/i18n/';
                    $tmp_file = $_FILES['file_upload']['tmp_name'];

                    if(!is_uploaded_file($tmp_file))
                        $this->form_error = i18n('File not found.');

                    if(preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $_FILES['file_upload']['name']))
                        exit('Error: Unidentified error occurred.');

                    $filename = strtolower($_FILES['file_upload']['name']);

                    if (!is_dir($content_dir))
                        mkdir($content_dir, 0755);

                    if(!move_uploaded_file($tmp_file, $content_dir.$filename))
                        $this->form_error = i18n('Error when trying to upload file.');

                    $pot = Gettext::import($content_dir.$filename);
                    $this->project_i18n->import($this->id, $pot, $lang, $type);

                    unlink($content_dir.$filename);
                    deleteCacheVersion('/project/'.$this->dbname.'/i18n', TRUE);
                }
                elseif (isset($_POST['type']) && ($_POST['type'] == 'export-po'))
                {
                    if (!isset($_POST['lang']))
                        $this->error->displayError(i18n('You have to select a language to export.'), 0);

                    $lang = $this->ct_db->cleanentry($_POST['lang'], TRUE);
                    if (!array_key_exists($lang, $this->i18n))
                        exit('Error.');

                    if ($this->baselang && $lang == $this->baselang)
                        $this->error->displayError(i18n('This lang is your current base language.'), 0);

                    $phpstruct = $this->project_i18n->export($this->id, $lang);
                    $po = Gettext::export($phpstruct, $lang, $this->name);
                    $name = $this->dbname.'-'.$lang.'.po';

                    Header('Content-Type: application/force-download');
                    Header('Content-Type: text/plain');
                    Header('Content-Disposition: attachment; filename="'.$name.'"');
                    echo $po;
                    exit();
                }
                elseif (isset($_POST['type']) && ($_POST['type'] == 'clear-db'))
                {
                    if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                        is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'translate-reset'))
                    {
                        // Fuck yeah.
                        $this->project_i18n->clean($this->id);
                        deleteCacheVersion('/project/'.$this->dbname.'/i18n', TRUE);
                    }
                    else
                        $this->error->displayError(i18n('Insufficient granted powers.'), 0);
                }
                elseif (isset($_POST['delete-proposal']))
                {
                    $tid = $_POST['delete-proposal'];
                    if (!is_numeric($tid))
                        exit('Error.');

                    if (isset($this->page[5]))
                    {
                        $lang = $this->page[5];
                        if (!array_key_exists($lang, $this->i18n))
                            exit('Error.');
                    }
                    else
                        exit('Error.');

                    if (isset($this->page[6]))
                        if (is_numeric($this->page[6]))
                            $stringid = (int)$this->page[6];
                        else
                            exit('Error.');
                    else
                        exit('Error.');

                    $this->project_i18n->deleteProposal($lang, $stringid, $tid);
                }
            }

            if (isset($_POST['quicksubmit']))
            {
                if (isset($this->page[5]))
                {
                    $lang = $this->page[5];
                    if (!array_key_exists($lang, $this->i18n))
                        exit('Error.');
                }
                else
                    exit('Error.');

                array_shift($_POST);
                foreach ($_POST as $key => $value)
                {
                    if (mb_substr($key, 0, 8) == 'whattodo')
                    {
                        $keyexp = explode('-', $key);
                        if (count($keyexp) != 2 && !is_numeric($keyexp[1]))
                            exit('Error.');

                        $stringid = (int)$keyexp[1];

                        if ($value == 'submit' && isset($_POST['prop-'.$stringid]))
                        {
                            $prop = $_POST['prop-'.$stringid];
                            $string = $this->ct_db->cleanentry($prop, TRUE);
                            $type = 'translation';

                            $this->project_i18n->pushProposal($this->id,
                              $stringid, array('string' => $string,
                                               'type'   => $type,
                                               'date'   => date('Y-m-d H:i:s'),
                                               'author' => $_SESSION['id'],
                                               'lang'   => $lang));

                            deleteCacheVersion('/project/'.$this->dbname.'/i18n/lang/'.$lang, TRUE);
                            deleteCacheVersion('/project/'.$this->dbname.'/i18n/translate/'.$lang.'/'.$stringid);
                            deleteCacheVersion('/project/'.$this->dbname.'/i18n/lang/log', TRUE);
                            deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);
                        }
                    }
                }
            }
            elseif (isset($_POST['translation_id']))
            {
                if (isset($this->page[5]))
                {
                    $lang = $this->page[5];
                    if (!array_key_exists($lang, $this->i18n))
                        exit('Error.');
                }
                else
                    exit('Error.');

                $tid = $_POST['translation_id'];
                if (!is_numeric($tid))
                    exit('Error.');

                $string = $this->ct_db->cleanentry($_POST['prop'], TRUE);

                $type = $_POST['what'];
                if (!in_array($type, array('translation', 'reformulation', 'correction')))
                    exit('Error.');

                $this->project_i18n->pushProposal($this->id, $tid,
                                     array('string' => $string,
                                           'type'   => $type,
                                           'date'   => date('Y-m-d H:i:s'),
                                           'author' => $_SESSION['id'],
                                           'lang'   => $lang));

                deleteCacheVersion('/project/'.$this->dbname.'/i18n/lang/'.$lang, TRUE);
                deleteCacheVersion('/project/'.$this->dbname.'/i18n/translate/'.$lang.'/'.$tid);
                deleteCacheVersion('/project/'.$this->dbname.'/i18n/lang/log', TRUE);
                deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);
                Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/i18n/translate/'.$lang.'/'.$tid);
            }
        }
    }

    function constructView()
    {
        $construct = array();

        if (!isset($this->page[4]))
        {
            $construct['__tpl__'] = 'i18n-default.tpl';

            $construct['_dbname'] = $this->dbname;

            $construct['is_admin'] = FALSE;
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $construct['is_admin'] = TRUE;

            $global_siza = 0;
            $global_sizb = 0;
            $global_contribs = array();

            $construct['langs'] = array();
            $i18n_list = explode(' ', $this->translations);
            $where = array('is_active' => TRUE);
            foreach ($i18n_list as $lang)
                if (!empty($lang))
                {
                    if ($this->baselang && $lang == $this->baselang)
                        continue;

                    $stats = $this->project_i18n->getStatistics($this->id,
                                                                $where,
                                                                $lang);

                    if ($stats['translate'] > 0)
                    {
                        $size = $stats['netproposals'] * 100 / $stats['translate'];

                        $siza = ($stats['netproposals'] * 100 / $stats['translate']);
                        $sizb = ($stats['translate'] * 100 / $stats['translate']) - $siza;
                    }
                    else
                    {

                        $size = $siza = 0;
                        $sizb = 100;
                    }
                    $size = round($size, 2);

                    $txt = i18n('%(done)s string(s) on %(total)s are translated.',
                     array('done'  => '<strong>'.$stats['netproposals'].'</strong>',
                           'total' => '<strong>'.$stats['translate'].'</strong>'));

                    $contribs = $this->project_i18n->getContributorsNumber($this->id, $lang);

                    $global_siza += $stats['netproposals'];
                    $global_sizb += $stats['translate'];

                    foreach ($contribs[0] as $ctrib)
                        array_push($global_contribs, $ctrib);

                    array_push($construct['langs'], array($lang,
                                                          $this->i18n[$lang],
                                                          (int)($siza * 4),
                                                          (int)($sizb * 4),
                                                          $size,
                                                          $txt,
                                                          $contribs[1]));
                }

            $global_contribs_unique = array_unique($global_contribs);

            $construct['global_contribs'] = count($global_contribs_unique);
            $construct['global_text'] = i18n('%(done)s string(s) on %(total)s are translated.',
                     array('done'  => '<strong>'.$global_siza.'</strong>',
                           'total' => '<strong>'.$global_sizb.'</strong>'));

            if ($global_sizb > 0)
            {
                $gsiza = ($global_siza * 100 / $global_sizb);
                $gsizb = ($global_sizb * 100 / $global_sizb) - $gsiza;

                $construct['global_size'] = round($global_siza / $global_sizb * 100, 2);

                $construct['global_bar_siza'] = (int)($gsiza * 4);
                $construct['global_bar_sizb'] = (int)($gsizb * 4);
            }
            else
            {
                $construct['global_size'] = 0;
                $construct['global_bar_siza'] = 0;
                $construct['global_bar_sizb'] = 400;
            }
        }
        elseif (isset($this->page[4]) && $this->page[4] == 'admin')
        {
            $construct['__tpl__'] = 'i18n-admin.tpl';

            $is_admin = FALSE;
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $is_admin = TRUE;

            if (!$is_admin)
                $this->error->displayError(i18n('Access denied.'), 0);

            $construct['langs'] = array();
            $i18n_list = explode(' ', $this->translations);
            foreach ($i18n_list as $lang)
                if (!empty($lang))
                    $construct['langs'][$lang] = $this->i18n[$lang];

            $construct['exportlangs'] = array();
            foreach ($construct['langs'] as $key => $value)
                if ($this->baselang && $key != $this->baselang)
                    $construct['exportlangs'][$key] = $value;

            $construct['form_error'] = $this->form_error;
        }
        elseif (isset($this->page[4]) && $this->page[4] == 'lang')
        {
            $construct['__tpl__'] = 'i18n-lang.tpl';

            $construct['_prjname'] = $this->dbname;

            $construct['is_logged'] = FALSE;
            if ($this->ct_session->isLogged())
                $construct['is_logged'] = TRUE;

            if (isset($this->page[5]))
            {
                $lang = $this->page[5];
                if (!array_key_exists($lang, $this->i18n))
                    exit('Error.');

                if ($this->baselang && $lang == $this->baselang)
                    $this->error->displayError(i18n('This is already translated!'), 0);

                $i18n_list = explode(' ', $this->translations);
                if (!in_array($lang, $i18n_list))
                    $this->error->displayError(i18n('This language is not available.'), 0);
            }
            else
                exit('Error.');

            $construct['langname'] = $this->i18n[$lang];
            $construct['_lang'] = $lang;

            if (isset($this->page[6]) && is_numeric($this->page[6]))
                $page = ($this->page[6] - 1);
            else
                $page = FALSE;

            $max = 30;
            if(!$page)
            {
                $start = 0;
                $page = 0;
            }
            else
                $start = $page * $max;

            if (isset($_GET['filter']))
            {
                if (!in_array($_GET['filter'], array('all', 'translated', 'untranslated')))
                    exit('Error.');

                $construct['filter'] = $_GET['filter'];
            }
            else
                $construct['filter'] = 'all';

            if (!isset($_GET['filter']) || $_GET['filter'] == 'all')
            {
                $f = '';
                $where = array('is_active' => TRUE);
            }
            elseif ($_GET['filter'] == 'translated')
            {
                $f = '/?filter=translated';
                $where = array('is_translated' => TRUE, 'is_active' => TRUE);
            }
            elseif ($_GET['filter'] == 'untranslated')
            {
                $f = '/?filter=untranslated';
                $where = array('is_translated' => FALSE, 'is_active' => TRUE);
            }

            $strings = $this->project_i18n->getStrings($this->id, $lang,
                       $where, 'ORDER BY id ASC LIMIT '.$start.','.$max);

            $stats = $this->project_i18n->getStatistics($this->id, $where, $lang);
            $nb_strings = $stats['translate'];
            $i = 0;

            $construct['pagination']['links'] = '';
            if($nb_strings > $max)
            {
                while($i < ($nb_strings / $max))
                {
                    if($i != $page)
                    {
                        $construct['pagination']['links'] .= '&nbsp;<a href="project/'.$this->dbname.'/i18n/lang/'.$this->page[5];
                        if ($i != 0)
                            $construct['pagination']['links'] .= '/'.($i + 1);
                        $construct['pagination']['links'] .= $f.'">'.($i + 1).'</a>';
                    }
                    else
                    {
                        $construct['pagination']['links'] .= '&nbsp;<b>'.($i + 1).'</b>';
                    }

                    $i++;
                }
            }

            if ($i > ($page + 1))
                $total = $max * ($page + 1);
            else
                $total = $nb_strings;

            if ($nb_strings == 0)
                $write = $start;
            else
                $write = ($start + 1);

            $construct['pagination']['infos'] = i18n('%(start)d → %(max)d of %(total)d',
                                                     array('start' => $write,
                                                           'max'   => $total,
                                                           'total' => $nb_strings));

            $construct['pagination']['current'] = $page;

            $h = array('translation'   => i18n('Translation'),
                       'reformulation' => i18n('Reformulation'),
                       'correction'    => i18n('Correction'));

            $construct['strings'] = array();
            foreach ($strings as $iter)
            {
                $item = $iter[0];
                $props = $iter[1];

                if ($construct['filter'] == 'translated' && count($props) == 0)
                    continue;

                if ($construct['filter'] == 'untranslated' && count($props) > 0)
                    continue;

                $string = htmlspecialchars($item['text']);

                $arprops = array();
                $i = 0;
                foreach ($props as $prop)
                {
                    $i ++;
                    $stxt = htmlspecialchars($prop['text']);

                    $user = getUser($prop['authorid'], $this->ct_db);
                    $nickname = htmlspecialchars($user->getNickname());
                    $nick = '<a href="users/show/'.$nickname.'">'.$nickname.'</a>';

                    $date = i18nDate($prop['datetime'], $this->lang);

                    $txt = i18n('Revision #%(r)d by %(author)s on %(date)s.',
                                array('r'      => $i,
                                      'author' => $nick,
                                      'date'   => $date));

                    array_push($arprops, array('string' => $stxt,
                                               'type'   => $h[$prop['type']],
                                               'author' => $nick,
                                               'date'   => $date,
                                               'txt'    => $txt));
                }

                if (count($arprops) > 0)
                    $cur = $arprops[count($arprops)-1];
                else
                    $cur = -1;

                array_push($construct['strings'],
                           array('string' => $string,
                                 'id'     => $item['id'],
                                 'nprops' => count($arprops),
                                 'props'  => $arprops,
                                 'cur'    => $cur));
            }

            $contribs = $this->project_i18n->getContributorsNumber($this->id, $lang);
            $users = array();
            foreach ($contribs[0] as $us)
            {
                $user = getUser($us, $this->ct_db);
                $nickname = htmlspecialchars($user->getNickname());
                $nick = '<a href="users/show/'.$nickname.'">'.$nickname.'</a>';

                array_push($users, $nick);
            }
            natcasesort($users);

            $construct['contribs_number'] = $contribs[1];
            $construct['contribs_users'] = implode(', ', $users);
        }
        elseif (isset($this->page[4]) && $this->page[4] == 'translate')
        {
            $construct['__tpl__'] = 'i18n-translate.tpl';

            $construct['_prjname'] = $this->dbname;

            $construct['_is_projectadmin'] = FALSE;
            if ($this->ct_session->isLogged())
                if (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                    is_affiliation($_SESSION['id'], $this->id, $this->ct_db))
                    $construct['_is_projectadmin'] = TRUE;

            $construct['is_logged'] = FALSE;
            if ($this->ct_session->isLogged())
                $construct['is_logged'] = TRUE;

            if (isset($this->page[5]))
            {
                $lang = $this->page[5];
                if (!array_key_exists($lang, $this->i18n))
                    exit('Error.');

                if ($this->baselang && $lang == $this->baselang)
                    $this->error->displayError(i18n('This is already translated!'), 0);

                $i18n_list = explode(' ', $this->translations);
                if (!in_array($lang, $i18n_list))
                    $this->error->displayError(i18n('This language is not available.'), 0);
            }
            else
                exit('Error.');

            $construct['langname'] = $this->i18n[$lang];
            $construct['_lang'] = $lang;

            if (isset($this->page[6]))
                if (is_numeric($this->page[6]))
                    $stringid = (int)$this->page[6];
                else
                    exit('Error.');
            else
                exit('Error.');

            $strings = $this->project_i18n->getStrings($this->id, $lang, array('id' => $stringid));

            $h = array('translation'   => i18n('Translation'),
                       'reformulation' => i18n('Reformulation'),
                       'correction'    => i18n('Correction'));

            $iter = $strings[0];
            $item = $iter[0];
            $props = $iter[1];

            $string = htmlspecialchars($item['text']);

            $arprops = array();
            $i = 0;
            foreach ($props as $prop)
            {
                $i ++;
                $stxt = htmlspecialchars($prop['text']);

                $user = getUser($prop['authorid'], $this->ct_db);
                $nickname = htmlspecialchars($user->getNickname());
                $nick = '<a href="users/show/'.$nickname.'">'.$nickname.'</a>';

                $date = i18nDate($prop['datetime'], $this->lang);

                $txt = i18n('Revision #%(r)d by %(author)s on %(date)s.',
                            array('r'      => $i,
                                  'author' => $nick,
                                  'date'   => $date));

                array_push($arprops, array('string' => $stxt,
                                           'type'   => $h[$prop['type']],
                                           'author' => $nick,
                                           'date'   => $date,
                                           'txt'    => $txt,
                                           'id'     => $prop['id']));
            }
            krsort($arprops);

            if (count($arprops) > 0)
                $cur = $arprops[count($arprops)-1];
            else
                $cur = -1;

            $refs = htmlspecialchars($item['references']);
            $refs = str_replace(' ', '<br />', $refs);

            $construct['string']['string'] = $string;
            $construct['string']['id'] = $item['id'];
            $construct['string']['nprops'] = count($arprops);
            $construct['string']['props'] = $arprops;
            $construct['string']['cur'] = $cur;
            $construct['string']['refs'] = $refs;
        }
        elseif (isset($this->page[4]) && $this->page[4] == 'log')
        {
            $construct['__tpl__'] = 'i18n-log.tpl';

            $construct['_prjname'] = $this->dbname;

            $date = htmlspecialchars($this->page['5']);
            $exp = explode('-', $date);
            if (count($exp) == 3 && is_numeric($exp[0]) &&
                is_numeric($exp[1]) &&  is_numeric($exp[2]))
                $afterdate = date('Y-m-d', mktime(0, 0, 0, $exp[1],
                                                  $exp[2] + 1, $exp[0]));
            else
                exit('Error.');

            $sql = $this->project_i18n->getTranslationsByInterval($this->id, $afterdate, 1);
            $results = $sql[1];
            if (count($results) == 0)
                $this->error->displayError(i18n('No history available.'), 0);

            $construct['date'] = i18nDate($date, $this->lang);

            $langs = array();
            foreach ($results as $item)
            {
                $user = getUser($item['authorid'], $this->ct_db);
                $nick = '<a href="users/show/'.
                        htmlspecialchars($user->getNickname()).'">'.
                        htmlspecialchars($user->getNickname()).'</a>';
                $nck = htmlspecialchars($user->getNickname());

                if (!array_key_exists($item['lang'], $langs))
                    $langs[$item['lang']] = array();

                if (!array_key_exists($nick, $langs[$item['lang']]))
                    $langs[$item['lang']][$nick] = array();

                if (!in_array($item['id'], $langs[$item['lang']][$nick]))
                    $langs[$item['lang']][$nick][$item['id']] = array(
                    'text_id'  => $item['text_id'],
                    'text'     => htmlspecialchars($item['text']),
                    'datetime' => i18nDate($item['datetime'], $this->lang),
                    'nickname' => $nick,
                    'lang'     => $item['lang']);
            }

            $construct['items'] = $langs;
            $construct['_langs'] = $this->i18n;
        }

        return $construct;
    }
}
?>