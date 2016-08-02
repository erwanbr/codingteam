<!DOCTYPE html>
<html lang="{tpl:lang}">
  <head>
    <base href="{tpl:baseurl}" />
    <title>{title} - {forge_title}</title>
    {htmlmeta}
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <link href="{tpl:cssdir}screen.css" rel="stylesheet" type="text/css" media="all" />
    <link href="{tpl:cssdir}print.css" rel="stylesheet" type="text/css" media="print" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="{tpl:cssdir}mobile.css" rel="stylesheet" type="text/css" media="(max-width: 640px)" />
    <link href="{tpl:logosimages}ct_cube.ico" rel="shortcut icon" />
  </head>
  <body>
  <div id="container">

    <div id="header">
      <div id="header_basic">
        <div id="header_basic_content">
          <div id="header_basic_content_right">
            <ul>
              {tpl:notepadmenu}
              <!--<li><a href="http://codingteam.net/project/codingteam/doc">Get help</a></li>-->
            </ul>
          </div>
          <div id="header_basic_content_left">
            {view:head_member}
          </div>
        </div>
      </div>
      <div id="header_page">
        <div id="header_page_content">
          {view:pagemenu}
        </div>
      </div>
    </div>

    <div id="content">
      <div id="page">
        {view:pagecontent}
      </div>
    </div>

  </div>
  </body>
</html>
