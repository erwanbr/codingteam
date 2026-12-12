<?php require_once(CT_BASEDIR.'/inc/modules/dashboard/nav.php'); ?>
<?php
  $pm_edit = ($_view != 'default');
  $pm_tone = array('planned' => 'blue', 'development' => 'blue', 'testing' => 'warn', 'alpha' => 'warn', 'beta' => 'warn', 'stable' => 'on', 'abandonned' => 'off');
  if ($pm_edit)
    $pm_versions = $versions;
  elseif ($add_down)
    $pm_versions = $add_down_array;
  else
    $pm_versions = array();
?>
<div class="tk adm pm">
  <?php if ($pm_edit): ?>
    <nav class="tk-crumbs">
      <a href="dashboard"><?=i18n('Dashboard');?></a><span class="tk-crumbs-sep">/</span>
      <a href="dashboard/edit/<?=$dbname;?>"><?=$prjname;?></a><span class="tk-crumbs-sep">/</span>
      <a href="dashboard/downloads/<?=$dbname;?>"><?=i18n('Downloads');?></a><span class="tk-crumbs-sep">/</span>
      <span><?=$name;?></span>
    </nav>
    <header class="tk-head">
      <div class="tk-head-title">
        <h1><?=i18n('Edit %(name)s', array('name' => $name));?></h1>
      </div>
      <div class="tk-head-actions">
        <a class="tk-btn" href="dashboard/downloads/<?=$dbname;?>"><i class="fas fa-arrow-left"></i><?=i18n('All the downloads');?></a>
      </div>
    </header>
  <?php else: ?>
    <?=pm_crumbs($dbname, $prjname, i18n('Downloads'));?>
    <header class="tk-head">
      <div class="tk-head-title">
        <h1><?=i18n('Downloads');?></h1>
        <p><?=i18n('The files people can download, by version.');?></p>
      </div>
      <div class="tk-head-actions">
        <a class="tk-btn" href="project/<?=$dbname;?>/download"><i class="fas fa-external-link-alt"></i><?=i18n('See the downloads page');?></a>
      </div>
    </header>
  <?php endif; ?>

  <?php if (is_string($form_error)): ?>
    <div class="adm-notice adm-notice-error" role="alert"><i class="fas fa-exclamation-circle"></i><span><?=$form_error;?></span></div>
  <?php endif; ?>
  <?php if (is_string($form_info)): ?>
    <div class="adm-notice adm-notice-ok" role="status"><i class="fas fa-check-circle"></i><span><?=$form_info;?></span></div>
  <?php endif; ?>

  <div class="tk-layout">
    <div class="tk-main">
      <?php if (!$pm_edit && $add_down): ?>
        <section class="tk-card">
          <h2><i class="fas fa-download"></i><?=i18n('Files');?><span class="tk-count"><?=count($all_versions_array);?></span></h2>
          <?php if ($all_versions_array): ?>
            <div class="adm-rows">
              <?php foreach ($all_versions_array as $v): ?>
                <div class="adm-row pm-download">
                  <span class="adm-module-icon"><i class="far fa-file-archive"></i></span>
                  <span class="pm-feature-text">
                    <a href="<?=$v['url'];?>"><strong><?=$v['title'];?></strong></a>
                    <?php if ($v['text'] !== ''): ?><small><?=$v['text'];?></small><?php endif; ?>
                  </span>
                  <span class="adm-pill adm-pill-<?=$pm_tone[$v['status']];?>" title="<?=$v['status_label'];?>"><i class="fas fa-tag"></i><?=$v['version'];?></span>
                  <span class="pm-download-count" title="<?=i18n('Downloads');?>"><i class="fas fa-arrow-down"></i><?=$v['number'];?></span>
                  <span class="pm-admin-actions">
                    <a class="ms-icon-btn" href="dashboard/downloads/<?=$dbname;?>/?edit=<?=$v['id'];?>" title="<?=i18n('Edit');?>" aria-label="<?=i18n('Edit');?>"><i class="fas fa-pen"></i></a>
                    <form action="<?=getURLbyTags($this->page);?>" method="post" onsubmit="return confirm('<?=i18n('Do you really want to delete this donwload?');?>');">
                      <input type="hidden" name="downid" value="<?=$v['id'];?>" />
                      <input type="hidden" name="delete" value="1" />
                      <button type="submit" class="ms-icon-btn adm-danger" title="<?=i18n('Delete');?>" aria-label="<?=i18n('Delete');?>"><i class="far fa-trash-alt"></i></button>
                    </form>
                  </span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="tk-empty"><i class="fas fa-download"></i><p><?=i18n('No file to download yet.');?></p></div>
          <?php endif; ?>
        </section>
      <?php endif; ?>

      <?php if (!$pm_edit && !$add_down): ?>
        <div class="adm-notice adm-notice-warn"><i class="fas fa-flag"></i>
          <span><?=i18n('This project has no version. You could not add a file!');?>
            <a href="dashboard/versions/<?=$dbname;?>"><?=i18n('Add a version');?></a></span>
        </div>
      <?php else: ?>
        <form action="<?=($pm_edit ? '' : getURLbyTags($this->page));?>" method="post" enctype="multipart/form-data" class="tk-card pm-add">
          <?php if ($pm_edit): ?><input type="hidden" name="edit" value="TRUE" /><?php endif; ?>
          <h2><i class="fas <?=($pm_edit ? 'fa-pen' : 'fa-plus');?>"></i><?=($pm_edit ? i18n('Details of the file') : i18n('Add a file to download'));?></h2>
          <div class="pm-grid2">
            <label class="fm-field">
              <span class="fm-label"><?=i18n('Name');?></span>
              <input type="text" name="filename" class="adm-input" value="<?=($pm_edit ? $name : '');?>" placeholder="<?=i18n('Source code');?>"<?=($pm_edit ? ' required="required"' : '');?> />
            </label>
            <label class="fm-field">
              <span class="fm-label"><?=i18n('Version');?></span>
              <select name="version" class="adm-input">
                <?php foreach ($pm_versions as $key => $value): ?>
                  <option value="<?=$key;?>"<?=(($pm_edit && $key == $version) ? ' selected="selected"' : '');?>><?=$value;?></option>
                <?php endforeach; ?>
              </select>
            </label>
          </div>
          <label class="fm-field">
            <span class="fm-label"><?=i18n('Description');?> <em><?=i18n('optional');?></em></span>
            <input type="text" name="description" class="adm-input" value="<?=($pm_edit ? $text : '');?>" placeholder="<?=i18n('One line on what this file is for');?>" />
          </label>

          <div class="fm-field pm-source" data-pm-source="1">
            <span class="fm-label"><?=i18n('File');?></span>
            <span class="pm-seg">
              <?php if ($pm_edit): ?>
                <label><input type="radio" name="file" value="nochange" checked="checked" /><span><i class="fas fa-check"></i> <?=i18n('Keep the current file');?></span></label>
              <?php endif; ?>
              <label><input type="radio" name="file" value="upload"<?=($pm_edit ? '' : ' checked="checked"');?> /><span><i class="fas fa-upload"></i> <?=i18n('Upload a file');?></span></label>
              <label><input type="radio" name="file" value="url" /><span><i class="fas fa-link"></i> <?=i18n('Link to a file');?></span></label>
            </span>
            <label class="pm-drop" data-pm-for="upload">
              <i class="fas fa-file-upload"></i>
              <span data-pm-file><?=i18n('Choose a file');?></span>
              <input name="file_upload" type="file" />
            </label>
            <input name="file_url" type="url" class="adm-input" data-pm-for="url" placeholder="https://" />
          </div>

          <div class="fm-actions">
            <?php if ($pm_edit): ?><a class="tk-btn" href="dashboard/downloads/<?=$dbname;?>"><?=i18n('Cancel');?></a><?php endif; ?>
            <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-check"></i><?=($pm_edit ? i18n('Edit this file') : i18n('Add this file'));?></button>
          </div>
        </form>
      <?php endif; ?>
    </div>

    <aside class="tk-side">
      <?=pm_side_nav($dbname, $prjname, 'downloads');?>
    </aside>
  </div>
</div>

<script type="text/javascript">
//<![CDATA[
// Show the field of the chosen source only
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
