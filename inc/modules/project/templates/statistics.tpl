<h1><?=i18n('Statistics');?></h1>

<h2 class="tablinks">
  <a href="project/<?=$_dbname;?>/statistics#null" onclick="javascript:hideorshow(0);" id="htablink0" class="current"><?=i18n('Overview');?></a>
  <a href="project/<?=$_dbname;?>/statistics#null" onclick="javascript:hideorshow(1);" id="htablink1"><?=i18n('Activity');?></a>
  <a href="project/<?=$_dbname;?>/statistics#null" onclick="javascript:hideorshow(2);" id="htablink2"><?=i18n('Source code');?></a>
</h2>

<div id="htab0">
  <div style="width: 99%;">
    <object data="svg/project/<?=$_dbname;?>/commits" width="100%" height="270" type="image/svg+xml" class="chart"></object>
  </div>

  <p style="clear: left;height: 0px;">&nbsp;</p>

  <table style="width: 100%;">
    <tr>
      <td style="vertical-align: top;width: 50%;">
        <h3><?=i18n('Tracker');?></h3>
        <object data="svg/project/<?=$_dbname;?>/bugs" width="450" height="270" type="image/svg+xml" class="chart"></object>
      </td>
      <td style="vertical-align: top;width: 50%;">
        <div style="margin-left: auto;width: 460px;">
          <h3><?=i18n('Contributors');?></h3>
          <object data="svg/project/<?=$_dbname;?>/contributors" width="450" height="270" type="image/svg+xml" class="chart"></object>
        </div>
      </td>
    </tr>
  </table>
</div>

<div id="htab1">
  <div style="width: 99%;">
    <object data="svg/project/<?=$_dbname;?>/history" width="100%" height="270" type="image/svg+xml" class="chart"></object>
  </div>

  <p style="clear: left;height: 20px;">&nbsp;</p>

  <table style="width: 100%;">
    <caption><?=i18n('Activity timeline');?></caption>

    <thead>
      <tr>
        <th colspan="2">&nbsp;</th>
        <th colspan="2" class="center"><?=i18n('Contributions');?></th>
      </tr>
      <tr>
        <th><?=i18n('Year and month');?></th>
        <th style="width: 15%;"><?=i18n('Commits');?></th>
        <th style="width: 15%;"><?=i18n('Bugs');?></th>
        <th style="width: 15%;"><?=i18n('Forums');?></th>
      </tr>

    </thead>
    <tbody>

      <? foreach ($dates as $key => $value): ?>
        <tr class="background_normal">
          <td class="border_bottom_dotted">
            <ul>
              <li>
                <strong class="text_important"><?=$key;?></strong>
              </li>
            </ul>
          </td>
          <td class="border_bottom_dotted center"><strong><?=((array_key_exists($key, $commits_year)) ? $commits_year[$key] : 0);?></strong></td>
          <td class="border_bottom_dotted center"><strong><?=((array_key_exists($key, $bugs_year)) ? $bugs_year[$key] : 0);?></strong></td>
          <td class="border_bottom_dotted center"><strong><?=((array_key_exists($key, $forum_year)) ? $forum_year[$key] : 0);?></strong></td>
        </tr>

        <? $i == 0; ?>
        <? foreach ($value as $key => $val): ?>
        <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr>
            <td class="<?=$cl;?>" style="padding: 5px 5px 5px 10px;"><?=$months[$key];?></td>
            <td class="<?=$cl;?> center"><?=$val[0];?></td>
            <td class="<?=$cl;?> center"><?=$val[1];?></td>
            <td class="<?=$cl;?> center"><?=$val[2];?></td>
          </tr>
        <? $i ++; ?>
        <? endforeach; ?>

      <? endforeach; ?>

    </tbody>
  </table>
</div>

<div id="htab2">
  <table style="width: 100%;margin: 20px;">
    <tr>
      <td style="width: 333px;vertical-align: top;padding-right: 30px;" class="border_right">
        <img src="svg/project/<?=$_dbname;?>/codestats" width="333" height="150" />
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
          <?=i18n('Total source code files: %(files)s', array('files' => '<strong>'.$cstats['total']['files'].'</strong>'));?>
        </div>

        <div style="background-image: url('public/images/icons/stock/text/stock_insert_index_marker.png');" class="button">
          <?=i18n('Total lines: %(lines)s', array('lines' => '<strong>'.$cstats['total']['lines'].'</strong>'));?>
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
          <td class="<?=$cl;?> center"><?=$lang['files'];?></td>
          <td class="<?=$cl;?> center current-td"><?=$lang['lines_code'];?></td>
          <td class="<?=$cl;?> center"><?=$lang['lines_comment'];?></td>
          <td class="<?=$cl;?> center"><?=round(($lang['lines_comment'] / ($lang['lines_comment'] + $lang['lines_code']) * 100), 2);?>%</td>
          <td class="<?=$cl;?> center"><?=($lang['lines_comment'] + $lang['lines_code']);?></td>
        </tr>
      <? $i ++; ?>
      <? endforeach; ?>
    </tbody>
  </table>
</div>