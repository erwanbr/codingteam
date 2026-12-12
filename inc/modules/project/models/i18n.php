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
 * This file contains the i18n and Gettext class for projects.
 */


/**
 * I18n class
 */
class I18n {
    // Properties declared explicitly: dynamic properties are deprecated
    // since PHP 8.2 and will be an error in PHP 9.
    public $loaded;

    private $ct_db;

    function __construct($db)
    {
        $this->ct_db = $db;
        $this->loaded = FALSE;
    }


    /**
     * Import
     *
     * Import the gettext file inside the translation database.
     * @param $projectid
     *   The project's identifier.
     * @param $content
     *   The content of the gettext file.
     * @param $lang
     *   The lang of the file.
     * @param $type
     *   The type of the file (po or pot).
     */
    public function import($projectid, $content, $lang, $type)
    {
        $allids = array();
        $goodids = array();
        $stats = array('strings' => 0, 'new' => 0, 'obsolete' => 0,
                       'translations' => 0, 'known' => 0, 'fuzzy' => 0);

        $req = $this->ct_db->select('projects_i18n',
                                    array('projectid' => $projectid));
        foreach ($req as $item)
            array_push($allids, $item['id']);

        foreach ($content as $item)
        {
            $stats['strings'] ++;
            if (!empty($item['fuzzy']))
                $stats['fuzzy'] ++;

            $refs = implode(' ', $item['refs']);
            $msgid = $item['msgid'];
            $msgstr = $item['msgstr'];

            $istxt = $this->ct_db->select('projects_i18n',
                                          array('projectid' => $projectid,
                                                'text'      => $msgid));
            if (count($istxt) >= 1)
            {
                array_push($goodids, $istxt[0]['id']);

                if ($type == 'pot')
                {
                    if ($istxt[0]['references'] != $refs || !$istxt[0]['is_active'])
                        $this->ct_db->update('projects_i18n',
                                             array('references' => $refs,
                                                   'is_active'  => TRUE),
                                             array('projectid'  => $projectid,
                                                   'text'       => $msgid));
                }
                elseif ($type == 'po' && $msgstr !== '')
                {
                    // A translation already proposed is not a new one: an
                    // old file imported again does not undo later changes
                    $known = FALSE;
                    $props = $this->ct_db->select('projects_i18n_proposals',
                                                  array('text_id' => $istxt[0]['id'],
                                                        'lang'    => $lang), 'text');
                    foreach ($props as $prop)
                        if ($prop['text'] === $msgstr)
                            $known = TRUE;
                    if ($known)
                    {
                        $stats['known'] ++;
                        continue;
                    }

                    $stats['translations'] ++;

                    self::pushProposal($projectid, $istxt[0]['id'],
                                        array('author' => $_SESSION['id'],
                                              'string' => $msgstr,
                                              'type'   => 'translation',
                                              'lang'   => $lang,
                                              'date'   => date('Y-m-d H:i:s')));
                }
            }
            elseif ($type == 'pot')
            {
                $id = $this->ct_db->insert('projects_i18n',
                                           array('projectid'     => $projectid,
                                                 'baselang'      => $lang,
                                                 'references'    => $refs,
                                                 'text'          => $msgid,
                                                 'is_translated' => '',
                                                 'is_active'     => TRUE));

                array_push($goodids, $id);
                $stats['new'] ++;
            }
        }

        if ($type == 'pot')
        {
            $array = array_diff($allids, $goodids);
            foreach ($array as $item)
                $this->ct_db->update('projects_i18n',
                                     array('is_active' => FALSE),
                                     array('projectid'  => $projectid,
                                           'id'         => $item));
            $stats['obsolete'] = count($array);
        }

        return $stats;
    }


    /**
     * Export
     *
     * Export strings and translations from database.
     * @param $projectid
     *   The project's identifier.
     * @param $lang
     *   The lang of the file.
     */
    public function export($projectid, $lang)
    {
        $result = array();

        $where = array('projectid' => $projectid);

        $req = $this->ct_db->select('projects_i18n', $where, '*',
                                    'ORDER BY id ASC, is_active DESC');

        foreach ($req as $item)
        {
            $props = $this->ct_db->select('projects_i18n_proposals',
                                          array('text_id' => $item['id'],
                                                'lang'    => $lang), '*',
                                                'ORDER BY id DESC LIMIT 1');

            array_push($result, array($item, $props));
        }

        return $result;
    }


    /**
     * Get project history
     *
     * Return a complete history for a project.
     *
     * @param $projectid
     *   A project's unique identifier.
     * @return
     *   An array of translations classed by datetime.
     */
    function getProjectHistory($projectid)
    {
        $sql = $this->ct_db->select('', '',
                                 'A.datetime FROM `projects_i18n_proposals` A INNER JOIN `projects_i18n` B ON A.text_id = B.id WHERE B.projectid='.$projectid,
                                 'ORDER BY datetime DESC');

        $i18n = array();
        foreach ($sql as $_i18n)
        {
            $datetime = mb_substr($_i18n['datetime'], 0, 7);

            if (isset($i18n[$datetime]))
                $i18n[$datetime] = $i18n[$datetime] + 1;
            else
                $i18n[$datetime] = 1; 
        }

        return $i18n;
    }


