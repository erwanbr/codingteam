<?php include(__DIR__.'/browse-header.tpl'); ?>

<div class="cb-box cb-box-commit">
  <?php include(__DIR__.'/browse-commit.tpl'); ?>
</div>

<div class="cb-box cb-file<?=(($preview) ? ' cb-has-preview' : '');?>">
  <?php if ($preview): ?>
    <input type="radio" name="cb-view" id="cb-view-preview" class="cb-view-input" checked="checked" />
    <input type="radio" name="cb-view" id="cb-view-code" class="cb-view-input" />
  <?php endif; ?>
  <div class="cb-file-head">
    <?php if ($preview): ?>
      <div class="cb-tabs" role="tablist">
        <label for="cb-view-preview" class="cb-tab cb-tab-preview"><i class="fas fa-eye fa-fw"></i><?=i18n('Preview');?></label>
        <label for="cb-view-code" class="cb-tab cb-tab-code"><i class="fas fa-code fa-fw"></i><?=i18n('Code');?></label>
      </div>
    <?php endif; ?>
    <span class="cb-file-name"><i class="fas fa-file fa-fw"></i><?=$name;?></span>
    <span class="cb-file-meta text_minus">
      <?php if (!$is_binary): ?>
        <?=(($lines == 1) ? i18n('1 line') : i18n('%(nb)d lines', array('nb' => $lines)));?> ·
      <?php endif; ?>
      <?=$size;?>
    </span>
    <span class="cb-file-actions">
      <?php if (!$is_binary): ?>
        <button type="button" class="cb-btn cb-copy-btn" data-copy-target="cb-source" title="<?=i18n('Copy the content');?>" aria-label="<?=i18n('Copy the content');?>"><i class="fas fa-copy"></i></button>
      <?php endif; ?>
      <a class="cb-btn" href="<?=$log;?>" title="<?=i18n('History');?>" aria-label="<?=i18n('History');?>"><i class="fas fa-history"></i></a>
      <a class="cb-btn" href="<?=$download;?>" title="<?=i18n('Download this file');?>" aria-label="<?=i18n('Download this file');?>"><i class="fas fa-download"></i></a>
    </span>
  </div>

  <?php if ($is_binary): ?>
    <div class="cb-binary">
      <?php if ($image): ?>
        <img src="<?=$image;?>" alt="<?=$name;?>" />
      <?php else: ?>
        <p><i class="fas fa-file-download"></i><?=i18n('This is a binary file: %(link)s', array('link' => '<a href="'.$download.'">'.i18n('click here to download it.').'</a>'));?></p>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <?php if ($preview): ?>
      <div class="cb-preview readme_content usertextcontent"><?=$preview;?></div>
    <?php endif; ?>
    <div class="cb-source" id="cb-source"><?=$code;?></div>
  <?php endif; ?>
</div>
