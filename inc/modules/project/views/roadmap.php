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
        $this->features = $this->project->getFeatures();

        $this->isvalid = $this->project->getValidity();
        $this->isprivate = $this->project->getPrivacy();
        check_can_see_project($this->isvalid, $this->isprivate, $this->id,
                              $this->userid, $this->ct_session, $this->ct_db,
                              $this->error, $this->features, 'roadmap');

        $this->project_admins = getClass('project.admins', $this->ct_db);
        $this->project_versions = getClass('project.versions', $this->ct_db);
        $this->project_bugs = getClass('project.bugs', $this->ct_db);

        // Popularity contest
        $previous_popularity = $this->project->getPopularity();
        $new_popularity = $previous_popularity + 1;
        $this->project->setPopularity($new_popularity);

        $this->config = getClass('config', $this->ct_db);
        $previous_overall = $this->config->get('projects', 'overall-popularity');
        $new_overall = $previous_overall + 1;
        $this->config->update('projects', 'overall-popularity', $new_overall);

        // Meta tags
        $this->metatags = array('title' => i18n('Roadmap - %(name)s', array('name' => $this->name)));
    }

    function showFeed()
    {
    }

    function treatForms()
    {
    }

    function constructView()
    {
        $construct['__tpl__'] = 'roadmap.tpl';
        $construct['widget'] = '';

        $versions = $this->project_versions->getVersions($this->id);
        $colors = array('open'   => 'FFDAB9',
                        'closed' => 'C1FFC1');

        $states = array('open'   => i18n('Issues still open'),
                        'closed' => i18n('Issues closed'));

        $construct['widget'] .= '
        <table class="legends">
          <tr>';

        foreach (array_reverse($colors) as $state => $color)
            $construct['widget'] .= '<td style="background: #'.$color.';" class="legends_box">&nbsp;</td>
                                     <td style="padding-right: 30px;">'.$states[$state].'</td>';

        $construct['widget'] .= '</tr>
        </table>';

        $classed = $versions;
        usort($classed, 'invertedvsort');

        foreach ($classed as $_version)
        {
            $downloads = $this->project_bugs->getBugsByVersion($this->id, $_version['version'], '', TRUE);

            if (count($downloads) >= 1)
            {
                $version = htmlspecialchars($_version['version']);
            
                $construct['widget'] .= '<h2><a href="project/'.$this->dbname.'/bugs/all?nbbugs=30&amp;withmilestone=1&amp;milestone='.$version.'">'.$version.'</a></h2>';

                $total_bugs = $this->project_bugs->countReports($this->id, $version, '', TRUE);

                $rejected = $this->project_bugs->countReportsByStatus($this->id, 'rejected', $_version['version'], TRUE);
                $resolved = $this->project_bugs->countReportsByStatus($this->id, 'resolved', $_version['version'], TRUE);
                $closed = $rejected + $resolved;
                $open = $total_bugs - $closed;

                $total_bugs_percent = $total_bugs * 100 / $total_bugs;

                $open_bugs_percent = ($open * 100 / $total_bugs);
                $closed_bugs_percent = ($closed * 100 / $total_bugs);

                $construct['widget'] .= '
                <div style="float: left;">
                  <div class="progressbar progressbar_left" style="background: #'.$colors['closed'].';width: '.(int)( $closed_bugs_percent * 7 ).'px;">
                    <a href="project/'.$this->dbname.'/bugs/all?nbbugs=30&amp;withmilestone=1&amp;milestone='.$version.'&amp;closed=1">&nbsp;</a></div>

                  <div class="progressbar progressbar_right" style="background: #'.$colors['open'].';width: '.(int)( $open_bugs_percent * 7 ).'px;">
                    <a href="project/'.$this->dbname.'/bugs/all?nbbugs=30&amp;withmilestone=1&amp;milestone='.$version.'&amp;active=1&amp;waiting=1&amp;unconfirmed=1">&nbsp;</a></div>
                </div>

                <div style="margin-top: 17px;">
                  <span style="padding-left: 20px;font-weight: bold;">'.(int)$closed_bugs_percent.'%</span>
                </div>

                <div style="padding-top: 30px;margin-bottom: 30px;">'.
                i18n('%(done)s bug(s) on %(total)s are closed.',
                     array('done'  => '<strong>'.$closed.'</strong>',
                           'total' => '<strong>'.$total_bugs.'</strong>')).'&nbsp;</div>';
            }
        }

        return $construct;
    }
}
?>