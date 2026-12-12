<div class="tk dc">
  <nav class="tk-crumbs">
    <a href="<?=$base;?>"><?=i18n('Documentation');?></a>
    <?php if ($pagename != 'HomePage'): ?>
      <span class="tk-crumbs-sep">/</span>
      <span><?=$pagetitle;?></span>
    <?php endif; ?>
  </nav>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=(($pagename == 'HomePage') ? i18n('Documentation') : $pagetitle);?></h1>
      <?php if ($exists): ?>
        <p class="dc-byline"><?=i18n('Edited by %(author)s', array('author' => $author));?> <span title="<?=$date;?>"><?=$date_rel;?></span><?php if ($revisions > 1): ?> · <a href="<?=$base;?>log/<?=$pagename;?>"><?=i18n('%(nb)d revisions', array('nb' => $revisions));?></a><?php endif; ?></p>
      <?php endif; ?>
    </div>
    <?php if ($exists): ?>
      <div class="tk-head-actions">
        <a class="tk-btn" href="<?=$base;?>log/<?=$pagename;?>"><i class="fas fa-history"></i><span class="tk-hide-sm"><?=i18n('History');?></span></a>
        <?php if ($can_edit): ?>
          <a class="tk-btn tk-btn-primary" href="<?=$base;?>edit/<?=$pagename;?>"><i class="fas fa-pen"></i><?=i18n('Edit');?></a>
        <?php else: ?>
          <span class="tk-btn dc-locked" title="<?=i18n('Only the project members can edit this page.');?>"><i class="fas fa-lock"></i><span class="tk-hide-sm"><?=i18n('Protected');?></span></span>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </header>

  <?php if ($exists && !$islatest): ?>
    <div class="tr-notice tr-notice-warn dc-old">
      <i class="fas fa-history"></i>
      <span><?=i18n('You are reading an old revision of this page, from %(date)s.', array('date' => '<strong>'.$date.'</strong>'));?></span>
      <span class="dc-old-actions">
        <a class="tk-btn tk-btn-small" href="<?=$diff_latest;?>"><i class="fas fa-exchange-alt"></i><?=i18n('Compare with the current version');?></a>
        <a class="tk-btn tk-btn-small tk-btn-primary" href="<?=$base.$pagename;?>"><?=i18n('Current version');?></a>
      </span>
    </div>
  <?php endif; ?>

  <div class="tk-layout">
    <div class="tk-main">
      <?php if (!$exists): ?>
        <div class="tk-empty">
          <i class="far fa-file-alt"></i>
          <p><strong><?=(($pagename == 'HomePage') ? i18n('The documentation has not been written yet.') : i18n('The page %(name)s does not exist yet.', array('name' => $pagetitle)));?></strong></p>
          <p><?=i18n('Anyone can start it: write in Markdown, and link to other pages by writing their name, such as InstallGuide.');?></p>
          <a class="tk-btn tk-btn-primary" href="<?=$base;?>edit/<?=$pagename;?>"><i class="fas fa-pen"></i><?=i18n('Create this page');?></a>
        </div>
      <?php else: ?>
        <?php if (count($toc) > 1): ?>
          <details class="dc-toc dc-toc-inline">
            <summary><i class="fas fa-list-ul"></i><?=i18n('On this page');?></summary>
            <?php include(__DIR__.'/doc-toc.php'); ?>
          </details>
        <?php endif; ?>

        <article class="dc-article usertextcontent"><?=$content;?></article>

        <?php if (!$islatest): ?>
          <details class="dc-source">
            <summary><i class="fas fa-code"></i><?=i18n('Source of this revision');?></summary>
            <textarea readonly="readonly" rows="16"><?=$contentsource;?></textarea>
          </details>
        <?php endif; ?>

        <footer class="dc-foot">
          <?php if ($log !== ''): ?><span><i class="far fa-comment-alt"></i><?=$log;?></span><?php endif; ?>
          <?php if ($can_edit): ?><a href="<?=$base;?>edit/<?=$pagename;?>"><i class="fas fa-pen"></i><?=i18n('Improve this page');?></a><?php endif; ?>
        </footer>
      <?php endif; ?>
    </div>

    <aside class="tk-side">
      <?php if (count($toc) > 1): ?>
        <section class="tk-card dc-toc dc-toc-side">
          <h2><i class="fas fa-list-ul"></i><?=i18n('On this page');?></h2>
          <?php include(__DIR__.'/doc-toc.php'); ?>
        </section>
      <?php endif; ?>
      <?php include(__DIR__.'/doc-side.php'); ?>
    </aside>
  </div>
</div>
