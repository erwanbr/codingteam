<?php
  $hm_sorts = array(
      array('popularity', '', 'fas fa-fire', i18n('Trending')),
      array('downloads', 'downloads:desc', 'fas fa-download', i18n('Most downloaded')),
      array('date', 'date:desc', 'fas fa-seedling', i18n('Most recent')),
      array('name', 'name:asc', 'fas fa-sort-alpha-down', i18n('Project name')));
  $hm_icons = array('calculation' => 'fa-square-root-alt', 'database' => 'fa-database', 'financial' => 'fa-coins',
      'game' => 'fa-gamepad', 'hardware' => 'fa-microchip', 'image' => 'fa-palette', 'multimedia' => 'fa-music',
      'network' => 'fa-globe', 'office' => 'fa-briefcase', 'os' => 'fa-desktop', 'programming' => 'fa-code',
      'science' => 'fa-flask', 'security' => 'fa-shield-alt', 'system' => 'fa-cogs', 'text' => 'fa-font',
      'education' => 'fa-graduation-cap', 'other' => 'fa-shapes');
?>
<div class="tk hm">
  <?php if ($is_home): ?>
    <section class="hm-hero">
      <div class="hm-hero-text">
        <span class="hm-eyebrow"><i class="fas fa-code-branch"></i><?=$forge_title;?></span>
        <h1><?=($static ? $static['title'] : i18n('Build free software together'));?></h1>
        <?php if ($static): ?>
          <div class="usertextcontent hm-hero-intro"><?=$static['content'];?></div>
        <?php else: ?>
          <p class="hm-hero-intro"><?=i18n('Host your code, follow its tasks, publish its releases and translate it, with everyone who wants to help.');?></p>
        <?php endif; ?>

        <form class="hm-search" action="search/" method="get" role="search">
          <i class="fas fa-search"></i>
          <input type="search" name="keyword" maxlength="255" placeholder="<?=i18n('Find a project, a task, a snippet…');?>" aria-label="<?=i18n('Search');?>" />
          <button type="submit" class="tk-btn tk-btn-primary"><?=i18n('Search');?></button>
        </form>

        <div class="hm-hero-actions">
          <?php if ($is_logged && $allow_adding): ?>
            <a class="tk-btn" href="projects/add"><i class="fas fa-plus"></i><?=i18n('Add a project');?></a>
          <?php elseif (!$is_logged && $allow_registration): ?>
            <a class="tk-btn" href="users/register"><i class="fas fa-user-plus"></i><?=i18n('Join the forge');?></a>
          <?php endif; ?>
          <a class="tk-btn" href="paste"><i class="fas fa-code"></i><?=i18n('Share a snippet');?></a>
        </div>
      </div>

      <ul class="hm-hero-stats">
        <li><strong><?=$stats_projects;?></strong><span><?=i18n('Projects');?></span></li>
        <li><strong><?=$stats_users;?></strong><span><?=i18n('Members');?></span></li>
        <li><strong><?=$stats_ci;?></strong><span><?=i18n('Commits');?></span></li>
        <li><strong><?=$stats_bugs;?></strong><span><?=i18n('Tasks');?></span></li>
      </ul>
    </section>
  <?php else: ?>
    <nav class="tk-crumbs">
      <a href="index"><?=i18n('Projects');?></a><span class="tk-crumbs-sep">/</span>
      <?php if ($show_subcategories): ?>
        <a href="index/default/category/<?=$cat_key;?>"><?=$cat_value;?></a>
      <?php else: ?>
        <span><?=i18n('Browse');?></span>
      <?php endif; ?>
    </nav>
    <header class="tk-head">
      <div class="tk-head-title">
        <h1><?=$subtitle;?></h1>
      </div>
      <div class="tk-head-actions">
        <a class="tk-btn" href="index"><i class="fas fa-times"></i><?=i18n('All the projects');?></a>
      </div>
    </header>
    <?php if ($show_subcategories && $subcats): ?>
      <nav class="hm-chips" aria-label="<?=i18n('Subcategories');?>">
        <?php foreach ($subcats as $key => $value): ?>
          <a href="index/default/category/<?=$key;?>"<?=(($key == $this->page[4]) ? ' class="tk-current" aria-current="page"' : '');?>><?=$value;?></a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>
  <?php endif; ?>

  <div class="tk-layout">
    <div class="tk-main">
      <section class="tk-card hm-projects">
        <div class="hm-projects-head">
          <h2><i class="fas fa-folder-open"></i><?=i18n('Projects');?><span class="tk-count"><?=$nb_prj;?></span></h2>
          <nav class="hm-sort" aria-label="<?=i18n('Sort the projects');?>">
            <?php foreach ($hm_sorts as $sort): ?>
              <a href="index/default<?=$link.$sort[1];?>"<?=(($orderby == $sort[0]) ? ' class="tk-current" aria-current="true"' : '');?>><i class="<?=$sort[2];?>"></i><span><?=$sort[3];?></span></a>
            <?php endforeach; ?>
          </nav>
        </div>

        <?php if ($nb_prj > 15): ?>
          <form action="search/" method="get" class="hm-filter" role="search">
            <input type="hidden" name="in" value="projects" />
            <i class="fas fa-filter"></i>
            <input type="search" name="keyword" placeholder="<?=i18n('Find among %(n)s projects', array('n' => $nb_prj));?>" aria-label="<?=i18n('Find a project by its name');?>" />
            <button type="submit" class="tk-btn tk-btn-small"><?=i18n('Find');?></button>
          </form>
        <?php endif; ?>

        <?php if ($nb_prj > 0): ?>
          <ul class="hm-list">
            <?php foreach ($projects as $project): ?>
              <li class="hm-project">
                <img src="<?=$project['logourl'];?>" alt="" class="hm-logo" loading="lazy" />
                <div class="hm-project-text">
                  <h3><a href="project/<?=$project['dbname'];?>"><?=$project['name'];?></a></h3>
                  <?php if ($project['text'] !== ''): ?><p><?=$project['text'];?></p><?php endif; ?>
                  <span class="hm-cats">
                    <?php foreach ($project['categories'] as $cat): ?>
                      <a href="<?=$cat['URL'];?>"><?=$cat['name'];?></a>
                    <?php endforeach; ?>
                  </span>
                </div>
                <div class="hm-project-meta">
                  <span title="<?=i18n('Downloads');?>"><i class="fas fa-download"></i><?=$project['downloads'];?></span>
                  <span title="<?=i18n('Created on');?>"><i class="far fa-calendar"></i><?=$project['date'];?></span>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <div class="tk-empty"><i class="fas fa-folder-open"></i><p><?=$noproject;?></p></div>
        <?php endif; ?>

        <?php if ($nb_prj > 15): ?>
          <div class="pagination_box hm-pagination">
            <div class="pagination_list"><?=str_replace('<strong>…</strong>', '<span class="hm-gap">…</span>', $pagination['list']);?></div>
            <div class="pagination_infos"><?=$pagination['infos'];?></div>
          </div>
        <?php endif; ?>
      </section>

      <?php if ($is_home && $home_news): ?>
        <section class="tk-card hm-news-card">
          <h2><i class="fas fa-newspaper"></i><?=i18n('News from the projects');?></h2>
          <div class="hm-news">
            <?php foreach ($home_news as $news): ?>
              <article class="hm-news-item">
                <a href="project/<?=$news['dbname'];?>" class="hm-news-project"><img src="<?=$news['logourl'];?>" alt="" loading="lazy" /><?=$news['project'];?></a>
                <h3><a href="<?=$news['link'];?>"><?=$news['title'];?></a></h3>
                <?php if ($news['text'] !== ''): ?><p><?=$news['text'];?></p><?php endif; ?>
                <small><i class="far fa-clock"></i><?=$news['date'];?><?php if ($news['author'] !== ''): ?> · <a href="users/show/<?=$news['author'];?>">@<?=$news['author'];?></a><?php endif; ?></small>
              </article>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>
    </div>

    <aside class="tk-side">
      <?php if ($home_categories): ?>
        <section class="tk-card hm-side-card">
          <h2><i class="fas fa-th-large"></i><?=i18n('Categories');?></h2>
          <ul class="hm-categories">
            <?php foreach ($home_categories as $cat): ?>
              <li><a href="index/default/category/<?=$cat['key'];?>"<?=(($listby == 'category' && isset($cat_key) && $cat_key == $cat['key']) ? ' class="tk-current"' : '');?>>
                <i class="fas <?=($hm_icons[$cat['key']] ?? 'fa-folder');?> fa-fw"></i><span><?=$cat['name'];?></span><em><?=$cat['count'];?></em></a></li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endif; ?>

      <?php if ($home_tags): ?>
        <section class="tk-card hm-side-card">
          <h2><i class="fas fa-hashtag"></i><?=i18n('Popular tags');?></h2>
          <p class="hm-tags">
            <?php foreach ($home_tags as $tag): ?>
              <a href="projects/browse/tags/<?=$tag['url'];?>">#<?=$tag['name'];?><em><?=$tag['count'];?></em></a>
            <?php endforeach; ?>
          </p>
        </section>
      <?php endif; ?>

      <?php if ($home_contributors): ?>
        <section class="tk-card hm-side-card">
          <h2><i class="fas fa-award"></i><?=i18n('Most active contributors');?></h2>
          <p class="hm-side-lead"><?=i18n('Commits of the last 90 days');?></p>
          <ol class="hm-contributors">
            <?php foreach ($home_contributors as $c): ?>
              <li>
                <span class="hm-initial"><?=$c['initial'];?></span>
                <span class="hm-contrib-text">
                  <strong><?=$c['name'];?></strong>
                  <span class="hm-bar"><span style="width: <?=$c['share'];?>%;"></span></span>
                </span>
                <em><?=$c['commits'];?></em>
              </li>
            <?php endforeach; ?>
          </ol>
        </section>
      <?php endif; ?>
    </aside>
  </div>

  <?php if ($is_home): ?>
  <?php $hm_life_icons = array('projects' => 'fa-folder-open', 'users' => 'fa-users', 'bugs' => 'fa-tasks',
                                'commits' => 'fa-code-branch', 'forum' => 'fa-comments', 'doc' => 'fa-book'); ?>
  <section class="hm-life">
    <h2><i class="fas fa-heartbeat"></i><?=i18n('Life of the forge');?></h2>
    <div class="homestats" id="homestats">
    <?php foreach ($stats_cards as $card): ?>
      <details class="statcard statcard<?=$card['num'];?>" name="homestats">
        <summary>
          <span class="statcard_icon"><i class="fas <?=($hm_life_icons[$card['key']] ?? 'fa-chart-bar');?>"></i></span>
          <span class="statcard_label"><?=$card['label'];?></span>
          <span class="statcard_trend<?php if ($card['recent'] == 0): ?> statcard_trend_none<?php endif; ?>"><?=$card['trend'];?></span>
          <svg class="statcard_spark" viewBox="0 0 120 30" preserveAspectRatio="none" role="img" aria-label="<?=i18n('Last 12 months');?>">
    <?php foreach ($card['series'] as $n => $point): ?>
    <?php $h = $point['count'] > 0 ? max(2, round(28 * $point['count'] / $card['max'])) : 1; ?>
            <rect x="<?=$n * 10;?>" y="<?=30 - $h;?>" width="8" height="<?=$h;?>" data-month="<?=$point['month'];?>" data-count="<?=$point['count'];?>"><title><?=$point['month'];?> : <?=$point['count'];?></title></rect>
    <?php endforeach; ?>
          </svg>
          <span class="statcard_more" aria-hidden="true"><i class="fas fa-chevron-down"></i></span>
        </summary>
        <div class="statcard_detail">
          <h3><?=$card['latest_title'];?></h3>
    <?php if (count($card['latest']) > 0): ?>
          <ul>
    <?php foreach ($card['latest'] as $item): ?>
            <li><a href="<?=$item['link'];?>"><?=$item['name'];?></a>
              <span class="text_minus"><?php if ($item['info'] !== ''): ?><?=$item['info'];?> · <?php endif; ?><?=$item['date'];?></span></li>
    <?php endforeach; ?>
          </ul>
    <?php else: ?>
          <p><em><?=i18n('Nothing public yet.');?></em></p>
    <?php endif; ?>
        </div>
      </details>
    <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
</div>
<script type="text/javascript" src="public/home-stats.js?v=<?=filemtime(CT_BASEDIR.'/public/home-stats.js');?>"></script>
