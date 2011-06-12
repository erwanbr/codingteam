<h1><?=i18n('Communication');?></h1>

<script type="text/javascript">
  document.write("<h2 class=\"tablinks\">");
  document.write("  <a href=\"communication#forumtopics\" onclick=\"javascript:toggle_show('htab', 'forumtopics');\" id=\"htablink0\" class=\"current\"><?=i18n('Latest forum topics');?></a>");
  document.write("  <a href=\"communication#chatrooms\" onclick=\"javascript:toggle_show('htab', 'chatrooms');\" id=\"htablink1\"><?=i18n('Chatrooms');?></a>");
  document.write("</h2>");
</script>

<noscript>
  <h2 id="overview"><?=i18n('Latest forum topics');?></h2>
</noscript>

<div id="htab0">
  <table style="width: 100%;">
    <thead>
      <tr>
        <th><?=i18n('Subject');?></th>
        <th style="width: 116px;" class="center"><?=i18n('Project');?></th>
        <th style="width: 10%;" class="center"><?=i18n('Author');?></th>
        <th style="width: 5%;" class="center"><?=i18n('Answers');?></th>
        <th style="width: 20%;" class="center"><?=i18n('Latest post');?></th>
      </tr>
    </thead>
    <tbody>
      <? if (sizeof($topics) > 0): ?>
        <? for($i=0; $i<sizeof($topics); $i++): ?>
        <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr>
            <td class="<?=$cl;?>">
              <a href="project/<?=$topics[$i]['dbname'];?>/forum/show/<?=$topics[$i]['id'];?>">
                <? if (!$topics[$i]['is_open']): ?>
                  <span style="text-decoration: line-through;font-weight: bold;"><?=$topics[$i]['title'];?></span>
                <? else: ?>
                  <strong><?=$topics[$i]['title'];?></strong>
                <? endif; ?>
              </a><br />
              <span class="text_normal" style="font-style: italic;">
                <?=$topics[$i]['date'];?><?=$topics[$i]['pages'];?>
              </span>
            </td>
            <td class="center <?=$cl;?>">
              <table style="width: 100%;">
                <tr>
                  <td class="center" style="width: 26px;vertical-align: top;">
                    <img src="<?=$topics[$i]['logourl'];?>" alt="<?=$topics[$i]['dbname'];?>" style="width: 24px;height: 24px;" />
                  </td>
                  <td style="overflow: hidden;white-space: nowrap;width: 90px;display: block;margin-top: 7px;">
                    <a href="project/<?=$topics[$i]['dbname'];?>"><strong><?=$topics[$i]['name'];?></strong></a>
                  </td>
                </tr>
              </table>
            </td>
            <td class="center <?=$cl;?>"><?=$topics[$i]['nick'];?></td>
            <td class="center <?=$cl;?>" style="font-weight: bold;"><?=$topics[$i]['answers'];?></td>
            <td class="<?=$cl;?>" style="font-size: 0.8em;">
              <a href="<?=$topics[$i]['latest'][0];?>" style=""><em><?=$topics[$i]['latest'][1];?></em></a> -
              <?=$topics[$i]['latest'][2];?>
            </td>
          </tr>
        <? endfor; ?>
      <? else: ?>
        <tr>
          <td>
            <em><?=i18n('No subjects found.');?></em>
          </td>
        </tr>
      <? endif; ?>
    </tbody>
  </table>
</div>

<noscript>
  <h2 id="overview"><?=i18n('Chatrooms');?></h2>
</noscript>

<div id="htab1">
  <table style="width: 100%;margin-top: 15px;">
    <thead>
      <tr>
        <th><?=i18n('Room');?></th>
        <th style="width: 166px;" class="center"><?=i18n('Project');?></th>
        <th style="width: 10%;" class="current-th"><?=i18n('Occupants');?></th>
        <th style="width: 1%;" colspan="2">&nbsp;</th>
      </tr>
    </thead>
    <tbody>
    <? for($i=0; $i<count($rooms); $i++): ?>
    <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
      <tr>
        <td class="<?=$cl;?>">
          <a href="<?=$rooms[$i]['http_link'];?>" style="font-weight: bold;"><?=$rooms[$i]['jid'];?></a><br />
          <span class="text_normal" style="font-style: italic;"><?=$rooms[$i]['desc'];?></span>
        </td>
        <td class="center <?=$cl;?>">
          <table style="width: 100%;">
            <tr>
              <td class="center" style="width: 26px;vertical-align: top;">
                <img src="<?=$rooms[$i]['logourl'];?>" alt="<?=$rooms[$i]['dbname'];?>" style="width: 24px;height: 24px;" />
              </td>
              <td style="overflow: hidden;white-space: nowrap;width: 140px;display: block;margin-top: 7px;">
                <a href="project/<?=$rooms[$i]['dbname'];?>"><strong><?=$rooms[$i]['name'];?></strong></a>
              </td>
            </tr>
          </table>
        </td>
        <td class="center current-td">
          <?=$rooms[$i]['nbuser'];?></td>
        <td class="center <?=$cl;?>"><a href="<?=$rooms[$i]['jid_link'];?>">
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
</div>

<script type="text/javascript">
  var pages = new Array('forumtopics', 'chatrooms');
  start_notepad('htab', pages);
</script>