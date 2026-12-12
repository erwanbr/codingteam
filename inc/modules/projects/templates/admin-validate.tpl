<?php require_once(CT_BASEDIR.'/inc/modules/admin/nav.php'); ?>
<div class="tk adm">
  <?=admin_crumbs(i18n('Projects to validate'));?>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Projects to validate');?></h1>
      <p><?=(($projects_waiting) ? ((count($projects) == 1) ? i18n('One project waits for your approval.') : i18n('%(nb)d projects wait for your approval.', array('nb' => count($projects)))).' ' : '');?><?=i18n('Validating a project creates its repository and tells its initiator.');?></p>
    </div>
  </header>

  <div class="tk-layout">
    <div class="tk-main">
      <?php if ($projects_waiting): ?>
        <div class="adm-modules">
          <?php foreach ($projects as $project): ?>
            <article class="adm-project">
              <div class="adm-project-head">
                <span class="adm-module-icon"><i class="fas fa-folder"></i></span>
                <div>
                  <h2><?=$project['name'];?> <code><?=$project['dbname'];?></code></h2>
                  <?php if ($project['oneline'] !== ''): ?><p><?=$project['oneline'];?></p><?php endif; ?>
                </div>
              </div>
              <ul class="adm-project-facts">
                <li><i class="far fa-user fa-fw"></i><a href="users/show/<?=$project['nick'];?>">@<?=$project['nick'];?></a></li>
                <li><i class="far fa-calendar fa-fw"></i><?=$project['date'];?></li>
                <?php if ($project['scm'] !== ''): ?><li><i class="fas fa-code-branch fa-fw"></i><?=ucfirst($project['scm']);?></li><?php endif; ?>
                <?php if ($project['private']): ?><li><i class="fas fa-lock fa-fw"></i><?=i18n('Private project');?></li><?php endif; ?>
                <?php if ($project['website'] !== '' && $project['website'] !== 'http://'): ?><li><i class="fas fa-globe fa-fw"></i><a href="<?=$project['website'];?>"><?=i18n('Go to the website');?></a></li><?php endif; ?>
              </ul>
              <div class="adm-project-actions">
                <a class="tk-btn tk-btn-small tk-btn-danger" href="projects/delete/<?=$project['dbname'];?>"><i class="far fa-trash-alt"></i><?=i18n('Delete');?></a>
                <a class="tk-btn tk-btn-small" href="projects/add/<?=$project['dbname'];?>"><i class="fas fa-pen"></i><?=i18n('View and edit');?></a>
                <a class="tk-btn tk-btn-small tk-btn-primary" href="admin/projects/validate/approval/<?=$project['id'];?>"><i class="fas fa-check"></i><?=i18n('Validate');?></a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="tk-empty adm-empty"><i class="fas fa-check-double"></i><p><strong><?=i18n('Nothing to validate');?></strong><br /><?=i18n('New projects will show up here.');?></p></div>
      <?php endif; ?>
    </div>

    <aside class="tk-side">
      <?=admin_side_nav($this->page, $this->ct_db);?>
    </aside>
  </div>
</div>
