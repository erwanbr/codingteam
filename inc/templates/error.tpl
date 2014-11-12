<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="{tpl:lang}" xml:lang="{tpl:lang}">
  <head>
    <base href="{tpl:baseurl}" />
    <title>{title} - CodingTeam</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <link href="{tpl:cssdir}special.css" rel="stylesheet" type="text/css" />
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

        <h2>{header-report}</h2>
        <table style="width: 100%;">
          <tr>
            <td class="background_table_first">{table-bugstatus-key}</td>
            <td class="background_table_first"><strong>{table-bugstatus-value}</strong></td>
          </tr>
          <tr>
            <td class="background_table_second">{table-affects-key}</td>
            <td class="background_table_second"><strong><a href="http://{table-affects-value}">{table-affects-value}</a></strong></td>
          </tr>
          <tr>
            <td class="background_table_first">{table-url-key}</td>
            <td class="background_table_first"><strong><a href="http://{table-affects-value}{table-url-value}">{table-url-value}</a></strong></td>
          </tr>
          <tr>
            <td class="background_table_second">{table-version-key}</td>
            <td class="background_table_second"><strong>{table-version-value}</strong></td>
          </tr>
          <tr>
            <td class="background_table_first" style="width: 150px;">{table-server-key}</td>
            <td class="background_table_first">{table-server-value}</td>
          </tr>
          <tr>
            <td class="background_table_second">{table-date-key}</td>
            <td class="background_table_second">{table-date-value}</td>
          </tr>
        </table>

        {debug}

        <p>&nbsp;</p>

        <h2>{header-reproduce}</h2>
        <div class="boxreproduce">
          <ul>
            <li class="li"><strong>{contact-srvadmin}</strong><br />
              {contact-srvadmin-more}</li>

            <li class="li"><strong>{report-upstream}</strong><br />
              {report-upstream-more}</li>
          </ul>
        </div>

        </div>

      </div>

    </div>

  </body>
</html>