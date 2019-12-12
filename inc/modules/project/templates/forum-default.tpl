<h1><?=i18n('Forum');?></h1>
<div class="feed"><?=$feed;?></div>

<ul class="actiontools" style="width: 250px;float: right;">
  <li><a href="project/<?=$_dbname;?>/forum/add" style="background-image: url('public/images/icons/add.png');"><?=i18n('Post a new topic');?></a></li>
</ul>

<p class="spacer" style="clear: both;">&nbsp;</p>

<table style="width: 100%;">
  <thead>
    <tr>
      <th><?=i18n('Categories');?></th>
      <th style="width: 15%;" class="center"><?=i18n('Topics');?></th>
      <th style="width: 15%;" class="center"><?=i18n('Messages');?></th>
    </tr>
  </thead>
  <tbody>
    <?php for($i=0; $i<sizeof($categories); $i++): ?>
    <?php (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
      <tr>
        <td class="<?=$cl;?>"><h3><a href="project/<?=$_dbname;?>/forum/category/<?=$categories[$i]['key'];?>"><?=$categories[$i]['value'];?></a></h3></td>
        <td class="center <?=$cl;?>" style="font-weight: bold;"><?=$categories[$i]['topics'];?></td>
        <td class="center <?=$cl;?>" style="font-weight: bold;"><?=$categories[$i]['messages'];?></td>
      </tr>
    <?php endfor; ?>
  </tbody>
</table>