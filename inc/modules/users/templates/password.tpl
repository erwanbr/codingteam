<div class="tk fm fm-narrow pw">
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Forgot your password?');?></h1>
      <p><?=i18n('It happens. Get a key by email, then choose a new password.');?></p>
    </div>
  </header>

  <ol class="fm-steps">
    <li class="<?=(($form_step == 1) ? 'fm-step-on' : 'fm-step-done');?>"><span><?=(($form_step == 1) ? '1' : '<i class="fas fa-check"></i>');?></span><?=i18n('Get a key');?></li>
    <li class="<?=(($form_step == 2) ? 'fm-step-on' : '');?>"><span>2</span><?=i18n('New password');?></li>
  </ol>

  <?php if (is_string($form_error)): ?>
    <div class="fm-error" role="alert"><i class="fas fa-exclamation-circle"></i><div><strong><?=i18n('Let us try again');?></strong><?=$form_error;?></div></div>
  <?php endif; ?>

  <?php if (is_string($form_info)): ?>
    <div class="pw-sent" role="status"><i class="fas fa-paper-plane"></i><div><strong><?=$form_info;?></strong><?=i18n('The email holds a key, valid for 24 hours. Paste it below.');?></div></div>
  <?php endif; ?>

<?php if ($form_step == 1): ?>
  <form action="<?=getURLbyTags($this->page);?>" method="post" class="fm-form">
    <section class="tk-card fm-section">
      <h2><span class="fm-step"><i class="fas fa-envelope"></i></span><?=i18n('Your email address');?></h2>
      <p class="fm-lead"><?=i18n('Write the email address of your account. You will soon receive a key for the step 2.');?></p>
      <label class="fm-field">
        <span class="fm-label"><?=i18n('Email');?></span>
        <input type="email" name="mail" maxlength="255" value="<?=$form_mail;?>" required="required" autocomplete="email" autofocus="autofocus" placeholder="you@example.org" />
      </label>
      <div class="pw-actions">
        <a href="users/password/key"><?=i18n('I already have a key');?></a>
        <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-paper-plane"></i><?=i18n('Send me a key');?></button>
      </div>
    </section>
  </form>

<?php else: ?>
  <form action="<?=getURLbyTags($this->page);?>" method="post" class="fm-form">
    <section class="tk-card fm-section">
      <h2><span class="fm-step"><i class="fas fa-key"></i></span><?=i18n('Choose a new password');?></h2>
      <p class="fm-lead"><?=i18n('Write the key you just received by email and set your new password.');?></p>
      <div class="fm-stack">
        <label class="fm-field">
          <span class="fm-label"><?=i18n('Key');?></span>
          <input type="text" name="key" value="<?=$form_key;?>" required="required" autocomplete="off" spellcheck="false" class="pw-key" <?=(($form_key === '') ? 'autofocus="autofocus"' : '');?> />
        </label>
        <label class="fm-field">
          <span class="fm-label"><?=i18n('New password');?></span>
          <span class="fm-with-btn"><input type="password" name="password0" maxlength="40" required="required" autocomplete="new-password" <?=(($form_key !== '') ? 'autofocus="autofocus"' : '');?> /><button type="button" data-fm-reveal="1" hidden="hidden" title="<?=i18n('Show the password');?>" aria-label="<?=i18n('Show the password');?>"><i class="far fa-eye"></i></button></span>
        </label>
        <label class="fm-field">
          <span class="fm-label"><?=i18n('Confirm the password');?></span>
          <span class="fm-with-btn"><input type="password" name="password1" maxlength="40" required="required" autocomplete="new-password" /><button type="button" data-fm-reveal="1" hidden="hidden" title="<?=i18n('Show the password');?>" aria-label="<?=i18n('Show the password');?>"><i class="far fa-eye"></i></button></span>
          <small class="fm-hint" data-fm-match="password0,password1" data-fm-ok="<?=i18n('Both passwords are the same.');?>" data-fm-ko="<?=i18n('The passwords are not the same.');?>"></small>
        </label>
      </div>
      <p class="pw-note"><i class="fas fa-shield-alt"></i><?=i18n('Your other sessions will be closed, and you will be logged in right away.');?></p>
      <div class="pw-actions">
        <a href="users/password"><?=i18n('Send a new key');?></a>
        <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-check"></i><?=i18n('Save the password');?></button>
      </div>
    </section>
  </form>
<?php endif; ?>

  <p class="pw-back"><?=i18n('Remember it after all?');?> <a href="index" onclick="var d = document.querySelector('details.hm-login'); if (d) { d.open = true; window.scrollTo(0, 0); return false; }"><?=i18n('Log in');?></a></p>
</div>
