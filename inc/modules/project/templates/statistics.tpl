<h1><?=i18n('Statistics');?></h1>

<script type="text/javascript">
  document.write("<h2 class=\"tablinks\">");
  document.write("  <a href=\"project/<?=$_dbname;?>/statistics#overview\" onclick=\"javascript:toggle_show('htab', 'overview');\" id=\"htablink0\" class=\"current\"><?=i18n('Overview');?></a>");
  document.write("  <a href=\"project/<?=$_dbname;?>/statistics#activity\" onclick=\"javascript:toggle_show('htab', 'activity');\" id=\"htablink1\"><?=i18n('Activity');?></a>");
  document.write("  <a href=\"project/<?=$_dbname;?>/statistics#sourcecode\" onclick=\"javascript:toggle_show('htab', 'sourcecode');\" id=\"htablink2\"><?=i18n('Source code');?></a>");
  document.write("</h2>");
</script>

<noscript>
  <h2 id="overview"><?=i18n('Overview');?></h2>
</noscript>

<div id="htab0">
  <table style="width: 100%;margin-bottom: 20px;">
    <tr>
      <td style="width: 70%;vertical-align: top;padding-right: 30px;" class="border_right">
        <object data="svg/project/<?=$_dbname;?>/commits" width="100%" height="270" type="image/svg+xml" class="chart"></object>
      </td>
      <td style="vertical-align: top;padding-left: 15px;">
        <h3 style="margin-top: 0px;margin-bottom: 15px;"><?=i18n('Contributors');?></h3>

        <img src="svg/project/<?=$_dbname;?>/pie/<?=$o_pie_total;?>/50x50/<?=$o_pie_contribs;?>" alt="pie" />

        <h3 style="margin-top: 0px;margin-bottom: 15px;margin-top: 15px;"><?=i18n('Global data');?></h3>

        <div style="background-image: url('public/images/icons/actions/go-bottom.png');" class="button">
          <?=i18n('Overall download number: %(overalldownload)s', array('overalldownload' => '<strong>'.$overalldownload.'</strong>'));?>
        </div>

        <div style="background-image: url('public/images/icons/apps/web-browser.png');" class="button">
          <?=i18n('Popularity: %(pop)s%', array('pop' => '<strong>'.$popularity.'</strong>'));?>
        </div>
      </td>
    </tr>
  </table>

  <table style="width: 100%;">
    <caption><?=i18n('Current status');?></caption>

    <tbody>
      <tr>
        <td style="width: 25%;">
          <div style="background-image: url('public/images/icons/categories/preferences-system.png');" class="button">
            <span style="font-size: 1.1em;"><?=i18n('Bug reports: %(bugs)s', array('bugs' => '<strong>'.$o_bugs.'</strong>'));?></span>
          </div>        
        </td>
        <td style="width: 25%;">
          <div style="background-image: url('public/images/icons/stock/net/stock_mail.png');" class="button"></span>
            <span style="font-size: 1.1em;"><?=i18n('Forum topics: %(forum)s', array('forum' => '<strong>'.$o_forum.'</strong>'));?>
          </div>
        </td>
        <td style="width: 25%;">
          <div style="background-image: url('public/images/icons/stock/generic/stock_news.png');" class="button"></span>
            <span style="font-size: 1.1em;"><?=i18n('News: %(forum)s', array('forum' => '<strong>'.$o_news.'</strong>'));?>
          </div>
        </td>
        <td style="width: 25%;">
          <div style="background-image: url('public/images/icons/apps/accessories-dictionary.png');" class="button"></span>
            <span style="font-size: 1.1em;"><?=i18n('Documentation pages: %(forum)s', array('forum' => '<strong>'.$o_doc.'</strong>'));?>
          </div>
        </td>
      </tr>
    </tbody>
  </table>

  <table style="width: 100%;">
    <thead>
      <tr>
        <th class="center"><?=i18n('Tracker');?></th>
        <th class="center"><?=i18n('Contributors');?></th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td style="vertical-align: top;width: 50%;">
          <div style="width: 450px;margin-left: auto;margin-right: auto;">
            <object data="svg/project/<?=$_dbname;?>/bugs" width="450" height="270" type="image/svg+xml" class="chart" style="margin: 0px;"></object>
          </div>
        </td>
        <td style="vertical-align: top;width: 50%;">
          <div style="width: 450px;margin-left: auto;margin-right: auto;">
            <object data="svg/project/<?=$_dbname;?>/contributors" width="450" height="270" type="image/svg+xml" class="chart" style="margin: 0px;"></object>
          </div>
        </td>
      </tr>
    </tbody>
  </table>
