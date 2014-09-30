<h1><?=i18n('Projects');?></h1>

<p class="spacer">&nbsp;</p>

<h2><?=i18n('Categories');?></h2>
<ul>
  <? foreach ($categories as $key => $value): ?>
    <? $catarray = explode('-', $key); ?>
    <? if(empty($catarray[1])): ?>
      <li style="float: left;width: 30%;">
        <a href="projects/browse/category/<?=$key;?>"><strong><?=$value;?></strong></a></li>
    <? endif; ?>
  <? endforeach; ?>
</ul>

<p class="spacer" style="clear: left;height: 15px;">&nbsp;</p>

<h2><?=i18n('Latest projects registered');?></h2>

<table style="width: 100%;">
  <thead>
    <tr>
      <th colspan="2"><?=i18n('Project name');?></th>
      <th style="width: 15%;" class="center"><?=i18n('Registered');?></th>
      <th style="width: 10%;" class="center"><?=i18n('Popularity');?></th>
      <th style="width: 15%;" class="center"><?=i18n('Downloads');?></th>
    </tr>
  </thead>
  <tbody>
    <? foreach ($projects as $project): ?>
      <tr>
        <td class="center" rowspan="2" style="width: 45px;">
          <img src="<?=$project['logourl'];?>" alt="<?=$project['dbname'];?>" style="width: 42px;height: 42px;" /></td>
        <td class="background_table_second">
          <span class="text_minus" style="float: right;padding-right: 2px;line-height: 14.5px;">
            <?=$project['categories'];?></span>
          <a href="project/<?=$project['dbname'];?>"><strong><?=$project['name'];?></strong></a></td>
        <td class="background_table_second center"><?=$project['date'];?></td>
        <td class="background_table_second center"><strong><?=$project['popularity'];?>%</strong></td>
        <td class="background_table_second center"><strong><?=$project['downloads'];?></strong></td>
      </tr>
      <tr>
        <td colspan="3"><?=$project['text'];?>&nbsp;</td>
        <td class="center">
          <a href="project/<?=$project['dbname'];?>/download"><strong><?=i18n('Download');?></strong></a>
          <? if (!empty($project['website'])): ?>
            <br /><a href="<?=$project['website'];?>"><strong><?=i18n('Website');?></strong></a>
          <? endif; ?>
        </td>
      </tr>
      <tr>
        <td style="height: 15px;">&nbsp;</td>
      </tr>
    <? endforeach; ?>
  </tbody>
</table>

<div class="feed" style="background-image: url('public/images/feed.png');">
  <?=$feed;?></div>