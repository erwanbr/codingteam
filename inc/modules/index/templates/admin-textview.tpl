<?php require_once(CT_BASEDIR.'/inc/modules/admin/nav.php'); ?>
<div class="tk adm fm">
  <?=admin_crumbs($doc_name);?>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=$doc_name;?></h1>
      <p><?=$doc_desc;?></p>
      <?php if ($doc_date !== ''): ?>
        <p class="adm-meta"><i class="far fa-clock"></i><?=$doc_date;?><?php if ($doc_author !== ''): ?> · <a href="users/show/<?=$doc_author;?>">@<?=$doc_author;?></a><?php endif; ?></p>
      <?php endif; ?>
    </div>
    <div class="tk-head-actions">
      <a class="tk-btn" href="<?=$doc_url;?>"><i class="fas fa-external-link-alt"></i><?=i18n('See the page');?></a>
    </div>
  </header>

  <?php if (is_string($form_finalize)): ?>
    <div class="adm-notice adm-notice-ok" role="status"><i class="fas fa-check-circle"></i><span><?=$form_finalize;?> <a href="<?=$doc_url;?>"><?=i18n('See the page');?></a></span></div>
  <?php endif; ?>

  <?php if (is_string($form_error)): ?>
    <div class="adm-notice adm-notice-error" role="alert"><i class="fas fa-exclamation-circle"></i><span><?=$form_error;?></span></div>
  <?php endif; ?>

  <div class="tk-layout">
    <form action="<?=getURLbyTags($this->page);?>" method="post" id="form" class="tk-main">
      <input type="hidden" name="adminmodule" value="index" />
      <input type="hidden" name="formid" value="about" />

      <?php if (is_string($form_previsualise)): ?>
        <section class="tk-card adm-preview">
          <h2><i class="far fa-eye"></i><?=i18n('Preview');?><span class="adm-pill adm-pill-warn"><?=i18n('Not saved yet');?></span></h2>
          <h3 class="adm-preview-title"><?=$form_title;?></h3>
          <div class="usertextcontent"><?=$content;?></div>
        </section>
      <?php endif; ?>

      <section class="tk-card">
        <label class="fm-field">
          <span class="fm-label"><?=i18n('Title');?></span>
          <input type="text" maxlength="255" name="title" value="<?=$form_title;?>" required="required" />
        </label>
        <div class="fm-field adm-editor">
          <span class="fm-label"><?=i18n('Content');?></span>
          <?=$textview;?>
        </div>
      </section>

      <div class="fm-actions">
        <p><?=i18n('Written in Markdown. The page is updated for everybody as soon as it is saved.');?></p>
        <button type="submit" name="previsualise" value="1" class="tk-btn"><i class="far fa-eye"></i><?=i18n('Preview');?></button>
        <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-check"></i><?=i18n('Save the page');?></button>
      </div>
    </form>

    <aside class="tk-side">
      <?=admin_side_nav($this->page, $this->ct_db);?>
    </aside>
  </div>
</div>
