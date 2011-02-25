<h1><?=i18n('Statistics');?></h1>

<h2 class="tablinks">
  <a href="project/<?=$_dbname;?>/statistics#null" onclick="javascript:hideorshow(0);" id="htablink0" class="current"><?=i18n('Overview');?></a>
  <a href="project/<?=$_dbname;?>/statistics#null" onclick="javascript:hideorshow(1);" id="htablink1"><?=i18n('Activity');?></a>
  <a href="project/<?=$_dbname;?>/statistics#null" onclick="javascript:hideorshow(2);" id="htablink2"><?=i18n('Source code');?></a>
</h2>

<div id="htab0">
  <h3><?=i18n('Tracker');?></h3>
  <object data="svg/project/<?=$_dbname;?>/bugs" width="450" height="270" type="image/svg+xml" class="chart"></object>
  <p><?=i18n('This chart show reported bugs and open bugs for each version registered by the project.');?></p>
  <ul>
    <li><a href="svg/project/<?=$_dbname;?>/bugs"><strong><?=i18n('View and download the SVG');?></strong></a></li>
    <li><a href="project/<?=$_dbname;?>/roadmap"><?=i18n('Go to the Roadmap');?></a></li>
  </ul>

  <p style="clear: left;height: 20px;">&nbsp;</p>

  <h3><?=i18n('Contributors');?></h3>
  <object data="svg/project/<?=$_dbname;?>/contributors" width="450" height="270" type="image/svg+xml" class="chart"></object>
  <p><?=i18n('A list of contributors with the number of commits they did.');?></p>
  <ul>
    <li><a href="svg/project/<?=$_dbname;?>/contributors"><strong><?=i18n('View and download the SVG');?></strong></a></li>
    <li><a href="project/<?=$_dbname;?>/browse"><?=i18n('Go to code browsing');?></a></li>
  </ul>

  <p style="clear: left;height: 20px;">&nbsp;</p>

  <h3><?=i18n('History');?></h3>
  <object data="svg/project/<?=$_dbname;?>/commits" width="450" height="270" type="image/svg+xml" class="chart"></object>
  <p><?=i18n('The list of months, with the evolution of commits number.');?></p>
  <ul>
    <li><a href="svg/project/<?=$_dbname;?>/history"><strong><?=i18n('View and download the SVG');?></strong></a></li>
    <li><a href="project/<?=$_dbname;?>/browse"><?=i18n('Go to code browsing');?></a></li>
  </ul>

  <p style="clear: left;height: 20px;">&nbsp;</p>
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

cloc stats



</div>