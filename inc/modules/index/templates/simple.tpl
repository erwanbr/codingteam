<?php
  $tx_about = ($kind == 'about');
  $tx_title = ($static ? $static['title'] : ($tx_about ? i18n('About') : i18n('Terms of use')));
?>
<div class="tk tx tx-<?=$kind;?>">
  <header class="tx-hero">
    <span class="tx-hero-icon"><i class="fas <?=($tx_about ? 'fa-seedling' : 'fa-balance-scale');?>"></i></span>
    <div class="tx-hero-text">
      <p class="tx-eyebrow"><?=$forge_title;?></p>
      <h1><?=$tx_title;?></h1>
      <?php if ($static): ?>
        <p class="tx-meta">
          <span><i class="far fa-calendar-check"></i><?=i18n('Updated on %(date)s', array('date' => $updated));?></span>
          <?php if ($author): ?>
            <span><i class="far fa-user"></i><?php if ($author_link): ?><a href="<?=$author_link;?>">@<?=$author;?></a><?php else: ?>@<?=$author;?><?php endif; ?></span>
          <?php endif; ?>
          <span data-tx-reading="1" data-label="<?=htmlspecialchars(i18n('%(n)d min read', array('n' => 0)));?>" hidden="hidden"><i class="far fa-clock"></i><em></em></span>
        </p>
      <?php endif; ?>
    </div>
    <div class="tx-hero-actions">
      <?php if ($static && !$tx_about): ?>
        <button type="button" class="tk-btn" onclick="window.print();"><i class="fas fa-print"></i><?=i18n('Print');?></button>
      <?php endif; ?>
      <?php if ($edit_link): ?>
        <a href="<?=$edit_link;?>" class="tk-btn"><i class="fas fa-pen"></i><?=i18n('Edit');?></a>
      <?php endif; ?>
    </div>
  </header>

  <div class="tk-layout tx-layout">
    <div class="tk-main">
      <?php if ($static): ?>
        <article class="tx-article usertextcontent" data-tx-article="1"><?=$static['content'];?></article>
      <?php else: ?>
        <section class="tk-card">
          <div class="tk-empty">
            <i class="fas <?=($tx_about ? 'fa-feather-alt' : 'fa-file-contract');?>"></i>
            <p><?=($tx_about ? i18n('This forge has not told its story yet.') : i18n('This forge has not published its terms of use yet.'));?></p>
            <?php if ($edit_link): ?>
              <p><a href="<?=$edit_link;?>" class="tk-btn tk-btn-primary"><i class="fas fa-pen"></i><?=i18n('Write this page');?></a></p>
            <?php endif; ?>
          </div>
        </section>
      <?php endif; ?>

      <?php if ($tx_about): ?>
        <section class="tx-figures">
          <?php foreach ($figures as $figure): ?>
            <div><i class="fas <?=$figure['icon'];?>"></i><strong><?=$figure['value'];?></strong><span><?=$figure['label'];?></span></div>
          <?php endforeach; ?>
        </section>
      <?php endif; ?>
    </div>

    <aside class="tk-side">
      <section class="tk-card tx-toc" data-tx-toc="1" hidden="hidden">
        <h2><i class="fas fa-list-ul"></i><?=i18n('Contents');?></h2>
        <ol></ol>
      </section>

      <?php if ($tx_about && count($admins) > 0): ?>
        <section class="tk-card">
          <h2><i class="fas fa-user-shield"></i><?=i18n('Administrators');?></h2>
          <ul class="tx-people">
            <?php foreach ($admins as $admin): ?>
              <li>
                <img src="<?=$admin['avatar'];?>" alt="" />
                <span><a href="users/show/<?=$admin['nick'];?>"><?=($admin['name'] !== '' ? $admin['name'] : '@'.$admin['nick']);?></a>
                  <small><a href="users/messages/new/<?=$admin['nick'];?>"><i class="far fa-envelope"></i><?=i18n('Send a private message');?></a></small></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endif; ?>

      <?php if ($tx_about): ?>
        <section class="tk-card tx-powered">
          <h2><i class="fas fa-cube"></i>CodingTeam</h2>
          <p><?=i18n('This forge runs CodingTeam, a free software forge published under the GNU Affero General Public License.');?></p>
          <?php if ($version): ?><p><span class="adm-pill adm-pill-blue"><?=i18n('Version %(v)s', array('v' => $version));?></span></p><?php endif; ?>
        </section>
      <?php endif; ?>

      <nav class="tk-card tx-other">
        <?php if ($tx_about): ?>
          <a href="index/tou"><i class="fas fa-balance-scale"></i><span><?=i18n('Terms of use');?><small><?=i18n('The rules of this forge');?></small></span><i class="fas fa-chevron-right"></i></a>
        <?php else: ?>
          <a href="index/about"><i class="fas fa-seedling"></i><span><?=i18n('About');?><small><?=i18n('Who runs this forge, and why');?></small></span><i class="fas fa-chevron-right"></i></a>
        <?php endif; ?>
      </nav>
    </aside>
  </div>
</div>

<script type="text/javascript">
//<![CDATA[
(function () {
  var article = document.querySelector('[data-tx-article]');
  if (!article)
    return;

  // Reading time, at 200 words a minute
  var words = article.textContent.trim().split(/\s+/).length;
  var reading = document.querySelector('[data-tx-reading]');
  if (words > 150) {
    reading.querySelector('em').textContent = reading.dataset.label.replace('0', Math.max(1, Math.round(words / 200)));
    reading.hidden = false;
  }

  // A table of contents from the titles of the text
  var titles = article.querySelectorAll('h1, h2, h3, h4, h5');
  var toc = document.querySelector('[data-tx-toc]');
  if (titles.length < 2)
    return;
  var list = toc.querySelector('ol');
  titles.forEach(function (title, i) {
    if (!title.id)
      title.id = 'section-' + (i + 1);
    var item = document.createElement('li');
    item.className = 'tx-toc-' + title.tagName.toLowerCase();
    var link = document.createElement('a');
    link.href = location.pathname + '#' + title.id;
    link.textContent = title.textContent;
    item.appendChild(link);
    list.appendChild(item);
  });
  toc.hidden = false;

  // The section being read stands out in the contents
  if ('IntersectionObserver' in window) {
    var links = list.querySelectorAll('a');
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting)
          links.forEach(function (link) {
            link.classList.toggle('tk-current', link.hash === '#' + entry.target.id);
          });
      });
    }, {rootMargin: '0px 0px -70% 0px'});
    titles.forEach(function (title) { observer.observe(title); });
  }
})();
//]]>
</script>
