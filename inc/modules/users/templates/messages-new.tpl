<h1><?=i18n('Messages');?></h1>

<h2><?=i18n('Send a new message');?></h2>

<p>
  <?php if (is_string($form_error)): ?>
    <div class="box error"><?=$form_error;?></div>
  <?php endif; ?>
</p>

<form method="post" id="form">
  <p>
    <strong><?=i18n('Send to:');?></strong><br />
    <input type="text" name="nickname" value="<?=$form_nickname;?>" list="ctuseraccounts" autocomplete="off" />
    <datalist id="ctuseraccounts">
      <?php foreach($_ctuserslist as $user): ?>
        <option value="<?=$user;?>">
      <?php endforeach; ?>
    </datalist>
  </p>
  <p>
    <strong><?=i18n('Subject:');?></strong><br />
    <input type="text" name="subject" size="50"  value="<?=$form_subject;?>"/>
  </p>
  <p>
    <?=$textview;?>
  </p>
  <p class="center background_table_second">
    <input type="submit" class="submit" value="<?=i18n('Send');?>" style="margin-bottom: 10px;" />
  </p>
</form>