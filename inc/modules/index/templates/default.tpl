<?php if ($static): ?>
  <h1><?=$static['title'];?></h1>
  <div class="usertextcontent"><?=$static['content'];?></div>
<?php endif; ?>

<p class="spacer" style="height: 5px;">&nbsp;</p>

<div class="prettylist_box">
<h2><?=$subtitle;?></h2>

<ul class="prettylist_order">
  <li><a href="index/default<?=$link;?>" class="<?php if ($orderby == 'popularity'): ?>current<?php endif; ?>"><?=i18n('Trending');?></a></li>
  <li><a href="index/default<?=$link;?>downloads:desc" class="<?php if ($orderby == 'downloads'): ?>current<?php endif; ?>"><?=i18n('Most downloaded');?></a></li>
  <li><a href="index/default<?=$link;?>date:desc" class="<?php if ($orderby == 'date'): ?>current<?php endif; ?>"><?=i18n('Most recent');?></a></li>
  <li><a href="index/default<?=$link;?>name:asc" class="<?php if ($orderby == 'name'): ?>current<?php endif; ?>"><?=i18n('Project name');?></a></li>
</ul>

<ul class="prettylist_content">
<?php if ($nb_prj > 0): ?>
<?php foreach ($projects as $project): ?>
  <li class="prettylist_browsing">
    <span class="date"><i class="fas fa-clock fa-fw"></i><?=$project['date'];?></span>
    <span class="download"><i class="fas fa-download fa-fw"></i><?=$project['downloads'];?></span>

    <img src="<?=$project['logourl'];?>" alt="<?=$project['dbname'];?>" style="width: 42px;height: 42px;" />
    <h3><a href="project/<?=$project['dbname'];?>"><?=$project['name'];?></a></h3>
    <span class="desc"><?=$project['text'];?>&nbsp;</span>

    <span class="text_minus category">
      <?=$project['category'];?></span>
  </li>
<?php endforeach; ?>
<?php else: ?>
<li><em><?=$noproject;?></em></li>
<?php endif; ?>
</ul>
</div>

<p class="spacer">&nbsp;</p>

<div class="pagination_box">
  <div class="pagination_list">
  <?=$pagination['list'];?>
  </div>
  <div class="pagination_infos">
    <?=$pagination['infos'];?>
  </div>
</div>

<p class="spacer">&nbsp;</p>

<h2><?=i18n('A few statistics');?></h2>
<div class="homestats" id="homestats">
<?php foreach ($stats_cards as $card): ?>
  <details class="statcard statcard<?=$card['num'];?>" name="homestats">
    <summary>
      <span class="statcard_icon" style="background-image: url('<?=$card['icon'];?>');"></span>
      <span class="statcard_label"><?=$card['label'];?></span>
      <span class="statcard_trend<?php if ($card['recent'] == 0): ?> statcard_trend_none<?php endif; ?>"><?=$card['trend'];?></span>
      <svg class="statcard_spark" viewBox="0 0 120 30" preserveAspectRatio="none" role="img" aria-label="<?=i18n('Last 12 months');?>">
<?php foreach ($card['series'] as $n => $point): ?>
<?php $h = $point['count'] > 0 ? max(2, round(28 * $point['count'] / $card['max'])) : 1; ?>
        <rect x="<?=$n * 10;?>" y="<?=30 - $h;?>" width="8" height="<?=$h;?>" data-month="<?=$point['month'];?>" data-count="<?=$point['count'];?>"><title><?=$point['month'];?> : <?=$point['count'];?></title></rect>
<?php endforeach; ?>
      </svg>
      <span class="statcard_more" aria-hidden="true"><i class="fas fa-chevron-down"></i></span>
    </summary>
    <div class="statcard_detail">
      <h3><?=$card['latest_title'];?></h3>
<?php if (count($card['latest']) > 0): ?>
      <ul>
<?php foreach ($card['latest'] as $item): ?>
        <li><a href="<?=$item['link'];?>"><?=$item['name'];?></a>
          <span class="text_minus"><?php if ($item['info'] !== ''): ?><?=$item['info'];?> · <?php endif; ?><?=$item['date'];?></span></li>
<?php endforeach; ?>
      </ul>
<?php else: ?>
      <p><em><?=i18n('Nothing public yet.');?></em></p>
<?php endif; ?>
    </div>
  </details>
<?php endforeach; ?>
</div>
<script type="text/javascript" src="public/home-stats.js?v=<?=filemtime(CT_BASEDIR.'/public/home-stats.js');?>"></script>
