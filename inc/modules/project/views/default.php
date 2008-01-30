<?php
# ***** BEGIN LICENSE BLOCK *****
#
#    This file is a part of CodingTeam. See <http://www.codingteam.net>.
#    Copyright (C) 2007 CodingTeam (See AUTHORS and THANKS for details)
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

class View {
    private $session, $db, $page, $error, $langlist, $lang;
    public $is_cachable, $metatags, $maincontent;
    
    function __construct($session, $db, $page, $error, $langlist, $lang)
    {
        // Variables
        $this->ct_session = $session;
        $this->ct_db = $db;
        $this->page = $page;
        $this->error = $error;
        $this->langlist = $langlist;
        $this->lang = $lang;
        
        $this->maincontent = '';
        
        // Cache activation
        $this->is_cachable = FALSE;

        if (empty($this->page[2]))
        {
            global $baseurl;
            Header ('Status: 301 Moved Permanently', false, 301);
            Header ('Location: '.$baseurl.'projects');
            exit(); 
        }

        if (!ereg("^[0-9a-z_-]+$", $this->page[2]))
            exit('Error.');

        // Load project informations
        $this->project = getClass('projects.projects', $this->ct_db, FALSE);
        $projects = $this->project->load($this->page[2], 'dbname');
        if (!$projects)
            $this->error->displayError('Project not found.', 0);

        $this->name = htmlspecialchars($this->project->getName());
        $this->dbname = htmlspecialchars($this->project->getDbname());
        $this->logo = htmlspecialchars($this->project->getLogo());
        $this->text = $this->project->getText();
        $this->userid = $this->project->getUserid();
        $this->date = $this->project->getDate();
        $this->category = $this->project->getCategory();
        $this->license = $this->project->getLicense();
        $this->translations = $this->project->getTranslations();
        $this->languages = $this->project->getLanguages();
        $this->targetsystem = $this->project->getPlatforms();
        $this->status = $this->project->getStatus();
        $this->paypal = htmlspecialchars($this->project->getPaypal());
        $this->currency = $this->project->getCurrency();

        $user = getUser($this->userid, $this->ct_db);
        $this->username = $user->getNickname();

        // Load global datas
        global $basedir;
        require($basedir.'/inc/data/language.php');
        require($basedir.'/inc/data/i18n.php');
        require($basedir.'/inc/data/categories.php');
        require($basedir.'/inc/data/licenses.php');
        $this->datas_language = $language;
        $this->datas_i18n = $i18n;
        $this->datas_category = $categories;
        $this->datas_license = $licenses;

        // Meta tags
        $this->metatags = array('title'       => $this->name,
                                'rss'         => '',
                                'description' => '',
                                'keywords'    => ''
                               );
    }

    function treatForms()
    {
        return TRUE;
    }

    function showPage()
    {

        $file = '/public/upload/users/'.$this->userid.'/'.$this->dbname;
        if (file_exists($file))
            $logourl .= $file;
        else
            $logourl .= $this->logo;

        $this->maincontent .= '<div style="float: right;padding-left: 5px;margin-left: 5px;padding-right: 5px;border-left: 1px #8e8e8e dashed;background: #FFFAFA;">
        <a href="api/project/'.$this->dbname.'">
        <div style="background-image: url(\'public/images/icons/mimetypes/text-html.png\');" class="button">'._('OpenForge API').'</div></a>';

        if (!empty($this->paypal))
            $this->maincontent .= '<a href="https://www.paypal.com/cgi-bin/webscr?cmd=_donations&amp;business='.urlencode($this->paypal).'&amp;item_name='.$this->name.'%20Donation&amp;no_shipping=1&amp;no_note=1&amp;tax=0&amp;currency_code='.$this->currency.'&amp;bn=PP%2dDonationsBF&amp;charset=UTF%2d8">
            <div style="background-image: url(\'public/images/icons/mimetypes/application-certificate.png\');" class="button">'._('Make a donation').'</div></a>';

        $this->maincontent .= '</div>
        <h1>'.$this->name.'</h1>
        <a href="'.$logourl.'">
        <img src="'.$logourl.'" alt="'.$this->dbname.'" style="float: left;width: 80px;height: 80px;margin: 10px;" /></a>
        <ul>
        <li>'._('Project initiator: ').'<a href="users/show/'.$this->username.'"><strong>'.$this->username.'</strong></a></li>
        <li>'._('Added: ').'<strong>'.i18nDate($this->date, $this->lang).'</strong></li>
        <li>'._('Category: ').'<a href="projects/category/'.$this->category.'"><strong>'.$this->datas_category[$this->category].'</strong></a></li>
        <li>'._('License: ').'<a href="projects/license/'.$this->license.'"><strong>'.$this->datas_license[$this->license].'</strong></a></li>
        <li>'._('Overall downloads number: ').'<strong>...soon...</strong></li>
        </ul>
        <h2>'._('Technical specifications').'</h2>
        <ul>
        <li>'._('Language(s): ');
        $language_list = explode(' ', $this->languages);
        for($i=0; $i<sizeof($language_list); $i++)
            if (!empty($language_list[$i]))
            $this->maincontent .= '<a href="projects/language/'.$language_list[$i].'"><strong>'.$this->datas_language[$language_list[$i]].'</strong></a> ';
        $this->maincontent .= '</li>
        
        <li>'._('Available translation(s): ');
        $i18n_list = explode(' ', $this->translations);
        for($i=0; $i<sizeof($i18n_list); $i++)
            if (!empty($i18n_list[$i]))
            $this->maincontent .= '<a href="projects/translation/'.$i18n_list[$i].'"><strong>'.$this->datas_i18n[$i18n_list[$i]].'</strong></a> ';
        $this->maincontent .= '</li>
        
        <li>'._('Targeted system(s): ');
        if ($this->targetsystem === 0)
            $this->maincontent .= '<a href="projects/system/all"><strong>'._('Platform independant').'</strong></a>';
        else
        {
            $system_list = explode(' ', $this->targetsystem);
            for($i=0; $i<sizeof($system_list); $i++)
                if (!empty($system_list[$i]))
                {
                    switch($system_list[$i])
                    {
                    case 'posix':
                        $platform = 'POSIX (GNU/Linux, BSD, UNIX)';
                        break;

                    case 'bsd':
                        $platform = 'BSD (*BSD, Mac OS)';
                        break;

                    case 'msdos':
                        $platform = 'MS-DOS - Microsoft Windows';
                        break;

                    case 'others':
                        $platform = _('Others');
                        break;

                    default:
                        exit('Error.');
                    }

                    $this->maincontent .= '<a href="projects/system/'.$system_list[$i].'"><strong>'.$platform.'</strong></a> ';
                }
        }
        $this->maincontent .= '</li>

        <li>'._('Status: ');
        $available_status = array('planned' => _('Planned'),
                                  'development' => _('Development'),
                                  'testing' => _('Testing'),
                                  'alpha' => _('Alpha'),
                                  'beta' => _('Beta'),
                                  'stable' => _('Stable'),
                                  'abandonned' => _('Abandonned')
                                 );
        $this->maincontent .= '<a href="projects/status/'.$this->status.'"><strong>'.$available_status[$this->status].'</strong></a></li>
        </ul>
        
        <h2>'._('Project administrators').'</h2>
        <em>...soon...</em>';

        $textview = getClass('textview', $this->ct_db);
        $this->maincontent .= '<h2>'._('Description of the project').'</h2>'.$textview->prepare($this->text);

        return $this->maincontent;
    }
}
?>