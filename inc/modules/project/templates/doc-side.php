<?php
// The pages of the documentation and its latest changes, beside each page
?>
<section class="tk-card dc-pages">
  <h2><i class="fas fa-book"></i><?=i18n('Pages');?> <span class="tk-count"><?=count($pages);?></span></h2>
  <?php if (count($pages) == 0): ?>
    <p class="tk-muted dc-side-text"><?=i18n('No page has been written yet.');?></p>
  <?php else: ?>
    <ul class="dc-page-list">
      <?php foreach ($pages as $p): ?>
        <li><a href="<?=$base.$p['name'];?>"<?=(($p['current']) ? ' class="dc-current" aria-current="page"' : '');?>><i class="<?=(($p['home']) ? 'fas fa-home' : 'far fa-file-alt');?>"></i><?=$p['title'];?></a></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <form class="dc-new" action="<?=$base;?>edit/" method="get" data-dc-new="<?=$base;?>edit/">
    <label for="dc-new-name" class="tk-muted"><?=i18n('New page');?></label>
    <div class="dc-new-row">
      <input type="text" id="dc-new-name" name="page" placeholder="<?=i18n('PageName');?>" pattern="([A-Z][a-z]+){2,}" title="<?=i18n('Two words or more, each one with a capital letter, without spaces: InstallGuide.');?>" required="required" spellcheck="false" />
      <button type="submit" class="tk-btn tk-btn-small" aria-label="<?=i18n('Create the page');?>" title="<?=i18n('Create the page');?>"><i class="fas fa-plus"></i></button>
    </div>
  </form>
</section>

<?php if (count($recent) > 0): ?>
  <section class="tk-card">
    <h2><i class="fas fa-history"></i><?=i18n('Recent changes');?></h2>
    <ul class="dc-recent">
      <?php foreach ($recent as $r): ?>
        <li>
          <a href="<?=$r['url'];?>"><?=$r['title'];?></a>
          <?php if ($r['log'] !== ''): ?><span class="dc-recent-log"><?=$r['log'];?></span><?php endif; ?>
          <span class="tk-muted"><?=$r['author'];?> · <span title="<?=$r['date'];?>"><?=$r['date_rel'];?></span></span>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="dc-feeds">
      <a href="rss/project/<?=$_dbname;?>/doc"><i class="fas fa-rss"></i><?=i18n('RSS');?></a>
      <a href="atom/project/<?=$_dbname;?>/doc"><i class="fas fa-rss-square"></i><?=i18n('Atom');?></a>
    </div>
  </section>
<?php endif; ?>
