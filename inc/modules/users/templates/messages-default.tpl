<div id="messages_list">

  <div class="users">
    <?php if (is_array($messages)): ?>
      <?php foreach($messages as $mess): ?>
        <div class="<?=(($mess['read']) ? '' : 'new_message');?>">
          <h3><a href="users/messages/show/<?=$mess['postid'];?>"><?=$mess['subject'];?></a></h3>
          <?=$mess['sender'];?> - <?=$mess['date'];?>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <em><?=i18n('No messages.');?></em>
    <?php endif; ?>
  </div>

<div class="messages">
coucou
</div>

</div>










<!--


<h1><?=i18n('Messages');?></h1>

<ul class="actiontools" style="width: 250px;float: right;">
  <li><a href="users/messages/new" style="background-image: url('public/images/icons/user-newmessage.png');"><?=i18n('Send a new message');?></a></li>
</ul>

<p class="spacer" style="clear: both;">&nbsp;</p>

<h2><?=i18n('Personal threads');?></h2>

<table style="width: 100%;">
  <thead>
    <tr>
      <th><?=i18n('Subject');?></th>
      <th style="width: 20%;"><?=i18n('With');?></th>
      <th style="width: 15%;" class="current-th"><?=i18n('Date');?></th>
    </tr>
  </thead>
  <tfoot>
    <tr>
      <td colspan="2">
        <?=$pagination['links'];?>
      </td>
      <td style="text-align: right;">
        <?=$pagination['infos'];?>
      </td>
    </tr>
  </tfoot>
  <tbody>
    <?php if (is_array($messages)): ?>
      <?php foreach($messages as $mess): ?>
        <tr>
          <td class="<?=(($mess['read']) ? '' : 'background_normal');?>">
            <table style="width: 100%;margin:0;">
              <tr>
                <td style="width: 35px;vertical-align: top;">
                  <img src="public/images/icons/mail<?=(($mess['read']) ? '-read' : '');?>_24.png" />
                </td>
                <td style="vertical-align: top;">
                  <a href="users/messages/show/<?=$mess['postid'];?>"><strong><?=$mess['subject'];?></strong></a>
                  <br />
                  <span class="text_normal"><?=$mess['message'];?></span>
                </td>
              </tr>
            </table>
          </td>
          <td class="<?=(($mess['read']) ? '' : 'background_normal');?>">
            <?=$mess['sender'];?>
          </td>
          <td class="current-td center">
            <?=$mess['date'];?>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td>
          <em><?=i18n('No messages.');?></em>
        </td>
      </tr>
    <?php endif; ?>
  </tbody>
</table

-->