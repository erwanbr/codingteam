<?php require_once(CT_BASEDIR.'/inc/modules/dashboard/nav.php'); ?>
<?php
  $pm_features = array(
      array('timeline', 'fas fa-stream', i18n('Timeline'), i18n('Gather all the recents done tasks in only one place.')),
      array('download', 'fas fa-download', i18n('Download'), i18n('Download project releases.')),
      array('browse', 'fas fa-code', i18n('Code'), i18n('View and explore the versioned source code.')),
      array('bugs', 'fas fa-bug', i18n('Tracker'), i18n('View, follow and submit new reports (bugs or features requests).')),
      array('roadmap', 'fas fa-road', i18n('Roadmap'), i18n('Automatically generated charts of the project progression.'), 'bugs'),
      array('i18n', 'fas fa-language', i18n('Internationalization'), i18n('Translate the project online.')),
      array('doc', 'fas fa-book', i18n('Documentation'), i18n('Based on the wiki model, it provides documentation facilities.')),
      array('news', 'fas fa-newspaper', i18n('News'), i18n('News facilities, to inform people of the project advancement.')),
      array('statistics', 'fas fa-chart-bar', i18n('Statistics'), i18n('Automatically generated statistics of the activity.')),
      array('forum', 'fas fa-comments', i18n('Forum'), i18n('Talk and debate with project users.')));
?>
<div class="tk adm pm">
  <?=pm_crumbs($dbname, $prjname, i18n('Features'));?>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Features');?></h1>
      <p><?=i18n('You can enable or disable the features you do not want to use for this project.');?></p>
    </div>
  </header>

  <div class="tk-layout">
    <div class="tk-main">
      <form action="<?=getURLbyTags($this->page);?>" method="post">
        <input type="hidden" name="chk" value="1" />
        <section class="tk-card">
          <h2><i class="fas fa-sliders-h"></i><?=i18n('Sections of the project page');?></h2>
          <div class="adm-rows">
            <div class="adm-row pm-feature">
              <span class="adm-module-icon"><i class="fas fa-home"></i></span>
              <span class="pm-feature-text"><strong><?=i18n('Project');?></strong><small><?=i18n('Homepage for your project.');?></small></span>
              <span class="adm-pill adm-pill-off"><i class="fas fa-lock"></i><?=i18n('Always on');?></span>
            </div>
            <?php foreach ($pm_features as $f): ?>
              <label class="adm-row pm-feature<?=(isset($f[4]) ? ' pm-feature-sub' : '');?>"<?=(isset($f[4]) ? ' data-pm-parent="'.$f[4].'"' : '');?>>
                <span class="adm-module-icon"><i class="<?=$f[1];?>"></i></span>
                <span class="pm-feature-text"><strong><?=$f[2];?></strong><small><?=$f[3];?></small></span>
                <input type="checkbox" name="<?=$f[0];?>" value="1" id="chk_<?=$f[0];?>"<?=(($views[$f[0]]) ? ' checked="checked"' : '');?> /><i class="pm-switch"></i>
              </label>
            <?php endforeach; ?>
          </div>
        </section>
        <div class="fm-actions">
          <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-check"></i><?=i18n('Save the features');?></button>
        </div>
      </form>
    </div>

    <aside class="tk-side">
      <?=pm_side_nav($dbname, $prjname, 'features');?>
    </aside>
  </div>
</div>

<script type="text/javascript">
//<![CDATA[
// A sub-feature only makes sense when its parent is on
document.querySelectorAll('label[data-pm-parent]').forEach(function (label) {
  var parent = document.getElementById('chk_' + label.getAttribute('data-pm-parent'));
  var sync = function () { label.classList.toggle('pm-disabled', !parent.checked); };
  parent.addEventListener('change', sync);
  sync();
});
//]]>
</script>
