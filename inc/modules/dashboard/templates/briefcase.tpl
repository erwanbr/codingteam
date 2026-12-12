<?php require_once(CT_BASEDIR.'/inc/modules/dashboard/nav.php'); ?>
<?php $pm_used = (($quota > 0) ? min(100, round($size / $quota * 100)) : 0); ?>
<div class="tk adm pm">
  <?=pm_crumbs($dbname, $prjname, i18n('Briefcase'));?>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Briefcase');?></h1>
      <p><?=i18n('This is a project briefcase to upload files for this project. Files can be used anywhere (eg: documentation).');?></p>
    </div>
  </header>

  <?php if (is_string($form_error)): ?>
    <div class="adm-notice adm-notice-error" role="alert"><i class="fas fa-exclamation-circle"></i><span><?=$form_error;?></span></div>
  <?php endif; ?>

  <div class="tk-layout">
    <div class="tk-main">
      <form action="<?=getURLByTags($this->page);?>" method="post" enctype="multipart/form-data" class="tk-card pm-add">
        <h2><i class="fas fa-cloud-upload-alt"></i><?=i18n('Upload a file');?></h2>
        <div class="pm-upload">
          <label class="pm-drop">
            <i class="fas fa-file-upload"></i>
            <span data-pm-file><?=i18n('Choose a file');?></span>
            <input name="file_upload" type="file" required="required" />
          </label>
          <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-upload"></i><?=i18n('Upload');?></button>
        </div>
        <div class="pm-quota">
          <span class="pm-quota-bar"><span style="width: <?=$pm_used;?>%;"></span></span>
          <small><?=i18n('You are using <strong>%(s)d</strong> Mo on <strong>%(q)d</strong> Mo (%(f)d files).', array('s' => $size, 'q' => $quota, 'f' => $nb));?></small>
        </div>
      </form>

      <section class="tk-card">
        <h2><i class="fas fa-briefcase"></i><?=i18n('Files');?><span class="tk-count"><?=sizeof($files);?></span></h2>
        <?php if ($files): ?>
          <ul class="adm-filelist">
            <?php foreach ($files as $file): ?>
              <li>
                <i class="far fa-file adm-file-icon"></i>
                <a href="<?=$file[2];?>" class="adm-file-name"><?=$file[1];?></a>
                <span class="adm-file-size"><?=$file[0];?></span>
                <span class="adm-file-actions">
                  <button type="button" class="ms-icon-btn" title="<?=i18n('Copy the address');?>" aria-label="<?=i18n('Copy the address');?>" data-pm-copy="<?=$file[2];?>"><i class="far fa-copy"></i></button>
                  <a class="ms-icon-btn" href="<?=$file[2];?>" download="" title="<?=i18n('Download');?>" aria-label="<?=i18n('Download');?>"><i class="fas fa-download"></i></a>
                  <form action="<?=getURLbyTags($this->page);?>" method="post" onsubmit="return confirm('<?=i18n('Do you really want to delete this file?');?>');">
                    <input type="hidden" name="delete-file" value="<?=$file[1];?>" />
                    <button type="submit" class="ms-icon-btn adm-danger" title="<?=i18n('Delete');?>" aria-label="<?=i18n('Delete');?>"><i class="far fa-trash-alt"></i></button>
                  </form>
                </span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <div class="tk-empty"><i class="fas fa-briefcase"></i><p><?=i18n('The briefcase is empty.');?></p></div>
        <?php endif; ?>
      </section>
    </div>

    <aside class="tk-side">
      <?=pm_side_nav($dbname, $prjname, 'briefcase');?>
    </aside>
  </div>
</div>

<script type="text/javascript">
//<![CDATA[
document.querySelectorAll('label.pm-drop input[type=file]').forEach(function (input) {
  input.addEventListener('change', function () {
    var label = input.parentNode.querySelector('[data-pm-file]');
    if (input.files.length)
      label.textContent = input.files[0].name;
  });
});
document.querySelectorAll('[data-pm-copy]').forEach(function (button) {
  button.addEventListener('click', function () {
    var url = new URL(button.getAttribute('data-pm-copy'), document.baseURI).href;
    navigator.clipboard.writeText(url).then(function () {
      button.querySelector('i').className = 'fas fa-check';
      setTimeout(function () { button.querySelector('i').className = 'far fa-copy'; }, 1500);
    });
  });
});
//]]>
</script>
