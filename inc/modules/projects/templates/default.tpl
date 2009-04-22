    <h1><?=i18n('Projects');?></h1>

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

    <div style="height: 10px;clear: left;">&nbsp;</div>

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
            <td class="background_table_second"><a href="project/<?=$project['dbname'];?>"><strong><?=$project['name'];?></strong></a></td>
            <td class="background_table_second center"><?=$project['date'];?></td>
            <td class="background_table_second center"><strong><?=$project['popularity'];?>%</strong></td>
            <td class="background_table_second center"><strong><?=$project['downloads'];?></strong></td>
          </tr>
          <tr>
            <td colspan="3"><?=$project['text'];?>&nbsp;</td>
            <td class="center"><a href="project/<?=$project['dbname'];?>/download"><strong><?=i18n('Download');?></strong></a></td>
          </tr>
          <tr>
            <td colspan="4"><ul><li><?=i18n('Filed in: ').$project['categories'];?></li></ul></td>
            <? if (!empty($website)): ?>
              <td class="center"><a href="<?=$project['website'];?>"><strong><?=i18n('Website');?></strong></a></td>
            <? else: ?>
              <td>&nbsp;</td>
            <? endif; ?>
          </tr>
          <tr>
            <td style="height: 15px;">&nbsp;</td>
          </tr>
        <? endforeach; ?>
      </tbody>
    </table>

    <div class="feed" style="background-image: url('public/images/feed.png');">
      <?=$feed;?></div>