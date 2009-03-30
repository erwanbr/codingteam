    <h1 style="margin-bottom: 20px;"><?=i18n('Notepad');?></h1>

    <? if (!$has_paste): ?>
      <em><?=i18n('Not yet.');?></em>
    <? else: ?>
      <h2><?=i18n('Latest 20 pastes');?></h2>

      <table style="width: 100%;">
        <thead>
          <tr>
            <th><?=i18n('Snippet title');?></th>
            <th><?=i18n('Author');?></th>
            <th><?=i18n('Language');?></th>
          </tr>
        </thead>
        <tbody>
        <? for($i=0; $i<sizeof($list); $i++): ?>
        <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr>
            <td style="width: 50%;" class="<?=$cl;?>">
              <a href="<?=$list[$i]['link'];?>"><strong><?=$list[$i]['title'];?></strong></a></td>
            <td style="width: 25%;" class="<?=$cl;?>"><?=$list[$i]['nick'];?></td>
            <td style="width: 25%;" class="<?=$cl;?>"><em><?=$list[$i]['lang'];?></em></td>
          </tr>
        <? endfor; ?>
        </tbody>
      </table>
    <? endif; ?>

    <div class="feed" style="background-image: url('public/images/feed.png');">
      <?=$feed;?></div>

















