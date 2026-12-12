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
  <body class="sp sp-{kind}">
    <header class="sp-top">
      <a class="sp-brand" href="{tpl:baseurl}"><img src="public/images/logos/ct_cube.png" alt="" /><span>{forge}</span></a>
    </header>

    <main class="sp-main">
      <section class="sp-card" aria-labelledby="sp-title">
        <div class="sp-visual" aria-hidden="true">
          <span class="sp-code">{code}</span>
          <span class="sp-icon"><i class="{icon}"></i></span>
        </div>

        <h1 id="sp-title">{header}</h1>
        <p class="sp-lead">{lead}</p>
        {message}

        <div class="sp-actions">
          <a class="sp-btn sp-btn-primary" href="{tpl:baseurl}"><i class="fas fa-home"></i>{link-index}</a>
          <a class="sp-btn" href="{tpl:baseurl}" data-sp-back="1"><i class="fas fa-arrow-left"></i>{link-back}</a>
        </div>

        <form class="sp-search" action="search/" method="get" role="search">
          <label for="sp-keyword">{text-search}</label>
          <div class="sp-search-row">
            <i class="fas fa-search"></i>
            <input type="search" id="sp-keyword" name="keyword" maxlength="255" placeholder="{placeholder-search}" />
            <button type="submit" class="sp-btn">{button-search}</button>
          </div>
        </form>

        <p class="sp-url"><span>{url-label}</span> <code>{url}</code></p>
      </section>
    </main>

    <script>
      document.querySelectorAll('[data-sp-back]').forEach(function (link) {
        if (window.history.length < 2 || !document.referrer) {
          link.hidden = true;
          return;
        }
        link.addEventListener('click', function (event) {
          event.preventDefault();
          window.history.back();
        });
      });
    </script>
  </body>
</html>
