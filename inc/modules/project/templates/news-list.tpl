<h1><?=i18n('News');?></h1>

<div class="feed"><?=$feed;?></div>

<p class="spacer">&nbsp;</p>

<?php foreach ($news as $item): ?>
  <div class="project-news">
    <h2><a href="<?=$item['link'];?>"><?=$item['title'];?></a></h2>

    <div class="content">
      <?=$item['text'];?>

      <p class="infos">
        <?=$item['infos_a'];?> <span title="<?=$item['infos_d0'];?>"><?=$item['infos_d1'];?></span>
      </p>
    </div>
  </div>
<?php endforeach; ?>

<table style="width: 100%;">
  <tfoot>
    <tr>
      <td style="width: 80%;">
        <?=$pagination['pages'];?>
      </td>
      <td style="text-align: right;">
        <?=$pagination['infos'];?>
      </td>
    </tr>
  </tfoot>
  <tbody><tr><td>&nbsp;</td></tr></tbody>
</table>