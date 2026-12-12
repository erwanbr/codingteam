<?php require_once(CT_BASEDIR.'/inc/modules/admin/nav.php'); ?>
<div class="tk adm">
  <?=admin_crumbs();?>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Administration');?></h1>
      <p><?=i18n('Settings, members and maintenance of the whole forge.');?></p>
    </div>
  </header>

  <?php if ($cleared !== ''): ?>
    <div class="adm-notice adm-notice-ok" role="status"><i class="fas fa-check-circle"></i><span><?=i18n('The cache has been cleared.');?></span></div>
  <?php endif; ?>

  <div class="tk-layout">
    <div class="tk-main">

      <div class="adm-stats">
        <a href="admin/users/manage" class="adm-stat">
          <i class="fas fa-users"></i>
          <strong><?=i18nNumber($nb_members, $this->lang);?></strong>
          <span><?=i18n('Members');?></span>
        </a>
        <a href="index" class="adm-stat">
          <i class="fas fa-folder"></i>
          <strong><?=i18nNumber($nb_projects, $this->lang);?></strong>
          <span><?=i18n('Projects');?></span>
        </a>
        <a href="teams" class="adm-stat">
          <i class="fas fa-user-friends"></i>
          <strong><?=i18nNumber($nb_teams, $this->lang);?></strong>
          <span><?=i18n('Teams');?></span>
        </a>
        <a href="admin/projects/validate" class="adm-stat<?=(($nb_waiting > 0) ? ' adm-stat-warn' : '');?>">
          <i class="fas fa-hourglass-half"></i>
          <strong><?=i18nNumber($nb_waiting, $this->lang);?></strong>
          <span><?=i18n('Projects to validate');?></span>
        </a>
      </div>

      <section class="tk-card">
        <h2><i class="fas fa-broom"></i><?=i18n('Maintenance');?></h2>
        <p class="adm-lead"><?=i18n('You can clear the cache to force views to be regenerated and avoid potential problems.');?></p>
        <div class="adm-rows">
          <?php foreach ($caches as $cache): ?>
            <form action="<?=getURLbyTags($this->page);?>" method="post" class="adm-row">
              <span class="adm-row-icon"><i class="<?=$cache[4];?>"></i></span>
              <span class="adm-row-text">
                <strong><?=$cache[1];?></strong>
                <small><?=$cache[2];?></small>
              </span>
              <span class="adm-pill"><?=(($cache[3] == 1) ? i18n('1 file') : i18n('%(nb)s files', array('nb' => i18nNumber($cache[3], $this->lang))));?></span>
              <input type="hidden" name="action" value="<?=$cache[0];?>" />
              <button type="submit" class="tk-btn tk-btn-small"<?=(($cache[3] == 0) ? ' disabled="disabled"' : '');?>><i class="fas fa-eraser"></i><?=i18n('Clear');?></button>
            </form>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="tk-card">
        <h2><i class="fas fa-server"></i><?=i18n('Server');?></h2>
        <dl class="adm-facts">
          <div><dt><?=i18n('CodingTeam version');?></dt><dd><code><?=$version;?></code></dd></div>
          <div><dt><?=i18n('PHP version');?></dt><dd><code><?=$php_version;?></code></dd></div>
          <div><dt><?=i18n('Base URL');?></dt><dd><a href="<?=CT_BASEURL;?>"><?=CT_BASEURL;?></a></dd></div>
          <div><dt><?=i18n('Base directory');?></dt><dd><code><?=CT_BASEDIR;?></code></dd></div>
          <?php if (trim(strip_tags($server)) !== ''): ?>
            <div><dt><?=i18n('Server identification');?></dt><dd><?=trim(strip_tags($server));?></dd></div>
          <?php endif; ?>
        </dl>
      </section>

    </div>

    <aside class="tk-side">
      <?=admin_side_nav($this->page, $this->ct_db);?>
    </aside>
  </div>
</div>
