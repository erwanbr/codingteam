    <h1><?=i18n('News');?></h1>

    <? if ($action == 'edit'): ?>
      <h2><?=i18n('Edit this post');?></h2>
    <? else: ?>
      <h2><?=i18n('Add a new post');?></h2>
    <? endif; ?>

    <form action="<?=getURLbyTags($this->page);?>" method="post" id="form">
      <p>
        <? if ($action == 'edit'): ?>
          <input type="hidden" name="edit" value="<?=$edit_id;?>" />
        <? endif; ?>

        <strong><?=i18n('Post title:');?></strong><br />
        <input type="text" style="width:200px;" maxlength="255" name="title" value="<?=$title;?>" />
        <br /><br />
        <strong><?=i18n('Content:');?></strong><br />
        <?=$textview;?>
        <br /><br />

        <input class="submit" style="width: 100px;font-weight: bold;" type="submit" value="<?=i18n('Set up');?>" />
      </p>
    </form>

    <? if ($action == 'edit'): ?>
      <div class="adminbox">
        <?=i18n('If you really want to delete this post, click on the button below.');?>

        <form action="<?=getURLbyTags($this->page);?>" method="post">
          <p style="padding:0;margin:0;">
            <input type="hidden" name="delete-post" value="valid" />
            <input type="submit" value="<?=i18n('Delete this post');?>"
              onclick="javascript: return confirm('<?=i18n('Do you really want to delete this post?');?>');" />
          </p>
        </form>
      </div>
    <? endif; ?>