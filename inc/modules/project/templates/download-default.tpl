    <h1><?=i18n('Download');?></h1>

    <div class="feed" style="background-image: url('public/images/feed.png');">
      <?=$feed;?></div>

    <? if ($has_version): ?>

      <? if ($last_stable): ?>
        <h2><?=$last_stable_header;?></h2>
        <table style="margin-bottom: 20px;width: 100%;">
          <thead>
            <tr>
              <th><?=i18n('Name');?></th>
              <th style="width: 10%;"><?=i18n('Size');?></th>
              <th style="width: 10%;"><?=i18n('Downloads');?></th>
            </tr>
          </thead>
          <tbody>
            <? for($i=0; $i<sizeof($last_stable_downloads); $i++): ?>
            <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
              <tr>
                <td class="<?=$cl;?>">
                  <a href="<?=$last_stable_downloads[$i]['url'];?>"><strong><?=$last_stable_downloads[$i]['title'];?></strong></a>
                  <? if ($is_project_admin): ?>
                    &nbsp;&nbsp;-&nbsp;&nbsp;<a href="project/<?=$_dbname;?>/download/edit/<?=$last_stable_downloads[$i]['id'];?>"><?=i18n('Edit');?></a>
                  <? endif; ?>
                  <br />
                  <em><?=$last_stable_downloads[$i]['text'];?></em>
                </td>
                <td class="center <?=$cl?>">
                  <?=$last_stable_downloads[$i]['size']; ?>
                </td>
                <td class="center <?=$cl;?>">
                  <?=$last_stable_downloads[$i]['number'];?>
                </td>
              </tr>
            <? endfor; ?>
          </tbody>
        </table>
      <? endif; ?>

    <? else: ?>
      <em><?=i18n('This project has no version. You could not download it!');?></em>
    <? endif; ?>

    <? if ($all_versions): ?>
      <h2><?=i18n('All downloadable versions');?></h2>
      <table style="padding-left: 10px;padding-top: 5px;margin-bottom: 30px;width: 100%;">
        <? foreach ($all_versions_array as $version): ?>
          <tr>
            <td style="width: 2%;background: #<?=$version['bg'];?>;" class="border_bottom_dotted" title="<?=$version['status'];?>">&nbsp;</td>
            <td style="width: 78%;" class="border_bottom_dotted"><a href="project/<?=$_dbname;?>/download/<?=$version['version'];?>"><strong><?=$version['version'];?></strong></a></td>
            <td style="width: 20%;" class="border_bottom_dotted"><?=$version['infos'];?></td>
          </tr>
        <? endforeach; ?>
      </table>
    <? endif; ?>

    <? if ($is_project_admin && $add_down): ?>
      <? if (is_string($form_error)): ?>
        <div class="box error"><?=$form_error;?></div>
      <? endif; ?>

      <? if (is_string($form_info)): ?>
        <div class="box info"><?=$form_info;?></div>
      <? else: ?>
        <div class="adminbox">
          <h3><?=i18n('Add a file to download');?></h3>

          <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data">
            <p style="position: absolute;">
              <strong><?=i18n('Download name: ');?><span style="color: red;">&nbsp;*</span></strong><br />
              &nbsp;<input type="text" name="filename" style="margin-bottom: 5px;width: 200px;" /><br />

              <strong><?=i18n('Small description of the download: ');?></strong><br />
              &nbsp;<input type="text" name="description" style="margin-bottom: 5px;width: 200px;" /><br />

              <strong><?=i18n('Version: ');?><span style="color: red;">&nbsp;*</span></strong><br />
              &nbsp;<select name="version" style="margin-bottom: 8px;width: 205px;margin-right: 40px;">
                <? foreach ($add_down_array as $key => $value): ?>
                  <option value="<?=$key;?>"><?=$value;?></option>
                <? endforeach; ?>
              </select>
            </p>
            <p style="position: relative;margin-left: 250px;">
              <strong><?=i18n('File');?><span style="color: red;">&nbsp;*</span></strong>

              <span style="display: block;padding: 5px;margin-left: 10px;" class="border_left_dotted">
                <label><input type="radio" name="file" value="upload" checked="checked" />
                  <strong>&nbsp;<?=('By upload:');?></strong></label><br />
                <input name="file_upload" type="file" style="margin-bottom: 5px;width: 200px;" /><br />

                <label><input type="radio" name="file" value="url" />
                  <strong>&nbsp;<?=('By URL:');?></strong></label><br />
                <input name="file_url" type="text" style="margin-bottom: 5px;width: 200px;" />
              </span><br />

              <input style="width: 200px;" class="submit" type="submit" value="<?=i18n('Add this file');?>" />
            </p>
          </form>
        </div>
      <? endif; ?>
    <? endif; ?>