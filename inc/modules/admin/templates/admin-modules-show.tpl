    <h1><?=i18n('Modules');?></h1>
    <h2><?=$module_name;?></h2>

    <p style="margin-bottom: 10px;padding-bottom: 5px;" class="border_bottom">
      <em><?=$module_desc;?></em>
    </p>

    <table style="margin-bottom: 20px;width: 100%;">
      <thead>
        <tr>
          <th colspan="2"><?=i18n('Name');?></th>
          <th style="width: 15%;"><?=i18n('Actions');?></th>
        </tr>
      </thead>
      <tbody>
      <? for($i=0; $i<sizeof($module_views); $i++): ?>
      <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
        <tr>
          <td style="width: 15px;background: <?=(($module_views[$i]['is_active']) ? '#C1FFC1' : '#EE9572');?>;">&nbsp;</td>
          <td class="<?=$cl;?>"><strong><?=$module_views[$i]['name'];?></strong></td>
          <td class="<?=$cl;?> center"><?=( ($module_views[$i]['name'] == 'default') ? '-' : $module_views[$i]['link'] );?></td>
        </tr>
      <? endfor; ?>
      </tbody>
    </table>