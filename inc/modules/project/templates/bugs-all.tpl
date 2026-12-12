<?php require_once(__DIR__.'/tickets-ui.php'); ?>
<?php
// A dropdown of checkboxes of the filters form
$tk_filter = function ($name, $label, $options, $selected, $icon) {
    $n = count($selected);
    $out = '<details class="tk-menu tk-filter'.(($n > 0) ? ' tk-filter-on' : '').'">'.
           '<summary class="tk-filter-btn"><i class="'.$icon.'"></i>'.$label.
           (($n > 0) ? '<em>'.$n.'</em>' : '').'<i class="fas fa-caret-down tk-caret"></i></summary>'.
           '<div class="tk-menu-panel"><strong class="tk-menu-title">'.i18n('Filter by %(what)s', array('what' => mb_strtolower($label))).'</strong>';
    foreach ($options as $value => $text)
    {
        if (is_int($value) && is_string($text) && mb_substr($text, 0, 3) == '---')
        {
            $out .= '<span class="tk-menu-sep">'.mb_substr($text, 3).'</span>';
            continue;
        }
        $out .= '<label class="tk-check"><input type="checkbox" name="'.$name.'[]" value="'.htmlspecialchars($value).'"'.
                ((in_array((string)$value, $selected, TRUE)) ? ' checked="checked"' : '').' /><span>'.$text.'</span></label>';
    }
    return $out.'<button type="submit" class="tk-btn tk-btn-primary tk-btn-small">'.i18n('Apply').'</button></div></details>';
};

$opt_status = array('unconfirmed' => tk_status_icon('unconfirmed').i18n('Unconfirmed'),
                    'active'      => tk_status_icon('working').i18n('Active'),
                    'waiting'     => tk_status_icon('needinformations').i18n('Waiting'),
                    'closed'      => tk_status_icon('resolved').i18n('Closed'));
$opt_priority = array();
foreach (array('blocker', 'critical', 'major', 'normal', 'minor', 'trivial') as $p)
    $opt_priority[$p] = tk_priority($p);
$opt_type = array('bugreport' => tk_type('bugreport'), 'featurerequest' => tk_type('featurerequest'));
$opt_version = array('---'.i18n('Milestone'));
foreach ($versions as $v)
    $opt_version['milestone:'.$v['version']] = '<i class="fas fa-flag tk-faint"></i>'.htmlspecialchars($v['version']);
$opt_version['milestone:'] = '<em>'.i18n('No milestone').'</em>';
$opt_version[] = '---'.i18n('Affected version');
foreach ($versions as $v)
    $opt_version['version:'.$v['version']] = '<i class="fas fa-code-branch tk-faint"></i>'.htmlspecialchars($v['version']);
$opt_version['version:'] = '<em>'.i18n('No version').'</em>';
$opt_assign = array('0' => '<em>'.i18n('Not assigned yet').'</em>');
foreach ($adminslist as $key => $value)
    $opt_assign[(string)$key] = '<i class="fas fa-user tk-faint"></i>'.$value;

$orders = array('id:desc'       => i18n('Newest'),
                'id:asc'        => i18n('Oldest'),
                'priority:asc'  => i18n('Priority'),
                'status:asc'    => i18n('Status'),
                'version:desc'  => i18n('Version'),
                'name:asc'      => i18n('Title'));