    /**
     * Get statistics
     *
     * Get statistics.
     * @param $projectid
     *   The project's identifier.
     * @param $addwhere (optional)
     *   Additional statement for WHERE.
     * @param $lang (optional)
     *   The language.
     * @return
     *   The statistics.
     */
    public function getStatistics($projectid, $addwhere=array(), $lang=NULL)
    {
        $statistics = array('translate'    => 0,
                            'proposals'    => 0,
                            'netproposals' => 0);

        $where = '';

        if (isset($addwhere['is_translated']))
        {
            if ($addwhere['is_translated'])
                $where .= ' CONCAT("-", B.is_translated) LIKE "%-'.$lang.'-%" AND';
            elseif (!$addwhere['is_translated'])
                $where .= ' CONCAT("-", B.is_translated) NOT LIKE "%-'.$lang.'-%" AND';

            unset($addwhere['is_translated']);
        }

        foreach ($addwhere as $key => $value)
            $where .= ' '.$key.'="'.$value.'" AND ';

        $req = $this->ct_db->select('', '', 'COUNT(*) FROM `projects_i18n` as B WHERE '.$where.' projectid='.$projectid);
        $statistics['translate'] = $req[0]['COUNT(*)'];

        if (!is_null($lang))
            $where .= ' A.lang="'.$lang.'" AND';

        $sql = $this->ct_db->select('', '',
                                 'A.text_id, A.id FROM `projects_i18n_proposals` A INNER JOIN `projects_i18n` B ON A.text_id = B.id WHERE '.$where.' B.projectid='.$projectid);

        $data = array();
        foreach ($sql as $item)
        {
            if (!array_key_exists($item['text_id'], $data))
                $data[$item['text_id']] = array($item['id']);
            else
                array_push($data[$item['text_id']], $item['id']);
        }

        foreach ($data as $key => $value)
        {
            if (count($data[$key]) > 0)
            {
                $statistics['proposals'] += count($data[$key]);
                $statistics['netproposals'] ++;
            }

        }

        return $statistics;
    }


    /**
     * Get strings
     *
     * Get the strings.
     * @param $projectid
     *   The project's identifier.
     * @param $lang
     *   The lang.
     * @param $addwhere (optional)
     *   Additional statement for WHERE.
     * @param $sql (optional)
     *   SQL rules.
     * @return
     *   The strings.
     */
    public function getStrings($projectid, $lang, $addwhere=array(), $sql='')
    {
        $result = array();

        // The translated state is checked below: a LIKE on the language
        // code would mix pt and pt_BR
        $translated = NULL;
        if (isset($addwhere['is_translated']))
        {
            $translated = (bool)$addwhere['is_translated'];
            unset($addwhere['is_translated']);
        }

        $where = array('projectid' => $projectid);
        foreach ($addwhere as $key => $value)
            $where[$key] = $value;

        $req = $this->ct_db->select('projects_i18n', $where, '*', $sql);

        foreach ($req as $item)
        {
            if (!is_null($translated) &&
                in_array($lang, explode('-', $item['is_translated'])) != $translated)
                continue;

            $props = $this->ct_db->select('projects_i18n_proposals',
                                          array('text_id' => $item['id'],
                                                'lang'    => $lang), '*',
                                          'ORDER BY id ASC');

            array_push($result, array($item, $props));
        }

        return $result;
    }


    /**
     * Get catalog
     *
     * Get every active string of a project with its proposals in a
     * language, in two requests.
     * @param $projectid
     *   The project's identifier.
     * @param $lang
     *   The lang.
     * @return
     *   An array of arrays: the string and its proposals, oldest first.
     */
    public function getCatalog($projectid, $lang)
    {
        $strings = $this->ct_db->select('projects_i18n',
                                        array('projectid' => (int)$projectid,
                                              'is_active' => 1),
                                        '*', 'ORDER BY id ASC');

        $props = array();
        $sql = $this->ct_db->select('', '',
                 'A.* FROM `projects_i18n_proposals` A INNER JOIN `projects_i18n` B ON A.text_id = B.id WHERE B.projectid='.(int)$projectid.' AND B.is_active=1 AND A.lang="'.preg_replace('/[^A-Za-z_]/', '', $lang).'"',
                 'ORDER BY A.id ASC');
        foreach ($sql as $prop)
            $props[$prop['text_id']][] = $prop;

        $result = array();
        foreach ($strings as $item)
            $result[] = array($item, isset($props[$item['id']]) ? $props[$item['id']] : array());

        return $result;
    }


    /**
     * Get summary
     *
     * Get, for each language, the number of translated active strings and
     * of contributors, and the latest proposal.
     * @param $projectid
     *   The project's identifier.
     * @return
     *   An array: the number of active strings, and the languages.
     */
    public function getSummary($projectid)
    {
        $projectid = (int)$projectid;

        $req = $this->ct_db->select('', '', 'COUNT(*) AS nb FROM `projects_i18n` WHERE is_active=1 AND projectid='.$projectid);
        $total = (int)$req[0]['nb'];

        $langs = array();
        $sql = $this->ct_db->select('', '',
                 'A.lang, COUNT(DISTINCT A.text_id) AS translated, COUNT(DISTINCT A.authorid) AS contributors, MAX(A.id) AS latest FROM `projects_i18n_proposals` A INNER JOIN `projects_i18n` B ON A.text_id = B.id WHERE B.is_active=1 AND B.projectid='.$projectid.' GROUP BY A.lang');
        foreach ($sql as $item)
        {
            $latest = $this->ct_db->select('projects_i18n_proposals',
                                           array('id' => $item['latest']));
            $langs[$item['lang']] = array('translated'   => (int)$item['translated'],
                                          'contributors' => (int)$item['contributors'],
                                          'latest'       => (count($latest) == 1) ? $latest[0] : FALSE);
        }

        return array($total, $langs);
    }


    /**
     * Get recent proposals
     *
     * Get the latest proposals of a project.
     * @param $projectid
     *   The project's identifier.
     * @param $limit
     *   The number of proposals.
     * @return
     *   The proposals with the original text.
     */
    public function getRecentProposals($projectid, $limit=8)
    {
        return $this->ct_db->select('', '',
                 'A.*, B.text AS base_text FROM `projects_i18n_proposals` A INNER JOIN `projects_i18n` B ON A.text_id = B.id WHERE B.projectid='.(int)$projectid,
                 'ORDER BY A.id DESC LIMIT '.(int)$limit);
    }


