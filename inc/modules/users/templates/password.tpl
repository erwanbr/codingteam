    <? if (is_string($form_error)): ?>
      <div class="box error"><?=$form_error;?></div>
    <? endif; ?>

    <? if (is_string($form_info)): ?>
      <div class="box info"><?=$form_info;?></div>
    <? endif; ?>

    <h3><?=i18n('Step 1: Verify your email');?></h3>
    <p><?=i18n('Write the email address of your account. You will soon receive a key for the step 2.');?></p>
    <form action="<?=getURLbyTags($this->page);?>" method="post">
      <p>
        <strong><?=i18n('Email: ');?></strong><br />&nbsp;<input type="text" name="mail" /><br /><br />
        <input class="submit" type="submit" value="<?=i18n('Go!');?>" />
      </p>
    </form>

    <p><br /><br /></p>

    <h3><?=i18n('Step 2: Create a new password');?></h3>
    <p><?=i18n('Write the key you just receive by mail and set your new password.');?></p>
    <form action="<?=getURLbyTags($this->page);?>" method="post">
      <p>
        <strong><?=i18n('Key: ');?></strong><br />&nbsp;<input type="text" name="key" style="margin-bottom: 5px;" /><br />
        <strong><?=i18n('New password: ');?></strong><br />&nbsp;<input type="password" name="password0" style="margin-bottom: 5px;" /><br />
        <strong><?=i18n('Password confirm: ');?></strong><br />&nbsp;<input type="password" name="password1" /><br /><br />
        <input class="submit" type="submit" value="<?=i18n('Go!');?>" />
      </p>
    </form>