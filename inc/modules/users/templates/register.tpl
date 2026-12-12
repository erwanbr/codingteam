<?php $fm_add = ($method == 'add'); ?>
<?php $fm_avatar = ($form_avatar !== '') ? $form_avatar : (($fm_add) ? 'no' : 'nochange'); ?>
<div class="tk fm<?=(($form_step == 0) ? ' fm-narrow' : '');?>">
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=(($fm_add) ? i18n('Create your account') : i18n('Edit your profile'));?></h1>
      <p><?=(($fm_add) ? i18n('Join the forge to create projects, report bugs and work with others.') : i18n('How the other members see you, and how the forge reaches you.'));?></p>
    </div>
  </header>

  <?php if ($fm_add): ?>
    <ol class="fm-steps">
      <li class="<?=(($form_step == 0) ? 'fm-step-on' : 'fm-step-done');?>"><span><?=(($form_step == 0) ? '1' : '<i class="fas fa-check"></i>');?></span><?=i18n('Check');?></li>
      <li class="<?=(($form_step == 1) ? 'fm-step-on' : '');?>"><span>2</span><?=i18n('Your account');?></li>
    </ol>
  <?php endif; ?>

  <?php if (is_string($form_error)): ?>
    <div class="fm-error" role="alert"><i class="fas fa-exclamation-circle"></i><div><strong><?=(($form_step == 0) ? i18n('Let us try again') : i18n('The account could not be saved'));?></strong><?=$form_error;?></div></div>
  <?php endif; ?>

<?php if ($form_step == 0): ?>
  <form action="<?=getURLbyTags($this->page);?>" method="post" class="fm-form">
    <section class="tk-card fm-section">
      <h2><span class="fm-step"><i class="fas fa-user-check"></i></span><?=i18n('A quick check');?></h2>
      <p class="fm-lead"><?=i18n('In order to check you are not a robot, please answer to that simple question:');?></p>
      <div class="fm-captcha">
        <span><?=$captcha[0];?></span>
        <input type="text" maxlength="255" name="<?=$_SESSION['captcha'];?>" value="" required="required" autocomplete="off" autofocus="autofocus" aria-label="<?=i18n('Your answer');?>" placeholder="<?=i18n('Answer');?>" />
        <input type="text" name="captcha_" value="<?=$captcha[1];?>" class="captcha" tabindex="-1" />
      </div>
    </section>

    <?php if ($terms): ?>
      <section class="tk-card fm-section">
        <h2><span class="fm-step"><i class="fas fa-file-contract"></i></span><?=$terms['title'];?></h2>
        <p class="fm-lead"><?=i18n('Last modification: %(date)s', array('date' => $terms_d));?></p>
        <div class="fm-terms usertextcontent"><?=$terms['text'];?></div>
      </section>
    <?php endif; ?>

    <div class="fm-actions">
      <?php if ($terms): ?><p><?=i18n('By continuing, you accept the terms of use.');?></p><?php endif; ?>
      <button type="submit" class="tk-btn tk-btn-primary"><?=(($terms) ? i18n('Accept and continue') : i18n('Continue'));?><i class="fas fa-arrow-right"></i></button>
    </div>
  </form>

