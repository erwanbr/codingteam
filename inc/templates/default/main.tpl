<!DOCTYPE html>
<html lang="{tpl:lang}">
  <head>
    <base href="{tpl:baseurl}" />
    <title>{title} - {forge_title}</title>
    {htmlmeta}
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <link href="{tpl:cssdir}screen.css" rel="stylesheet" type="text/css" media="all" />
    <link href="{tpl:cssdir}print.css" rel="stylesheet" type="text/css" media="print" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <link href="{tpl:cssdir}mobile.css" rel="stylesheet" type="text/css" media="(max-width: 800px)" />
    <link href="{tpl:logosimages}ct_cube.ico" rel="shortcut icon" />
  </head>
  <body>
  <div id="container">

    <div id="globalmenu">
      <ul>
        <li class="title">Forge</li>

        {tpl:notepadmenu}

        {view:head_member}
      </ul>
      <div id="footer">
        <a href="http://codingteam.org">
          <img src="public/images/logos/ct_cube_material.png" alt="CodingTeam" />
          CodingTeam
        </a>
      </div>
    </div>

    <div id="header">
      <div id="header_page">
        <h1><a href="/index">{forge_title}</a></h1>
        {view:pagename}

        {view:head_search}

        <img src="{view:pagelogo}" class="logo" alt="pagelogo" />

        <div id="header_menu">
          {view:pagemenu}
        </div>
      </div>

    </div>

    <div id="content">
      {view:additionalmenu}

      <div id="page">
        {view:pagecontent}
      </div>
    </div>

  </div>
  </body>
</html>
