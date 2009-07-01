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

/**
 * @file
 * This file contains the i18n and Gettext class for projects.
 */


class I18n {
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
                elseif ($type == 'po')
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
                                                 'is_translated' => FALSE,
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

        $where = array('projectid' => $projectid);
        foreach ($addwhere as $key => $value)
            $where[$key] = $value;

        $req = $this->ct_db->select('projects_i18n', $where);
        foreach ($req as $item)
        {
            $statistics['translate'] ++;

            $where = array('text_id' => $item['id']);
            if (!is_null($lang))
                $where['lang'] = $lang;

            $childreq = $this->ct_db->select('projects_i18n_proposals', $where);
            if (count($childreq) > 0)
            {
                $statistics['proposals'] += count($childreq);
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

            if (!$istxt[0]['is_translated'])
                $this->ct_db->update('projects_i18n',
                                     array('is_translated' => TRUE),
                                     array('projectid'  => $projectid,
                                           'id'         => $text_id));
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



}


class Gettext {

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






}
?>