    /**
     * Get contributors number
     *
     * Get the number of contributors for a given language in a project.
     * @param $projectid
     *   The project's identifier.
     * @param $lang (optional)
     *   The lang.
     * @return
     *   The number of contributors.
     */
    public function getContributorsNumber($projectid, $lang=FALSE)
    {
        $authors = array();

        $sql = $this->ct_db->select('', '',
                                 'A.authorid FROM `projects_i18n_proposals` A INNER JOIN `projects_i18n` B ON A.text_id = B.id WHERE '.(($lang) ? 'A.lang="'.$lang.'" AND' : '').' B.projectid='.$projectid);

        foreach ($sql as $item)
            array_push($authors, $item['authorid']);

        $total = array_values(array_unique($authors));

        return array($total, count($total));
    }


    /*
     * Get translations by interval
     *
     * Get all translations made for a project in a given date interval.
     * @param $projectid
     *   The project's identifier.
     * @param $date
     *   The date to start from.
     * @param $days
     *   The number of days to go back.
     * @return
     *   An array.
     */
    public function getTranslationsByInterval($projectid, $date, $days)
    {
        $date_up = strtotime($date);
        $date_down = ($date_up - (86400 * $days));

        $l = date('Y-m-d H:i:s', $date_up);
        $f = date('Y-m-d H:i:s', $date_down);
        $s = date('Y-m-d H:i:s', 0);

        $sql = $this->ct_db->select('projects_i18n, projects_i18n_proposals',
array('projects_i18n.projectid'        => $projectid,
      'projects_i18n_proposals.datetime' => array($f, $l, 'BETWEEN'),
      'projects_i18n_proposals.text_id'   => array('projects_i18n.id', 'FIELD')),
      'projects_i18n_proposals.text_id, projects_i18n_proposals.text, '.
      'projects_i18n_proposals.datetime, projects_i18n_proposals.lang, '.
      'projects_i18n_proposals.authorid, projects_i18n.text as base_text, '.
      'projects_i18n_proposals.id',
      'ORDER BY projects_i18n_proposals.id DESC');

        $props_by_date = array();
        foreach ($sql as $item)
        {
            $d = explode(' ', $item['datetime']);
            $date = $d[0];

            if (!array_key_exists($date, $props_by_date))
                $props_by_date[$date] = 1;
            else
                $props_by_date[$date] ++;
        }

        $timeline = array();
        $_tdt = array();

        foreach ($sql as $item)
        {
            $d = explode(' ', $item['datetime']);
            $date = $d[0];

            if (!in_array($date, $_tdt))
            {
                $title = i18n('New translations proposed');
                $text = i18n('At least %(nb)d new string(s) translated.',
                             array('nb' => $props_by_date[$date]));

                array_push($timeline, array('title'    => $title,
                                            'text'     => $text,
                                            'datetime' => $item['datetime'],
                                            'date'     => $date));
                array_push($_tdt, $date);
            }
        }

        return array($timeline, $sql);
    }


    /**
     * Submit proposal
     *
     * Submit a translation proposal.
     * @param $projectid
     *   The project's identifier.
     * @param $text_id
     *   The text's identifier.
     * @param $array
     *   The proposal array.
     * @return
     *   The PDO output.
     */
    public function pushProposal($projectid, $text_id, $array)
    {
        $return = FALSE;
        $istxt = $this->ct_db->select('projects_i18n',
                                      array('projectid' => $projectid,
                                            'id'        => $text_id));

        if (count($istxt) == 1)
        {
            $return = $this->ct_db->insert('projects_i18n_proposals',
                                     array('text_id'  => $text_id,
                                           'authorid' => $array['author'],
                                           'text'     => $array['string'],
                                           'type'     => $array['type'],
                                           'lang'     => $array['lang'],
                                           'datetime' => $array['date']));

            $translated = $istxt[0]['is_translated'];
            $etrans = explode('-', $translated);
            if (!in_array($array['lang'], $etrans))
            {
                $ntrans = $translated.$array['lang'].'-';

                $this->ct_db->update('projects_i18n',
                                     array('is_translated' => $ntrans),
                                     array('projectid'  => $projectid,
                                           'id'         => $text_id));
            }
        }

        return $return;
    }


    /**
     * Get base lang
     *
     * Get the base language.
     * @param $projectid
     *   The project's identifier.
     * @return
     *   The base language for gettext.
     */
    public function getBaseLang($projectid)
    {
        $istxt = $this->ct_db->select('projects_i18n',
                                      array('projectid' => $projectid),
                                      '*', 'LIMIT 1');

        if (count($istxt) > 0)
            return $istxt[0]['baselang'];
        else
            return FALSE;
    }


    /**
     * Delete proposal
     *
     * Delete a proposal translation string (for moderation purposes).
     * @param $lang
     *   The lang.
     * @param $stringid
     *   The original string identifier.
     * @param $id
     *   The identifier.
     */
    public function deleteProposal($lang, $stringid, $id, $projectid=NULL)
    {
        // The proposal must be one of this string, in this project
        $orig = $this->ct_db->select('projects_i18n',
                                     array('id' => $stringid));
        if (count($orig) != 1 ||
            (!is_null($projectid) && $orig[0]['projectid'] != $projectid))
            return FALSE;

        $prop = $this->ct_db->select('projects_i18n_proposals',
                                     array('id' => $id, 'lang' => $lang,
                                           'text_id' => $stringid));
        if (count($prop) != 1)
            return FALSE;

        // Delete the proposal translation
        $this->ct_db->delete('projects_i18n_proposals',
                             array('lang' => $lang, 'id' => $id));

        // Update the original translation status if no other proposal
        // exists in this language
        $istxt = $this->ct_db->select('projects_i18n_proposals',
                                      array('text_id' => $stringid,
                                            'lang'    => $lang));

        if (count($istxt) == 0)
        {

            $translated = $orig[0]['is_translated'];
            $etrans = explode('-', $translated);

                $ntrans = '';
                foreach ($etrans as $lng)
                    if (!empty($lng) && $lng != $lang)
                        $ntrans .= $lng.'-';

                $this->ct_db->update('projects_i18n',
                                     array('is_translated' => $ntrans),
                                     array('id'            => $stringid));
        }

        return TRUE;
    }


