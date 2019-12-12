<h1><?=i18n('Briefcase');?></h1>
<p><?=i18n('This is your briefcase, you can upload here all files that you need for your projects.');?></p>
<p class="spacer">&nbsp;</p>

<h2><?=i18n('Upload a file');?></h2>

<?php if (is_string($form_error)): ?>
  <div class="box error"><?=$form_error;?></div>
<?php endif; ?>

<form action="<?=getURLByTags($this->page);?>" method="post" enctype="multipart/form-data">
  <p>
    <input name="file_upload" type="file" style="margin-right: 20px;" />
    <input type="submit" value="<?=i18n('Upload');?>" />
  </p>
</form>

<h2><?=i18n('Your files…');?></h2>
<p><?=i18n('You are using <strong>%(s)d</strong> Mo on <strong>%(q)d</strong> Mo (%(f)d files).', array('s' => $size, 'q' => $quota, 'f' => $nb));?></p>

<table style="width: 100%;">
  <thead>
    <tr>
      <th colspan="2"><?=i18n('File name');?></th>
      <th style="width: 10%;"><?=i18n('Size');?></th>
      <th style="width: 10%;" class="current-th"><?=i18n('Options');?></th>
    </tr>
  </thead>
  <tbody>
  <?php for($i=0; $i<sizeof($files); $i++): ?>
  <?php (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
    <tr>
      <td class="<?=$cl;?>" style="width: 16px;"><img src="public/images/icons/document.png" alt="file" /></td>
      <td class="<?=$cl;?>"><a href="<?=$files[$i][2];?>"><?=$files[$i][1];?></a></td>
      <td class="<?=$cl;?> center"><?=$files[$i][0];?></td>
      <td class="<?=$cl;?> center current-td">
        <form action="<?=getURLbyTags($this->page);?>" method="post">
          <p style="padding:0;margin:0;">
            <input type="hidden" name="delete-file" value="<?=$files[$i][1];?>" />
            <input type="image" src="public/images/icons/delete.png" style="margin:0;"
             onclick="javascript: return confirm('<?=i18n('Do you really want to delete this file?');?>');" />
          </p>
        </form>
      </td>
    </tr>
  <?php endfor; ?>
  </tbody>
</table>