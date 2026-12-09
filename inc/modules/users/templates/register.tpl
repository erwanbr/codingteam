<?php if ($method == 'add'): ?>
  <h1><?=i18n('Register a new account');?></h1>
<?php else: ?>
  <h1><?=i18n('Edit an existing account');?></h1>
<?php endif; ?>

<?php if (is_string($form_error)): ?>
  <div class="box error"><?=$form_error;?></div>
<?php endif; ?>

<form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data" class="fancyform">

<?php if ($form_step == 0): ?>
  <h2><?=i18n('Captcha security:');?></h2>
  <?=i18n('In order to check you are not a robot, please answer to that simple question:');?></p>
  <div class="justify"><?=$captcha[0];?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <input type="text" style="width:40px;" maxlength="255" name="<?=$_SESSION['captcha'];?>" value="" />
    <input type="text" name="captcha_" value="<?=$captcha[1];?>" class="captcha" />
  </div>
  <p class="spacer">&nbsp;</p>
<?php if ($terms): ?>
  <h2><?=$terms['title'];?></h2>
  <div class="evidence">
    <?=$terms['text'];?>
    <br /><br />
    <span style="font-style: italic;"><?=i18n('Last modification: %(date)s', array('date' => $terms_d));?></span>
  </div>
<?php endif; ?>
  <p class="spacer">&nbsp;</p>
  <p style="font-weight: bold;"><?=i18n('✔ I read and I accept this Term of use.');?></p>
