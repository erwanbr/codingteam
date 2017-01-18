<? if ($static): ?>
  <div class="bigtext">
    <h1><?=$static['title'];?></h1>
    <?=$static['content'];?>
  </div>
<? endif; ?>

<p class="spacer" style="height: 5px;">&nbsp;</p>

<div class="prettylist_box">
<h2><?=$subtitle;?></h2>

<div class="prettylist_order">
  <div class="criteria <? if ($orderby == 'name'): ?>current<? endif; ?>">
    <a href="index/default<?=$link;?>name:asc"><img src="public/images/icons/sort-asc.png" alt="sort" /></a>
    <a href="index/default<?=$link;?>name:desc"><img src="public/images/icons/sort-desc.png" alt="sort" /></a>
    <?=i18n('Project name');?>
  </div>

  <div class="criteria <? if ($orderby == 'downloads'): ?>current<? endif; ?>">
    <a href="index/default<?=$link;?>downloads:asc"><img src="public/images/icons/sort-asc.png" alt="sort" /></a>
    <a href="index/default<?=$link;?>downloads:desc"><img src="public/images/icons/sort-desc.png" alt="sort" /></a>
    <?=i18n('Downloads');?>
  </div>

  <div class="criteria <? if ($orderby == 'date'): ?>current<? endif; ?>">
    <a href="index/default<?=$link;?>date:asc"><img src="public/images/icons/sort-asc.png" alt="sort" /></a>
    <a href="index/default<?=$link;?>date:desc"><img src="public/images/icons/sort-desc.png" alt="sort" /></a>
    <?=i18n('Registered');?>
  </div>
</div>

<? if ($nb_prj > 0): ?>
<? foreach ($projects as $project): ?>
  <div class="prettylist_browsing">
    <span class="date"><?=$project['date'];?></span>
    <span class="download"><?=$project['downloads'];?></span>

    <img src="<?=$project['logourl'];?>" alt="<?=$project['dbname'];?>" style="width: 42px;height: 42px;" />
    <h3><a href="project/<?=$project['dbname'];?>"><?=$project['name'];?></a></h3>
    <span class="desc"><?=$project['text'];?>&nbsp;</span>

    <span class="text_minus category">
      <?=$project['categories'];?></span>
  </div>
<? endforeach; ?>
<? else: ?>
<em><?=$noproject;?></em>
<? endif; ?>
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

<div class="content_left">
  <h2><?=i18n('Projects news');?></h2>

  <div class="table_view">
    <?php foreach($news as $new): ?>
      <div class="table_line">
        <a href="<?=$new['project'];?>" title="<?=$new['title'];?>"><img src="<?=$new['logourl'];?>" alt="<?=$new['title'];?>" /></a>
        <h3><a href="<?=$new['link'];?>"><?=$new['news'];?></a></h3>
        <span class="text_minus"><?=$new['infos_a'];?> - <span title="<?=$new['infos_date'];?>"><?=$new['infos_b'];?></span></span>
      </div>
    <?php endforeach; ?>
  </div>

  </div>
  <div class="content_right">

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

</div>

<p class="spacer">&nbsp;</p>
