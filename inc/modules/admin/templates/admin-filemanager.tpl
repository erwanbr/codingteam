<?php require_once(CT_BASEDIR.'/inc/modules/admin/nav.php'); ?>
<?php
  $adm_dirs = 0; $adm_files = 0;
  foreach ($filelist as $f) { if ($f['type'] == 'dir') $adm_dirs++; else $adm_files++; }
  $adm_ext = function ($name) {
      $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
      $map = array('png' => 'far fa-file-image', 'jpg' => 'far fa-file-image', 'jpeg' => 'far fa-file-image', 'gif' => 'far fa-file-image', 'svg' => 'far fa-file-image', 'webp' => 'far fa-file-image',
                   'zip' => 'far fa-file-archive', 'gz' => 'far fa-file-archive', 'tgz' => 'far fa-file-archive', 'bz2' => 'far fa-file-archive', 'xz' => 'far fa-file-archive',
                   'pdf' => 'far fa-file-pdf', 'txt' => 'far fa-file-alt', 'md' => 'far fa-file-alt', 'po' => 'far fa-file-alt', 'pot' => 'far fa-file-alt',
                   'js' => 'far fa-file-code', 'css' => 'far fa-file-code', 'html' => 'far fa-file-code', 'xml' => 'far fa-file-code', 'php' => 'far fa-file-code');
      return isset($map[$ext]) ? $map[$ext] : 'far fa-file';
  };
?>
<div class="tk adm">
  <?=admin_crumbs(i18n('File manager'));?>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('File manager');?></h1>
      <p><?=i18n('This feature allows you to manage files uploaded and stored in cache.');?></p>
    </div>
  </header>

  <div class="tk-layout">
    <div class="tk-main">
      <section class="tk-card adm-files">
        <nav class="adm-path" aria-label="<?=i18n('Location');?>">
          <?php foreach ($locationbar as $n => $loc): ?>
            <?php if ($n > 0): ?><i class="fas fa-chevron-right"></i><?php endif; ?>
            <?php if ($loc['is_current']): ?>
              <span><i class="far fa-folder-open"></i><?=$loc['name'];?></span>
            <?php else: ?>
              <a href="admin/admin/filemanager<?=$loc['place'];?>"><i class="far fa-folder"></i><?=$loc['name'];?></a>
            <?php endif; ?>
          <?php endforeach; ?>
          <small><?=i18n('%(dirs)d folders, %(files)d files', array('dirs' => $adm_dirs, 'files' => $adm_files));?></small>
        </nav>

        <?php if (count($filelist) == 0): ?>
          <div class="tk-empty"><i class="far fa-folder-open"></i><p><?=i18n('This folder is empty.');?></p></div>
        <?php else: ?>
          <ul class="adm-filelist">
            <?php foreach ($filelist as $file): ?>
              <li class="<?=(($file['type'] == 'dir') ? 'adm-dir' : 'adm-file');?>">
                <a href="admin/admin/filemanager<?=$file['place'];?>" class="adm-file-name"<?=(($file['type'] == 'dir') ? '' : ' title="'.i18n('Download').'"');?>>
                  <i class="<?=(($file['type'] == 'dir') ? 'fas fa-folder' : $adm_ext($file['name']));?> fa-fw"></i>
                  <span><?=$file['name'];?></span>
                </a>
                <?php if ($file['type'] == 'dir'): ?>
                  <span class="adm-file-size"></span>
                  <span class="adm-file-actions"><i class="fas fa-chevron-right"></i></span>
                <?php else: ?>
                  <span class="adm-file-size"><?=$file['size'];?></span>
                  <span class="adm-file-actions">
                    <a href="admin/admin/filemanager<?=$file['place'];?>" class="ms-icon-btn" title="<?=i18n('Download');?>" aria-label="<?=i18n('Download');?>"><i class="fas fa-download"></i></a>
                    <a href="admin/admin/filemanager/delete<?=$file['place'];?>" class="ms-icon-btn adm-danger" title="<?=i18n('Delete');?>" aria-label="<?=i18n('Delete');?>" onclick="return confirm('<?=htmlspecialchars(addslashes(i18n('Delete %(file)s? It cannot be undone.', array('file' => $file['name']))), ENT_QUOTES);?>');"><i class="far fa-trash-alt"></i></a>
                  </span>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>
    </div>

    <aside class="tk-side">
      <?=admin_side_nav($this->page, $this->ct_db);?>
    </aside>
  </div>
</div>
