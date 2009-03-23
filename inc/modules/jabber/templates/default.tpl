    <h1><?=i18n('Chat rooms list');?></h1>
    <p><?=i18n("This is the list of all the Jabber rooms of every projects hosted on the forge. You can join them even if you don't have a Jabber account.");?></p>

    <table style="width: 100%;margin-top: 15px;">
      <thead>
        <tr>
          <th style="width: 15%;"<? if ($orderby == 'jid'): ?> class="current-th"<? endif; ?>>
            <a href="jabber/default/jid:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
            <a href="jabber/default/jid:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
            <?=i18n('Room name');?>
          </th>
          <th <? if ($orderby == 'desc'): ?> class="current-th"<? endif; ?>>
            <a href="jabber/default/desc:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
            <a href="jabber/default/desc:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
            <?=i18n('Description');?>
          </th>
          <th style="width: 10%;"<? if ($orderby == 'nbuser'): ?> class="current-th"<? endif; ?>>
            <a href="jabber/default/nbuser:asc"><img src="public/images/sort-asc.gif" alt="sort" /></a>
            <a href="jabber/default/nbuser:desc"><img src="public/images/sort-desc.gif" alt="sort" /></a>
            <?=i18n('Occupants');?>
          </th>
          <th style="width: 1%;" colspan="2">&nbsp;</th>
        </tr>
      </thead>
      <tfoot>
        <tr>
          <td colspan="2"><?=$pagination['list'];?></td>
          <td style="text-align: right;" colspan="3"><?=$pagination['infos'];?></td>
        </tr>
      </tfoot>
      <tbody>
      <? for($i=0; $i<sizeof($rooms); $i++): ?>
      <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
        <tr>
          <td class="<? if ($orderby == 'jid'): ?>current-td<? else: ?><?=$cl;?><? endif; ?>">
            <a href="<?=$rooms[$i]['jid_link'];?>"><?=$rooms[$i]['jid'];?></a></td>
          <td class="<? if ($orderby == 'desc'): ?>current-td<? else: ?><?=$cl;?><? endif; ?>">
            <?=$rooms[$i]['desc'];?></td>
          <td class="center<? if ($orderby == 'nbuser'): ?> current-td<? else: ?> <?=$cl;?><? endif; ?>">
            <?=$rooms[$i]['nbuser'];?></td>
          <td class="center <?=$cl;?>"><a href="<?=$rooms[$i]['http_link'];?>">
            <img src="public/images/icons/stock/image/stock_draw-callouts.png" alt="Start chat" /></a></td>
          <? if ($rooms[$i]['logs']): ?>
          <td class="center <?=$cl;?>"><a href="<?=$rooms[$i]['logs'];?>">
            <img src="public/images/icons/apps/logviewer.png" alt="Log viewer" /></a></td>
          <? else: ?>
            <td class="center <?=$cl;?>">&nbsp;</td>
          <? endif; ?>
        </tr>
      <? endfor; ?>
      </tbody>
    </table>