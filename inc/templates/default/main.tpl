<!DOCTYPE html>
<html lang="{tpl:lang}">
  <head>
    <base href="{tpl:baseurl}" />
    <title>{title} - {forge_title}</title>
    {htmlmeta}
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <script>try { var p = localStorage.getItem('ct-palette'); if (p) document.documentElement.setAttribute('data-palette', p); } catch (e) {}</script>
    <link href="{tpl:cssdir}screen.css" rel="stylesheet" type="text/css" media="all" />
    <link href="{tpl:cssdir}print.css" rel="stylesheet" type="text/css" media="print" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="{tpl:cssdir}mobile.css" rel="stylesheet" type="text/css" media="(max-width: 800px)" />
    <link href="{tpl:baseurl}inc/libs/fontawesome/css/all.css" rel="stylesheet" />
    <link href="{tpl:logosimages}ct_cube.ico" rel="shortcut icon" />
    <script type="text/javascript" src="{tpl:baseurl}inc/templates/default/scripts/functions.js?v={tpl:jsversion}"></script>
  </head>
  <body>
  <div id="container">

    <div id="globalmenu">
      <ul>
        <li class="title">
          <a onclick="javascript:togglemenu();" role="button" tabindex="0" aria-label="Menu"><i class="fas fa-project-diagram fa-fw" id="menuicon"></i></a>
          <span id="menuabstract">{forge}</span></li>
      </ul>
      <ul id="entries">
        {tpl:notepadmenu}
      </ul>
      <ul id="footer">
        <li><a href="index/about">{link_about}</a></li>
        <li><a href="index/tou">{link_tou}</a></li>
        <li class="second"><a href="http://codingteam.org">{poweredby}</a></li>
      </ul>
    </div>

    <div id="menuoverlay" onclick="javascript:ct_menu_close();"></div>

    <div id="header">
      <div id="header_page">

        <button type="button" id="menubutton" onclick="javascript:togglemenu();" aria-label="Menu" aria-expanded="false"><i class="fas fa-bars"></i></button>

        <img src="{view:pagelogo}" class="logo" alt="pagelogo" id="pagelogo" />
        <h1><a href="/index">{forge_title}</a></h1>

        {view:pagename}

        {view:head_member}

        {view:head_search}

        <div id="header_menu" data-more="{label_more}" data-more-title="{label_more_sections}">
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
