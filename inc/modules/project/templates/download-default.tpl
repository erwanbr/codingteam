<h1><?=i18n('Download');?></h1>

<div class="feed" style="background-image: url('public/images/feed.png');">
  <?=$feed;?></div>

<? if ($has_version): ?>

  <? if ($last_stable): ?>
    <h2><?=$last_stable_header;?></h2>
    <table style="margin-bottom: 20px;width: 100%;">
      <thead>
        <tr>
          <th><?=i18n('Name');?></th>
          <th style="width: 10%;"><?=i18n('Size');?></th>
          <th style="width: 10%;"><?=i18n('Downloads');?></th>
        </tr>
      </thead>
      <tbody>
        <? for($i=0; $i<sizeof($last_stable_downloads); $i++): ?>
        <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr>
            <td class="<?=$cl;?>">
              <a href="<?=$last_stable_downloads[$i]['url'];?>"><strong><?=$last_stable_downloads[$i]['title'];?></strong></a>
              <br />
              <em><?=$last_stable_downloads[$i]['text'];?></em>
            </td>
            <td class="center <?=$cl?>">
              <?=$last_stable_downloads[$i]['size']; ?>
            </td>
            <td class="center <?=$cl;?>">
              <?=$last_stable_downloads[$i]['number'];?>
            </td>
          </tr>
        <? endfor; ?>
      </tbody>
    </table>
  <? endif; ?>

<? else: ?>
  <em><?=i18n('This project has no version. You could not download it!');?></em>
<? endif; ?>

<? if ($all_versions): ?>
  <h2><?=i18n('All downloadable versions');?></h2>
  <table style="padding-left: 10px;padding-top: 5px;margin-bottom: 30px;width: 100%;">
    <? foreach ($all_versions_array as $version): ?>
      <tr>
        <td style="width: 2%;background: #<?=$version['bg'];?>;" class="border_bottom_dotted" title="<?=$version['status'];?>">&nbsp;</td>
        <td style="width: 78%;" class="border_bottom_dotted"><a href="project/<?=$_dbname;?>/download/<?=$version['version'];?>"><strong><?=$version['version'];?></strong></a></td>
        <td style="width: 20%;" class="border_bottom_dotted"><?=$version['infos'];?></td>
      </tr>
    <? endforeach; ?>
  </table>
<? endif; ?>