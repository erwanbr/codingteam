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

  <table style="width: 100%;">
    <caption><?=i18n('Current status');?></caption>

    <tbody>
      <tr>
        <td style="width: 16%;padding-top: 5px;" class="background_table_second">
          <div style="background-image: url('public/images/icons/project-commits.png');" class="button">
            <?=i18n('Commits: %(nb)s', array('nb' => '<strong>'.$commits_number.'</strong>'));?>
          </div>
        </td>
        <td style="width: 16%;" class="background_table_second">
          <div style="background-image: url('public/images/icons/project-bug.png');" class="button">
            <?=i18n('Bugs: %(bugs)s', array('bugs' => '<strong>'.$o_bugs.'</strong>'));?>
          </div>        
        </td>
        <td style="width: 16%;" class="background_table_second">
          <div style="background-image: url('public/images/icons/project-forum.png');" class="button">
            <?=i18n('Topics: %(forum)s', array('forum' => '<strong>'.$o_forum.'</strong>'));?>
          </div>
        </td>
        <td style="width: 16%;" class="background_table_second">
          <div style="background-image: url('public/images/icons/project-news.png');" class="button">
            <?=i18n('News: %(forum)s', array('forum' => '<strong>'.$o_news.'</strong>'));?>
          </div>
        </td>
        <td style="width: 12%;" class="background_table_second">
          <div style="background-image: url('public/images/icons/project-documentation.png');" class="button">
            <?=i18n('Pages: %(forum)s', array('forum' => '<strong>'.$o_doc.'</strong>'));?>
          </div>
        </td>
        <td style="width: 20%;" class="background_table_second">
          <div style="background-image: url('public/images/icons/project-download.png');" class="button">
            <?=i18n('Downloads: %(nb)s', array('nb' => '<strong>'.$overalldownload.'</strong>'));?>
          </div>
        </td>
      </tr>
    </tbody>
  </table>

  <table style="width: 100%;margin-bottom: 20px;">
    <tr>
      <td style="width: 70%;vertical-align: top;padding-right: 30px;" class="border_right">
        <div class="chart"><object data="svg/project/<?=$_dbname;?>/history" width="100%" height="100%" type="image/svg+xml"></object></div>
      </td>
      <td style="vertical-align: top;padding-left: 15px;">
        <h3 style="margin-top: 0px;margin-bottom: 15px;"><?=i18n('Activity report');?></h3>

        <div style="background-image: url('public/images/icons/project-commit.png');" class="button">
          <?=i18n('Commits per month: %(averagecommits)s', array('averagecommits' => '<strong>'.$average_commits.'</strong>'));?>
        </div>

        <div style="background-image: url('public/images/icons/activity.png');" class="button">
          <?=i18n('Contributions per month: %(averagecontribs)s', array('averagecontribs' => '<strong>'.$average_contribs.'</strong>'));?>
        </div>

        <h3 style="margin-top: 0px;margin-bottom: 15px;margin-top: 15px;"><?=i18n('Contributions');?></h3>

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

    <?php foreach ($dates as $key => $value): ?>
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
        <?php $i = 0; ?>
        <?php foreach ($value as $key => $val): ?>
        <?php (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr>
            <td class="<?=$cl;?>" style="padding: 5px 5px 5px 10px;"><?=$months[$key];?></td>
            <td class="<?=$cl;?> center" style="width: 10%;"><?=i18nNumber($val[0], $_lang);?></td>
            <td class="<?=$cl;?> center" style="width: 10%;"><?=i18nNumber($val[1], $_lang);?></td>
            <td class="<?=$cl;?> center" style="width: 10%;"><?=i18nNumber($val[2], $_lang);?></td>
            <td class="<?=$cl;?> center" style="width: 10%;"><?=i18nNumber($val[3], $_lang);?></td>
            <td class="<?=$cl;?> center" style="width: 10%;"><?=i18nNumber($val[4], $_lang);?></td>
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
    <table style="width: 100%;margin: 20px;">
      <tr>
        <td style="width: 333px;vertical-align: top;padding-right: 30px;" class="border_right">
          <img src="svg/project/<?=$_dbname;?>/codestats" height="150" alt="pie" />
        </td>
        <td style="vertical-align: top;padding-left: 15px;">
          <h3 style="margin-top: 0px;margin-bottom: 15px;"><?=i18n('Code analysis');?></h3>

          <div style="background-image: url('public/images/icons/glasses.png');" class="button">
            <?=i18n('Mostly written in %(lang)s', array('lang' => '<a href="projects/browse/language/'.$first_lang_name.'"><strong>'.$langs[$first_lang_name].'</strong></a>'));?>
          </div>

          <div style="background-image: url('public/images/icons/project-bug-open.png');" class="button">
            <?=i18n('Overall comment ratio: %(ratio)s%', array('ratio' => '<strong>'.$cstats['total']['comment_ratio'].'</strong>'));?>
          </div>

          <div style="background-image: url('public/images/icons/project-bug-all.png');" class="button">
            <?=i18n('Total source code files: %(files)s', array('files' => '<strong>'.i18nNumber($cstats['total']['files'], $_lang).'</strong>'));?>
          </div>

          <div style="background-image: url('public/images/icons/paste-new.png');" class="button">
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
        <?php $i == 0; ?>
        <?php foreach ($cstats['languages'] as $lang): ?>
        <?php (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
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