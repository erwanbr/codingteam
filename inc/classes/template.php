<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 CodingTeam Team (See AUTHORS and THANKS for details)
#
#    This program is free software: you can redistribute it and/or modify
#    it under the terms of the GNU General Public License as published by
#    the Free Software Foundation, either version 3 of the License, or
#    (at your option) any later version.
#
#    This program is distributed in the hope that it will be useful,
#    but WITHOUT ANY WARRANTY; without even the implied warranty of
#    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
#    GNU General Public License for more details.
#
#    You should have received a copy of the GNU General Public License
#    along with this program.  If not, see <http://www.gnu.org/licenses/>.
#
# ***** END LICENSE BLOCK *****

class Template {
    private $tpl, $page, $ct_session, $ct_db, $basedir;

    function parse ($tpl, $page, $ct_session, $ct_db, $basedir)
    {
        // Import the .tpl file
        $this->tpl_file =  file_get_contents($tpl);
        $temp['tpl:css'] = '/inc/templates/default.css';
        $temp['tpl:images'] = '/public/images/';
    
        // Set global values
        $temp['slogan'] = _('Create. Participate. Evolve. Free Software.');
        $temp['button_search'] = _('Search');
        $temp['link_freesoftwareprojects'] = _('Free software projects');
        $temp['link_forum'] = _('Forum');
        $temp['link_jabberserver'] = _('Jabber Server');
        $temp['link_notepad'] = _('Notepad');
        $temp['link_addproject'] = _('Add your project');
        $poweredby = _('Powered by CodingTeam <strong>%s</strong>');
        $temp['poweredby'] = str_replace('%s', file_get_contents(dirname(__FILE__).'/../../VERSION'), $poweredby);
        $temp['link_about'] = _('About CodingTeam');
        $temp['link_donation'] = _('Make a donation');
        
        // Set global views
        ob_start();
        require($basedir.'/inc/view/head_member.php');
        $head_member = new head_member();
        $head_member->getPageContent($ct_session, $ct_db);
        $temp['view:head_member'] = ob_get_clean(); 
        
        /*
        Recuperer vue adéquate - DEBUT
        */        
        
        // Set page data
        // là, il s'agit de récupérer via un genre de getPageData inclue dans le inc/templates/view/* adapté
        $temp['title'] = _('Index [ah]');
        $temp['htmlmeta'] = '';

        // Set page menu
        ob_start();
        echo _('idem');
        $temp['view:pagemenu'] = ob_get_clean(); 

        // Set page content
        ob_start();
        echo _('rototo (il faudrait donc inclure la vue (un genre de fonction getPageContent) contenue dans inc/templates/view)');
        $temp['view:pagecontent'] = ob_get_clean(); 

        /*
        Recuperer vue adéquate - FIN
        */        

        // Edit the template
        foreach ($temp as $key => $value)
        {
            $search[] = '{'.$key.'}';
            $replace[] = $value;
        }
        $this->tpl_show = str_replace($search, $replace, $this->tpl_file);
        
        // Show the result
        echo $this->tpl_show;
    }

}
?>