<h1><?=i18n('Edit data');?></h1>

<?php if ($home): ?>
  <h2><?=i18n('Edit data schemas');?></h2>
  <div class="box error">
    <p>
      <?=i18n('Warning! These values are a critical part of your forge.');?><br />
      <?=i18n('Edit them with caution.');?>
    </p>
  </div>
  <p><?=i18n('Start by choosing the data you want to edit in the menu…');?></p>

<?php else: ?>
  <form action="<?=getURLByTags($this->page);?>" method="post">

  <h2><?=$what_name;?></h2>
  <p><?=$what_text;?></p>

  <table style="margin-bottom: 20px;">
    <thead>
      <tr>
        <th style="width: 150px;"><?=i18n('Key');?></th>
        <th style="width: 300px;"><?=i18n('Value');?></th>
        <th style="width: 100px;"><?=i18n('Delete');?></th>
      </tr>
    </thead>
    <tbody>
      <?$i=0;?>
      <?php foreach ($array as $key => $value): ?>
      <?php (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
        <tr class="<?=$cl;?>">
          <td>
            <input type="text" name="key_<?=$i;?>" value="<?=$key;?>" style="margin: 0px;width: 150px;" />
          </td>
          <td>
            <input type="text" name="value_<?=$i;?>" value="<?=$value;?>" style="margin: 0px;width: 300px;" />
          </td>
          <td class="center">
            <input type="checkbox" name="delete_<?=$i;?>" />
          </td>
        </tr>
      <?$i++;?>
      <?php endforeach; ?>
      <tr>
        <td colspan="3">
          <strong><?=i18n('Add a new entry:');?></strong>
        </td>
      </tr>
      <tr>
        <td>
          <input type="text" name="key_add" value="" style="margin: 0px;width: 150px;" />
        </td>
        <td>
          <input type="text" name="value_add" value="" style="margin: 0px;width: 300px;" />
        </td>
        <td class="center">&nbsp;</td>
      </tr>
    </tbody>
  </table>

  <p>
    <input type="submit" class="submit" value="<?=i18n('Edit');?>" />
  </p>

  </form>
<?php endif; ?>