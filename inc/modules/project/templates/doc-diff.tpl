<div class="tk dc">
  <nav class="tk-crumbs">
    <a href="<?=$base;?>"><?=i18n('Documentation');?></a>
    <span class="tk-crumbs-sep">/</span>
    <a href="<?=$base.$pagename;?>"><?=$pagetitle;?></a>
    <span class="tk-crumbs-sep">/</span>
    <a href="<?=$base;?>log/<?=$pagename;?>"><?=i18n('History');?></a>
    <span class="tk-crumbs-sep">/</span>
    <span><?=i18n('Changes');?></span>
  </nav>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Changes to %(name)s', array('name' => $pagetitle));?></h1>
      <p><span class="cb-plus">+<?=$add;?></span> <span class="cb-minus">−<?=$del;?></span> <?=i18n('lines');?></p>
    </div>
    <div class="tk-head-actions">
      <a class="tk-btn" href="<?=$base;?>log/<?=$pagename;?>"><i class="fas fa-history"></i><?=i18n('History');?></a>
    </div>
  </header>

  <div class="dc-versions">
    <?php foreach (array($old, $new) as $n => $v): ?>
      <div class="dc-version dc-version-<?=(($n == 0) ? 'old' : 'new');?>">
        <span class="dc-version-label"><?=(($n == 0) ? i18n('Before') : i18n('After'));?><?php if ($v['latest']): ?> · <?=i18n('current version');?><?php endif; ?></span>
        <a href="<?=$v['url'];?>" title="<?=$v['date'];?>"><strong><?=$v['date_rel'];?></strong></a>
        <span class="dc-version-meta"><?=$v['author'];?></span>
        <?php if ($v['log'] !== ''): ?><span class="dc-version-log"><?=$v['log'];?></span><?php endif; ?>
      </div>
      <?php if ($n == 0): ?><i class="fas fa-arrow-right dc-versions-arrow"></i><?php endif; ?>
    <?php endforeach; ?>
  </div>

  <section class="cb-box dc-diff">
    <?php if ($rows !== ''): ?>
      <div class="cb-diff-scroll">
        <table class="cb-diff-table"><tbody><?=$rows;?></tbody></table>
      </div>
    <?php else: ?>
      <p class="cb-empty"><?=i18n('These two revisions have the same text.');?></p>
    <?php endif; ?>
  </section>
</div>
