<?php require_once(CT_BASEDIR.'/inc/modules/admin/nav.php'); ?>
<?php $adm_on = 0; foreach ($module_views as $v) if ($v['is_active']) $adm_on++; ?>
<div class="tk adm">
  <?=admin_crumbs($module_name, array('admin/admin/modules', i18n('Modules')));?>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=$module_name;?>
        <?php if ($module_active): ?>
          <span class="adm-pill adm-pill-on"><i class="fas fa-circle"></i><?=i18n('Active');?></span>
        <?php else: ?>
          <span class="adm-pill adm-pill-off"><i class="far fa-circle"></i><?=i18n('Disabled');?></span>
        <?php endif; ?>
      </h1>
      <p><?=$module_desc;?></p>
    </div>
    <div class="tk-head-actions">
      <a class="tk-btn" href="admin/admin/modules"><i class="fas fa-arrow-left"></i><?=i18n('All the modules');?></a>
    </div>
  </header>

  <div class="tk-layout">
    <div class="tk-main">
      <section class="tk-card">
        <h2><i class="far fa-window-restore"></i><?=i18n('Pages of the module');?><span class="tk-count"><?=$adm_on;?>/<?=count($module_views);?></span></h2>
        <p class="adm-lead"><?=i18n('A disabled page answers with an error, and its links disappear from the menus.');?></p>
        <div class="adm-rows">
          <?php foreach ($module_views as $view): ?>
            <div class="adm-row">
              <span class="adm-row-icon"><i class="far fa-file"></i></span>
              <span class="adm-row-text">
                <strong><code><?=$view['name'];?></code></strong>
              </span>
              <?php if ($view['name'] == 'default'): ?>
                <span class="adm-locked" title="<?=i18n('This view cannot be disabled.');?>"><i class="fas fa-lock"></i><?=i18n('Required');?></span>
              <?php elseif ($view['is_active']): ?>
                <span class="adm-pill adm-pill-on"><?=i18n('Active');?></span>
                <a class="tk-btn tk-btn-small" href="admin/admin/modules/disview/<?=$module_dir;?>/<?=$view['name'];?>"><?=i18n('Disable');?></a>
              <?php else: ?>
                <span class="adm-pill adm-pill-off"><?=i18n('Disabled');?></span>
                <a class="tk-btn tk-btn-small tk-btn-primary" href="admin/admin/modules/enview/<?=$module_dir;?>/<?=$view['name'];?>"><?=i18n('Enable');?></a>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    </div>

    <aside class="tk-side">
      <?=admin_side_nav($this->page, $this->ct_db);?>
    </aside>
  </div>
</div>
