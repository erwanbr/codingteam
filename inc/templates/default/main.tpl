<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="{tpl:lang}" xml:lang="{tpl:lang}">
  <head>
    <base href="{tpl:baseurl}" />
    <title>{title} - {forge_title}</title>
    {htmlmeta}
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <link href="{tpl:cssdir}screen.css" rel="stylesheet" type="text/css" media="all" />
    <link href="{tpl:cssdir}print.css" rel="stylesheet" type="text/css" media="print" />
    <link href="{tpl:logosimages}ct_cube.ico" rel="shortcut icon" />
  </head>
  <body>

<div id="container">

    <div id="header">
        <div id="header-content">

            <div id="header-title">
                <img src="public/images/logos/ct_cube.png" alt="CodingTeam" />
                <h1><a href="">{forge_title}</a></h1>
            </div>

            <div id="header-menu">
                <ul>
                    {tpl:notepadmenu}
                </ul>
            </div>
        </div>
    </div>

    <div id="precontent">

        <div id="precontent-user">
            {view:head_member}
        </div>

        <div id="precontent-search">
            {view:head_search}
        </div>

    </div>

    <div id="content">

        {view:pagemenu}

        <div id="page">
            {view:pagecontent}
        </div>

    </div>

    <div id="footer">
        <p>
            Copyright © 2007-2014 CodingTeam <a href="admin" class="admin">{link_admin}</a><br />
            {execution_time}
        </p>
        <p>
            <a href="index/about">{link_about}</a> - <a href="index/tou">{link_tou}</a>
        </p>
    </div>

</div>

  </body>
</html>
