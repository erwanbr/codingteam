<?php
// Header of the code browser: title, history, clone and the path.
// Variables: $base, $dbname, $mode, $crumbs, $url_path, $rev, $rev_short,
// $linkr, $_scm_type, $_scm_url, $_scm_clone.
$cb_linkr = (in_array($mode, array('explore'))) ? $linkr : '';
?>
<div class="cb-header">
  <h1><?=i18n('Browse the code');?></h1>
  <div class="cb-actions">
    <a class="cb-btn<?=(($mode == 'log') ? ' cb-btn-current' : '');?>" href="<?=$base;?>/log<?=$url_path;?>"><i class="fas fa-history fa-fw"></i><?=i18n('History');?></a>
    <details class="cb-clone">
      <summary class="cb-btn cb-btn-primary"><i class="fas fa-code fa-fw"></i><?=i18n('Clone');?><i class="fas fa-caret-down"></i></summary>
      <div class="cb-clone-panel">
        <strong><i class="fas fa-terminal fa-fw"></i><?=i18n('Clone with %(scm)s', array('scm' => $_scm_type));?></strong>
        <div class="cb-copy">
          <input type="text" value="<?=$_scm_url;?>" readonly="readonly" aria-label="<?=i18n('Repository URL');?>" />
          <button type="button" class="cb-btn cb-copy-btn" data-copy="<?=$_scm_url;?>" title="<?=i18n('Copy');?>" aria-label="<?=i18n('Copy');?>"><i class="fas fa-copy"></i></button>
        </div>
        <div class="cb-copy">
          <code><?=$_scm_clone;?></code>
          <button type="button" class="cb-btn cb-copy-btn" data-copy="<?=$_scm_clone;?>" title="<?=i18n('Copy');?>" aria-label="<?=i18n('Copy');?>"><i class="fas fa-copy"></i></button>
        </div>
      </div>
    </details>
  </div>
</div>

<div class="cb-bar">
  <nav class="cb-crumbs" aria-label="<?=i18n('Path');?>">
    <a href="<?=$base;?><?=$cb_linkr;?>" class="cb-crumb-root"><i class="fas fa-code-branch fa-fw"></i><?=$dbname;?></a>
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
      <input type="text" id="cb-rev-input" name="rev" value="<?=$rev_short;?>" placeholder="<?=i18n('Latest');?>" size="8" />
      <button type="submit" class="cb-btn" title="<?=i18n('Change revision');?>" aria-label="<?=i18n('Change revision');?>"><i class="fas fa-arrow-right"></i></button>
      <?php if ($rev): ?>
        <a class="cb-btn" href="<?=$base;?><?=$url_path;?>" title="<?=i18n('Back to the latest revision');?>" aria-label="<?=i18n('Back to the latest revision');?>"><i class="fas fa-times"></i></a>
      <?php endif; ?>
    </form>
  <?php endif; ?>
</div>