<?php elseif ($form_step == 1): ?>
  <h2><?=i18n('Account information');?></h2>

  <?php if ($method == 'add'): ?>
    <div class="multicolumn">
      <div class="left">

        <div class="inputbox">
          <label for="formusernickname"><?=i18n('Nickname:');?></label>
          <div class="input"><input type="text" id="formusernickname" name="nickname" maxlength="30" value="<?=$form_nickname;?>" /></div>
          <span class="title"><?=i18n('You can only use letters, numbers and dashes.');?></span>
        </div>

        <?php if (CT_AUTHENTIFICATION_METHOD == 'xmpp'): ?>
          <div class="inputbox">
            <label for="formuserjabberid"><?=i18n('Jabber ID:');?></label>
            <div class="input"><input type="text" id="formuserjabberid" name="jabberid" maxlength="30" value="<?=$form_jabberid;?>" /></div>
          </div>
        <?php else: ?>
          <p style="height: 51px;"><!-- fake field --></p>
        <?php endif; ?>

      </div>
      <div class="right">

        <div class="inputbox">
          <label for="formuserpassword1" style="width: 200px;"><?=i18n('Password:');?></label>
          <div class="input"><input type="password" id="formuserpassword1" name="password1" maxlength="40" /></div>
        </div>

        <div class="inputbox">
          <label for="formuserpassword2" style="width: 200px;"><?=i18n('Retype your password:');?></label>
          <div class="input"><input type="password" id="formuserpassword2" name="password2" maxlength="40" /></div>
        </div>

      </div>
    </div>
  <?php else: ?>
    <?=i18n('You cannot change your nickname and your password here.');?>
  <?php endif; ?>

  <p class="spacer" style="clear: both;height: 20px;">&nbsp;</p>

  <h2><?=i18n('Personnal information');?></h2>

  <div class="multicolumn">
    <div class="left">

      <div class="inputbox">
        <label for="formusername"><?=i18n('Name:');?></label>
        <div class="input"><input type="text" id="formusername" name="name" maxlength="30" value="<?=$form_name;?>" /></div>
      </div>

      <div class="inputbox">
        <label for="formusersurname"><?=i18n('Surname:');?></label>
        <div class="input"><input type="text" id="formusersurname" name="surname" maxlength="30" value="<?=$form_surname;?>" /></div>
      </div>

    </div>
    <div class="right">

      <div class="inputbox">
        <label for="formuserlang" style="width: 200px;"><?=i18n('Prefered language:');?></label>
        <div class="select"><select name="lang" id="formuserlang">
          <?php foreach ($this->langlist as $key => $value): ?>
            <option value="<?=$value;?>" <?=(($value == $form_lang) ? 'selected="selected"' : '');?>><?=$i18n[$value];?></option>
          <?php endforeach; ?>
        </select></div>
      </div>

      <p style="height: 51px;"><!-- fake field --></p>

    </div>
  </div>

  <p class="spacer" style="clear: both;height: 20px;">&nbsp;</p>

  <h2><?=i18n('Avatar');?></h2>

  <div class="inputbox">
    <label><?=i18n('Avatar:');?></label>
    <?php if ($method == 'edit'): ?>
      <div class="radio"><label>
        <input type="radio" name="avatar" value="nochange" checked="checked" />
        <span><?=i18n('Do not change avatar');?></span>
      </label></div>
      <div class="radio"><label>
        <input type="radio" name="avatar" value="no" />
        <span><?=i18n('No avatar');?></span>
      </label></div>
    <?php else: ?>
      <div class="radio"><label>
        <input type="radio" name="avatar" value="no" checked="checked" />
        <span><?=i18n('No avatar');?></span>
      </label></div>
    <?php endif; ?>
  </div>

  <?php if ($method == 'edit'): ?>
    <div class="uploadpreview">
      <img src="<?=$form_preview_avatar;?>" alt="current logo" />
    </div>
  <?php endif; ?>

  <div class="inputbox" style="margin-left: 144px;">
    <div class="radio"><label>
      <input type="radio" name="avatar" value="jabber" />
      <span><?=i18n('Use the avatar of your Jabber/XMPP account');?></span>
    </label>
    <span class="title"><?=i18n('Register to %(jid)s.', array('jid' => '<a href="xmpp:'.$omnij.'">'.$omnij.'</a>'));?></span></div>
  </div>

  <div class="inputbox" style="margin-left: 144px;">
    <div class="radio"><label>
      <input type="radio" name="avatar" value="upload" <?=(($method == 'add') ? 'checked="checked"' : '');?> />
      <span><?=i18n('This avatar:');?></span>
    </label></div>

    <div class="input"><input type="file" name="userfile" style="width: 300px;" /></div>
  </div>

  <p class="spacer" style="clear: both;height: 20px;">&nbsp;</p>

  <h2><?=i18n('Contact information');?></h2>

  <div class="multicolumn">
    <div class="left">

      <div class="inputbox">
        <label for="formusermail"><?=i18n('Mail:');?></label>
        <div class="input"><input type="text" id="formusermail" name="mail" maxlength="30" value="<?=$form_mail;?>" /></div>
      </div>

      <?php if (CT_AUTHENTIFICATION_METHOD != 'xmpp'): ?>
        <div class="inputbox">
          <label for="formuserjabberid"><?=i18n('Jabber ID:');?></label>
          <div class="input"><input type="text" id="formuserjabberid" name="jabberid" maxlength="30" value="<?=$form_jabberid;?>" /></div>
        </div>
      <?php else: ?>
        <p style="height: 51px;"><!-- fake field --></p>
      <?php endif; ?>

    </div>
    <div class="right">

      <div class="inputbox">
        <label for="formuserwebsite" style="width: 200px;"><?=i18n('Website:');?></label>
        <div class="input"><input type="text" id="formuserwebsite" name="website" maxlength="30" value="<?=$form_website;?>" /></div>
      </div>

      <div class="inputbox">
        <label for="formusernotifs" style="width: 200px;"><?=i18n('Notifications:');?></label>
        <div class="select"><select name="notifs" id="formusernotifs">
          <option value="mail" <?=(($form_notifs == 'mail') ? 'selected="selected"' : '');?>><?=i18n('Via e-mail');?></option>
          <?php if ($allow_xmpp_notifs): ?>
            <option value="xmpp" <?=(($form_notifs == 'xmpp') ? 'selected="selected"' : '');?>><?=i18n('Via Jabber/XMPP');?></option>
          <?php endif; ?>
          <option value="no" <?=(($form_notifs == 'no') ? 'selected="selected"' : '');?>><?=i18n('Disable');?></option>
        </select></div>
      </div>

    </div>
  </div>

  <p class="spacer" style="clear: both;height: 20px;">&nbsp;</p>
<?php endif; ?>

  <p class="buttons">
    <input class="submit" type="submit" value="<?=(($method == 'add') ? i18n('Register a new account') : i18n('Edit your account'));?>" />
  </p>
</form>