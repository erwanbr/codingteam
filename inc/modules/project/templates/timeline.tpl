<?php $tl_icons = array('download' => 'fa-download', 'bugs' => 'fa-bug',
                         'news' => 'fa-newspaper', 'doc' => 'fa-book',
                         'browse' => 'fa-code', 'forum' => 'fa-comments',
                         'i18n' => 'fa-globe-africa'); ?>
<div class="tl-header">
  <h1><?=i18n('Timeline');?></h1>
  <div class="feed"><?=$feed;?></div>
</div>

<details class="tl-filters">
  <summary><i class="fas fa-sliders-h fa-fw"></i><?=i18n('Configure this timeline');?><i class="fas fa-chevron-down tl-filters-more"></i></summary>
  <form action="<?=getURLbyTags($this->page);?>/" method="get">
    <div class="tl-filters-dates">
      <label><span><?=i18n('View activity from:');?></span>
        <input type="text" name="date" value="<?=$tdate;?>" size="10" /></label>
      <label><span><?=i18n('Days back:');?></span>
        <input type="text" name="days" value="<?=$tdays;?>" size="3" /></label>
    </div>
    <div class="tl-chips">
      <?php foreach (array('forum' => 'Forum', 'forum-answers' => 'Forum answers',
                           'download' => 'Download', 'news' => 'News',
                           'bugs' => 'Bugs', 'bugs-updates' => 'Bugs updates',
                           'doc' => 'Documentation', 'code' => 'Code',
                           'i18n' => 'Internationalization') as $tkey => $tname): ?>
        <label class="tl-chip"><input type="checkbox" name="<?=$tkey;?>" value="1" <?=(($tfeeds[$tkey]) ? 'checked="checked"' : '');?> /><?=i18n($tname);?></label>
      <?php endforeach; ?>
    </div>
    <p><input type="submit" value="<?=i18n('Update');?>" class="submit" /></p>
  </form>
</details>

<?php foreach ($timeline as $output): ?>
  <section class="tl-day">
    <h2><span><?=$output[0];?></span><small><?=((count($output[1]) == 1) ? i18n('1 event') : i18n('%(nb)d events', array('nb' => count($output[1]))));?></small></h2>
    <ul class="timeline">
      <?php foreach ($output[1] as $item): ?>
        <li class="t-<?=$item['_type'];?>">
          <span class="tl-dot" aria-hidden="true"><i class="fas <?=$tl_icons[$item['_type']] ?? 'fa-circle';?> fa-fw"></i></span>
          <div class="tl-card">
            <div class="tl-head">
              <span class="title"><?=i18n('%(title)s by %(nick)s in %(type)s', array('title' => '<strong>'.$item['title'].'</strong>', 'nick' => $item['nick'], 'type' => $item['type']));?></span>
              <time class="tl-time" title="<?=$item['idate'];?>"><?=mb_substr($item['time'], 0, 5);?></time>
            </div>
            <?php if (trim($item['text']) !== ''): ?><p class="content"><?=$item['text'];?></p><?php endif; ?>
            <div class="tl-foot"><?=$item['author'];?><?=$item['ai'] ?? '';?><span class="text_minus"><?=$item['idate'];?></span></div>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php endforeach; ?>
