<? if (!$has_paste): ?>
  <em><?=i18n('Not yet.');?></em>
<? else: ?>

  <p class="spacer" style="height: 5px;">&nbsp;</p>

  <div class="feed" style="float: right;">
    <?=$feed;?></div>

  <div class="prettylist_box">
    <h2><?=i18n('Latest 20 pastes');?></h2>

    <div class="prettylist_order">
      <div class="criteria current">
        <?=i18n('Date posted');?>
      </div>
    </div>

    <? for($i=0; $i<sizeof($list); $i++): ?>
    <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
      <div class="prettylist_browsing">
        <h3><a href="<?=$list[$i]['link'];?>"><?=$list[$i]['title'];?></a></h3>
        <span><?=$list[$i]['lang'];?></span>
        <span><?=i18n('Snippet by %(nick)s.', array('nick' => $list[$i]['nick']));?></span>
      </div>
    <? endfor; ?>

  </div>
<? endif; ?>
