<h1><?=i18n('Download');?></h1>

<div class="feed" style="background-image: url('public/images/feed.png');">
  <?=$feed;?></div>

<? if ($has_version): ?>
  <table style="width: 100%;">
    <caption><?=i18n('Available files');?></caption>
    <thead>
      <tr>
        <th colspan="3" style="width: 30%;">Filename</th>
        <th style="width: 17%;"><?=i18n('Hash (md5)');?></th>
        <th style="width: 5%;"><?=i18n('Size');?></th>
        <th style="width: 10%;"><?=i18n('Downloads');?></th>
        <th style="width: 12%;"><?=i18n('Date added');?></th>
      </tr>
    </thead>
    <? foreach ($all_versions_array as $version => $downloads): ?>
      <tbody>
        <tr class="background_normal">
          <td class="border_bottom_dotted" style="width: 11%;" colspan="2">
            <ul>
              <li>
                <a href="project/<?=$_dbname;?>/download#null" onclick="javascript:hideorshow('<?=$version;?>');" style="display: block;width: 100%;" class="pheader"><strong><?=$version;?></strong></a>
              </li>
            </ul>
          </td>
          <td class="border_bottom_dotted center" style="background-color: #<?=$downloads[0]['color'];?>;width: 10%;">
            <?=$downloads[0]['state'];?>
          </td>
          <td class="border_bottom_dotted">&nbsp;</td>
          <td class="border_bottom_dotted">&nbsp;</td>
          <td class="border_bottom_dotted center"><strong><?=i18nNumber($downloads[2]['number'], $lang);?></strong></td>
          <td class="border_bottom_dotted">&nbsp;</td>
        </tr>
      </tbody>
      <tbody id="down<?=$version;?>">
        <? $i = 0; ?>
        <? foreach ($downloads[1] as $v): ?>
          <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr>
            <td class="<?=$cl;?>" style="padding: 5px 5px 5px 5px;">
              <a href="<?=$v['url'];?>"><strong><?=$v['title'];?></strong></a>
            </td>
            <td class="<?=$cl;?>" colspan="2">
              <span class="text_normal">
                <?=$v['text'];?>
              </span>
            </td>
            <td class="<?=$cl;?> center"><span style="font-size: x-small;"><?=$v['hash'];?></span></td>
            <td class="<?=$cl;?> center"><?=$v['size'];?></td>
            <td class="<?=$cl;?> center"><?=$v['number'];?></td>
            <td class="<?=$cl;?> center"><?=$v['date'];?></td>
          </tr>
          <? $i ++; ?>
        <? endforeach; ?>
      </tbody>
    <? endforeach; ?>
  </table>

<? else: ?>
  <em><?=i18n('This project has no version. You could not download it!');?></em>
<? endif; ?>

<script type="text/javascript">
function onload()
{
    var load_versions = new Array(<?=$versions_list;?>);
    load_versions.shift();

    for (var i=0; i<load_versions.length; i++)
    {
        var version = load_versions[i];
        document.getElementById('down' + version).style.display='none';
    }
}
window.onload = onload();

function hideorshow(version)
{
    formconf = document.getElementById('down' + version);

    if (formconf.style.display == 'none')
        formconf.style.display = 'table-row-group';
    else
        formconf.style.display = 'none';
}
</script>