<?php $fm_edit = ($form_action != 'add'); ?>
<div class="tk fm">
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=(($fm_edit) ? $form_submit : i18n('Add a project'));?></h1>
      <p><?=(($fm_edit) ? i18n('Change how your project is presented on the forge.') : i18n('Give your project a home: a page, a code repository, tickets, a forum and more.'));?></p>
    </div>
  </header>

  <?php if (is_string($form_info)): ?>
    <section class="tk-card fm-done">
      <i class="fas fa-check-circle"></i>
      <h2><?=$form_info;?></h2>
      <p>
        <a href="dashboard" class="tk-btn"><i class="fas fa-th-large"></i><?=i18n('Dashboard');?></a>
        <?php if ($form_dbname !== ''): ?><a href="project/<?=$form_dbname;?>" class="tk-btn tk-btn-primary"><i class="fas fa-arrow-right"></i><?=i18n('See the project');?></a><?php endif; ?>
      </p>
    </section>
  <?php else: ?>

  <?php if (is_string($form_error)): ?>
    <div class="fm-error" role="alert"><i class="fas fa-exclamation-circle"></i><div><strong><?=i18n('The project could not be saved');?></strong><?=$form_error;?></div></div>
  <?php endif; ?>

  <div class="tk-layout">
    <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data" id="form" class="fm-form">

      <section class="tk-card fm-section">
        <h2><span class="fm-step">1</span><?=i18n('The essentials');?></h2>
        <p class="fm-lead"><?=i18n('What everybody sees first.');?></p>
        <div class="fm-grid">
          <label class="fm-field">
            <span class="fm-label"><?=i18n('Project name');?> <b>*</b></span>
            <input type="text" name="name" value="<?=$form_name;?>" maxlength="100" required="required" autocomplete="off" placeholder="<?=i18n('My great project');?>" />
          </label>

          <label class="fm-field">
            <span class="fm-label"><?=i18n('Address');?> <b>*</b></span>
            <span class="fm-prefix" title="<?=$base;?>project/"><span><bdi><?=preg_replace('#^https?://#', '', $base);?>project/</bdi></span><input type="text" name="dbname" value="<?=$form_dbname;?>" maxlength="30" pattern="[0-9a-z_\-]+" data-fm-slug="name"<?=(($fm_edit) ? ' disabled="disabled"' : ' required="required"');?> autocomplete="off" /></span>
            <small class="fm-hint"><?=(($fm_edit) ? i18n('The address can not be changed.') : i18n('Lowercase letters, numbers, dashes and underscores. It can not be changed later.'));?></small>
          </label>

          <label class="fm-field fm-wide">
            <span class="fm-label"><?=i18n('In one sentence');?> <b>*</b></span>
            <input type="text" name="oneline" value="<?=$form_oneline;?>" maxlength="255" required="required" placeholder="<?=i18n('What does your project do?');?>" />
          </label>

          <label class="fm-field">
            <span class="fm-label"><?=i18n('Category');?></span>
            <select name="category">
              <?php foreach ($category_groups as $group): ?>
                <optgroup label="<?=$group['name'];?>">
                  <?php foreach ($group['items'] as $key => $value): ?>
                    <option value="<?=$key;?>"<?=(($key == $form_c) ? ' selected="selected"' : '');?>><?=$value;?></option>
                  <?php endforeach; ?>
                </optgroup>
              <?php endforeach; ?>
            </select>
          </label>

          <label class="fm-field">
            <span class="fm-label"><?=i18n('License');?></span>
            <select name="license">
              <?php foreach ($licenses as $key => $value): ?>
                <option value="<?=$key;?>"<?=(($key == $form_lic) ? ' selected="selected"' : '');?>><?=$value;?></option>
              <?php endforeach; ?>
            </select>
          </label>

          <label class="fm-field fm-wide">
            <span class="fm-label"><?=i18n('Website');?> <em><?=i18n('optional');?></em></span>
            <input type="url" name="website" value="<?=$form_website;?>" placeholder="https://" />
          </label>

          <?php if ($allow_private_projects): ?>
            <label class="fm-switch fm-wide">
              <input type="checkbox" name="is_private"<?=(($form_private) ? ' checked="checked"' : '');?> /><i></i>
              <span><strong><?=i18n('Private project');?></strong><em><?=i18n('Hidden from the other members of the forge.');?></em></span>
            </label>
          <?php endif; ?>
        </div>
      </section>

      <?php if (!$fm_edit): ?>
        <section class="tk-card fm-section">
          <h2><span class="fm-step">2</span><?=i18n('Source code');?></h2>
          <p class="fm-lead"><?=i18n('The kind of repository created for your code. It can not be changed later.');?></p>
          <div class="fm-choices">
            <?php foreach (array('subversion' => array('Subversion', 'fas fa-code-branch', i18n('Centralised')),
                                 'mercurial' => array('Mercurial', 'fas fa-flask', i18n('Simple and distributed')),
                                 'git' => array('Git', 'fab fa-git-alt', i18n('The most used today'))) as $key => $scm): ?>
              <label class="fm-choice">
                <input type="radio" name="scm" value="<?=$key;?>"<?=(($form_scm == $key) ? ' checked="checked"' : '');?> />
                <span><i class="<?=$scm[1];?>"></i><strong><?=$scm[0];?></strong><em><?=$scm[2];?></em></span>
              </label>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>

      <section class="tk-card fm-section">
        <h2><span class="fm-step"><?=(($fm_edit) ? 2 : 3);?></span><?=i18n('Logo');?></h2>
        <p class="fm-lead"><?=i18n('A square image of PNG, JPEG, GIF or BMP is best.');?></p>
        <div class="fm-image" data-fm-image="1" data-fm-none="<?=$logo_none;?>" data-fm-current="<?=(($fm_edit) ? $form_preview_logo : '');?>">
          <span class="fm-image-preview"><img src="<?=(($fm_edit) ? $form_preview_logo : $logo_none);?>" alt="" data-fm-image-preview="1" /></span>
          <div>
            <div class="fm-segments">
              <?php if ($fm_edit): ?>
                <label><input type="radio" name="logo" value="savesettings"<?=(($form_select == '') ? ' checked="checked"' : '');?> /><span><i class="fas fa-check"></i><?=i18n('Keep the current one');?></span></label>
              <?php endif; ?>
              <label><input type="radio" name="logo" value="upload"<?=(($form_select == 'upload') ? ' checked="checked"' : '');?> /><span><i class="fas fa-upload"></i><?=i18n('Send an image');?></span></label>
              <label><input type="radio" name="logo" value="url"<?=(($form_select == 'url') ? ' checked="checked"' : '');?> /><span><i class="fas fa-link"></i><?=i18n('From an address');?></span></label>
              <label><input type="radio" name="logo" value="no"<?=((!$fm_edit && $form_select == '') ? ' checked="checked"' : '');?> /><span><i class="fas fa-ban"></i><?=i18n('No logo');?></span></label>
            </div>
            <div class="fm-image-panel fm-image-upload">
              <label class="fm-file">
                <input type="file" name="logo-upload" accept="image/png,image/jpeg,image/gif,image/bmp" />
                <i class="fas fa-image"></i>
                <span><strong data-fm-file-name="1"><?=i18n('Choose an image');?></strong><small><?=i18n('PNG, JPEG, GIF or BMP');?></small></span>
              </label>
            </div>
            <div class="fm-image-panel fm-image-url">
              <input type="text" name="logo-url" value="<?=$form_logo_url;?>" placeholder="https://…/logo.png" />
            </div>
          </div>
        </div>
      </section>

      <section class="tk-card fm-section">
        <h2><span class="fm-step"><?=(($fm_edit) ? 3 : 4);?></span><?=i18n('Technical details');?></h2>
        <p class="fm-lead"><?=i18n('They help people find your project.');?></p>
        <div class="fm-stack">
          <fieldset class="fm-field">
            <legend class="fm-label"><?=i18n('Languages');?> <b>*</b></legend>
            <div class="fm-picker" data-fm-picker="1">
              <div class="fm-picker-head">
                <input type="search" placeholder="<?=i18n('Search a language…');?>" aria-label="<?=i18n('Search a language…');?>" />
                <span class="fm-picker-count" data-fm-count="<?=i18n('%d chosen');?>"></span>
              </div>
              <div class="fm-picked"></div>
              <div class="fm-picker-list">
                <?php foreach ($languages as $key => $value): ?>
                  <label class="fm-pick"><input type="checkbox" name="language[]" value="<?=$key;?>"<?=((in_array($key, $form_l)) ? ' checked="checked"' : '');?> /><span><?=$value;?></span></label>
                <?php endforeach; ?>
              </div>
              <p class="fm-picker-none" hidden="hidden"><?=i18n('Nothing matches your search.');?></p>
            </div>
          </fieldset>

          <fieldset class="fm-field">
            <legend class="fm-label"><?=i18n('Translations');?> <b>*</b></legend>
            <div class="fm-picker" data-fm-picker="1">
              <div class="fm-picker-head">
                <input type="search" placeholder="<?=i18n('Search a translation…');?>" aria-label="<?=i18n('Search a translation…');?>" />
                <span class="fm-picker-count" data-fm-count="<?=i18n('%d chosen');?>"></span>
              </div>
              <div class="fm-picked"></div>
              <div class="fm-picker-list">
                <?php foreach ($i18n as $key => $value): ?>
                  <label class="fm-pick"><input type="checkbox" name="translations[]" value="<?=$key;?>"<?=((in_array($key, $form_i)) ? ' checked="checked"' : '');?> /><span><?=$value;?></span></label>
                <?php endforeach; ?>
              </div>
              <p class="fm-picker-none" hidden="hidden"><?=i18n('Nothing matches your search.');?></p>
            </div>
          </fieldset>

          <fieldset class="fm-field">
            <legend class="fm-label"><?=i18n('Platforms');?></legend>
            <div class="fm-choices fm-choices-compact">
              <label class="fm-choice"><input type="radio" name="platform" value="all"<?=(($form_system == 'all') ? ' checked="checked"' : '');?> /><span><i class="fas fa-globe"></i><strong><?=i18n('Platform independant');?></strong></span></label>
              <label class="fm-choice"><input type="radio" name="platform" value="_"<?=(($form_system == '_') ? ' checked="checked"' : '');?> /><span><i class="fas fa-desktop"></i><strong><?=i18n('Some platforms only');?></strong></span></label>
            </div>
            <div class="fm-platforms">
              <?php foreach (array('posix' => array('POSIX (GNU/Linux, BSD, UNIX)', 'fab fa-linux'), 'bsd' => array('BSD (*BSD, Mac OS)', 'fab fa-apple'),
                                   'msdos' => array('MS-DOS - Microsoft Windows', 'fab fa-windows'), 'others' => array(i18n('Others'), 'fas fa-ellipsis-h')) as $key => $platform): ?>
                <label class="fm-pick"><input type="checkbox" name="platform-desc[]" value="<?=$key;?>"<?=((in_array($key, $form_p)) ? ' checked="checked"' : '');?> /><i class="<?=$platform[1];?> fa-fw"></i><span><?=$platform[0];?></span></label>
              <?php endforeach; ?>
            </div>
          </fieldset>

          <label class="fm-field">
            <span class="fm-label"><?=i18n('Tags');?> <em><?=i18n('optional');?></em></span>
            <input type="text" name="tags" value="<?=trim($form_tags);?>" placeholder="<?=i18n('game 3d opengl');?>" />
            <small class="fm-hint"><?=i18n('Separate them with spaces.');?></small>
            <div class="fm-tags" data-fm-tags="tags"></div>
          </label>
        </div>
      </section>

      <?php if ($can_donate): ?>
        <section class="tk-card fm-section">
          <h2><span class="fm-step"><i class="fas fa-heart"></i></span><?=i18n('Donations');?> <em class="fm-opt"><?=i18n('optional');?></em></h2>
          <p class="fm-lead"><?=i18n('Let people support your project with Paypal.');?></p>
          <div class="fm-grid">
            <label class="fm-field">
              <span class="fm-label"><?=i18n('Paypal ID');?></span>
              <input type="text" name="paypal" value="<?=$form_paypal;?>" />
            </label>
            <label class="fm-field">
              <span class="fm-label"><?=i18n('Currency');?></span>
              <select name="currency">
                <?php foreach ($currency_list as $key => $value): ?>
                  <option value="<?=$key;?>"<?=(($key == $form_currency) ? ' selected="selected"' : '');?>><?=$value;?></option>
                <?php endforeach; ?>
              </select>
            </label>
          </div>
        </section>
      <?php endif; ?>

      <section class="tk-card fm-section">
        <h2><span class="fm-step"><?=(($fm_edit) ? 4 : 5);?></span><?=i18n('Describe your project');?> <b class="fm-req">*</b></h2>
        <p class="fm-lead"><?=i18n('Shown on the home page of the project. Markdown is supported.');?></p>
        <?=$textview;?>
      </section>

      <div class="fm-actions">
        <p><?=i18n('Fields marked with * are required.');?></p>
        <a href="<?=(($fm_edit) ? 'project/'.$form_dbname : 'dashboard');?>" class="tk-btn"><?=i18n('Cancel');?></a>
        <button type="submit" class="tk-btn tk-btn-primary"><i class="fas <?=(($fm_edit) ? 'fa-check' : 'fa-plus');?>"></i><?=(($fm_edit) ? i18n('Save the changes') : i18n('Create the project'));?></button>
      </div>
    </form>

    <aside class="fm-side">
      <section class="tk-card">
        <h2><i class="far fa-eye"></i><?=i18n('Preview');?></h2>
        <div class="fm-card-preview">
          <span class="fm-image-preview"><img src="<?=(($fm_edit) ? $form_preview_logo : $logo_none);?>" alt="" data-fm-image-preview="1" /></span>
          <strong data-fm-bind="name" data-fm-empty="<?=i18n('Project name');?>"></strong>
          <p data-fm-bind="oneline" data-fm-empty="<?=i18n('What does your project do?');?>"></p>
          <code data-fm-bind="dbname" data-fm-prefix="project/" data-fm-empty="project/…"></code>
        </div>
      </section>

      <section class="tk-card fm-tips-card">
        <h2><i class="far fa-lightbulb"></i><?=i18n('Good to know');?></h2>
        <ul class="fm-tips">
          <li><?=i18n('A short and clear sentence makes people want to know more.');?></li>
          <li><?=i18n('You can change everything but the address and the kind of repository later, from your dashboard.');?></li>
          <li><?=i18n('Then invite other members to work with you in the access rights of the project.');?></li>
        </ul>
      </section>
    </aside>
  </div>
  <?php endif; ?>
</div>