    /**
     * Clean
     *
     * Clean the database.
     * @param $projectid
     *   The project's identifier.
     */
    public function clean($projectid)
    {
        // The proposals first, or they would stay without their strings
        $strings = $this->ct_db->select('projects_i18n',
                                        array('projectid' => $projectid), 'id');
        foreach ($strings as $item)
            $this->ct_db->delete('projects_i18n_proposals',
                                 array('text_id' => $item['id']));

        $this->ct_db->delete('projects_i18n', array('projectid' => $projectid));
    }
}


/**
 * Gettext class
 *
 * The strings are stored as they are written in a PO file, that is with
 * their escapes (\n, \", \\…). A string with a context is stored as
 * "context\x04msgid" and a plural one as "msgid\nmsgid_plural": a real line
 * break never appears in an escaped PO string, so it can split the forms.
 * The plural translations are stored the same way, one form per line.
 */
class Gettext {

    const CONTEXT_SEP = "\x04";
    const FORM_SEP = "\n";


    /**
     * Import
     *
     * Create a PHP structure (array) from a Gettext pot/po file.
     * @param $file_
     *   The file.
     * @return
     *   An array of entries: refs, msgid, msgstr (both stored forms),
     *   fuzzy and plural.
     */
    public static function import($file_)
    {
        $content = @file_get_contents($file_);
        if ($content === FALSE)
            return array();

        // Byte order mark and Windows or old Mac line endings
        if (substr($content, 0, 3) == "\xEF\xBB\xBF")
            $content = substr($content, 3);
        $content = str_replace(array("\r\n", "\r"), "\n", $content);

        $document = array();
        $entry = self::emptyEntry();
        $last = FALSE;

        foreach (explode("\n", $content) as $line)
        {
            $line = trim($line);

            if ($line === '')
            {
                self::closeEntry($entry, $document);
                $entry = self::emptyEntry();
                $last = FALSE;
                continue;
            }

            if ($line[0] == '#')
            {
                // A comment after the strings starts a new entry
                if ($entry['msgid'] !== NULL && count($entry['msgstr']) > 0)
                {
                    self::closeEntry($entry, $document);
                    $entry = self::emptyEntry();
                }

                $kind = substr($line, 1, 1);
                if ($kind == ':')
                {
                    foreach (preg_split('/\s+/', trim(substr($line, 2))) as $ref)
                        if ($ref !== '')
                            $entry['refs'][] = $ref;
                }
                elseif ($kind == ',')
                {
                    foreach (explode(',', substr($line, 2)) as $flag)
                        if (trim($flag) == 'fuzzy')
                            $entry['fuzzy'] = TRUE;
                }
                elseif ($kind == '~')
                    $entry['obsolete'] = TRUE;

                $last = FALSE;
                continue;
            }

            if ($line[0] == '"')
            {
                $str = self::quoted($line);
                if ($last === 'msgctxt')
                    $entry['msgctxt'] .= $str;
                elseif ($last === 'msgid')
                    $entry['msgid'] .= $str;
                elseif ($last === 'msgid_plural')
                    $entry['msgid_plural'] .= $str;
                elseif (is_int($last))
                    $entry['msgstr'][$last] .= $str;
                continue;
            }

            if (!preg_match('/^(msgctxt|msgid_plural|msgid|msgstr(?:\[(\d+)\])?)\s+(".*)$/', $line, $match))
                continue;

            $keyword = $match[1];
            $str = self::quoted($match[3]);

            // A new msgctxt or msgid after the translation starts a new entry
            if (($keyword == 'msgctxt' || $keyword == 'msgid') && count($entry['msgstr']) > 0)
            {
                self::closeEntry($entry, $document);
                $entry = self::emptyEntry();
            }

            if ($keyword == 'msgctxt' || $keyword == 'msgid' || $keyword == 'msgid_plural')
            {
                $entry[$keyword] = $str;
                $last = $keyword;
            }
            else
            {
                $form = (isset($match[2]) && $match[2] !== '') ? (int)$match[2] : 0;
                $entry['msgstr'][$form] = $str;
                $last = $form;
            }
        }

        self::closeEntry($entry, $document);

        return $document;
    }


    private static function emptyEntry()
    {
        return array('refs' => array(), 'fuzzy' => FALSE, 'obsolete' => FALSE,
                     'msgctxt' => NULL, 'msgid' => NULL,
                     'msgid_plural' => NULL, 'msgstr' => array());
    }


    private static function closeEntry($entry, &$document)
    {
        // The header (empty msgid) and the obsolete entries are left out
        if ($entry['msgid'] === NULL || $entry['msgid'] === '' || $entry['obsolete'])
            return;

        $plural = ($entry['msgid_plural'] !== NULL);

        $msgid = $entry['msgid'];
        if ($plural)
            $msgid .= self::FORM_SEP.$entry['msgid_plural'];
        if ($entry['msgctxt'] !== NULL)
            $msgid = $entry['msgctxt'].self::CONTEXT_SEP.$msgid;

        ksort($entry['msgstr']);
        $forms = array_values($entry['msgstr']);

        // A translation is kept only when no form is missing
        $msgstr = '';
        if (!$entry['fuzzy'] && count($forms) > 0 && !in_array('', $forms, TRUE))
            $msgstr = implode(self::FORM_SEP, $forms);

        $document[] = array('refs'   => $entry['refs'],
                            'msgid'  => $msgid,
                            'msgstr' => $msgstr,
                            'fuzzy'  => $entry['fuzzy'],
                            'plural' => $plural);
    }


    /**
     * The content of a quoted PO string, still escaped
     */
    private static function quoted($str)
    {
        $str = trim($str);
        if (strlen($str) >= 2 && $str[0] == '"' && substr($str, -1) == '"')
            return substr($str, 1, -1);

        return '';
    }


