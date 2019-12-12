






<!--
<h1><?=i18n('Messages');?></h1>

<p class="spacer">&nbsp;</p>

<h2><?=i18n('Inbox');?> → <?=$thread;?> <em>(<?=$contact;?>)</em></h2>

<strong><?=i18n('Write a new message:');?></strong>

<div style="vertical-align: top;width: 90%;margin-left: auto;margin-right: auto;">
  <form method="post" id="form">
    <?=$textview;?>
    <p style="text-align: right;">
      <input type="submit" class="submit" value="<?=i18n('Send');?>" /></p>
  </form>
</div>

<hr />

<?php foreach($messages as $mess): ?>
  <div class="message-<?=(($mess['isme']) ? 'me' : 'notme');?>">
    <div class="sender">
      <?=$mess['sender'];?><br />
    </div>
    <div class="message_<?=$mess['read'];?>">
      <?=$mess['message'];?>
    </div>
    <span class="text_minus"><em><?=$mess['date'];?></em></span>
  </div>

  <p class="spacer" style="clear: both;">&nbsp;</p>
<?php endforeach; ?>

-->