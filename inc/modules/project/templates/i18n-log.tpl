<h1><?=i18n('Internationalization');?></h1>

<h2><?=i18n('History for %(date)s', array('date' => $date));?></h2>

<?php foreach($items as $key => $val): ?>
  <h4><?=$_langs[$key];?></h4>

  <ul>
    <?php foreach ($val as $key => $props): ?>
      <li>
        <strong><?=i18n('%(nick)s (%(nb)d contributions)', array('nick' => $key, 'nb' => count($props)));?></strong>
        <br />

        <span class="text_normal"><?=i18n('Translated strings:');?></span>
        <?php foreach ($props as $item): ?>
          <a href="project/<?=$_prjname;?>/i18n/translate/<?=$item['lang'];?>/<?=$item['text_id'];?>">#<?=$item['text_id'];?></a>
        <?php endforeach; ?>
      </li>
    <?php endforeach; ?>
  </ul>

<p>&nbsp;</p>
<?php endforeach; ?>