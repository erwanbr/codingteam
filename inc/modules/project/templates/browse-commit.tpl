<?php
// The last commit of a path ($commit, from View::commitCard()).
?>
<?php if ($commit): ?>
  <div class="cb-commit">
    <div class="cb-commit-author"><?=$commit['author'];?></div>
    <div class="cb-commit-msg">
      <?php if ($commit['title'] !== ''): ?>
        <?php if ($commit['diff']): ?><a href="<?=$commit['diff'];?>"><?=$commit['title'];?></a><?php else: ?><?=$commit['title'];?><?php endif; ?>
      <?php else: ?>
        <em><?=i18n('No message');?></em>
      <?php endif; ?>
      <?php if ($commit['body'] !== ''): ?>
        <details class="cb-more"><summary title="<?=i18n('Show the whole message');?>">…</summary><div><?=$commit['body'];?></div></details>
      <?php endif; ?>
    </div>
    <div class="cb-commit-meta">
      <?php if ($commit['diff']): ?>
        <a class="cb-rev-pill" href="<?=$commit['diff'];?>" title="<?=i18n('Show the differences');?>"><?=$commit['rev_short'];?></a>
      <?php else: ?>
        <span class="cb-rev-pill"><?=$commit['rev_short'];?></span>
      <?php endif; ?>
      <span class="text_minus" title="<?=$commit['date'];?>"><?=$commit['date_rel'];?></span>
      <?=$commit['ai'];?>
    </div>
  </div>
<?php endif; ?>
