<div class="fo fo-compose">
  <nav class="fo-crumbs" aria-label="<?=i18n('Path');?>">
    <a href="project/<?=$_dbname;?>/forum"><i class="fas fa-comments"></i><?=i18n('Discussions');?></a>
  </nav>

  <h1><?=(($_action == 'edit') ? i18n('Edit a reply') : i18n('Post a new reply'));?></h1>

  <?php if (is_string($form_error)): ?>
    <div class="box error"><?=$form_error;?></div>
  <?php endif; ?>

  <form action="<?=getURLbyTags($this->page);?>" method="post" id="form" class="fo-form">
    <div class="fo-field">
      <span><?=i18n('Message');?></span>
      <?=$textview;?>
    </div>

    <?php if (!$is_logged): ?>
      <div class="fo-guest">
        <label>
          <span><?=i18n('Nickname:');?></span>
          <input type="text" maxlength="255" name="nickname" value="<?=$form_nick;?>" />
        </label>
        <div class="fo-captcha">
          <span><?=i18n('In order to check you are not a robot, please answer to that simple question:');?></span>
          <span class="fo-captcha-q"><?=$captcha[0];?>
            <input type="text" maxlength="255" name="<?=$_SESSION['captcha'];?>" value="" size="4" />
            <input type="text" name="captcha_" value="<?=$captcha[1];?>" class="captcha" />
          </span>
        </div>
      </div>
    <?php endif; ?>

    <div class="fo-form-actions">
      <button type="submit" class="fo-btn fo-btn-primary"><i class="fas fa-paper-plane"></i><?=i18n('Post');?></button>
    </div>
  </form>
</div>
