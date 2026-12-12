<?php require_once(CT_BASEDIR.'/inc/modules/dashboard/nav.php'); ?>
<div class="tk adm pm">
  <?=pm_crumbs($dbname, $prjname, i18n('Versions, milestones'));?>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Versions, milestones');?></h1>
      <p><?=i18n('Versions and milestones have to be created in order to add versioned content on your project (releases, screenshots…).');?></p>
    </div>
  </header>

  <?php if (is_string($form_error)): ?>
    <div class="adm-notice adm-notice-error" role="alert"><i class="fas fa-exclamation-circle"></i><span><?=$form_error;?></span></div>
  <?php endif; ?>

  <div class="tk-layout">
    <div class="tk-main">
      <form action="<?=getURLbyTags($this->page);?>" method="post" class="tk-card pm-add">
        <h2><i class="fas fa-plus"></i><?=i18n('Add a version');?></h2>
        <div class="pm-add-row">
          <label class="fm-field">
            <span class="fm-label"><?=i18n('Version');?></span>
            <input type="text" name="version" maxlength="15" required="required" pattern="[0-9A-Za-z._\-]+" placeholder="1.2.0" class="adm-input" />
          </label>
          <label class="fm-field">
            <span class="fm-label"><?=i18n('Status');?></span>
            <select name="status" class="adm-input">
              <?php foreach ($available_status as $key => $value): ?>
                <option value="<?=$key;?>"><?=$value;?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-plus"></i><?=i18n('Add this version');?></button>
        </div>
        <small class="fm-hint"><?=i18n('Letters, digits, dots, dashes and underscores only.');?></small>
      </form>

      <section class="tk-card">
        <h2><i class="fas fa-flag"></i><?=i18n('Current versions');?><?php if ($has_versions): ?><span class="tk-count"><?=count($adm_versions);?></span><?php endif; ?></h2>
        <?php if ($has_versions): ?>
          <p class="pm-lead"><?=i18n('The position orders the versions in the lists: the highest comes first.');?></p>
          <div class="adm-rows pm-versions">
            <?php foreach ($adm_versions as $version): ?>
              <form action="<?=getURLbyTags($this->page);?>" method="post" class="adm-row pm-version" data-pm-row="1">
                <input type="hidden" name="version-currentname" value="<?=$version['version'];?>" />
                <span class="pm-version-name"><i class="fas fa-tag"></i><?=$version['version'];?></span>
                <select name="status" class="adm-input" aria-label="<?=i18n('Status');?>">
                  <?php foreach ($available_status as $key => $value): ?>
                    <option value="<?=$key;?>"<?=(($key == $version['status']) ? ' selected="selected"' : '');?>><?=$value;?></option>
                  <?php endforeach; ?>
                </select>
                <input type="number" name="posid" value="<?=$version['posid'];?>" class="adm-input pm-posid" aria-label="<?=i18n('Position');?>" title="<?=i18n('Position');?>" />
                <button type="submit" class="tk-btn tk-btn-small" disabled="disabled"><?=i18n('Save');?></button>
                <button type="submit" name="delete" value="1" class="ms-icon-btn adm-danger" title="<?=i18n('Delete');?>" aria-label="<?=i18n('Delete');?>"
                  onclick="return confirm('<?=i18n('Do you really want to delete this version?\n'.
                  'In CodingTeam, a lot of content depends on a version, so, if you delete a linked version, '.
                  'some of your content will be broken.');?>');"><i class="far fa-trash-alt"></i></button>
              </form>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="tk-empty"><i class="fas fa-flag"></i><p><?=i18n('No version yet. Add the first one above.');?></p></div>
        <?php endif; ?>
      </section>
    </div>

    <aside class="tk-side">
      <?=pm_side_nav($dbname, $prjname, 'versions');?>
    </aside>
  </div>
</div>

<script type="text/javascript">
//<![CDATA[
// Save is offered once a row has changed
document.querySelectorAll('form[data-pm-row]').forEach(function (form) {
  var button = form.querySelector('button.tk-btn');
  form.addEventListener('input', function () {
    button.disabled = false;
    button.classList.add('tk-btn-primary');
  });
});
//]]>
</script>
