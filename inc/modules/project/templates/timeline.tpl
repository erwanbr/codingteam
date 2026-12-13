<?php $tl_icons = array('download' => 'fa-download', 'bugs' => 'fa-bug',
                         'news' => 'fa-newspaper', 'doc' => 'fa-book',
                         'browse' => 'fa-code', 'forum' => 'fa-comments',
                         'i18n' => 'fa-globe-africa'); ?>
<?php $tl_nb = 0; foreach ($timeline as $output) $tl_nb += count($output[1]); ?>
<div class="tl-header">
  <div>
    <h1><?=i18n('Timeline');?></h1>
    <p class="tl-lead"><?=(($tl_nb == 1) ? i18n('1 event') : i18n('%(nb)d events', array('nb' => $tl_nb)));?> · <?=(($ttoday) ? i18n('last %(nb)d days', array('nb' => $tdays)) : i18n('%(nb)d days until %(date)s', array('nb' => $tdays, 'date' => $tdate_label)));?></p>
  </div>
</div>


<div class="tl-layout">
<div class="tl-main">
<?php if (!$timeline): ?>
  <section class="tk-card tl-empty">
    <i class="far fa-calendar"></i>
    <p><?=i18n('Nothing happened over this period.');?></p>
    <?php if (!$tdefault): ?><a href="project/<?=$tdbname;?>/timeline" class="tk-btn tk-btn-small"><?=i18n('Reset');?></a><?php endif; ?>
  </section>
<?php endif; ?>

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
</div>

<aside class="tl-aside">
<section class="tk-card tl-filter">
  <h2><i class="fas fa-filter"></i><?=i18n('Filter the timeline');?><?php if (!$tdefault): ?><a href="project/<?=$tdbname;?>/timeline" class="db-reset"><?=i18n('Reset');?></a><?php endif; ?></h2>
  <form action="project/<?=$tdbname;?>/timeline/" method="get" data-db-filter="1">
    <div class="tl-filter-row">
      <div class="tl-period" role="radiogroup" aria-label="<?=i18n('Period');?>">
        <?php $tl_periods = array(7 => i18n('7 days'), 30 => i18n('30 days'), 90 => i18n('3 months'), 365 => i18n('1 year'));
              if (!isset($tl_periods[(int)$tdays])) $tl_periods[(int)$tdays] = i18n('%(nb)d days', array('nb' => $tdays));
              ksort($tl_periods); ?>
        <?php foreach ($tl_periods as $nb => $label): ?>
          <label><input type="radio" name="days" value="<?=$nb;?>"<?=(($nb == $tdays) ? ' checked="checked"' : '');?> /><span><?=$label;?></span></label>
        <?php endforeach; ?>
      </div>
      <label class="tl-until">
        <span><?=i18n('Until');?></span>
        <input type="date" name="date" value="<?=$tdate;?>" max="<?=date('Y-m-d');?>" />
      </label>
    </div>
    <div class="db-kinds">
      <?php foreach ($filters as $f): ?>
        <label class="db-kind db-kind-<?=$f['kind'];?>">
          <input type="checkbox" name="<?=$f['key'];?>" value="1"<?=(($f['checked']) ? ' checked="checked"' : '');?> />
          <i class="<?=$f['icon'];?> fa-fw"></i><span><?=$f['label'];?></span>
        </label>
      <?php endforeach; ?>
    </div>
    <p class="db-filter-actions">
      <button type="submit" class="tk-btn tk-btn-small tk-btn-primary"><i class="fas fa-check"></i><?=i18n('Update');?></button>
    </p>
  </form>
</section>

<?php if ($tl_nb > 0): ?>
<?php $tl_kinds = array('bugs' => i18n('Bugs'), 'browse' => i18n('Code'), 'download' => i18n('Download'), 'news' => i18n('News'),
                        'doc' => i18n('Documentation'), 'forum' => i18n('Forum'), 'i18n' => i18n('Internationalization'));
      $tl_count = array();
      foreach ($timeline as $output) foreach ($output[1] as $item) $tl_count[$item['_type']] = ($tl_count[$item['_type']] ?? 0) + 1;
      arsort($tl_count); $tl_max = max($tl_count); ?>
<section class="tk-card tl-summary">
  <h2><i class="fas fa-chart-bar"></i><?=i18n('Over this period');?></h2>
  <ul>
    <?php foreach ($tl_count as $kind => $nb): ?>
      <li class="t-<?=$kind;?>">
        <span class="tl-summary-name"><i class="fas <?=$tl_icons[$kind] ?? 'fa-circle';?> fa-fw"></i><?=$tl_kinds[$kind] ?? $kind;?></span>
        <span class="tl-summary-bar"><span style="width: <?=round($nb / $tl_max * 100);?>%"></span></span>
        <strong><?=$nb;?></strong>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>

<section class="tk-card tl-follow">
  <div class="db-feeds tl-feeds">
    <span><i class="fas fa-rss"></i><?=i18n('Follow this timeline');?></span>
    <a href="<?=$feed_rss;?>" class="tk-btn tk-btn-small"><?=i18n('RSS');?></a>
    <a href="<?=$feed_atom;?>" class="tk-btn tk-btn-small"><?=i18n('Atom');?></a>
  </div>
</section>
</aside>
</div>