</div>

<noscript>
  <p>&nbsp;</p>
  <h2 id="activity"><?=i18n('Activity');?></h2>
</noscript>

<div id="htab1">
  <table style="width: 100%;margin-bottom: 20px;">
    <tr>
      <td style="width: 70%;vertical-align: top;padding-right: 30px;" class="border_right">
        <object data="svg/project/<?=$_dbname;?>/history" width="100%" height="270" type="image/svg+xml" class="chart"></object>
      </td>
      <td style="vertical-align: top;padding-left: 15px;">
        <h3 style="margin-top: 0px;margin-bottom: 15px;"><?=i18n('Activity report');?></h3>

        <div style="background-image: url('public/images/icons/categories/preferences-system.png');" class="button">
          <?=i18n('Commits per month: %(averagecommits)s', array('averagecommits' => '<strong>'.$average_commits.'</strong>'));?>
        </div>

        <div style="background-image: url('public/images/icons/stock/generic/stock_people.png');" class="button">
          <?=i18n('Contributions per month: %(averagecontribs)s', array('averagecontribs' => '<strong>'.$average_contribs.'</strong>'));?>
        </div>

        <h3 style="margin-top: 0px;margin-bottom: 15px;margin-top: 15px;"><?=i18n('Contributions allocation');?></h3>

        <img src="svg/project/<?=$_dbname;?>/pie/<?=$b_pie_total;?>/150x100/<?=$b_pie_bugs;?>/<?=$b_pie_forum;?>/<?=$b_pie_i18n;?>/<?=$b_pie_doc;?>" height="100" alt="pie" />
      </td>
    </tr>
  </table>

  <table style="width: 100%;">
    <caption><?=i18n('Activity timeline');?></caption>

    <thead>
      <tr>
        <th colspan="2">&nbsp;</th>
        <th colspan="4" class="center"><?=i18n('Contributions');?></th>
      </tr>
      <tr>
        <th><?=i18n('Year and month');?></th>
        <th style="width: 10%;"><?=i18n('Commits');?></th>
        <th style="width: 10%;"><?=i18n('Bugs');?></th>
        <th style="width: 10%;"><?=i18n('Forum');?></th>
        <th style="width: 10%;"><?=i18n('Translation');?></th>
        <th style="width: 10%;"><?=i18n('Documentation');?></th>
      </tr>
    </thead>

    <? foreach ($dates as $key => $value): ?>
      <tbody>
        <tr class="background_normal">
          <td class="border_bottom_dotted">
            <ul>
              <li>
                <a href="project/<?=$_dbname;?>/statistics#activity" onclick="javascript:hideorshow('<?=$key;?>');" style="display: block;"><strong><?=$key;?></strong></a>
              </li>
            </ul>
          </td>
          <td class="border_bottom_dotted center"><strong><?=i18nNumber(((array_key_exists($key, $commits_year)) ? $commits_year[$key] : 0), $_lang);?></strong></td>
          <td class="border_bottom_dotted center"><strong><?=i18nNumber(((array_key_exists($key, $bugs_year)) ? $bugs_year[$key] : 0), $_lang);?></strong></td>
          <td class="border_bottom_dotted center"><strong><?=i18nNumber(((array_key_exists($key, $forum_year)) ? $forum_year[$key] : 0), $_lang);?></strong></td>
          <td class="border_bottom_dotted center"><strong><?=i18nNumber(((array_key_exists($key, $i18n_year)) ? $i18n_year[$key] : 0), $_lang);?></strong></td>
          <td class="border_bottom_dotted center"><strong><?=i18nNumber(((array_key_exists($key, $doc_year)) ? $doc_year[$key] : 0), $_lang);?></strong></td>
        </tr>
      </tbody>

      <tbody id="year<?=$key;?>" style="width: 100%;">
        <? $i = 0; ?>
        <? foreach ($value as $key => $val): ?>
        <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr>
            <td class="<?=$cl;?>" style="padding: 5px 5px 5px 10px;"><?=$months[$key];?></td>
            <td class="<?=$cl;?> center" style="width: 10%;"><?=i18nNumber($val[0], $_lang);?></td>
            <td class="<?=$cl;?> center" style="width: 10%;"><?=i18nNumber($val[1], $_lang);?></td>
            <td class="<?=$cl;?> center" style="width: 10%;"><?=i18nNumber($val[2], $_lang);?></td>
            <td class="<?=$cl;?> center" style="width: 10%;"><?=i18nNumber($val[3], $_lang);?></td>
            <td class="<?=$cl;?> center" style="width: 10%;"><?=i18nNumber($val[4], $_lang);?></td>
          </tr>
        <? $i ++; ?>
        <? endforeach; ?>
      </tbody>
    <? endforeach; ?>

  </table>
