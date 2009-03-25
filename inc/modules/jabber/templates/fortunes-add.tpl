    <h1><?=i18n('Fortunes');?></h1>
    <p><a href="jabber/fortunes/add"><?=i18n('Add a new fortune');?></a></p>

    <h2><?=i18n('Add a fortune');?></h2>

    <? if(is_string($form_error)): ?>
      <div class="box error"><?=$form_error;?></div>
    <? endif; ?>

    <form action="<?=getURLByTags($this->page);?>" method="post">
      <p>
        <strong><?=i18n('Fortune:');?></strong><br />
        <textarea name="text" cols="100" rows="10" style="width: 98%;"><?=((!empty($form_text)) ? htmlspecialchars($form_text) : '');?></textarea>

        <? if (!$user_logged): ?>
          <div style="margin: 20px;width: 280px;padding-left: 15px;" class="border_left">
            <strong><?=i18n('Captcha security:');?></strong><br />
            <?=i18n('In order to check you are not a robot, please answer to that simple question:');?><br />
            <div class="justify"><?=$captcha[0];?> + <?=$captcha[1];?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
              <input type="text" style="width:40px;" maxlength="255" name="<?=$_SESSION['captcha'];?>" value="" />
              <input type="text" name="captcha_" value="<?=$captcha[2];?>" class="captcha" />
            </div><br />
            <strong><?=i18n('Nickname:');?></strong><br />
            <input type="text" style="width: 98%;" maxlength="255" name="nickname" value="<? if (!empty($form_nickname)): ?><?=$form_nickname;?><? endif; ?>" />
          </div>
        <? endif; ?>

        <br /><br />

        <input type="submit" class="submit" value="<?=i18n('Quote it!');?>" />
      </p>
    </form>