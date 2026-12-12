<?php require_once(CT_BASEDIR.'/inc/modules/dashboard/nav.php'); ?>
<?php $pm_tone = array('planned' => 'blue', 'development' => 'blue', 'testing' => 'warn', 'alpha' => 'warn', 'beta' => 'warn', 'stable' => 'on', 'abandonned' => 'off'); ?>
<div class="tk adm pm">
  <?=pm_crumbs($dbname, $prjname, i18n('Screenshots'));?>
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Screenshots');?></h1>
      <p><?=i18n('Pictures of the project, shown on its page.');?></p>
    </div>
  </header>

  <?php if (isset($form_error) && is_string($form_error)): ?>
    <div class="adm-notice adm-notice-error" role="alert"><i class="fas fa-exclamation-circle"></i><span><?=$form_error;?></span></div>
  <?php endif; ?>
  <?php if (isset($form_info) && is_string($form_info)): ?>
    <div class="adm-notice adm-notice-ok" role="status"><i class="fas fa-check-circle"></i><span><?=$form_info;?></span></div>
  <?php endif; ?>

  <div class="tk-layout">
    <div class="tk-main">
      <?php if (!$has_versions): ?>
        <div class="adm-notice adm-notice-warn"><i class="fas fa-flag"></i>
          <span><?=trim(i18n(' This project has no version. You could not add a screenshot! '));?>
            <a href="dashboard/versions/<?=$dbname;?>"><?=i18n('Add a version');?></a></span>
        </div>
      <?php else: ?>
      <section class="tk-card">
        <h2><i class="fas fa-image"></i><?=i18n('Pictures');?><span class="tk-count"><?=count($screenshots);?></span></h2>
        <?php if ($screenshots): ?>
          <div class="pm-shots">
            <?php foreach ($screenshots as $v): ?>
              <figure class="pm-shot">
                <a href="<?=$v['image'];?>"><img src="<?=$v['image'];?>" alt="<?=$v['name'];?>" loading="lazy" /></a>
                <figcaption>
                  <strong><?=$v['name'];?></strong>
                  <span class="adm-pill adm-pill-<?=$pm_tone[$v['status']];?>"><i class="fas fa-tag"></i><?=$v['version'];?></span>
                  <form action="<?=getURLbyTags($this->page);?>" method="post" onsubmit="return confirm('<?=i18n('Do you really want to delete this screenshot?');?>');">
                    <input type="hidden" name="id" value="<?=$v['id'];?>" />
                    <input type="hidden" name="delete-screenshot" value="valid" />
                    <button type="submit" class="ms-icon-btn adm-danger" title="<?=i18n('Delete');?>" aria-label="<?=i18n('Delete');?>"><i class="far fa-trash-alt"></i></button>
                  </form>
                </figcaption>
              </figure>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="tk-empty"><i class="fas fa-image"></i><p><?=i18n('No picture yet.');?></p></div>
        <?php endif; ?>
      </section>

        <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data" class="tk-card pm-add">
          <h2><i class="fas fa-plus"></i><?=i18n('Add a screenshot');?></h2>
          <div class="pm-grid2">
            <label class="fm-field">
              <span class="fm-label"><?=i18n('Name');?></span>
              <input type="text" name="name" required="required" class="adm-input" placeholder="<?=i18n('Main window');?>" />
            </label>
            <label class="fm-field">
              <span class="fm-label"><?=i18n('Version');?></span>
              <select name="version" class="adm-input">
                <?php foreach ($versions as $key => $value): ?>
                  <option value="<?=$key;?>"><?=$value;?></option>
                <?php endforeach; ?>
              </select>
            </label>
          </div>
          <div class="fm-field pm-source" data-pm-source="1">
            <span class="fm-label"><?=i18n('Picture');?></span>
            <span class="pm-seg">
              <label><input type="radio" name="file" value="upload" checked="checked" /><span><i class="fas fa-upload"></i> <?=i18n('Upload a file');?></span></label>
              <label><input type="radio" name="file" value="url" /><span><i class="fas fa-link"></i> <?=i18n('Link to a file');?></span></label>
            </span>
            <label class="pm-drop" data-pm-for="upload">
              <i class="fas fa-file-image"></i>
              <span data-pm-file><?=i18n('Choose a picture');?></span>
              <input name="file_upload" type="file" accept="image/*" />
            </label>
            <input name="file_url" type="url" class="adm-input" data-pm-for="url" placeholder="https://" />
          </div>
          <div class="fm-actions">
            <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-check"></i><?=i18n('Add this picture');?></button>
          </div>
        </form>
      <?php endif; ?>
    </div>

    <aside class="tk-side">
      <?=pm_side_nav($dbname, $prjname, 'screenshots');?>
    </aside>
  </div>
</div>

<script type="text/javascript">
//<![CDATA[
document.querySelectorAll('[data-pm-source]').forEach(function (box) {
  var sync = function () {
    var checked = box.querySelector('input[name=file]:checked');
    box.querySelectorAll('[data-pm-for]').forEach(function (field) {
      field.hidden = (!checked || field.getAttribute('data-pm-for') != checked.value);
    });
  };
  box.querySelectorAll('input[name=file]').forEach(function (r) { r.addEventListener('change', sync); });
  sync();
});
document.querySelectorAll('label.pm-drop input[type=file]').forEach(function (input) {
  input.addEventListener('change', function () {
    if (input.files.length)
      input.parentNode.querySelector('[data-pm-file]').textContent = input.files[0].name;
  });
});
//]]>
</script>
