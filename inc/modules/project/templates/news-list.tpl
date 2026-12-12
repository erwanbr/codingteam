<div class="tk nw">
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('News');?></h1>
      <?php if ($total > 0): ?>
        <p><?=(($total == 1) ? i18n('1 news') : i18n('%(nb)d news', array('nb' => $total)));?></p>
      <?php endif; ?>
    </div>
    <div class="tk-head-actions">
      <a class="tk-btn" href="rss/project/<?=$_dbname;?>/news" title="<?=i18n('RSS');?>"><i class="fas fa-rss"></i><span class="tk-hide-sm"><?=i18n('Subscribe');?></span></a>
      <?php if ($can_write): ?>
        <a class="tk-btn tk-btn-primary" href="dashboard/news/<?=$_dbname;?>"><i class="fas fa-pen"></i><?=i18n('Write a news');?></a>
      <?php endif; ?>
    </div>
  </header>

  <?php if ($total == 0): ?>
    <div class="tk-empty">
      <i class="far fa-newspaper"></i>
      <p><strong><?=i18n('No news yet.');?></strong></p>
      <p><?=i18n('The announcements of the project will be published here.');?></p>
      <?php if ($can_write): ?>
        <a class="tk-btn tk-btn-primary" href="dashboard/news/<?=$_dbname;?>"><i class="fas fa-pen"></i><?=i18n('Write the first news');?></a>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="tk-layout">
      <div class="tk-main">
        <ol class="nw-list">
          <?php foreach ($news as $n => $item): ?>
            <li>
              <article class="nw-item<?=(($n == 0 && $page == 1) ? ' nw-item-first' : '');?>">
                <time class="nw-date" datetime="<?=$item['iso'];?>" title="<?=$item['date'];?>">
                  <span class="nw-day"><?=$item['day'];?></span>
                  <span class="nw-month"><?=$item['month'];?></span>
                  <span class="nw-year"><?=$item['year'];?></span>
                </time>
                <div class="nw-body">
                  <h2><a href="<?=$item['url'];?>"><?=$item['title'];?></a></h2>
                  <div class="nw-meta">
                    <?=$item['author'];?>
                    <span title="<?=$item['date'];?>"><?=$item['date_rel'];?></span>
                    <span><i class="far fa-clock"></i><?=i18n('%(nb)d min read', array('nb' => $item['minutes']));?></span>
                  </div>
                  <?php if ($n == 0 && $page == 1): ?>
                    <div class="nw-content usertextcontent"><?=$item['html'];?></div>
                  <?php else: ?>
                    <p class="nw-excerpt"><?=$item['excerpt'];?></p>
                    <?php if ($item['more']): ?>
                      <a class="nw-more" href="<?=$item['url'];?>"><?=i18n('Read more');?><i class="fas fa-arrow-right"></i></a>
                    <?php endif; ?>
                  <?php endif; ?>
                </div>
              </article>
            </li>
          <?php endforeach; ?>
        </ol>

        <?php if ($nbpages > 1): ?>
          <nav class="tk-pagination nw-pagination" aria-label="<?=i18n('Pages');?>">
            <?php if ($newer_page): ?><a class="tk-btn tk-btn-small" href="<?=$newer_page;?>"><i class="fas fa-arrow-left"></i><?=i18n('Newer');?></a><?php else: ?><span></span><?php endif; ?>
            <span class="tk-pagination-links"><?=$pagination;?></span>
            <?php if ($older_page): ?><a class="tk-btn tk-btn-small" href="<?=$older_page;?>"><?=i18n('Older');?><i class="fas fa-arrow-right"></i></a><?php else: ?><span></span><?php endif; ?>
          </nav>
        <?php endif; ?>
      </div>

      <aside class="tk-side">
        <section class="tk-card">
          <h2><i class="fas fa-archive"></i><?=i18n('Archive');?></h2>
          <?php foreach ($years as $year => $list): ?>
            <details class="nw-year-group"<?=(($year == array_key_first($years)) ? ' open="open"' : '');?>>
              <summary><?=$year;?> <span class="tk-count"><?=count($list);?></span></summary>
              <ul class="nw-links">
                <?php foreach ($list as $l): ?>
                  <li><a href="<?=$l['url'];?>"><?=$l['title'];?></a><span class="tk-muted"><?=$l['date'];?></span></li>
                <?php endforeach; ?>
              </ul>
            </details>
          <?php endforeach; ?>
        </section>

        <section class="tk-card">
          <h2><i class="fas fa-rss"></i><?=i18n('Follow the news');?></h2>
          <p class="tk-muted nw-side-text"><?=i18n('Get the new announcements in your feed reader.');?></p>
          <div class="nw-feeds">
            <a class="tk-btn tk-btn-small" href="rss/project/<?=$_dbname;?>/news"><i class="fas fa-rss"></i><?=i18n('RSS');?></a>
            <a class="tk-btn tk-btn-small" href="atom/project/<?=$_dbname;?>/news"><i class="fas fa-rss-square"></i><?=i18n('Atom');?></a>
          </div>
        </section>
      </aside>
    </div>
  <?php endif; ?>
</div>
