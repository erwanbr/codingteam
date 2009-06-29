<h1><?=i18n('Internationalization');?></h1>

<h2><?=$langname;?></h2>

<? foreach ($strings as $string): ?>
  <div class="translate">

    <span class="string"><?=$string['string'];?></span>

    <hr />

    <? foreach ($string['props'] as $prop): ?>
      <div class="proposal">

        <span class="string"><?=$prop['string'];?></span>

        <strong><?=$prop['type'];?></strong> - <?=$prop['author'];?> - <?=$prop['date'];?>
      </div>
    <? endforeach; ?>

    <form action="<?=getURLbyTags($this->page);?>" method="post" />
      <p>
        <input type="hidden" name="translation_id" value="<?=$string['id'];?>" />
        <label><input type="radio" name="what" value="translation" <?=(($string['nprops'] == 0) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Translation');?></label>
        <label><input type="radio" name="what" value="correction" <?=(($string['nprops'] == 0) ? 'disabled="disabled"' : 'checked="checked"');?> />&nbsp;<?=i18n('Correction');?></label>
        <label><input type="radio" name="what" value="reformulation" <?=(($string['nprops'] == 0) ? 'disabled="disabled"' : '');?> />&nbsp;<?=i18n('Reformulation');?></label><br />
        <input type="text" name="prop" value="" /><br />

        <input class="submit" type="submit" value="<?=i18n('Translate this text');?>" />
      </p>
</form>

  </div>
<? endforeach; ?>

<table style="width: 100%;">
  <tfoot>
    <tr>
      <td colspan="3"><?=$pagination['links'];?></td>
      <td style="text-align: right;" colspan="3"><?=$pagination['infos'];?></td>
    </tr>
  </tfoot>
  <tbody>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>