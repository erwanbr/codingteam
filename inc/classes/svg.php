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

/**
 * @file
 * This file contains a class that calls DrawSVGChart
 */


/**
 * SVG class
 */
class SVG {
    private $database, $page, $xmloutput;

    function __construct ($database, $page)
    {
        // Initialization
        $this->database = $database;
        $this->page = $page;

        $drawsvgchart = getClass('drawsvgchart');

        if ($page[2] == 'project')
        {
            // Security test
            if (!ereg("^[0-9a-z_-]+$", $this->page[3]))
                exit('Error.');

            // Load project informations
            $this->project = getClass('projects.projects', $this->database);
            $projects = $this->project->load($this->page[3], 'dbname');
            if (!$projects)
                exit('Error.');
            else
                $this->id = $this->project->getId();
                $this->dbname = $this->project->getDbname();

            // Bugs
            if ($page[4] == 'bugs')
            {
                $project_versions = getClass('project.versions',
                                             $this->database);
                $project_bugs = getClass('project.bugs', $this->database);

                $versions = $project_versions->getVersions($this->id);
                $bugs_array = array();
                $bugs_total = 0;

                foreach ($versions as $version)
                {
                    $version = $version['version'];
                    $bugs = $project_bugs->countReports($this->id, $version);

                    $buga = $project_bugs->countReportsByStatus(
                                     $this->id, 'unconfirmed', $version);
                    $bugb = $project_bugs->countReportsByStatus(
                                     $this->id, 'confirmed', $version);
                    $bugc = $project_bugs->countReportsByStatus(
                                     $this->id, 'working', $version);
                    $bugd = $project_bugs->countReportsByStatus(
                                     $this->id, 'needinformations', $version);
                    $buge = $project_bugs->countReportsByStatus(
                                     $this->id, 'needcontributors', $version);
                    $bugf = $project_bugs->countReportsByStatus(
                                     $this->id, 'needtests', $version);

                    $bugs_open = $buga + $bugb + $bugc + $bugd + $buge + $bugf;

                    $bugs_array[0][$version] = $bugs;
                    $bugs_array[1][$version] = $bugs_open;
                }

                $legend = array(array('#5276A9', 'reported bugs'),
                                array('#CD3333', 'open bugs'));

                $link = CT_BASEURL.'project/'.
                        htmlspecialchars($this->dbname).
                        '/bugs/version/{data}/forceclosed';

                $svgchart = $drawsvgchart->createChart($bugs_array, $legend,
                                                       $link);

                if (!$drawsvgchart->has_errors())
                {
                    Header('Content-Type: image/svg+xml; charset=utf-8');
                    echo $drawsvgchart->getXMLOutput();
                }
                else
                    exit(i18n('Not enough values to proceed!'));
            }
            elseif ($page[4] == 'contributors')
            {
                $commits = getClass('projects.commits', $this->database);
                $datas = $commits->getProjectContributors($this->id);

                $legend = array('#5276A9', 'commits');
                $link = CT_BASEURL.'users/show/{data}';
                $svgchart = $drawsvgchart->createChart($datas, array($legend),
                                                       $link);

                if (!$drawsvgchart->has_errors())
                {
                    Header('Content-Type: image/svg+xml; charset=utf-8');
                    echo $drawsvgchart->getXMLOutput();
                }
                else
                    exit(i18n('Not enough values to proceed!'));
            }
            elseif ($page[4] == 'history')
            {
                $commits = getClass('projects.commits', $this->database);
                $datas = $commits->getProjectHistory($this->id);

                $legend = array('#CD3333', 'commits');
                $link = FALSE;
                $svgchart = $drawsvgchart->createChart($datas, array($legend),
                                                       $link, TRUE);

                if (!$drawsvgchart->has_errors())
                {
                    Header('Content-Type: image/svg+xml; charset=utf-8');
                    echo $drawsvgchart->getXMLOutput();
                }
                else
                    exit(i18n('Not enough values to proceed!'));
            }
        }
    }
}
?>