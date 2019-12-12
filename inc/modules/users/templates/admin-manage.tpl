<form action="<?=getURLbyTags($this->page);?>" method="post">
  <p>
    <strong><?=i18n('Nickname filter:');?></strong><br />
    <input type="text" name="nickfilter" value="<?=$form_nick;?>"  list="ctuseraccounts" autocomplete="off" />
    <datalist id="ctuseraccounts">
      <?php foreach($_ctuserslist as $user): ?>
        <option value="<?=$user;?>">
      <?php endforeach; ?>
    </datalist>
    <input type="submit" value="<?=i18n('Search');?>" />
  </p>
</form>

<table style="width: 100%;">
  <thead>
    <tr>
      <th style="width: 43%;"><?=i18n('Nickname');?></th>
      <th><?=i18n('Personal key');?></th>
      <th style="width: 15%;" class="current-th"><?=i18n('Registered');?></th>
      <th style="width: 26%;">&nbsp;</th>
    </tr>
  </thead>
  <tfoot>
    <tr>
      <td colspan="3"><?=$pagination_list;?></td>
      <td style="text-align: right;"><?=$pagination_infos;?></td>
    </tr>
  </tfoot>
  <tbody>
  <?php for($i=0; $i<sizeof($users); $i++): ?>
  <?php (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
    <tr>
      <td class="<?=$cl;?>">
        <a href="users/register/<?=$users[$i]['nickname'];?>">
          <img src="public/images/icons/edit.png" alt="<?=i18n('edit account');?>" style="float: left;padding-right: 5px;" /></a>
        <a href="users/show/<?=$users[$i]['nickname'];?>">
          <strong><?=$users[$i]['nickname'];?></strong></a>
      </td>
      <td class="<?=$cl;?>"><pre class="inlinesrc"><?=$users[$i]['keyid'];?></pre></td>
      <td class="center current-td"><?=$users[$i]['date'];?></td>
      <?php if ($users[$i]['level'] == 'deleted'): ?>
        <td class="<?=$cl;?> center"><strong><?=i18n('dead account');?></strong>
      <?php else: ?>
        <td class="<?=$cl;?> center">
          <form action="<?=getURLbyTags($this->page);?>" method="post">
            <p style="padding: 0px;margin: 0px;">
              <input type="hidden" name="user-id" value="<?=$users[$i]['id'];?>" />
              <select name="level" style="width: 150px;">
                <option value="administrator" <?=(($users[$i]['level'] == 'administrator') ? 'selected="selected"' : '');?>  onclick="javascript:alert('<?=i18n('An administrator can do everything. Do not forget that.');?>');"><?=i18n('Administrator');?></option>
                <option value="member" <?=(($users[$i]['level'] == 'member') ? 'selected="selected"' : '');?>><?=i18n('Member');?></option>
                <option value="banned" <?=(($users[$i]['level'] == 'banned') ? 'selected="selected"' : '');?>><?=i18n('Banned');?></option>
                <option value="deleted" <?=(($users[$i]['level'] == 'deleted') ? 'selected="selected"' : '');?> onclick="javascript:alert('<?=i18n('You are about to delete an user. This action is unrecoverable and the profile will be deleted.');?>');"><?=i18n('Deleted');?></option>
              </select>
              <input type="submit" value="<?=i18n('Change');?>" />
            </p>
          </form>
        </td>
      <?php endif; ?>
    </tr>
  <?php endfor; ?>
  </tbody>
</table>