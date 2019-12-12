<?php if ($static): ?>
  <div class="bigtext">
    <h1><?=$static['title'];?></h1>
    <?=$static['content'];?>
  </div>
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
      <?=$project['categories'];?></span>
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
<div class="grid">
  <div class="left_column">
    <div class="cell cell1" style="background-image: url('public/images/icons/homepage_grid_projects.png');"><?=i18n('%(val)s registered projects', array('val' => '<strong>'.$stats_projects.'</strong>'));?></div>
    <div class="cell cell3" style="background-image: url('public/images/icons/homepage_grid_bugs.png');"><?=i18n('%(val)s tasks reported', array('val' => '<strong>'.$stats_bugs.'</strong>'));?></div>
    <div class="cell cell5" style="background-image: url('public/images/icons/homepage_grid_forumtopics.png');"><?=i18n('%(val)s forum topics', array('val' => '<strong>'.$stats_forum.'</strong>'));?></div>
  </div>
  <div class="right_column">
    <div class="cell cell2" style="background-image: url('public/images/icons/homepage_grid_users.png');"><?=i18n('%(val)s registered users', array('val' => '<strong>'.$stats_users.'</strong>'));?></div>
    <div class="cell cell4" style="background-image: url('public/images/icons/homepage_grid_commits.png');"><?=i18n('%(val)s commits stored', array('val' => '<strong>'.$stats_ci.'</strong>'));?></div>
    <div class="cell cell6" style="background-image: url('public/images/icons/homepage_grid_doc.png');"><?=i18n('%(val)s documentation pages', array('val' => '<strong>'.$stats_doc.'</strong>'));?></div>
  </div>
</div>
