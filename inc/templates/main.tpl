<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="{tpl:lang}" xml:lang="{tpl:lang}">
<head>
<title>{title} - CodingTeam</title>
{htmlmeta}
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<link href="{tpl:cssdir}default.css" rel="stylesheet" type="text/css" />
<link href="{tpl:images}ct_cube.ico" rel="shortcut icon" />
</head>
<body>

<div id="container">

    <div id="header">
        <a href="/{tpl:lang}/index"><img src="{tpl:images}ct_logo_both.png" alt="CodingTeam" class="headerimg" /></a>
        <h1>{slogan}</h1>

        <div id="member">
            {view:head_member}
        </div>
        
        <div id="lang">
            <a href="/en/{tpl:requesturi}"><img src="{tpl:images}flag_en.png" alt="English" /></a>
            <a href="/fr/{tpl:requesturi}"><img src="{tpl:images}flag_fr.png" alt="Français" /></a>
        </div>

        <div id="search">
            <form action="" method="get">
                <p>
                    <input type="text" size="15" maxlength="255" name="q" value="" />
                    <input class="submit" type="submit" value="{button_search}" />
                </p>
            </form> 
        </div>

        <div id="navcontainer">
	        <ul id="navlist">
		        <li><a href="/{tpl:lang}/index" {tpl:index}>CodingTeam</a></li>
		        <li><a href="/{tpl:lang}/projects" {tpl:projects}>{link_freesoftwareprojects}</a></li>
		        <li><a href="/{tpl:lang}/forum" {tpl:forum}>{link_forum}</a></li>
		        <li><a href="/{tpl:lang}/jabber" {tpl:jabber}>{link_jabberserver}</a></li>
		        <li><a href="/{tpl:lang}/paste" {tpl:paste}>{link_notepad}</a></li>
		    </ul>
        </div>


        <div id="lastlink">
            <ul>
                <li><a href="/{tpl:lang}/projects/add">{link_addproject}</a></li>                
            </ul>
        </div>
    </div>

    <div id="menu">
        {view:pagemenu}
    </div>

    <div id="content">
        {view:pagecontent}
    </div>

    <div id="footer">
        <div id="powered">
            <a href="http://source.codingteam.net">{poweredby}</a><br />
            <a href="http://www.codingteam.net"><strong>http://www.codingteam.net</strong></a>
        </div>
        <p>
            Copyright © 2006-2007 CodingTeam<br />
            <a href="/{tpl:lang}/index/about">{link_about}</a> - <a href="/{tpl:lang}/index/donation">{link_donation}</a><br />
            <a href="http://validator.w3.org/check?uri=referer">
                        <img src="{tpl:images}valid_xhtml.png" alt="Valid XHTML 1.0 Strict" /></a>
            <a href="http://jigsaw.w3.org/css-validator/check/referer">
                        <img src="{tpl:images}valid_css.png" alt="Valid XHTML 1.0 Strict" /></a>
        </p>
    </div>
</div>

</body>
</html>