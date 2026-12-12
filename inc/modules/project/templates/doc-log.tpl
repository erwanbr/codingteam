<div class="tk dc">
  <nav class="tk-crumbs">
    <a href="<?=$base;?>"><?=i18n('Documentation');?></a>
    <span class="tk-crumbs-sep">/</span>
    <a href="<?=$base.$pagename;?>"><?=$pagetitle;?></a>
    <span class="tk-crumbs-sep">/</span>
    <span><?=i18n('History');?></span>
  </nav>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('History of %(name)s', array('name' => $pagetitle));?></h1>
      <p><?=((count($log) == 1) ? i18n('1 revision') : i18n('%(nb)d revisions', array('nb' => count($log))));?> · <?=(($nb_authors == 1) ? i18n('1 author') : i18n('%(nb)d authors', array('nb' => $nb_authors)));?></p>
    </div>
    <div class="tk-head-actions">
      <a class="tk-btn" href="rss/project/<?=$_dbname;?>/doc/log/<?=$pagename;?>" title="<?=i18n('RSS');?>"><i class="fas fa-rss"></i><span class="tk-hide-sm"><?=i18n('Subscribe');?></span></a>
      <a class="tk-btn" href="<?=$base.$pagename;?>"><i class="far fa-file-alt"></i><?=i18n('See the page');?></a>
    </div>
  </header>

  <div class="tk-layout">
    <div class="tk-main">
      <form class="tk-box dc-log" data-dc-compare="<?=$base;?>diff/<?=$pagename;?>">
        <div class="tk-box-head">
          <strong><?=i18n('Revisions');?></strong>
          <?php if (count($log) > 2): ?>
            <button type="submit" class="tk-btn tk-btn-small dc-compare-btn"><i class="fas fa-exchange-alt"></i><?=i18n('Compare the selected revisions');?></button>
          <?php endif; ?>
        </div>
        <ol class="tk-list">
          <?php foreach ($log as $i => $item): ?>
            <li class="tk-row dc-rev<?=(($i == 0) ? ' dc-rev-current' : '');?>">
              <?php if (count($log) > 2): ?>
                <span class="dc-pick">
                  <input type="radio" name="old" value="<?=$item['time'];?>" aria-label="<?=i18n('Older revision');?>"<?=(($i == 1) ? ' checked="checked"' : '');?><?=(($i == 0) ? ' disabled="disabled"' : '');?> />
                  <input type="radio" name="new" value="<?=$item['time'];?>" aria-label="<?=i18n('Newer revision');?>"<?=(($i == 0) ? ' checked="checked"' : '');?><?=(($i == count($log) - 1) ? ' disabled="disabled"' : '');?> />
                </span>
              <?php endif; ?>
              <div class="dc-rev-body">
                <div class="dc-rev-top">
                  <a class="dc-rev-date" href="<?=$item['url'];?>" title="<?=$item['date'];?>"><?=$item['date_rel'];?></a>
                  <?php if ($i == 0): ?><span class="tr-state tr-state-done"><?=i18n('Current version');?></span><?php endif; ?>
                  <?php if ($item['guest']): ?><span class="dc-guest"><?=i18n('Visitor');?></span><?php endif; ?>
                </div>
                <p class="dc-rev-log"><?=(($item['log'] !== '') ? $item['log'] : '<span class="tk-muted">'.i18n('No summary').'</span>');?></p>
                <div class="dc-rev-meta"><?=$item['author'];?><span class="dc-delta <?=(($item['delta'] > 0) ? 'dc-delta-plus' : (($item['delta'] < 0) ? 'dc-delta-minus' : ''));?>"><?=(($item['delta'] > 0) ? '+' : (($item['delta'] < 0) ? '−' : '±')).i18nNumber(abs($item['delta']), $ui_lang);?></span></div>
              </div>
              <div class="dc-rev-actions">
                <?php if ($item['diff']): ?><a class="tk-btn tk-btn-small" href="<?=$item['diff'];?>" title="<?=i18n('Compare with the previous revision');?>"><i class="fas fa-exchange-alt"></i><span class="tk-hide-sm"><?=i18n('Changes');?></span></a><?php endif; ?>
                <a class="tk-btn tk-btn-small" href="<?=$item['url'];?>" title="<?=i18n('See this revision');?>" aria-label="<?=i18n('See this revision');?>"><i class="far fa-eye"></i></a>
              </div>
            </li>
          <?php endforeach; ?>
        </ol>
      </form>
    </div>
    <aside class="tk-side">
      <?php include(__DIR__.'/doc-side.php'); ?>
    </aside>
  </div>
</div>
