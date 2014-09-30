  <h1><?=i18n('Projects');?></h1>
  <p class="spacer">&nbsp;</p>

  <h2><?=$subtitle;?></h2>
  <table style="width: 100%;">
<thead>
  <tr>
    <th colspan="2"<? if ($orderby == 'name'): ?> class="current-th"<? endif; ?>>
      <a href="projects/browse<?=$link;?>name:asc"><img src="public/images/icons/sort-asc.png" alt="sort" /></a>
      <a href="projects/browse<?=$link;?>name:desc"><img src="public/images/icons/sort-desc.png" alt="sort" /></a>
      <?=i18n('Project name');?>
    </th>
    <th style="width: 15%;"<? if ($orderby == 'date'): ?> class="current-th center"<? else: ?> class="center"<? endif; ?>>
      <a href="projects/browse<?=$link;?>date:asc"><img src="public/images/icons/sort-asc.png" alt="sort" /></a>
      <a href="projects/browse<?=$link;?>date:desc"><img src="public/images/icons/sort-desc.png" alt="sort" /></a>
      <?=i18n('Registered');?>
    </th>
    <th style="width: 15%;"<? if ($orderby == 'popularity'): ?> class="current-th center"<? else: ?> class="center"<? endif; ?>>
      <a href="projects/browse<?=$link;?>popularity:asc"><img src="public/images/icons/sort-asc.png" alt="sort" /></a>
      <a href="projects/browse<?=$link;?>popularity:desc"><img src="public/images/icons/sort-desc.png" alt="sort" /></a>
      <?=i18n('Popularity');?>
    </th>
    <th style="width: 15%;"<? if ($orderby == 'downloads'): ?> class="current-th center"<? else: ?> class="center"<? endif; ?>>
      <a href="projects/browse<?=$link;?>downloads:asc"><img src="public/images/icons/sort-asc.png" alt="sort" /></a>
      <a href="projects/browse<?=$link;?>downloads:desc"><img src="public/images/icons/sort-desc.png" alt="sort" /></a>
      <?=i18n('Downloads');?>
    </th>
  </tr>
</thead>
<tfoot>
  <tr>
    <td colspan="2"><?=$pagination['list'];?></td>
    <td style="text-align: right;" colspan="3"><?=$pagination['infos'];?></td>
  </tr>
</tfoot>
<tbody>
  <? if ($nb_prj > 0): ?>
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
        <td colspan="3" style="vertical-align: top;"><?=$project['text'];?>&nbsp;</td>
        <td class="center">
          <a href="project/<?=$project['dbname'];?>/download"><strong><?=i18n('Download');?></strong></a>
          <? if (!empty($project['website'])): ?>
            <br /><a href="<?=$project['website'];?>"><strong><?=i18n('Website');?></strong></a></td>
          <? endif; ?>
        </td>
      </tr>
      <tr>
        <td style="height: 15px;">&nbsp;</td>
      </tr>
    <? endforeach; ?>
  <? else: ?>
    <tr>
      <td colspan="5">
        <em><?=$noproject;?></em>
      </td>
    </tr>
  <? endif; ?>
</tbody>
  </table>

  <? if ($show_subcategories): ?>
<ul>
  <li><a href="projects/browse/category/<?=$cat_key;?>"><strong><?=$cat_value;?></strong></a></li>
</ul>
<ul style="margin-left: 20px;">
  <? foreach ($subcats as $key => $value): ?>
    <li><a href="projects/browse/category/<?=$key;?>"><?=$value;?></a></li>
  <? endforeach; ?>
</ul>
  <? endif; ?>