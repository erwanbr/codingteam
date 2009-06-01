    <h1><?=i18n('Documentation');?></h1>
    <h2><?=i18n('Revision history for %(name)s', array('name' => $pagename));?></h2>

    <div class="feed" style="background-image: url('public/images/feed.png');">
      <?=$feed;?></div>

    <table style="width: 100%;">
      <thead>
        <tr>
          <th class="current-th" style="width: 12%;"><?=i18n('Date');?></th>
          <th style="width: 12%;"><?=i18n('Author');?></th>
          <th style="width: auto;"><?=i18n('Log');?></th>
        </tr>
      </thead>
      <tbody>
        <? for($i=0; $i<sizeof($log); $i++): ?>
        <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr>
            <td class="current-td center">
              <a href="project/<?=$_dbname;?>/doc/<?=$pagename;?>:<?=$log[$i]['time'];?>"><?=$log[$i]['date'];?></a>
            </td>
            <td class="<?=$cl;?> center"><?=$log[$i]['nick'];?></td>
            <td class="<?=$cl;?>">
              <? if ($i != (count($log) - 1)): ?>
                <a href="project/<?=$_dbname;?>/doc/diff/<?=$pagename;?>:<?=$log[$i + 1]['time'];?>:<?=$log[$i]['time'];?>"><?=i18n('Differences');?></a> -
              <? endif; ?>
              <em><?=$log[$i]['log'];?></em>
            </td>
          </tr>
        <? endfor; ?>
      </tbody>
    </table>