    <h1><?=i18n('Forum');?></h1>
    <a href="project/<?=$_dbname;?>/forum/add"><?=i18n('Post a new topic');?></a>

    <h2><?=i18n('Categories');?></h2>
    <table style="width: 100%;">
      <thead>
        <tr>
          <th><?=i18n('Subject');?></th>
          <th style="width: 15%;" class="center"><?=i18n('Topics');?></th>
          <th style="width: 15%;" class="center"><?=i18n('Messages');?></th>
        </tr>
      </thead>
      <tbody>
        <? for($i=0; $i<sizeof($categories); $i++): ?>
        <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr>
            <td class="<?=$cl;?>"><a href="project/<?=$_dbname;?>/forum/category/<?=$categories[$i]['key'];?>"><?=$categories[$i]['value'];?></a></td>
            <td class="center <?=$cl;?>" style="font-weight: bold;"><?=$categories[$i]['topics'];?></td>
            <td class="center <?=$cl;?>" style="font-weight: bold;"><?=$categories[$i]['messages'];?></td>
          </tr>
        <? endfor; ?>
      </tbody>
    </table>

    <div class="feed" style="background-image: url('public/images/feed.png');">
      <?=$feed;?></div>