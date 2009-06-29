<h1><?=i18n('Internationalization');?></h1>
<? if ($is_admin): ?>
  <p>
    <a href="project/<?=$_dbname;?>/i18n/admin"><?=i18n('Administration');?></a>
  </p>
<? endif; ?>

<table class="legends">
  <tr>
    <td style="background-color: #FFDAB9;" class="legends_box">&nbsp;</td>
    <td style="padding-right: 30px;"><?=i18n('Untranslated');?></td>

    <td style="background-color: #C1FFC1;" class="legends_box">&nbsp;</td>
    <td style="padding-right: 30px;"><?=i18n('Translated');?></td>
  </tr>
</table>

<? foreach ($langs as $lang): ?>
  <h2><a href="project/<?=$_dbname;?>/i18n/lang/<?=$lang[0];?>">
    <strong><?=$lang[1];?></strong></a></h2>

  <div style="float: left;">
    <div class="progressbar progressbar_left" style="background-color: #C1FFC1;width: <?=$lang[2];?>px;">&nbsp;</div>
    <div class="progressbar progressbar_right" style="background-color: #FFDAB9;width: <?=$lang[3];?>px;">&nbsp;</div>
  </div>

  <div style="margin-top: 17px;">
    <span style="padding-left: 20px;font-weight: bold;"><?=$lang[4];?>%</span>
  </div>

  <div style="padding-top: 30px;margin-bottom: 30px;">
    <?=$lang[5];?>
  </div>
<? endforeach; ?>