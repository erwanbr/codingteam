    <? if (is_string($form_previsualise)): ?>
      <div style="margin: 5px;padding: 5px;" class="border_top border_bottom border_left border_right">
        <?=$content;?></div>
    <? endif; ?>

    <? if (is_string($form_finalize)): ?>
      <div class="box info"><?=$form_finalize;?></div>
    <? endif; ?>

    <? if (is_string($form_error)): ?>
      <div class="box error"><?=$form_error;?></div>
    <? endif; ?>

    <form action="<?=getURLbyTags($this->page);?>" method="post" id="form">
      <p>
        <input type="hidden" name="adminmodule" value="index" />
        <input type="hidden" name="formid" value="about" />

        <strong><?=i18n('Document title:');?></strong><br />
        <input type="text" style="width:200px;" maxlength="255" name="title" value="<?=$form_title;?>" /><br /><br />

        <strong><?=i18n('Content:');?></strong><br />
        <?=$textview;?><br /><br />

        <input class="submit" style="width: 100px;" type="submit" name="previsualise" value="<?=i18n('Preview');?>" />
        <input class="submit" style="width: 100px;font-weight: bold;" type="submit" value="<?=i18n('Set up');?>" />
      </p>
    </form>