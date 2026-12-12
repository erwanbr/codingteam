<?php
// The fields of a new translation: one text, or one per plural form
$tr_fields = function ($s, $prefix, $nplurals, $examples) {
    $out = '';
    $n = ($s['plural']) ? $nplurals : 1;
    $current = ($s['current']) ? $s['current']['forms'] : array();
    for ($i = 0; $i < $n; $i++)
    {
        $name = ($s['plural']) ? $prefix.'-'.$i : $prefix;
        $source = ($s['plural'] && $i > 0) ? $s['forms'][1] : $s['forms'][0];
        $out .= '<label class="tr-field">'.
                (($s['plural']) ? '<span class="tr-field-label">'.tr_form_label($i, $n, $examples).'</span>' : '').
                '<textarea name="'.$name.'" rows="1" data-original="'.tr_plain($source).'" data-current="'.(isset($current[$i]) ? tr_plain($current[$i]) : '').'" placeholder="'.(($s['current']) ? i18n('Improve this translation…') : i18n('Type the translation…')).'" spellcheck="true"></textarea>'.
                '</label>';
    }

    return $out;
};
?>
<div class="tk tr">
  <nav class="tk-crumbs">
    <a href="project/<?=$_dbname;?>/i18n"><?=i18n('Internationalization');?></a>
    <span class="tk-crumbs-sep">/</span>
    <span><?=$langname;?></span>
  </nav>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=$langname;?> <span class="tr-code"><?=$_lang;?></span></h1>
      <p><?=i18n('%(done)s of %(total)s strings translated', array('done' => i18nNumber($done, $ui_lang), 'total' => i18nNumber($total, $ui_lang)));?><?php if ($q !== ''): ?> · <?=i18n('in the search results');?><?php endif; ?></p>
    </div>
    <div class="tk-head-actions">
      <?php if (count($languages) > 1): ?>
        <details class="tk-menu">
          <summary class="tk-btn"><i class="fas fa-language"></i><span class="tk-hide-sm"><?=i18n('Change the language');?></span><i class="fas fa-caret-down tk-caret"></i></summary>
          <div class="tk-menu-panel">
            <strong class="tk-menu-title"><?=i18n('Switch to another language');?></strong>
            <?php foreach ($languages as $code => $name): ?>
              <a href="project/<?=$_dbname;?>/i18n/lang/<?=$code;?>"<?=(($code == $_lang) ? ' class="tk-current"' : '');?>><?=$name;?></a>
            <?php endforeach; ?>
          </div>
        </details>
      <?php endif; ?>
    </div>
  </header>

  <div class="tr-summary">
    <?=tr_progress($done, $total);?>
    <?php if ($contribs_number > 0): ?>
      <div class="tr-contribs">
        <span class="tk-muted"><?=(($contribs_number == 1) ? i18n('1 contributor') : i18n('%(nb)d contributors', array('nb' => $contribs_number)));?></span>
        <span class="tr-avatars"><?php foreach (array_slice($contribs, 0, 12) as $c): ?><?=$c;?><?php endforeach; ?></span>
      </div>
    <?php endif; ?>
  </div>

  <?php if ($saved !== FALSE): ?>
    <div class="tr-notice tr-notice-ok"><i class="fas fa-check-circle"></i>
      <?=(($saved == 0) ? i18n('No translation was changed.') : (($saved == 1) ? i18n('1 translation saved. Thank you!') : i18n('%(nb)d translations saved. Thank you!', array('nb' => $saved))));?>
    </div>
  <?php endif; ?>
  <?php if ($incomplete > 0): ?>
    <div class="tr-notice tr-notice-warn"><i class="fas fa-exclamation-triangle"></i>
      <?=i18n('%(nb)d translations were not saved: every plural form must be filled in.', array('nb' => $incomplete));?>
    </div>
  <?php endif; ?>

  <form action="<?=$base;?>" method="get"><div class="tk-searchbar">
    <label class="tk-search">
      <i class="fas fa-search"></i>
      <input type="search" name="q" value="<?=htmlspecialchars($q);?>" placeholder="<?=i18n('Search in the originals and the translations…');?>" aria-label="<?=i18n('Search');?>" />
    </label>
    <?php if ($filter != 'all'): ?><input type="hidden" name="filter" value="<?=$filter;?>" /><?php endif; ?>
    <button type="submit" class="tk-btn"><?=i18n('Search');?></button>
  </div></form>

  <div class="tk-box">
    <div class="tk-box-head">
      <nav class="tk-states">
        <a href="<?=$filter_urls['all'];?>"<?=(($filter == 'all') ? ' class="current"' : '');?>><i class="fas fa-list"></i><?=i18n('All');?> <span class="tk-count"><?=$counts['all'];?></span></a>
        <a href="<?=$filter_urls['untranslated'];?>"<?=(($filter == 'untranslated') ? ' class="current"' : '');?>><i class="far fa-circle"></i><?=i18n('Untranslated');?> <span class="tk-count"><?=$counts['untranslated'];?></span></a>
        <a href="<?=$filter_urls['translated'];?>"<?=(($filter == 'translated') ? ' class="current"' : '');?>><i class="fas fa-check"></i><?=i18n('Translated');?> <span class="tk-count"><?=$counts['translated'];?></span></a>
      </nav>
      <?php if ($q !== ''): ?>
        <a class="tk-clear" href="<?=$base.(($filter != 'all') ? '?filter='.$filter : '');?>"><i class="fas fa-times"></i><?=i18n('Clear the search');?></a>
      <?php endif; ?>
    </div>

    <?php if (count($strings) == 0): ?>
      <div class="tk-empty tk-empty-flat">
        <i class="fas fa-<?=(($filter == 'untranslated' && $q === '') ? 'check-circle' : 'search');?>"></i>
        <p><strong><?=(($filter == 'untranslated' && $q === '') ? i18n('Everything is translated!') : i18n('No string matches.'));?></strong></p>
      </div>
    <?php else: ?>

    <form action="<?=$form_action;?>" method="post" class="tr-form">
      <input type="hidden" name="quicksubmit" value="yes" />
      <div class="tr-cols tk-hide-sm">
        <span><?=(($baselang) ? $baselang : i18n('Original'));?></span>
        <span><?=$langname;?></span>
      </div>
      <ul class="tr-msgs">
        <?php foreach ($strings as $s): ?>
          <li class="tr-msg<?=(($s['current']) ? '' : ' tr-msg-todo');?>" id="msgid-<?=$s['id'];?>">
            <div class="tr-original">
              <div class="tr-msg-meta">
                <a class="tr-id" href="project/<?=$_dbname;?>/i18n/translate/<?=$_lang;?>/<?=$s['id'];?>">#<?=$s['id'];?></a>
                <?php if ($s['context'] !== FALSE): ?><span class="tr-chip" title="<?=i18n('Context');?>"><i class="fas fa-tag"></i><?=tr_text($s['context']);?></span><?php endif; ?>
                <?php if ($s['plural']): ?><span class="tr-chip"><i class="fas fa-layer-group"></i><?=i18n('Plural');?></span><?php endif; ?>
                <?php if (count($s['refs']) > 0): ?><span class="tr-chip tr-chip-ref" title="<?=implode(' ', $s['refs']);?>"><i class="fas fa-code"></i><?=$s['refs'][0];?><?=((count($s['refs']) > 1) ? ' +'.(count($s['refs']) - 1) : '');?></span><?php endif; ?>
              </div>
              <?php if ($s['plural']): ?>
                <p class="tr-text"><span class="tr-form-tag"><?=i18n('Singular');?></span><?=tr_text($s['forms'][0]);?></p>
                <p class="tr-text"><span class="tr-form-tag"><?=i18n('Plural');?></span><?=tr_text($s['forms'][1]);?></p>
              <?php else: ?>
                <p class="tr-text"><?=tr_text($s['forms'][0]);?></p>
              <?php endif; ?>
            </div>

            <div class="tr-translation">
              <?php if ($s['current']): ?>
                <?php foreach ($s['current']['forms'] as $i => $form): ?>
                  <p class="tr-text"><?php if ($s['plural']): ?><span class="tr-form-tag"><?=$i + 1;?></span><?php endif; ?><?=tr_text($form);?></p>
                <?php endforeach; ?>
                <div class="tr-by">
                  <?=$s['current']['avatar'];?>
                  <span><?=$s['current']['nickname'];?> · <time title="<?=strip_tags($s['current']['date_abs']);?>"><?=$s['current']['date'];?></time></span>
                  <?php if ($s['nrev'] > 1): ?>
                    <a href="project/<?=$_dbname;?>/i18n/translate/<?=$_lang;?>/<?=$s['id'];?>#tr-history"><i class="fas fa-history"></i><?=i18n('%(nb)d versions', array('nb' => $s['nrev']));?></a>
                  <?php endif; ?>
                </div>
              <?php else: ?>
                <p class="tr-none"><i class="far fa-circle"></i><?=i18n('Not translated yet');?></p>
              <?php endif; ?>

              <?php if ($is_logged && $s['current']): ?>
                <details class="tr-new tr-new-more">
                  <summary class="tr-tools">
                    <span class="tr-tool"><i class="fas fa-pen"></i><?=i18n('Improve the translation');?></span>
                    <a class="tr-tool" href="project/<?=$_dbname;?>/i18n/translate/<?=$_lang;?>/<?=$s['id'];?>"><i class="fas fa-expand-alt"></i><?=i18n('Details');?></a>
                  </summary>
                  <?=$tr_fields($s, 'prop-'.$s['id'], $nplurals, $examples);?>
                  <div class="tr-tools">
                    <button type="button" class="tr-tool" data-tr-edit><i class="fas fa-pen"></i><?=i18n('Start from the current one');?></button>
                    <button type="button" class="tr-tool" data-tr-copy><i class="far fa-copy"></i><?=i18n('Copy the original');?></button>
                  </div>
                </details>
              <?php elseif ($is_logged): ?>
                <div class="tr-new">
                  <?=$tr_fields($s, 'prop-'.$s['id'], $nplurals, $examples);?>
                  <div class="tr-tools">
                    <button type="button" class="tr-tool" data-tr-copy title="<?=i18n('Copy the original into the field');?>"><i class="far fa-copy"></i><?=i18n('Copy the original');?></button>
                    <a class="tr-tool" href="project/<?=$_dbname;?>/i18n/translate/<?=$_lang;?>/<?=$s['id'];?>"><i class="fas fa-expand-alt"></i><?=i18n('Details');?></a>
                  </div>
                </div>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>

      <?php if ($is_logged): ?>
        <div class="tr-savebar">
          <span class="tk-muted"><i class="fas fa-info-circle"></i> <span data-tr-counter data-none="<?=i18n('Only the filled fields are saved.');?>" data-one="<?=i18n('1 translation to save');?>" data-many="<?=i18n('%(nb)d translations to save');?>"><?=i18n('Only the filled fields are saved.');?></span></span>
          <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-save"></i><?=i18n('Save the translations');?></button>
        </div>
      <?php endif; ?>
    </form>
    <?php endif; ?>
  </div>

  <?php if (!$is_logged): ?>
    <p class="tr-notice"><i class="fas fa-sign-in-alt"></i><?=i18n('Sign in to propose translations.');?></p>
  <?php endif; ?>

  <?php if ($nbpages > 1): ?>
    <div class="tk-pagination">
      <span class="tk-pagination-links tr-pages">
        <?php if ($page > 1): ?><a href="<?=$page_urls[$page - 1];?>" aria-label="<?=i18n('Previous page');?>"><i class="fas fa-chevron-left"></i></a><?php endif; ?>
        <?php foreach ($page_urls as $i => $url): ?>
          <?php if ($i == 1 || $i == $nbpages || abs($i - $page) <= 2): ?>
            <?php if ($i == $page): ?><b><?=$i;?></b><?php else: ?><a href="<?=$url;?>"><?=$i;?></a><?php endif; ?>
          <?php elseif (abs($i - $page) == 3): ?>
            <span>…</span>
          <?php endif; ?>
        <?php endforeach; ?>
        <?php if ($page < $nbpages): ?><a href="<?=$page_urls[$page + 1];?>" aria-label="<?=i18n('Next page');?>"><i class="fas fa-chevron-right"></i></a><?php endif; ?>
      </span>
      <span class="tk-muted"><?=$range;?></span>
    </div>
  <?php endif; ?>
</div>