$base = 'project/'.$_dbname.'/bugs/';
?>
<div class="tk">
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Tasks');?></h1>
      <p><?=$countinginfos;?></p>
    </div>
    <div class="tk-head-actions">
      <a class="tk-btn" href="project/<?=$_dbname;?>/board"><i class="fas fa-columns"></i><?=i18n('Board');?></a>
      <a class="tk-btn tk-btn-primary" href="project/<?=$_dbname;?>/bugs/add"><i class="fas fa-plus"></i><?=i18n('New ticket');?></a>
    </div>
  </header>

  <form method="get" action="<?=$base;?>" class="tk-filters">
    <input type="hidden" name="fancyitems" value="30" />
    <?php if ($sel['tag'] !== ''): ?><input type="hidden" name="tag" value="<?=htmlspecialchars($sel['tag']);?>" /><?php endif; ?>
    <?php if ($order != 'id:desc' && isset($orders[$order])): ?><input type="hidden" name="order" value="<?=htmlspecialchars($order);?>" /><?php endif; ?>

    <div class="tk-searchbar">
      <details class="tk-menu tk-presets">
        <summary class="tk-btn"><i class="fas fa-filter"></i><span class="tk-hide-sm"><?=i18n('Filters');?></span><i class="fas fa-caret-down tk-caret"></i></summary>
        <div class="tk-menu-panel">
          <strong class="tk-menu-title"><?=i18n('Apply a pre-selected filter');?></strong>
          <?php foreach ($presets as $preset): ?>
            <a href="<?=$base.$preset[1];?>"><?=$preset[0];?></a>
          <?php endforeach; ?>
        </div>
      </details>
      <label class="tk-search">
        <i class="fas fa-search"></i>
        <input type="search" name="keywords" value="<?=htmlspecialchars($sel['keywords']);?>" placeholder="<?=i18n('Search in the titles…');?>" aria-label="<?=i18n('Keywords');?>" />
      </label>
      <button type="submit" class="tk-btn"><?=i18n('Search');?></button>
    </div>

    <?php if ($has_filters): ?>
      <div class="tk-active-filters">
        <?php if ($sel['tag'] !== ''): ?>
          <span class="tk-chip current"><i class="fas fa-tag"></i><?=htmlspecialchars(html_entity_decode($sel['tag']));?></span>
        <?php endif; ?>
        <a href="<?=$base;?>?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1" class="tk-clear"><i class="fas fa-times"></i><?=i18n('Clear the filters');?></a>
      </div>
    <?php endif; ?>

    <div class="tk-box">
      <div class="tk-box-head">
        <nav class="tk-states">
          <a href="<?=$open_url;?>"<?=(($state == 'open') ? ' class="current"' : '');?>><i class="far fa-dot-circle"></i><?=i18n('%(nb)d open', array('nb' => $count_open));?></a>
          <a href="<?=$closed_url;?>"<?=(($state == 'closed') ? ' class="current"' : '');?>><i class="fas fa-check"></i><?=i18n('%(nb)d closed', array('nb' => $count_closed));?></a>
        </nav>
        <div class="tk-filter-row">
          <?=$tk_filter('status', i18n('Status'), $opt_status, $sel['status'], 'far fa-dot-circle');?>
          <?=$tk_filter('priority', i18n('Priority'), $opt_priority, $sel['priority'], 'fas fa-signal');?>
          <?=$tk_filter('type', i18n('Type'), $opt_type, $sel['type'], 'fas fa-shapes');?>
          <?=$tk_filter('version', i18n('Milestone'), $opt_version, $sel['version'], 'fas fa-flag');?>
          <?=$tk_filter('assign', i18n('Assignee'), $opt_assign, $sel['assign'], 'fas fa-user');?>
          <details class="tk-menu tk-filter tk-sort">
            <summary class="tk-filter-btn"><i class="fas fa-sort-amount-down"></i><?=i18n('Sort');?><i class="fas fa-caret-down tk-caret"></i></summary>
            <div class="tk-menu-panel">
              <strong class="tk-menu-title"><?=i18n('Sort by');?></strong>
              <?php foreach ($orders as $key => $label): ?>
                <a href="<?=$base;?>?order=<?=$key;?><?=$linkstr;?>"<?=(($order == $key) ? ' class="current"' : '');?>><i class="fas fa-check tk-menu-check"></i><?=$label;?></a>
              <?php endforeach; ?>
            </div>
          </details>
        </div>
      </div>

      <?php if (count($bugs) > 0): ?>
        <ul class="tk-list">
          <?php foreach ($bugs as $bug): ?>
            <li class="tk-row<?=((tk_is_closed($bug['status'])) ? ' tk-row-closed' : '');?>">
              <?=tk_status_icon($bug['status']);?>
              <div class="tk-row-body">
                <div class="tk-row-title">
                  <a href="project/<?=$_dbname;?>/bugs/show/<?=$bug['id'];?>"><?=$bug['name'];?></a>
                  <?=tk_priority($bug['priority'], TRUE);?>
                  <?php if ($bug['type'] == 'featurerequest'): ?><?=tk_type('featurerequest');?><?php endif; ?>
                  <?=tk_tags($bug['tags'], $_dbname);?>
                </div>
                <div class="tk-row-meta">
                  <span>#<?=$bug['id'];?> · <?=i18n('opened %(when)s by %(who)s', array('when' => mb_strtolower(rtrim($bug['date'], '.')), 'who' => '<strong>'.$bug['author'].'</strong>'));?></span>
                  <?php if (!in_array($bug['status'], array('unconfirmed', 'confirmed', 'resolved'))): ?>
                    <span class="tk-row-status tk-st-<?=$bug['status'];?>"><?=tk_status_info($bug['status'])[0];?></span>
                  <?php endif; ?>
                  <?=tk_milestone($bug['milestone'], $_dbname);?>
                </div>
              </div>
              <div class="tk-row-side">
                <?php if ($bug['has_attachements']): ?><i class="fas fa-paperclip" title="<?=i18n('Attachement');?>"></i><?php endif; ?>
                <?php if ($bug['answers'] > 0): ?><a href="project/<?=$_dbname;?>/bugs/show/<?=$bug['id'];?>" class="tk-comments" title="<?=i18n('Comments');?>"><i class="far fa-comment"></i><?=$bug['answers'];?></a><?php endif; ?>
                <?=$bug['assignee'];?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <div class="tk-empty tk-empty-flat">
          <i class="fas fa-search"></i>
          <p><strong><?=i18n('No ticket matches these filters.');?></strong></p>
          <p><a href="<?=$base;?>?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1"><?=i18n('See every open ticket');?></a></p>
        </div>
      <?php endif; ?>
    </div>
  </form>

  <?php if (trim(strip_tags($pagination['links'])) !== ''): ?>
    <div class="tk-pagination">
      <span class="tk-pagination-links"><?=$pagination['links'];?></span>
      <span class="tk-muted"><?=$pagination['infos'];?></span>
    </div>
  <?php endif; ?>
</div>
