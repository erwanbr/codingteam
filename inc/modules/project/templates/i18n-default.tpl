<h1><?=i18n('Internationalization');?></h1>
<? if ($is_admin): ?>
  <p>
    <a href="project/<?=$_dbname;?>/i18n/admin"><?=i18n('Administration');?></a>
  </p>
<? endif; ?>

<table class="legends">
  <tr>
    <td style="background-color: #C1FFC1;" class="legends_box">&nbsp;</td>
    <td style="padding-right: 30px;"><?=i18n('Translated');?></td>

    <td style="background-color: #FFDAB9;" class="legends_box">&nbsp;</td>
    <td style="padding-right: 30px;"><?=i18n('Untranslated');?></td>
  </tr>
</table>

<h2><?=i18n('Available translations');?></h2>

<ul>
<? foreach ($langs as $lang): ?>
  <li class="translationlang">
    <a href="project/<?=$_dbname;?>/i18n/lang/<?=$lang[0];?>" style="float: left;width: 200px;">
      <strong><?=$lang[1];?></strong></a>

    <div style="float: left;">
      <div class="translationprogressbar progressbar_left" style="background-color: #C1FFC1;width: <?=$lang[2];?>px;">
        <a href="project/<?=$_dbname;?>/i18n/lang/<?=$lang[0];?>/?filter=translated">&nbsp;</a></div>
      <div class="translationprogressbar progressbar_right" style="background-color: #FFDAB9;width: <?=$lang[3];?>px;">
        <a href="project/<?=$_dbname;?>/i18n/lang/<?=$lang[0];?>/?filter=untranslated">&nbsp;</a></div>
      <br /><?=$lang[5];?>
    </div>

    <div style="margin-bottom: 15px;">
      <span style="padding-left: 20px;font-weight: bold;"><?=$lang[4];?>%</span>
    </div>
  </li>
<? endforeach; ?>
</ul>