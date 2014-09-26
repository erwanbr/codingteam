  <div style="width: 38%;float: right;">
    <h2><?=i18n('A few statistics');?></h2>
    <table style="padding-left: 10px;width: 100%;" class="background_minor border_bottom border_left">
      <tr>
        <td style="width: 20px;"><img src="public/images/icons/project-homepage.png" alt="registered projects" /></td>
        <td><?=i18n('%(val)s registered projects', array('val' => '<strong>'.$stats_projects.'</strong>'));?></td>

        <td style="width: 20px;"><img src="public/images/icons/users-registered.png" alt="registered users" /></td>
        <td><?=i18n('%(val)s registered users', array('val' => '<strong>'.$stats_users.'</strong>'));?></td>
      </tr>
      <tr>
        <td style="width: 20px;"><img src="public/images/icons/project-bug.png" alt="project bug" /></td>
        <td><?=i18n('%(val)s reported bugs', array('val' => '<strong>'.$stats_bugs.'</strong>'));?></td>

        <td style="width: 20px;"><img src="public/images/icons/project-commits.png" alt="project commit" /></td>
        <td><?=i18n('%(val)s commits stored', array('val' => '<strong>'.$stats_ci.'</strong>'));?></td>
      </tr>
      <tr>
        <td style="width: 20px;"><img src="public/images/icons/project-forum.png" alt="project forum" /></td>
        <td><?=i18n('%(val)s forum topics', array('val' => '<strong>'.$stats_forum.'</strong>'));?></td>

        <td style="width: 20px;"><img src="public/images/icons/project-documentation.png" alt="project doc" /></td>
        <td><?=i18n('%(val)s documentation pages', array('val' => '<strong>'.$stats_doc.'</strong>'));?></td>
      </tr>
    </table>

    <p class="spacer">&nbsp;</p>

    <h2><?=i18n('Latest commits');?></h2>

    <ul class="nostyle">
    <?php foreach($commits as $commit): ?>
      <li style="background: url('public/images/icons/project-commit.png') no-repeat 2px 1px transparent;padding-left: 25px;margin-bottom: 10px;">
        <a href="<?=$commit['link'];?>" title="<?=$commit['title'];?>">
        <strong><?=$commit['log'];?></strong></a><br />
        <span class="text_minus"><?=$commit['infos'];?></span><br />
        <span class="text_minus" title="<?=$commit['date'];?>"><?=$commit['datetxt'];?></span>
      </li>
    <?php endforeach; ?>
    </ul>

    <p class="spacer">&nbsp;</p>

    <h2><?=i18n('Most downloaded projects');?></h2>
    <table style="width: 100%;">
      <thead>
        <tr>
          <th><?=i18n('Project name');?></th>
          <th style="width: 35%;"><?=i18n('Downloads');?></th>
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

    <p class="spacer">&nbsp;</p>

    <h2><?=i18n('Latest projects');?></h2>
    <table style="width: 100%;">
      <thead>
        <tr>
          <th><?=i18n('Project name');?></th>
          <th style="width: 35%;"><?=i18n('Registered');?></th>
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

    <div class="feed"><?=$feed;?></div>
  </div>

  <div style="width: 60%;">
    <? if ($static): ?>
      <h1><?=$static['title'];?></h1>
      <div style="text-align: justify;">
        <?=$static['content'];?>
      </div>
    <? endif; ?>

    <p class="spacer">&nbsp;</p>

    <h2><?=i18n('Projects news');?></h2>

    <table style="width: 100%;">
    <?php foreach($news as $new): ?>
      <tr>
        <td style="width: 24px;vertical-align: top;">
          <img src="<?=$new['logourl'];?>" alt="news logo" style="width: 24px;" />
        </td>
        <td style="vertical-align: top;padding-bottom: 10px;">
          <a href="<?=$new['link'];?>" title="<?=$new['title'];?>">
            <strong><?=$new['news'];?></strong></a><br />
          <span class="text_minus">
            <?=$new['project'];?> - <?=$new['infos_a'];?> - <span title="<?=$new['infos_date'];?>"><?=$new['infos_b'];?></span></span>
        </td>
      </tr>
    <?php endforeach; ?>
    </table>

    <p class="spacer">&nbsp;</p>

    <h2><?=i18n('Most popular projects');?></h2>

    <? foreach($popular_projects as $project): ?>
        <table style="width: 100%;">
          <tr>
            <td style="width: 50px;vertical-align: top;">
              <img src="<?=$project['logourl'];?>" alt="<?=$project['name'];?>" style="width: 48px;max-height: 48px;" />
            </td>
            <td style="vertical-align: top;padding-left: 10px;padding-bottom: 15px;">
              <div style="float: right;">
                <strong><?=$project['categories'];?></strong>
              </div>
              <h3 style="margin: 0;"><a href="project/<?=$project['dbname'];?>"><?=$project['name'];?></a></h3>
              <span class="text_normal"><?=$project['text'];?></span>
              <div class="tags">
                <? foreach ($project['tags'] as $tag): ?>
                  <p><a href="projects/browse/tags/<?=$tag[0];?>"><span><?=$tag[1];?></span></a></p>
                <? endforeach; ?>
              </div>
            </td>
          </tr>
        </table>
    <? endforeach; ?>
  </div>

  <p class="spacer" style="clear: both;">&nbsp;</p>