<h1><?=i18n('Internationalization');?></h1>

<h2 style="margin-bottom: 0;">
  <a href="project/<?=$_prjname;?>/i18n/lang/<?=$_lang;?>"><?=$langname;?></a>
  » <?=$string['id'];?></h2>

<p>&nbsp;</p>

<div class="translate" id="msgid-<?=$string['id'];?>">
  <a href="project/<?=$_prjname;?>/i18n/translate/<?=$_lang;?>/<?=$string['id'];?>">
    <span class="head"><?=i18n('String #%(id)d', array('id' => $string['id']));?></span></a>

  <span class="string"><?=$string['string'];?></span>

  <hr />

  <?php if ($string['cur'] > 0): ?>
    <span class="head"><?=i18n('Current translation:');?></span>

    <div class="proposal">
      <strong><?=$string['cur']['type'];?></strong>
      <span class="text_normal"><?=$string['cur']['txt'];?></span>

      <span class="string prop"><?=$string['cur']['string'];?></span>
    </div>
  <?php else: ?>
    <span class="head"><em><?=i18n('Not translated yet.');?></em></span>
  <?php endif; ?>

  <hr />
  <span class="head"><?=i18n('Update the translation:');?></span>

  <?php if ($is_logged): ?>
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
  <?php endif; ?>
</div>

<div class="translate">
  <span class="head"><?=i18n('Located in:');?></span><br />
  <em><?=$string['refs'];?></em>
</div>

<div class="translate">
  <span class="head"><?=i18n('History:');?></span>

  <?php foreach ($string['props'] as $prop): ?>
    <div class="proposal">
      <?php if ($_is_projectadmin): ?>
        <form action="<?=getURLbyTags($this->page);?>" method="post">
          <p style="padding:0;margin:0;float: right;">
            <input type="hidden" name="delete-proposal" value="<?=$prop['id'];?>" />
            <input type="image" src="public/images/icons/delete.png" style="margin:0;"
              onclick="javascript: return confirm('<?=i18n('Do you really want to delete this translation?');?>');" />
          </p>
        </form>
      <?php endif; ?>

      <strong><?=$prop['type'];?></strong>
      <span class="text_normal"><?=$prop['txt'];?></span>

      <span class="string"><?=$prop['string'];?></span>
    </div>
  <?php endforeach; ?>
</div>