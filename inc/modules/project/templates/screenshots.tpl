<h1><?=i18n('Screenshots');?></h1>

<? if ($has_versions): ?>
  <? foreach ($screenshots as $version): ?>
    <p style="clear: left;height: 5px;">&nbsp;</p>
    <h2><?=$version[0];?></h2>

    <? foreach ($version[1] as $screenshot): ?>
      <div class="screenshot border_left border_right border_top border_bottom border_bottom_big">
        <a href="<?=$screenshot['image'];?>"><img src="<?=$screenshot['image'];?>" alt="<?=$screenshot['name'];?>" style="width: 160px;height: 120px;display: block;margin: auto;" /></a><br />
        <strong><?=$screenshot['name'];?></strong>
      </div>
    <? endforeach; ?>
  <? endforeach; ?>
<? else: ?>
  <em><?=i18n('This project has no version. You could not browse screenshots!');?></em>
<? endif; ?>