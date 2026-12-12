<?php
  $sr_icons = array('projects' => 'fas fa-folder-open', 'projects-bugs' => 'fas fa-bug',
      'projects-doc' => 'fas fa-book', 'projects-forum' => 'fas fa-comments',
      'projects-news' => 'fas fa-newspaper', 'notepad' => 'fas fa-code', 'users' => 'fas fa-user');
  $sr_as_icons = array('name' => 'fas fa-heading', 'author' => 'fas fa-user-edit',
      'date' => 'far fa-calendar', 'content' => 'fas fa-align-left');
  $sr_keyword = ((!empty($keyword)) ? htmlspecialchars($keyword) : '');
  $sr_query = function ($in_value) use ($sr_keyword, $as, $project, $version, $max) {
      return 'search/?'.http_build_query(array('keyword' => htmlspecialchars_decode($sr_keyword), 'as' => $as, 'in' => $in_value,
                                               'project' => $project, 'version' => $version, 'max' => $max), '', '&amp;');
  };
  // Highlight the searched words in a text that is already escaped
  $sr_mark = function ($text) use ($sr_keyword, $as) {
      $text = trim(preg_replace('/(\*\*|__|##+|`+|^&gt;\s*)/m', '', $text));
      if ($sr_keyword === '' || !in_array($as, array('name', 'content')))
          return $text;
      return preg_replace('/('.preg_quote($sr_keyword, '/').')(?![^&;]*;)/iu', '<mark>$1</mark>', $text);
  };
  $sr_advanced = ($project !== '' || $version !== '' || $max != 20);
