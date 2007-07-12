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
    private $tpl;

    function staticview ()
    {
        echo '<b>CODINGTEAM.NET</b> - Créez. Participez. Evoluez. Logiciel libre.';
    }

    function parse ($tpl)
    {
        // Import the .tpl file
        $this->tpl_file =  file_get_contents($tpl);
    
        // Set values
        $temp['title'] = 'CodingTeam Template Testing';
        $temp['contenu'] = 'srogneugneu';
        
        // Do work
        ob_start();
        for ($i = 0; $i <= 5; $i ++)
            echo 'coucou toi<br />';
        $temp['test'] = ob_get_clean();        
        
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