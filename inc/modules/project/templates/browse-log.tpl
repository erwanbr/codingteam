<?php include(__DIR__.'/browse-header.tpl'); ?>

<?php if ($root): ?>
  <div class="feed cb-feed"><?=$feed;?></div>
<?php endif; ?>

<?php if (count($days) == 0): ?>
  <div class="cb-box"><p class="cb-empty"><i class="fas fa-history"></i><?=i18n('There is nothing here.');?></p></div>
<?php endif; ?>

<?php foreach ($days as $day): ?>
  <section class="cb-day">
    <h2><i class="fas fa-dot-circle fa-fw"></i><?=$day[0];?></h2>
    <ul class="cb-box cb-commits">
      <?php foreach ($day[1] as $c): ?>
        <li>
          <div class="cb-commits-main">
            <div class="cb-commits-title">
              <?php if ($c['title'] === ''): ?>
                <em><?=i18n('No message');?></em>
              <?php elseif ($c['diff']): ?>
                <a href="<?=$c['diff'];?>"><?=$c['title'];?></a>
              <?php else: ?>
                <?=$c['title'];?>
              <?php endif; ?>
              <?php if ($c['body'] !== ''): ?>
                <details class="cb-more"><summary title="<?=i18n('Show the whole message');?>">…</summary><div><?=$c['body'];?></div></details>
              <?php endif; ?>
            </div>
            <div class="cb-commits-meta text_minus">
              <a href="users/show/<?=$c['author'];?>"><strong><?=$c['author'];?></strong></a>
              · <span title="<?=$c['date'];?>"><?=$c['date_rel'];?></span>
              <?=$c['ai'];?>
            </div>
          </div>
          <div class="cb-commits-actions">
            <span class="cb-rev-group">
              <?php if ($c['diff']): ?>
                <a class="cb-rev-pill" href="<?=$c['diff'];?>" title="<?=i18n('Show the differences');?>"><?=$c['rev_short'];?></a>
              <?php else: ?>
                <span class="cb-rev-pill"><?=$c['rev_short'];?></span>
              <?php endif; ?>
              <button type="button" class="cb-copy-btn" data-copy="<?=$c['rev'];?>" title="<?=i18n('Copy the revision');?>" aria-label="<?=i18n('Copy the revision');?>"><i class="far fa-copy"></i></button>
            </span>
            <a class="cb-btn" href="<?=$c['browse'];?>" title="<?=i18n('Browse the files at this revision');?>" aria-label="<?=i18n('Browse the files at this revision');?>"><i class="fas fa-code"></i></a>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php endforeach; ?>
