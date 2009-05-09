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

                <? if ($_is_projectadmin): ?>
                  <a href="project/<?=$_dbname;?>/jabber/delete/<?=$room['jid'];?>"><?=i18n('(delete)');?></a>
                <? endif; ?>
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

    <? if ($_is_projectadmin): ?>
      <div style="clear: left;" class="adminbox">
        <h3><?=i18n('Add a room');?></h3>

        <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data">
          <p>
            <strong><?=i18n('Jabber ID: ');?></strong>&nbsp;
            <input type="text" name="jid" style="width: 200px;" />@<?=$mucserver;?><br /><br />
            <input class="submit" type="submit" value="<?=i18n('Add this room');?>" />
          </p>
        </form>
      </div>
    <? endif; ?>