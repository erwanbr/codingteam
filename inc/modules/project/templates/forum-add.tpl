<div class="fo fo-compose">
  <nav class="fo-crumbs" aria-label="<?=i18n('Path');?>">
    <a href="project/<?=$_dbname;?>/forum"><i class="fas fa-comments"></i><?=i18n('Discussions');?></a>
  </nav>

  <h1><?=(($_action == 'add') ? i18n('Post a new topic') : i18n('Edit a topic'));?></h1>

  <?php if (is_string($form_error)): ?>
    <div class="box error"><?=$form_error;?></div>
  <?php endif; ?>

  <form action="<?=getURLbyTags($this->page);?>" method="post" id="form" class="fo-form">
    <label class="fo-field">
      <span><?=i18n('Title');?></span>
      <input type="text" name="title" value="<?=$form_title;?>" maxlength="255" placeholder="<?=i18n('What is it about?');?>" required="required" />
    </label>

    <fieldset class="fo-field">
      <legend><?=i18n('Category');?></legend>
      <div class="fo-cat-picker">
        <?php $fo_first = TRUE; ?>
        <?php foreach ($_categories as $catkey => $catvalue): ?>
          <label class="fo-cat-choice fo-cat-<?=$catkey;?>">
            <input type="radio" name="cat" value="<?=$catkey;?>"<?=(($form_cat == $catkey || ($form_cat == '' && $fo_first)) ? ' checked="checked"' : '');?> />
            <span><?=$catvalue;?></span>
          </label>
          <?php $fo_first = FALSE; ?>
        <?php endforeach; ?>
      </div>
    </fieldset>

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
      <a class="fo-btn" href="project/<?=$_dbname;?>/forum"><?=i18n('Cancel');?></a>
      <button type="submit" class="fo-btn fo-btn-primary"><i class="fas fa-paper-plane"></i><?=i18n('Post');?></button>
    </div>
  </form>
</div>
