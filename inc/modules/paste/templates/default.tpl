<div class="tk ps">
  <header class="tk-head ps-head">
    <div class="tk-head-title">
      <h1><?=i18n('Snippets');?></h1>
      <p><?=i18n('Share a piece of code, a log or a configuration in a few seconds, with colours and line numbers.');?></p>
    </div>
    <div class="tk-head-actions">
      <span class="ps-feeds">
        <a href="rss/paste" title="<?=i18n('RSS');?>"><i class="fas fa-rss"></i> <?=i18n('RSS');?></a>
        <a href="atom/paste" title="<?=i18n('Atom');?>"><i class="fas fa-rss-square"></i> <?=i18n('Atom');?></a>
      </span>
      <a href="paste/new" class="tk-btn tk-btn-primary"><i class="fas fa-plus"></i><?=i18n('New snippet');?></a>
    </div>
  </header>

  <?php if (!$has_paste): ?>
    <section class="tk-card">
      <div class="tk-empty">
        <i class="fas fa-code"></i>
        <p><?=i18n('No snippet yet.');?></p>
        <p><a href="paste/new" class="tk-btn tk-btn-primary"><i class="fas fa-plus"></i><?=i18n('Paste the first one');?></a></p>
      </div>
    </section>
  <?php else: ?>
    <div class="ps-toolbar">
      <h2><?=i18n('Last 20 snippets posted');?></h2>
      <?php if (count($languages) > 1): ?>
        <nav class="hm-chips ps-filter" aria-label="<?=i18n('Language');?>" data-ps-filter="1">
          <button type="button" class="tk-current" data-lang=""><?=i18n('All');?></button>
          <?php foreach ($languages as $key => $name): ?>
            <button type="button" data-lang="<?=$key;?>"><?=$name;?></button>
          <?php endforeach; ?>
        </nav>
      <?php endif; ?>
    </div>

    <ul class="ps-grid">
      <?php foreach ($list as $item): ?>
        <li class="ps-card" data-lang="<?=$item['lang_key'];?>">
          <a href="<?=$item['link'];?>" class="ps-card-code" tabindex="-1" aria-hidden="true">
            <pre><?=$item['preview'];?></pre>
            <?php if ($item['more']): ?><span class="ps-card-more"><?=i18n('+%(n)d lines', array('n' => $item['more']));?></span><?php endif; ?>
          </a>
          <div class="ps-card-body">
            <a href="<?=$item['link'];?>" class="ps-card-title"><?=$item['title'];?></a>
            <div class="ps-card-meta">
              <span class="ps-lang ps-lang-<?=$item['lang_key'];?>"><?=$item['lang'];?></span>
              <span class="ps-card-author"><img src="<?=$item['avatar'];?>" alt="" /><?=$item['nick'];?></span>
              <span class="ps-card-date"><?=$item['date'];?></span>
            </div>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>

<script type="text/javascript">
//<![CDATA[
// Show only the snippets of one language
document.querySelectorAll('[data-ps-filter] button').forEach(function (button) {
  button.addEventListener('click', function () {
    document.querySelectorAll('[data-ps-filter] button').forEach(function (b) {
      b.classList.toggle('tk-current', b === button);
    });
    document.querySelectorAll('li.ps-card').forEach(function (card) {
      card.hidden = (button.dataset.lang !== '' && card.dataset.lang !== button.dataset.lang);
    });
  });
});
//]]>
</script>
