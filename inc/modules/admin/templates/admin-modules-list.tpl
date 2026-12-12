<?php require_once(CT_BASEDIR.'/inc/modules/admin/nav.php'); ?>
<?php $adm_icons = array('admin' => 'fas fa-shield-alt', 'dashboard' => 'fas fa-stream', 'head_member' => 'fas fa-user-circle',
                         'head_search' => 'fas fa-search', 'index' => 'fas fa-home', 'paste' => 'fas fa-code',
                         'project' => 'fas fa-folder-open', 'projects' => 'fas fa-folder', 'search' => 'fas fa-search',
                         'teams' => 'fas fa-user-friends', 'users' => 'fas fa-users'); ?>
<?php $adm_on = 0; foreach ($modules as $m) if ($m['is_active']) $adm_on++; ?>
<div class="tk adm">
  <?=admin_crumbs(i18n('Modules'));?>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Modules');?></h1>
      <p><?=i18n('%(on)d of %(all)d modules are active. Turn off a module to hide its pages from the whole forge.', array('on' => $adm_on, 'all' => count($modules)));?></p>
    </div>
  </header>

  <div class="tk-layout">
    <div class="tk-main">
      <div class="adm-modules">
        <?php foreach ($modules as $module): ?>
          <article class="adm-module<?=(($module['is_active']) ? '' : ' adm-module-off');?>">
            <span class="adm-module-icon"><i class="<?=(isset($adm_icons[$module['mod']]) ? $adm_icons[$module['mod']] : 'fas fa-puzzle-piece');?>"></i></span>
            <div class="adm-module-text">
              <h2><a href="admin/admin/modules/confmod/<?=$module['mod'];?>"><?=$module['name'];?></a></h2>
              <p><?=$module['desc'];?></p>
            </div>
            <div class="adm-module-meta">
              <?php if ($module['is_active']): ?>
                <span class="adm-pill adm-pill-on"><i class="fas fa-circle"></i><?=i18n('Active');?></span>
              <?php else: ?>
                <span class="adm-pill adm-pill-off"><i class="far fa-circle"></i><?=i18n('Disabled');?></span>
              <?php endif; ?>
              <?php if ($module['views'] > 0): ?>
                <span class="adm-module-views"><?=i18n('%(on)d/%(all)d pages', array('on' => $module['views_on'], 'all' => $module['views']));?></span>
              <?php endif; ?>
            </div>
            <div class="adm-module-actions">
              <?php if ($module['views'] > 0): ?>
                <a class="tk-btn tk-btn-small" href="admin/admin/modules/confmod/<?=$module['mod'];?>"><i class="fas fa-sliders-h"></i><?=i18n('Pages');?></a>
              <?php endif; ?>
              <?php if ($module['locked']): ?>
                <span class="adm-locked" title="<?=i18n('This module cannot be disabled.');?>"><i class="fas fa-lock"></i><?=i18n('Required');?></span>
              <?php elseif ($module['is_active']): ?>
                <a class="tk-btn tk-btn-small" href="admin/admin/modules/dismod/<?=$module['mod'];?>"><i class="fas fa-power-off"></i><?=i18n('Disable');?></a>
              <?php else: ?>
                <a class="tk-btn tk-btn-small tk-btn-primary" href="admin/admin/modules/enmod/<?=$module['mod'];?>"><i class="fas fa-power-off"></i><?=i18n('Enable');?></a>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>

    <aside class="tk-side">
      <?=admin_side_nav($this->page, $this->ct_db);?>
    </aside>
  </div>
</div>
