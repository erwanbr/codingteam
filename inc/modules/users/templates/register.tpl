    <? if (is_string($form_error)): ?>
      <div class="box error"><?=$form_error;?></div>
    <? endif; ?>

    <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data">

    <? if ($form_step == 0): ?>
      <p><strong><?=i18n('Captcha security:');?></strong><br />
      <?=i18n('In order to check you are not a robot, please answer to that simple question:');?></p>
      <div class="justify"><?=$captcha[0];?> + <?=$captcha[1];?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <input type="text" style="width:40px;" maxlength="255" name="<?=$_SESSION['captcha'];?>" value="" />
        <input type="text" name="captcha_" value="<?=$captcha[2];?>" class="captcha" />
      </div>
      <p><strong><?=$terms['title'];?></strong></p>
      <div class="evidence">
        <?=$terms['text'];?>
        <br /><br />
        <span style="font-style: italic;"><?=i18n('Last modification: %(date)s', array('date' => $terms_d));?></span>
      </div>
      <p style="font-weight: bold;"><?=i18n('✔ I read and I accept this Term of use.');?></p>
    <? elseif ($form_step == 1): ?>
      <h3><?=i18n('Account information');?></h3>
      <p>
        <? if ($method == 'add'): ?>
          <strong><?=i18n('Nickname:');?></strong><br />
          <input type="text" style="width:250px;" maxlength="30" name="nickname" class="required-input" value="<?=$form_nickname;?>" />
          <br /><br />
        <? endif; ?>

      <? if (CT_AUTHENTIFICATION_METHOD == 'sql'): ?>
        <? if ($method == 'add'): ?>
          <strong><?=i18n('Password:');?></strong><br />
          <input type="password" style="width:250px;" maxlength="40" name="password1" class="required-input" />
          <br /><br /><strong><?=i18n('Retype your password:');?></strong><br />
          <input type="password" style="width:250px;" maxlength="40" name="password2" class="required-input" />
        <? endif; ?>
      <? elseif (CT_AUTHENTIFICATION_METHOD == 'openid'): ?>
        <strong><?=i18n('OpenID:');?></strong><br />
        <input type="text" style="width:250px;" maxlength="30" name="openid" class="required-input" value="<?=$form_openid;?>" />
      <? elseif (CT_AUTHENTIFICATION_METHOD == 'xmpp'): ?>
        <strong><?=i18n('Jabber ID:');?></strong><br />
        <input type="text" style="width:250px;" maxlength="30" name="jabberid" class="required-input" value="<?=$form_jabberid;?>" />
      <? endif; ?>

      <? if ($method == 'add'): ?><br /><br /><? endif; ?>
      <strong><?=i18n('SSH public key:');?></strong><br />
      <?=i18n('If you want to create a project or take part to a project, you need to send your SSH public key.');?><br /><br />
      <span class="shell">ssh-keygen -t rsa</span><br /><br />
      <textarea name="ssh" cols="100" rows="3" style="width: 98%;"><?=$form_ssh;?></textarea></p>

      <p>&nbsp;</p>
      <h3><?=i18n('Personnal information');?></h3>
      <p>
        <strong><?=i18n('Name:');?></strong><br />
        <input type="text" style="width:250px;" name="name" class="required-input" value="<?=$form_name;?>" />
        <br /><br /><strong><?=i18n('Surname:');?></strong><br />
        <input type="text" style="width:250px;" name="surname" class="required-input" value="<?=$form_surname;?>" />
        <br /><br /><strong><?=i18n('Prefered language:');?></strong><br />
        <select style="width:255px;" name="lang" class="required-input">
        <? foreach ($this->langlist as $key => $value): ?>
          <option value="<?=$value;?>" <?=(($value == $form_lang) ? 'selected="selected"' : '');?>><?=$i18n[$value];?></option>
        <? endforeach; ?>
        </select>
      </p>

      <p>&nbsp;</p>
      <h3><?=i18n('Avatar');?></h3>
      <? if ($method == 'edit'): ?>
        <p style="float: left;">
      <? else: ?>
        <p>
      <? endif; ?>
        <label><input type="radio" name="avatar" value="jabber" /><strong>&nbsp;<?=i18n('Avatar of your Jabber account');?></strong><br />
          <?=i18n('Register to %(jid)s.', array('jid' => '<a href="xmpp:'.$omnij.'">'.$omnij.'</a>'));?></label>
        <br /><br />
        <label><input type="radio" name="avatar" value="upload" /><strong>&nbsp;<?=i18n('This avatar:');?></strong><br />
          <input name="userfile" type="file" /></label>
        <br /><br />
        <label><input type="radio" name="avatar" value="no" <?=(($method == 'add') ? 'checked="checked"' : '');?> /><strong>&nbsp;<?=i18n('No avatar');?></strong></label>
        <? if ($method == 'edit'): ?>
          <br /><br />
          <label><input type="radio" name="avatar" value="nochange" checked="checked" /><strong>&nbsp;<?=i18n('Do not change avatar');?></strong></label>
        <? endif; ?>
      </p>

      <? if ($method == 'edit'): ?>
        <img src="<?=$form_preview_avatar;?>" alt="current avatar" class="preview-upload" />
        <p style="clear: left;">&nbsp;</p>      
      <? else: ?>
        <p>&nbsp;</p>      
      <? endif; ?>

      <h3><?=i18n('Contact information');?></h3>
      <p>
        <strong><?=i18n('Mail:');?></strong><br />
        <input type="text" style="width:250px;" name="mail" class="required-input" value="<?=$form_mail;?>" />
        <? if (CT_AUTHENTIFICATION_METHOD != 'xmpp'): ?>
          <br /><br /><strong><?=i18n('Jabber ID:');?></strong><br />
          <input type="text" style="width:250px;" name="jabberid" value="<?=$form_jabberid;?>" />
        <? endif; ?>
      <br /><br /><strong><?=i18n('Website:');?></strong><br />
      <input type="text" style="width:250px;" name="website" value="<?=$form_website;?>" />
    <? endif; ?>

      <p>
        <input class="submit" style="width:200px;" type="submit" value="<?=(($this->method == 'add') ? i18n('Register a new account') : i18n('Edit your account'));?>" />
      </p>
    </form>