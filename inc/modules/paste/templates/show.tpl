<?php if ($paste_exists): ?>
  <div style="float: right;">
    <a href="paste/download/<?=$id;?>" style="background-image: url('public/images/icons/project-download.png');" class="button"><?=i18n('Download');?></a><br />
    <a href="paste/new/<?=$id.(($pid != 0) ? '/'.$pid : '');?>" style="background-image: url('public/images/icons/paste-new.png');" class="button"><?=i18n('Edit');?></a>
  </div>

  <h1><?=$title;?></h1>

  <table style="width: 100%;">
    <tr>
      <td style="width: 20%;"><?=$user_infos;?></td>
      <td style="vertical-align: top;"><em><?=$date;?></em>
      <?php if ($is_admin): ?>
        <form action="<?=getURLbyTags($this->page);?>" method="post">
          <p style="padding: 0; margin: 0;">
            <input type="hidden" name="delete-paste" value="<?=$id;?>" />
            <input type="submit" value="<?=i18n('Delete this paste');?>" />
          </p>
        </form>
      <?php endif; ?>
      </td>
    </tr>
  </table>

  <p class="spacer">&nbsp;</p>

  <?php if ($has_parent): ?>
    <div style="background-image: url('public/images/icons/paste.png');" class="button">
      <strong><?=$parent_title;?></strong> -
      <a href="<?=$parent_link;?>"><?=i18n('Show');?></a> -
      <a href="<?=$parent_new;?>"><?=i18n('Edit');?></a> -
      <a href="<?=$parent_down;?>"><?=i18n('Download');?></a>
    </div>
  <?php endif; ?>

  <?php for($i=0; $i<sizeof($children); $i++): ?>
  <?php (($children[$i]['id'] == $id) ? $cl = 'background_important' : $cl = ''); ?>
    <div style="background-image: url('public/images/icons/document.png'); margin-left: 20px;" class="button">
      <strong class="<?=$cl;?>"><?=$children[$i]['title'];?></strong> -
      <a href="paste/show/<?=$children[$i]['id'];?>"><?=i18n('Show');?></a> -
      <a href="paste/new/<?=$children[$i]['id'];?>/<?=$children[$i]['pid'];?>"><?=i18n('Edit');?></a> -
      <a href="paste/download/<?=$children[$i]['id'];?>"><?=i18n('Download');?></a>

      <?php if ($precedent): ?>
        - <a href="paste/diff/<?=$precedent;?>"><?=i18n('Differences');?></a>
      <?php endif; ?>
    </div>
  <?php endfor; ?>

  <p class="spacer">&nbsp;</p>

  <?=$code;?>

<?php else: ?>
  <?=i18n('Error: paste not found.');?>
<?php endif; ?>