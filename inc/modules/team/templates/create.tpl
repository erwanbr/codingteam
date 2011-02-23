<h1><?=i18n('Create a team');?></h1>

<? if (is_string($form_error)): ?>
  <div class="box error"><?=$form_error;?></div>
<? endif; ?>

<form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data" id="form">
  <h3><?=i18n('Basic informations');?></h3>
  <p style="margin: 15px;">
    <strong><?=i18n('Team name:');?><span style="color: red;">&nbsp;*</span></strong><br />
    <input type="text" name="name" style="width: 350px;margin-bottom: 15px;" value="<?=$form_name;?>" /><br />

    <strong><?=i18n('URL name (%(regex)s):', array('regex' => '<em>0-9a-z-</em>'));?><span style="color: red;">&nbsp;*</span></strong><br />
    <?=CT_BASEURL;?>team/show/&nbsp;&nbsp;<input type="text" name="dbname" maxlength="30" value="<?=$form_dbname;?>" <?=( ($form_action != 'add') ? 'disabled="disabled"' : '' );?> /><br /><br />

    <strong><?=i18n('Rule:');?><span style="color: red;">&nbsp;*</span></strong><br />
    <select name="rule" style="width: 350px;margin-bottom: 10px;">
      <option value="public" selected="selected"><?=i18n('Public');?></option>
      <option value="private"><?=i18n('Private');?></option>
    </select><br /><br />

    <strong><?=i18n('Logo:');?><span style="color: red;">&nbsp;*</span></strong><br />
    <? if ($form_action == 'edit'): ?>
      <label><input type="radio" name="logo" value="savesettings" checked="checked" />&nbsp;<em><?=i18n('Do not change the current logo');?></em></label><br />
      <label><input type="radio" name="logo" value="no" />&nbsp;<em><?=i18n('No logo');?></em></label><br />
    <? else: ?>
      <label><input type="radio" name="logo" value="no" checked="checked" /><em>&nbsp;<?=i18n('No logo');?></em></label><br />
    <? endif; ?>
  </p>

  <? if ($form_action == 'edit'): ?>
    <div style="margin-left: 40px;padding-left: 10px;margin-bottom: 30px;float: left;" class="border_left_dotted">
  <? else: ?>
    <div style="margin-left: 40px;padding-left: 10px;margin-bottom: 30px;" class="border_left_dotted">
  <? endif; ?>
    <label><input type="radio" name="logo" value="url" <?=(($form_select == 'url') ? 'checked="checked"' : '');?> />&nbsp;<em><?=i18n('By URL:');?></em></label><br />
    <input type="text" name="logo-url" style="width: 315px;margin-bottom: 15px;" /><br />

    <label><input type="radio" name="logo" value="upload" <?=(($form_select == 'upload') ? 'checked="checked"' : '');?> />&nbsp;<em><?=i18n('By upload:');?></em></label><br />
    <input type="file" name="logo-upload" style="width: 350px;" />
  </div>

  <? if ($form_action == 'edit'): ?>
    <div><img src="<?=$form_preview_logo;?>" alt="current logo" class="preview-upload" /></div>
    <p style="clear: left;">&nbsp;</p>      
  <? else: ?>
    <p>&nbsp;</p>      
  <? endif; ?>

  <h3><?=i18n('Describe your team');?><span style="color: red;">&nbsp;*</span></h3>
  <p style="margin: 15px;"><?=$textview;?></p>

  <p style="clear: left;">
    <input type="submit" class="submit" value="<?=$form_submit;?>" />
  </p>
</form>