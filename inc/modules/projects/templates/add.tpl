<? if (is_string($form_error)): ?>
  <div class="box error"><?=$form_error;?></div>
<? endif; ?>

<? if (is_string($form_info)): ?>
  <div class="box info"><?=$form_info;?></div>
<? else: ?>

  <? if ($form_action == 'add'): ?>
    <h1><?=i18n('Add a project');?></h1>
  <? else: ?>
    <h1><?=i18n('Edit a project');?></h1>
  <? endif; ?>

  <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data" id="form">
    <h3><?=i18n('Basic informations');?></h3>
    <p style="margin: 15px;">
      <? if ($allow_private_projects): ?>
        <strong><?=i18n('Is this project private?');?></strong><br />
        <label><input type="checkbox" name="is_private" <?=(($form_private) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Yes');?></label><br /><br />
      <? endif; ?>

      <strong><?=i18n('Project name:');?><span style="color: red;">&nbsp;*</span></strong><br />
      <input type="text" name="name" style="width: 350px;margin-bottom: 15px;" value="<?=$form_name;?>" /><br />

      <strong><?=i18n('URL name (%(regex)s):', array('regex' => '<em>0-9a-z_-</em>'));?><span style="color: red;">&nbsp;*</span></strong><br />
      <?=CT_BASEURL;?>project/&nbsp;&nbsp;<input type="text" name="dbname" maxlength="30" value="<?=$form_dbname;?>" <?=( ($form_action != 'add') ? 'disabled="disabled"' : '' );?> /><br /><br />

      <strong><?=i18n('One line description:');?><span style="color: red;">&nbsp;*</span></strong><br />
      <input type="text" name="oneline" style="width: 350px;margin-bottom: 15px;" value="<?=$form_oneline;?>" /><br />

      <strong><?=i18n('Website:');?></strong><br />
      <input type="text" name="website" style="width: 350px;margin-bottom: 15px;" value="<?=$form_website;?>" /><br />

      <strong><?=i18n('Category:');?><span style="color: red;">&nbsp;*</span></strong><br />
      <select name="category" style="width: 350px;margin-bottom: 15px;">
        <? foreach ($categories as $key => $value): ?>
          <? $arr = explode('-', $key); ?>
          <option value="<?=$key;?>" <?=(($key == $form_c) ? 'selected="selected"' : '');?>><?=((!empty($arr[1])) ? '&nbsp;&nbsp;&nbsp;&nbsp;' : '').$value;?></option>
        <? endforeach; ?>
      </select><br />

      <strong><?=i18n('License:');?><span style="color: red;">&nbsp;*</span></strong><br />
      <select name="license" style="width: 350px;margin-bottom: 10px;">
        <? foreach ($licenses as $key => $value): ?>
          <option value="<?=$key;?>" <?=(($key == $form_lic) ? 'selected="selected"' : '');?>><?=$value;?></option>
        <? endforeach; ?>
      </select><br />

      <? if ($form_action == 'add'): ?>
        <strong><?=i18n('Source Code Management:');?><span style="color: red;">&nbsp;*</span></strong><br />
        <label><input type="radio" name="scm" value="subversion" <?=(($form_scm == 'subversion') ? 'checked="checked"' : '');?> />&nbsp;<em>Subversion</em></label><br />
        <label><input type="radio" name="scm" value="mercurial" <?=(($form_scm == 'mercurial') ? 'checked="checked"' : '');?> />&nbsp;<em>Mercurial</em></label><br />
        <label><input type="radio" name="scm" value="git" <?=(($form_scm == 'git') ? 'checked="checked"' : '');?> />&nbsp;<em>Git</em></label><br />
      <? endif; ?>
    </p>

    <p>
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

    <? if ($can_donate): ?>
      <h3><?=i18n('Donation');?></h3>
      <p style="margin: 15px;">
        <strong><?=i18n('Paypal ID for donation:');?></strong><br />
        <input type="text" name="paypal" style="width: 350px;margin-bottom: 15px;" value="<?=$form_paypal;?>" /><br />

        <strong><?=i18n('Paypal currency:');?></strong><br />
        <select name="currency" style="width: 355px;margin-bottom: 15px;">
          <? foreach ($currency_list as $key => $value): ?>
            <option value="<?=$key;?>" <?=(($key == $form_currency) ? 'selected="selected"' : '');?>><?=$value;?></option>
          <? endforeach; ?>
        </select>
      </p>
    <? endif; ?>

    <h3><?=i18n('Technical informations');?></h3>
    <p style="margin: 15px;">
      <strong><?=i18n('Tags (separated by a space):');?></strong><br />
      <input type="text" name="tags" style="width: 350px;margin-bottom: 15px;" value="<?=$form_tags;?>" /><br />

      <strong><?=i18n('Platform(s):');?><span style="color: red;">&nbsp;*</span></strong><br />
      <label><input type="radio" name="platform" value="all" <?=(($form_system == 'all') ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Platform independant');?></label><br />
      <label><input type="radio" name="platform" value="_" <?=(($form_system == '_') ? 'checked="checked"' : '');?>/>&nbsp;<?=i18n('or:');?></label>
    </p>
    <div style="margin-left: 40px;padding-left: 10px;margin-bottom: 15px;" class="border_left_dotted">
      <label><input type="checkbox" name="platform-desc[]" value="posix" <?=(in_array('posix', $form_p) ? 'checked="checked"' : '');?> />&nbsp;POSIX (GNU/Linux, BSD, UNIX)</label><br />
      <label><input type="checkbox" name="platform-desc[]" value="bsd" <?=(in_array('bsd', $form_p) ? 'checked="checked"' : '');?> />&nbsp;BSD (*BSD, Mac OS)</label><br />
      <label><input type="checkbox" name="platform-desc[]" value="msdos" <?=(in_array('msdos', $form_p) ? 'checked="checked"' : '');?> />&nbsp;MS-DOS - Microsoft Windows</label><br />
      <label><input type="checkbox" name="platform-desc[]" value="others" <?=(in_array('others', $form_p) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Others');?></label>
    </div>
    <p style="margin: 15px;">
      <strong><?=i18n('Language(s):');?><span style="color: red;">&nbsp;*</span></strong><br />
      <select name="language[]" style="width: 350px;height: 100px;margin-bottom: 15px;" multiple="multiple">
        <? foreach ($languages as $key => $value): ?>
          <option value="<?=$key;?>" <?=(in_array($key, $form_l) ? 'selected="selected"' : '');?>><?=$value;?></option>
        <? endforeach; ?>
      </select><br />

      <strong><?=i18n('Translations:');?><span style="color: red;">&nbsp;*</span></strong><br />
      <select name="translations[]" style="width: 350px;height: 100px;" multiple="multiple">
        <? foreach ($i18n as $key => $value): ?>
          <option value="<?=$key;?>" <?=(in_array($key, $form_i) ? 'selected="selected"' : '');?>><?=$value;?></option>
        <? endforeach; ?>
      </select>
    </p>

    <h3><?=i18n('Describe your project');?><span style="color: red;">&nbsp;*</span></h3>
    <p style="margin: 15px;"><?=$textview;?></p>

    <p style="clear: left;">
      <input type="submit" class="submit" value="<?=$form_submit;?>" />
    </p>
  </form>
<? endif; ?>