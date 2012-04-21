<? if ($_homepagestyle_ == 'enterprise'): ?>

  <? if ($static): ?>
    <h1><?=$static['title'];?></h1>
    <?=$static['content'];?>
  <? endif; ?>

  <div class="center" style="margin-top: 10px;"><?=$stats;?></div>
  <hr />

  <h2><?=i18n('Projects news');?></h2>

  <?php foreach($news as $new): ?>
    <div class="project-news-sum">
      <h2><a href="<?=$new['link'];?>" title="<?=$new['title'];?>"><?=$new['news_full'];?></a></h2>

      <div class="content">
        <?=$new['text'];?>

        <p class="infos">
          <?=$new['infos_a'];?> - <span title="<?=$new['infos_date'];?>"><?=$new['infos_b'];?></span> - <?=$new['project'];?>
        </p>
      </div>
    </div>
  <?php endforeach; ?>

<? else: ?>

  <? if ($static): ?>
    <h3><?=$static['title'];?></h3>
    <?=$static['content'];?>
  <? endif; ?>

  <div class="center" style="margin-top: 10px;"><?=$stats;?></div>
  <hr />

  <div style="width: 38%;float: right;margin-top: -0.9em;">
    <h4><?=i18n('Latest commits');?></h4>

    <ul>
    <?php foreach($commits as $commit): ?>
      <li class="background_normal"><a href="<?=$commit['link'];?>" title="<?=$commit['title'];?>">
        <strong><?=$commit['log'];?></strong></a><br />
        <span style="font-style: italic;font-size: 0.8em;" class="text_normal">
          <?=$commit['infos'];?></span>
      </li>
    <?php endforeach; ?>
    </ul>
  </div>

  <div style="width: 60%;">
    <h4><?=i18n('Projects news');?></h4>

    <ul>
    <?php foreach($news as $new): ?>
      <li class="background_normal"><a href="<?=$new['link'];?>" title="<?=$new['title'];?>">
        <strong><?=$new['news'];?></strong></a><br />
        <span style="font-style: italic;font-size: 0.8em;" class="text_normal">
          <?=$new['infos_a'];?> - <span title="<?=$new['infos_date'];?>"><?=$new['infos_b'];?></span> - <?=$new['project'];?></span></li>
    <?php endforeach; ?>
    </ul>
  </div>

  <div style="margin-top: 15px;width: 100%;clear: both;">
    <h4><?=i18n('Projects categories');?></h4>

    <ul>
    <?php foreach($categories as $category): ?>
      <li style="float: left;width: 31%;">
        <a href="<?=$category['link'];?>"><?=$category['title'];?></a></li>
    <?php endforeach; ?>
    </ul>
  </div>

  <div style="float: right;padding: 15px 5px 5px 5px;clear: left;width: 48%;">
    <h4><?=i18n('Most downloaded projects');?></h4>

    <table style="width: 100%;">
      <thead>
        <tr>
          <th><?=i18n('Project name');?></th>
          <th style="width: 20%;"><?=i18n('Downloads');?></th>
        </tr>
      </thead>
      <tfoot>
        <tr>
          <td colspan="2" style="text-align: right;font-weight: bold;">
            <a href="projects/browse/downloads:desc"><?=i18n('More »');?></a></td>
        </tr>
      </tfoot>
      <tbody>
      <?php foreach($downloaded_projects as $project): ?>
        <tr>
         <td><a href="<?=$project['link'];?>"><?=$project['name'];?></a></td>
         <td class="center"><strong><?=$project['downloads'];?></strong></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div style="padding: 15px 5px 5px 5px;clear: left;width: 48%;">
    <h4><?=i18n('Latest projects');?></h4>

    <table style="width: 100%;">
      <thead>
        <tr>
          <th><?=i18n('Project name');?></th>
          <th style="width: 20%;"><?=i18n('Registered');?></th>
        </tr>
      </thead>
      <tfoot>
        <tr>
          <td colspan="2" style="text-align: right;font-weight: bold;">
            <a href="projects/browse"><?=i18n('More »');?></a></td>
        </tr>
      </tfoot>
      <tbody>
      <?php foreach($latest_projects as $project): ?>
        <tr>
          <td><a href="<?=$project['link'];?>"><?=$project['name'];?></a></td>
          <td class="center"><strong><?=$project['date'];?></strong></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>

    <div class="feed" style="background-image: url('public/images/feed.png');">
      <?=$feed;?></div>
    </div>

<? endif; ?>