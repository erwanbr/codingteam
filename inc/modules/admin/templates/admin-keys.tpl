<h1><?=i18n('Keys editor');?></h1>

<p class="spacer">&nbsp;</p>

<form action="<?=getURLByTags($this->page);?>" method="post">

<?php foreach ($keys as $group): ?>
  <h2><?=$group['name'];?></h2>

  <table style="margin-bottom: 20px;width: 100%;">
    <thead>
      <tr>
        <th style="width: 16%;" class="current-th"><?=i18n('Key name');?></th>
        <th style="width: 250px;"><?=i18n('Key value');?></th>
        <th style=""><?=i18n('Key description (english only)');?></th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($group['keys'] as $key): ?>
      <tr>
        <td class="current-td"><?=$key['field'];?></td>
        <td>
          <?php if (in_array($key['value'], array('true', 'false'))): ?>
            <select name="key_<?=$key['inputname'];?>" style="margin: 0px;width: 250px;">
              <option value="true" <?=(($key['value'] == 'true') ? 'selected="selected"' : '');?>>True</option>
              <option value="false" <?=(($key['value'] == 'false') ? 'selected="selected"' : '');?>>False</option>
            </select>
          <?php else: ?>
            <input type="text" name="key_<?=$key['inputname'];?>" value="<?=$key['value'];?>" style="margin: 0px;width: 245px;" />
          <?php endif; ?>
        </td>
        <td><em><?=$key['text'];?></em></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
<?php endforeach; ?>

<p>
  <input type="submit" class="submit" value="<?=i18n('Change configuration settings');?>" />
</p>
</form>