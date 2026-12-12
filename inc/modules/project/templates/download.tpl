<?php require_once(__DIR__.'/tickets-ui.php'); ?>
<?php
$dl_icons = array('windows'  => 'fab fa-windows',
                  'mac'      => 'fab fa-apple',
                  'linux'    => 'fab fa-linux',
                  'android'  => 'fab fa-android',
                  'source'   => 'fas fa-file-archive',
                  'document' => 'fas fa-file-alt',
                  'link'     => 'fas fa-external-link-alt',
                  'file'     => 'fas fa-file');

// The files of a release
$dl_files = function ($files) use ($dl_icons) {
    $out = '<ul class="dl-files">';
    foreach ($files as $f)
    {
        $out .= '<li class="dl-file dl-kind-'.$f['kind'].'" data-kind="'.$f['kind'].'" data-size="'.(($f['size']) ? $f['size'] : '').'">'.
                '<span class="dl-file-icon"><i class="'.$dl_icons[$f['kind']].'"></i></span>'.
                '<div class="dl-file-body">'.
                  '<div class="dl-file-top"><a class="dl-file-name" href="'.$f['url'].'">'.$f['title'].'</a>'.
                  '<span class="dl-yours"><i class="fas fa-check"></i>'.i18n('For your system').'</span></div>'.
                  '<div class="dl-file-meta"><span class="dl-file-file">'.$f['file'].'</span>'.
                  (($f['size']) ? '<span>'.$f['size'].'</span>' : '<span>'.i18n('External link').'</span>').
                  '<span><i class="fas fa-download"></i>'.$f['downloads'].'</span>'.
                  '<span>'.$f['date'].'</span></div>'.
                  (($f['text'] !== '') ? '<p class="dl-file-text">'.$f['text'].'</p>' : '').
                '</div>'.
                '<div class="dl-file-actions">'.
                  (($f['hash']) ? '<button type="button" class="cb-copy-btn dl-icon-btn" data-copy="'.$f['hash'].'" title="'.i18n('Copy the MD5 checksum: %(hash)s', array('hash' => $f['hash'])).'" aria-label="'.i18n('Copy the MD5 checksum').'"><i class="fas fa-fingerprint"></i></button>' : '').
                  '<a class="tk-btn tk-btn-small" href="'.$f['url'].'"'.(($f['is_local']) ? '' : ' rel="noopener"').'>'.
                    '<i class="fas '.(($f['is_local']) ? 'fa-download' : 'fa-external-link-alt').'"></i><span class="dl-hide-sm">'.(($f['is_local']) ? i18n('Download file') : i18n('Open the link')).'</span></a>'.
                '</div>'.
                '</li>';
    }
    return $out.'</ul>';
};
?>
<div class="tk dl">
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Download');?></h1>
      <?php if (count($releases) > 0): ?>
        <p><?=((count($releases) == 1) ? i18n('1 release') : i18n('%(nb)d releases', array('nb' => count($releases))));?>, <?=i18n('%(nb)s downloads', array('nb' => $total_downloads));?></p>
      <?php endif; ?>
    </div>
    <div class="tk-head-actions">
      <a class="tk-btn" href="rss/project/<?=$_dbname;?>/download" title="<?=i18n('RSS');?>"><i class="fas fa-rss"></i><span class="dl-hide-sm"><?=i18n('Follow the releases');?></span></a>
      <?php if ($is_admin): ?>
        <a class="tk-btn tk-btn-primary" href="dashboard/downloads/<?=$_dbname;?>"><i class="fas fa-plus"></i><?=i18n('Add a file');?></a>
      <?php endif; ?>
    </div>
  </header>

  <?php if (count($releases) == 0): ?>
    <div class="tk-empty">
      <i class="fas fa-box-open"></i>
      <p><strong><?=i18n('There is nothing to download yet.');?></strong></p>
      <p><?=(($has_version) ? i18n('The files of the next release will be here.') : i18n('No version has been published yet.'));?></p>
      <?php if ($has_browse): ?>
        <a class="tk-btn" href="project/<?=$_dbname;?>/browse"><i class="fas fa-code"></i><?=i18n('Browse the source code');?></a>
      <?php endif; ?>
    </div>
  <?php else: ?>

  <div class="tk-layout">
    <div class="tk-main">
      <?php
        // The recommended release first, then the next ones, then the older
        $order = array();
        if ($recommended !== FALSE)
            $order[] = array($recommended, 'reco');
        foreach ($releases as $key => $r)
            if ($recommended !== FALSE && $key < $recommended && $r['status'] != 'abandonned')
                $order[] = array($key, 'pre');
        foreach ($releases as $key => $r)
            if ($key !== $recommended && !($recommended !== FALSE && $key < $recommended && $r['status'] != 'abandonned'))
                $order[] = array($key, 'old');
        $titles = array('pre' => array(i18n('Next versions'), 'fas fa-flask'),
                        'old' => array(i18n('Older versions'), 'fas fa-history'));
        $shown = array();
      ?>
      <?php foreach ($order as $item): ?>
        <?php
          list($key, $kind) = $item;
          $r = $releases[$key];
          $is_reco = ($kind == 'reco');
          $is_pre = ($kind == 'pre');
          $is_old = ($kind == 'old');
        ?>
        <?php if (!$is_reco && !isset($shown[$kind])): ?>
          <h2 class="tk-section-title dl-older-title"><i class="<?=$titles[$kind][1];?>"></i><?=$titles[$kind][0];?></h2>
          <?php $shown[$kind] = TRUE; ?>
        <?php endif; ?>

        <details class="dl-release<?=(($is_reco) ? ' dl-release-recommended' : '');?><?=(($is_pre) ? ' dl-release-pre' : '');?><?=(($r['focus']) ? ' dl-release-focus' : '');?>" id="<?=$r['anchor'];?>"<?=((!$is_old || $r['focus']) ? ' open="open"' : '');?>>
          <summary class="dl-release-head">
            <span class="dl-version"><?=$r['version'];?></span>
            <?php if ($is_reco && $r['status'] == 'stable'): ?>
              <span class="dl-badge dl-badge-latest"><i class="fas fa-check"></i><?=i18n('Latest stable');?></span>
            <?php else: ?>
              <?=tk_version_status($r['status']);?>
              <?php if ($is_reco): ?><span class="dl-badge dl-badge-latest"><?=i18n('Latest');?></span><?php endif; ?>
              <?php if ($is_pre): ?><span class="dl-badge dl-badge-pre"><?=i18n('Pre-release');?></span><?php endif; ?>
            <?php endif; ?>
            <span class="dl-release-meta">
              <time title="<?=strip_tags($r['date_abs']);?>"><?=$r['date'];?></time>
              <span><i class="fas fa-download"></i><?=$r['downloads'];?></span>
              <?php if ($is_old): ?><span><?=((count($r['files']) == 1) ? i18n('1 file') : i18n('%(nb)d files', array('nb' => count($r['files']))));?></span><?php endif; ?>
              <i class="fas fa-chevron-down dl-chevron"></i>
            </span>
          </summary>

          <?php if ($is_reco): ?>
            <?php $main = $r['files'][0]; ?>
            <div class="dl-hero">
              <a class="dl-main-btn" href="<?=$main['url'];?>">
                <i class="fas <?=(($main['is_local']) ? 'fa-download' : 'fa-external-link-alt');?>"></i>
                <span>
                  <strong><?=i18n('Download %(project)s %(version)s', array('project' => $_project_name, 'version' => $r['version']));?></strong>
                  <small><span class="dl-main-name"><?=$main['title'];?></span> <span class="dl-main-size"><?=(($main['size']) ? $main['size'] : '');?></span></small>
                </span>
              </a>
              <?php if (count($r['files']) > 1): ?>
                <p class="tk-muted"><?=i18n('Or choose another file below.');?></p>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <?=$dl_files($r['files']);?>
        </details>
      <?php endforeach; ?>
    </div>

    <aside class="tk-side">
      <section class="tk-card dl-stats">
        <div><strong><?=$total_downloads;?></strong><span><?=i18n('downloads');?></span></div>
        <div><strong><?=count($releases);?></strong><span><?=((count($releases) == 1) ? i18n('release') : i18n('releases'));?></span></div>
        <div><strong><?=$total_files;?></strong><span><?=(($total_files == 1) ? i18n('file') : i18n('files'));?></span></div>
        <?php if ($latest_date): ?>
          <p class="tk-muted"><i class="far fa-clock"></i><?=i18n('Latest file added %(when)s', array('when' => mb_strtolower(rtrim($latest_date, '.'))));?></p>
        <?php endif; ?>
      </section>

      <?php if ($has_browse): ?>
        <section class="tk-card">
          <h2><i class="fas fa-code"></i><?=i18n('Prefer the sources?');?></h2>
          <p class="tk-muted dl-card-text"><?=i18n('Get the latest code from the repository and build it yourself.');?></p>
          <a class="tk-btn tk-btn-small" href="project/<?=$_dbname;?>/browse"><i class="fas fa-code-branch"></i><?=i18n('Browse the source code');?></a>
        </section>
      <?php endif; ?>

      <section class="tk-card">
        <h2><i class="fas fa-fingerprint"></i><?=i18n('Check a file');?></h2>
        <p class="tk-muted dl-card-text"><?=i18n('Compare the MD5 checksum of the file you downloaded with the one given here:');?></p>
        <code class="dl-code">md5sum <?=i18n('file');?></code>
      </section>

      <section class="tk-card">
        <h2><i class="fas fa-rss"></i><?=i18n('Notifications');?></h2>
        <p class="tk-muted dl-card-text"><?=i18n('Feed subscription: %(rss)s or %(atom)s.', array('rss' => '<a href="rss/project/'.$_dbname.'/download">'.i18n('RSS').'</a>', 'atom' => '<a href="atom/project/'.$_dbname.'/download">'.i18n('Atom').'</a>'));?></p>
      </section>
    </aside>
  </div>
  <?php endif; ?>
</div>
