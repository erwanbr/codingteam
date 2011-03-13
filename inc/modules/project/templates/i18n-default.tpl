<table class="legends" style="float: right;">
  <tr>
    <td style="background: #FFDAB9;" class="legends_box"></td>
    <td style="padding-right: 30px;"><span style="font-size: 0.8em;"><?=i18n('Translated');?></span></td>

    <td style="background: #C1FFC1;" class="legends_box"></td>
    <td style="padding-right: 30px;"><span style="font-size: 0.8em;"><?=i18n('Untranslated');?></span></td>
  </tr>
</table>

<h1><?=i18n('Internationalization');?></h1>

<table style="width: 100%;">
  <caption><?=i18n('Available translations');?></caption>
  <thead>
    <tr>
      <th style="width: 25%;"><?=i18n('Language');?></th>
      <th style="width: 55%;"><?=i18n('Status');?></th>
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