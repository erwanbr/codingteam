    <h1><?=i18n('Download administration');?></h1>

    <? if (is_string($form_error)): ?>
      <div class="box error"><?=$form_error;?></div>
    <? endif; ?>

    <? if (is_string($form_info)): ?>
      <div class="box info"><?=$form_info;?></div>
    <? else: ?>
      <div class="adminbox">
        <h3><?=i18n('Edit %(name)s', array('name' => $name));?></h3>

        <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data">
          <p style="position: absolute;">
            <input type="hidden" name="edit" value="TRUE" />

            <strong><?=i18n('Download name: ');?><span style="color: red;">&nbsp;*</span></strong><br />
            &nbsp;<input type="text" name="filename" style="margin-bottom: 5px;width: 200px;" value="<?=$name;?>" /><br />

            <strong><?=i18n('Small description of the download: ');?></strong><br />
            &nbsp;<input type="text" name="description" style="margin-bottom: 5px;width: 200px;" value="<?=$text;?>" /><br />

            <strong><?=i18n('Version: ');?><span style="color: red;">&nbsp;*</span></strong><br />
            &nbsp;<select name="version" style="margin-bottom: 8px;width: 205px;margin-right: 40px;">
              <? foreach ($versions as $key => $value): ?>
                <option value="<?=$key;?>" <?=(($key == $version) ? 'selected="selected"' : '');?>><?=$value;?></option>
              <? endforeach; ?>
            </select>
          </p>
          <p style="position: relative;margin-left: 250px;">
            <strong><?=i18n('File');?><span style="color: red;">&nbsp;*</span></strong>
            <span style="display: block;padding: 5px;margin-left: 10px;" class="border_left_dotted">
              <label><input type="radio" name="file" value="nochange" checked="checked" /><strong>&nbsp;<?=("Don't change");?></strong></label><br />

              <label><input type="radio" name="file" value="upload" /><strong>&nbsp;<?=('By upload:');?></strong></label><br />
              <input name="file_upload" type="file" style="margin-bottom: 5px;width: 200px;" /><br />

              <label><input type="radio" name="file" value="url" /><strong>&nbsp;<?=('By URL:');?></strong></label><br />
              <input name="file_url" type="text" style="margin-bottom: 5px;width: 200px;" />
            </span><br />

            <input style="width: 200px;" class="submit" type="submit" value="<?=i18n('Edit this file');?>" />
          </p>
        </form>
      </div>

      <div class="adminbox">
        <h3><?=i18n('Delete %(name)s', array('name' => $name));?></h3>
        <?=i18n('You can delete this download but you will loose downloads number and uploaded files!');?>

        <form action="<?=getURLbyTags($this->page);?>" method="post">
          <p>
            <input type="hidden" name="downid" value="<?=$id;?>" />
            <input type="submit" name="delete" value="<?=i18n('Delete');?>"
              onclick="javascript: return confirm('<?=i18n('Do you really want to delete this donwload?');?>');" />
          </p>
        </form>
      </div>
    <? endif; ?>