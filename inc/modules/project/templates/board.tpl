<?php require_once(__DIR__.'/tickets-ui.php'); ?>
<div class="tk tk-board-page">
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Board');?></h1>
      <?php if ($milestone !== FALSE): ?>
        <p><?=(($milestone_tickets == 1) ? i18n('1 ticket') : i18n('%(nb)d tickets', array('nb' => $milestone_tickets)));?></p>
      <?php endif; ?>
    </div>
    <div class="tk-head-actions">
      <?php if ($milestone !== FALSE): ?>
        <details class="tk-menu">
          <summary class="tk-btn"><i class="fas fa-flag"></i><?=$milestone;?><?=tk_version_status($milestone_status);?><i class="fas fa-caret-down tk-caret"></i></summary>
          <div class="tk-menu-panel">
            <strong class="tk-menu-title"><?=i18n('Switch milestone');?></strong>
            <?php foreach ($milestones as $m): ?>
              <a href="project/<?=$_dbname;?>/board/<?=rawurlencode(html_entity_decode($m['version']));?>"<?=(($m['version'] === $milestone) ? ' class="current"' : '');?>>
                <i class="fas fa-check tk-menu-check"></i>
                <span class="tk-menu-label"><?=$m['version'];?></span>
                <?=tk_version_status($m['status']);?>
                <span class="tk-menu-count"><?=i18n('%(open)d of %(total)d open', array('open' => $m['open'], 'total' => $m['total']));?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </details>
      <?php endif; ?>
      <a class="tk-btn tk-btn-primary" href="project/<?=$_dbname;?>/bugs/add"><i class="fas fa-plus"></i><?=i18n('New ticket');?></a>
    </div>
  </header>

  <?php if ($milestone === FALSE): ?>
    <div class="tk-empty">
      <i class="fas fa-columns"></i>
      <p><strong><?=i18n('No ticket is planned in a milestone yet.');?></strong></p>
      <p><?=i18n('Plan tickets in a milestone to follow them here.');?></p>
      <a class="tk-btn" href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1"><?=i18n('See the tickets');?></a>
    </div>
  <?php else: ?>

    <?php if (count($_all_tags) > 0): ?>
      <nav class="tk-chips" aria-label="<?=i18n('Tags');?>">
        <a href="<?=$link_str;?>" class="tk-chip<?=(($specified_tag === NULL) ? ' current' : '');?>"><?=i18n('Everything');?></a>
        <?php foreach ($_all_tags as $tag): ?>
          <a href="<?=$link_str;?>/tag:<?=rawurlencode(html_entity_decode($tag));?>" class="tk-chip<?=(($specified_tag === $tag) ? ' current' : '');?>"><i class="fas fa-tag"></i><?=$tag;?></a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>

    <?php $columns = array('todo'           => array(i18n('To do'), 'far fa-circle'),
                           'workinprogress' => array(i18n('Work in progress'), 'fas fa-play-circle'),
                           'done'           => array(i18n('Done'), 'fas fa-check-circle')); ?>
    <div class="tk-board">
      <?php foreach ($columns as $state => $col): ?>
        <section class="tk-col tk-col-<?=$state;?>">
          <header class="tk-col-head">
            <i class="<?=$col[1];?>"></i>
            <h2><?=$col[0];?></h2>
            <span class="tk-count"><?=count($tickets[$state]);?></span>
          </header>
          <div class="tk-col-body">
            <?php foreach ($tickets[$state] as $t): ?>
              <article class="tk-card-ticket tk-pr-border-<?=$t['priority'];?>">
                <div class="tk-card-top">
                  <?=tk_type($t['type'], FALSE);?>
                  <span class="tk-id">#<?=$t['id'];?></span>
                  <?=tk_priority($t['priority'], TRUE);?>
                </div>
                <h3><a href="project/<?=$_dbname;?>/bugs/show/<?=$t['id'];?>"><?=$t['name'];?></a></h3>
                <?php if (count($t['tags']) > 0): ?>
                  <div class="tk-tags"><?=tk_tags($t['tags'], $_dbname);?></div>
                <?php endif; ?>
                <footer class="tk-card-foot-row">
                  <?php if ($state == 'workinprogress' || $t['status'] == 'rejected'): ?>
                    <?=tk_status($t['status']);?>
                  <?php else: ?>
                    <span class="tk-muted"><?=$t['date'];?></span>
                  <?php endif; ?>
                  <span class="tk-card-icons">
                    <?php if ($t['attachments']): ?><i class="fas fa-paperclip" title="<?=i18n('Attachements');?>"></i><?php endif; ?>
                    <?php if ($t['answers'] > 0): ?><span title="<?=i18n('Comments');?>"><i class="far fa-comment"></i><?=$t['answers'];?></span><?php endif; ?>
                    <?=$t['assignee'];?>
                  </span>
                </footer>
              </article>
            <?php endforeach; ?>
            <?php if (count($tickets[$state]) == 0): ?>
              <p class="tk-col-empty"><?=i18n('Nothing here');?></p>
            <?php endif; ?>
          </div>
        </section>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
