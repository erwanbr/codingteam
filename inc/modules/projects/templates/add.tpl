<?php if ($form_action == 'add'): ?>
  <h1><?=i18n('Add a project');?></h1>
<?php else: ?>
  <h1><?=i18n('Edit a project');?></h1>
<?php endif; ?>

<?php if (is_string($form_error)): ?>
  <div class="box error"><?=$form_error;?></div>
<?php endif; ?>

<?php if (is_string($form_info)): ?>
  <div class="box info"><?=$form_info;?></div>
<?php else: ?>

  <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data" id="form" class="fancyform">
    <h2><?=i18n('Basic informations');?></h2>

    <div class="multicolumn">
      <div class="left">

        <div class="inputbox">
          <label for="formprojectname"><?=i18n('Project name:');?></label>
          <div class="input"><input type="text" id="formprojectname" name="name" value="<?=$form_name;?>" /></div>
        </div>

        <p style="height: 51px;"><!-- fake field --></p>

        <div class="inputbox">
          <label for="formprojectcategory"><?=i18n('Category:');?></label>
          <div class="select"><select name="category" id="formprojectcategory">
            <?php foreach ($categories as $key => $value): ?>
              <?php $arr = explode('-', $key); ?>
              <option value="<?=$key;?>" <?=(($key == $form_c) ? 'selected="selected"' : '');?>><?=((!empty($arr[1])) ? '&nbsp;&nbsp;&nbsp;&nbsp;' : '').$value;?></option>
            <?php endforeach; ?>
          </select></div>
        </div>

      </div>
      <div class="right">

        <div class="inputbox">
          <label for="formprojectdbname"><?=i18n('URL name:');?></label>
          <div class="input">
            <span><?=CT_BASEURL;?>project/</span>
            <input type="text" id="formprojectdbname" name="dbname" value="<?=$form_dbname;?>" <?=( ($form_action != 'add') ? 'disabled="disabled"' : '' );?> style="width: 100px;" />
          </div>
          <span class="title"><?=i18n('You can only use lowercase letters, numbers and dashes.');?></span>
        </div>

        <div class="inputbox">
          <label for="formprojectwebsite"><?=i18n('Website:');?></label>
          <div class="input"><input type="text" id="formprojectwebsite" name="website" value="<?=$form_website;?>" /></div>
        </div>

        <div class="inputbox">
          <label for="formprojectlicense"><?=i18n('License:');?></label>
          <div class="select"><select name="license" id="formprojectlicense">
            <?php foreach ($licenses as $key => $value): ?>
              <option value="<?=$key;?>" <?=(($key == $form_lic) ? 'selected="selected"' : '');?>><?=$value;?></option>
            <?php endforeach; ?>
          </select></div>
        </div>

      </div>
    </div>

    <p class="spacer" style="clear: both;height: 20px;">&nbsp;</p>

    <h2><?=i18n('Say more!');?></h2>

    <?php if ($allow_private_projects): ?>
      <div class="inputbox">
        <label for="formprojectis_private" class="fulllength"><?=i18n('Private project:');?></label>
        <div class="radio"><label>
          <input type="checkbox" name="is_private" <?=(($form_private) ? 'checked="checked"' : '');?> />
          <span><?=i18n('Yes, mark this project as private (hide it)');?></span>
        </label></div>
      </div>
    <?php endif; ?>

    <div class="inputbox">
      <label for="formprojectoneline" class="fulllength"><?=i18n('One line description:');?></label>
      <div class="input"><input type="text" id="formprojectoneline" name="oneline" value="<?=$form_oneline;?>" style="width: 600px;" /></div>
    </div>

    <?php if ($form_action == 'add'): ?>
      <div class="inputbox">
        <label class="fulllength"><?=i18n('Source Code Management:');?></label>
        <div class="radio"><label>
          <input type="radio" name="scm" value="subversion" <?=(($form_scm == 'subversion') ? 'checked="checked"' : '');?> />
          <span>Subversion</span>
        </label></div>
        <div class="radio"><label>
          <input type="radio" name="scm" value="mercurial" <?=(($form_scm == 'mercurial') ? 'checked="checked"' : '');?> />
          <span>Mercurial</span>
        </label></div>
        <div class="radio"><label>
          <input type="radio" name="scm" value="git" <?=(($form_scm == 'git') ? 'checked="checked"' : '');?> />
          <span>Git</span>
        </label></div>
      </div>
    <?php endif; ?>

    <div class="inputbox">
      <label class="fulllength"><?=i18n('Logo:');?></label>
      <?php if ($form_action == 'edit'): ?>
        <div class="radio"><label>
          <input type="radio" name="logo" value="savesettings" checked="checked" />
          <span><?=i18n('Do not change the current logo');?></span>
        </label></div>
        <div class="radio"><label>
          <input type="radio" name="logo" value="no" />
          <span><?=i18n('No logo');?></span>
        </label></div>
      <?php else: ?>
        <div class="radio"><label>
          <input type="radio" name="logo" value="no" checked="checked" />
          <span><?=i18n('No logo');?></span>
        </label></div>
      <?php endif; ?>
    </div>

    <?php if ($form_action == 'edit'): ?>
      <div class="uploadpreview">
        <img src="<?=$form_preview_logo;?>" alt="current logo" />
      </div>
    <?php endif; ?>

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

    <?php if ($can_donate): ?>
      <p class="spacer" style="clear: both;height: 20px;">&nbsp;</p>

      <h2><?=i18n('Donation');?></h2>

      <div class="multicolumn">
        <div class="left">

        <div class="inputbox">
          <label for="formprojectpaypal"><?=i18n('Paypal ID:');?></label>
          <div class="input"><input type="text" id="formprojectpaypal" name="paypal" value="<?=$form_paypal;?>" /></div>
        </div>

        </div>
        <div class="right">

        <div class="inputbox">
          <label for="formprojectcurrency"><?=i18n('Paypal currency:');?></label>
          <div class="select"><select name="currency" id="formprojectcurrency">
            <?php foreach ($currency_list as $key => $value): ?>
              <option value="<?=$key;?>" <?=(($key == $form_currency) ? 'selected="selected"' : '');?>><?=$value;?></option>
            <?php endforeach; ?>
          </select></div>
        </div>

        </div>
      </div>
    <?php endif; ?>

    <p class="spacer" style="clear: both;height: 20px;">&nbsp;</p>

    <h2><?=i18n('Technical informations');?></h2>

    <div class="multicolumn">
      <div class="left">

        <div class="inputbox">
          <label for="formprojecttags"><?=i18n('Tags:');?></label>
          <div class="input"><input type="text" id="formprojecttags" name="tags" value="<?=$form_tags;?>" /></div>
          <span class="title"><?=i18n('All tags are separated by a space and all characters are accepted.');?></span>
        </div>

        <p style="height: 81px;"><!-- fake field --></p>

      </div>
      <div class="right">

      <div class="inputbox">
        <label><?=i18n('Platform(s):');?></label>
        <div class="radio"><label>
          <input type="radio" name="platform" value="all" <?=(($form_system == 'all') ? 'checked="checked"' : '');?> />
          <span><?=i18n('Platform independant');?></span>
        </label></div>
        <div class="radio"><label>
          <input type="radio" name="platform" value="_" <?=(($form_system == '_') ? 'checked="checked"' : '');?> />
          <span><?=i18n('or:');?></span>
        </label></div>
      </div>

      <div class="inputbox">
        <div class="radio"><label>
          <input type="checkbox" name="platform-desc[]" value="posix" <?=(in_array('posix', $form_p) ? 'checked="checked"' : '');?> />
          <span>POSIX (GNU/Linux, BSD, UNIX)</span>
        </label></div>
        <div class="radio"><label>
          <input type="checkbox" name="platform-desc[]" value="bsd" <?=(in_array('bsd', $form_p) ? 'checked="checked"' : '');?> />
          <span>BSD (*BSD, Mac OS)</span>
        </label></div>
        <div class="radio"><label>
          <input type="checkbox" name="platform-desc[]" value="msdos" <?=(in_array('msdos', $form_p) ? 'checked="checked"' : '');?> />
          <span>MS-DOS - Microsoft Windows</span>
        </label></div>
        <div class="radio"><label>
          <input type="checkbox" name="platform-desc[]" value="others" <?=(in_array('others', $form_p) ? 'checked="checked"' : '');?> />
          <span><?=i18n('Others');?></span>
        </label></div>
      </div>

      </div>
    </div>

    <p class="spacer" style="clear: both;height: 20px;">&nbsp;</p>

    <div class="multicolumn">
      <div class="left">

        <div class="inputbox">
          <label style="vertical-align: top;padding-top: 20px;"><?=i18n('Language(s):');?></label>
          <div class="select"><select name="language[]" multiple="multiple" style="height: 200px;">
            <?php foreach ($languages as $key => $value): ?>
              <option value="<?=$key;?>" <?=(in_array($key, $form_l) ? 'selected="selected"' : '');?>><?=$value;?></option>
            <?php endforeach; ?>
          </select></div>
        </div>

      </div>
      <div class="right">

        <div class="inputbox">
          <label style="vertical-align: top;padding-top: 20px;"><?=i18n('Translations:');?></label>
          <div class="select"><select name="translations[]" multiple="multiple" style="height: 200px;">
            <?php foreach ($i18n as $key => $value): ?>
              <option value="<?=$key;?>" <?=(in_array($key, $form_i) ? 'selected="selected"' : '');?>><?=$value;?></option>
            <?php endforeach; ?>
          </select></div>
        </div>

      </div>
    </div>

    <p class="spacer" style="clear: both;height: 20px;">&nbsp;</p>

    <h2><?=i18n('Describe your project');?></h2>
    <p style="margin: 15px;"><?=$textview;?></p>

    <p class="buttons">
      <input type="submit" class="submit" value="<?=$form_submit;?>" />
    </p>
  </form>
<?php endif; ?>