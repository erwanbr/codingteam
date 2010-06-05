<h1><?=i18n('Jabber');?></h1>

<table style="width: 100%;margin-top: 15px;">
  <thead>
    <tr>
      <th style="width: 15%;"><?=i18n('Room name');?></th>
      <th><?=i18n('Description');?></th>
      <th style="width: 10%;" class="current-th center"><?=i18n('Occupants');?></th>
      <th style="width: 1%;" colspan="2">&nbsp;</th>
    </tr>
  </thead>
  <tbody>
    <? if (is_array($rooms)): ?>
      <? foreach($rooms as $room): ?>
        <tr>
          <td>
            <a href="xmpp:<?=$room['jid'];?>@<?=$mucserver;?>?join"><?=$room['jid'];?></a>
          </td>
          <td>
            <?=$room['desc'];?>
          </td>
          <td class="current-td center">
            <?=$room['nbuser'];?>
          </td>
          <td class="center">
            <a href="project/<?=$_dbname;?>/jabber/join/<?=$room['jid'];?>" title="<?=i18n('Join the room');?>"><img src="public/images/icons/stock/image/stock_draw-callouts.png" alt="Start chat" /></a>
          </td>
          <? if ($room['is_log']): ?>
            <td class="center">
              <a href="public/muclogs/<?=$room['jid'];?>@<?=$mucserver;?>" title="<?=i18n('View the log');?>"><img src="public/images/icons/apps/logviewer.png" alt="Log viewer" /></a>
            </td>
          <? else: ?>
            <td class="center">&nbsp;</td>
          <? endif; ?>
        </tr>
      <? endforeach; ?>
    <? else: ?>
      <tr>
        <td>
          <em><?=i18n('No rooms.');?></em>
        </td>
      </tr>
    <? endif; ?>
  </tbody>
</table>