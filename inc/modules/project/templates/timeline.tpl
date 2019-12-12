<h1><?=i18n('Timeline');?></h1>

<div class="filterbox">
  <span onclick="javascript:hideorshow();" class="title">
    <?=i18n('Configure this timeline');?>
  </span>
  <form action="<?=getURLbyTags($this->page);?>/" method="get">
  <div id="formconf">
    <table style="width: 100%;">
      <tr>
        <td style="width: 50%;vertical-align: top;">
      <strong><?=i18n('View activity from:');?></strong>&nbsp;
      <input type="text" name="date" value="<?=$tdate;?>" size="8" />
        </td>
        <td style="width: 50%;vertical-align: top;">
      <strong><?=i18n('Days back:');?></strong>&nbsp;
      <input type="text" name="days" value="<?=$tdays;?>" size="2" />
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top;">
          <label><input type="checkbox" name="forum" value="1" <?=(($tfeeds['forum']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Forum');?></label><br />
          <label><input type="checkbox" name="forum-answers" value="1" <?=(($tfeeds['forum-answers']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Forum answers');?></label><br />
          <label><input type="checkbox" name="download" value="1" <?=(($tfeeds['download']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Download');?></label><br />
          <label><input type="checkbox" name="news" value="1" <?=(($tfeeds['news']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('News');?></label>
        </td>
        <td>
          <label><input type="checkbox" name="bugs" value="1" <?=(($tfeeds['bugs']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Bugs');?></label><br />
          <label><input type="checkbox" name="bugs-updates" value="1" <?=(($tfeeds['bugs-updates']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Bugs updates');?></label><br />
          <label><input type="checkbox" name="doc" value="1" <?=(($tfeeds['doc']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Documentation');?></label><br />
          <label><input type="checkbox" name="code" value="1" <?=(($tfeeds['code']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Code');?></label><br />
          <label><input type="checkbox" name="i18n" value="1" <?=(($tfeeds['i18n']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Internationalization');?></label>
        </td>
      </tr>
    </table>
    <p>
      <input type="submit" value="<?=i18n('Update');?>" class="submit" />
    </p>
  </div>
  </form>
</div>

<div class="feed" style="float: right;margin: 10px 10px 0px 0px;"><?=$feed;?></div>

<p class="spacer" style="clear: right;">&nbsp;</p>

<?php foreach ($timeline as $output): ?>
  <h2><?=$output[0];?></h2>
  <ul class="timeline">
    <?php foreach ($output[1] as $item): ?>
      <li class="t-<?=$item['_type'];?>">
        <em><?=$item['time'];?></em>
        <span class="title"><?=i18n('%(title)s by %(nick)s in %(type)s', array('title' => '<strong>'.$item['title'].'</strong>', 'nick' => $item['nick'], 'type' => $item['type']));?></span>
        <span class="content"><?=$item['text'];?></span>
        <br /><span class="text_minus"><?=$item['idate'];?></span><?=$item['author'];?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endforeach; ?>