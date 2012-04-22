<? if ($_homepagestyle_ == 'enterprise'): ?>

  <? if ($static): ?>
    <h1><?=$static['title'];?></h1>
    <?=$static['content'];?>
  <? endif; ?>

  <div class="center" style="margin-top: 10px;"><?=$stats;?></div>
  <hr />

  <div style="width: 38%;float: right;margin-top: -0.9em;">
    <h2><?=i18n('Latest commits');?></h2>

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
    <h2><?=i18n('Projects news');?></h2>

    <?php foreach($news as $new): ?>
      <h3><a href="<?=$new['link'];?>" title="<?=$new['title'];?>"><?=$new['news'];?></a></h3>
      <div class="background_normal" style="margin-left: 10px;">
        <span style="font-style: italic;font-size: 0.8em;" class="text_normal">
        <?=$new['infos_a'];?> - <span title="<?=$new['infos_date'];?>"><?=$new['infos_b'];?></span> - <?=$new['project'];?></span>
      </div>
      <div style="padding: 10px;"><?=$new['text'];?></div>
    <?php endforeach; ?>
  </div>


  <div style="margin-top: 15px;width: 100%;clear: both;">
    <h2><?=i18n('Projects categories');?></h2>

    <ul>
    <?php foreach($categories as $category): ?>
      <li style="float: left;width: 31%;">
        <a href="<?=$category['link'];?>"><?=$category['title'];?></a></li>
    <?php endforeach; ?>
    </ul>
  </div>

<p style="clear: both;">&nbsp;</p>

<? else: ?>

  <div style="width: 28%;float: right;margin-top: -0.9em;">
    <h2><?=i18n('Quelques statistiques');?></h2>
    <table style="padding-left: 10px;width: 100%;" class="background_minor border_bottom border_left">
      <tr>
        <td><?=i18n('Registered projects:');?></td>
        <td><strong><?=$stats_projects;?></strong></td>
      </tr>
      <tr>
        <td><?=i18n('Registered users:');?></td>
        <td><strong><?=$stats_users;?></strong></td>
      </tr>
      <tr>
        <td><?=i18n('Reported bugs:');?></td>
        <td><strong><?=$stats_bugs;?></strong></td>
      </tr>
      <tr>
        <td><?=i18n('Commits stored:');?></td>
        <td><strong><?=$stats_ci;?></strong></td>
      </tr>

    </table>
  </div>

  <div style="width: 70%;">
  <? if ($static): ?>
    <h1><?=$static['title'];?></h1>
    <?=$static['content'];?>
  <? endif; ?>
  </div>

  <div style="width: 38%;float: right;">
    <h2><?=i18n('Latest commits');?></h2>

    <ul>
    <?php foreach($commits as $commit): ?>
      <li class="background_normal"><a href="<?=$commit['link'];?>" title="<?=$commit['title'];?>">
        <strong><?=$commit['log'];?></strong></a><br />
        <span style="font-style: italic;font-size: 0.8em;" class="text_normal">
          <?=$commit['infos'];?></span>
      </li>
    <?php endforeach; ?>
    </ul>

    <h2><?=i18n('Most downloaded projects');?></h2>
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

    <h2><?=i18n('Latest projects');?></h2>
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

  <div style="width: 60%;">
    <h2><?=i18n('Projects news');?></h2>

    <table style="width: 100%;">
    <?php foreach($news as $new): ?>
      <tr>
        <td style="width: 24px;vertical-align: top;">
          <img src="<?=$new['logourl'];?>" alt="news logo" style="width: 24px;" />
        </td>
        <td style="vertical-align: top;">
          <a href="<?=$new['link'];?>" title="<?=$new['title'];?>">
            <strong><?=$new['news'];?></strong></a><br />
          <span style="font-style: italic;font-size: 0.8em;" class="text_normal">
            <?=$new['project'];?> - <?=$new['infos_a'];?> - <span title="<?=$new['infos_date'];?>"><?=$new['infos_b'];?></span></span>
        </td>
      </tr>
    <?php endforeach; ?>
    </table>

    <h2><?=i18n('Projects categories');?></h2>
    <ul>
    <?php foreach($categories as $category): ?>
      <li style="float: left;width: 22%;font-size: x-small;">
        <a href="<?=$category['link'];?>"><?=$category['title'];?></a></li>
    <?php endforeach; ?>
    </ul>

    <div style="clear: left;height: 1px;">&nbsp;</div>

    <h2><?=i18n('Most popular projects');?></h2>

    <? foreach($popular_projects as $project): ?>
      <div id="htab<?=$project['tab'];?>" class="mostpopulardivs">
        <table style="width: 100%;">
          <tr>
            <td style="width: 80px;vertical-align: top;">
              <img src="<?=$project['logourl'];?>" alt="<?=$project['name'];?>" style="width: 80px;" />
            </td>
            <td style="vertical-align: top;padding-left: 10px;">
              <div style="float: right;">
                <? foreach ($project['tags'] as $tag): ?>
                  <a href="projects/browse/tags/<?=$tag[0];?>" class="ptag"><strong><?=$tag[1];?></strong></a> 
                <? endforeach; ?>
              </div>
              <h3 style="margin: 0;padding: 0;"><a href="project/<?=$project['dbname'];?>"><?=$project['name'];?></a></h3>
              <?=$project['text'];?>
              <hr />
              <ul>
                <li style="list-style-image: none;list-style-type: none;margin-left: 0px;">
                  <?=i18n('Overall downloads number: %(number)s', array('number' => '<strong>'.$project['downloads'].'</strong>'));?>
                </li>
                <li style="list-style-image: none;list-style-type: none;margin-left: 0px;">
                  <?=i18n('Category: %(cat)s', array('cat' => '<strong>'.$project['categories'].'</strong>'));?>
                </li>
              </ul>
            </td>
          </tr>
        </table>
      </div>
    <? endforeach; ?>

    <div class="mostpopularlinks">
      <? foreach($popular_projects as $project): ?>
        <a href="index#header<?=$project['tab'];?>" onclick="javascript:toggle_show('htab', 'header<?=$project['tab'];?>');" id="htablink<?=$project['tab'];?>"><?=$project['tab']+1;?></a>
      <? endforeach; ?>
    </div>

    <script type="text/javascript">
      var pages = new Array(<?=$ntb;?>);
      start_notepad('htab', pages);
    </script>
  </div>

  <div style="margin-top: 15px;width: 100%;clear: both;">
    &nbsp;
  </div>

<? endif; ?>