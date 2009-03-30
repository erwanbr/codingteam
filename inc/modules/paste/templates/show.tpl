    <? if ($paste_exists): ?>
      <div style="float: right;padding-left: 5px;margin-left: 5px;padding-right: 5px;" class="background_minor border_left">
        <a href="paste/download/<?=$id;?>">
          <span style="background-image: url('public/images/icons/actions/document-save.png');" class="button">
            <?=i18n('Download');?></span></a>
        <a href="paste/new/<?=$id.(($pid != 0) ? '/'.$pid : '');?>">
          <span style="background-image: url('public/images/icons/actions/document-new.png');" class="button">
            <?=i18n('Edit');?></span></a>
      </div>
    
      <h1><?=$title;?></h1>

      <table style="width: 100%;">
        <tr>
          <td style="width: 20%;"><?=$user_infos;?></td>
          <td style="vertical-align: top;"><em><?=$date;?></em>
          <? if ($is_admin): ?>
            <form action="<?=getURLbyTags($this->page);?>" method="post">
              <p style="padding: 0; margin: 0;">
                <input type="hidden" name="delete-paste" value="<?=$id;?>" />
                <input type="submit" value="<?=i18n('Delete this paste');?>" />
              </p>
            </form>
          <? endif; ?>
          </td>
        </tr>
      </table>

      <? if ($has_parent): ?>
        <div style="background-image: url('public/images/icons/places/user-home.png');" class="button">
          <strong><?=$parent_title;?></strong> -
          <a href="<?=$parent_link;?>"><?=i18n('Show');?></a> -
          <a href="<?=$parent_new;?>"><?=i18n('Edit');?></a> -
          <a href="<?=$parent_down;?>"><?=i18n('Download');?></a>
        </div>
      <? endif; ?>

      <? for($i=0; $i<sizeof($children); $i++): ?>
      <? (($children[$i]['id'] == $id) ? $cl = 'background_important' : $cl = ''); ?>
        <div style="background-image: url('public/images/icons/actions/edit-paste.png'); margin-left: 20px;background-position: 5px top;" class="button border_left_dashed">
          <strong class="<?=$cl;?>"><?=$children[$i]['title'];?></strong> -
          <a href="paste/show/<?=$children[$i]['id'];?>"><?=i18n('Show');?></a> -
          <a href="paste/new/<?=$children[$i]['id'];?>/<?=$children[$i]['pid'];?>"><?=i18n('Edit');?></a> -
          <a href="paste/download/<?=$children[$i]['id'];?>"><?=i18n('Download');?></a>

          <? if ($precedent): ?>
            - <a href="paste/diff/<?=$precedent;?>"><?=i18n('Differences');?></a>
          <? endif; ?>
        </div>
      <? endfor; ?>

      <?=$code;?>

    <? else: ?>
      <?=i18n('Error: paste not found.');?>
    <? endif; ?>