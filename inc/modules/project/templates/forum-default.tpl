<div class="fo">
  <header class="fo-head">
    <div class="fo-head-title">
      <h1><?=i18n('Discussions');?></h1>
      <p><?=i18n('%(topics)d topics, %(messages)d messages', array('topics' => $nb_topics, 'messages' => $nb_messages));?></p>
    </div>
    <div class="fo-head-actions">
      <a class="fo-btn fo-btn-icon" href="<?=$feed_url;?>" title="<?=i18n('RSS');?>" aria-label="<?=i18n('RSS');?>"><i class="fas fa-rss"></i></a>
      <a class="fo-btn fo-btn-primary" href="project/<?=$_dbname;?>/forum/add"><i class="fas fa-plus"></i><?=i18n('New topic');?></a>
    </div>
  </header>

  <?php include(__DIR__.'/forum-cats.tpl'); ?>
  <?php include(__DIR__.'/forum-topics.tpl'); ?>
</div>
