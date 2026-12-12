<?php require_once(CT_BASEDIR.'/inc/modules/dashboard/nav.php'); ?>
<?php
  $pm_tiles = array(
      array('projects/add/'.$dbname, 'fas fa-cog', i18n('Edit the project'), i18n('Name, description, logo, category and license.'), ''),
      array('dashboard/versions/'.$dbname, 'fas fa-flag', i18n('Versions, milestones'), i18n('The versions the downloads and reports refer to.'), $nb_versions),
      array('dashboard/downloads/'.$dbname, 'fas fa-download', i18n('Downloads'), i18n('The files people can download, by version.'), $nb_files),
      array('dashboard/screenshots/'.$dbname, 'fas fa-image', i18n('Screenshots'), i18n('Pictures of the project, shown on its page.'), $nb_shots),
      array('dashboard/news/'.$dbname, 'fas fa-newspaper', i18n('News'), i18n('Tell the users what is new.'), $nb_news),
      array('dashboard/i18n/'.$dbname, 'fas fa-language', i18n('Internationalization'), i18n('The strings to translate and the translations.'), ''),
      array('dashboard/accessrights/'.$dbname, 'fas fa-user-shield', i18n('Access rights'), i18n('Who manages the project, and what they can do.'), $nb_admins),
      array('dashboard/features/'.$dbname, 'fas fa-sliders-h', i18n('Features'), i18n('The sections of the project page.'), ''),
      array('dashboard/briefcase/'.$dbname, 'fas fa-briefcase', i18n('Briefcase'), i18n('Files shared between the members of the project.'), ''));
?>
<div class="tk adm pm">
  <?=pm_crumbs($dbname, $prjname);?>

  <header class="tk-head pm-hero">
    <img src="<?=$logourl;?>" alt="" class="pm-logo" />
    <div class="tk-head-title">
      <h1><?=$prjname;?>
        <?php if (!$is_valid): ?><span class="adm-pill adm-pill-warn"><i class="fas fa-hourglass-half"></i><?=i18n('Waiting for validation');?></span><?php endif; ?>
        <?php if ($is_private): ?><span class="adm-pill adm-pill-off"><i class="fas fa-lock"></i><?=i18n('Private project');?></span><?php endif; ?>
      </h1>
      <p><?=(($desc !== '') ? $desc : i18n('Manage the project'));?></p>
      <?php if ($_tags): ?>
        <p class="pm-tags">
          <?php foreach ($_tags as $tag): ?>
            <a href="projects/browse/tags/<?=$tag[0];?>">#<?=$tag[1];?></a>
          <?php endforeach; ?>
        </p>
      <?php endif; ?>
    </div>
    <div class="tk-head-actions">
      <a class="tk-btn" href="project/<?=$dbname;?>"><i class="fas fa-external-link-alt"></i><?=i18n('See the project');?></a>
    </div>
  </header>

  <div class="tk-layout">
    <div class="tk-main">
      <div class="adm-stats pm-stats">
        <a href="project/<?=$dbname;?>/download" class="adm-stat">
          <i class="fas fa-download"></i>
          <strong><?=i18nNumber($_downloads, $ui_lang);?></strong>
          <span><?=i18n('Downloads');?></span>
        </a>
        <a href="project/<?=$dbname;?>/bugs" class="adm-stat">
          <i class="fas fa-tasks"></i>
          <strong><?=i18nNumber($nb_bugs, $ui_lang);?></strong>
          <span><?=i18n('Open tasks');?></span>
        </a>
        <a href="project/<?=$dbname;?>/statistics" class="adm-stat">
          <i class="fas fa-fire"></i>
          <strong><?=$_popcon_pop;?>%</strong>
          <span><?=i18n('Popularity');?></span>
        </a>
        <a href="index" class="adm-stat">
          <i class="fas fa-trophy"></i>
          <strong><?=(($_popcon_pos) ? '#'.$_popcon_pos : '–');?></strong>
          <span><?=i18n('Ranking');?></span>
        </a>
      </div>

      <section class="tk-card">
        <h2><i class="fas fa-th-large"></i><?=i18n('Manage the project');?></h2>
        <div class="pm-tiles">
          <?php foreach ($pm_tiles as $tile): ?>
            <a href="<?=$tile[0];?>" class="pm-tile">
              <span class="adm-module-icon"><i class="<?=$tile[1];?>"></i></span>
              <span class="pm-tile-text">
                <strong><?=$tile[2];?><?php if ($tile[4] !== ''): ?> <span class="tk-count"><?=$tile[4];?></span><?php endif; ?></strong>
                <small><?=$tile[3];?></small>
              </span>
            </a>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="tk-card">
        <h2><i class="fas fa-users"></i><?=i18n('Contributors');?></h2>
        <div class="pm-chart">
          <object data="svg/project/<?=$dbname;?>/contributors" width="450" height="270" type="image/svg+xml" class="chart"></object>
        </div>
      </section>
    </div>

    <aside class="tk-side">
      <?=pm_side_nav($dbname, $prjname, 'edit');?>
    </aside>
  </div>
</div>
