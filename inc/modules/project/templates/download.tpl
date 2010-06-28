<h1><?=i18n('Download');?></h1>

<? if ($_view == 'default'): ?>
  <div class="feed" style="background-image: url('public/images/feed.png');">
    <?=$feed;?></div>
<? else: ?>
  <h2>
    <span style="font-size: 0.60em;float: right;line-height: 3.5em;">
      <a href="project/<?=$_dbname;?>/download" style=""><?=i18n('← Return to the downloads page.');?></a>
    </span>
    <?=$version;?>
  </h2>
<? endif; ?>

<? if ($has_version): ?>
  <table style="width: 100%;">
    <caption><?=i18n('Available files');?></caption>
    <thead>
      <tr>
        <th colspan="2">Filename</th>
        <th style="width: 14%;"><?=i18n('Size');?></th>
        <th style="width: 14%;"><?=i18n('Downloads');?></th>
        <th style="width: 17%;"><?=i18n('Date added');?></th>
      </tr>
    </thead>
    <tbody>
    <? foreach ($all_versions_array as $version => $downloads): ?>
      <tr class="background_normal">
        <td class="border_bottom_dotted">
          <ul>
            <li>
              <strong class="text_important"><?=$version;?></strong>
              <? if ($_view == 'default'): ?>
                <a href="project/<?=$_dbname;?>/download/<?=$version;?>" style="float: right;">➤</a>
              <? endif; ?>
            </li>
          </ul>
        </td>
        <td class="border_bottom_dotted center" style="background-color: #<?=$downloads[0]['color'];?>;width: 10%;">
          <?=$downloads[0]['state'];?>
        </td>
        <td class="border_bottom_dotted">&nbsp;</td>
        <td class="border_bottom_dotted center"><strong><?=$downloads[2]['number'];?></strong></td>
        <td class="border_bottom_dotted">&nbsp;</td>
      </tr>
      <? $i = 0; ?>
      <? foreach ($downloads[1] as $v): ?>
        <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first');$cl=''; ?>
        <tr>
          <td class="<?=$cl;?>" colspan="2" style="padding: 5px 5px 5px 5px;">
            <a href="<?=$v['url'];?>"><strong><?=$v['title'];?></strong></a>
          </td>
          <td class="<?=$cl;?> center" style="width: 10%;"><?=$v['size'];?></td>
          <td class="<?=$cl;?> center" style="width: 10%;"><?=$v['number'];?></td>
          <td class="<?=$cl;?> center" style="width: 10%;"><?=$v['date'];?></td>
        </tr>
        <? $i ++; ?>
      <? endforeach; ?>
      <tr>
        <td colspan="4">&nbsp;</td>
      </tr>
    <? endforeach; ?>
    </tbody>
  </table>

<? else: ?>
  <em><?=i18n('This project has no version. You could not download it!');?></em>
<? endif; ?>