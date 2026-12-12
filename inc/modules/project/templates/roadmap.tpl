<?php require_once(__DIR__.'/tickets-ui.php'); ?>
<div class="tk">
<?php if ($empty): ?>
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Roadmap');?></h1>
    </div>
  </header>
  <div class="tk-empty">
    <i class="fas fa-flag"></i>
    <p><strong><?=i18n('No ticket yet.');?></strong></p>
    <p><?=i18n('Report a bug or suggest a feature: the milestones and their progress will show here.');?></p>
    <a class="tk-btn tk-btn-primary" href="project/<?=$_dbname;?>/bugs/add"><i class="fas fa-plus"></i><?=i18n('New ticket');?></a>
  </div>
</div>
<?php return; endif; ?>
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Roadmap');?></h1>
      <p><?=i18n('%(open)d open tickets, %(closed)d closed', array('open' => $ope_bugs, 'closed' => $res_bugs));?></p>
    </div>
    <div class="tk-head-actions">
      <a class="tk-btn" href="project/<?=$_dbname;?>/board"><i class="fas fa-columns"></i><?=i18n('Board');?></a>
      <a class="tk-btn tk-btn-primary" href="project/<?=$_dbname;?>/bugs/add"><i class="fas fa-plus"></i><?=i18n('New ticket');?></a>
    </div>
  </header>

  <section class="tk-overview">
    <div class="tk-overall">
      <div class="tk-overall-top">
        <span><?=i18n('Overall progression');?></span>
        <strong><?=$global_percent;?>%</strong>
      </div>
      <?=tk_progress($res_bugs, $wip_bugs, $ope_bugs - $wip_bugs);?>
      <div class="tk-legend">
        <span><i class="tk-sw tk-sw-done"></i><?=i18n('Done');?></span>
        <span><i class="tk-sw tk-sw-progress"></i><?=i18n('Work in progress');?></span>
        <span><i class="tk-sw tk-sw-todo"></i><?=i18n('To do');?></span>
      </div>
    </div>
    <a class="tk-stat" href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1">
      <i class="far fa-dot-circle tk-st-confirmed"></i>
      <strong><?=$ope_bugs;?></strong><span><?=i18n('Open');?></span>
    </a>
    <a class="tk-stat" href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;onlybug=1&amp;active=1&amp;waiting=1&amp;unconfirmed=1">
      <i class="fas fa-bug tk-ty-bugreport"></i>
      <strong><?=$bug_bugs;?></strong><span><?=i18n('Open bugs');?></span>
    </a>
    <a class="tk-stat" href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;onlyfeaturerequest=1&amp;active=1&amp;waiting=1&amp;unconfirmed=1">
      <i class="far fa-lightbulb tk-ty-featurerequest"></i>
      <strong><?=$fea_bugs;?></strong><span><?=i18n('Feature requests');?></span>
    </a>
    <a class="tk-stat" href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;closed=1">
      <i class="fas fa-check-circle tk-st-resolved"></i>
      <strong><?=$res_bugs;?></strong><span><?=i18n('Closed');?></span>
    </a>
  </section>

  <div class="tk-layout">
    <div class="tk-main">
      <h2 class="tk-section-title"><i class="fas fa-flag"></i><?=i18n('Milestones');?></h2>

      <?php foreach ($milestones as $m): ?>
        <article class="tk-milestone<?=(($m['is_current']) ? ' tk-milestone-current' : '');?><?=(($m['total'] == 0) ? ' tk-milestone-empty' : '');?>">
          <header class="tk-milestone-head">
            <h3>
              <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;withmilestone=1&amp;milestone=<?=$m['url'];?>"><?=$m['version'];?></a>
              <?=tk_version_status($m['status']);?>
              <?php if ($m['is_current']): ?><span class="tk-current"><?=i18n('Current');?></span><?php endif; ?>
            </h3>
            <?php if ($m['total'] > 0): ?>
              <strong class="tk-percent"><?=$m['percent'];?>%</strong>
            <?php endif; ?>
          </header>

          <?php if ($m['total'] > 0): ?>
            <?=tk_progress($m['count']['done'], $m['count']['workinprogress'], $m['count']['todo']);?>
            <div class="tk-milestone-meta">
              <span><strong><?=$m['count']['done'];?></strong> <?=i18n('done');?></span>
              <span><strong><?=$m['count']['workinprogress'];?></strong> <?=i18n('in progress');?></span>
              <span><strong><?=$m['count']['todo'];?></strong> <?=i18n('to do');?></span>
              <span class="tk-milestone-links">
                <a href="project/<?=$_dbname;?>/board/<?=$m['url'];?>"><i class="fas fa-columns"></i><?=i18n('Board');?></a>
                <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;withmilestone=1&amp;milestone=<?=$m['url'];?>"><i class="fas fa-list-ul"></i><?=i18n('Tickets');?></a>
              </span>
            </div>

            <?php if (count($m['open']) > 0): ?>
              <details class="tk-milestone-open"<?=(($m['is_current']) ? ' open="open"' : '');?>>
                <summary><?=((count($m['open']) == 1) ? i18n('1 open ticket') : i18n('%(nb)d open tickets', array('nb' => count($m['open']))));?></summary>
                <ul class="tk-mini-list">
                  <?php foreach ($m['open'] as $t): ?>
                    <li>
                      <?=tk_status_icon($t['status']);?>
                      <a href="project/<?=$_dbname;?>/bugs/show/<?=$t['id'];?>"><span class="tk-id">#<?=$t['id'];?></span><?=$t['name'];?></a>
                      <?=tk_priority($t['priority'], TRUE);?>
                      <span class="tk-assignee"><?=$t['assignee'];?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </details>
            <?php else: ?>
              <p class="tk-milestone-done"><i class="fas fa-check-circle"></i><?=i18n('Every ticket of this milestone is closed.');?></p>
            <?php endif; ?>
          <?php else: ?>
            <p class="tk-muted"><?=i18n('No ticket planned in this milestone yet.');?></p>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>

      <?php if ($unv_bugs > 0): ?>
        <a class="tk-unplanned" href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1&amp;withmilestone=1&amp;milestone=">
          <i class="fas fa-inbox"></i>
          <span><?=(($unv_bugs == 1) ? i18n('1 ticket is not planned in a milestone') : i18n('%(nb)d tickets are not planned in a milestone', array('nb' => $unv_bugs)));?></span>
          <i class="fas fa-chevron-right"></i>
        </a>
      <?php endif; ?>
    </div>

    <aside class="tk-side">
      <section class="tk-card">
        <h2><i class="fas fa-users"></i><?=i18n('Team');?></h2>
        <?php if (count($team) > 0): ?>
          <ul class="tk-team">
            <?php foreach ($team as $member): ?>
              <li>
                <div class="tk-team-top">
                  <?=$member['user'];?>
                  <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1&amp;assignedto=1&amp;assignedusers=<?=$member['id'];?>" class="tk-team-open"><?=i18n('%(nb)d open', array('nb' => $member['open']));?></a>
                </div>
                <div class="tk-team-bar">
                  <?=tk_progress($member['total'] - $member['open'], 0, $member['open']);?>
                  <span><?=$member['percent'];?>%</span>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="tk-muted"><?=i18n('Nobody is assigned to a ticket yet.');?></p>
        <?php endif; ?>
        <?php if ($unassigned > 0): ?>
          <a class="tk-card-foot" href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1&amp;notassign=1">
            <i class="fas fa-user-slash"></i><?=(($unassigned == 1) ? i18n('1 open ticket nobody works on') : i18n('%(nb)d open tickets nobody works on', array('nb' => $unassigned)));?>
          </a>
        <?php endif; ?>
      </section>
    </aside>
  </div>
</div>
