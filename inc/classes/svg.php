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
 * Experimental SVG graphs
 */



/**
 * SVG class
 */
class SVG {
    private $database, $basedir, $baseurl, $page, $xmloutput;

    function __construct ($database, $basedir, $baseurl, $page)
    {
        // Initialization
        $this->database = $database;
        $this->basedir = $basedir;
        $this->page = $page;
        $this->baseurl = $baseurl;

        // Start XML output
        Header('Content-Type: image/svg+xml; charset=utf-8');

        // If this is a project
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
                $this->generateProjectBugs();

        }
        else
            exit('Error.');
    }



    function generateProjectBugs()
    {
        $project_versions = getClass('project.versions', $this->database);
        $project_bugs = getClass('project.bugs', $this->database);

        $versions = $project_versions->getVersions($this->id);
        $bugs_array = array();
        $bugs_total = 0;

        foreach ($versions as $version)
        {
            $version = $version['version'];
            $bugs = $project_bugs->countReports($this->id, $version);
            /* // TEST VALUES
            if ($version == 'trunk')
                $bugs = 42;
            elseif ($version == '0.42')
                $bugs = 22;
            elseif ($version == '0.9')
                $bugs = 16;
            elseif ($version == 'francoismarcel')
                $bugs = 11;
            elseif ($version == '0.1rc1_uvr-X86')
                $bugs = 5;
            elseif ($version == '1.0')
                $bugs = 33;
            elseif ($version == '1.5')
                $bugs = 0;
            else
                $bugs = 0;
            */

            $bugs_total = $bugs_total + $bugs;
            $bugs_array[$version] = $bugs;
        }

        $max_value = max($bugs_array);
        $x = ($max_value / 100 * 110);
        $final_value = (int)($x - ($x % 4));

        $scale[4] = $final_value * 4/4;
        $scale[3] = $final_value * 3/4;
        $scale[2] = $final_value * 2/4;
        $scale[1] = $final_value * 1/4; 

        if ($scale[4] == 0)
            exit('Error: not enough values to proceed.');

        echo '<?xml-stylesheet href="'.$this->baseurl.'inc/templates/svg-graphics.css" type="text/css"?>
<svg
    xmlns:svg="http://www.w3.org/2000/svg"
    xmlns="http://www.w3.org/2000/svg"
    xmlns:xlink="http://www.w3.org/1999/xlink"
    version="1.0"
    width="450"
    height="250"
    id="svg">

    <g class="static-background">
        <path d="M 40, 14 L  55, 14" id="legendline"
            stroke="#5276A9" stroke-width="2px"/>
        <text x="57" y="17" text-anchor="start" id="reftext"
            fill="#5276A9" font-size="11px" font-family="\'DejaVu sans\', Verdana, sans-serif">
            '.i18n('bugs reported').'
        </text>

        <path d="M 40, 25 L 55, 25" id="legendline"
            stroke="#CD3333" stroke-width="2px" />
        <text x="57" y="27" text-anchor="start" id="reftext"
            fill="#CD3333" font-size="11px" font-family="\'DejaVu sans\', Verdana, sans-serif">
            '.i18n('open bugs').'
        </text>

        <path d="M 38, 33 L 430, 33" stroke="#CED0D5" stroke-witdh="1px"/>
        <text x="34" y="36" text-anchor="end" class="refleft">'.$scale[4].'</text>
        <path d="M 38, 83 L 430, 83" stroke="#EAEAEA" stroke-witdh="1px"/>
        <text x="34" y="86" text-anchor="end" class="refleft">'.$scale[3].'</text>
        <path d="M 38, 133 L 430, 133" stroke="#EAEAEA" stroke-witdh="1px"/>
        <text x="34" y="136" text-anchor="end" class="refleft">'.$scale[2].'</text>
        <path d="M 38,183 L 430,183" stroke="#EAEAEA" stroke-witdh="1px"/>
        <text x="34" y="186" text-anchor="end" class="refleft">'.$scale[1].'</text>

        <text x="34" y="236" text-anchor="end" class="refleft">0</text>';

        $j = 50;
        foreach ($bugs_array as $version => $bugs)
        {
            $i = 18 + $j;
            echo '

        <path d="M  '.$i.',234 L  '.$i.',238" stroke="#596171" stroke-width="2px"/>
        <text x="'.$i.'" y="248" text-anchor="middle" class="reftext">
        <a xlink:href="'.$this->baseurl.'project/'.$this->dbname.'/bugs/version/'.$version.'/forceclosed" target="_blank">'.mb_substr($version, 0, 6).'</a></text>';
            $j = $j + 50;
        }

    echo '
    </g>

    <defs>
        <mask id="barmask">
            <rect x="0" y="12" width="410" height="220" fill="#FFFFFF"/>
        </mask>
        <rect id="focusbar" width="14" height="211" y="34"
            style="fill:black;opacity:0"/>
        <path id="bubble" 
            d="M 4.7871575,0.5 L 39.084404,0.5 C 41.459488,0.5 43.371561,2.73 43.371561,5.5 L 43.371561,25.49999 C 43.371561,27.07677 43.83887,41.00777 42.990767,40.95796 C 42.137828,40.90787 37.97451,30.49999 36.951406,30.49999 L 4.7871575,30.49999 C 2.412072,30.49999 0.5,28.26999 0.5,25.49999 L 0.5,5.5 C 0.5,2.73 2.412072,0.5 4.7871575,0.5 z"
            fill="none" fill-opacity="0.9"
            stroke="none" stroke-opacity="0.8" stroke-width="1px"/>
    </defs>

    <g mask="url(#barmask)">
        <defs>
            <rect id="graphicbar" width="12" height="200" rx="2" ry="1"
                fill="#6C84C0" fill-opacity="0.6"
                stroke="#5276A9" stroke-width="1px"/>

            <rect style="fill:#8B2323"
                id="rectpoint"
                width="3"
                height="3" />
        </defs>';

        $x_base = 35;
        $y_base = 20;

        $previous_openbugs = 286;
        $previous_xposition = 33;

        $chart_defs = '';
        foreach ($bugs_array as $version => $bugs)
        {
            $x = 27 + $x_base;
            $y = 107 + $y_base;

            $buga = $project_bugs->countReportsByStatus($this->id, 'unconfirmed', $version);
            $bugb = $project_bugs->countReportsByStatus($this->id, 'confirmed', $version);
            $bugc = $project_bugs->countReportsByStatus($this->id, 'working', $version);
            $bugd = $project_bugs->countReportsByStatus($this->id, 'needinformations', $version);
            $buge = $project_bugs->countReportsByStatus($this->id, 'needcontributors', $version);
            $bugf = $project_bugs->countReportsByStatus($this->id, 'needtests', $version);
            $bugs_open = $buga + $bugb + $bugc + $bugd + $buge + $bugf;
            /* TEST VALUES
            if ($version == 'trunk')
                $bugs_open = 31;
            elseif ($version == '0.42')
                $bugs_open = 20;
            elseif ($version == '0.9')
                $bugs_open = 1;
            elseif ($version == 'francoismarcel')
                $bugs_open = 5;
            elseif ($version == '0.1rc1_uvr-X86')
                $bugs_open = 5;
            elseif ($version == '1.0')
                $bugs_open = 2;
            elseif ($version == '1.5')
                $bugs_open = 0;
            else
                $bugs_open = 0;
            */

            $openbugs = 233 - ceil($bugs_open / ($scale[4] / 100) * 2);
            $top = 233 - ceil($bugs / ($scale[4] / 100) * 2);

            if ($x != (27 + 35))
                $chart_defs .= 'L '.($x + 6).' '.$openbugs.'  ';
            else
                $chart_defs .= 'M '.($previous_xposition + 6).' '.$previous_openbugs.' L '.($x + 6).' '.$openbugs.'  ';

            echo '

        <g class="gbar">
            <use xlink:href="#focusbar" x="'.$x.'"/>
            <use xlink:href="#graphicbar" x="'.$x.'" y="'.$top.'"/>
            <use xlink:href="#bubble" x="'.($x - 37).'" y="'.($top - 42).'"/>
            <text class="bubbletext" fill="none" x="'.($x - 16).'" y="'.($top - 20).'">'.$bugs.'</text>
        </g>';

            if ($openbugs != 286)
            echo '
        <g class="rectpoint">
            <use xlink:href="#rectpoint" x="'.($x + 4).'" y="'.($openbugs - 1).'" />
        </g>';

            $x_base = $x_base + 50;
            $y_base = $y_base + 20;
            $previous_openbugs = $openbugs;
            $previous_xposition = $x;
        }

    echo '

        <path d="'.$chart_defs.'" stroke="#CD3333" stroke-width="1px" fill="none" />
    </g>

    <g class="static-foreground">
        <path d="M 38,233 L 430,233" stroke="#2F4F77" stroke-width="2px"/>
    </g>
</svg>';
    }

}
?>