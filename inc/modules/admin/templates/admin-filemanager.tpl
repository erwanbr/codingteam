<h1><?=i18n('File manager');?></h1>
<p style="margin-bottom: 20px;"><?=i18n('This feature allows you to manage files uploaded and stored in cache.');?></p>

<div class="fstree">
  <ul>
  <?php foreach ($locationbar as $loc): ?>
    <li class="dir <?=(($loc['is_current']) ? 'current' : '');?>">
      <a href="admin/admin/filemanager<?=$loc['place'];?>">
        <strong><?=$loc['name'];?></strong></a></li>
  <?php endforeach; ?>
  </ul>
</div>

<table style="width: 100%;">
  <thead>
    <tr>
      <th colspan="2"><?=i18n('File name');?></th>
      <th style="width: 10%;"><?=i18n('Size');?></th>
      <th style="width: 10%;" class="current-th"><?=i18n('Options');?></th>
    </tr>
  </thead>
  <tbody>
  <?php for($i=0; $i<sizeof($filelist); $i++): ?>
  <?php (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
    <tr>
      <td class="<?=$cl;?>" style="width: 16px;"><img src="public/images/icons/<?=(($filelist[$i]['type'] == 'dir') ? 'folder.png' : 'document.png');?>" alt="dir+file" /></td>
      <td class="<?=$cl;?>"><a href="admin/admin/filemanager<?=$filelist[$i]['place'];?>"><?=$filelist[$i]['name'];?></a></td>
      <td class="<?=$cl;?> center"><?=$filelist[$i]['size'];?></td>
      <td class="<?=$cl;?> center current-td"><?=$filelist[$i]['delete'];?></td>
    </tr>
  <?php endfor; ?>
  </tbody>
</table>