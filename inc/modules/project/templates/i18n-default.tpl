<h1><?=i18n('Internationalization');?></h1>
<? if ($is_admin): ?>
  <p>
    <a href="project/<?=$_dbname;?>/i18n/admin"><?=i18n('Administration');?></a>
  </p>
<? endif; ?>

<table class="legends" style="margin-bottom: 20px;">
  <tr>
    <td style="background-color: #C1FFC1;" class="legends_box">&nbsp;</td>
    <td style="padding-right: 30px;"><?=i18n('Translated');?></td>

    <td style="background-color: #FFDAB9;" class="legends_box">&nbsp;</td>
    <td style="padding-right: 30px;"><?=i18n('Untranslated');?></td>
  </tr>
</table>

<table style="width: 100%;">
  <caption><?=i18n('Available translations');?></caption>
  <thead>
    <tr>
      <th style="width: 30%;"><?=i18n('Language');?></th>
      <th style="width: 50%;"><?=i18n('Status');?></th>
      <th style="width: 20%;"><?=i18n('Contributors');?></th>
    </tr>
  </thead>
  <tfoot>
    <tr>
      <td class="border_top_big"><strong><?=i18n('Overall status:');?></strong></td>
      <td style="padding-left: 2px;" class="border_top_big">
        <div style="float: left;">
          <div class="translationprogressbar progressbar_left" style="background-color: #C1FFC1;width: <?=$global_bar_siza;?>px;"></div>
          <div class="translationprogressbar progressbar_right" style="background-color: #FFDAB9;width: <?=$global_bar_sizb;?>px;"></div>
          <br /><?=$global_text;?>
        </div>

        <div style="margin-bottom: 15px;">
          <span style="padding-left: 20px;font-weight: bold;"><?=$global_size;?>%</span>
        </div>
      </td>
      <td class="border_top_big center"><strong><?=$global_contribs;?></strong></td>
    </tr>
  </tfoot>
  <tbody>
  <? $i=0; ?>
  <? foreach ($langs as $lang): ?>
    <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
    <tr class="<?=$cl;?>">
      <td>
        <a href="project/<?=$_dbname;?>/i18n/lang/<?=$lang[0];?>" style="display: block;">
          <strong><?=$lang[1];?></strong></a>
      </td>
      <td>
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
      </td>
      <td class="center"><strong><?=$lang[6];?></strong></td>
    </tr>
    <? $i++; ?>
  <? endforeach; ?>
  </tbody>
</table>