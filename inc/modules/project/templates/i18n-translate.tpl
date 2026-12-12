<?php
$s = $string;
$n = ($s['plural']) ? $nplurals : 1;
$current = ($s['current']) ? $s['current']['forms'] : array();
?>
<div class="tk tr">
  <nav class="tk-crumbs">
    <a href="project/<?=$_dbname;?>/i18n"><?=i18n('Internationalization');?></a>
    <span class="tk-crumbs-sep">/</span>
    <a href="project/<?=$_dbname;?>/i18n/lang/<?=$_lang;?>"><?=$langname;?></a>
    <span class="tk-crumbs-sep">/</span>
    <span><?=i18n('String #%(id)d', array('id' => $s['id']));?></span>
  </nav>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('String #%(id)d', array('id' => $s['id']));?>
        <?php if ($s['current']): ?>
          <span class="tr-state tr-state-done"><i class="fas fa-check"></i><?=i18n('Translated');?></span>
        <?php else: ?>
          <span class="tr-state"><i class="far fa-circle"></i><?=i18n('Untranslated');?></span>
        <?php endif; ?>
      </h1>
      <p><?php if ($position): ?><?=i18n('String %(pos)d of %(total)d', array('pos' => $position, 'total' => $count));?><?php else: ?><?=i18n('This string is not used anymore.');?><?php endif; ?></p>
    </div>
    <div class="tk-head-actions tr-nav">
      <?php if ($prev): ?><a class="tk-btn" href="project/<?=$_dbname;?>/i18n/translate/<?=$_lang;?>/<?=$prev;?>" title="<?=i18n('Previous string');?>" data-tr-key="prev"><i class="fas fa-chevron-left"></i><span class="tk-hide-sm"><?=i18n('Previous');?></span></a><?php endif; ?>
      <?php if ($next): ?><a class="tk-btn" href="project/<?=$_dbname;?>/i18n/translate/<?=$_lang;?>/<?=$next;?>" title="<?=i18n('Next string');?>" data-tr-key="next"><span class="tk-hide-sm"><?=i18n('Next');?></span><i class="fas fa-chevron-right"></i></a><?php endif; ?>
      <?php if ($next_untranslated): ?><a class="tk-btn tk-btn-primary" href="project/<?=$_dbname;?>/i18n/translate/<?=$_lang;?>/<?=$next_untranslated;?>"><i class="fas fa-forward"></i><?=i18n('Next untranslated');?></a><?php endif; ?>
    </div>
  </header>

  <?php if ($saved): ?><div class="tr-notice tr-notice-ok"><i class="fas fa-check-circle"></i><?=i18n('Your translation is saved. Thank you!');?></div><?php endif; ?>
  <?php if ($deleted): ?><div class="tr-notice tr-notice-ok"><i class="fas fa-check-circle"></i><?=i18n('The proposal is deleted.');?></div><?php endif; ?>
  <?php if ($empty): ?><div class="tr-notice tr-notice-warn"><i class="fas fa-exclamation-triangle"></i><?=(($s['plural']) ? i18n('Fill in every plural form to save the translation.') : i18n('The translation is empty.'));?></div><?php endif; ?>

  <div class="tk-layout">
    <div class="tk-main">
      <section class="tk-card tr-pair">
        <div class="tr-pair-part">
          <h2 class="tr-label"><?=(($baselang) ? $baselang : i18n('Original'));?>
            <?php if ($s['context'] !== FALSE): ?><span class="tr-chip" title="<?=i18n('Context');?>"><i class="fas fa-tag"></i><?=tr_text($s['context']);?></span><?php endif; ?>
          </h2>
          <?php if ($s['plural']): ?>
            <p class="tr-text tr-big"><span class="tr-form-tag"><?=i18n('Singular');?></span><?=tr_text($s['forms'][0]);?></p>
            <p class="tr-text tr-big"><span class="tr-form-tag"><?=i18n('Plural');?></span><?=tr_text($s['forms'][1]);?></p>
          <?php else: ?>
            <p class="tr-text tr-big"><?=tr_text($s['forms'][0]);?></p>
          <?php endif; ?>
        </div>
        <div class="tr-pair-part">
          <h2 class="tr-label"><?=$langname;?></h2>
          <?php if ($s['current']): ?>
            <?php foreach ($current as $i => $form): ?>
              <p class="tr-text tr-big"><?php if ($s['plural']): ?><span class="tr-form-tag"><?=$i + 1;?></span><?php endif; ?><?=tr_text($form);?></p>
            <?php endforeach; ?>
            <div class="tr-by"><?=$s['current']['avatar'];?><span><?=$s['current']['nickname'];?> · <time title="<?=strip_tags($s['current']['date_abs']);?>"><?=$s['current']['date'];?></time></span><?=tr_kind($s['current']['type']);?></div>
          <?php else: ?>
            <p class="tr-none"><i class="far fa-circle"></i><?=i18n('Not translated yet');?></p>
          <?php endif; ?>
        </div>
      </section>

      <?php if ($is_logged): ?>
        <section class="tk-card tr-compose-card" id="tr-form"><form class="tr-compose" action="project/<?=$_dbname;?>/i18n/translate/<?=$_lang;?>/<?=$s['id'];?>" method="post">
          <input type="hidden" name="translation_id" value="<?=$s['id'];?>" />
          <h2><i class="fas fa-pen"></i><?=(($s['current']) ? i18n('Propose a new version') : i18n('Translate this string'));?></h2>

          <?php if ($s['current']): ?>
            <div class="tr-kinds" role="radiogroup" aria-label="<?=i18n('Kind of change');?>">
              <label><input type="radio" name="what" value="correction" checked="checked" /><span><i class="fas fa-spell-check"></i><strong><?=i18n('Correction');?></strong><small><?=i18n('A mistake, a typo');?></small></span></label>
              <label><input type="radio" name="what" value="reformulation" /><span><i class="fas fa-pen"></i><strong><?=i18n('Reformulation');?></strong><small><?=i18n('A better wording');?></small></span></label>
            </div>
          <?php else: ?>
            <input type="hidden" name="what" value="translation" />
          <?php endif; ?>

          <?php for ($i = 0; $i < $n; $i++): ?>
            <?php $source = ($s['plural'] && $i > 0) ? $s['forms'][1] : $s['forms'][0]; ?>
            <label class="tr-field">
              <span class="tr-field-label"><?=tr_form_label($i, $n, $examples);?></span>
              <textarea name="<?=(($s['plural']) ? 'prop-'.$i : 'prop');?>" rows="2" data-original="<?=tr_plain($source);?>" data-current="<?=(isset($current[$i]) ? tr_plain($current[$i]) : '');?>" spellcheck="true"<?=(($i == 0) ? ' autofocus="autofocus"' : '');?>><?=(isset($current[$i]) ? tr_plain($current[$i]) : '');?></textarea>
            </label>
          <?php endfor; ?>
          <p class="tr-check" hidden="hidden"><i class="fas fa-exclamation-triangle"></i><span data-missing="<?=i18n('These placeholders of the original are missing:');?>"></span> <code></code></p>

          <div class="tr-compose-foot">
            <div class="tr-tools">
              <button type="button" class="tr-tool" data-tr-copy><i class="far fa-copy"></i><?=i18n('Copy the original');?></button>
              <?php if ($s['current']): ?><button type="button" class="tr-tool" data-tr-edit><i class="fas fa-undo"></i><?=i18n('Restore the current one');?></button><?php endif; ?>
            </div>
            <div class="tk-form-actions">
              <?php if ($next_untranslated): ?>
                <button type="submit" class="tk-btn" name="next" value="<?=$next_untranslated;?>"><?=i18n('Save and go to the next');?></button>
              <?php endif; ?>
              <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-save"></i><?=i18n('Save');?></button>
            </div>
          </div>
          <p class="tk-muted tr-hint"><i class="far fa-keyboard"></i> <?=i18n('Ctrl + Enter saves, Alt + arrows go to the previous or next string.');?></p>
        </form></section>
      <?php else: ?>
        <p class="tr-notice"><i class="fas fa-sign-in-alt"></i><?=i18n('Sign in to propose translations.');?></p>
      <?php endif; ?>

      <?php if (count($history) > 0): ?>
        <h2 class="tk-section-title" id="tr-history"><i class="fas fa-history"></i><?=i18n('History');?> <span class="tk-count"><?=count($history);?></span></h2>
        <ol class="tr-history">
          <?php foreach ($history as $k => $h): ?>
            <li class="<?=(($k == 0) ? 'tr-history-current' : '');?>">
              <span class="tr-history-avatar"><?=$h['avatar'];?></span>
              <div class="tr-history-body">
                <div class="tr-history-head">
                  <span><strong><?=$h['nickname'];?></strong> · <time title="<?=strip_tags($h['date_abs']);?>"><?=$h['date'];?></time></span>
                  <?=tr_kind($h['type']);?>
                  <?php if ($k == 0): ?><span class="tr-state tr-state-done"><?=i18n('Current version');?></span><?php endif; ?>
                  <?php if ($can_moderate): ?>
                    <form action="project/<?=$_dbname;?>/i18n/translate/<?=$_lang;?>/<?=$s['id'];?>" method="post" class="tr-delete">
                      <input type="hidden" name="delete-proposal" value="<?=$h['id'];?>" />
                      <button type="submit" class="tr-tool tr-tool-danger" title="<?=i18n('Delete this proposal');?>" onclick="return confirm('<?=addslashes(i18n('Do you really want to delete this translation?'));?>');"><i class="fas fa-trash-alt"></i></button>
                    </form>
                  <?php endif; ?>
                </div>
                <?php foreach ($h['forms'] as $i => $form): ?>
                  <p class="tr-text"><?php if (count($h['forms']) > 1): ?><span class="tr-form-tag"><?=$i + 1;?></span><?php endif; ?><?=tr_text($form);?></p>
                <?php endforeach; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    </div>

    <aside class="tk-side">
      <?php if (count($s['refs']) > 0): ?>
        <section class="tk-card">
          <h2><i class="fas fa-code"></i><?=i18n('Located in');?></h2>
          <ul class="tr-refs">
            <?php foreach ($ref_links as $ref): ?>
              <li><?php if ($ref[1]): ?><a href="<?=htmlspecialchars($ref[1]);?>" title="<?=i18n('See in the source code');?>"><i class="fas fa-file-code"></i><code><?=$ref[0];?></code></a><?php else: ?><i class="far fa-file"></i><code><?=$ref[0];?></code><?php endif; ?></li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endif; ?>

      <?php if ($s['plural']): ?>
        <section class="tk-card">
          <h2><i class="fas fa-layer-group"></i><?=i18n('Plural forms');?></h2>
          <p class="tk-muted tr-card-text"><?=i18n('This language has %(nb)d plural forms. Each one is used for these numbers:', array('nb' => $nplurals));?></p>
          <ul class="tr-plurals">
            <?php foreach ($examples as $i => $ex): ?><li><strong><?=i18n('Form %(n)d', array('n' => $i + 1));?></strong><span>n = <?=$ex;?></span></li><?php endforeach; ?>
          </ul>
        </section>
      <?php endif; ?>

      <section class="tk-card">
        <h2><i class="far fa-lightbulb"></i><?=i18n('Tips');?></h2>
        <ul class="tr-tips">
          <li><?=i18n('Keep the placeholders such as %(ph)s: they are replaced by values.', array('ph' => '<span class="tr-ph">%s</span>'));?></li>
          <li><?=i18n('%(nl)s marks a line break and %(sp)s a space to keep.', array('nl' => '<span class="tr-ws">↵</span>', 'sp' => '<span class="tr-sp">·</span>'));?></li>
          <li><?=i18n('Look at the other strings of the list to keep the same words.');?></li>
        </ul>
      </section>
    </aside>
  </div>
</div>
