<h1><?=i18n('Internationalization');?></h1>

<h2 style="margin-bottom: 0;"><?=$langname;?></h2>

<form action="<?=getURLbyTags($this->page);?>/" method="get" />
  <p style="float: right;font-size: 0.8em;margin-top: 0;padding-top: 0;padding-bottom: 20px;">
    <select name="filter">
      <option value="all" <?=(($filter == 'all') ? 'selected="selected"' : '');?>><?=i18n('All');?></option>
      <option value="translated" <?=(($filter == 'translated') ? 'selected="selected"' : '');?>><?=i18n('Only translated strings');?></option>
      <option value="untranslated" <?=(($filter == 'untranslated') ? 'selected="selected"' : '');?>><?=i18n('Only untranslated strings');?></option>
    </select>

    <input class="submit" type="submit" value="<?=i18n('Filter');?>" />
  </p>
</form>

<? foreach ($strings as $string): ?>
  <div class="translate" id="msgid-<?=$string['id'];?>">

    <span class="string"><?=$string['string'];?></span>

    <hr />

    <? foreach ($string['props'] as $prop): ?>
      <div class="proposal">
        <strong><?=$prop['type'];?></strong> <?=$prop['txt'];?>

        <span class="string"><?=$prop['string'];?></span>
      </div>
    <? endforeach; ?>

    <? if ($is_logged): ?>
      <form action="<?=getURLbyTags($this->page);?>" method="post" />
        <p>
          <input type="hidden" name="translation_id" value="<?=$string['id'];?>" />
          <input type="hidden" name="lang_page" value="<?=$pagination['current'];?>" />
          <label><input type="radio" name="what" value="translation" <?=(($string['nprops'] == 0) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Translation');?></label>
          <label><input type="radio" name="what" value="correction" <?=(($string['nprops'] == 0) ? 'disabled="disabled"' : 'checked="checked"');?> />&nbsp;<?=i18n('Correction');?></label>
          <label><input type="radio" name="what" value="reformulation" <?=(($string['nprops'] == 0) ? 'disabled="disabled"' : '');?> />&nbsp;<?=i18n('Reformulation');?></label><br />
          <input type="text" name="prop" value="" /><br />

          <input class="submit" type="submit" value="<?=i18n('Translate this text');?>" />
        </p>
      </form>
    <? endif; ?>

  </div>
<? endforeach; ?>

<table style="width: 100%;">
  <tfoot>
    <tr>
      <td style="width: 80%;"><?=$pagination['links'];?></td>
      <td style="text-align: right;"><?=$pagination['infos'];?></td>
    </tr>
  </tfoot>
  <tbody>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>