    /**
     * Split
     *
     * Split a stored string.
     * @param $text
     *   The stored msgid.
     * @return
     *   An array: context (or FALSE), and the forms (one, or the singular
     *   and the plural).
     */
    public static function split($text)
    {
        $context = FALSE;
        $pos = strpos($text, self::CONTEXT_SEP);
        if ($pos !== FALSE)
        {
            $context = substr($text, 0, $pos);
            $text = substr($text, $pos + 1);
        }

        return array($context, explode(self::FORM_SEP, $text));
    }


    /**
     * Forms
     *
     * The forms of a stored translation.
     */
    public static function forms($text)
    {
        return explode(self::FORM_SEP, $text);
    }


    /**
     * Unescape
     *
     * The real text of an escaped PO string.
     */
    public static function unescape($str)
    {
        return preg_replace_callback('/\\\\(.)/s', function ($m) {
            $map = array('n' => "\n", 't' => "\t", 'r' => "\r", '"' => '"', '\\' => '\\', 'a' => "\x07", 'b' => "\x08", 'f' => "\x0c", 'v' => "\x0b");
            return isset($map[$m[1]]) ? $map[$m[1]] : $m[0];
        }, $str);
    }


    /**
     * Escape
     *
     * Escape a real text (such as a translation typed in a form) as a PO
     * string.
     */
    public static function escape($str)
    {
        $str = str_replace(array("\r\n", "\r"), "\n", $str);
        $str = preg_replace('/[\x00-\x08\x0b\x0c\x0e-\x1f\x7f]/', '', $str);

        return strtr($str, array('\\' => '\\\\', '"' => '\\"', "\n" => '\\n', "\t" => '\\t'));
    }


    /**
     * Plural forms
     *
     * The plural forms of a language.
     * @param $lang
     *   The language code.
     * @return
     *   An array: the number of forms, the C expression for the
     *   Plural-Forms header and examples of numbers for each form.
     */
    public static function pluralForms($lang)
    {
        static $families = array(
            array(2, 'n != 1', array('1', '0, 2, 3, 4, 5…'), 'aa ab ad ae af an as av ay az ba bg bh bi bm bn ca ce ch co cr cu cv da de dv ee el en eo es et eu fi fj fo fy gl gn gu gv ha he hi ho ht hu hz ia ie ig ik io it iu kg ki kj kk kl kn kr ks ku kv kw ky la lb lg li lu mh mi ml mn mr na nb nd ne ng nl nn no nr nv ny oj om or os pa pi ps pt qu rm rn rw sa sc sd se sg si sm sn so sq ss st sv sw ta te tg tk tl tn to ts tw ty ur ve vo wo xh yi yo za zu sa_NO'),
            array(2, 'n > 1', array('0, 1', '2, 3, 4, 5, 6…'), 'ak am br fa ff fr hy ln mg oc ti tr uz wa pt_BR'),
            array(6, 'n==0 ? 0 : n==1 ? 1 : n==2 ? 2 : n%100>=3 && n%100<=10 ? 3 : n%100>=11 ? 4 : 5', array('0', '1', '2', '3, 4, 5, 6, 7…', '11, 12, 13, 14, 15…', '100, 101, 102, 200, 201…'), 'ar'),
            array(3, 'n%10==1 && n%100!=11 ? 0 : n%10>=2 && n%10<=4 && (n%100<10 || n%100>=20) ? 1 : 2', array('1, 21, 31, 41, 51…', '2, 3, 4, 22, 23…', '0, 5, 6, 7, 8…'), 'be bs hr ru sr uk'),
            array(1, '0', array('0, 1, 2, 3, 4…'), 'bo dz id ii ja jv ka km ko lo ms my su th tt ug vi zh'),
            array(3, '(n==1) ? 0 : (n>=2 && n<=4) ? 1 : 2', array('1', '2, 3, 4', '0, 5, 6, 7, 8…'), 'cs sk'),
            array(4, '(n==1) ? 0 : (n==2) ? 1 : (n != 8 && n != 11) ? 2 : 3', array('1', '2', '0, 3, 4, 5, 6…', '8, 11'), 'cy'),
            array(5, 'n==1 ? 0 : n==2 ? 1 : (n>2 && n<7) ? 2 :(n>6 && n<11) ? 3 : 4', array('1', '2', '3, 4, 5, 6', '7, 8, 9, 10', '0, 11, 12, 13, 14…'), 'ga'),
            array(4, '(n==1 || n==11) ? 0 : (n==2 || n==12) ? 1 : (n > 2 && n < 20) ? 2 : 3', array('1, 11', '2, 12', '3, 4, 5, 6, 7…', '0, 20, 21, 22, 23…'), 'gd'),
            array(2, 'n%10!=1 || n%100==11', array('1, 21, 31, 41, 51…', '0, 2, 3, 4, 5…'), 'is'),
            array(3, 'n%10==1 && n%100!=11 ? 0 : n%10>=2 && (n%100<10 || n%100>=20) ? 1 : 2', array('1, 21, 31, 41, 51…', '2, 3, 4, 5, 6…', '0, 10, 11, 12, 13…'), 'lt'),
            array(3, 'n%10==1 && n%100!=11 ? 0 : n != 0 ? 1 : 2', array('1, 21, 31, 41, 51…', '2, 3, 4, 5, 6…', '0'), 'lv'),
            array(2, 'n==1 || n%10==1 ? 0 : 1', array('1, 11, 21, 31, 41…', '0, 2, 3, 4, 5…'), 'mk'),
            array(3, 'n==1 ? 0 : (n==0 || (n%100 > 0 && n%100 < 20)) ? 1 : 2', array('1', '0, 2, 3, 4, 5…', '20, 21, 22, 23, 24…'), 'mo ro'),
            array(4, 'n==1 ? 0 : n==0 || ( n%100>1 && n%100<11) ? 1 : (n%100>10 && n%100<20 ) ? 2 : 3', array('1', '0, 2, 3, 4, 5…', '11, 12, 13, 14, 15…', '20, 21, 22, 23, 24…'), 'mt'),
            array(3, 'n==1 ? 0 : n%10>=2 && n%10<=4 && (n%100<10 || n%100>=20) ? 1 : 2', array('1', '2, 3, 4, 22, 23…', '0, 5, 6, 7, 8…'), 'pl'),
            array(4, 'n%100==1 ? 0 : n%100==2 ? 1 : n%100==3 || n%100==4 ? 2 : 3', array('1, 101, 201, 301, 401…', '2, 102, 202, 302, 402…', '3, 4, 103, 104, 203…', '0, 5, 6, 7, 8…'), 'sl'),
        );

        foreach ($families as $family)
            if (in_array($lang, explode(' ', $family[3])))
                return array($family[0], $family[1], $family[2]);

        $base = explode('_', $lang);
        if ($base[0] != $lang)
            return self::pluralForms($base[0]);

        return array($families[0][0], $families[0][1], $families[0][2]);
    }


