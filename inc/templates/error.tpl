<!DOCTYPE html>
<html lang="{tpl:lang}">
  <head>
    <meta charset="utf-8" />
    <base href="{tpl:baseurl}" />
    <title>{title} - CodingTeam</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex" />
    <link href="{tpl:cssdir}special.css" rel="stylesheet" type="text/css" />
    <link href="{tpl:baseurl}inc/libs/fontawesome/css/all.css" rel="stylesheet" />
    <link href="{tpl:logosimages}ct_cube.ico" rel="shortcut icon" />
  </head>
  <body class="sp sp-error">
    <header class="sp-top">
      <a class="sp-brand" href="{tpl:baseurl}"><img src="public/images/logos/ct_cube.png" alt="" /><span>{forge}</span></a>
    </header>

    <main class="sp-main sp-main-wide">
      <section class="sp-card" aria-labelledby="sp-title">
        <div class="sp-visual" aria-hidden="true">
          <span class="sp-icon"><i class="fas fa-bug"></i></span>
        </div>

        <h1 id="sp-title">{header}</h1>
        <p class="sp-lead">{lead}</p>
        <div class="sp-message sp-message-error"><i class="fas fa-exclamation-triangle"></i><div>{error}</div></div>

        <div class="sp-actions">
          <a class="sp-btn sp-btn-primary" href="{tpl:baseurl}{url-raw}" data-sp-reload="1"><i class="fas fa-redo"></i>{link-retry}</a>
          <a class="sp-btn" href="{tpl:baseurl}"><i class="fas fa-home"></i>{link-index}</a>
        </div>

        <details class="sp-details">
          <summary><i class="fas fa-clipboard-list"></i>{header-report}</summary>
          <dl class="sp-report" id="sp-report">
            <dt>{table-bugstatus-key}</dt><dd><strong>{table-bugstatus-value}</strong></dd>
            <dt>{table-affects-key}</dt><dd>{table-affects-value}</dd>
            <dt>{table-url-key}</dt><dd><code>{table-url-value}</code></dd>
            <dt>{table-version-key}</dt><dd>{table-version-value}</dd>
            <dt>{table-server-key}</dt><dd>{table-server-value}</dd>
            <dt>{table-date-key}</dt><dd>{table-date-value}</dd>
          </dl>
          <button type="button" class="sp-btn sp-btn-small" data-sp-copy="sp-report" data-sp-copied="{copied}"><i class="far fa-copy"></i><span>{copy-report}</span></button>
        </details>

        {debug}

        <h2>{header-reproduce}</h2>
        <ol class="sp-steps">
          <li><strong>{contact-srvadmin}</strong><span>{contact-srvadmin-more}</span></li>
          <li><strong>{report-upstream}</strong><span>{report-upstream-more}</span></li>
        </ol>
      </section>
    </main>

    <script>
      document.querySelectorAll('[data-sp-reload]').forEach(function (link) {
        link.addEventListener('click', function (event) {
          event.preventDefault();
          window.location.reload();
        });
      });
      document.querySelectorAll('[data-sp-copy]').forEach(function (button) {
        button.addEventListener('click', function () {
          var report = document.getElementById(button.getAttribute('data-sp-copy'));
          var lines = [document.getElementById('sp-title').textContent.trim()];
          var message = document.querySelector('.sp-message-error');
          if (message)
            lines.push(message.textContent.trim().replace(/\s+/g, ' '));
          report.querySelectorAll('dt').forEach(function (dt) {
            lines.push(dt.textContent.trim() + ' ' + dt.nextElementSibling.textContent.trim().replace(/\s+/g, ' '));
          });
          var text = lines.join('\n');
          var done = function () {
            button.querySelector('span').textContent = button.getAttribute('data-sp-copied');
          };
          if (navigator.clipboard && window.isSecureContext)
            navigator.clipboard.writeText(text).then(done);
          else {
            var area = document.createElement('textarea');
            area.value = text;
            document.body.appendChild(area);
            area.select();
            document.execCommand('copy');
            area.remove();
            done();
          }
        });
      });
    </script>
  </body>
</html>
