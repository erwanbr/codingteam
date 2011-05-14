<h1><?=i18n('Bug tracking');?></h1>
<p><a href="project/<?=$_dbname;?>/bugs/add"><?=i18n('» Click here to report a bug on this project.');?></a></p>

<h2><?=i18n('Report a bug');?></h2>

<? if (is_string($form_error)): ?>
  <div class="box error"><?=$form_error;?></div>
<? endif; ?>

<form action="<?=getURLbyTags($this->page);?>" method="post" id="form">
  <p>
    <strong><?=i18n('Title:');?></strong><br />
    <input type="text" style="width:200px;margin-bottom: 10px;" maxlength="255" name="name" value="<?=$form_name;?>" /><br />

    <strong><?=i18n('Affected version:');?></strong><br />
    <select style="width:205px;margin-bottom: 10px;" name="version">
      <option value="" <?=(($sel_version == '') ? 'selected="selected"' : '');?>><?=_('No version')?></option>
      <option disabled="disabled" class="center">–</option>
      <? foreach ($versions as $version): ?>
        <option value="<?=$version['version'];?>" <?=(($sel_version == $version['version']) ? 'selected="selected"' : '');?>><?=$version['version'];?> (<?=$available_status[$version['status']];?>)</option>
      <? endforeach; ?>
    </select><br />

    <strong><?=i18n('Report type:');?></strong><br />
    <select style="width:205px;margin-bottom: 10px;" name="type">
      <? foreach ($type as $key => $value): ?>
        <option value="<?=$key;?>" <?=(($sel_type == $key) ? 'selected="selected"' : '');?>><?=$value;?></option>
      <? endforeach; ?>
    </select><br />

    <strong><?=i18n('Describe the bug:');?></strong><br />
    <?=$txt;?><br />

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

    <input class="submit" type="submit" value="<?=i18n('Report this bug!');?>" />
  </p>
</form>