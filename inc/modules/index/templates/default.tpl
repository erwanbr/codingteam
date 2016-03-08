<? if ($static): ?>
  <div class="bigtext">
    <h1><?=$static['title'];?></h1>
    <?=$static['content'];?>
  </div>
<? endif; ?>

<p class="spacer" style="height: 5px;">&nbsp;</p>

<div class="projects_box">
<h2><?=$subtitle;?></h2>

<div class="project_order">
  <div class="criteria <? if ($orderby == 'name'): ?>current<? endif; ?>">
    <a href="index/default<?=$link;?>name:asc"><img src="public/images/icons/sort-asc.png" alt="sort" /></a>
    <a href="index/default<?=$link;?>name:desc"><img src="public/images/icons/sort-desc.png" alt="sort" /></a>
    <?=i18n('Project name');?>
  </div>

  <div class="criteria <? if ($orderby == 'date'): ?>current<? endif; ?>">
    <a href="index/default<?=$link;?>date:asc"><img src="public/images/icons/sort-asc.png" alt="sort" /></a>
    <a href="index/default<?=$link;?>date:desc"><img src="public/images/icons/sort-desc.png" alt="sort" /></a>
    <?=i18n('Registered');?>
  </div>

  <div class="criteria <? if ($orderby == 'downloads'): ?>current<? endif; ?>">
    <a href="index/default<?=$link;?>downloads:asc"><img src="public/images/icons/sort-asc.png" alt="sort" /></a>
    <a href="index/default<?=$link;?>downloads:desc"><img src="public/images/icons/sort-desc.png" alt="sort" /></a>
    <?=i18n('Downloads');?>
  </div>
</div>

<? if ($nb_prj > 0): ?>
<? foreach ($projects as $project): ?>
  <div class="projects_browsing">
    <span class="date"><?=$project['date'];?></span>
    <span class="download"><?=$project['downloads'];?></span>

    <img src="<?=$project['logourl'];?>" alt="<?=$project['dbname'];?>" style="width: 42px;height: 42px;" />
    <h3><a href="project/<?=$project['dbname'];?>"><?=$project['name'];?></a></h3>
    <span class="desc"><?=$project['text'];?>&nbsp;</span>

    <span class="text_minus" style="float: right;padding-right: 2px;line-height: 14.5px;">
      <?=$project['categories'];?></span>
  </div>
<? endforeach; ?>
<? else: ?>
<em><?=$noproject;?></em>
<? endif; ?>
</div>

<p class="spacer">&nbsp;</p>

<div class="pagination_box">
  <div class="pagination_list">
  <?=$pagination['list'];?>
  </div>
  <div class="pagination_infos">
    <?=$pagination['infos'];?>
  </div>
</div>

<p class="spacer">&nbsp;</p>

<div class="content_left">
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

  </div>
  <div class="content_sidebar">

  <h2><?=i18n('A few statistics');?></h2>
  <table style="padding-left: 10px;width: 100%;">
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
</div>

<p class="spacer">&nbsp;</p>