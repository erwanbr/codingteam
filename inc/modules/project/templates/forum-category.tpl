<div class="fo">
  <header class="fo-head">
    <div class="fo-head-title">
      <h1><span class="fo-head-icon fo-flair-<?=$category;?>"><i class="fas <?=$categories[array_search($category, array_column($categories, 'key'))]['icon'];?>"></i></span><?=$category_human;?></h1>
      <p><?=(($nb_topics == 1) ? i18n('1 topic') : i18n('%(nb)d topics', array('nb' => $nb_topics)));?></p>
    </div>
    <div class="fo-head-actions">
      <a class="fo-btn fo-btn-primary" href="project/<?=$_dbname;?>/forum/add/<?=$category;?>"><i class="fas fa-plus"></i><?=i18n('New topic');?></a>
    </div>
  </header>

  <?php include(__DIR__.'/forum-cats.tpl'); ?>
  <?php include(__DIR__.'/forum-topics.tpl'); ?>

  <?php if (trim(strip_tags($pagination['links'])) !== ''): ?>
    <div class="fo-pagination">
      <span class="fo-pagination-links"><?=$pagination['links'];?></span>
      <span class="text_minus"><?=$pagination['infos'];?></span>
    </div>
  <?php endif; ?>
</div>
