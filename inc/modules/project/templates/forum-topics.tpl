<?php
// A list of topics (forum-default.tpl, forum-category.tpl).
// Variables: $topics, $_dbname.
?>
<?php if (count($topics) > 0): ?>
  <ul class="fo-list">
    <?php foreach ($topics as $topic): ?>
      <li class="fo-topic fo-cat-<?=$topic['category'];?><?=(($topic['is_open']) ? '' : ' fo-closed');?>">
        <a class="fo-stat<?=(($topic['answers'] > 0) ? ' fo-stat-answered' : '');?>" href="<?=$topic['url'];?>" tabindex="-1" aria-hidden="true">
          <strong><?=$topic['answers'];?></strong>
          <span><?=(($topic['answers'] == 1) ? i18n('answer') : i18n('answers'));?></span>
        </a>
        <div class="fo-body">
          <h3 class="fo-title">
            <?php if (!$topic['is_open']): ?><i class="fas fa-lock" title="<?=i18n('Closed');?>"></i><?php endif; ?>
            <a href="<?=$topic['url'];?>"><?=$topic['title'];?></a>
          </h3>
          <?php if ($topic['excerpt'] !== ''): ?>
            <p class="fo-excerpt"><?=$topic['excerpt'];?></p>
          <?php endif; ?>
          <div class="fo-meta">
            <a class="fo-flair fo-flair-<?=$topic['category'];?>" href="project/<?=$_dbname;?>/forum/category/<?=$topic['category'];?>"><i class="fas <?=$topic['cat_icon'];?>"></i><?=$topic['cat_name'];?></a>
            <span class="fo-author"><?=$topic['author'];?></span>
            <span class="fo-date"><?=$topic['date'];?></span>
            <?php if ($topic['last']): ?>
              <a class="fo-last" href="<?=$topic['last']['url'];?>"><i class="fas fa-reply"></i><?=i18n('%(who)s answered %(when)s', array('who' => '<strong>'.$topic['last']['who'].'</strong>', 'when' => mb_strtolower(rtrim($topic['last']['date'], '.'))));?></a>
            <?php endif; ?>
            <?php if (count($topic['pages']) > 1): ?>
              <span class="fo-topic-pages">
                <?php foreach ($topic['pages'] as $p): ?>
                  <a href="<?=$p[1];?>"><?=$p[0];?></a>
                <?php endforeach; ?>
              </span>
            <?php endif; ?>
          </div>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
<?php else: ?>
  <div class="fo-empty">
    <i class="far fa-comments"></i>
    <p><strong><?=i18n('No subjects found.');?></strong></p>
    <p><?=i18n('Be the first to start a discussion.');?></p>
    <a class="fo-btn fo-btn-primary" href="project/<?=$_dbname;?>/forum/add<?=(isset($category) ? '/'.$category : '');?>"><i class="fas fa-plus"></i><?=i18n('New topic');?></a>
  </div>
<?php endif; ?>