?>
<div class="tk sr">
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Search');?></h1>
      <p><?=i18n('Projects, tasks, documentation, forum, news, snippets and members of the forge.');?></p>
    </div>
  </header>

  <form action="search/" method="get" class="sr-form" role="search" data-sr-form="1">
    <input type="hidden" name="in" value="<?=$in;?>" />
    <div class="sr-bar">
      <i class="fas fa-search"></i>
      <input type="search" name="keyword" maxlength="255" value="<?=$sr_keyword;?>" placeholder="<?=i18n('What are you looking for?');?>" aria-label="<?=i18n('Search for:');?>" autofocus="autofocus" />
      <button type="submit" class="tk-btn tk-btn-primary"><?=i18n('Search');?></button>
    </div>

    <div class="sr-options">
      <span class="sr-options-label"><?=i18n('Search by');?></span>
      <span class="sr-as">
        <?php foreach ($as_array as $key => $value): ?>
          <label><input type="radio" name="as" value="<?=$key;?>"<?=(($as == $key) ? ' checked="checked"' : '');?> /><span><i class="<?=$sr_as_icons[$key];?>"></i><?=$value;?></span></label>
        <?php endforeach; ?>
      </span>

      <details class="sr-advanced"<?=($sr_advanced ? ' open="open"' : '');?>>
        <summary><i class="fas fa-sliders-h"></i><?=i18n('More filters');?></summary>
        <div class="sr-advanced-fields">
          <label class="fm-field">
            <span class="fm-label"><?=i18n('Project');?></span>
            <input type="text" name="project" value="<?=htmlspecialchars($project);?>" placeholder="<?=i18n('Address of the project');?>" class="adm-input" />
          </label>
          <label class="fm-field">
            <span class="fm-label"><?=i18n('Version');?></span>
            <input type="text" name="version" value="<?=htmlspecialchars($version);?>" placeholder="1.0" class="adm-input" />
          </label>
          <label class="fm-field">
            <span class="fm-label"><?=i18n('Results');?></span>
            <select name="max" class="adm-input">
              <?php foreach (array(20, 40, 60, 80, 100, 120) as $n): ?>
                <option value="<?=$n;?>"<?=(($max == $n) ? ' selected="selected"' : '');?>><?=$n;?></option>
              <?php endforeach; ?>
            </select>
          </label>
        </div>
      </details>
    </div>
  </form>

  <nav class="sr-tabs" aria-label="<?=i18n('Search in');?>">
    <?php foreach ($in_array as $key => $value): ?>
      <a href="<?=$sr_query($key);?>"<?=(($in == $key) ? ' class="tk-current" aria-current="page"' : '');?>><i class="<?=$sr_icons[$key];?>"></i><span><?=$value;?></span></a>
    <?php endforeach; ?>
  </nav>

  <?php if ($sr_keyword === ''): ?>
    <section class="tk-card sr-welcome">
      <i class="fas fa-search sr-welcome-icon"></i>
      <h2><?=i18n('Start typing above');?></h2>
      <ul class="sr-tips">
        <li><i class="fas fa-layer-group"></i><?=i18n('Pick where to look with the tabs: projects, tasks, documentation…');?></li>
        <li><i class="fas fa-user-edit"></i><?=i18n('Search by author with a nickname, or by date with the start of a date such as 2026-11.');?></li>
        <li><i class="fas fa-sliders-h"></i><?=i18n('More filters narrow the results to one project or one version.');?></li>
      </ul>
    </section>
  <?php else: ?>
    <section class="tk-card sr-results">
      <h2>
        <i class="<?=$sr_icons[$in];?>"></i><?=$in_array[$in];?>
        <span class="tk-count"><?=sizeof($results);?></span>
        <small><?=i18n('for “%(k)s”', array('k' => $sr_keyword));?></small>
      </h2>
      <?php if ($has_results): ?>
        <ol class="sr-list">
          <?php foreach ($results as $r): ?>
            <li class="sr-item">
              <span class="adm-module-icon"><i class="<?=$sr_icons[$in];?>"></i></span>
              <div class="sr-item-text">
                <a href="<?=$r['link'];?>" class="sr-item-title"><?=$sr_mark($r['name']);?></a>
                <?php if (trim(strip_tags($r['text'])) !== ''): ?><p><?=$sr_mark($r['text']);?></p><?php endif; ?>
                <?php if (!empty($r['project']) || !empty($r['date'])): ?>
                  <small>
                    <?php if (!empty($r['project'])): ?><span><i class="fas fa-folder"></i><?=$r['project'];?></span><?php endif; ?>
                    <?php if (!empty($r['date'])): ?><span><i class="far fa-calendar"></i><?=$r['date'];?></span><?php endif; ?>
                  </small>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ol>
        <?php if (sizeof($results) >= $max): ?>
          <p class="sr-more"><i class="fas fa-info-circle"></i><?=i18n('Only the %(n)d most recent results are shown: refine the search or show more results.', array('n' => $max));?></p>
        <?php endif; ?>
      <?php else: ?>
        <div class="tk-empty">
          <i class="fas fa-search-minus"></i>
          <p><?=i18n('No results.');?></p>
          <p class="sr-empty-hint">
            <?php if ($as != 'content'): ?>
              <a href="<?=str_replace('as='.$as, 'as=content', $sr_query($in));?>"><?=i18n('Search in the content instead');?></a>
            <?php endif; ?>
            <?php if ($in != 'projects'): ?>
              <a href="<?=$sr_query('projects');?>"><?=i18n('Search in the projects');?></a>
            <?php endif; ?>
          </p>
        </div>
      <?php endif; ?>
    </section>

    <?php if ($external_search): ?>
      <section class="tk-card sr-results">
        <h2><i class="fas fa-globe"></i><?=i18n('External results');?></h2>
        <?php foreach ($external_servers as $server): ?>
          <h3 class="sr-server"><?=i18n('<strong>%(nb)d</strong> results from <strong>%(server)s</strong>:',
                      array('nb' => $server['nb'], 'server' => htmlspecialchars($server['name'])));?></h3>
          <?php if ($server['nb']): ?>
            <ol class="sr-list">
              <?php foreach ($server['results'] as $r): ?>
                <li class="sr-item">
                  <span class="adm-module-icon"><i class="<?=$sr_icons[$in];?>"></i></span>
                  <div class="sr-item-text">
                    <a href="<?=$r['link'];?>" class="sr-item-title"><?=$r['name'];?></a>
                    <p><?=$r['text'];?></p>
                  </div>
                </li>
              <?php endforeach; ?>
            </ol>
          <?php endif; ?>
        <?php endforeach; ?>
      </section>
    <?php endif; ?>
  <?php endif; ?>
</div>

<script type="text/javascript">
//<![CDATA[
// A new criterion runs the search again at once
document.querySelectorAll('form[data-sr-form] input[name=as]').forEach(function (radio) {
  radio.addEventListener('change', function () {
    if (radio.form.keyword.value.trim() !== '')
      radio.form.submit();
  });
});
//]]>
</script>
