<div class="tk tr">
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Internationalization');?></h1>
      <?php if ($total > 0 && count($langs) > 0): ?>
        <p><?=i18n('%(nb)s strings to translate into %(langs)d languages', array('nb' => i18nNumber($total, $ui_lang), 'langs' => count($langs)));?><?php if ($baselang): ?> · <?=i18n('original language: %(lang)s', array('lang' => $baselang));?><?php endif; ?></p>
      <?php endif; ?>
    </div>
    <?php if ($is_admin): ?>
      <div class="tk-head-actions">
        <a class="tk-btn" href="dashboard/i18n/<?=$_dbname;?>"><i class="fas fa-file-import"></i><?=i18n('Import or export');?></a>
      </div>
    <?php endif; ?>
  </header>

  <?php if (count($languages) == 0 || $total == 0): ?>
    <div class="tk-empty">
      <i class="fas fa-language"></i>
      <?php if ($total == 0): ?>
        <p><strong><?=i18n('There is nothing to translate yet.');?></strong></p>
        <p><?=i18n('The strings to translate come from a gettext template (.pot) imported by the project team.');?></p>
      <?php else: ?>
        <p><strong><?=i18n('No language is open for translation yet.');?></strong></p>
        <p><?=i18n('The project team chooses the languages to translate in the project settings.');?></p>
      <?php endif; ?>
      <?php if ($is_admin): ?>
        <a class="tk-btn tk-btn-primary" href="<?=(($total == 0) ? 'dashboard/i18n/' : 'projects/add/').$_dbname;?>"><i class="fas fa-<?=(($total == 0) ? 'file-import' : 'cog');?>"></i><?=(($total == 0) ? i18n('Import a template') : i18n('Choose the languages'));?></a>
      <?php endif; ?>
    </div>
  <?php else: ?>

  <section class="tk-overview">
    <div class="tk-overall">
      <div class="tk-overall-top">
        <span><?=i18n('Average progression');?></span>
        <strong><?=$global_percent;?>%</strong>
      </div>
      <?=tr_progress($global_percent, 100);?>
    </div>
    <a class="tk-stat" href="project/<?=$_dbname;?>/i18n#tr-langs"><i class="fas fa-language tk-st-working"></i><strong><?=count($langs);?></strong><span><?=((count($langs) == 1) ? i18n('language') : i18n('languages'));?></span></a>
    <a class="tk-stat" href="project/<?=$_dbname;?>/i18n#tr-langs"><i class="fas fa-check-circle tk-st-confirmed"></i><strong><?=$complete;?></strong><span><?=(($complete == 1) ? i18n('complete translation') : i18n('complete translations'));?></span></a>
    <a class="tk-stat" href="project/<?=$_dbname;?>/i18n#tr-langs"><i class="fas fa-users tk-st-resolved"></i><strong><?=$global_contribs;?></strong><span><?=(($global_contribs == 1) ? i18n('contributor') : i18n('contributors'));?></span></a>
    <a class="tk-stat" href="project/<?=$_dbname;?>/i18n#tr-langs"><i class="fas fa-quote-right tk-st-needtests"></i><strong><?=i18nNumber($total, $ui_lang);?></strong><span><?=i18n('strings');?></span></a>
  </section>

  <div class="tk-layout">
    <div class="tk-main">
      <div class="tk-box" id="tr-langs">
        <div class="tk-box-head tr-langs-head">
          <strong><?=i18n('Languages to translate');?></strong>
          <span class="tk-muted tk-hide-sm"><?=i18n('Status');?></span>
          <span class="tk-muted tk-hide-sm"><?=i18n('Latest activity');?></span>
        </div>
        <ul class="tk-list tr-langs">
          <?php foreach ($langs as $l): ?>
            <li class="tk-row tr-lang<?=(($l['untranslated'] == 0) ? ' tr-lang-done' : '');?>">
              <div class="tr-lang-name">
                <a href="project/<?=$_dbname;?>/i18n/lang/<?=$l['code'];?>"><?=$l['name'];?></a>
                <span class="tr-code"><?=$l['code'];?></span>
              </div>
              <div class="tr-lang-status">
                <div class="tr-lang-top">
                  <strong><?=$l['percent'];?>%</strong>
                  <?php if ($l['untranslated'] == 0): ?>
                    <span class="tr-ok"><i class="fas fa-check"></i><?=i18n('Complete');?></span>
                  <?php else: ?>
                    <a href="project/<?=$_dbname;?>/i18n/lang/<?=$l['code'];?>/?filter=untranslated"><?=i18n('%(nb)s to translate', array('nb' => i18nNumber($l["untranslated"], $ui_lang)));?></a>
                  <?php endif; ?>
                </div>
                <?=tr_progress($l['translated'], $total);?>
              </div>
              <div class="tr-lang-activity">
                <?php if ($l['latest']): ?>
                  <?=$l['latest']['avatar'];?>
                  <span><time title="<?=strip_tags($l['latest']['date_abs']);?>"><?=$l['latest']['date'];?></time><br />
                    <span class="tk-muted"><i class="fas fa-users"></i> <?=(($l['contributors'] == 1) ? i18n('1 contributor') : i18n('%(nb)d contributors', array('nb' => $l['contributors'])));?></span></span>
                <?php else: ?>
                  <span class="tk-muted"><?=i18n('Nobody has started yet.');?></span>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <aside class="tk-side">
      <section class="tk-card">
        <h2><i class="fas fa-hands-helping"></i><?=i18n('Help translate');?></h2>
        <p class="tk-muted tr-card-text"><?=i18n('Choose your language, then propose a translation for the strings that still need one. Each proposal is kept in the history of the string.');?></p>
        <?php if (!$is_logged): ?>
          <p class="tk-muted tr-card-text"><i class="fas fa-sign-in-alt"></i> <?=i18n('Sign in to propose translations.');?></p>
        <?php endif; ?>
      </section>

      <?php if (count($recent) > 0): ?>
        <section class="tk-card">
          <h2><i class="fas fa-history"></i><?=i18n('Latest translations');?></h2>
          <ul class="tr-recent">
            <?php foreach ($recent as $r): ?>
              <li>
                <?=$r['avatar'];?>
                <div>
                  <a href="project/<?=$_dbname;?>/i18n/translate/<?=$r['lang'];?>/<?=$r['text_id'];?>" class="tr-recent-text"><?=tr_text($r['forms'][0]);?></a>
                  <span class="tk-muted"><?=$r['langname'];?> · <?=$r['date'];?></span>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endif; ?>
    </aside>
  </div>
  <?php endif; ?>
</div>
