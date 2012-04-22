<h1><?=i18n('Messages');?></h1>

<h2><a href="users/messages"><?=i18n('Inbox');?></a> → <a href="users/messages/show/<?=$pid;?>"><?=$thread;?></a></h2>

<table style="width: 100%;">
  <tbody>
      <tr>
        <td style="width: 20%;vertical-align: top;height: 70px;">
          <?=$myself;?>
        </td>
        <td style="vertical-align: top;" class="message_2">
          <form method="post" id="form">
            <?=$textview;?>
            <input type="submit" class="submit" value="<?=i18n('Send');?>" />
          </form>
        </td>
      </tr>
    <? foreach($messages as $mess): ?>
      <tr>
        <td style="width: 20%;vertical-align: top;height: 70px;">
          <?=$mess['sender'];?>
          <br />
          <span class="text_normal"><em><?=$mess['date'];?></em></span>
        </td>
        <td style="vertical-align: top;" class="message_<?=$mess['read'];?>">
          <?=$mess['message'];?>
        </td>
      </tr>
    <? endforeach; ?>
  </tbody>
</table>