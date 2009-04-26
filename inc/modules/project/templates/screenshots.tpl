    <h1><?=i18n('Screenshots');?></h1>

    <? if ($has_versions): ?>
      <? foreach ($screenshots as $version): ?>
        <p style="clear: left;height: 5px;">&nbsp;</p>
        <h2><?=$version[0];?></h2>

        <? foreach ($version[1] as $screenshot): ?>
          <div class="screenshot border_left border_right border_top border_bottom border_bottom_big">
            <a href="<?=$screenshot['image'];?>"><img src="<?=$screenshot['image'];?>" alt="<?=$screenshot['name'];?>" style="width: 160px;height: 120px;display: block;margin: auto;" /></a><br />
            <strong><?=$screenshot['name'];?></strong>
            <? if ($_is_projectadmin): ?>
              <form action="<?=getURLbyTags($this->page);?>" method="post">
                <p style="padding:0;margin:0;">
                  <input type="hidden" name="delete-screenshot" value="<?=$screenshot['id'];?>" />
                  <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin:0;"
                    onclick="javascript: return confirm('<?=i18n('Do you really want to delete this screenshot?');?>');" />
                </p>
              </form>
            <? endif; ?>
          </div>
        <? endforeach; ?>
      <? endforeach; ?>
    <? else: ?>
      <em><?=i18n('This project has no version. You could not browse screenshots!');?></em>
    <? endif; ?>

    <p style="clear: left;height: 5px;">&nbsp;</p>

    <? if ($_is_projectadmin && $has_versions): ?>
      <? if (is_string($form_error)): ?>
        <div class="box error"><?=$form_error;?></div>
      <? endif; ?>

      <? if (is_string($form_info)): ?>
        <div class="box info"><?=$form_info;?></div>
      <? else: ?>
        <div class="adminbox">
          <h3><?=i18n('Add a screenshot');?></h3>

          <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data">
            <p style="position: absolute;">
              <strong><?=i18n('Name: ');?><span style="color: red;">&nbsp;*</span></strong><br />&nbsp;
              <input type="text" name="name" style="margin-bottom: 5px;width: 200px;" /><br />

              <strong><?=i18n('Version: ');?><span style="color: red;">&nbsp;*</span></strong><br />&nbsp;
              <select name="version" style="margin-bottom: 8px;width: 205px;margin-right: 40px;">
                <? foreach ($versions as $version): ?>
                  <option value="<?=$version['key'];?>"><?=$version['key'];?> (<?=$version['value'];?>)</option>
                <? endforeach; ?>
              </select><br />

              <input style="width: 200px;margin-top: 10px;" class="submit" type="submit" value="<?=i18n('Add this picture');?>" />
            </p>
            <p style="position: relative;margin-left: 250px;">
              <strong><?=i18n('File');?><span style="color: red;">&nbsp;*</span></strong>
              <span style="display: block;padding: 5px;margin-left: 10px;" class="border_left_dotted">
                <label><input type="radio" name="file" value="upload" checked="checked" /><strong>&nbsp;<?=('By upload:');?></strong></label><br />
                <input name="file_upload" type="file" style="margin-bottom: 5px;width: 200px;" /><br />
 
                <label><input type="radio" name="file" value="url" /><strong>&nbsp;<?=('By URL:');?></strong></label><br />
                <input name="file_url" type="text" style="margin-bottom: 5px;width: 200px;" />
              </span>
            </p>
          </form>
        </div>
      <? endif; ?>
    <? endif; ?>