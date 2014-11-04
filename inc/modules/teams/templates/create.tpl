<h1><?=i18n('Create a team');?></h1>

<? if (is_string($form_error)): ?>
  <div class="box error"><?=$form_error;?></div>
<? endif; ?>

<form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data" id="form" class="fancyform">

  <h2><?=i18n('Basic informations');?></h2>

  <div class="multicolumn">
    <div class="left">

      <div class="inputbox">
        <label for="formteamname"><?=i18n('Team name:');?></label>
        <div class="input"><input type="text" id="formteamname" name="name" maxlength="30" value="<?=$form_name;?>" /></div>
      </div>

    </div>
    <div class="right">

      <div class="inputbox">
        <label><?=i18n('Privacy:');?></label>
        <div class="radio"><label>
          <input type="radio" name="rule" value="public" <?=(($form_rule == 'public') ? 'checked="checked"' : '');?> />
          <span><?=i18n('Public');?></span>
        </label></div>
        <div class="radio"><label>
          <input type="radio" name="rule" value="restricted" <?=(($form_rule == 'restricted') ? 'checked="checked"' : '');?> />
          <span><?=i18n('Restricted');?></span>
        </label></div>
        <div class="radio"><label>
          <input type="radio" name="rule" value="private" <?=(($form_rule == 'private') ? 'checked="checked"' : '');?> />
          <span><?=i18n('Private');?></span>
        </label></div>
      </div>

    </div>
  </div>

  <p class="spacer" style="clear: both;height: 0px;">&nbsp;</p>

  <div class="inputbox">
    <label for="formteamdbname"><?=i18n('URL name:');?></label>
    <div class="input"><span><?=CT_BASEURL;?>teams/show/</span><input type="text" id="formteamdbname" name="dbname" maxlength="30" value="<?=$form_dbname;?>" <?=( ($form_action != 'add') ? 'disabled="disabled"' : '' );?> /></div>
    <span class="title"><?=i18n('You can only use letters, numbers and dashes.');?></span>
  </div>

  <div class="inputbox">
    <label style="vertical-align: top;padding-top: 20px;"><?=i18n('Related projects:');?></label>
    <div class="select"><select name="projects[]" multiple="multiple" style="height: 200px;">
      <? foreach ($projects_list as $project): ?>
        <option value="<?=$project['id'];?>" <?=((in_array($project['id'], $form_projects)) ? 'selected="selected"' : '');?>><?=$project['name'];?></option>
      <? endforeach; ?>
    </select></div>
  </div>

  <p class="spacer" style="height: 20px;">&nbsp;</p>

  <h2><?=i18n('Communication');?></h2>

  <div class="multicolumn">
    <div class="left">

      <div class="inputbox">
        <label><?=i18n('Mailing list:');?></label>
        <div class="radio"><label>
          <input type="checkbox" name="mailinglist" value="yes" <?=(($form_activatemailinglist) ? 'checked="checked"' : '');?> />
          <span><?=i18n('Activate');?></span>
        </label></div>
      </div>

    </div>
    <div class="right">

      <div class="inputbox">
        <label for="formteamxmpp"><?=i18n('XMPP chatroom:');?></label>
        <div class="input"><input type="text" id="formteamxmpp" name="xmpp" maxlength="30" value="<?=$form_xmppchatroom;?>" /></div>
      </div>

    </div>
  </div>

  <p class="spacer" style="height: 20px;clear: both;">&nbsp;</p>

  <h2><?=i18n('Logo');?></h2>

  <div class="inputbox">
    <label class="fulllength"><?=i18n('Logo:');?></label>
    <? if ($form_action == 'edit'): ?>
      <div class="radio"><label>
        <input type="radio" name="logo" value="savesettings" checked="checked" />
        <span><?=i18n('Do not change the current logo');?></span>
      </label></div>
      <div class="radio"><label>
        <input type="radio" name="logo" value="no" />
        <span><?=i18n('No logo');?></span>
      </label></div>
    <? else: ?>
      <div class="radio"><label>
        <input type="radio" name="logo" value="no" checked="checked" />
        <span><?=i18n('No logo');?></span>
      </label></div>
    <? endif; ?>
  </div>

  <? if ($form_action == 'edit'): ?>
    <div class="uploadpreview">
      <img src="<?=$form_preview_logo;?>" alt="current logo" />
    </div>
  <? endif; ?>

  <div class="inputbox" style="margin-left: 204px;">
    <div class="radio"><label>
      <input type="radio" name="logo" value="url" <?=(($form_select == 'url') ? 'checked="checked"' : '');?> />
      <span><?=i18n('By URL:');?></span>
    </label></div>

    <div class="input"><input type="text" name="logo-url" style="width: 300px;" /></div>
  </div>

  <div class="inputbox" style="margin-left: 204px;">
    <div class="radio"><label>
      <input type="radio" name="logo" value="upload" <?=(($form_select == 'upload') ? 'checked="checked"' : '');?> />
      <span><?=i18n('By upload:');?></span>
    </label></div>

    <div class="input"><input type="file" name="logo-upload" style="width: 300px;" /></div>
  </div>

  <p class="spacer" style="height: 20px;">&nbsp;</p>

  <h2><?=i18n('Describe your team');?></h2>
  <p style="margin: 15px;"><?=$textview;?></p>

  <p class="buttons">
    <input type="submit" class="submit" value="<?=$form_submit;?>" />
  </p>
</form>