</div>

<noscript>
  <p>&nbsp;</p>
  <h2 id="sourcecode"><?=i18n('Source code');?></h2>
</noscript>

<div id="htab2">
  <? if ($cstats_exists): ?>
    <table style="width: 100%;margin: 20px;">
      <tr>
        <td style="width: 333px;vertical-align: top;padding-right: 30px;" class="border_right">
          <img src="svg/project/<?=$_dbname;?>/codestats" height="150" alt="pie" />
        </td>
        <td style="vertical-align: top;padding-left: 15px;">
          <h3 style="margin-top: 0px;margin-bottom: 15px;"><?=i18n('Code analysis');?></h3>

          <div style="background-image: url('public/images/icons/emblems/emblem-important.png');" class="button">
            <?=i18n('Mostly written in %(lang)s', array('lang' => '<a href="projects/browse/language/'.$first_lang_name.'">'.$langs[$first_lang_name].'</a>'));?>
          </div>

          <div style="background-image: url('public/images/icons/apps/logviewer.png');" class="button">
            <?=i18n('Overall comment ratio: %(ratio)s%', array('ratio' => '<strong>'.$cstats['total']['comment_ratio'].'</strong>'));?>
          </div>

          <div style="background-image: url('public/images/icons/places/file.png');" class="button">
            <?=i18n('Total source code files: %(files)s', array('files' => '<strong>'.i18nNumber($cstats['total']['files'], $_lang).'</strong>'));?>
          </div>

          <div style="background-image: url('public/images/icons/stock/text/stock_insert_index_marker.png');" class="button">
            <?=i18n('Total lines: %(lines)s', array('lines' => '<strong>'.i18nNumber($cstats['total']['lines'], $_lang).'</strong>'));?>
          </div>
        </td>
      </tr>
    </table>

    <table style="width: 100%;">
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
        <? $i == 0; ?>
        <? foreach ($cstats['languages'] as $lang): ?>
        <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr>
            <td class="<?=$cl;?>">
              <ul>
                <li>
                  <strong class="text_important"><a href="projects/browse/language/<?=$lang['name'];?>"><?=$langs[$lang['name']];?></a></strong>
                </li>
              </ul>
            </td>
            <td class="<?=$cl;?> center"><?=i18nNumber($lang['files'], $_lang);?></td>
            <td class="<?=$cl;?> center current-td"><?=i18nNumber($lang['lines_code'], $_lang);?></td>
            <td class="<?=$cl;?> center"><?=i18nNumber($lang['lines_comment'], $_lang);?></td>
            <td class="<?=$cl;?> center"><?=round(($lang['lines_comment'] / ($lang['lines_comment'] + $lang['lines_code']) * 100), 2);?>%</td>
            <td class="<?=$cl;?> center"><?=i18nNumber(($lang['lines_comment'] + $lang['lines_code']), $_lang);?></td>
          </tr>
        <? $i ++; ?>
        <? endforeach; ?>
      </tbody>
    </table>
  <? else: ?>
    <p><?=i18n('The source code of this project has not been analyzed yet.');?></p>
  <? endif; ?>
</div>

<script type="text/javascript">
  var pages = new Array('overview', 'activity', 'sourcecode');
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