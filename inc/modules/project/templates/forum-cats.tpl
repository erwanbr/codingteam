<?php
// The categories, as chips (forum-default.tpl, forum-category.tpl).
// Variables: $categories, $_dbname, $category (optional, the current one).
$fo_current = $category ?? '';
?>
<nav class="fo-cats" aria-label="<?=i18n('Categories');?>">
  <a href="project/<?=$_dbname;?>/forum" class="fo-cat<?=(($fo_current === '') ? ' current' : '');?>"><i class="fas fa-stream"></i><?=i18n('All');?></a>
  <?php foreach ($categories as $cat): ?>
    <a href="project/<?=$_dbname;?>/forum/category/<?=$cat['key'];?>" class="fo-cat fo-cat-<?=$cat['key'];?><?=(($fo_current === $cat['key']) ? ' current' : '');?>"><i class="fas <?=$cat['icon'];?>"></i><?=$cat['value'];?><em><?=$cat['topics'];?></em></a>
  <?php endforeach; ?>
</nav>