    /**
     * Export
     *
     * Create a Gettext po file from a PHP structure (array).
     * @param $phpstruct
     *   The PHP structure.
     * @return
     *   An array.
     */
    public static function export($phpstruct, $lang, $name)
    {
        // Without language, the template (.pot)
        if ($lang === FALSE)
            return self::exportTemplate($phpstruct, $name);

        // Header
        global $shutdown_i18n;
        $shutdown_i18n = TRUE;

        include(CT_BASEDIR.'/inc/data/i18n.php');
        $en_lang = $i18n[$lang];

        $shutdown_i18n = FALSE;

        list($nplurals, $plural) = self::pluralForms($lang);

        // The date of the latest translation: the same translations give
        // the same file
        $revision = '';
        foreach ($phpstruct as $item)
            if (count($item[1]) >= 1 && $item[1][0]['datetime'] > $revision)
                $revision = $item[1][0]['datetime'];
        $revision = ($revision !== '') ? date('Y-m-d H:iO', strtotime($revision)) : date('Y-m-d H:iO');

        $content = "# ".$en_lang." translations for ".$name." package.\n".
                   "# This file is distributed under the same license as".
                   " the ".$name." package.\n".
                   "# This file was translated from CodingTeam at <".
                   CT_BASEURL.">.\n".
                   "msgid \"\"\n".
                   "msgstr \"\"\n".
                   "\"Project-Id-Version: ".self::escape($name)."\\n\"\n".
                   "\"PO-Revision-Date: ".$revision."\\n\"\n".
                   "\"Language: ".$lang."\\n\"\n".
                   "\"MIME-Version: 1.0\\n\"\n".
                   "\"Content-Type: text/plain; charset=UTF-8\\n\"\n".
                   "\"Content-Transfer-Encoding: 8bit\\n\"\n".
                   "\"Plural-Forms: nplurals=".$nplurals."; plural=".(($nplurals == 1) ? '0' : '('.$plural.')').";\\n\"\n\n";

        foreach ($phpstruct as $item)
        {
            $totranslate = $item[0];
            $translated = $item[1];

            $s = ($totranslate['is_active']) ? '' : '#~ ';

            $refs = '';
            if (trim($totranslate['references']) !== '' && $totranslate['is_active'])
                foreach (explode(' ', $totranslate['references']) as $r)
                    if ($r !== '')
                        $refs .= "#: ".$r."\n";

            list($context, $msgid) = self::split($totranslate['text']);
            $msgstr = (count($translated) >= 1) ? self::forms($translated[0]['text']) : array();

            $content .= $refs;
            if ($context !== FALSE)
                $content .= $s."msgctxt \"".$context."\"\n";
            $content .= $s."msgid \"".$msgid[0]."\"\n";

            if (count($msgid) > 1)
            {
                $content .= $s."msgid_plural \"".$msgid[1]."\"\n";
                for ($i = 0; $i < $nplurals; $i++)
                    $content .= $s."msgstr[".$i."] \"".(isset($msgstr[$i]) ? $msgstr[$i] : '')."\"\n";
            }
            else
                $content .= $s."msgstr \"".((count($msgstr) > 0) ? $msgstr[0] : '')."\"\n";

            $content .= "\n";
        }

        return $content;
    }


    /**
     * Export template
     *
     * Create a Gettext template (.pot) with the active strings.
     */
    public static function exportTemplate($phpstruct, $name)
    {
        $content = "# Translation template for ".$name.".\n".
                   "# This file was exported from CodingTeam at <".CT_BASEURL.">.\n".
                   "#, fuzzy\n".
                   "msgid \"\"\n".
                   "msgstr \"\"\n".
                   "\"Project-Id-Version: ".self::escape($name)."\\n\"\n".
                   "\"MIME-Version: 1.0\\n\"\n".
                   "\"Content-Type: text/plain; charset=UTF-8\\n\"\n".
                   "\"Content-Transfer-Encoding: 8bit\\n\"\n\n";

        foreach ($phpstruct as $item)
        {
            $totranslate = $item[0];
            if (!$totranslate['is_active'])
                continue;

            foreach (explode(' ', $totranslate['references']) as $r)
                if ($r !== '')
                    $content .= "#: ".$r."\n";

            list($context, $msgid) = self::split($totranslate['text']);
            if ($context !== FALSE)
                $content .= "msgctxt \"".$context."\"\n";
            $content .= "msgid \"".$msgid[0]."\"\n";
            if (count($msgid) > 1)
                $content .= "msgid_plural \"".$msgid[1]."\"\n".
                            "msgstr[0] \"\"\n".
                            "msgstr[1] \"\"\n\n";
            else
                $content .= "msgstr \"\"\n\n";
        }

        return $content;
    }
}


/**
 * Translations repository class
 *
 * Finds the sources of the strings in the project's repository, and commits
 * the translation files to it (Git, Subversion or Mercurial, hosted by
 * CodingTeam).
 */
class TranslationsRepository {
    /** The tree of an empty repository: the parent of a first commit */
    const EMPTY_TREE = '4b825dc642cb6eb9a060e54bf8d69288fbee4904';

