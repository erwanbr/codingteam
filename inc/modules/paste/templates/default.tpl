<?php if (!$has_paste): ?>
  <em><?=i18n('Not yet.');?></em>
<?php else: ?>

  <p class="spacer" style="height: 5px;">&nbsp;</p>

  <div class="feed" style="float: right;">
    <?=$feed;?></div>

  <div class="prettylist_box">
    <h2><?=i18n('Last 20 snippets posted');?></h2>

    <ul class="prettylist_order">
      <li class="criteria current">
        <a href="paste" class="current"><?=i18n('Most recent');?></a>
      </li>
    </ul>

    <ul class="prettylist_content">
    <?php for($i=0; $i<sizeof($list); $i++): ?>
    <?php (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
      <li class="prettylist_browsing">
        <h3><a href="<?=$list[$i]['link'];?>"><?=$list[$i]['title'];?></a></h3>
        <span><?=$list[$i]['lang'];?></span>
        <span><?=i18n('Snippet by %(nick)s.', array('nick' => $list[$i]['nick']));?></span>
      </li>
    <?php endfor; ?>
    </ul>

  </div>
<?php endif; ?>
