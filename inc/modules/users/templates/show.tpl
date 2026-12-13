<?php
$pf_n = function ($nb) use ($ui_lang) { return i18nNumber($nb, $ui_lang); };
$pf_levels = array('administrator' => array(i18n('Administrator'), 'fas fa-shield-alt'),
                   'banned'        => array(i18n('Banned'), 'fas fa-ban'));
?>
<div class="tk pf">
  <section class="pf-hero">
    <img class="pf-avatar" src="<?=$avatar;?>" alt="" />
    <div class="pf-ident">
      <h1>
        <?=(($name !== '') ? $name : $nick);?>
        <?php if (isset($pf_levels[$level])): ?>
          <span class="pf-level pf-level-<?=$level;?>"><i class="<?=$pf_levels[$level][1];?>"></i><?=$pf_levels[$level][0];?></span>
        <?php endif; ?>
      </h1>
      <p class="pf-nick">@<?=$nick;?></p>
      <?php if ($level != 'deleted'): ?>
        <ul class="pf-meta">
          <li title="<?=$since_rel;?>"><i class="far fa-calendar-alt"></i><?=i18n('Member since %(date)s', array('date' => $since));?></li>
          <?php if ($last_active !== ''): ?>
            <li><i class="fas fa-bolt"></i><?=i18n('Last contribution: %(date)s', array('date' => mb_strtolower(rtrim($last_active, '.'))));?></li>
          <?php endif; ?>
          <?php if ($website !== ''): ?>
            <li><i class="fas fa-link"></i><a href="<?=$website;?>" rel="nofollow noopener"><?=$website_label;?></a></li>
          <?php endif; ?>
        </ul>
      <?php endif; ?>
    </div>
    <?php if ($level != 'deleted'): ?>
      <div class="pf-actions">
        <?php if ($can_message): ?>
          <a class="tk-btn tk-btn-primary" href="users/messages/new/<?=$nick;?>"><i class="fas fa-paper-plane"></i><?=i18n('Send a message');?></a>
        <?php endif; ?>
        <?php if ($email !== ''): ?>
          <a class="tk-btn" href="mailto:<?=$email;?>" title="<?=i18n('Send a mail to this user');?>"><i class="far fa-envelope"></i><span class="tk-hide-sm"><?=i18n('Email');?></span></a>
        <?php endif; ?>
        <?php if ($jid !== ''): ?>
          <a class="tk-btn" href="xmpp:<?=$jid;?>" title="<?=i18n('Contact this user by XMPP');?>"><i class="fas fa-comment-dots"></i><span class="tk-hide-sm">XMPP</span></a>
        <?php endif; ?>
        <?php if ($can_edit): ?>
          <a class="tk-btn" href="users/register/<?=$nick;?>"><i class="fas fa-user-edit"></i><?=(($is_me) ? i18n('Edit my profile') : i18n('Edit the profile'));?></a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </section>

  <?php if ($level == 'deleted'): ?>
    <section class="tk-card tk-empty">
      <i class="fas fa-user-slash"></i>
      <p><?=i18n('This user has been deleted.');?></p>
    </section>
  <?php else: ?>

    <?php if (count($stats) > 0): ?>
      <section class="pf-stats" aria-label="<?=i18n('Contributions');?>">
        <?php foreach ($stats as $st): ?>
          <div class="pf-stat pf-stat-<?=$st['key'];?>">
            <i class="<?=$st['icon'];?>"></i>
            <strong><?=$pf_n($st['nb']);?></strong>
            <span><?=mb_strtolower($st['label']);?></span>
          </div>
        <?php endforeach; ?>
      </section>
    <?php endif; ?>

    <div class="tk-layout">
      <div class="tk-main">
        <section class="tk-card pf-calendar-card">
          <h2><i class="fas fa-th"></i><?=i18n('Activity');?>
            <span class="pf-calendar-total"><?=i18n('%(nb)s contributions in the last year', array('nb' => $pf_n($year_total)));?></span></h2>
          <div class="pf-calendar-scroll">
            <div class="pf-calendar" role="img" aria-label="<?=i18n('%(nb)s contributions in the last year', array('nb' => $pf_n($year_total)));?>">
              <div class="pf-cal-months">
                <?php foreach ($weeks as $w => $col): ?><span><?=$month_labels[$w] ?? '';?></span><?php endforeach; ?>
              </div>
              <div class="pf-cal-body">
                <div class="pf-cal-days"><span></span><span><?=$day_names[0];?></span><span></span><span><?=$day_names[1];?></span><span></span><span><?=$day_names[2];?></span><span></span></div>
                <div class="pf-cal-grid">
                  <?php foreach ($weeks as $col): ?>
                    <div class="pf-cal-week">
                      <?php foreach ($col as $day): ?>
                        <?php if ($day === NULL): ?><span class="pf-cal-day pf-cal-none"></span>
                        <?php else: ?><span class="pf-cal-day pf-l<?=$day['level'];?>" title="<?=$day['title'];?>"></span><?php endif; ?>
                      <?php endforeach; ?>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
          <div class="pf-cal-legend" aria-hidden="true">
            <?=i18n('Less');?>
            <span class="pf-cal-day pf-l0"></span><span class="pf-cal-day pf-l1"></span><span class="pf-cal-day pf-l2"></span><span class="pf-cal-day pf-l3"></span><span class="pf-cal-day pf-l4"></span>
            <?=i18n('More');?>
          </div>
        </section>

        <section class="tk-card">
          <h2><i class="fas fa-cube"></i><?=i18n('Projects');?> <span class="tk-count"><?=count($projects);?></span></h2>
          <?php if (count($projects) > 0): ?>
            <ul class="pf-projects">
              <?php foreach ($projects as $p): ?>
                <li>
                  <a class="pf-project" href="project/<?=$p['dbname'];?>">
                    <img src="<?=$p['logourl'];?>" alt="" />
                    <span class="pf-project-body">
                      <span class="pf-project-top">
                        <strong><?=$p['name'];?></strong>
                        <?php if ($p['private']): ?><i class="fas fa-lock" title="<?=i18n('Private project');?>"></i><?php endif; ?>
                      </span>
                      <span class="pf-role<?=(($p['is_leader']) ? ' pf-role-lead' : '');?>"><?=$p['role'];?></span>
                      <?php if ($p['text'] !== ''): ?><span class="pf-project-text"><?=$p['text'];?></span><?php endif; ?>
                      <span class="pf-project-facts">
                        <?php if ($p['category']): ?><span><i class="far fa-folder"></i><?=$p['category']['name'];?></span><?php endif; ?>
                        <span><i class="fas fa-download"></i><?=$pf_n($p['downloads']);?></span>
                        <?php if ($p['contributions'] > 0): ?><span title="<?=i18n('Contributions');?>"><i class="fas fa-bolt"></i><?=$pf_n($p['contributions']);?></span><?php endif; ?>
                      </span>
                    </span>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
          <?php if (count($also) > 0): ?>
            <div class="pf-also">
              <h3><?=i18n('Also contributed to');?></h3>
              <ul class="pf-chips">
                <?php foreach ($also as $a): ?>
                  <li><a href="project/<?=$a['dbname'];?>"><img src="<?=$a['logourl'];?>" alt="" /><?=$a['name'];?> <em><?=$pf_n($a['nb']);?></em></a></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>
          <?php if (count($projects) == 0 && count($also) == 0): ?>
            <p class="tk-empty"><?=(($is_me) ? i18n('You are not a member of any project yet.') : i18n('%(nick)s is not a member of any project yet.', array('nick' => $nick)));?></p>
          <?php endif; ?>
        </section>
      </div>

      <aside class="tk-side">
        <section class="tk-card">
          <h2><i class="fas fa-history"></i><?=i18n('Recent activity');?></h2>
          <?php if (count($recent) > 0): ?>
            <ol class="pf-feed">
              <?php foreach ($recent as $r): ?>
                <li class="pf-feed-<?=$r['type'];?>">
                  <span class="pf-feed-icon"><i class="<?=$r['icon'];?>"></i></span>
                  <div>
                    <p class="pf-feed-what"><?=$r['what'];?></p>
                    <a class="pf-feed-title" href="<?=$r['url'];?>"><?=$r['title'];?></a><?=$r['ai'];?>
                    <time title="<?=$r['full'];?>"><?=$r['date'];?></time>
                  </div>
                </li>
              <?php endforeach; ?>
            </ol>
          <?php else: ?>
            <p class="tk-empty"><?=i18n('No contribution yet.');?></p>
          <?php endif; ?>
        </section>

        <?php if (count($teams) > 0): ?>
          <section class="tk-card">
            <h2><i class="fas fa-users"></i><?=i18n('Teams');?> <span class="tk-count"><?=count($teams);?></span></h2>
            <ul class="pf-teams">
              <?php foreach ($teams as $t): ?>
                <li><a href="<?=$t['url'];?>"><img src="<?=$t['logourl'];?>" alt="" /><span><?=$t['name'];?></span><?php if ($t['leader']): ?><em><?=i18n('Leader');?></em><?php endif; ?></a></li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endif; ?>
      </aside>
    </div>
  <?php endif; ?>
</div>
