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
    public $baselang,
           $config,
           $dbname,
           $downloads,
           $features,
           $form_error,
           $i18n,
           $id,
           $isprivate,
           $isvalid,
           $name,
           $project,
           $project_i18n,
           $translations,
           $userid;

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

        if (!preg_match('/^[0-9a-z_-]+$/D', $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError(i18n('Project not found.'), 0, '404 Not Found');

        $this->id = $this->project->getId();
        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->downloads = $this->project->getDownloads();
        $this->userid = $this->project->getUserid();
        $this->translations = $this->project->getTranslations();
        $this->features = $this->project->getFeatures();

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'i18n');

        $this->project_i18n = getClass('project.i18n', $this->ct_db);
        $this->baselang = $this->project_i18n->getBaseLang($this->id);

        require_once(CT_BASEDIR.'/inc/data/i18n.php');
        $this->i18n = $i18n;

        require_once(CT_BASEDIR.'/inc/modules/project/models/i18n.php');
        require_once(CT_BASEDIR.'/inc/modules/project/templates/translations-ui.php');

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        $this->metatags = array('title'      => i18n('Internationalization - %(name)s', array('name' => $this->name)),
                                'javascript' => array('public/translations.js'));
    }

    function showFeed()
    {
    }


    /**
     * The language given in the address, checked
     */
    private function pageLang()
    {
        if (!isset($this->page[5]) || !is_string($this->page[5]) ||
            !array_key_exists($this->page[5], $this->i18n))
            exit('Error.');

        return $this->page[5];
    }


    /**
     * The translations typed for a string: one text, or one per plural form
     *
     * @return
     *   The stored translation, FALSE when a form is empty.
     */
    private function postedTranslation($string, $lang, $prefix)
    {
        list($context, $forms) = Gettext::split($string['text']);

        if (count($forms) > 1)
        {
            list($nplurals) = Gettext::pluralForms($lang);
            $values = array();
            for ($i = 0; $i < $nplurals; $i++)
            {
                $value = isset($_POST[$prefix.'-'.$i]) ? (string)$_POST[$prefix.'-'.$i] : '';
                if (trim($value) === '')
                    return FALSE;

                $values[] = Gettext::escape($value);
            }

            return implode(Gettext::FORM_SEP, $values);
        }

        $value = isset($_POST[$prefix]) ? (string)$_POST[$prefix] : '';
        if (trim($value) === '')
            return FALSE;

        return Gettext::escape($value);
    }


    private function clearCache($lang, $stringid=FALSE)
    {
        deleteCacheVersion('/project/'.$this->dbname.'/i18n');
        deleteCacheVersion('/project/'.$this->dbname.'/i18n/lang/'.$lang, TRUE);
        if ($stringid)
            deleteCacheVersion('/project/'.$this->dbname.'/i18n/translate/'.$lang.'/'.$stringid);
        deleteCacheVersion('/project/'.$this->dbname.'/i18n/log', TRUE);
        deleteCacheVersion('/project/'.$this->dbname.'/timeline', TRUE);
    }


    private function canModerate()
    {
        return $this->ct_session->isLogged() &&
               (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                is_affiliation($_SESSION['id'], $this->id, $this->ct_db, 'translate'));
    }


    function treatForms()
    {
        // Start error handler
        $this->form_error = 0;

        // Clean POST values
        foreach ($_POST as $key => $value)
            if (!is_scalar($value))
                exit('Error.');

        if (!$this->ct_session->isLogged() || count($_POST) == 0)
            return;

        $here = CT_BASEURL.ltrim(getURLbyTags($this->page), '/');

        // Delete a proposal (moderation)
        if (isset($_POST['delete-proposal']))
        {
            if (!$this->canModerate())
                $this->error->displayError(i18n('Insufficient granted powers.'), 0);

            $tid = $_POST['delete-proposal'];
            $lang = $this->pageLang();
            if (!is_numeric($tid) || !isset($this->page[6]) || !is_numeric($this->page[6]))
                exit('Error.');

            $stringid = (int)$this->page[6];
            $this->project_i18n->deleteProposal($lang, $stringid, (int)$tid, $this->id);
            $this->clearCache($lang, $stringid);

            Header('Location: '.$here.'?deleted=1');
            exit();
        }

        // Several translations from a language page
        if (isset($_POST['quicksubmit']))
        {
            $lang = $this->pageLang();

            $ids = array();
            foreach ($_POST as $key => $value)
                if (preg_match('/^prop-(\d+)(?:-\d+)?$/D', $key, $match) && trim($value) !== '')
                    $ids[(int)$match[1]] = TRUE;

            $saved = $incomplete = 0;
            foreach (array_keys($ids) as $stringid)
            {
                $strings = $this->ct_db->select('projects_i18n',
                                                array('id' => $stringid,
                                                      'projectid' => $this->id));
                if (count($strings) != 1)
                    continue;

                $string = $this->postedTranslation($strings[0], $lang, 'prop-'.$stringid);
                if ($string === FALSE)
                {
                    $incomplete ++;
                    continue;
                }

                // The current translation typed again is not a new one
                $latest = $this->ct_db->select('projects_i18n_proposals',
                                               array('text_id' => $stringid, 'lang' => $lang),
                                               '*', 'ORDER BY id DESC LIMIT 1');
                if (count($latest) == 1 && $latest[0]['text'] === $string)
                    continue;

                $this->project_i18n->pushProposal($this->id, $stringid,
                    array('string' => $string,
                          'type'   => (count($latest) == 1) ? 'correction' : 'translation',
                          'date'   => date('Y-m-d H:i:s'),
                          'author' => $_SESSION['id'],
                          'lang'   => $lang));

                $this->clearCache($lang, $stringid);
                $saved ++;
            }

            $query = $_GET;
            unset($query['saved'], $query['incomplete']);
            $query['saved'] = $saved;
            if ($incomplete > 0)
                $query['incomplete'] = $incomplete;

            Header('Location: '.$here.'?'.http_build_query($query));
            exit();
        }

        // One translation from a string page
        if (isset($_POST['translation_id']))
        {
            $lang = $this->pageLang();

            $tid = $_POST['translation_id'];
            if (!is_numeric($tid))
                exit('Error.');

            $type = isset($_POST['what']) ? $_POST['what'] : 'translation';
            if (!in_array($type, array('translation', 'reformulation', 'correction')))
                exit('Error.');

            $strings = $this->ct_db->select('projects_i18n',
                                            array('id' => (int)$tid,
                                                  'projectid' => $this->id));
            if (count($strings) != 1)
                $this->error->displayError(i18n('This string does not exist.'), 0, '404 Not Found');

            $string = $this->postedTranslation($strings[0], $lang, 'prop');
            if ($string === FALSE)
            {
                Header('Location: '.$here.'?empty=1#tr-form');
                exit();
            }

            // The current translation sent again is not a new version
            $latest = $this->ct_db->select('projects_i18n_proposals',
                                           array('text_id' => (int)$tid, 'lang' => $lang),
                                           '*', 'ORDER BY id DESC LIMIT 1');
            if (count($latest) == 1 && $latest[0]['text'] === $string)
                $type = FALSE;

            if ($type !== FALSE)
            {
                $this->project_i18n->pushProposal($this->id, (int)$tid,
                                     array('string' => $string,
                                           'type'   => $type,
                                           'date'   => date('Y-m-d H:i:s'),
                                           'author' => $_SESSION['id'],
                                           'lang'   => $lang));

                $this->clearCache($lang, (int)$tid);
            }

            // Go on with the next string to translate, when asked
            if (!empty($_POST['next']) && is_numeric($_POST['next']))
                Header('Location: '.CT_BASEURL.'project/'.$this->dbname.'/i18n/translate/'.$lang.'/'.(int)$_POST['next']);
            else
                Header('Location: '.$here.'?saved=1');
            exit();
        }
    }


    /**
     * The informations shown for a proposal
     */
    private function proposalInfos($prop)
    {
        $user = getUser($prop['authorid'], $this->ct_db);

        return array('id'       => $prop['id'],
                     'type'     => $prop['type'],
                     'forms'    => Gettext::forms($prop['text']),
                     'author'   => show_user_infos((int)$prop['authorid'], $this->ct_db, $this->lang, 'simple'),
                     'avatar'   => show_user_infos((int)$prop['authorid'], $this->ct_db, $this->lang, 'mini'),
                     'nickname' => htmlspecialchars($user->getNickname()),
                     'date'     => i18nDate($prop['datetime'], $this->lang, TRUE),
                     'date_abs' => i18nDate($prop['datetime'], $this->lang));
    }


    /**
     * The informations shown for a string
     */
    private function stringInfos($item, $props)
    {
        list($context, $forms) = Gettext::split($item['text']);

        $refs = array();
        foreach (explode(' ', $item['references']) as $ref)
            if ($ref !== '')
                $refs[] = htmlspecialchars($ref);

        $current = (count($props) > 0) ? $this->proposalInfos($props[count($props) - 1]) : FALSE;

        return array('id'      => $item['id'],
                     'context' => $context,
                     'forms'   => $forms,
                     'plural'  => (count($forms) > 1),
                     'refs'    => $refs,
                     'nrev'    => count($props),
                     'current' => $current);
    }


    function constructView()
    {
        $construct = array();

        $construct['_dbname'] = $this->dbname;
        $construct['_prjname'] = $this->dbname;
        $construct['_project_name'] = $this->name;
        $construct['ui_lang'] = $this->lang;
        $construct['is_logged'] = $this->ct_session->isLogged();
        $construct['can_moderate'] = $this->canModerate();
        $construct['is_admin'] = $this->ct_session->isLogged() &&
                                 (is_level($_SESSION['id'], 'administrator', $this->ct_db) ||
                                  is_affiliation($_SESSION['id'], $this->id, $this->ct_db));

        // The languages of the project
        $construct['languages'] = array();
        foreach (explode(' ', $this->translations) as $lang)
            if (!empty($lang) && isset($this->i18n[$lang]) &&
                !($this->baselang && $lang == $this->baselang))
                $construct['languages'][$lang] = $this->i18n[$lang];
        asort($construct['languages']);

        $construct['baselang'] = ($this->baselang && isset($this->i18n[$this->baselang])) ? $this->i18n[$this->baselang] : FALSE;

        if (!isset($this->page[4]) || $this->page[4] === '')
        {
            $construct['__tpl__'] = 'i18n-default.tpl';

            list($total, $summary) = $this->project_i18n->getSummary($this->id);
            $construct['total'] = $total;

            $construct['langs'] = array();
            $sum = 0;
            foreach ($construct['languages'] as $lang => $name)
            {
                $done = isset($summary[$lang]) ? min($summary[$lang]['translated'], $total) : 0;
                $latest = FALSE;
                if (isset($summary[$lang]) && $summary[$lang]['latest'])
                    $latest = $this->proposalInfos($summary[$lang]['latest']);

                $construct['langs'][] = array('code'         => $lang,
                                              'name'         => $name,
                                              'translated'   => $done,
                                              'untranslated' => $total - $done,
                                              'percent'      => ($total > 0) ? floor($done * 1000 / $total) / 10 : 0,
                                              'contributors' => isset($summary[$lang]) ? $summary[$lang]['contributors'] : 0,
                                              'latest'       => $latest);
                $sum += $done;
            }

            usort($construct['langs'], function ($a, $b) {
                return ($b['percent'] <=> $a['percent']) ?: strcoll($a['name'], $b['name']);
            });

            $construct['global_percent'] = (count($construct['langs']) > 0 && $total > 0) ?
                floor($sum * 1000 / ($total * count($construct['langs']))) / 10 : 0;
            $construct['complete'] = count(array_filter($construct['langs'], function ($l) { return $l['untranslated'] == 0 && $l['translated'] > 0; }));

            $contribs = $this->project_i18n->getContributorsNumber($this->id);
            $construct['global_contribs'] = $contribs[1];

            $construct['recent'] = array();
            foreach ($this->project_i18n->getRecentProposals($this->id, 6) as $prop)
            {
                list($context, $forms) = Gettext::split($prop['base_text']);
                $infos = $this->proposalInfos($prop);
                $infos['text_id'] = $prop['text_id'];
                $infos['lang'] = $prop['lang'];
                $infos['langname'] = isset($this->i18n[$prop['lang']]) ? $this->i18n[$prop['lang']] : htmlspecialchars($prop['lang']);
                $infos['original'] = $forms[0];
                $construct['recent'][] = $infos;
            }
        }
        elseif ($this->page[4] == 'lang')
        {
            $construct['__tpl__'] = 'i18n-lang.tpl';

            $lang = $this->pageLang();
            if ($this->baselang && $lang == $this->baselang)
                $this->error->displayError(i18n('This is already translated!'), 0);
            if (!isset($construct['languages'][$lang]))
                $this->error->displayError(i18n('This language is not available.'), 0);

            $construct['langname'] = $this->i18n[$lang];
            $construct['_lang'] = $lang;
            list($construct['nplurals'], , $construct['examples']) = Gettext::pluralForms($lang);

            // Filter and search
            $filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
            if (!is_string($filter) || !in_array($filter, array('all', 'translated', 'untranslated')))
                $filter = 'all';
            $q = (isset($_GET['q']) && is_string($_GET['q'])) ? trim(mb_substr($_GET['q'], 0, 100)) : '';

            $construct['filter'] = $filter;
            $construct['q'] = $q;

            $catalog = $this->project_i18n->getCatalog($this->id, $lang);
            $counts = array('all' => 0, 'translated' => 0, 'untranslated' => 0);
            $selected = array();
            foreach ($catalog as $iter)
            {
                list($item, $props) = $iter;
                $state = (count($props) > 0) ? 'translated' : 'untranslated';

                if ($q !== '')
                {
                    $haystack = Gettext::unescape(str_replace(array(Gettext::CONTEXT_SEP, Gettext::FORM_SEP), ' ', $item['text'])).' '.
                                ((count($props) > 0) ? Gettext::unescape($props[count($props) - 1]['text']) : '').' #'.$item['id'];
                    if (mb_stripos($haystack, $q) === FALSE)
                        continue;
                }

                $counts['all'] ++;
                $counts[$state] ++;
                if ($filter == 'all' || $filter == $state)
                    $selected[] = $iter;
            }
            $construct['counts'] = $counts;
            $construct['done'] = $counts['translated'];
            $construct['total'] = $counts['all'];

            // Pagination
            $max = 20;
            $nbpages = max(1, (int)ceil(count($selected) / $max));
            $page = (isset($this->page[6]) && ctype_digit((string)$this->page[6])) ? (int)$this->page[6] : 1;
            $page = min(max(1, $page), $nbpages);

            $construct['strings'] = array();
            foreach (array_slice($selected, ($page - 1) * $max, $max) as $iter)
                $construct['strings'][] = $this->stringInfos($iter[0], $iter[1]);

            $base = 'project/'.$this->dbname.'/i18n/lang/'.$lang.'/';
            $query = array();
            if ($filter != 'all')
                $query['filter'] = $filter;
            if ($q !== '')
                $query['q'] = $q;

            $construct['base'] = $base;
            $construct['filter_urls'] = array();
            foreach (array('all', 'untranslated', 'translated') as $f)
            {
                $fq = $query;
                unset($fq['filter']);
                if ($f != 'all')
                    $fq['filter'] = $f;
                $construct['filter_urls'][$f] = htmlspecialchars($base.((count($fq) > 0) ? '?'.http_build_query($fq) : ''));
            }

            $construct['page'] = $page;
            $construct['nbpages'] = $nbpages;
            $construct['page_urls'] = array();
            $qs = (count($query) > 0) ? '?'.http_build_query($query) : '';
            for ($i = 1; $i <= $nbpages; $i++)
                $construct['page_urls'][$i] = htmlspecialchars($base.(($i > 1) ? $i : '').$qs);
            $construct['range'] = (count($selected) > 0) ?
                i18n('%(start)d → %(max)d of %(total)d', array('start' => ($page - 1) * $max + 1,
                                                                'max'   => min($page * $max, count($selected)),
                                                                'total' => count($selected))) : '';
            $construct['form_action'] = htmlspecialchars($base.(($page > 1) ? $page : '').$qs);

            // Contributors
            $contribs = $this->project_i18n->getContributorsNumber($this->id, $lang);
            $construct['contribs'] = array();
            foreach ($contribs[0] as $us)
                $construct['contribs'][] = show_user_infos((int)$us, $this->ct_db, $this->lang, 'mini');
            $construct['contribs_number'] = $contribs[1];

            $construct['saved'] = isset($_GET['saved']) && ctype_digit((string)$_GET['saved']) ? (int)$_GET['saved'] : FALSE;
            $construct['incomplete'] = isset($_GET['incomplete']) && ctype_digit((string)$_GET['incomplete']) ? (int)$_GET['incomplete'] : 0;
        }
        elseif ($this->page[4] == 'translate')
        {
            $construct['__tpl__'] = 'i18n-translate.tpl';

            $lang = $this->pageLang();
            if ($this->baselang && $lang == $this->baselang)
                $this->error->displayError(i18n('This is already translated!'), 0);
            if (!isset($construct['languages'][$lang]))
                $this->error->displayError(i18n('This language is not available.'), 0);

            $construct['langname'] = $this->i18n[$lang];
            $construct['_lang'] = $lang;
            list($construct['nplurals'], , $construct['examples']) = Gettext::pluralForms($lang);

            if (!isset($this->page[6]) || !ctype_digit((string)$this->page[6]))
                exit('Error.');
            $stringid = (int)$this->page[6];

            $strings = $this->project_i18n->getStrings($this->id, $lang, array('id' => $stringid));
            if (count($strings) != 1)
                $this->error->displayError(i18n('This string does not exist.'), 0, '404 Not Found');

            list($item, $props) = $strings[0];
            $construct['string'] = $this->stringInfos($item, $props);
            $construct['string']['active'] = (bool)$item['is_active'];

            // The sources of the string in the project's repository
            $construct['ref_links'] = array();
            $repository = new TranslationsRepository($this->dbname);
            $files = (count($construct['string']['refs']) > 0 && $repository->kind) ? $repository->getFiles() : array();
            foreach ($construct['string']['refs'] as $ref)
                $construct['ref_links'][] = array($ref, ($repository->kind) ? $repository->sourceLink(htmlspecialchars_decode($ref), $files) : FALSE);

            $construct['history'] = array();
            foreach (array_reverse($props) as $prop)
                $construct['history'][] = $this->proposalInfos($prop);

            // Position in the catalog, previous and next strings, next
            // untranslated one
            $catalog = $this->project_i18n->getCatalog($this->id, $lang);
            $ids = array();
            $untranslated = array();
            foreach ($catalog as $iter)
            {
                $ids[] = $iter[0]['id'];
                if (count($iter[1]) == 0)
                    $untranslated[] = $iter[0]['id'];
            }

            $pos = array_search($item['id'], $ids);
            $construct['position'] = ($pos !== FALSE) ? $pos + 1 : FALSE;
            $construct['count'] = count($ids);
            $construct['prev'] = ($pos !== FALSE && $pos > 0) ? $ids[$pos - 1] : FALSE;
            $construct['next'] = ($pos !== FALSE && $pos < count($ids) - 1) ? $ids[$pos + 1] : FALSE;

            $construct['next_untranslated'] = FALSE;
            foreach ($untranslated as $id)
                if ($id != $item['id'] && ($pos === FALSE || array_search($id, $ids) > $pos))
                {
                    $construct['next_untranslated'] = $id;
                    break;
                }
            if (!$construct['next_untranslated'])
                foreach ($untranslated as $id)
                    if ($id != $item['id'])
                    {
                        $construct['next_untranslated'] = $id;
                        break;
                    }

            $construct['saved'] = isset($_GET['saved']);
            $construct['empty'] = isset($_GET['empty']);
            $construct['deleted'] = isset($_GET['deleted']);
        }
        elseif ($this->page[4] == 'log')
        {
            $construct['__tpl__'] = 'i18n-log.tpl';

            $date = isset($this->page[5]) ? (string)$this->page[5] : '';
            if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $exp) ||
                !checkdate((int)$exp[2], (int)$exp[3], (int)$exp[1]))
                exit('Error.');

            $afterdate = date('Y-m-d', mktime(0, 0, 0, $exp[2], $exp[3] + 1, $exp[1]));

            $sql = $this->project_i18n->getTranslationsByInterval($this->id, $afterdate, 1);
            $results = $sql[1];
            if (count($results) == 0)
                $this->error->displayError(i18n('No history available.'), 0);

            $construct['date'] = i18nDate($date, $this->lang);
            $construct['day'] = $date;

            $construct['items'] = array();
            $authors = array();
            foreach ($results as $item)
            {
                if (!isset($construct['items'][$item['lang']]))
                    $construct['items'][$item['lang']] = array('name'  => isset($this->i18n[$item['lang']]) ? $this->i18n[$item['lang']] : htmlspecialchars($item['lang']),
                                                               'props' => array());

                list($context, $forms) = Gettext::split($item['base_text']);
                $infos = $this->proposalInfos(array('id' => $item['id'], 'type' => '', 'text' => $item['text'],
                                                    'authorid' => $item['authorid'], 'datetime' => $item['datetime']));
                $infos['text_id'] = $item['text_id'];
                $infos['original'] = $forms[0];
                $infos['time'] = mb_substr($item['datetime'], 11, 5);
                $construct['items'][$item['lang']]['props'][] = $infos;
                $authors[$item['authorid']] = TRUE;
            }

            $construct['nb'] = count($results);
            $construct['nb_authors'] = count($authors);
        }
        else
            exit('Error.');

        return $construct;
    }
}
?>
