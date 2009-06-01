    <h1><?=i18n('Documentation');?></h1>
    <h2>Edit <?=$pagename;?></h2>

    <form action="<?=getURLbyTags($this->page);?>" method="post" id="form">
      <? if (is_string($form_error)): ?>
        <div class="box error"><?=$form_error;?></div>
      <? endif; ?>

      <? if(is_string($form_previsualise)): ?>
        <div style="margin: 5px;padding: 5px;" class="border_top border_bottom border_left border_right">
          <?=$form_previsualise;?></div>
      <? endif; ?>

      <p>
        <strong><?=i18n('Page content:');?></strong><br />
        <?=$textview;?><br /><br />

        <strong><?=i18n('Log message:');?></strong><br />
        <input type="text" name="log" style="width: 300px;" value="<?=$form_log;?>" />
      <p>

      <? if(!$is_logged): ?>
        <div style="margin: 20px;width: 280px;padding-left: 15px;" class="border_left">
          <strong><?=i18n('Captcha security:');?></strong><br />
          <?=i18n('In order to check you are not a robot, please answer to that simple question:');?><br />

          <div class="justify">
            <?=$captcha[0];?> + <?=$captcha[1];?>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

            <input type="text" style="width:40px;" maxlength="255" name="<?=$_SESSION['captcha'];?>" value="" />
            <input type="text" name="captcha_" value="<?=$captcha[2];?>" class="captcha" />
          </div>

          <br /><strong><?=i18n('Nickname:');?></strong><br />
          <input type="text" style="width: 98%;" maxlength="255" name="nickname" value="<?=$form_nick;?>" />
        </div>
      <? endif; ?>

      <? if ($is_projectadmin): ?>
        <div style="margin: 20px;width: 280px;padding-left: 15px;" class="border_left">
          <strong><?=i18n('Select the rule for this page:');?></strong><br />
          <select name="rule">
            <option value="true" <?=(($page_ispublic) ? 'selected="selected"' : '');?>>
              <?=i18n('Everyone can edit this page');?></option>
            <option value="false" <?=((!$page_ispublic) ? 'selected="selected"' : '');?>>
              <?=i18n('Only projects admins can edit this page');?></option>
          </select>
        </div>
      <? endif; ?>

      <p>
        <input name="previsualise" type="submit" class="submit" value="<?=i18n('Preview');?>" />
        <input type="submit" class="submit" value="<?=i18n('Edit this page');?>" style="font-weight: bold;" />
      </p>
    </form>