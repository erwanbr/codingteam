<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2012 Erwan Briand <erwan@codingteam.net>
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

        if (empty($this->page[3]))
            exit('Error.');

        if (!mb_ereg("^[0-9a-z-]+$", $this->page[3]))
            exit('Error.');

        // Load project informations
        $this->team = getClass('team.team', $this->ct_db);
        $team = $this->team->load($this->page[3], 'dbname');
        if (!$team)
            $this->error->displayError(i18n('Team not found.'), 0);

        $this->id = $this->team->getId();
        $this->name = htmlspecialchars($this->team->getName());
        $this->dbname = htmlspecialchars($this->team->getDbname());
        $this->rule = $this->team->getRule();
        $this->logo = htmlspecialchars($this->team->getLogo());
        $this->text = $this->team->getText();
        $this->allow_nl2br = $this->team->getAllownl2br();
        $this->date = $this->team->getDate();
        $this->initiator_id = $this->team->getInitiatorid();
        $this->leader_id = $this->team->getLeaderid();

        // Meta tags
        $this->metatags = array('title'      => $this->name,
                                'javascript' => 'public/textview-func.js');
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct = array();
        $construct['__tpl__'] = 'show.tpl';

        $construct['_dbname'] = $this->dbname;
        $construct['_name'] = $this->name;
        $construct['_date'] = i18nDate($this->date, $this->lang);

        $construct['_initiator_infos'] = show_user_infos('', $this->initiator_id,
                                                         $this->ct_db, $this->lang,
                                                         FALSE);

        $construct['_leader_infos'] = show_user_infos('', $this->leader_id,
                                                      $this->ct_db, $this->lang,
                                                      FALSE);

        $file = 'public/upload/projects/'.$this->dbname.'/'.$this->logo;

        if ($this->logo == '!none!')
            $construct['logourl'] = 'public/images/team.png';
        elseif (file_exists(CT_BASEDIR.'/'.$file))
            $construct['logourl'] = 'project/'.$this->dbname.'/upload/'.$this->logo;
        else
            $construct['logourl'] = $this->logo;

        $textview = getClass('textview');
        $construct['_text'] = $textview->prepare($this->text, $this->allow_nl2br);

        $construct['members'] = array();
        $members = $this->team->getMembers();
        foreach ($members as $member)
            array_push($construct['members'], show_user_infos('', $member, $this->ct_db, $this->lang, FALSE, FALSE, TRUE));

        if ($this->rule == 'public')
            $st = i18n('public');
        else
            $st = i18n('private');

        $construct['status'] = '<strong>'.$st.'</strong>';

        $construct['numbers'] = '<strong>'.count($members).'</strong>';

        return $construct;
    }
}
?>