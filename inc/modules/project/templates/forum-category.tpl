<h1><?=i18n('Forum');?></h1>

<ul class="actiontools" style="width: 250px;float: right;">
  <li><a href="project/<?=$_dbname;?>/forum/add/<?=$category;?>" style="background-image: url('public/images/icons/add.png');"><?=i18n('Post a new topic');?></a></li>
</ul>

<p class="spacer" style="clear: both;">&nbsp;</p>

<h2><?=$category_human;?></h2>

<table style="width: 100%;">
  <thead>
    <tr>
      <th><?=i18n('Subject');?></th>
      <th style="width: 20%;" class="center"><?=i18n('Author');?></th>
      <th style="width: 15%;" class="center"><?=i18n('Answers');?></th>
      <th style="width: 15%;" class="center"><?=i18n('Last answer');?></th>
    </tr>
  </thead>
  <tfoot>
    <tr>
      <td colspan="3"><?=$pagination['links'];?></td>
      <td style="text-align: right;" colspan="3"><?=$pagination['infos'];?></td>
    </tr>
  </tfoot>
  <tbody>
    <?php if (sizeof($topics) > 0): ?>
      <?php for($i=0; $i<sizeof($topics); $i++): ?>
      <?php (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
        <tr>
          <td class="<?=$cl;?>">
            <a href="project/<?=$_dbname;?>/forum/show/<?=$topics[$i]['id'];?>">
              <?php if (!$topics[$i]['is_open']): ?>
                <span style="text-decoration: line-through;font-weight: bold;"><?=$topics[$i]['title'];?></span>
              <?php else: ?>
                <strong><?=$topics[$i]['title'];?></strong>
              <?php endif; ?>
            </a><br />
            <span class="text_minus"><?=$topics[$i]['pages'];?></span>
          </td>
          <td class="center <?=$cl;?>">
            <?=$topics[$i]['nick'];?>
          </td>
          <td class="center <?=$cl;?>" style="font-weight: bold;"><?=$topics[$i]['answers'];?></td>
          <td class="center <?=$cl;?>"><span class="text_minus"><?=$topics[$i]['latest'][1];?><br /><?=$topics[$i]['latest'][2];?></span></td>
        </tr>
      <?php endfor; ?>
    <?php else: ?>
      <tr>
        <td>
          <em><?=i18n('No subjects found.');?></em>
        </td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>