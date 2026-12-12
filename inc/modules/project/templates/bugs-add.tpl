<?php require_once(__DIR__.'/tickets-ui.php'); ?>
<div class="tk tk-compose">
  <nav class="tk-crumbs" aria-label="<?=i18n('Path');?>">
    <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1"><i class="fas fa-list-ul"></i><?=i18n('Tasks');?></a>
  </nav>

  <h1><?=i18n('New ticket');?></h1>

  <?php if (is_string($form_error)): ?>
    <div class="box error"><?=$form_error;?></div>
  <?php endif; ?>

  <div class="tk-layout">
    <form action="<?=getURLbyTags($this->page);?>" method="post" id="form" class="tk-main tk-form">
      <fieldset class="tk-field">
        <legend><?=i18n('What do you want to report?');?></legend>
        <div class="tk-type-picker">
          <?php $tk_first = TRUE; ?>
          <?php foreach ($type as $key => $value): ?>
            <label class="tk-type-choice">
              <input type="radio" name="type" value="<?=$key;?>"<?=(($sel_type == $key || (!$sel_type && $tk_first)) ? ' checked="checked"' : '');?> />
              <span>
                <i class="<?=(($key == 'featurerequest') ? 'far fa-lightbulb' : 'fas fa-bug');?>"></i>
                <strong><?=$value;?></strong>
                <em><?=(($key == 'featurerequest') ? i18n('An idea to make the project better') : i18n('Something does not work as expected'));?></em>
              </span>
            </label>
            <?php $tk_first = FALSE; ?>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <label class="tk-field">
        <span><?=i18n('Title');?></span>
        <input type="text" maxlength="255" name="name" value="<?=$form_name;?>" placeholder="<?=i18n('Sum it up in a few words');?>" required="required" />
      </label>

      <label class="tk-field tk-field-narrow">
        <span><?=i18n('Affected version');?></span>
        <select name="version">
          <option value=""<?=(($sel_version == '') ? ' selected="selected"' : '');?>><?=i18n('No version');?></option>
          <?php foreach ($versions as $version): ?>
            <option value="<?=$version['version'];?>"<?=(($sel_version == $version['version']) ? ' selected="selected"' : '');?>><?=$version['version'];?> (<?=$available_status[$version['status']];?>)</option>
          <?php endforeach; ?>
        </select>
      </label>

      <div class="tk-field">
        <span><?=i18n('Description');?></span>
        <?=$txt;?>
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

      <div class="tk-form-actions">
        <a class="tk-btn" href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1"><?=i18n('Cancel');?></a>
        <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-paper-plane"></i><?=i18n('Create the ticket');?></button>
      </div>
    </form>

    <aside class="tk-side">
      <section class="tk-card tk-tips">
        <h2><i class="far fa-lightbulb"></i><?=i18n('A good ticket');?></h2>
        <ul>
          <li><?=i18n('Check that it has not been reported yet.');?> <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1"><?=i18n('See the open tickets');?></a></li>
          <li><?=i18n('Give the steps to reproduce the problem, what you expected and what happened.');?></li>
          <li><?=i18n('Write #12 to link another ticket.');?></li>
        </ul>
      </section>
    </aside>
  </div>
</div>
