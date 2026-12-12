<div class="tk tr">
  <nav class="tk-crumbs">
    <a href="dashboard"><?=i18n('Dashboard');?></a>
    <span class="tk-crumbs-sep">/</span>
    <a href="dashboard/edit/<?=$dbname;?>"><?=$prjname;?></a>
    <span class="tk-crumbs-sep">/</span>
    <span><?=i18n('Internationalization');?></span>
  </nav>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Manage the translations');?></h1>
      <p><?php if ($total > 0): ?><?=i18n('%(nb)s strings to translate into %(langs)d languages', array('nb' => i18nNumber($total, $ui_lang), 'langs' => count($exportlangs)));?><?php if ($baselang_name): ?> · <?=i18n('original language: %(lang)s', array('lang' => $baselang_name));?><?php endif; ?><?php else: ?><?=i18n('Import a template to start translating.');?><?php endif; ?></p>
    </div>
    <div class="tk-head-actions">
      <a class="tk-btn" href="project/<?=$dbname;?>/i18n"><i class="fas fa-language"></i><?=i18n('See the translations');?></a>
    </div>
  </header>

  <?php if (is_string($form_error)): ?>
    <div class="tr-notice tr-notice-warn"><i class="fas fa-exclamation-triangle"></i><span><?=$form_error;?></span></div>
  <?php endif; ?>
  <?php if (is_string($notice)): ?>
    <div class="tr-notice tr-notice-ok"><i class="fas fa-check-circle"></i><span><?=$notice;?></span></div>
  <?php endif; ?>

  <div class="tk-layout">
    <div class="tk-main">

      <div class="tr-dash-grid">
        <section class="tk-card">
          <h2><i class="fas fa-file-import"></i><?=i18n('Update the strings');?></h2>
          <p class="tk-muted tr-card-text"><?=i18n('Import the gettext template (.pot) of the project: new strings are added, the ones that disappeared are kept in the history but not translated anymore.');?></p>
          <form action="dashboard/i18n/<?=$dbname;?>" method="post" enctype="multipart/form-data" class="tr-dash-form">
            <input type="hidden" name="type" value="import-pot" />
            <?php if ($baselang): ?>
              <input type="hidden" name="lang" value="<?=$baselang;?>" />
            <?php else: ?>
              <label class="tk-field"><span><?=i18n('Original language');?></span>
                <select name="lang"><?php foreach ($langs as $key => $value): ?><option value="<?=$key;?>"<?=(($key == 'en') ? ' selected="selected"' : '');?>><?=$value;?></option><?php endforeach; ?></select>
              </label>
            <?php endif; ?>
            <label class="tr-drop"><i class="fas fa-file-upload"></i><span data-tr-file><?=i18n('Choose a .pot file');?></span><input type="file" name="file_upload" accept=".pot,.po" required="required" /></label>
            <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-upload"></i><?=i18n('Import the template');?></button>
          </form>
        </section>

        <section class="tk-card">
          <h2><i class="fas fa-language"></i><?=i18n('Import a translation');?></h2>
          <p class="tk-muted tr-card-text"><?=i18n('Import an existing translation (.po): each new translation is added to the history of its string, and the ones already known are left out.');?></p>
          <?php if ($total == 0 || count($exportlangs) == 0): ?>
            <p class="tr-notice"><i class="fas fa-info-circle"></i><?=(($total == 0) ? i18n('Import the template first.') : i18n('Choose the languages to translate in the project settings first.'));?></p>
          <?php else: ?>
            <form action="dashboard/i18n/<?=$dbname;?>" method="post" enctype="multipart/form-data" class="tr-dash-form">
              <input type="hidden" name="type" value="import-po" />
              <label class="tk-field"><span><?=i18n('Language of the translation');?></span>
                <select name="lang"><?php foreach ($exportlangs as $key => $l): ?><option value="<?=$key;?>"><?=$l['name'];?></option><?php endforeach; ?></select>
              </label>
              <label class="tr-drop"><i class="fas fa-file-upload"></i><span data-tr-file><?=i18n('Choose a .po file');?></span><input type="file" name="file_upload" accept=".po" required="required" /></label>
              <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-upload"></i><?=i18n('Import the translation');?></button>
            </form>
          <?php endif; ?>
        </section>
      </div>

      <?php if ($total > 0): ?>
        <section class="tk-box tr-dash-export">
          <div class="tk-box-head">
            <strong><i class="fas fa-file-download"></i> <?=i18n('Download the files');?></strong>
            <form action="dashboard/i18n/<?=$dbname;?>" method="post">
              <input type="hidden" name="type" value="export-pot" />
              <button type="submit" class="tk-btn tk-btn-small"><i class="fas fa-file-code"></i><?=i18n('Template (.pot)');?></button>
            </form>
          </div>
          <ul class="tk-list">
            <?php foreach ($exportlangs as $key => $l): ?>
              <li class="tk-row tr-dash-lang">
                <div class="tr-lang-name"><strong><?=$l['name'];?></strong> <span class="tr-code"><?=$key;?></span></div>
                <div class="tr-dash-progress"><?=tr_progress($l['done'], $total);?><span class="tk-muted"><?=$l['percent'];?>%</span></div>
                <form action="dashboard/i18n/<?=$dbname;?>" method="post">
                  <input type="hidden" name="type" value="export-po" />
                  <input type="hidden" name="lang" value="<?=$key;?>" />
                  <button type="submit" class="tk-btn tk-btn-small"><i class="fas fa-download"></i><?=$dbname;?>-<?=$key;?>.po</button>
                </form>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>

        <section class="tk-card tr-dash-push">
          <h2><i class="fas fa-code-branch"></i><?=i18n('Commit to the repository');?></h2>
          <?php if (!$repository): ?>
            <p class="tk-muted tr-card-text"><?=i18n('The project has no repository on this forge: download the files above and add them to your sources.');?></p>
          <?php else: ?>
            <p class="tk-muted tr-card-text"><?=i18n('Write the translations in the %(scm)s repository of the project, in one commit signed with your name.', array('scm' => $scm_name));?></p>
            <form action="dashboard/i18n/<?=$dbname;?>" method="post" class="tr-push-form">
              <input type="hidden" name="type" value="push" />
              <div class="tr-push-fields">
                <?php if ($repository != 'svn'): ?>
                  <label class="tk-field"><span><?=i18n('Branch');?></span>
                    <select name="branch"><?php foreach ($branches as $b): ?><option value="<?=htmlspecialchars($b);?>"<?=(($b == htmlspecialchars_decode($push['branch'])) ? ' selected="selected"' : '');?>><?=htmlspecialchars($b);?></option><?php endforeach; ?></select>
                  </label>
                <?php endif; ?>
                <label class="tk-field"><span><?=i18n('Path of the translations');?></span>
                  <input type="text" name="path" value="<?=$push['path'];?>" required="required" spellcheck="false" />
                  <small class="tk-muted"><?=i18n('%(lang)s is replaced by the language code.', array('lang' => '<code>{lang}</code>'));?></small>
                </label>
              </div>

              <fieldset class="tr-push-langs">
                <legend><?=i18n('Files to commit');?></legend>
                <?php foreach ($exportlangs as $key => $l): ?>
                  <label class="tk-check"><input type="checkbox" name="langs[]" value="<?=$key;?>"<?=(($l['done'] > 0) ? ' checked="checked"' : '');?> /> <?=$l['name'];?> <span class="tk-muted" data-tr-path="<?=$key;?>"><?=str_replace('{lang}', $key, $push['path']);?></span></label>
                <?php endforeach; ?>
                <label class="tk-check tr-push-template"><input type="checkbox" name="with_template" value="1" /> <?=i18n('The template');?>
                  <input type="text" name="template" value="<?=$push['template'];?>" spellcheck="false" aria-label="<?=i18n('Path of the template');?>" /></label>
              </fieldset>

              <label class="tk-field"><span><?=i18n('Commit message');?></span>
                <input type="text" name="message" value="" placeholder="<?=i18n('Update translations from CodingTeam');?>" />
              </label>

              <div class="tk-form-actions">
                <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-check"></i><?=i18n('Commit the files');?></button>
              </div>
            </form>
          <?php endif; ?>
        </section>
      <?php endif; ?>

      <?php if ($can_reset && $total > 0): ?>
        <section class="tk-card tr-danger">
          <h2><i class="fas fa-exclamation-triangle"></i><?=i18n('Danger zone');?></h2>
          <div class="tr-danger-row">
            <p class="tk-muted tr-card-text"><?=i18n('Delete every string and every translation of the project. This cannot be undone: download the files first.');?></p>
            <form action="dashboard/i18n/<?=$dbname;?>" method="post">
              <input type="hidden" name="type" value="clear-db" />
              <button type="submit" class="tk-btn tk-btn-danger" onclick="return confirm('<?=addslashes(i18n('Delete every string and every translation of the project?'));?>');"><i class="fas fa-trash-alt"></i><?=i18n('Delete the translations');?></button>
            </form>
          </div>
        </section>
      <?php endif; ?>
    </div>

    <aside class="tk-side">
      <section class="tk-card tr-dash-navcard"><nav class="tr-dash-nav">
        <h2><i class="fas fa-tachometer-alt"></i><?=$prjname;?></h2>
        <a href="dashboard/edit/<?=$dbname;?>"><i class="fas fa-home"></i><?=i18n('Overview');?></a>
        <a href="dashboard/versions/<?=$dbname;?>"><i class="fas fa-flag"></i><?=i18n('Versions, milestones');?></a>
        <a href="dashboard/accessrights/<?=$dbname;?>"><i class="fas fa-user-shield"></i><?=i18n('Access rights');?></a>
        <a href="dashboard/features/<?=$dbname;?>"><i class="fas fa-sliders-h"></i><?=i18n('Features');?></a>
        <a href="dashboard/briefcase/<?=$dbname;?>"><i class="fas fa-briefcase"></i><?=i18n('Briefcase');?></a>
        <a href="dashboard/downloads/<?=$dbname;?>"><i class="fas fa-download"></i><?=i18n('Downloads');?></a>
        <a href="dashboard/i18n/<?=$dbname;?>" class="tk-current"><i class="fas fa-language"></i><?=i18n('Internationalization');?></a>
        <a href="dashboard/news/<?=$dbname;?>"><i class="fas fa-newspaper"></i><?=i18n('News');?></a>
        <a href="dashboard/screenshots/<?=$dbname;?>"><i class="fas fa-image"></i><?=i18n('Screenshots');?></a>
        <a href="projects/add/<?=$dbname;?>"><i class="fas fa-cog"></i><?=i18n('Edit the project');?></a>
      </nav></section>

      <section class="tk-card">
        <h2><i class="far fa-lightbulb"></i><?=i18n('How it works');?></h2>
        <ol class="tr-steps">
          <li><?=i18n('Extract the strings of your sources with xgettext into a .pot file.');?></li>
          <li><?=i18n('Import it here each time the strings change.');?></li>
          <li><?=i18n('Contributors translate on the project page.');?></li>
          <li><?=i18n('Commit or download the .po files and compile them with msgfmt.');?></li>
        </ol>
      </section>
    </aside>
  </div>
</div>
