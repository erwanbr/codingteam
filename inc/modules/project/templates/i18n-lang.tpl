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

<h4><?=i18n('%(nb)d contributors are working on this language.', array('nb' => $contribs_number));?></h4>
<p><?=$contribs_users;?></p>

<p>&nbsp;</p>
<h3><?=i18n('Browsing translation');?></h3>
<p>&nbsp;</p>

<form action="" method="post" />
<input type="hidden" name="quicksubmit" value="yes" />

<?php foreach ($strings as $string): ?>
  <div class="translate" id="msgid-<?=$string['id'];?>">
    <a href="project/<?=$_prjname;?>/i18n/translate/<?=$_lang;?>/<?=$string['id'];?>">
      <span class="head"><?=i18n('String #%(id)d', array('id' => $string['id']));?></span></a>

    <span class="string"><?=$string['string'];?></span>

    <hr />

    <?php if ($string['cur'] > 0): ?>
      <?php if ($is_logged): ?>
        <label><input type="radio" name="whattodo-<?=$string['id'];?>" value="nothing" checked="checked" />&nbsp;<span class="head"><?=i18n('Current translation:');?></span></label>
      <?php else: ?>
        <span class="head"><?=i18n('Current translation:');?></span>      
      <?php endif; ?>

      <div class="proposal">
        <strong><?=$string['cur']['type'];?></strong>
        <span class="text_normal"><?=$string['cur']['txt'];?></span>

        <span class="string prop"><?=$string['cur']['string'];?></span>
      </div>
    <?php else: ?>
      <span class="head"><?=i18n('Not translated yet.');?></span>
      <a href="project/<?=$_prjname;?>/i18n/translate/<?=$_lang;?>/<?=$string['id'];?>">
        <?=i18n('Translate it.');?></a>
    <?php endif; ?>

    <?php if ($is_logged): ?>
      <p>
        <label onclick="document.getElementById('prop-<?=$string['id'];?>').focus();"><input type="checkbox" id="check-<?=$string['id'];?>" name="whattodo-<?=$string['id'];?>" value="submit" />&nbsp;<span class="head"><?=i18n('Quick submit:');?></span></label>
      </p>

      <div style="padding: 5px;">
        <input type="text" id="prop-<?=$string['id'];?>" name="prop-<?=$string['id'];?>" value="" onclick="document.getElementById('check-<?=$string['id'];?>').checked=true;" /><br />
      </div>
    <?php endif; ?>

  </div>
<?php endforeach; ?>

  <?php if ($is_logged): ?>
    <div class="info box center">
      <input class="submit" type="submit" value="<?=i18n('Translate');?>" />
    </div>
  <?php endif; ?>
</form>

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