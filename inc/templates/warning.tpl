<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="{tpl:lang}" xml:lang="{tpl:lang}">
  <head>
    <base href="{tpl:baseurl}" />
    <title>{title} - CodingTeam</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <link href="{tpl:cssdir}default.css" rel="stylesheet" type="text/css" media="all" />
    <link href="{tpl:logosimages}ct_cube.ico" rel="shortcut icon" />
  </head>
  <body>

    <div id="container">

      <div id="content">
          <h1>{header}</h1>
          <div class="error-{erstat}">{error}</div>

          <p>&nbsp;</p>


          <ul>
            <li><a href="{tpl:baseurl}"><strong>{link-index}</strong></a></li>
            <li><a href="{url}#null" onclick="javascript:history.back();">{link-precedent}</a></li>
          </ul>

          <p>&nbsp;</p>

          <h2>{header-search}</h2>
          <p>{text-search}</p>
          <form action="search/" method="get">
              <p style="float: left;padding-right: 3px;">
                <input type="text" size="15" maxlength="255" name="keyword" style="width: 200px;" />
                <select name="in" style="width: 140px;">
                  {select-search}
                </select>

                <input class="submit" type="submit" value="{button-search}" />
              </p>
          </form>
      </div>

    </div>

  </body>
</html>