    public $kind, $path, $dbname;

    function __construct($dbname)
    {
        $this->dbname = $dbname;
        $this->kind = FALSE;
        $this->path = FALSE;

        // The same order as the code browser
        foreach (array('svn', 'hg', 'git') as $kind)
            if (is_dir(CT_BASEDIR.'/public/'.$kind.'/'.$dbname))
            {
                $this->kind = $kind;
                $this->path = CT_BASEDIR.'/public/'.$kind.'/'.$dbname;
                break;
            }
    }


    /**
     * Run a command and return its output, or FALSE when it fails
     */
    private static function run($cmd, &$status=NULL)
    {
        $output = array();
        exec($cmd.' 2>&1', $output, $status);

        return ($status === 0) ? implode("\n", $output) : FALSE;
    }


    private function git($args)
    {
        return 'GIT_DIR='.escapeshellarg($this->path).' git '.$args;
    }


    /**
     * Branches
     *
     * @return
     *   The branches of a Git or Mercurial repository and the default one.
     */
    public function getBranches()
    {
        $branches = array();
        $default = FALSE;

        if ($this->kind == 'git')
        {
            $out = self::run($this->git('for-each-ref --format=%(refname:short) refs/heads'));
            if ($out !== FALSE)
                foreach (explode("\n", $out) as $b)
                    if ($b !== '')
                        $branches[] = $b;

            $head = self::run($this->git('symbolic-ref --short HEAD'));
            $default = ($head !== FALSE && trim($head) !== '') ? trim($head) : 'master';
            if (!in_array($default, $branches))
                array_unshift($branches, $default);
        }
        elseif ($this->kind == 'hg')
        {
            $out = self::run('hg -R '.escapeshellarg($this->path).' branches --template '.escapeshellarg('{branch}\n'));
            if ($out !== FALSE)
                foreach (explode("\n", $out) as $b)
                    if ($b !== '')
                        $branches[] = $b;
            $default = 'default';
            if (!in_array($default, $branches))
                array_unshift($branches, $default);
        }

        return array($branches, $default);
    }


    /**
     * Files
     *
     * @return
     *   The files of the repository's main line.
     */
    public function getFiles()
    {
        $out = FALSE;

        if ($this->kind == 'git')
            $out = self::run($this->git('ls-tree -r --name-only HEAD'));
        elseif ($this->kind == 'hg')
            $out = self::run('hg --cwd '.escapeshellarg($this->path).' files -r tip');
        elseif ($this->kind == 'svn')
        {
            // The folders end with a slash
            $out = self::run('svnlook tree --full-paths '.escapeshellarg($this->path));
            if ($out !== FALSE)
                $out = implode("\n", array_filter(explode("\n", $out), function ($l) { return substr($l, -1) != '/'; }));
        }

        if ($out === FALSE)
            return array();

        $files = array();
        foreach (explode("\n", $out) as $file)
            if ($file !== '')
                $files[] = ltrim($file, '/');

        return $files;
    }


    /**
     * Source link
     *
     * The code browser's address of a reference such as "../src/main.c:42".
     * @param $ref
     *   The reference written in the PO file.
     * @param $files
     *   The files of the repository.
     * @return
     *   The address, or FALSE when the file is not in the repository.
     */
    public function sourceLink($ref, $files)
    {
        $line = FALSE;
        if (preg_match('/^(.*):(\d+)$/', $ref, $match))
        {
            $ref = $match[1];
            $line = (int)$match[2];
        }

        $ref = preg_replace('#^(\./|\.\./)+#', '', $ref);
        if ($ref === '')
            return FALSE;

        $found = FALSE;
        foreach ($files as $file)
            if ($file === $ref || mb_substr($file, -mb_strlen($ref) - 1) === '/'.$ref)
            {
                $found = $file;
                break;
            }

        if ($found === FALSE)
            return FALSE;

        return 'project/'.$this->dbname.'/browse/'.implode('/', array_map('rawurlencode', explode('/', $found))).
               (($line) ? '#line-'.$line : '');
    }


    /**
     * Commit
     *
     * Commit files to the repository.
     * @param $files
     *   An array: path in the repository => content.
     * @param $branch
     *   The branch (Git and Mercurial).
     * @param $message
     *   The commit message.
     * @param $name
     *   The author's name.
     * @param $email
     *   The author's email address.
     * @return
     *   An array: status (committed, unchanged or error), and the revision
     *   or the error message.
     */
    public function commit($files, $branch, $message, $name, $email)
    {
        foreach (array_keys($files) as $path)
            if (!self::isSafePath($path))
                return array('error', i18n('This path is not valid: %(path)s', array('path' => htmlspecialchars($path))));

        $tmp = sys_get_temp_dir().'/ct-i18n-'.bin2hex(random_bytes(6));
        if (!mkdir($tmp, 0700))
            return array('error', i18n('The temporary folder could not be created.'));

        $msgfile = $tmp.'/message';
        file_put_contents($msgfile, $message);

        try
        {
            if ($this->kind == 'git')
                return $this->commitGit($files, $branch, $msgfile, $name, $email, $tmp);
            if ($this->kind == 'svn')
                return $this->commitSvn($files, $msgfile, $name, $tmp);
            if ($this->kind == 'hg')
                return $this->commitHg($files, $branch, $msgfile, $name, $email, $tmp);

            return array('error', i18n('Repository not available.'));
        }
        finally
        {
            self::run('rm -rf '.escapeshellarg($tmp));
        }
    }


    /**
     * A relative path, without "..", that a repository accepts
     */
    public static function isSafePath($path)
    {
        if ($path === '' || $path[0] == '/' || strlen($path) > 200 ||
            !preg_match('#^[A-Za-z0-9._/@+-]+$#D', $path))
            return FALSE;

        foreach (explode('/', $path) as $part)
            if ($part === '' || $part === '.' || $part === '..' || $part === '.git' || $part === '.hg' || $part === '.svn')
                return FALSE;

        return TRUE;
    }


