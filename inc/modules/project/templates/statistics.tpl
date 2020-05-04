<h1><?=i18n('Statistics');?></h1>

<p class="spacer">&nbsp;</p>

<script type="text/javascript">
  document.write("<h2 class=\"tablinks\">");
  document.write("<a href=\"project/<?=$_dbname;?>/statistics#overview\" onclick=\"javascript:toggle_show('htab', 'overview');\" id=\"htablink0\" class=\"current\"><?=i18n('Overview');?></a>");
  document.write("<a href=\"project/<?=$_dbname;?>/statistics#sourcecode\" onclick=\"javascript:toggle_show('htab', 'sourcecode');\" id=\"htablink1\"><?=i18n('Source code');?></a>");
  document.write("</h2>");
</script>

<noscript>
  <h2 id="overview"><?=i18n('Overview');?></h2>
</noscript>

<div id="htab0">

  <table style="width: 100%;" class="statstable">
    <caption><?=i18n('Current status');?></caption>

    <tbody>
      <tr>
        <td style="width: 16%;" class="background_table_second">
          <i class="fas fa-database fa-fw" id="menuicon"></i>
          <?=i18n('Commits: %(nb)s', array('nb' => '<strong>'.$commits_number.'</strong>'));?>
        </td>
        <td style="width: 16%;" class="background_table_second">
          <i class="fas fa-bug fa-fw" id="menuicon"></i>
          <?=i18n('Bugs: %(bugs)s', array('bugs' => '<strong>'.$o_bugs.'</strong>'));?>
        </td>
        <td style="width: 16%;" class="background_table_second">
          <i class="fas fa-comment fa-fw" id="menuicon"></i>
          <?=i18n('Topics: %(forum)s', array('forum' => '<strong>'.$o_forum.'</strong>'));?>
        </td>
        <td style="width: 15%;" class="background_table_second">
          <i class="fas fa-newspaper fa-fw" id="menuicon"></i>
          <?=i18n('News: %(news)s', array('news' => '<strong>'.$o_news.'</strong>'));?>
        </td>
        <td style="width: 13%;" class="background_table_second">
          <i class="fas fa-book fa-fw" id="menuicon"></i>
          <?=i18n('Pages: %(doc)s', array('doc' => '<strong>'.$o_doc.'</strong>'));?>
        </td>
        <td style="width: 20%;" class="background_table_second">
          <i class="fas fa-download fa-fw" id="menuicon"></i>
          <?=i18n('Downloads: %(nb)s', array('nb' => '<strong>'.$overalldownload.'</strong>'));?>
        </td>
      </tr>
    </tbody>
  </table>

  <table style="width: 100%;">
    <tr>
      <td style="padding-right: 2.0em;" class="border_right">
        <div class="chart"><object data="svg/project/<?=$_dbname;?>/history" type="image/svg+xml"></object></div>
      </td>
      <td style="vertical-align: top;padding-left: 1.0em;">
        <h3 style="margin-top: 0;margin-bottom: 1.0em;"><?=i18n('Activity report');?></h3>

        <p><i class="fas fa-database fa-fw" id="menuicon"></i>
        <?=i18n('Commits per month: %(averagecommits)s', array('averagecommits' => '<strong>'.$average_commits.'</strong>'));?></p>

        <p><i class="fas fa-chart-line fa-fw" id="menuicon"></i>
        <?=i18n('Contributions per month: %(averagecontribs)s', array('averagecontribs' => '<strong>'.$average_contribs.'</strong>'));?></p>

        <h3 style="margin-top: 1.0em;margin-bottom: 1.0em;"><?=i18n('Contributions');?></h3>

        <canvas id="doughnut-chart" class="statspie" width="100" height="100"></canvas>
        <script type="text/javascript">
        function getRandomColor() {
            var letters = '0123456789ABCDEF'.split('');
            var color = '#';
            for (var i = 0; i < 6; i++ ) {
                color += letters[Math.floor(Math.random() * 16)];
            }
            return color;
        }

        new Chart(document.getElementById("doughnut-chart"), {
            type: 'doughnut',
            data: {
              labels: [<?php foreach ($stats_repart_array as $key => $value): ?>
                         "<?=$key;?>",
                       <?php endforeach; ?>
                      ],
              datasets: [
                {
                  data: [<?php foreach ($stats_repart_array as $key => $value): ?>
                           "<?=$value;?>",
                         <?php endforeach; ?>
                        ],
                  backgroundColor: [<?php foreach ($stats_repart_array as $key => $value): ?>
                         getRandomColor(),
                       <?php endforeach; ?>
                       ]
                }
              ]
            }
        });
        </script>

      </td>
    </tr>
  </table>

  <table style="width: 100%;" class="statstable">
    <caption><?=i18n('Activity timeline');?></caption>

    <thead>
      <tr>
        <th colspan="2">&nbsp;</th>
        <th colspan="3" class="center"><?=i18n('Contributions');?></th>
      </tr>
      <tr>
        <th><?=i18n('Year and month');?></th>
        <th style="width: 10%;"><?=i18n('Commits');?></th>
        <th style="width: 10%;"><?=i18n('Bugs');?></th>
        <th style="width: 10%;"><?=i18n('Forum');?></th>
        <th style="width: 10%;"><?=i18n('Documentation');?></th>
      </tr>
    </thead>

    <?php foreach ($dates as $key => $value): ?>
      <tbody>
        <tr class="background_normal statsline">
          <td class="border_bottom">
            <ul class="statslink">
              <li>
                <a onclick="javascript:hideorshow('<?=$key;?>');"><strong><?=$key;?></strong></a>
              </li>
            </ul>
          </td>
          <td class="border_bottom center"><strong><?=i18nNumber(((array_key_exists($key, $commits_year)) ? $commits_year[$key] : 0), $_lang);?></strong></td>
          <td class="border_bottom center"><strong><?=i18nNumber(((array_key_exists($key, $bugs_year)) ? $bugs_year[$key] : 0), $_lang);?></strong></td>
          <td class="border_bottom center"><strong><?=i18nNumber(((array_key_exists($key, $forum_year)) ? $forum_year[$key] : 0), $_lang);?></strong></td>
          <td class="border_bottom center"><strong><?=i18nNumber(((array_key_exists($key, $doc_year)) ? $doc_year[$key] : 0), $_lang);?></strong></td>
        </tr>
      </tbody>

      <tbody id="year<?=$key;?>" style="width: 100%;">
        <?php $i = 0; ?>
        <?php foreach ($value as $key => $val): ?>
        <?php (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr class="<?=$cl;?> statsline">
            <td style="padding: 5px 5px 5px 10px;"><?=$months[$key];?></td>
            <td class="center" style="width: 10%;"><?=i18nNumber($val[0], $_lang);?></td>
            <td class="center" style="width: 10%;"><?=i18nNumber($val[1], $_lang);?></td>
            <td class="center" style="width: 10%;"><?=i18nNumber($val[2], $_lang);?></td>
            <td class="center" style="width: 10%;"><?=i18nNumber($val[3], $_lang);?></td>
          </tr>
        <?php $i ++; ?>
        <?php endforeach; ?>
      </tbody>
    <?php endforeach; ?>

  </table>

</div>

<noscript>
  <p>&nbsp;</p>
  <h2 id="sourcecode"><?=i18n('Source code');?></h2>
</noscript>

<div id="htab1">
  <?php if ($cstats_exists): ?>
    <table style="width: 100%;">
      <tr>
        <td style="vertical-align: top;width: 30%;" class="border_right">

          <canvas id="doughnut-chart-code" class="statspie" width="100" height="100"></canvas>
          <script type="text/javascript">
          new Chart(document.getElementById("doughnut-chart-code"), {
              type: 'doughnut',
              data: {
                labels: [<?php foreach ($cstatsarray as $key => $value): ?>
                           "<?=$key;?>",
                         <?php endforeach; ?>
                        ],
                datasets: [
                  {
                    data: [<?php foreach ($cstatsarray as $key => $value): ?>
                             "<?=$value;?>",
                           <?php endforeach; ?>
                          ],
                    backgroundColor: [<?php foreach ($cstatsarray as $key => $value): ?>
                           getRandomColor(),
                         <?php endforeach; ?>
                         ]
                  }
                ]
              }
          });
          </script>

        </td>
        <td style="vertical-align: top;padding-left: 1.0em;">
          <h3 style="margin-top: 0;margin-bottom: 1.0em;"><?=i18n('Code analysis');?></h3>

          <p><i class="fas fa-code fa-fw" id="menuicon"></i>
            <?=i18n('Mostly written in %(lang)s', array('lang' => '<a href="projects/browse/language/'.$first_lang_name.'"><strong>'.$langs[$first_lang_name].'</strong></a>'));?></p>

          <p><i class="fas fa-comments fa-fw" id="menuicon"></i>
          <?=i18n('Overall comment ratio: %(ratio)s%', array('ratio' => '<strong>'.$cstats['total']['comment_ratio'].'</strong>'));?></p>

          <p><i class="fas fa-file fa-fw" id="menuicon"></i>
          <?=i18n('Total source code files: %(files)s', array('files' => '<strong>'.i18nNumber($cstats['total']['files'], $_lang).'</strong>'));?></p>

          <p><i class="fas fa-grip-lines fa-fw" id="menuicon"></i>
          <?=i18n('Total lines: %(lines)s', array('lines' => '<strong>'.i18nNumber($cstats['total']['lines'], $_lang).'</strong>'));?></p>
        </td>
      </tr>
    </table>

    <table style="width: 100%;" class="statstable">
      <caption><?=i18n('Lines of code by languages');?></caption>

      <thead>
        <tr>
          <th><?=i18n('Language');?></th>
          <th style="width: 10%;"><?=i18n('Files');?></th>
          <th style="width: 10%;" class="current-th"><?=i18n('Code lines');?></th>
          <th style="width: 10%;"><?=i18n('Comment lines');?></th>
          <th style="width: 10%;"><?=i18n('Comment ratio');?></th>
          <th style="width: 10%;"><?=i18n('Total lines');?></th>
        </tr>
      </thead>
      <tbody>
        <?php $i == 0; ?>
        <?php foreach ($cstats['languages'] as $lang): ?>
        <?php (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr class="<?=$cl;?>">
            <td>
              <a href="projects/browse/language/<?=$lang['name'];?>"><?=$langs[$lang['name']];?></a>
            </td>
            <td class="center"><?=i18nNumber($lang['files'], $_lang);?></td>
            <td class="center current-td"><?=i18nNumber($lang['lines_code'], $_lang);?></td>
            <td class="center"><?=i18nNumber($lang['lines_comment'], $_lang);?></td>
            <td class="center"><?=round(($lang['lines_comment'] / ($lang['lines_comment'] + $lang['lines_code']) * 100), 2);?>%</td>
            <td class="center"><?=i18nNumber(($lang['lines_comment'] + $lang['lines_code']), $_lang);?></td>
          </tr>
        <?php $i ++; ?>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p><?=i18n('The source code of this project has not been analyzed yet.');?></p>
  <?php endif; ?>
</div>

<script type="text/javascript">
  var pages = new Array('overview', 'sourcecode');
  start_notepad('htab', pages);

function onload()
{
    var load_years = new Array(<?=$years_list;?>);
    load_years.shift();

    for (var i=0; i<load_years.length; i++)
    {
        var year = load_years[i];
        document.getElementById('year' + year).style.display='none';
    }
}
window.onload = onload();

function hideorshow(year)
{
    formconf = document.getElementById('year' + year);

    if (formconf.style.display == 'none')
        formconf.style.display = 'table-row-group';
    else
        formconf.style.display = 'none';
}
</script>
