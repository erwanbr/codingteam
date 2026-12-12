<?php $fm_edit = ($form_action != 'add'); ?>
<div class="tk fm">
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=$form_submit;?></h1>
      <p><?=(($fm_edit) ? i18n('Change how your team is presented on the forge.') : i18n('Bring people together around one or several projects.'));?></p>
    </div>
  </header>

  <?php if (is_string($form_error)): ?>
    <div class="fm-error" role="alert"><i class="fas fa-exclamation-circle"></i><div><strong><?=i18n('The team could not be saved');?></strong><?=$form_error;?></div></div>
  <?php endif; ?>

  <div class="tk-layout">
    <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data" id="form" class="fm-form">

      <section class="tk-card fm-section">
        <h2><span class="fm-step">1</span><?=i18n('The essentials');?></h2>
        <p class="fm-lead"><?=i18n('What everybody sees first.');?></p>
        <div class="fm-grid">
          <label class="fm-field">
            <span class="fm-label"><?=i18n('Team name');?> <b>*</b></span>
            <input type="text" name="name" maxlength="60" value="<?=$form_name;?>" required="required" autocomplete="off" placeholder="<?=i18n('The translators');?>" />
          </label>

          <label class="fm-field">
            <span class="fm-label"><?=i18n('Address');?> <b>*</b></span>
            <span class="fm-prefix" title="<?=$base;?>teams/show/"><span><bdi><?=preg_replace('#^https?://#', '', $base);?>teams/show/</bdi></span><input type="text" name="dbname" maxlength="30" value="<?=$form_dbname;?>" pattern="[0-9a-z\-]+" data-fm-slug="name" data-fm-dash="1"<?=(($fm_edit) ? ' disabled="disabled"' : ' required="required"');?> autocomplete="off" /></span>
            <small class="fm-hint"><?=(($fm_edit) ? i18n('The address can not be changed.') : i18n('Lowercase letters, numbers and dashes. It can not be changed later.'));?></small>
          </label>

          <fieldset class="fm-field fm-wide">
            <legend class="fm-label"><?=i18n('Who can join?');?></legend>
            <div class="fm-choices">
              <?php foreach (array('public'     => array(i18n('Public'), 'fas fa-globe-europe', i18n('Everybody sees the team and can join it')),
                                   'restricted' => array(i18n('Restricted'), 'fas fa-user-check', i18n('Everybody sees the team, you add its members')),
                                   'private'    => array(i18n('Private'), 'fas fa-lock', i18n('Only its members see the team'))) as $key => $rule): ?>
                <label class="fm-choice">
                  <input type="radio" name="rule" value="<?=$key;?>"<?=(($form_rule == $key) ? ' checked="checked"' : '');?> />
                  <span><i class="<?=$rule[1];?>"></i><strong><?=$rule[0];?></strong><em><?=$rule[2];?></em></span>
                </label>
              <?php endforeach; ?>
            </div>
          </fieldset>
        </div>
      </section>

      <section class="tk-card fm-section">
        <h2><span class="fm-step">2</span><?=i18n('Related projects');?> <b class="fm-req">*</b></h2>
        <p class="fm-lead"><?=i18n('The projects the team works on, among yours.');?></p>
        <?php if (count($projects_list) > 0): ?>
          <div class="fm-projects">
            <?php foreach ($projects_list as $project): ?>
              <label class="fm-project">
                <input type="checkbox" name="projects[]" value="<?=$project['id'];?>"<?=((in_array($project['id'], $form_projects)) ? ' checked="checked"' : '');?> />
                <span>
                  <img src="<?=$project['logourl'];?>" alt="" loading="lazy" />
                  <strong><?=$project['name'];?></strong>
                  <?php if ($project['oneline'] !== ''): ?><em><?=$project['oneline'];?></em><?php endif; ?>
                  <i class="fas fa-check-circle"></i>
                </span>
              </label>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="tk-empty">
            <p><?=i18n('A team works on projects: start with adding yours.');?></p>
            <a href="projects/add" class="tk-btn tk-btn-small"><i class="fas fa-plus"></i><?=i18n('Add a project');?></a>
          </div>
        <?php endif; ?>
      </section>

      <section class="tk-card fm-section">
        <h2><span class="fm-step">3</span><?=i18n('Communication');?> <em class="fm-opt"><?=i18n('optional');?></em></h2>
        <p class="fm-lead"><?=i18n('Where the members talk to each other.');?></p>
        <div class="fm-grid">
          <label class="fm-field">
            <span class="fm-label"><i class="far fa-envelope fa-fw"></i><?=i18n('Mailing list');?></span>
            <input type="text" name="mailinglist" value="<?=$form_mailinglist;?>" placeholder="team@lists.example.org" />
          </label>
          <label class="fm-field">
            <span class="fm-label"><i class="fas fa-comments fa-fw"></i><?=i18n('XMPP chatroom');?></span>
            <input type="text" name="xmpp" value="<?=$form_xmppchatroom;?>" placeholder="team@conference.example.org" />
          </label>
        </div>
      </section>

      <section class="tk-card fm-section">
        <h2><span class="fm-step">4</span><?=i18n('Logo');?></h2>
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
        <h2><span class="fm-step">5</span><?=i18n('Describe your team');?> <b class="fm-req">*</b></h2>
        <p class="fm-lead"><?=i18n('Who you are, what you do and how to join you. Markdown is supported.');?></p>
        <?=$textview;?>
      </section>

      <div class="fm-actions">
        <p><?=i18n('Fields marked with * are required.');?></p>
        <a href="<?=(($fm_edit) ? 'teams/show/'.$form_dbname : 'dashboard');?>" class="tk-btn"><?=i18n('Cancel');?></a>
        <button type="submit" class="tk-btn tk-btn-primary"><i class="fas <?=(($fm_edit) ? 'fa-check' : 'fa-users');?>"></i><?=(($fm_edit) ? i18n('Save the changes') : i18n('Create the team'));?></button>
      </div>
    </form>

    <aside class="fm-side">
      <section class="tk-card">
        <h2><i class="far fa-eye"></i><?=i18n('Preview');?></h2>
        <div class="fm-card-preview">
          <span class="fm-image-preview"><img src="<?=(($fm_edit) ? $form_preview_logo : $logo_none);?>" alt="" data-fm-image-preview="1" /></span>
          <strong data-fm-bind="name" data-fm-empty="<?=i18n('Team name');?>"></strong>
          <code data-fm-bind="dbname" data-fm-prefix="teams/show/" data-fm-empty="teams/show/…"></code>
        </div>
      </section>

      <section class="tk-card fm-tips-card">
        <h2><i class="far fa-lightbulb"></i><?=i18n('Good to know');?></h2>
        <ul class="fm-tips">
          <li><?=i18n('You lead the team you create, and you are its first member.');?></li>
          <li><?=i18n('A team can be related to several projects.');?></li>
          <li><?=i18n('You can change everything but the address later, from your dashboard.');?></li>
        </ul>
      </section>
    </aside>
  </div>
</div>
