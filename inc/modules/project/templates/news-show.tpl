<div class="tk nw">
  <nav class="tk-crumbs">
    <a href="project/<?=$_dbname;?>/news"><?=i18n('News');?></a>
    <span class="tk-crumbs-sep">/</span>
    <span><?=$news['title'];?></span>
  </nav>

  <div class="tk-layout">
    <div class="tk-main">
      <article class="nw-article">
        <header class="nw-article-head">
          <h1><?=$news['title'];?></h1>
          <div class="nw-meta">
            <?=$news['author'];?>
            <time datetime="<?=$news['iso'];?>" title="<?=$news['date_rel'];?>"><?=$news['date'];?></time>
            <span><i class="far fa-clock"></i><?=i18n('%(nb)d min read', array('nb' => $news['minutes']));?></span>
          </div>
        </header>
        <div class="nw-content usertextcontent"><?=$news['html'];?></div>
        <footer class="nw-article-foot">
          <button type="button" class="tk-btn tk-btn-small cb-copy-btn" data-copy="<?=htmlspecialchars($permalink);?>"><i class="fas fa-link"></i><?=i18n('Copy the link');?></button>
          <?php if ($can_write): ?>
            <a class="tk-btn tk-btn-small" href="dashboard/news/<?=$_dbname;?>"><i class="fas fa-pen"></i><?=i18n('Manage the news');?></a>
          <?php endif; ?>
        </footer>
      </article>

      <?php if ($newer || $older): ?>
        <nav class="nw-pager" aria-label="<?=i18n('Other news');?>">
          <?php if ($older): ?>
            <a class="nw-pager-link" href="<?=$older['url'];?>"><span class="tk-muted"><i class="fas fa-arrow-left"></i><?=i18n('Previous news');?></span><strong><?=$older['title'];?></strong></a>
          <?php else: ?><span></span><?php endif; ?>
          <?php if ($newer): ?>
            <a class="nw-pager-link nw-pager-next" href="<?=$newer['url'];?>"><span class="tk-muted"><?=i18n('Next news');?><i class="fas fa-arrow-right"></i></span><strong><?=$newer['title'];?></strong></a>
          <?php endif; ?>
        </nav>
      <?php endif; ?>
    </div>

    <aside class="tk-side">
      <?php if (count($others) > 0): ?>
        <section class="tk-card">
          <h2><i class="far fa-newspaper"></i><?=i18n('Latest news');?></h2>
          <ul class="nw-links">
            <?php foreach ($others as $l): ?>
              <li><a href="<?=$l['url'];?>"><?=$l['title'];?></a><span class="tk-muted" title="<?=$l['date'];?>"><?=$l['date_rel'];?></span></li>
            <?php endforeach; ?>
          </ul>
          <a class="nw-more" href="project/<?=$_dbname;?>/news"><?=i18n('All the news');?><i class="fas fa-arrow-right"></i></a>
        </section>
      <?php endif; ?>
      <section class="tk-card">
        <h2><i class="fas fa-rss"></i><?=i18n('Follow the news');?></h2>
        <div class="nw-feeds">
          <a class="tk-btn tk-btn-small" href="rss/project/<?=$_dbname;?>/news"><i class="fas fa-rss"></i><?=i18n('RSS');?></a>
          <a class="tk-btn tk-btn-small" href="atom/project/<?=$_dbname;?>/news"><i class="fas fa-rss-square"></i><?=i18n('Atom');?></a>
        </div>
      </section>
    </aside>
  </div>
</div>
