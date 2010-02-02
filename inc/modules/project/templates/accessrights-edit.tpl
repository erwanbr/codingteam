<h1><?=i18n('Access rights');?></h1>

<h2><?=i18n('Edit rights for %(n)s', array('n' => $nick));?></h2>

<form action="" method="post">
  <p>
    <input type="hidden" name="edit-admin" value="1" />
    <strong><?=i18n('Role: ');?></strong><br />&nbsp;
    <select name="role" style="margin-bottom: 5px;width: 205px;margin-right: 40px;" onchange="javascript:change_role_powers();" id="rolesetter">
      <? foreach ($working as $key => $value): ?>
        <option value="<?=$key;?>"><?=$value;?></option>
      <? endforeach; ?>
    </select>
  <p>

  <div class="timelineconf" style="width: 65em;">
    <p>
      <strong><?=i18n('Granted powers:');?></strong><br />

      <label><input type="checkbox" id="adm_chk_project" name="project" checked="checked" />&nbsp;<?=i18n('Edit/delete the project');?></label>
      <label><input type="checkbox" id="adm_chk_commit" name="commit" checked="checked" />&nbsp;<?=i18n('Code commits');?></label>
      <label><input type="checkbox" id="adm_chk_version" name="version" checked="checked" />&nbsp;<?=i18n('Add/edit/delete a version');?></label>
      <label><input type="checkbox" id="adm_chk_download" name="download" checked="checked" />&nbsp;<?=i18n('Add/edit/delete a download');?></label>
      <label><input type="radio" id="adm_chk_bug_f" name="bug" value="full" checked="checked" />&nbsp;<?=i18n('Edit/delete a bug report');?></label>
      <label><input type="radio" id="adm_chk_bug_b" name="bug" value="basic" />&nbsp;<?=i18n('Edit a bug report');?></label>
      <label><input type="checkbox" id="adm_chk_translate" name="translate" checked="checked" />&nbsp;<?=i18n('Import/export translation files');?></label>
      <label><input type="checkbox" id="adm_chk_translatereset" name="translate-reset" checked="checked" />&nbsp;<?=i18n('Delete all translated files');?></label>
      <label><input type="radio" id="adm_chk_news_f" name="news" value="full" checked="checked" />&nbsp;<?=i18n('Add/edit/delete a news');?></label>
      <label><input type="radio" id="adm_chk_news_b" name="news" value="basic" />&nbsp;<?=i18n('Add/edit a news');?></label>
      <label><input type="radio" id="adm_chk_forum_f" name="forum" value="full" checked="checked" />&nbsp;<?=i18n('Edit/close/delete a topic');?></label>
      <label><input type="radio" id="adm_chk_forum_b" name="forum" value="basic" />&nbsp;<?=i18n('Edit a topic');?></label>
      <label><input type="checkbox" id="adm_chk_chatroom" name="chatroom" checked="checked" />&nbsp;<?=i18n('Add/delete a chatroom');?></label>
      <label><input type="checkbox" id="adm_chk_screenshot" name="screenshot" checked="checked" />&nbsp;<?=i18n('Add/delete a screenshot');?></label>
    </p>
  </div>

  <p>
    <input style="width: 200px;" class="submit" type="submit" value="<?=i18n('Add this admin');?>" />
  </p>
</form>

<h2><?=i18n('Current rights');?></h2>

<table style="width: 100%;">
  <? foreach($_powers as $power): ?>
    <tr>
      <td class="background_minor border_bottom_dotted" style="width: 16px;">
        <img src="public/images/accessrights/<?=$power;?>.png" class="powersbuttons" alt="<?=$power;?>'" title="<?=$_access[$power];?>"/>
      </td>
      <td class="background_minor border_bottom_dotted">
        <em><?=$_access[$power];?></em>
      </td>
    </tr>
  <? endforeach; ?>
</table>