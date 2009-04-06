    <h1><?=i18n('Modules');?></h1>
    <h2><?=i18n('Modules');?></h2>

    <table style="margin-bottom: 20px;width: 100%;">
      <thead>
        <tr>
          <th style="width: 20%;" colspan="2"><?=i18n('Name');?></th>
          <th><?=i18n('Informations');?></th>
          <th style="width: 15%;"><?=i18n('Actions');?></th>
        </tr>
      </thead>
      <tbody>
      <? for($i=0; $i<sizeof($modules); $i++): ?>
      <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
        <tr>
          <td style="width: 5px;background: <?=(($modules[$i]['is_active']) ? '#C1FFC1' : '#EE9572');?>;">&nbsp;</td>
          <td class="<?=$cl;?>"><a href="admin/admin/modules/confmod/<?=$modules[$i]['mod'];?>"><strong><?=$modules[$i]['name'];?></strong></a></td>
          <td class="<?=$cl;?>"><em><?=$modules[$i]['desc'];?></em></td>
          <td class="<?=$cl;?> center"><?=$modules[$i]['link'];?></td>
        </tr>
      <? endfor; ?>
      </tbody>
    </table>