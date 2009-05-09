    <h1><?=i18n('Timeline');?></h1>

    <div class="feed" style="background-image: url('public/images/feed.png');">
      <?=$feed;?></div>

    <? foreach ($timeline as $output): ?>
      <h2><?=$output[0];?></h2>
      <ul class="timeline">
        <? foreach ($output[1] as $item): ?>
          <li>
            <em><?=$item['time'];?></em>
            <?=i18n('%(title)s by %(nick)s in %(type)s', array('title' => $item['title'], 'nick' => $item['nick'], 'type' => $item['type']));?>
            <br /><span style="font-style: italic;" class="text_normal"><?=$item['text'];?></span>
          </li>
        <? endforeach; ?>
      </ul>
    <? endforeach; ?>