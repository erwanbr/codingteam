<?php include(__DIR__.'/browse-header.tpl'); ?>

<?php if ($commit): ?>
  <div class="cb-box cb-commit-big">
    <div class="cb-commit-big-msg">
      <h2><?=(($commit['title'] !== '') ? $commit['title'] : '<em>'.i18n('No message').'</em>');?></h2>
      <?php if ($commit['body'] !== ''): ?><div class="cb-commit-body"><?=$commit['body'];?></div><?php endif; ?>
    </div>
    <div class="cb-commit-big-meta">
      <?=$commit['author'];?>
      <span class="text_minus" title="<?=$commit['date'];?>"><?=$commit['date_rel'];?></span>
      <span class="cb-commit-big-revs">
        <?=i18n('Revision');?> <span class="cb-rev-pill"><?=$next_short;?></span>
        <button type="button" class="cb-copy-btn" data-copy="<?=$next_rev;?>" title="<?=i18n('Copy the revision');?>" aria-label="<?=i18n('Copy the revision');?>"><i class="far fa-copy"></i></button>
        <a class="cb-btn" href="<?=$base;?>/?rev=<?=$next_rev;?>" title="<?=i18n('Browse the files at this revision');?>" aria-label="<?=i18n('Browse the files at this revision');?>"><i class="fas fa-code"></i></a>
      </span>
    </div>
  </div>
<?php endif; ?>

<div class="cb-diff-summary">
  <span>
    <?=i18n('Differences between %(prev)s and %(next)s', array('prev' => '<span class="cb-rev-pill">'.$prev_short.'</span>', 'next' => '<span class="cb-rev-pill">'.$next_short.'</span>'));?>
  </span>
  <span class="cb-diff-stats">
    <strong><?=((count($files) == 1) ? i18n('1 changed file') : i18n('%(nb)d changed files', array('nb' => count($files))));?></strong>
    <span class="cb-plus">+<?=$additions;?></span>
    <span class="cb-minus">−<?=$deletions;?></span>
  </span>
  <a class="cb-btn" href="<?=$patch;?>"><i class="fas fa-file-download fa-fw"></i><?=i18n('Download a patch');?></a>
</div>

<?php if (count($files) > 1): ?>
  <ul class="cb-box cb-diff-toc">
    <?php foreach ($files as $f): ?>
      <li>
        <span class="cb-status cb-status-<?=$f['status'];?>" title="<?=i18n(ucfirst($f['status']));?>"><?=strtoupper(mb_substr($f['status'], 0, 1));?></span>
        <a href="<?=getURLByTags($this->page);?>#<?=$f['id'];?>"><?=$f['path'];?></a>
        <span class="cb-diff-counts"><span class="cb-plus">+<?=$f['add'];?></span> <span class="cb-minus">−<?=$f['del'];?></span></span>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<?php foreach ($files as $f): ?>
  <details class="cb-box cb-diff" id="<?=$f['id'];?>" open="open">
    <summary>
      <i class="fas fa-chevron-down cb-diff-toggle"></i>
      <span class="cb-status cb-status-<?=$f['status'];?>" title="<?=i18n(ucfirst($f['status']));?>"><?=strtoupper(mb_substr($f['status'], 0, 1));?></span>
      <span class="cb-diff-path"><?=$f['path'];?></span>
      <span class="cb-diff-counts"><span class="cb-plus">+<?=$f['add'];?></span> <span class="cb-minus">−<?=$f['del'];?></span></span>
      <a class="cb-btn" href="<?=$f['url'];?>" title="<?=i18n('View the file');?>" aria-label="<?=i18n('View the file');?>"><i class="fas fa-eye"></i></a>
    </summary>
    <?php if ($f['rows'] !== ''): ?>
      <div class="cb-diff-scroll">
        <table class="cb-diff-table">
          <tbody><?=$f['rows'];?></tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="cb-empty"><?=i18n('No differences to show for this file.');?></p>
    <?php endif; ?>
  </details>
<?php endforeach; ?>
