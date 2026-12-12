<?php
$st_kinds = array('commits' => array(i18n('Commits'), 1),
                  'bugs'    => array(i18n('Tickets'), 2),
                  'forum'   => array(i18n('Topics'), 3),
                  'doc'     => array(i18n('Documentation edits'), 4));
$st_n = function ($nb) use ($_lang) { return i18nNumber($nb, $_lang); };
?>
<div class="tk st">
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Statistics');?></h1>
      <p><?=i18n('Activity since %(month)s', array('month' => $first_month));?></p>
    </div>
    <div class="tk-head-actions">
      <a class="tk-btn" href="project/<?=$_dbname;?>/statistics#st-activity"><i class="fas fa-chart-bar"></i><span class="tk-hide-sm"><?=i18n('Activity');?></span></a>
      <a class="tk-btn" href="project/<?=$_dbname;?>/statistics#st-code"><i class="fas fa-code"></i><span class="tk-hide-sm"><?=i18n('Source code');?></span></a>
    </div>
  </header>

  <section class="st-cards">
    <a class="tk-stat" href="project/<?=$_dbname;?>/browse"><i class="fas fa-code-branch st-c1"></i><strong><?=$o_commits;?></strong><span><?=i18n('commits');?></span></a>
    <a class="tk-stat" href="project/<?=$_dbname;?>/bugs"><i class="fas fa-bug st-c2"></i><strong><?=$o_bugs;?></strong><span><?=i18n('tickets');?></span></a>
    <a class="tk-stat" href="project/<?=$_dbname;?>/forum"><i class="fas fa-comments st-c3"></i><strong><?=$o_forum;?></strong><span><?=i18n('topics');?></span></a>
    <a class="tk-stat" href="project/<?=$_dbname;?>/doc"><i class="fas fa-book st-c4"></i><strong><?=$o_doc;?></strong><span><?=i18n('documentation pages');?></span></a>
    <a class="tk-stat" href="project/<?=$_dbname;?>/news"><i class="far fa-newspaper st-c0"></i><strong><?=$o_news;?></strong><span><?=i18n('news');?></span></a>
    <a class="tk-stat" href="project/<?=$_dbname;?>/download"><i class="fas fa-download st-c0"></i><strong><?=$overalldownload;?></strong><span><?=i18n('downloads');?></span></a>
  </section>

  <div class="tk-layout">
    <div class="tk-main">
      <section class="tk-card st-chart-card" id="st-activity">
        <div class="st-card-head">
          <h2><i class="fas fa-chart-bar"></i><?=i18n('Activity by month');?></h2>
          <?php if ($nb_months > 12): ?>
            <div class="st-range" role="group" aria-label="<?=i18n('Period');?>">
              <button type="button" data-st-range="12" class="st-range-on"><?=i18n('12 months');?></button>
              <?php if ($nb_months > 24): ?><button type="button" data-st-range="24"><?=i18n('2 years');?></button><?php endif; ?>
              <button type="button" data-st-range="0"><?=i18n('All');?></button>
            </div>
          <?php endif; ?>
        </div>
        <ul class="st-legend">
          <?php foreach ($st_kinds as $kind => $k): ?>
            <li><span class="st-swatch st-bg<?=$k[1];?>"></span><?=$k[0];?> <strong><?=$st_n($totals[$kind]);?></strong></li>
          <?php endforeach; ?>
        </ul>
        <div class="st-chart">
          <canvas id="st-activity-chart" role="img" aria-label="<?=i18n('Commits, tickets, topics and documentation edits by month');?>"></canvas>
        </div>
        <script type="application/json" id="st-activity-data"><?=json_encode(array('labels' => $chart['labels'], 'titles' => $chart['titles'],
            'series' => array(array('label' => $st_kinds['commits'][0], 'data' => $chart['commits']),
                              array('label' => $st_kinds['bugs'][0], 'data' => $chart['bugs']),
                              array('label' => $st_kinds['forum'][0], 'data' => $chart['forum']),
                              array('label' => $st_kinds['doc'][0], 'data' => $chart['doc']))), JSON_HEX_TAG | JSON_HEX_AMP);?></script>
        <details class="st-table">
          <summary><i class="fas fa-table"></i><?=i18n('See the numbers');?></summary>
          <div class="st-table-scroll">
            <table>
              <thead>
                <tr>
                  <th scope="col"><?=i18n('Month');?></th>
                  <?php foreach ($st_kinds as $k): ?><th scope="col"><span class="st-swatch st-bg<?=$k[1];?>"></span><?=$k[0];?></th><?php endforeach; ?>
                </tr>
              </thead>
              <?php foreach ($years as $year => $y): ?>
                <tbody>
                  <tr class="st-year">
                    <th scope="row"><?=$year;?></th>
                    <?php foreach ($st_kinds as $kind => $k): ?><td><?=$st_n($y['total'][$kind]);?></td><?php endforeach; ?>
                  </tr>
                  <?php foreach ($y['months'] as $m): ?>
                    <tr>
                      <th scope="row"><?=$months[$m['month']];?></th>
                      <?php foreach ($st_kinds as $kind => $k): ?><td<?=(($m[$kind] == 0) ? ' class="st-zero"' : '');?>><?=$st_n($m[$kind]);?></td><?php endforeach; ?>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              <?php endforeach; ?>
            </table>
          </div>
        </details>
      </section>

      <section class="tk-card" id="st-code">
        <div class="st-card-head">
          <h2><i class="fas fa-code"></i><?=i18n('Source code');?></h2>
        </div>
        <?php if (!$cstats_exists): ?>
          <div class="st-empty">
            <i class="fas fa-microscope"></i>
            <p><?=i18n('The source code of this project has not been analyzed yet.');?></p>
          </div>
        <?php else: ?>
          <div class="st-code-facts">
            <div><span class="tk-muted"><?=i18n('Mostly written in');?></span><a href="projects/browse/language/<?=$cstats_main['key'];?>"><strong><?=$cstats_main['name'];?></strong></a></div>
            <div><span class="tk-muted"><?=i18n('Lines of code');?></span><strong><?=$cstats_code;?></strong></div>
            <div><span class="tk-muted"><?=i18n('Files');?></span><strong><?=$cstats_files;?></strong></div>
            <div><span class="tk-muted"><?=i18n('Comments');?></span><strong><?=$st_n($cstats_ratio);?>%</strong></div>
          </div>

          <div class="st-langbar" role="img" aria-label="<?=i18n('Share of each language in the lines of code');?>">
            <?php foreach ($cstats_bar as $b): ?>
              <span class="st-bg<?=$b['slot'];?>" style="width: <?=max(0.5, $b['share']);?>%" title="<?=$b['name'];?> · <?=$b['share'];?>%"></span>
            <?php endforeach; ?>
          </div>
          <ul class="st-legend st-legend-langs">
            <?php foreach ($cstats_bar as $b): ?>
              <li><span class="st-swatch st-bg<?=$b['slot'];?>"></span><?=$b['name'];?> <span class="tk-muted"><?=$st_n($b['share']);?>%</span></li>
            <?php endforeach; ?>
          </ul>

          <div class="st-table-scroll">
            <table class="st-code-table">
              <thead>
                <tr>
                  <th scope="col"><?=i18n('Language');?></th>
                  <th scope="col"><?=i18n('Files');?></th>
                  <th scope="col"><?=i18n('Code lines');?></th>
                  <th scope="col"><?=i18n('Comment lines');?></th>
                  <th scope="col"><?=i18n('Comment ratio');?></th>
                  <th scope="col"><?=i18n('Total lines');?></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($cstats_langs as $l): ?>
                  <tr>
                    <th scope="row"><span class="st-swatch st-bg<?=$l['slot'];?>"></span><a href="projects/browse/language/<?=$l['key'];?>"><?=$l['name'];?></a></th>
                    <td><?=$l['files'];?></td>
                    <td><strong><?=$l['code'];?></strong></td>
                    <td><?=$l['comments'];?></td>
                    <td><?=$st_n($l['ratio']);?>%</td>
                    <td><?=$l['lines'];?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </section>
    </div>

    <aside class="tk-side">
      <section class="tk-card">
        <h2><i class="fas fa-tachometer-alt"></i><?=i18n('Pace');?></h2>
        <dl class="st-facts">
          <div><dt><?=i18n('Commits per month');?></dt><dd><?=$st_n($average_commits);?></dd></div>
          <div><dt><?=i18n('Contributions per month');?></dt><dd><?=$st_n($average_contribs);?></dd></div>
          <div><dt><?=i18n('Commits in the last 30 days');?></dt><dd><?=$st_n($recent_commits);?>
            <?php if ($recent_commits != $previous_commits): ?>
              <span class="st-trend <?=(($recent_commits > $previous_commits) ? 'st-up' : 'st-down');?>" title="<?=i18n('%(nb)d in the 30 days before', array('nb' => $previous_commits));?>"><i class="fas <?=(($recent_commits > $previous_commits) ? 'fa-arrow-up' : 'fa-arrow-down');?>"></i><?=abs($recent_commits - $previous_commits);?></span>
            <?php endif; ?></dd></div>
          <?php if ($busiest): ?>
            <div><dt><?=i18n('Busiest month');?></dt><dd><?=$busiest['title'];?> <span class="tk-muted">(<?=$st_n($busiest['nb']);?>)</span></dd></div>
          <?php endif; ?>
          <div><dt><?=i18n('Visits');?></dt><dd><?=$visits;?> <span class="tk-muted" title="<?=i18n('Share of the visits of the forge');?>">(<?=$st_n($popularity);?>%)</span></dd></div>
        </dl>
      </section>

      <section class="tk-card">
        <h2><i class="fas fa-users"></i><?=i18n('Committers');?> <span class="tk-count"><?=$committers_total;?></span></h2>
        <?php if (count($committers) == 0): ?>
          <p class="tk-muted st-side-text"><?=i18n('No commit has been recorded yet.');?></p>
        <?php else: ?>
          <ol class="st-people">
            <?php foreach ($committers as $c): ?>
              <li>
                <div class="st-people-top"><span class="st-people-name"><?=$c['name'];?></span><span class="tk-muted"><?=$c['nb'];?> · <?=$st_n($c['percent']);?>%</span></div>
                <div class="st-people-bar"><span style="width: <?=$c['width'];?>%"></span></div>
              </li>
            <?php endforeach; ?>
          </ol>
          <?php if ($committers_others['people'] > 0): ?>
            <p class="tk-muted st-side-text"><?=i18n('And %(people)d others: %(nb)s commits.', array('people' => $committers_others['people'], 'nb' => $committers_others['nb']));?></p>
          <?php endif; ?>
        <?php endif; ?>
      </section>
    </aside>
  </div>
</div>