<?php elseif ($form_step == 1): ?>
  <div class="tk-layout">
    <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data" class="fm-form">

      <?php $fm_n = 1; ?>
      <?php if ($fm_add): ?>
        <section class="tk-card fm-section">
          <h2><span class="fm-step"><?=$fm_n++;?></span><?=i18n('Sign in details');?></h2>
          <p class="fm-lead"><?=i18n('Your nickname is your address on the forge. It can not be changed later.');?></p>
          <div class="fm-grid">
            <label class="fm-field fm-wide">
              <span class="fm-label"><?=i18n('Nickname');?> <b>*</b></span>
              <span class="fm-prefix"><span><bdi>@</bdi></span><input type="text" name="nickname" maxlength="30" value="<?=$form_nickname;?>" required="required" pattern="[0-9A-Za-z_\-]+" autocomplete="username" /></span>
              <small class="fm-hint"><?=i18n('Letters, numbers, dashes and underscores.');?></small>
            </label>

            <label class="fm-field">
              <span class="fm-label"><?=i18n('Password');?> <b>*</b></span>
              <span class="fm-with-btn"><input type="password" name="password1" maxlength="40" required="required" autocomplete="new-password" /><button type="button" data-fm-reveal="1" hidden="hidden" title="<?=i18n('Show the password');?>" aria-label="<?=i18n('Show the password');?>"><i class="far fa-eye"></i></button></span>
            </label>

            <label class="fm-field">
              <span class="fm-label"><?=i18n('Password again');?> <b>*</b></span>
              <span class="fm-with-btn"><input type="password" name="password2" maxlength="40" required="required" autocomplete="new-password" /><button type="button" data-fm-reveal="1" hidden="hidden" title="<?=i18n('Show the password');?>" aria-label="<?=i18n('Show the password');?>"><i class="far fa-eye"></i></button></span>
              <small class="fm-hint" data-fm-match="1" data-fm-ok="<?=i18n('Both passwords are the same.');?>" data-fm-ko="<?=i18n('The passwords are not the same.');?>"></small>
            </label>

            <?php if ($xmpp_auth): ?>
              <label class="fm-field fm-wide">
                <span class="fm-label"><?=i18n('Jabber ID');?> <b>*</b></span>
                <input type="text" name="jabberid" maxlength="255" value="<?=$form_jabberid;?>" required="required" placeholder="you@example.org" />
              </label>
            <?php endif; ?>
          </div>
        </section>
      <?php endif; ?>

      <section class="tk-card fm-section">
        <h2><span class="fm-step"><?=$fm_n++;?></span><?=i18n('About you');?></h2>
        <p class="fm-lead"><?=i18n('Shown on your profile.');?></p>
        <div class="fm-grid">
          <label class="fm-field">
            <span class="fm-label"><?=i18n('First name');?> <b>*</b></span>
            <input type="text" name="name" maxlength="60" value="<?=$form_name;?>"<?=(($fm_add) ? ' required="required"' : '');?> autocomplete="given-name" />
          </label>
          <label class="fm-field">
            <span class="fm-label"><?=i18n('Last name');?> <b>*</b></span>
            <input type="text" name="surname" maxlength="60" value="<?=$form_surname;?>"<?=(($fm_add) ? ' required="required"' : '');?> autocomplete="family-name" />
          </label>
          <label class="fm-field">
            <span class="fm-label"><?=i18n('Language of the forge');?></span>
            <select name="lang">
              <?php foreach ($this->langlist as $value): ?>
                <option value="<?=$value;?>"<?=(($value == $form_lang) ? ' selected="selected"' : '');?>><?=$i18n[$value];?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label class="fm-field">
            <span class="fm-label"><?=i18n('Website');?> <em><?=i18n('optional');?></em></span>
            <input type="url" name="website" maxlength="255" value="<?=$form_website;?>" placeholder="https://" autocomplete="url" />
          </label>
        </div>
      </section>

      <section class="tk-card fm-section">
        <h2><span class="fm-step"><?=$fm_n++;?></span><?=i18n('Avatar');?></h2>
        <p class="fm-lead"><?=i18n('A square picture of you, in PNG, JPEG, GIF or BMP.');?></p>
        <div class="fm-image" data-fm-image="1" data-fm-none="<?=$avatar_none;?>" data-fm-current="<?=((!$fm_add) ? $form_preview_avatar : '');?>">
          <span class="fm-image-preview fm-image-round"><img src="<?=((!$fm_add) ? $form_preview_avatar : $avatar_none);?>" alt="" data-fm-image-preview="1" /></span>
          <div>
            <div class="fm-segments">
              <?php if (!$fm_add): ?>
                <label><input type="radio" name="avatar" value="nochange"<?=(($fm_avatar == 'nochange') ? ' checked="checked"' : '');?> /><span><i class="fas fa-check"></i><?=i18n('Keep the current one');?></span></label>
              <?php endif; ?>
              <label><input type="radio" name="avatar" value="upload"<?=(($fm_avatar == 'upload') ? ' checked="checked"' : '');?> /><span><i class="fas fa-upload"></i><?=i18n('Send a picture');?></span></label>
              <?php if ($omnij): ?>
                <label><input type="radio" name="avatar" value="jabber"<?=(($fm_avatar == 'jabber') ? ' checked="checked"' : '');?> /><span><i class="fas fa-comment-dots"></i><?=i18n('From Jabber');?></span></label>
              <?php endif; ?>
              <label><input type="radio" name="avatar" value="no"<?=(($fm_avatar == 'no') ? ' checked="checked"' : '');?> /><span><i class="fas fa-ban"></i><?=i18n('No avatar');?></span></label>
            </div>
            <div class="fm-image-panel fm-image-upload">
              <label class="fm-file">
                <input type="file" name="userfile" accept="image/png,image/jpeg,image/gif,image/bmp" />
                <i class="fas fa-portrait"></i>
                <span><strong data-fm-file-name="1"><?=i18n('Choose a picture');?></strong><small><?=i18n('PNG, JPEG, GIF or BMP');?></small></span>
              </label>
            </div>
            <?php if ($omnij): ?>
              <div class="fm-image-panel fm-image-jabber">
                <small class="fm-hint"><?=i18n('The avatar of your Jabber account is used: add %(jid)s to your contacts so that the forge can see it.', array('jid' => '<a href="xmpp:'.$omnij.'">'.$omnij.'</a>'));?></small>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <section class="tk-card fm-section">
        <h2><span class="fm-step"><?=$fm_n++;?></span><?=i18n('Contact and notifications');?></h2>
        <p class="fm-lead"><?=i18n('Your e-mail address is never shown to people who are not signed in.');?></p>
        <div class="fm-grid">
          <label class="fm-field">
            <span class="fm-label"><?=i18n('E-mail');?> <b>*</b></span>
            <input type="email" name="mail" maxlength="255" value="<?=$form_mail;?>"<?=(($fm_add) ? ' required="required"' : '');?> autocomplete="email" placeholder="you@example.org" />
          </label>
          <?php if (!$xmpp_auth): ?>
            <label class="fm-field">
              <span class="fm-label"><?=i18n('Jabber ID');?> <em><?=i18n('optional');?></em></span>
              <input type="text" name="jabberid" maxlength="255" value="<?=$form_jabberid;?>" placeholder="you@example.org" />
            </label>
          <?php elseif (!$fm_add): ?>
            <input type="hidden" name="jabberid" value="<?=$form_jabberid;?>" />
          <?php endif; ?>

          <fieldset class="fm-field fm-wide">
            <legend class="fm-label"><?=i18n('Notifications');?></legend>
            <div class="fm-choices">
              <label class="fm-choice"><input type="radio" name="notifs" value="mail"<?=(($form_notifs == 'mail') ? ' checked="checked"' : '');?> /><span><i class="far fa-envelope"></i><strong><?=i18n('By e-mail');?></strong><em><?=i18n('To your e-mail address');?></em></span></label>
              <?php if ($allow_xmpp_notifs): ?>
                <label class="fm-choice"><input type="radio" name="notifs" value="xmpp"<?=(($form_notifs == 'xmpp') ? ' checked="checked"' : '');?> /><span><i class="fas fa-comment-dots"></i><strong><?=i18n('By Jabber');?></strong><em><?=i18n('To your Jabber ID');?></em></span></label>
              <?php endif; ?>
              <label class="fm-choice"><input type="radio" name="notifs" value="no"<?=(($form_notifs == 'no') ? ' checked="checked"' : '');?> /><span><i class="far fa-bell-slash"></i><strong><?=i18n('None');?></strong><em><?=i18n('Look at the dashboard instead');?></em></span></label>
            </div>
          </fieldset>
        </div>
      </section>

      <div class="fm-actions">
        <p><?=i18n('Fields marked with * are required.');?></p>
        <?php if (!$fm_add): ?><a href="users/show/<?=$form_nickname;?>" class="tk-btn"><?=i18n('Cancel');?></a><?php endif; ?>
        <button type="submit" class="tk-btn tk-btn-primary"><i class="fas <?=(($fm_add) ? 'fa-user-plus' : 'fa-check');?>"></i><?=(($fm_add) ? i18n('Create my account') : i18n('Save the changes'));?></button>
      </div>
    </form>

    <aside class="fm-side">
      <section class="tk-card">
        <h2><i class="far fa-eye"></i><?=i18n('Preview');?></h2>
        <div class="fm-card-preview">
          <span class="fm-image-preview fm-image-round"><img src="<?=((!$fm_add) ? $form_preview_avatar : $avatar_none);?>" alt="" data-fm-image-preview="1" /></span>
          <strong data-fm-bind="name surname" data-fm-empty="<?=i18n('Your name');?>"></strong>
          <?php if ($fm_add): ?>
            <p data-fm-bind="nickname" data-fm-prefix="@" data-fm-empty="@…"></p>
          <?php else: ?>
            <p>@<?=$form_nickname;?></p>
          <?php endif; ?>
        </div>
      </section>

      <section class="tk-card fm-tips-card">
        <h2><i class="far fa-lightbulb"></i><?=i18n('Good to know');?></h2>
        <ul class="fm-tips">
          <?php if ($fm_add): ?>
            <li><?=i18n('Your nickname appears in the addresses of your profile and of your files.');?></li>
            <li><?=i18n('Choose a password that you do not use anywhere else.');?></li>
          <?php else: ?>
            <li><?=i18n('Your nickname and your password can not be changed here.');?></li>
          <?php endif; ?>
          <li><?=i18n('Notifications tell you about the activity of your projects and your messages.');?></li>
        </ul>
      </section>
    </aside>
  </div>
<?php endif; ?>
</div>
