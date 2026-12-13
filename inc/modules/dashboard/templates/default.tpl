<h1><?=i18n('Dashboard for %(nick)s', array('nick' => $nick));?></h1>

<?php $db_n = function ($nb) use ($ui_lang) { return i18nNumber($nb, $ui_lang); }; ?>
<div class="dashboard-layout db-layout">
  <aside class="dashboard-side db-side">

    <section class="db-hero">
      <div class="db-me">
        <a href="users/show/<?=$nick;?>" class="db-avatar"><img src="<?=$avatar;?>" alt="" /></a>
        <div class="db-me-text">
          <strong><?=$name;?></strong>
          <a href="users/show/<?=$nick;?>">@<?=$nick;?></a>
        </div>
        <a href="users/register/<?=$nick;?>" class="ms-icon-btn" title="<?=i18n('Edit profile');?>" aria-label="<?=i18n('Edit profile');?>"><i class="fas fa-user-cog"></i></a>
      </div>

      <dl class="db-stats">
        <div><dt><?=i18n('Projects');?></dt><dd><?=$db_n(count($projects));?></dd></div>
        <div><dt><?=i18n('Teams');?></dt><dd><?=$db_n(count($teams));?></dd></div>
        <div title="<?=i18n('Over the last %(nb)d days', array('nb' => $days));?>"><dt><?=i18n('Events');?></dt><dd><?=$db_n($events);?></dd></div>
      </dl>

      <nav class="db-actions" aria-label="<?=i18n('My account');?>">
        <a href="users/messages"><i class="far fa-envelope"></i><span><?=i18n('Messages');?></span><?php if ($unread > 0): ?><em class="db-badge" title="<?=i18n('Unread');?>"><?=$unread;?></em><?php endif; ?></a>
        <a href="users/briefcase"><i class="fas fa-briefcase"></i><span><?=i18n('Briefcase');?></span><?php if ($briefcase > 0): ?><em class="db-badge db-badge-soft"><?=$briefcase;?></em><?php endif; ?></a>
        <a href="users/show/<?=$nick;?>"><i class="far fa-id-badge"></i><span><?=i18n('User profile');?></span></a>
        <a href="projects/add"><i class="fas fa-folder-plus"></i><span><?=i18n('Add a project');?></span></a>
        <a href="teams/create"><i class="fas fa-users"></i><span><?=i18n('Create a team');?></span></a>
        <a href="paste"><i class="fas fa-code"></i><span><?=i18n('Snippets');?></span></a>
      </nav>
    </section>

    <section class="tk-card db-card db-projects">
      <h2><i class="far fa-folder"></i><?=i18n('My projects');?> <span class="tk-count"><?=count($projects);?></span>
        <a href="projects/add" class="ms-icon-btn db-add" title="<?=i18n('Add a project');?>" aria-label="<?=i18n('Add a project');?>"><i class="fas fa-plus"></i></a>
      </h2>
      <?php if (count($projects) > 0): ?>
        <ul class="db-list">
          <?php foreach ($projects as $i => $project): ?>
            <?php if ($i == 6): ?></ul><details class="db-more"><summary><?=i18n('Show %(nb)d more', array('nb' => count($projects) - 6));?></summary><ul class="db-list"><?php endif; ?>
            <li>
              <a href="project/<?=$project['dbname'];?>" class="db-item">
                <img src="<?=$project['logourl'];?>" alt="" loading="lazy" />
                <span class="db-item-text">
                  <strong><?=$project['name'];?><?php if ($project['private']): ?> <i class="fas fa-lock" title="<?=i18n('Private');?>"></i><?php endif; ?></strong>
                  <small class="<?=(($project['is_leader']) ? 'db-role-lead' : '');?>"><?=$project['role'];?></small>
                </span>
              </a>
              <a href="dashboard/edit/<?=$project['dbname'];?>" class="ms-icon-btn db-edit" title="<?=i18n('Edit this project');?>" aria-label="<?=i18n('Edit this project');?>"><i class="fas fa-sliders-h"></i></a>
            </li>
          <?php endforeach; ?>
        </ul>
        <?php if (count($projects) > 6): ?></details><?php endif; ?>
      <?php else: ?>
        <div class="db-empty">
          <p><?=i18n('You are not working on any project yet.');?></p>
          <a href="projects/add" class="tk-btn tk-btn-small"><i class="fas fa-plus"></i><?=i18n('Add a project');?></a>
        </div>
      <?php endif; ?>
    </section>

    <section class="tk-card db-card db-teams">
      <h2><i class="fas fa-users"></i><?=i18n('My teams');?> <span class="tk-count"><?=count($teams);?></span>
        <a href="teams/create" class="ms-icon-btn db-add" title="<?=i18n('Create a team');?>" aria-label="<?=i18n('Create a team');?>"><i class="fas fa-plus"></i></a>
      </h2>
      <?php if (count($teams) > 0): ?>
        <ul class="db-list">
          <?php foreach ($teams as $team): ?>
            <li>
              <a href="teams/show/<?=$team['dbname'];?>" class="db-item">
                <img src="<?=$team['logourl'];?>" alt="" loading="lazy" />
                <span class="db-item-text">
                  <strong><?=$team['name'];?><?php if ($team['private']): ?> <i class="fas fa-lock" title="<?=i18n('Private');?>"></i><?php endif; ?></strong>
                  <small class="<?=(($team['leader']) ? 'db-role-lead' : '');?>"><?=(($team['leader']) ? i18n('Leader') : i18n('Member'));?></small>
                </span>
              </a>
              <?php if ($team['leader']): ?>
                <a href="teams/create/<?=$team['dbname'];?>" class="ms-icon-btn db-edit" title="<?=i18n('Edit this team');?>" aria-label="<?=i18n('Edit this team');?>"><i class="fas fa-sliders-h"></i></a>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <div class="db-empty">
          <p><?=i18n('You are not in any team yet.');?></p>
          <a href="teams/create" class="tk-btn tk-btn-small"><i class="fas fa-plus"></i><?=i18n('Create a team');?></a>
        </div>
      <?php endif; ?>
    </section>

  </aside>
  <div class="dashboard-main">

