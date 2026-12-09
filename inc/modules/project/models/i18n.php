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

        $req = $this->ct_db->select('projects_i18n',
                                    array('projectid' => $projectid));
        foreach ($req as $item)
            array_push($allids, $item['id']);

        foreach ($content as $item)
        {
            $refs = implode(' ', $item['refs']);
            $msgid = $item['msgid'];
            $msgstr = $item['msgstr'];

            $istxt = $this->ct_db->select('projects_i18n',
                                          array('projectid' => $projectid,
                                                'text'      => $msgid));
            if (count($istxt) == 1)
            {
                array_push($goodids, $istxt[0]['id']);

                if ($type == 'pot')
                {
                    if ($istxt[0]['references'] != $refs)
                        $this->ct_db->update('projects_i18n',
                                             array('references' => $refs,
                                                   'is_active'  => TRUE),
                                             array('projectid'  => $projectid,
                                                   'text'       => $msgid));
                }
                elseif ($type == 'po' && !empty($msgstr))
                {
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
        }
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
                $where .= ' B.is_translated LIKE "%'.$lang.'%" AND';
            elseif (!$addwhere['is_translated'])
                $where .= ' B.is_translated NOT LIKE "%'.$lang.'%" AND';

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

        if (isset($addwhere['is_translated']))
            if ($addwhere['is_translated'])
                $addwhere['is_translated'] = array($lang, 'LIKE');
            elseif (!$addwhere['is_translated'])
                $addwhere['is_translated'] = array($lang, 'NOT LIKE');

        $where = array('projectid' => $projectid);
        foreach ($addwhere as $key => $value)
            $where[$key] = $value;

        $req = $this->ct_db->select('projects_i18n', $where, '*', $sql);

        foreach ($req as $item)
        {
            $props = $this->ct_db->select('projects_i18n_proposals',
                                          array('text_id' => $item['id'],
                                                'lang'    => $lang));

            array_push($result, array($item, $props));
        }

        return $result;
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
    public function deleteProposal($lang, $stringid, $id)
    {
        // Delete the proposal translation
        $this->ct_db->delete('projects_i18n_proposals',
                             array('lang' => $lang, 'id' => $id));

        // Update the original translation status if needed
        $istxt = $this->ct_db->select('projects_i18n_proposals',
                                      array('text_id' => $stringid));

        if (count($istxt) == 0)
        {
            $orig = $this->ct_db->select('projects_i18n',
                                         array('id' => $stringid));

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
        $this->ct_db->delete('projects_i18n', array('projectid' => $projectid));
    }
}


/**
 * Gettext class
 */
class Gettext {


    /**
     * Import
     *
     * Create a PHP structure (array) from a Gettext pot/po file.
     * @param $file_
     *   The file.
     * @return
     *   An array.
     */
    public static function import($file_)
    {
        $document = array();

        $refs = array();
        $msgid = $msgstr = '';

        $file = file($file_);
        $lines = count($file);
        $l = 0;

        for ($l=0; $l <= $lines; $l++)
        {
            if (isset($file[$l]) && mb_stripos($file[$l], '#') === 0)
            {
                switch (mb_substr($file[$l], 1, 1))
                {
                    case ':':
                        $ref = mb_substr($file[$l], 2);
                        $eref = explode(' ', $ref);
                        array_shift($eref);

                        foreach ($eref as $ref)
                            array_push($refs, mb_substr($ref, 0, -1));

                        unset($ref);
                        unset($eref);
                        break;
                }
            }

            if (isset($file[$l]) && mb_stripos($file[$l], 'msgid ') === 0)
            {
                if ((mb_stripos($file[$l], '"') + 1) ==
                     mb_strrpos($file[$l], '"'))
                {
                    while (mb_stripos($file[$l + 1], '"') === 0)
                    {
                        $l ++;

                        $line = mb_substr($file[$l], mb_stripos($file[$l], '"'));
                        $msgid .= mb_substr($line, 1, mb_strlen($line) - 3);
                    }
                }
                else
                {
                    $start = mb_stripos($file[$l], '"') + 1;
                    $len = mb_strrpos($file[$l], '"') - 7;
                    $msgid = mb_substr($file[$l], $start, $len);
                }
            }

            if (isset($file[$l]) && mb_stripos($file[$l], 'msgstr ') === 0)
            {
                if ((mb_stripos($file[$l], '"') + 1) ==
                     mb_strrpos($file[$l], '"'))
                {
                    if (isset($file[$l + 1]))
                    {
                        while (stripos($file[$l + 1], '"') === 0)
                        {
                            $l ++;

                            $line = mb_substr($file[$l], mb_stripos($file[$l], '"'));

                            $line_ = mb_substr($line, 1, mb_strlen($line) - 2);
                            if (mb_substr($line_, mb_strlen($line_) - 1, 1) == '"')
                               $line_ = mb_substr($line, 1, mb_strlen($line) - 3);

                           $msgstr .= $line_;
                       }
                    }
                }
                else
                {
                    $start = mb_stripos($file[$l], '"') + 1;
                    $len = mb_strrpos($file[$l], '"') - 8;
                    $msgstr = mb_substr($file[$l], $start, $len);
                }

                if (!empty($msgid))
                    array_push($document,
                        array('refs'   => $refs,
                              'msgid'  => $msgid,
                              'msgstr' => $msgstr));

                $refs = array();
                $msgid = $msgstr = '';
            }
        }

        return $document;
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
        // Header
        global $shutdown_i18n;
        $shutdown_i18n = TRUE;

        include(CT_BASEDIR.'/inc/data/i18n.php');
        $en_lang = $i18n[$lang];

        $shutdown_i18n = FALSE;

        $content = "# ".$en_lang." translations for ".$name." package.\n".
                   "# This file is distributed under the same license as".
                   " the ".$name." package.\n".
                   "# This file was translated from CodingTeam at <".
                   CT_BASEURL.">.\n".
                   "msgid \"\"\n".
                   "msgstr \"\"\n".
                   "\"Project-Id-Version: ".$name."\\n\"\n".
                   "\"PO-Revision-Date: ".date('Y-m-d H:i:s')."\\n\"\n".
                   "\"MIME-Version: 1.0\\n\"\n".
                   "\"Content-Type: text/plain; charset=UTF-8\\n\"\n".
                   "\"Content-Transfer-Encoding: 8bit\\n\"\n\n";

        foreach ($phpstruct as $item)
        {
            $totranslate = $item[0];
            $translated = $item[1];

            if ($totranslate['is_active'])
                $s = '';
            else
                $s = '#~ ';

            $refs = "";
            $_r = explode(' ', $totranslate['references']);
            foreach ($_r as $r)
                $refs .= "#: ".$r."\n";

            $msgid = $totranslate['text'];

            if (count($translated) == 1)
                $msgstr = $translated[0]['text'];
            else
                $msgstr = '';

            $content .= $refs.
                        $s."msgid \"".$msgid."\"\n".
                        $s."msgstr \"".$msgstr."\"\n\n";
        }

        return $content;
    }
}
?>