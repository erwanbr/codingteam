<div class="tk dc">
  <nav class="tk-crumbs">
    <a href="<?=$base;?>"><?=i18n('Documentation');?></a>
    <span class="tk-crumbs-sep">/</span>
    <?php if (!$is_new): ?><a href="<?=$base.$pagename;?>"><?=$pagetitle;?></a><?php else: ?><span><?=$pagetitle;?></span><?php endif; ?>
    <span class="tk-crumbs-sep">/</span>
    <span><?=(($is_new) ? i18n('New page') : i18n('Edit'));?></span>
  </nav>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=(($is_new) ? i18n('Create %(name)s', array('name' => $pagetitle)) : i18n('Edit %(name)s', array('name' => $pagetitle)));?></h1>
      <p><code class="tr-code"><?=$pagename;?></code></p>
    </div>
  </header>

  <?php if (is_string($form_error)): ?>
    <div class="tr-notice tr-notice-warn"><i class="fas fa-exclamation-triangle"></i><span><?=$form_error;?></span></div>
  <?php endif; ?>

  <div class="tk-layout">
    <div class="tk-main">
      <?php if (is_string($form_previsualise)): ?>
        <section class="tk-card dc-preview">
          <h2><i class="far fa-eye"></i><?=i18n('Preview');?></h2>
          <div class="dc-article usertextcontent"><?=$form_previsualise;?></div>
        </section>
      <?php endif; ?>

      <section class="tk-card">
        <form action="<?=getURLbyTags($this->page);?>" method="post" id="form" class="dc-form">
          <div class="tk-field">
            <span><?=i18n('Content');?></span>
            <?=$textview;?>
          </div>

          <label class="tk-field">
            <span><?=i18n('Summary of the changes');?></span>
            <input type="text" name="log" maxlength="255" value="<?=$form_log;?>" placeholder="<?=(($is_new) ? i18n('Write the first version') : i18n('Fix a typo, add a section…'));?>" />
          </label>

          <?php if ($is_projectadmin): ?>
            <fieldset class="tk-field">
              <legend><?=i18n('Who can edit this page');?></legend>
              <div class="tk-type-picker">
                <label class="tk-type-choice">
                  <input type="radio" name="rule" value="true"<?=(($page_ispublic) ? ' checked="checked"' : '');?> />
                  <span><i class="fas fa-globe-europe"></i><strong><?=i18n('Everyone');?></strong><em><?=i18n('Visitors and members can improve it.');?></em></span>
                </label>
                <label class="tk-type-choice">
                  <input type="radio" name="rule" value="false"<?=((!$page_ispublic) ? ' checked="checked"' : '');?> />
                  <span><i class="fas fa-lock"></i><strong><?=i18n('Project members');?></strong><em><?=i18n('Only the members of the project can change it.');?></em></span>
                </label>
              </div>
            </fieldset>
          <?php endif; ?>

          <?php if (!$is_logged): ?>
            <div class="fo-guest">
              <label>
                <span><?=i18n('Nickname:');?></span>
                <input type="text" maxlength="255" name="nickname" value="<?=$form_nick;?>" required="required" />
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
            <a class="tk-btn" href="<?=$base.$pagename;?>"><?=i18n('Cancel');?></a>
            <button name="previsualise" type="submit" class="tk-btn"><i class="far fa-eye"></i><?=i18n('Preview');?></button>
            <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-check"></i><?=(($is_new) ? i18n('Create the page') : i18n('Save the page'));?></button>
          </div>
        </form>
      </section>
    </div>

    <aside class="tk-side">
      <section class="tk-card">
        <h2><i class="far fa-lightbulb"></i><?=i18n('Writing tips');?></h2>
        <ul class="dc-tips">
          <li><?=i18n('Titles (%(h2)s, %(h3)s) build the table of contents of the page.', array('h2' => '<code>## </code>', 'h3' => '<code>### </code>'));?></li>
          <li><?=i18n('Write the name of a page, such as %(page)s, to link to it; %(no)s writes the word without a link.', array('page' => '<code>InstallGuide</code>', 'no' => '<code>!InstallGuide</code>'));?></li>
          <li><?=i18n('%(link)s gives a link with another text.', array('link' => '<code>[wiki=InstallGuide '.i18n('installation').']</code>'));?></li>
          <li><?=i18n('Every change is kept in the history of the page.');?></li>
        </ul>
      </section>
      <?php include(__DIR__.'/doc-side.php'); ?>
    </aside>
  </div>
</div>