<?php $tl_icons = array('download' => 'fa-download', 'bugs' => 'fa-bug',
                         'news' => 'fa-newspaper', 'doc' => 'fa-book',
                         'browse' => 'fa-code', 'forum' => 'fa-comments',
                         'i18n' => 'fa-globe-africa'); ?>
      <div class="tl-board">
        <h2 class="tl-board-title"><i class="fas fa-stream fa-fw"></i><?=i18n('Personal timeline');?></h2>
        <?php foreach ($timeline as $output): ?>
          <section class="tl-day">
            <h2><span><?=$output[0];?></span><small><?=((count($output[1]) == 1) ? i18n('1 event') : i18n('%(nb)d events', array('nb' => count($output[1]))));?></small></h2>
            <ul class="timeline">
              <?php foreach ($output[1] as $item): ?>
                <li class="t-<?=$item['_type'];?>">
                  <span class="tl-dot" aria-hidden="true"><i class="fas <?=$tl_icons[$item['_type']] ?? 'fa-circle';?> fa-fw"></i></span>
                  <div class="tl-card">
                    <div class="tl-head">
                      <a href="project/<?=$item['prj_dbname'];?>" class="tl-project"><img src="<?=$item['prj_logo'];?>" alt="" /><span><?=$item['prj_name'];?></span></a>
                      <span class="title"><?=i18n('%(title)s by %(nick)s in %(type)s', array('title' => '<strong>'.$item['title'].'</strong>', 'nick' => $item['nick'], 'type' => $item['type']));?></span>
                      <time class="tl-time" title="<?=$item['idate'];?>"><?=mb_substr($item['time'], 0, 5);?></time>
                    </div>
                    <?php if (trim($item['text']) !== ''): ?><p class="content"><?=$item['text'];?></p><?php endif; ?>
                    <div class="tl-foot"><?=$item['author'];?><?=$item['ai'] ?? '';?><span class="text_minus"><?=$item['idate'];?></span></div>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endforeach; ?>
      </div>

  </div>
  <aside class="db-right">
    <section class="tk-card db-card db-filter">
      <h2><i class="fas fa-filter"></i><?=i18n('Filter the timeline');?>
        <?php if (!$tdefault): ?><a href="dashboard/" class="db-reset"><?=i18n('Reset');?></a><?php endif; ?>
      </h2>
      <p class="db-hint"><?=(($ttoday) ? i18n('Choose the events shown from your projects, over the last %(nb)d days.', array('nb' => $days))
                                       : i18n('Choose the events shown from your projects, over %(nb)d days until %(date)s.', array('nb' => $days, 'date' => $tdate_label)));?></p>
      <form action="<?=getURLbyTags($this->page);?>/" method="get" data-db-filter="1">
        <div class="tl-period db-period" role="radiogroup" aria-label="<?=i18n('Period');?>">
          <?php $db_periods = array(7 => i18n('7 days'), 30 => i18n('30 days'), 90 => i18n('3 months'), 365 => i18n('1 year'));
                if (!isset($db_periods[$days])) $db_periods[$days] = i18n('%(nb)d days', array('nb' => $days));
                ksort($db_periods); ?>
          <?php foreach ($db_periods as $nb => $label): ?>
            <label><input type="radio" name="days" value="<?=$nb;?>"<?=(($nb == $days) ? ' checked="checked"' : '');?> /><span><?=$label;?></span></label>
          <?php endforeach; ?>
        </div>
        <label class="tl-until db-until">
          <span><?=i18n('Until');?></span>
          <input type="date" name="date" value="<?=$tdate;?>" max="<?=date('Y-m-d');?>" />
        </label>
        <div class="db-kinds">
          <?php foreach ($filters as $f): ?>
            <label class="db-kind db-kind-<?=$f['kind'];?>">
              <input type="checkbox" name="<?=$f['key'];?>" value="1"<?=(($f['checked']) ? ' checked="checked"' : '');?> />
              <i class="<?=$f['icon'];?> fa-fw"></i><span><?=$f['label'];?></span>
            </label>
          <?php endforeach; ?>
        </div>
        <p class="db-filter-actions">
          <button type="submit" class="tk-btn tk-btn-small tk-btn-primary"><i class="fas fa-check"></i><?=i18n('Update');?></button>
        </p>
      </form>
      <div class="db-feeds">
        <span><i class="fas fa-rss"></i><?=i18n('Follow this timeline');?></span>
        <a href="<?=$feed_rss;?>" class="tk-btn tk-btn-small"><?=i18n('RSS');?></a>
        <a href="<?=$feed_atom;?>" class="tk-btn tk-btn-small"><?=i18n('Atom');?></a>
      </div>
    </section>
<?php $db_kinds = array('bugs' => i18n('Bugs'), 'browse' => i18n('Code'), 'download' => i18n('Download'), 'news' => i18n('News'),
                        'doc' => i18n('Documentation'), 'forum' => i18n('Forum'), 'i18n' => i18n('Internationalization'));
      $db_count = array();
      foreach ($timeline as $output) foreach ($output[1] as $item) $db_count[$item['_type']] = ($db_count[$item['_type']] ?? 0) + 1;
      arsort($db_count); ?>
    <?php if ($db_count): $db_max = max($db_count); ?>
    <section class="tk-card db-card tl-summary">
      <h2><i class="fas fa-chart-bar"></i><?=i18n('Over this period');?></h2>
      <ul>
        <?php foreach ($db_count as $kind => $nb): ?>
          <li class="t-<?=$kind;?>">
            <span class="tl-summary-name"><i class="fas <?=$tl_icons[$kind] ?? 'fa-circle';?> fa-fw"></i><?=$db_kinds[$kind] ?? $kind;?></span>
            <span class="tl-summary-bar"><span style="width: <?=round($nb / $db_max * 100);?>%"></span></span>
            <strong><?=$nb;?></strong>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
    <?php endif; ?>
  </aside>
</div>
