<!DOCTYPE html>
<html lang="{tpl:lang}">
  <head>
    <meta charset="utf-8" />
    <base href="{tpl:baseurl}" />
    <title>{title} - CodingTeam</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex" />
    <link href="{tpl:cssdir}special.css" rel="stylesheet" type="text/css" media="all" />
    <link href="{tpl:baseurl}inc/libs/fontawesome/css/all.css" rel="stylesheet" />
    <link href="{tpl:logosimages}ct_cube.ico" rel="shortcut icon" />
  </head>
  <body class="sp sp-login">
    <header class="sp-top">
      <a class="sp-brand" href="{tpl:baseurl}"><img src="public/images/logos/ct_cube.png" alt="" /><span>{forge}</span></a>
    </header>

    <main class="sp-main sp-main-narrow">
      <section class="sp-card" aria-labelledby="sp-title">
        <div class="sp-visual" aria-hidden="true">
          <span class="sp-icon"><i class="fas fa-lock"></i></span>
        </div>

        <h1 id="sp-title">{header}</h1>
        <p class="sp-lead">{header-login}</p>

        <div class="sp-login-form">
          {form}
        </div>
      </section>
    </main>
  </body>
</html>
