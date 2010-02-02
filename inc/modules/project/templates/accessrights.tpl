<h1><?=i18n('Access rights');?></h1>

<p>
  <?=i18n('You project is currently %(st)s.', array('st' => '<strong>'.$_state.'</strong>'));?>
</p>

<h2><?=i18n('Project administrators');?></h2>

  <table style="width: 100%;">
    <tr>
      <td style="width: 15%;" class="background_minor <?=$admin_css;?>"><a href="users/show/<?=$_username;?>"><?=$_username;?></a></td>
      <td class="background_minor <?=$admin_css;?>">
        <img src="public/images/accessrights/project.png" class="powersbuttons" alt="project" title="<?=$_access['project'];?>" /><img src="public/images/accessrights/commit.png" class="powersbuttons" alt="commit" title="<?=$_access['commit'];?>" /><img src="public/images/accessrights/version.png" class="powersbuttons" alt="version" title="<?=$_access['version'];?>" /><img src="public/images/accessrights/download.png" class="powersbuttons" alt="download" title="<?=$_access['download'];?>" /><img src="public/images/accessrights/bug-full.png" class="powersbuttons" alt="bug-full" title="<?=$_access['bug-full'];?>" /><img src="public/images/accessrights/translate.png" class="powersbuttons" alt="translate" title="<?=$_access['translate'];?>" /><img src="public/images/accessrights/translate-reset.png" class="powersbuttons" alt="translate-reset" title="<?=$_access['translate-reset'];?>" /><img src="public/images/accessrights/news-full.png" class="powersbuttons" alt="news-full" title="<?=$_access['news-full'];?>" /><img src="public/images/accessrights/forum-full.png" class="powersbuttons" alt="forum-full" title="<?=$_access['forum-full'];?>" /><img src="public/images/accessrights/chatroom.png" class="powersbuttons" alt="chatroom" title="<?=$_access['chatroom'];?>" /><img src="public/images/accessrights/screenshot.png" class="powersbuttons" alt="screenshot" title="<?=$_access['screenshot'];?>" />
      </td>
      <td style="width: 15%;" class="background_minor <?=$admin_css;?>"><?=i18n('Project leader');?></td>
      <td style="width: 10%;" class="background_minor <?=$admin_css;?> center"><strong><?=i18n('Initiator');?></strong></td>
    </tr>
    <? foreach ($admins as $admin): ?>
      <tr>
        <td class="background_minor border_bottom_dotted"><a href="users/show/<?=$admin['nick'];?>"><?=$admin['nick'];?></a></td>
        <td class="background_minor border_bottom_dotted"><?=$admin['pws'];?></td>
        <td class="background_minor border_bottom_dotted"><?=$admin['role'];?></td>
        <td class="background_minor border_bottom_dotted">
          <div style="display:block;width:50px;margin-left:auto;margin-right:auto;">
            <form action="<?=getURLbyTags($this->page);?>/" method="get">
              <p style="padding:0;margin:0;float:left;padding-right:5px;">
                <input type="hidden" name="edit" value="<?=$admin['nick'];?>" />
                <input type="image" src="public/images/icons/actions/gtk-edit.png" style="margin:0;" />
              </p>
            </form>
            <form action="<?=getURLbyTags($this->page);?>" method="post">
              <p style="padding:0;margin:0;">
                <input type="hidden" name="delete-admin" value="<?=$admin['nick'];?>" />
                <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin:0;" />
              </p>
            </form>
          </div>
        </td>
      </tr>
    <? endforeach; ?>
  </table>

<h2><?=i18n('Add an administrator');?></h2>

<form action="<?=getURLbyTags($this->page);?>" method="post">
  <table style="width: 60%;">
    <tr>
      <td>
        <strong><?=i18n('Nickname: ');?></strong><br />&nbsp;
        <input type="text" name="nickname" style="margin-bottom: 5px;width: 200px;" />
      </td>
      <td>
        <strong><?=i18n('Role: ');?></strong><br />&nbsp;
        <select name="role" style="margin-bottom: 5px;width: 205px;margin-right: 40px;" onchange="javascript:change_role_powers();" id="rolesetter">
          <? foreach ($working as $key => $value): ?>
            <option value="<?=$key;?>"><?=$value;?></option>
          <? endforeach; ?>
        </select>
      </td>
      <td>
        &nbsp;<br />&nbsp;
        <input style="width: 200px;" class="submit" type="submit" value="<?=i18n('Add this admin');?>" />
      </td>
    </tr>
  </table>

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
</form>