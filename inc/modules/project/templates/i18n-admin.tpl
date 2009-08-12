<h1><?=i18n('Internationalization');?></h1>

<h2><?=i18n('Administration');?></h2>

<? if(is_string($form_error)): ?>
  <div class="box error"><?=$form_error;?></div>
<? endif; ?>

<h3><?=i18n('Import a gettext translation model (.pot)');?></h3>
<p><?=i18n('Import the strings you want to translate. If you import a new .pot, texts will be updated.');?></p>
<form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data">
  <p>
    <input type="hidden" name="type" value="import-pot" />
    <strong><?=i18n('Base lang: ');?></strong><br />&nbsp;
    <select name="lang" style="margin-bottom: 8px;width: 205px;">
      <? foreach ($langs as $key => $value): ?>
        <option value="<?=$key;?>"><?=$value;?></option>
      <? endforeach; ?>
    </select><br />

    <strong><?=i18n('File: ');?></strong><br />&nbsp;
    <input name="file_upload" type="file" style="margin-bottom: 5px;width: 200px;" /><br />

    <input class="submit" type="submit" value="<?=i18n('Import');?>" />
  </p>
</form>

<p>&nbsp;</p>
<h3><?=i18n('Import a gettext translation file (.po)');?></h3>
<p><?=i18n('Import a language translation file if exists.');?></p>
<form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data">
  <p>
    <input type="hidden" name="type" value="import-po" />
    <strong><?=i18n('Lang: ');?></strong><br />&nbsp;
    <select name="lang" style="margin-bottom: 8px;width: 205px;">
      <? foreach ($langs as $key => $value): ?>
        <option value="<?=$key;?>"><?=$value;?></option>
      <? endforeach; ?>
    </select><br />

    <strong><?=i18n('File: ');?></strong><br />&nbsp;
    <input name="file_upload" type="file" style="margin-bottom: 5px;width: 200px;" /><br />

    <input class="submit" type="submit" value="<?=i18n('Import');?>" />
  </p>
</form>

<p>&nbsp;</p>
<h3><?=i18n('Export a gettext translation file (.po)');?></h3>
<form action="<?=getURLbyTags($this->page);?>" method="post" />
  <p>
    <input type="hidden" name="type" value="export-po" />
    <strong><?=i18n('Lang: ');?></strong><br />&nbsp;
    <select name="lang" style="margin-bottom: 8px;width: 205px;">
      <? foreach ($exportlangs as $key => $value): ?>
        <option value="<?=$key;?>"><?=$value;?></option>
      <? endforeach; ?>
    </select><br />

    <input class="submit" type="submit" value="<?=i18n('Export');?>" />
  </p>
</form>

<p>&nbsp;</p>
<h3><?=i18n('Maintenance');?></h3>
<p><?=i18n('You should not do that everyday.');?></p>
<form action="<?=getURLbyTags($this->page);?>" method="post" />
  <p>
    <input type="hidden" name="type" value="clear-db" />
    <input class="submit" type="submit" value="<?=i18n('Clear database');?>" onclick="javascript: return confirm('<?=i18n('Do you really want to delete all the strings and the translated texts ?');?>');" />
  </p>
</form>