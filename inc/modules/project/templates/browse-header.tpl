<?php
// Header of the code browser: title, history, clone and the path.
// Variables: $base, $dbname, $mode, $crumbs, $url_path, $rev, $rev_short,
// $linkr, $_scm_type, $_scm_url, $_scm_clone, $branch_menu.
$cb_linkr = (in_array($mode, array('explore'))) ? $linkr : '';
// The history of a Git branch follows it
$cb_log_linkr = ($_scm_type == 'Git' && in_array($mode, array('explore', 'log'))) ? $linkr : '';
?>
<div class="cb-header">
  <h1><?=i18n('Browse the code');?></h1>
  <div class="cb-actions">
    <a title="<?=i18n('History');?>" class="cb-btn<?=(($mode == 'log') ? ' cb-btn-current' : '');?>" href="<?=$base;?>/log<?=$url_path;?><?=$cb_log_linkr;?>"><i class="fas fa-history fa-fw"></i><span class="cb-btn-label"><?=i18n('History');?></span></a>
    <details class="cb-clone">
      <summary class="cb-btn cb-btn-primary"><i class="fas fa-code fa-fw"></i><?=i18n('Clone');?><i class="fas fa-caret-down"></i></summary>
      <div class="cb-clone-panel">
        <strong><i class="fas fa-terminal fa-fw"></i><?=i18n('Clone with %(scm)s', array('scm' => $_scm_type));?></strong>
        <div class="cb-copy">
          <input type="text" value="<?=$_scm_clone;?>" readonly="readonly" aria-label="<?=i18n('Repository URL');?>" />
          <button type="button" class="cb-btn cb-copy-btn" data-copy="<?=$_scm_clone;?>" title="<?=i18n('Copy');?>" aria-label="<?=i18n('Copy');?>"><i class="fas fa-copy"></i></button>
        </div>
      </div>
    </details>
  </div>
</div>

<div class="cb-bar">
  <?php if ($branch_menu): ?>
    <details class="cb-branch">
      <summary class="cb-btn" title="<?=i18n('Switch branches or tags');?>"><i class="fas <?=$branch_menu['icon'];?> fa-fw"></i><span class="cb-branch-name"><?=$branch_menu['current'];?></span><i class="fas fa-caret-down"></i></summary>
      <div class="cb-branch-panel">
        <strong><?=i18n('Switch branches or tags');?></strong>
        <?php if ($branch_menu['filter']): ?>
          <input type="search" class="cb-branch-filter" placeholder="<?=i18n('Find a branch or a tag…');?>" aria-label="<?=i18n('Find a branch or a tag…');?>" />
        <?php endif; ?>
        <div class="cb-branch-list">
          <?php foreach ($branch_menu['groups'] as $group): ?>
            <div class="cb-branch-group">
              <span class="cb-branch-title"><i class="fas <?=$group['icon'];?> fa-fw"></i><?=$group['title'];?></span>
              <ul>
                <?php foreach ($group['items'] as $item): ?>
                  <li><a href="<?=$item['url'];?>"<?=(($item['current']) ? ' class="cb-branch-current" aria-current="true"' : '');?>><i class="fas fa-check fa-fw"></i><span><?=$item['name'];?></span><?php if ($item['default']): ?><em class="cb-branch-default"><?=i18n('default');?></em><?php endif; ?></a></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </details>
  <?php endif; ?>
  <nav class="cb-crumbs" aria-label="<?=i18n('Path');?>">
    <a href="<?=$base;?><?=$cb_linkr;?>" class="cb-crumb-root"><i class="fas fa-folder-open fa-fw"></i><?=$dbname;?></a>
    <?php foreach ($crumbs as $n => $crumb): ?>
      <span class="cb-sep">/</span>
      <?php if ($n == count($crumbs) - 1): ?>
        <strong aria-current="page"><?=$crumb[0];?></strong>
        <button type="button" class="cb-copy-btn cb-copy-path" data-copy="<?=htmlspecialchars(rawurldecode(mb_substr($url_path, 1)));?>" title="<?=i18n('Copy the path');?>" aria-label="<?=i18n('Copy the path');?>"><i class="far fa-copy"></i></button>
      <?php else: ?>
        <a href="<?=$base;?><?=$crumb[1];?><?=$cb_linkr;?>"><?=$crumb[0];?></a>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>
  <?php if ($mode == 'explore'): ?>
    <form class="cb-rev" action="<?=$base;?><?=$url_path;?>/" method="get">
      <label for="cb-rev-input"><i class="fas fa-tag fa-fw"></i><span><?=i18n('Revision');?></span></label>
      <input type="text" id="cb-rev-input" name="rev" value="<?=((is_string($rev) && strpos($rev, 'refs/') === 0) ? '' : $rev_short);?>" placeholder="<?=i18n('Latest');?>" size="8" />
      <button type="submit" class="cb-btn" title="<?=i18n('Change revision');?>" aria-label="<?=i18n('Change revision');?>"><i class="fas fa-arrow-right"></i></button>
      <?php if ($rev): ?>
        <a class="cb-btn" href="<?=$base;?><?=$url_path;?>" title="<?=i18n('Back to the latest revision');?>" aria-label="<?=i18n('Back to the latest revision');?>"><i class="fas fa-times"></i></a>
      <?php endif; ?>
    </form>
  <?php endif; ?>
</div>
