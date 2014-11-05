<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="{tpl:lang}" xml:lang="{tpl:lang}">
  <head>
    <base href="{tpl:baseurl}" />
    <title>{title} - CodingTeam</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <link href="{tpl:cssdir}special.css" rel="stylesheet" type="text/css" media="all" />
    <link href="{tpl:logosimages}ct_cube.ico" rel="shortcut icon" />
  </head>
  <body>

    <div id="container">

      <div id="page">
          <div id="forgebanner">
            <img src="public/images/logos/ct_cube.png" alt="CodingTeam" />
            <h1><a href="">CodingTeam</a></h1>
          </div>

          <h1 class="title">{header}</h1>
          <div class="box error">{error}</div>

          <p>&nbsp;</p>

          <div class="pagecontent">

            <ul>
              <li><a href="{tpl:baseurl}"><strong>{link-index}</strong></a></li>
            </ul>

            <p>&nbsp;</p>

            <h2>{header-search}</h2>
            <p>{text-search}</p>
            <form action="search/" method="get">
                <p style="float: left;padding-right: 3px;">
                  <input type="text" size="15" maxlength="255" name="keyword" style="width: 200px;background-image: url('public/images/icons/search.png');" />
                  <select name="in" style="width: 140px;">
                    {select-search}
                  </select>

                  <input class="submit" type="submit" value="{button-search}" />
                </p>
            </form>
          </div>
      </div>

    </div>

  </body>
</html>