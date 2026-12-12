<div class="tk tr">
  <nav class="tk-crumbs">
    <a href="project/<?=$_dbname;?>/i18n"><?=i18n('Internationalization');?></a>
    <span class="tk-crumbs-sep">/</span>
    <span><?=i18n('History');?></span>
  </nav>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Translations of %(date)s', array('date' => $date));?></h1>
      <p><?=(($nb == 1) ? i18n('1 translation') : i18n('%(nb)d translations', array('nb' => $nb)));?>, <?=(($nb_authors == 1) ? i18n('1 contributor') : i18n('%(nb)d contributors', array('nb' => $nb_authors)));?></p>
    </div>
  </header>

  <?php foreach ($items as $code => $group): ?>
    <section class="tk-box tr-log">
      <div class="tk-box-head">
        <a href="project/<?=$_dbname;?>/i18n/lang/<?=$code;?>"><strong><?=$group['name'];?></strong></a>
        <span class="tk-count"><?=count($group['props']);?></span>
      </div>
      <ul class="tk-list">
        <?php foreach ($group['props'] as $p): ?>
          <li class="tk-row tr-log-row">
            <?=$p['avatar'];?>
            <div class="tr-log-body">
              <a class="tr-log-pair" href="project/<?=$_dbname;?>/i18n/translate/<?=$code;?>/<?=$p['text_id'];?>">
                <span class="tr-log-original"><?=tr_text($p['original']);?></span>
                <i class="fas fa-long-arrow-alt-right"></i>
                <span class="tr-log-translation"><?=tr_text($p['forms'][0]);?></span>
              </a>
              <span class="tk-muted"><?=$p['nickname'];?> · <?=$p['time'];?> · #<?=$p['text_id'];?></span>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endforeach; ?>
</div>