    private function commitGit($files, $branch, $msgfile, $name, $email, $tmp)
    {
        $check = self::run('git check-ref-format --branch '.escapeshellarg($branch));
        if ($check === FALSE)
            return array('error', i18n('This branch name is not valid.'));

        $ref = 'refs/heads/'.$branch;
        $parent = self::run($this->git('rev-parse --verify -q '.escapeshellarg($ref.'^{commit}')));
        $parent = ($parent !== FALSE) ? trim($parent) : FALSE;

        $env = 'GIT_INDEX_FILE='.escapeshellarg($tmp.'/index').' ';
        if ($parent)
        {
            if (self::run($env.$this->git('read-tree '.escapeshellarg($parent))) === FALSE)
                return array('error', i18n('The branch could not be read.'));
        }

        $i = 0;
        foreach ($files as $path => $content)
        {
            $file = $tmp.'/file'.($i++);
            file_put_contents($file, $content);
            $sha = self::run($this->git('hash-object -w '.escapeshellarg($file)));
            if ($sha === FALSE ||
                self::run($env.$this->git('update-index --add --cacheinfo '.escapeshellarg('100644,'.trim($sha).','.$path))) === FALSE)
                return array('error', i18n('The file %(path)s could not be added.', array('path' => htmlspecialchars($path))));
        }

        $tree = self::run($env.$this->git('write-tree'));
        if ($tree === FALSE)
            return array('error', i18n('The commit could not be created.'));
        $tree = trim($tree);

        if ($parent && trim((string)self::run($this->git('rev-parse '.escapeshellarg($parent.'^{tree}')))) === $tree)
            return array('unchanged', $parent);

        $who = 'GIT_AUTHOR_NAME='.escapeshellarg($name).' GIT_AUTHOR_EMAIL='.escapeshellarg($email).
               ' GIT_COMMITTER_NAME='.escapeshellarg($name).' GIT_COMMITTER_EMAIL='.escapeshellarg($email).' ';
        $commit = self::run($who.$this->git('commit-tree '.escapeshellarg($tree).
                            (($parent) ? ' -p '.escapeshellarg($parent) : '').' -F '.escapeshellarg($msgfile)));
        if ($commit === FALSE)
            return array('error', i18n('The commit could not be created.'));
        $commit = trim($commit);

        // The branch moves only if nobody pushed in the meantime
        $old = ($parent) ? $parent : str_repeat('0', 40);
        if (self::run($this->git('update-ref '.escapeshellarg($ref).' '.escapeshellarg($commit).' '.escapeshellarg($old))) === FALSE)
            return array('error', i18n('The branch has changed in the meantime, try again.'));

        return array('committed', $commit, ($parent) ? $parent : self::EMPTY_TREE);
    }


    private function commitSvn($files, $msgfile, $name, $tmp)
    {
        $url = 'file://'.$this->path;
        $ops = array();
        $dirs = array();
        $i = 0;

        foreach ($files as $path => $content)
        {
            // Unchanged files are left out
            $old = self::run('svn cat '.escapeshellarg($url.'/'.$path));
            if ($old !== FALSE && $old === rtrim($content, "\n"))
                continue;

            $parts = explode('/', $path);
            array_pop($parts);
            $dir = '';
            foreach ($parts as $part)
            {
                $dir .= (($dir === '') ? '' : '/').$part;
                if (!isset($dirs[$dir]))
                {
                    $dirs[$dir] = (self::run('svn info '.escapeshellarg($url.'/'.$dir)) !== FALSE);
                    if (!$dirs[$dir])
                    {
                        $ops[] = 'mkdir '.escapeshellarg($dir);
                        $dirs[$dir] = TRUE;
                    }
                }
            }

            $file = $tmp.'/file'.($i++);
            file_put_contents($file, $content);
            $ops[] = 'put '.escapeshellarg($file).' '.escapeshellarg($path);
        }

        if (count($ops) == 0)
            return array('unchanged', FALSE);

        $out = self::run('svnmucc --non-interactive --username '.escapeshellarg($name).' -U '.escapeshellarg($url).
                         ' -F '.escapeshellarg($msgfile).' '.implode(' ', $ops));
        if ($out === FALSE || !preg_match('/r(\d+) committed/', $out, $match))
            return array('error', i18n('The commit could not be created.'));

        return array('committed', $match[1], $match[1] - 1);
    }


    private function commitHg($files, $branch, $msgfile, $name, $email, $tmp)
    {
        $wc = $tmp.'/wc';
        if (self::run('hg clone -q -r '.escapeshellarg($branch).' '.escapeshellarg($this->path).' '.escapeshellarg($wc)) === FALSE &&
            self::run('hg clone -q '.escapeshellarg($this->path).' '.escapeshellarg($wc)) === FALSE)
            return array('error', i18n('The repository could not be read.'));

        $hg = 'HGPLAIN=1 hg -R '.escapeshellarg($wc).' ';
        self::run($hg.'update -q '.escapeshellarg($branch));

        foreach ($files as $path => $content)
        {
            $dir = dirname($wc.'/'.$path);
            if (!is_dir($dir))
                mkdir($dir, 0700, TRUE);
            file_put_contents($wc.'/'.$path, $content);
            self::run($hg.'add -q '.escapeshellarg($wc.'/'.$path));
        }

        if (trim((string)self::run($hg.'status')) === '')
            return array('unchanged', FALSE);

        $parent = trim((string)self::run($hg.'log -r . --template {node}'));
        if (self::run($hg.'commit -q -u '.escapeshellarg($name.' <'.$email.'>').' -l '.escapeshellarg($msgfile)) === FALSE ||
            self::run($hg.'push -q '.escapeshellarg($this->path)) === FALSE)
            return array('error', i18n('The commit could not be created.'));

        return array('committed', trim((string)self::run($hg.'log -r . --template {node}')), $parent);
    }
}
